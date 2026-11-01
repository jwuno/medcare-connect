<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicantPwaController extends Controller
{
    public function requirements(): View
    {
        $requirements = ['Medical Assistance' => [
            'Medical Certificate or clinical abstract',
            'Hospital Bill / Statement of Account',
            'Valid ID (select whose ID and type when applying)',
            'Certificate of Indigency (mandatory for every application)',
            'Additional documents, such as a PGO/PCO letter, only if specifically requested by PSWDO during compliance',
        ]];
        return view('applicant.pwa.requirements', compact('requirements'));
    }

    public function status(): View
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();
        $applications = $user->applications()->with(['client', 'statusHistories'])->latest('submitted_at')->get();
        return view('applicant.pwa.status', compact('applications'));
    }

    public function notifications(): View
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();
        $applications = $user->applications()->with('client')->latest('updated_at')->get();
        $notifications = $applications->map(function (Application $app) {
            if ($app->status === 'pgo_funding' && ! $app->assistance_received_at) {
                return ['title' => 'Assistance receipt confirmation required', 'message' => "Please wait for the PGO to call. Once {$app->client->full_name} has actually received assistance for {$app->reference_number}, confirm receipt in your dashboard to start the three-month reapplication period.", 'date' => $app->updated_at];
            }
            if (in_array($app->status, ['submitted', 'for_compliance'], true)) {
                $deadline = $app->status === 'for_compliance' ? $app->compliance_requested_at?->copy()->addDays(7) : $app->submitted_at?->copy()->addDays(7);
                return ['title' => 'Application action deadline', 'message' => "Application {$app->reference_number} for {$app->client->full_name} is subject to a seven-day deadline. Current deadline: ".($deadline?->format('M d, Y h:i A') ?? 'Not available').'.', 'date' => $app->updated_at];
            }
            return ['title' => $app->applicantStatus(), 'message' => "Application {$app->reference_number} for {$app->client->full_name} is currently {$app->applicantStatus()}.", 'date' => $app->updated_at];
        });
        return view('applicant.pwa.notifications', compact('notifications'));
    }

    public function reapplicationEligibility(): View
    {
        /** @var User $user */
        $user = Auth::guard('applicant')->user();
        $clients = \App\Models\Client::query()
            ->whereHas('applications', fn ($q) => $q->where('user_id', $user->id))
            ->with(['applications' => fn ($q) => $q->latest('created_at')])
            ->orderBy('full_name')->get();
        $identityKeys = $clients->map(fn ($client) => hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($client->full_name))).'|'.$client->birthdate?->format('Y-m-d').'|'.$client->sex))->all();
        $restrictedIdentityKeys = Application::query()->where(function ($q) use ($user, $identityKeys) { $q->where('representative_user_id', $user->id)->orWhereIn('representative_identity_key', $identityKeys); })->whereNotNull('assistance_received_at')->where('assistance_received_at', '>', now()->subMonthsNoOverflow(3))->pluck('representative_identity_key')->all();
        $representativeAccountRestricted = Application::query()->where('representative_user_id', $user->id)->whereNotNull('assistance_received_at')->where('assistance_received_at', '>', now()->subMonthsNoOverflow(3))->exists();
        $representativeRestrictedClientIds = $clients->filter(fn ($client) => in_array(hash('sha256', mb_strtolower(preg_replace('/\\s+/', ' ', trim($client->full_name))).'|'.$client->birthdate?->format('Y-m-d').'|'.$client->sex), $restrictedIdentityKeys, true))->pluck('id')->all();
        return view('applicant.pwa.reapplication', compact('clients', 'user', 'representativeRestrictedClientIds', 'representativeAccountRestricted'));
    }
}
