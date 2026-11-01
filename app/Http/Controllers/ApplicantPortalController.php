<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicantPortalController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();

        $applications = $user->applications()
            ->with(['client', 'documents', 'familyMembers', 'statusHistories.user', 'assignedSocialWorker'])
            ->latest('submitted_at')
            ->get();

        $clients = $applications->pluck('client')->unique('id')->values();
        $clientSummaries = $clients->map(function ($client) use ($applications, $user) {
            $clientApplications = $client->applications()->with('statusHistories.user')->latest('created_at')->get();
            // Keep the portal's clickable/current application tied to this account;
            // use beneficiary-wide history only for eligibility calculations.
            $latest = $applications->where('client_id', $client->id)->sortByDesc('created_at')->first() ?? $clientApplications->first();
            $funded = $clientApplications->whereNotNull('assistance_received_at')->sortByDesc('assistance_received_at')->first();
            $nextDate = $funded?->nextReapplicationDate();

            $beneficiaryIdentityKey = hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($client->full_name))).'|'.$client->birthdate?->format('Y-m-d').'|'.$client->sex);
            $representativeRestriction = Application::query()->where(function ($q) use ($user, $beneficiaryIdentityKey) { $q->where('representative_user_id', $user->id)->orWhere('representative_identity_key', $beneficiaryIdentityKey); })->whereNotNull('assistance_received_at')->where('assistance_received_at', '>', now()->subMonthsNoOverflow(3))->exists();
            $latestSelfApplication = $clientApplications->where('user_id', $user->id)->where('relationship_to_client', 'Self')->sortByDesc('created_at')->first();
            return [
                'client' => $client,
                'latest' => $latest,
                'nextDate' => $nextDate,
                'eligible' => ($nextDate ? now()->gte($nextDate) : true) && ! $client->applications()->where(function ($q) { $q->whereIn('status', ['submitted','checking','for_compliance','rechecking','verified','approved_for_endorsement'])->orWhere(fn ($stage) => $stage->where('status', 'pgo_funding')->whereNull('assistance_received_at')); })->exists() && ! $client->applications()->where('unresolved_case', true)->exists() && ! ($latestSelfApplication && $representativeRestriction),
            ];
        });

        return view('applicant.portal', [
            'applications' => $applications,
            'clientSummaries' => $clientSummaries,
        ]);
    }
}
