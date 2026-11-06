<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Client;
use App\Models\User;
use App\Services\BeneficiaryIdentityMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ApplicantApplicationController extends Controller
{
    public function create(): View
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();

        // Only show beneficiaries already associated with this account. Cross-account reuse
        // is available by entering a PSWDO-issued client code, not by exposing the full registry.
        $clients = Client::query()->whereHas('applications', fn ($q) => $q->where('user_id', $user->id))->orderBy('full_name')->get();

        return view('applicant.application.create', [
            'clients' => $clients,
            'selectedClientId' => request()->integer('client') ?: null,
        ]);
    }

    public function receipt(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('reference_number')) {
            return redirect()->route('applicant.portal');
        }

        return view('applicant.application.receipt', [
            'referenceNumber' => $request->session()->get('reference_number'),
            'clientName' => $request->session()->get('client_name'),
            'submittedAt' => $request->session()->get('submitted_at'),
        ]);
    }

    public function reapply(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();
        $clientId = $request->integer('client');

        $client = Client::query()->whereKey($clientId)->whereHas('applications', fn ($q) => $q->where('user_id', $user->id))->with(['applications' => fn ($q) => $q->latest('created_at')])->first();

        if (! $client) {
            return redirect()->route('applicant.portal')->with('error', 'The selected beneficiary could not be found in your account.');
        }

        $latest = $client->applications->sortByDesc('created_at')->first();
        $funded = $client->applications->whereNotNull('assistance_received_at')->sortByDesc('assistance_received_at')->first();
        $nextDate = $funded?->nextReapplicationDate();
        $active = $client->applications->contains(fn ($item) => in_array($item->status, ['submitted','checking','for_compliance','rechecking','verified','approved_for_endorsement'], true) || ($item->status === 'pgo_funding' && ! $item->assistance_received_at));
        $latestSelfApplication = $client->applications->where('user_id', $user->id)->where('relationship_to_client', 'Self')->sortByDesc('created_at')->first();
        $selfIdentityKey = hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($client->full_name))).'|'.$client->birthdate?->format('Y-m-d').'|'.$client->sex);
        $representativeRestriction = Application::query()->where(function ($q) use ($user, $selfIdentityKey) { $q->where('representative_user_id', $user->id)->orWhere('representative_identity_key', $selfIdentityKey); })->whereNotNull('assistance_received_at')->where('assistance_received_at', '>', now()->subMonthsNoOverflow(3))->exists();

        if ($active || ($nextDate && now()->lt($nextDate)) || ($latestSelfApplication && $representativeRestriction)) {
            return redirect()->route('applicant.portal')->with('error', 'This beneficiary is not yet eligible to reapply.');
        }

        return redirect()->route('applicant.application.create', ['client' => $client->id]);
    }


    public function cancel(Application $application): RedirectResponse
    {
        $user = Auth::guard('applicant')->user();
        abort_unless($user && (int) $application->user_id === (int) $user->id, 403);

        $allowed = ['submitted', 'checking', 'for_compliance', 'rechecking', 'verified'];
        if (! in_array($application->status, $allowed, true)) {
            return back()->with('error', 'This application can no longer be cancelled through the applicant portal.');
        }

        DB::transaction(function () use ($application, $user) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if (! in_array($locked->status, ['submitted', 'checking', 'for_compliance', 'rechecking', 'verified'], true)) {
                abort(409, 'The application status changed. Refresh and try again.');
            }
            $from = $locked->status;
            $locked->update(['status' => 'cancelled']);
            $locked->statusHistories()->create([
                'user_id' => $user->id,
                'from_status' => $from,
                'to_status' => 'cancelled',
                'action' => 'Applicant cancelled application',
                'remarks' => 'The applicant voluntarily cancelled this application through the Applicant Portal.',
            ]);
        });

        return redirect()->route('applicant.portal')->with('success', 'Your application has been cancelled. You may submit a new application when the beneficiary is eligible.');
    }

    public function confirmAssistance(Request $request, Application $application): RedirectResponse
    {
        $user = Auth::guard('applicant')->user();
        abort_unless((int) $application->user_id === (int) $user->id, 403);
        abort_unless($application->status === 'pgo_funding', 422, 'This application is not awaiting assistance release.');
        if ($application->assistance_received_at) return back()->with('success', 'Receipt of assistance has already been confirmed.');
        DB::transaction(function () use ($application, $user) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pgo_funding' || $locked->assistance_received_at) return;
            $locked->update(['assistance_received_at' => now(), 'assistance_confirmed_by' => $user->id, 'assistance_confirmation_reversed_at' => null]);
            $locked->statusHistories()->create(['user_id' => $user->id, 'from_status' => 'pgo_funding', 'to_status' => 'pgo_funding', 'action' => 'Beneficiary confirmed assistance receipt', 'remarks' => 'The applicant/account holder confirmed that assistance was received. The three-month reapplication period starts on this date.']);
        });
        return back()->with('success', 'Assistance receipt confirmed. Your reapplication eligibility period has started.');
    }

    public function compliance(Application $application): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();

        if ((int) $application->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($application->status !== 'for_compliance') {
            return redirect()->route('applicant.portal')->with('error', 'This application does not currently require compliance.');
        }

        $application->load(['documents', 'additionalDocumentRequests' => fn ($q) => $q->where('status', 'requested')->orderBy('requested_at')]);

        return view('applicant.application.compliance', compact('application'));
    }

    public function submitCompliance(Request $request, Application $application): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();

        if ((int) $application->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($application->status !== 'for_compliance') {
            return redirect()->route('applicant.portal')->with('error', 'This application does not currently require compliance.');
        }

        $data = $request->validate([
            'documents' => ['nullable', 'array'],
            'documents.*' => ['array'],
            'documents.*.id' => ['nullable', 'integer'],
            'documents.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'documents.*.type' => ['nullable', Rule::in(['PGO/PCO Letter', 'Other'])],
            'additional_requests' => ['nullable', 'array'],
            'additional_requests.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $complianceDocuments = $application->documents()->where('status', 'for_compliance')->get()->keyBy('id');
        foreach ($complianceDocuments as $document) {
            $item = $data['documents'][$document->id] ?? null;
            if (! $item || empty($item['file'])) {
                throw ValidationException::withMessages([
                    'documents' => "Please upload a replacement file for {$document->document_type}.",
                ]);
            }
        }

        $pendingRequests = $application->additionalDocumentRequests()->where('status', 'requested')->get();
        foreach ($pendingRequests as $requestItem) {
            if (empty($data['additional_requests'][$requestItem->id]['file'])) {
                throw ValidationException::withMessages(['additional_requests' => "Please upload the requested document: {$requestItem->document_name}."]);
            }
        }

        $hasUpload = collect($data['documents'] ?? [])->contains(fn ($item) => ! empty($item['file'])) || collect($data['additional_requests'] ?? [])->contains(fn ($item) => ! empty($item['file']));
        if (! $hasUpload) {
            throw ValidationException::withMessages([
                'documents' => 'Upload at least one compliance document before submitting.',
            ]);
        }

        DB::transaction(function () use ($data, $application, $user, $complianceDocuments, $pendingRequests) {
            foreach (($data['documents'] ?? []) as $key => $item) {
                // The optional "add another document" row is always present in the form.
                // Ignore it when the applicant leaves both fields empty.
                if (empty($item['file'])) {
                    continue;
                }

                $file = $item['file'];
                $document = null;

                if (! empty($item['id'])) {
                    $document = $complianceDocuments->get((int) $item['id']);
                    if (! $document) {
                        throw ValidationException::withMessages(['documents' => 'Only documents specifically marked For Compliance can be replaced.']);
                    }
                } else {
                    throw ValidationException::withMessages(['documents' => 'Uploads must be attached to a specific PSWDO compliance request.']);
                }

                $path = $file->store((string) $application->id, 'private_documents');

                if ($document) {
                    // Preserve the requested file and its compliance instructions as history.
                    $document->update(['status' => 'replaced']);
                    $application->documents()->create([
                        'document_type' => $document->document_type,
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'status' => 'pending',
                        'submitted_at' => now(),
                        'compliance_submitted_at' => now(),
                        'replaces_document_id' => $document->id,
                    ]);
                }
            }

            foreach ($pendingRequests as $requestItem) {
                $file = $data['additional_requests'][$requestItem->id]['file'];
                $path = $file->store((string) $application->id, 'private_documents');
                $document = $application->documents()->create([
                    'document_type' => $requestItem->document_name,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'status' => 'pending',
                    'submitted_at' => now(),
                    'compliance_submitted_at' => now(),
                ]);
                $requestItem->update(['status' => 'submitted', 'fulfilled_by_document_id' => $document->id, 'submitted_at' => now(), 'fulfilled_at' => null]);
            }

            $application->update(['status' => 'rechecking']);

            $application->statusHistories()->create([
                'user_id' => $user->id,
                'from_status' => 'for_compliance',
                'to_status' => 'rechecking',
                'action' => 'Compliance submitted',
                'remarks' => 'Applicant submitted compliance documents for rechecking.',
            ]);
        });

        return redirect()->route('applicant.portal')->with('success', "Compliance for {$application->reference_number} was submitted for rechecking.");
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();

        $data = $request->validate([
            'client_mode' => ['required', Rule::in(['self', 'someone_else'])],
            'client_record_mode' => ['required_if:client_mode,someone_else', 'nullable', Rule::in(['existing', 'new'])],
            'existing_client_id' => ['nullable', 'integer'],
            'existing_client_code' => ['nullable', 'string', 'max:40'],
            'existing_beneficiary_contact_number' => ['nullable', 'regex:/^09[0-9]{9}$/'],
            'relationship_to_client' => ['required_if:client_mode,someone_else', 'nullable', Rule::in(['Parent', 'Child', 'Spouse', 'Sibling', 'Guardian', 'Relative', 'Other'])],
            'relationship_to_client_other' => ['required_if:relationship_to_client,Other', 'nullable', 'string', 'max:100'],
            'representative_first_name' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:100'],
            'representative_middle_name' => ['nullable', 'string', 'max:100'],
            'representative_last_name' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:100'],
            'representative_suffix' => ['nullable', 'string', 'max:30'],
            'representative_birthdate' => ['required_if:client_mode,someone_else', 'nullable', 'date', 'before_or_equal:today'],
            'representative_sex' => ['required_if:client_mode,someone_else', 'nullable', Rule::in(['Male', 'Female'])],
            'representative_civil_status' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:100'],
            'representative_civil_status_other' => ['required_if:representative_civil_status,Other', 'nullable', 'string', 'max:100'],
            'representative_relationship' => ['nullable', 'string', 'max:100'],
            'representative_contact_number' => ['required_if:client_mode,someone_else', 'nullable', 'regex:/^09[0-9]{9}$/'],
            'representative_address_house_street' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:255'],
            'representative_address_barangay' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:150'],
            'representative_address_municipality' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:150'],
            'representative_address_province' => ['required_if:client_mode,someone_else', 'nullable', 'string', 'max:150'],
            'representative_address_zip' => ['nullable', 'digits:4'],

            'first_name' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:30'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'contact_number' => ['nullable', 'regex:/^09[0-9]{9}$/'],
            'address_house_street' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:255'],
            'address_barangay' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:150'],
            'address_municipality' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:150'],
            'address_province' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:150'],
            'address_zip' => ['nullable', 'digits:4'],
            'birthdate' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'date', 'before_or_equal:today'],
            'sex' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:50'],
            'civil_status' => ['required_if:client_mode,self', 'required_if:client_record_mode,new', 'nullable', 'string', 'max:100'],
            'civil_status_other' => ['required_if:civil_status,Other', 'nullable', 'string', 'max:100'],
            'religion' => ['nullable', 'string', 'max:100'],
            'religion_other' => ['required_if:religion,Other', 'nullable', 'string', 'max:100'],
            'birthplace' => ['nullable', 'string', 'max:255'],
            'educational_attainment' => ['nullable', 'string', 'max:255'],
            'educational_attainment_other' => ['required_if:educational_attainment,Other', 'nullable', 'string', 'max:255'],

            'occupation' => ['nullable', 'string', 'max:255'],
            'income' => ['nullable', 'numeric', 'min:0'],
            'medical_assistance_purpose' => ['required', 'string', 'max:2000'],
            'house_type' => ['required', 'string', 'max:100'],
            'house_type_other' => ['required_if:house_type,Other', 'nullable', 'string', 'max:100'],
            'house_ownership' => ['required', 'string', 'max:100'],
            'house_ownership_other' => ['required_if:house_ownership,Other', 'nullable', 'string', 'max:100'],
            'cooking_method' => ['required', 'string', 'max:100'],
            'cooking_method_other' => ['required_if:cooking_method,Other', 'nullable', 'string', 'max:100'],
            'comfort_room' => ['required', 'string', 'max:100'],
            'comfort_room_other' => ['required_if:comfort_room,Other', 'nullable', 'string', 'max:100'],

            'electricity_expense' => ['required', 'numeric', 'min:0'],
            'water_expense' => ['required', 'numeric', 'min:0'],
            'house_rental_expense' => ['required', 'numeric', 'min:0'],
            'education_expense' => ['required', 'numeric', 'min:0'],
            'internet_expense' => ['required', 'numeric', 'min:0'],
            'food_expense' => ['required', 'numeric', 'min:0'],
            'clothing_expense' => ['required', 'numeric', 'min:0'],
            'other_expense' => ['required', 'numeric', 'min:0'],
            'other_expense_specify' => ['nullable', 'string', 'max:255'],

            'special_classifications' => ['required', 'array', 'min:1'],
            'special_classifications.*' => ['string', 'max:255'],
            'special_classification_other' => ['nullable', 'string', 'max:255'],
            'attested' => ['accepted'],

            'family_members' => ['nullable', 'array'],
            'family_members.*.name' => ['nullable', 'string', 'max:255'],
            'family_members.*.relationship_to_client' => ['nullable', 'string', 'max:100'],
            'family_members.*.age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'family_members.*.sex' => ['nullable', 'string', 'max:50'],
            'family_members.*.civil_status' => ['nullable', 'string', 'max:100'],
            'family_members.*.educational_attainment' => ['nullable', 'string', 'max:255'],
            'family_members.*.occupation_income' => ['nullable', 'string', 'max:255'],

            'valid_id_type' => [
                'required',
                Rule::in([
                    'PhilHealth ID',
                    'Philippine Identification (PhilID/ePhilID)',
                    'Senior Citizen ID',
                    'PWD ID',
                    'Driver’s License',
                    'Passport',
                    'Voter’s ID / Voter’s Certification',
                    'SSS ID',
                    'GSIS ID',
                    'Postal ID',
                    'PRC ID',
                    'UMID',
                    'Other',
                ]),
            ],
            'valid_id_type_other' => ['required_if:valid_id_type,Other', 'nullable', 'string', 'max:100'],
            'valid_id_owner' => ['required', Rule::in(['Beneficiary', 'Representative'])],
            'documents' => ['required', 'array:medical_certificate,hospital_bill,valid_id,certificate_of_indigency'],
            'documents.medical_certificate.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'documents.hospital_bill.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'documents.valid_id.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'documents.certificate_of_indigency.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $data['representative_relationship'] = ($data['relationship_to_client'] ?? null) === 'Other' ? ($data['relationship_to_client_other'] ?? 'Other') : ($data['relationship_to_client'] ?? null);

        if (($data['client_mode'] ?? null) === 'someone_else' && ($data['client_record_mode'] ?? null) === 'existing' && empty($data['existing_client_id']) && blank($data['existing_client_code'] ?? null)) {
            throw ValidationException::withMessages(['existing_client_code' => 'Select a beneficiary already connected to your account or enter the PSWDO beneficiary code.']);
        }

        if ($data['client_mode'] === 'self' && $data['valid_id_owner'] !== 'Beneficiary') {
            throw ValidationException::withMessages(['valid_id_owner' => 'For an application for yourself, the uploaded ID must belong to the beneficiary.']);
        }
        if ($data['client_mode'] === 'someone_else' && $data['valid_id_owner'] !== 'Representative') {
            throw ValidationException::withMessages(['valid_id_owner' => 'When applying on behalf of someone else, upload the representative’s valid ID.']);
        }

        // Normalize the fixed applicant document fields to the existing storage format.
        // The server supplies the document names; applicants cannot rename required documents.
        $data['documents'] = [
            ['type' => 'Medical Certificate', 'file' => $data['documents']['medical_certificate']['file']],
            ['type' => 'Hospital Bill / Statement of Account', 'file' => $data['documents']['hospital_bill']['file']],
            ['type' => 'Valid ID (' . $data['valid_id_owner'] . ') - ' . ($data['valid_id_type'] === 'Other' ? trim((string) $data['valid_id_type_other']) : $data['valid_id_type']), 'file' => $data['documents']['valid_id']['file']],
            ['type' => 'Certificate of Indigency', 'file' => $data['documents']['certificate_of_indigency']['file']],
        ];

        if (in_array('Other', $data['special_classifications'] ?? [], true) && blank($data['special_classification_other'] ?? null)) {
            throw ValidationException::withMessages([
                'special_classification_other' => 'Please specify the other social/special classification.',
            ]);
        }

        foreach ($data['family_members'] ?? [] as $index => $member) {
            $name = trim((string) ($member['name'] ?? ''));
            $relationship = trim((string) ($member['relationship_to_client'] ?? ''));

            if ($name === '' && $relationship === '') {
                continue;
            }

            if ($name === '' || $relationship === '') {
                throw ValidationException::withMessages([
                    "family_members.{$index}.name" => 'Please provide both the family member name and relationship, or remove the blank row.',
                ]);
            }
        }

        $relationship = $data['client_mode'] === 'self'
            ? 'Self'
            : ($data['relationship_to_client'] === 'Other'
                ? $data['relationship_to_client_other']
                : $data['relationship_to_client']);

        $resolveOther = fn (string $field): ?string =>
            blank($data[$field] ?? null)
                ? null
                : (($data[$field] ?? null) === 'Other'
                    ? ($data[$field . '_other'] ?? null)
                    : $data[$field]);

        $religion = ($data['religion'] ?? null) === 'Other'
            ? ($data['religion_other'] ?? null)
            : ($data['religion'] ?? null);

        $civilStatus = ($data['civil_status'] ?? null) === 'Other'
            ? ($data['civil_status_other'] ?? null)
            : ($data['civil_status'] ?? null);

        $education = ($data['educational_attainment'] ?? null) === 'Other'
            ? ($data['educational_attainment_other'] ?? null)
            : ($data['educational_attainment'] ?? null);

        $specialClassifications = $data['special_classifications'] ?? [];
        if (in_array('Other', $specialClassifications, true)) {
            $specialClassifications = array_values(array_filter($specialClassifications, fn ($value) => $value !== 'Other'));
            if (! blank($data['special_classification_other'] ?? null)) {
                $specialClassifications[] = 'Other: ' . $data['special_classification_other'];
            }
        }

        $clientMode = $data['client_mode'];
        $clientRecordMode = $data['client_record_mode'] ?? null;
        if (($data['client_mode'] === 'self' || ($data['client_record_mode'] ?? null) === 'new') && \Carbon\Carbon::parse($data['birthdate'])->age >= 18 && blank($data['contact_number'] ?? null)) {
            throw ValidationException::withMessages(['contact_number' => 'A beneficiary who is 18 or older must provide a Philippine mobile number.']);
        }
        $data['address'] = trim(implode(', ', array_filter([$data['address_house_street'] ?? null, $data['address_barangay'] ?? null, $data['address_municipality'] ?? null, $data['address_province'] ?? null, $data['address_zip'] ?? null])));
        $representativeFullName = trim(implode(' ', array_filter([$data['representative_first_name'] ?? null, $data['representative_middle_name'] ?? null, $data['representative_last_name'] ?? null, $data['representative_suffix'] ?? null])));
        $firstName = trim((string) ($data['first_name'] ?? ''));
        $middleName = trim((string) ($data['middle_name'] ?? ''));
        $lastName = trim((string) ($data['last_name'] ?? ''));
        $suffix = trim((string) ($data['suffix'] ?? ''));
        $fullName = trim(implode(' ', array_filter([$firstName, $middleName, $lastName, $suffix], fn ($v) => $v !== '')));

        $application = DB::transaction(function () use (
            $data,
            $user,
            $relationship,
            $resolveOther,
            $religion,
            $specialClassifications,
            $civilStatus,
            $education,
            $clientMode,
            $clientRecordMode,
            $firstName, $middleName, $lastName, $suffix, $fullName, $representativeFullName
        ) {
            if ($clientMode === 'someone_else' && $clientRecordMode === 'existing') {
                if (! empty($data['existing_client_id'])) {
                    $client = Client::query()->whereKey($data['existing_client_id'])
                        ->whereHas('applications', fn ($q) => $q->where('user_id', $user->id))->first();
                } else {
                    $client = Client::query()->where('client_code', strtoupper(trim((string) $data['existing_client_code'])))->first();
                }

                if (! $client) {
                    throw ValidationException::withMessages([
                        'existing_client_code' => 'The selected beneficiary could not be found. Check the PSWDO beneficiary code or contact PSWDO personnel.',
                    ]);
                }
            } elseif ($clientMode === 'self') {
                $client = Client::query()
                    ->whereHas('applications', fn ($q) => $q->where('user_id', $user->id)->where('relationship_to_client', 'Self'))
                    ->first();

                if (! $client) {
                    $possibleMatch = BeneficiaryIdentityMatcher::findPossibleMatch($fullName, $data['birthdate']);
                    if ($possibleMatch) {
                        throw ValidationException::withMessages(['first_name' => 'A possible beneficiary record already exists with this name and birthdate. Please contact PSWDO personnel to verify the record before creating a duplicate.']);
                    }
                    $client = Client::create([
                        'client_code' => 'CL-' . strtoupper(Str::random(8)),
                        'full_name' => $fullName,
                        'first_name' => $firstName, 'middle_name' => $middleName ?: null, 'last_name' => $lastName, 'suffix' => $suffix ?: null,
                        'contact_number' => $data['contact_number'] ?? null,
                        'address' => $data['address'],
                        'address_house_street' => $data['address_house_street'] ?? null, 'address_barangay' => $data['address_barangay'] ?? null, 'address_municipality' => $data['address_municipality'] ?? null, 'address_province' => $data['address_province'] ?? null, 'address_zip' => $data['address_zip'] ?? null,
                        'birthdate' => $data['birthdate'],
                        'sex' => $data['sex'],
                        'civil_status' => $civilStatus,
                        'religion' => $religion,
                        'birthplace' => $data['birthplace'] ?? null,
                        'educational_attainment' => $education ?? null,
                    ]);
                }
            } else {
                $duplicateClient = Client::query()
                    ->whereRaw('LOWER(full_name) = ?', [strtolower($fullName)])
                    ->whereDate('birthdate', $data['birthdate'])
                    ->first();

                if ($duplicateClient) {
                    throw ValidationException::withMessages([
                        'client_record_mode' => 'A possible beneficiary match already exists with this name and birthdate. Choose Existing Beneficiary and enter the PSWDO beneficiary code, or ask PSWDO personnel to verify the record.',
                    ]);
                }

                $client = Client::create([
                    'client_code' => 'CL-' . strtoupper(Str::random(8)),
                    'full_name' => $fullName,
                    'first_name' => $firstName, 'middle_name' => $middleName ?: null, 'last_name' => $lastName, 'suffix' => $suffix ?: null,
                    'contact_number' => $data['contact_number'] ?? null,
                    'address' => $data['address'],
                    'address_house_street' => $data['address_house_street'] ?? null, 'address_barangay' => $data['address_barangay'] ?? null, 'address_municipality' => $data['address_municipality'] ?? null, 'address_province' => $data['address_province'] ?? null, 'address_zip' => $data['address_zip'] ?? null,
                    'birthdate' => $data['birthdate'],
                    'sex' => $data['sex'],
                    'civil_status' => $civilStatus,
                    'religion' => $religion,
                    'birthplace' => $data['birthplace'] ?? null,
                    'educational_attainment' => $education ?? null,
                ]);
            }

            $latestApplication = $client->applications()->latest('created_at')->first();
            $activeStatuses = ['submitted', 'checking', 'for_compliance', 'rechecking', 'verified', 'approved_for_endorsement'];
            if ($client->applications()->where(function ($query) use ($activeStatuses) { $query->whereIn('status', $activeStatuses)->orWhere(fn ($q) => $q->where('status', 'pgo_funding')->whereNull('assistance_received_at')); })->exists()) {
                throw ValidationException::withMessages(['client_mode' => 'This beneficiary already has an application that is still being processed. Resolve the existing application before submitting another.']);
            }
            $latestFunding = $client->applications()->whereNotNull('assistance_received_at')->latest('assistance_received_at')->first();
            if ($latestFunding?->nextReapplicationDate() && now()->lt($latestFunding->nextReapplicationDate())) {
                throw ValidationException::withMessages(['client_mode' => 'This beneficiary is not yet eligible to reapply. The three-month waiting period begins when the beneficiary confirms receipt of assistance.']);
            }
            // Strict-chain rule: a representative cannot apply for themselves while the three-month period for a beneficiary they represented is running. They may still represent other eligible beneficiaries.
            if ($clientMode === 'self') {
                $selfIdentityKey = hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($fullName))).'|'.($data['birthdate'] ?? '').'|'.($data['sex'] ?? ''));
                $representativeFunding = Application::query()
                    ->where(function ($q) use ($user, $selfIdentityKey) { $q->where('representative_user_id', $user->id)->orWhere('representative_identity_key', $selfIdentityKey); })
                    ->whereNotNull('assistance_received_at')
                    ->where('assistance_received_at', '>', now()->subMonthsNoOverflow(3))
                    ->exists();
                if ($representativeFunding) {
                    throw ValidationException::withMessages(['client_mode' => 'You cannot apply for yourself during the three-month period following confirmed receipt of assistance by a beneficiary you represented. You may still apply on behalf of another eligible beneficiary.']);
                }
            }

            $application = Application::create([
                'user_id' => $user->id,
                'created_by_user_id' => $user->id,
                'submission_channel' => 'portal',
                'representative_name' => $clientMode === 'someone_else' ? $representativeFullName : null,
                'representative_contact_number' => $clientMode === 'someone_else' ? ($data['representative_contact_number'] ?? null) : null,
                'representative_first_name' => $clientMode === 'someone_else' ? ($data['representative_first_name'] ?? null) : null,
                'representative_middle_name' => $clientMode === 'someone_else' ? ($data['representative_middle_name'] ?? null) : null,
                'representative_last_name' => $clientMode === 'someone_else' ? ($data['representative_last_name'] ?? null) : null,
                'representative_suffix' => $clientMode === 'someone_else' ? ($data['representative_suffix'] ?? null) : null,
                'representative_birthdate' => $clientMode === 'someone_else' ? ($data['representative_birthdate'] ?? null) : null,
                'representative_sex' => $clientMode === 'someone_else' ? ($data['representative_sex'] ?? null) : null,
                'representative_civil_status' => $clientMode === 'someone_else' ? (($data['representative_civil_status'] ?? null) === 'Other' ? 'Other: '.trim($data['representative_civil_status_other'] ?? '') : ($data['representative_civil_status'] ?? null)) : null,
                'representative_relationship' => $clientMode === 'someone_else' ? ($data['representative_relationship'] ?? null) : null,
                'representative_address_house_street' => $clientMode === 'someone_else' ? ($data['representative_address_house_street'] ?? null) : null,
                'representative_address_barangay' => $clientMode === 'someone_else' ? ($data['representative_address_barangay'] ?? null) : null,
                'representative_address_municipality' => $clientMode === 'someone_else' ? ($data['representative_address_municipality'] ?? null) : null,
                'representative_address_province' => $clientMode === 'someone_else' ? ($data['representative_address_province'] ?? null) : null,
                'representative_address_zip' => $clientMode === 'someone_else' ? ($data['representative_address_zip'] ?? null) : null,
                'representative_identity_key' => $clientMode === 'someone_else' ? hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($representativeFullName))).'|'.($data['representative_birthdate'] ?? '').'|'.($data['representative_sex'] ?? '')) : null,
                'representative_user_id' => $clientMode === 'someone_else' ? $user->id : null,
                'client_id' => $client->id,
                'relationship_to_client' => $relationship,
                'reference_number' => 'MA-' . now()->format('Y') . '-' . strtoupper(Str::random(6)),
                'status' => 'submitted',
                'submitted_at' => now(),
                'occupation' => $data['occupation'] ?? null,
                'income' => $data['income'] ?? null,
                'medical_assistance_purpose' => $data['medical_assistance_purpose'],
                'house_type' => $resolveOther('house_type'),
                'house_ownership' => $resolveOther('house_ownership'),
                'cooking_method' => $resolveOther('cooking_method'),
                'comfort_room' => $resolveOther('comfort_room'),
                'electricity_expense' => $data['electricity_expense'] ?? null,
                'water_expense' => $data['water_expense'] ?? null,
                'house_rental_expense' => $data['house_rental_expense'] ?? null,
                'education_expense' => $data['education_expense'] ?? null,
                'internet_expense' => $data['internet_expense'] ?? null,
                'food_expense' => $data['food_expense'] ?? null,
                'clothing_expense' => $data['clothing_expense'] ?? null,
                'other_expense' => $data['other_expense'] ?? null,
                'other_expense_specify' => $data['other_expense_specify'] ?? null,
                'special_classifications' => $specialClassifications,
                'attested' => true,
                'attested_at' => now(),
            ]);

            foreach ($data['family_members'] ?? [] as $member) {
                if (blank($member['name'] ?? null)) {
                    continue;
                }
                $application->familyMembers()->create($member);
            }

            foreach ($data['documents'] as $document) {
                $file = $document['file'];
                $path = $file->store((string) $application->id, 'private_documents');

                $application->documents()->create([
                    'document_type' => $document['type'],
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);
            }

            $application->statusHistories()->create([
                'user_id' => $user->id,
                'from_status' => null,
                'to_status' => 'submitted',
                'action' => 'Application submitted',
                'remarks' => null,
            ]);

            return $application;
        });

        return redirect()->route('applicant.portal')->with(
            'success',
            "Application {$application->reference_number} was submitted successfully."
        );
    }
}
