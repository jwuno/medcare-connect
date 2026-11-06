<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Client;
use App\Models\User;
use App\Services\BeneficiaryIdentityMatcher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PersonnelApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Application::query()->with([
            'client',
            'assignedSocialWorker',
            'user',
            'creator',
        ]);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('client', fn ($client) =>
                        $client->where('full_name', 'like', "%{$search}%")
                    )
                    ->orWhereHas('client', fn ($client) =>
                        $client->where('contact_number', 'like', "%{$search}%")
                    );
            });
        }

        $processes = [
            'checking' => [
                'submitted',
                'checking',
                'for_compliance',
                'rechecking',
            ],
            'verified' => ['verified'],
            'endorsement' => ['approved_for_endorsement'],
            'pgo' => ['pgo_funding'],
        ];

        if (
            $request->filled('process')
            && isset($processes[$request->string('process')->toString()])
        ) {
            $query->whereIn(
                'status',
                $processes[$request->string('process')->toString()]
            );
        } elseif (
            $request->filled('status')
            && in_array($request->status, Application::STATUSES, true)
        ) {
            $query->where('status', $request->status);
        }

        return view('personnel.applications.index', [
            'applications' => $query
                ->latest('submitted_at')
                ->paginate(15)
                ->withQueryString(),

            'statuses' => Application::STATUSES,
        ]);
    }

    public function printGis(Application $application): View
    {
        $application->load([
            'client',
            'familyMembers',
            'documents',
            'assignedSocialWorker',
        ]);

        return view('personnel.applications.print-gis', compact('application'));
    }

    public function createWalkIn(): View
    {
        return view('personnel.applications.walk-in-create');
    }

    public function storeWalkIn(Request $request): RedirectResponse
    {
        /** @var User|null $personnel */
        $personnel = Auth::guard('personnel')->user();

        abort_unless(
            $personnel
            && in_array($personnel->role, ['personnel', 'supervisor'], true),
            403
        );

        $data = $request->validate([
            // BENEFICIARY INFORMATION
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:30'],

            'birthdate' => ['required', 'date', 'before_or_equal:today'],
            'sex' => ['required', 'in:Male,Female'],

            'civil_status' => [
                'required',
                Rule::in([
                    'Single',
                    'Married',
                    'Widowed',
                    'Separated',
                    'Divorced/Annulled',
                    'Other',
                ]),
            ],

            'civil_status_other' => [
                'required_if:civil_status,Other',
                'nullable',
                'string',
                'max:100',
            ],

            'contact_number' => [
                'nullable',
                'regex:/^09[0-9]{9}$/',
            ],

            // BENEFICIARY ADDRESS
            'address_house_street' => ['required', 'string', 'max:255'],
            'address_barangay' => ['required', 'string', 'max:150'],
            'address_municipality' => ['required', 'string', 'max:150'],
            'address_province' => ['required', 'string', 'max:150'],
            'address_zip' => ['nullable', 'digits:4'],

            // REPRESENTATIVE INFORMATION
            'has_representative' => [
                'required',
                Rule::in(['yes', 'no']),
            ],

            'representative_first_name' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:100',
            ],

            'representative_middle_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'representative_last_name' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:100',
            ],

            'representative_suffix' => [
                'nullable',
                'string',
                'max:30',
            ],

            'representative_birthdate' => [
                'required_if:has_representative,yes',
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'representative_sex' => [
                'required_if:has_representative,yes',
                'nullable',
                Rule::in(['Male', 'Female']),
            ],

            'representative_civil_status' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:100',
            ],

            'representative_civil_status_other' => [
                'required_if:representative_civil_status,Other',
                'nullable',
                'string',
                'max:100',
            ],

            'representative_relationship' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:100',
            ],

            'representative_contact_number' => [
                'required_if:has_representative,yes',
                'nullable',
                'regex:/^09[0-9]{9}$/',
            ],

            'representative_address_house_street' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:255',
            ],

            'representative_address_barangay' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:150',
            ],

            'representative_address_municipality' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:150',
            ],

            'representative_address_province' => [
                'required_if:has_representative,yes',
                'nullable',
                'string',
                'max:150',
            ],

            'representative_address_zip' => [
                'nullable',
                'digits:4',
            ],

            // MEDICAL ASSISTANCE
            'medical_assistance_purpose' => [
                'required',
                'string',
                'max:2000',
            ],

            // HOUSEHOLD INFORMATION
            'house_type' => ['required', 'string', 'max:100'],
            'house_type_other' => [
                'required_if:house_type,Other',
                'nullable',
                'string',
                'max:100',
            ],

            'house_ownership' => ['required', 'string', 'max:100'],
            'house_ownership_other' => [
                'required_if:house_ownership,Other',
                'nullable',
                'string',
                'max:100',
            ],

            'cooking_method' => ['required', 'string', 'max:100'],
            'cooking_method_other' => [
                'required_if:cooking_method,Other',
                'nullable',
                'string',
                'max:100',
            ],

            'comfort_room' => ['required', 'string', 'max:100'],
            'comfort_room_other' => [
                'required_if:comfort_room,Other',
                'nullable',
                'string',
                'max:100',
            ],

            // MONTHLY EXPENSES
            'electricity_expense' => ['required', 'numeric', 'min:0'],
            'water_expense' => ['required', 'numeric', 'min:0'],
            'house_rental_expense' => ['required', 'numeric', 'min:0'],
            'education_expense' => ['required', 'numeric', 'min:0'],
            'internet_expense' => ['required', 'numeric', 'min:0'],
            'food_expense' => ['required', 'numeric', 'min:0'],
            'clothing_expense' => ['required', 'numeric', 'min:0'],
            'other_expense' => ['required', 'numeric', 'min:0'],
            'other_expense_specify' => [
                'nullable',
                'string',
                'max:255',
            ],

            // SPECIAL CLASSIFICATIONS
            'special_classifications' => [
                'required',
                'array',
                'min:1',
            ],

            'special_classifications.*' => [
                'required',
                'string',
                'max:255',
            ],

            'special_classification_other' => [
                'required_if:special_classifications.0,Other',
                'nullable',
                'string',
                'max:255',
            ],

            // VALID ID
            'valid_id_owner' => [
                'required',
                Rule::in(['Beneficiary', 'Representative']),
            ],

            'valid_id_type' => [
                'required',
                'string',
                'max:100',
            ],

            'valid_id_type_other' => [
                'required_if:valid_id_type,Other',
                'nullable',
                'string',
                'max:100',
            ],

            // PHYSICAL DOCUMENTS RECEIVED
            'documents_received' => [
                'required',
                'array',
            ],

            'documents_received.medical_certificate' => [
                'required',
                'accepted',
            ],

            'documents_received.hospital_bill' => [
                'required',
                'accepted',
            ],

            'documents_received.valid_id' => [
                'required',
                'accepted',
            ],

            'documents_received.certificate_of_indigency' => [
                'required',
                'accepted',
            ],
        ]);

        // An adult beneficiary must provide a Philippine mobile number.
        if (
            Carbon::parse($data['birthdate'])->age >= 18
            && blank($data['contact_number'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'contact_number' => 'A beneficiary who is 18 or older must provide a Philippine mobile number.',
            ]);
        }

        // BENEFICIARY ADDRESS
        $data['address'] = trim(implode(', ', array_filter([
            $data['address_house_street'],
            $data['address_barangay'],
            $data['address_municipality'],
            $data['address_province'],
            $data['address_zip'] ?? null,
        ])));

        // REPRESENTATIVE
        $representativeFullName = trim(implode(' ', array_filter([
            $data['representative_first_name'] ?? null,
            $data['representative_middle_name'] ?? null,
            $data['representative_last_name'] ?? null,
            $data['representative_suffix'] ?? null,
        ])));

        $data['relationship_to_client'] =
            $data['has_representative'] === 'yes'
                ? ($data['representative_relationship'] ?? 'Other')
                : 'Self';

        if (
            $data['has_representative'] === 'yes'
            && $data['valid_id_owner'] !== 'Representative'
        ) {
            throw ValidationException::withMessages([
                'valid_id_owner' => 'For a represented walk-in application, the representative’s valid ID must be recorded.',
            ]);
        }

        if (
            $data['has_representative'] === 'no'
            && $data['valid_id_owner'] !== 'Beneficiary'
        ) {
            throw ValidationException::withMessages([
                'valid_id_owner' => 'For a direct walk-in application, the beneficiary’s valid ID must be recorded.',
            ]);
        }

        // BENEFICIARY NAME
        $first = trim($data['first_name']);
        $middle = trim((string) ($data['middle_name'] ?? ''));
        $last = trim($data['last_name']);
        $suffix = trim((string) ($data['suffix'] ?? ''));

        $fullName = trim(implode(' ', array_filter([
            $first,
            $middle,
            $last,
            $suffix,
        ], fn ($value) => $value !== '')));

        $application = DB::transaction(function () use (
            $data,
            $personnel,
            $first,
            $middle,
            $last,
            $suffix,
            $fullName,
            $representativeFullName
        ) {
            // CHECK FOR POSSIBLE EXISTING BENEFICIARY
            $client = BeneficiaryIdentityMatcher::findPossibleMatch(
                $fullName,
                $data['birthdate']
            );

            if ($client) {
                if (
                    $client->birthdate?->age >= 18
                    && blank($client->contact_number)
                    && blank($data['contact_number'] ?? null)
                ) {
                    throw ValidationException::withMessages([
                        'contact_number' => 'A beneficiary who is 18 or older must provide a Philippine mobile number.',
                    ]);
                }

                if (
                    blank($client->contact_number)
                    && filled($data['contact_number'] ?? null)
                ) {
                    $client->update([
                        'contact_number' => $data['contact_number'],
                    ]);
                }

                // Prevent another active application for the same beneficiary.
                if (
                    $client->applications()
                        ->where(function ($query) {
                            $query->whereIn('status', [
                                'submitted',
                                'checking',
                                'for_compliance',
                                'rechecking',
                                'verified',
                                'approved_for_endorsement',
                            ])->orWhere(function ($q) {
                                $q->where('status', 'pgo_funding')
                                    ->whereNull('assistance_received_at');
                            });
                        })
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        'birthdate' => 'This beneficiary already has an application that is still being processed.',
                    ]);
                }

                // Check the beneficiary's confirmed assistance receipt date.
                $funded = $client->applications()
                    ->whereNotNull('assistance_received_at')
                    ->latest('assistance_received_at')
                    ->first();

                if (
                    $funded?->nextReapplicationDate()
                    && now()->lt($funded->nextReapplicationDate())
                ) {
                    throw ValidationException::withMessages([
                        'birthdate' => 'This beneficiary is not yet eligible to reapply. The three-month period begins when the beneficiary confirms receipt of assistance.',
                    ]);
                }
            } else {
                $client = Client::create([
                    'client_code' => 'CL-' . strtoupper(Str::random(8)),
                    'full_name' => $fullName,
                    'first_name' => $first,
                    'middle_name' => $middle ?: null,
                    'last_name' => $last,
                    'suffix' => $suffix ?: null,
                    'birthdate' => $data['birthdate'],
                    'sex' => $data['sex'],
                    'civil_status' => $data['civil_status'] === 'Other'
                        ? 'Other: ' . trim($data['civil_status_other'])
                        : $data['civil_status'],
                    'contact_number' => $data['contact_number'] ?? null,
                    'address' => $data['address'],
                    'address_house_street' => $data['address_house_street'],
                    'address_barangay' => $data['address_barangay'],
                    'address_municipality' => $data['address_municipality'],
                    'address_province' => $data['address_province'],
                    'address_zip' => $data['address_zip'] ?? null,
                ]);
            }

            // Check the self-application restriction against recent
            // assistance received by someone represented by this person.
            if ($data['has_representative'] === 'no') {
                $beneficiaryIdentityKey = hash(
                    'sha256',
                    mb_strtolower(
                        preg_replace('/\s+/', ' ', trim($fullName))
                    ) . '|' . $data['birthdate'] . '|' . $data['sex']
                );

                $restricted = Application::query()
                    ->where(
                        'representative_identity_key',
                        $beneficiaryIdentityKey
                    )
                    ->whereNotNull('assistance_received_at')
                    ->where(
                        'assistance_received_at',
                        '>',
                        now()->subMonthsNoOverflow(3)
                    )
                    ->exists();

                if ($restricted) {
                    throw ValidationException::withMessages([
                        'birthdate' => 'This person is temporarily restricted from applying for themselves because they recently represented a beneficiary who received assistance.',
                    ]);
                }
            }

            // CREATE WALK-IN APPLICATION
            $application = Application::create([
                // Walk-in applications are attributed to the personnel
                // member who entered the record.
                'user_id' => $personnel->id,
                'created_by_user_id' => $personnel->id,
                'submission_channel' => 'walk_in',

                // REPRESENTATIVE DETAILS
                'representative_name' => $data['has_representative'] === 'yes'
                    ? $representativeFullName
                    : null,

                'representative_contact_number' =>
                    $data['has_representative'] === 'yes'
                        ? $data['representative_contact_number']
                        : null,

                'representative_first_name' =>
                    $data['representative_first_name'] ?? null,

                'representative_middle_name' =>
                    $data['representative_middle_name'] ?? null,

                'representative_last_name' =>
                    $data['representative_last_name'] ?? null,

                'representative_suffix' =>
                    $data['representative_suffix'] ?? null,

                'representative_birthdate' =>
                    $data['representative_birthdate'] ?? null,

                'representative_sex' =>
                    $data['representative_sex'] ?? null,

                'representative_civil_status' =>
                    ($data['representative_civil_status'] ?? null) === 'Other'
                        ? 'Other: ' . trim(
                            $data['representative_civil_status_other'] ?? ''
                        )
                        : ($data['representative_civil_status'] ?? null),

                'representative_relationship' =>
                    $data['representative_relationship'] ?? null,

                'representative_address_house_street' =>
                    $data['representative_address_house_street'] ?? null,

                'representative_address_barangay' =>
                    $data['representative_address_barangay'] ?? null,

                'representative_address_municipality' =>
                    $data['representative_address_municipality'] ?? null,

                'representative_address_province' =>
                    $data['representative_address_province'] ?? null,

                'representative_address_zip' =>
                    $data['representative_address_zip'] ?? null,

                'representative_identity_key' =>
                    $data['has_representative'] === 'yes'
                        ? hash(
                            'sha256',
                            mb_strtolower(
                                preg_replace(
                                    '/\s+/',
                                    ' ',
                                    trim($representativeFullName)
                                )
                            ) . '|' . $data['representative_birthdate']
                                . '|' . $data['representative_sex']
                        )
                        : null,

                'representative_user_id' => null,

                // BENEFICIARY
                'client_id' => $client->id,
                'relationship_to_client' => $data['relationship_to_client'],

                // APPLICATION REFERENCE AND STATUS
                'reference_number' => 'MA-' . now()->format('Y') . '-'
                    . strtoupper(Str::random(6)),

                'status' => 'submitted',
                'submitted_at' => now(),

                // Personnel-created applications are assigned to the
                // personnel member who entered them. Supervisor-created
                // applications remain unassigned.
                'assigned_social_worker_id' =>
                    $personnel->role === 'personnel'
                        ? $personnel->id
                        : null,

                'assigned_at' =>
                    $personnel->role === 'personnel'
                        ? now()
                        : null,

                // MEDICAL ASSISTANCE
                'medical_assistance_purpose' =>
                    $data['medical_assistance_purpose'],

                // HOUSEHOLD INFORMATION
                'house_type' => $data['house_type'] === 'Other'
                    ? 'Other: ' . trim($data['house_type_other'])
                    : $data['house_type'],

                'house_ownership' => $data['house_ownership'] === 'Other'
                    ? 'Other: ' . trim($data['house_ownership_other'])
                    : $data['house_ownership'],

                'cooking_method' => $data['cooking_method'] === 'Other'
                    ? 'Other: ' . trim($data['cooking_method_other'])
                    : $data['cooking_method'],

                'comfort_room' => $data['comfort_room'] === 'Other'
                    ? 'Other: ' . trim($data['comfort_room_other'])
                    : $data['comfort_room'],

                // MONTHLY EXPENSES
                'electricity_expense' => $data['electricity_expense'] ?? 0,
                'water_expense' => $data['water_expense'] ?? 0,
                'house_rental_expense' => $data['house_rental_expense'] ?? 0,
                'education_expense' => $data['education_expense'] ?? 0,
                'internet_expense' => $data['internet_expense'] ?? 0,
                'food_expense' => $data['food_expense'] ?? 0,
                'clothing_expense' => $data['clothing_expense'] ?? 0,
                'other_expense' => $data['other_expense'] ?? 0,

                'other_expense_specify' =>
                    $data['other_expense_specify'] ?? null,

                'special_classifications' => collect(
                    $data['special_classifications']
                )->map(function ($value) use ($data) {
                    return $value === 'Other'
                        ? 'Other: ' . trim(
                            (string) ($data['special_classification_other'] ?? '')
                        )
                        : $value;
                })->all(),

                // ATTESTATION
                'attested' => true,
                'attested_at' => now(),
            ]);

            // RECORD PHYSICAL DOCUMENTS RECEIVED AT INTAKE.
            // No digital files are uploaded for these walk-in records.
            $types = [
                'medical_certificate' => 'Medical Certificate',

                'hospital_bill' =>
                    'Hospital Bill / Statement of Account',

                'valid_id' =>
                    'Valid ID (' . $data['valid_id_owner'] . ') - '
                    . (
                        $data['valid_id_type'] === 'Other'
                            ? trim($data['valid_id_type_other'])
                            : $data['valid_id_type']
                    )
                    . ' - Walk-in',

                'certificate_of_indigency' =>
                    'Certificate of Indigency',
            ];

            foreach ($types as $key => $type) {
                $application->documents()->create([
                    'document_type' => $type,
                    'original_name' => 'Physical copy received at intake',
                    'file_path' => 'walk-in-hard-copy/'
                        . $application->id . '/' . $key,
                    'status' => 'pending',
                    'remarks' => 'Physical copy received at intake; no digital file uploaded.',
                    'submitted_at' => now(),
                ]);
            }

            // INITIAL STATUS HISTORY
            $application->statusHistories()->create([
                'user_id' => $personnel->id,
                'from_status' => null,
                'to_status' => 'submitted',
                'action' => 'Walk-in application entered by PSWDO personnel',
                'remarks' => 'Application received in person and entered into MACMS.',
            ]);

            return $application;
        });

        return redirect()
            ->route('personnel.applications.show', $application)
            ->with('success', 'Walk-in application created successfully.');
    }
}
