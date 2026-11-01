<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PersonnelApplicationStatusController extends Controller
{

    public function update(Request $request, Application $application): RedirectResponse
    {
        /** @var User $personnel */
        $personnel = Auth::guard('personnel')->user();
        if (! $personnel) abort(403);

        if ($personnel->role !== 'admin' && (int) $application->assigned_social_worker_id !== (int) $personnel->id) {
            return back()->withErrors(['status' => 'This case is assigned to another PSWDO personnel.']);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved_for_endorsement', 'pgo_funding', 'rejected', 'withdrawn', 'cancelled'])],
            'remarks' => ['required', 'string', 'min:3', 'max:2000'],
            'confirmed' => ['accepted'],
        ]);

        $current = $application->status;
        $new = $data['status'];
        $closeStatuses = ['rejected', 'withdrawn', 'cancelled'];
        $transitions = [
            'submitted' => $closeStatuses,
            'checking' => $closeStatuses,
            'for_compliance' => $closeStatuses,
            'rechecking' => $closeStatuses,
            'verified' => ['approved_for_endorsement', ...$closeStatuses],
            'approved_for_endorsement' => ['pgo_funding', 'cancelled', 'withdrawn'],
            'pgo_funding' => [],
            'rejected' => [],
            'withdrawn' => [],
            'cancelled' => [],
        ];

        if ($new !== $current && ! in_array($new, $transitions[$current] ?? [], true)) {
            return back()->withErrors(['status' => 'Checking, compliance, rechecking, and verification statuses are updated automatically from document checking.']);
        }

        DB::transaction(function () use ($application, $current, $new, $data, $personnel, $request) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== $current) abort(409, 'The application stage changed in another session. Refresh and review the current stage.');
            $updates = ['status' => $new];
            if ($new === 'pgo_funding' && $current !== 'pgo_funding' && ! $locked->pgo_funded_at) {
                $updates['pgo_funded_at'] = now();
            }
            $locked->update($updates);
            if ($new !== $current) {
                $locked->statusHistories()->create([
                    'user_id' => $personnel->id,
                    'from_status' => $current,
                    'to_status' => $new,
                    'action' => 'Application stage changed',
                    'remarks' => $data['remarks'],
                ]);
                AuditLog::create(['user_id'=>$personnel->id,'event'=>'application.stage_changed','target_type'=>'application','target_id'=>$application->id,'metadata'=>['from'=>$current,'to'=>$new,'remarks'=>$data['remarks']],'ip_address'=>$request->ip()]);
            }
        });

        return back()->with('status_success', in_array($new, ['rejected', 'withdrawn', 'cancelled'], true) ? 'Application closed. No new three-month waiting period was started because it did not reach Awaiting for Assistance Release; any unresolved-case flag remains in force.' : 'Application stage updated successfully.');
    }
    public function correctAssistanceConfirmation(Request $request, Application $application): RedirectResponse
    {
        $personnel = Auth::guard('personnel')->user();
        abort_unless($personnel && in_array($personnel->role, ['personnel', 'supervisor', 'admin'], true), 403);
        if ($personnel->role === 'personnel' && (int) $application->assigned_social_worker_id !== (int) $personnel->id) return back()->withErrors(['assistance_confirmation' => 'Only the assigned personnel may correct this confirmation.']);
        $data = $request->validate(['action' => ['required', Rule::in(['reverse', 'confirm'])], 'remarks' => ['required', 'string', 'min:5', 'max:2000']]);
        DB::transaction(function () use ($application, $personnel, $data, $request) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status === 'pgo_funding', 422, 'Only applications awaiting assistance release can have receipt confirmation corrected.');
            if ($data['action'] === 'reverse') {
                $locked->update(['assistance_received_at' => null, 'assistance_confirmed_by' => null, 'assistance_confirmation_reversed_at' => now(), 'assistance_confirmation_remarks' => trim($data['remarks'])]);
                $action = 'Assistance receipt confirmation reversed';
            } else {
                $locked->update(['assistance_received_at' => now(), 'assistance_confirmed_by' => $personnel->id, 'assistance_confirmation_reversed_at' => null, 'assistance_confirmation_remarks' => trim($data['remarks'])]);
                $action = 'Assistance receipt confirmed by PSWDO personnel';
            }
            $locked->statusHistories()->create(['user_id' => $personnel->id, 'from_status' => 'pgo_funding', 'to_status' => 'pgo_funding', 'action' => $action, 'remarks' => trim($data['remarks'])]);
            AuditLog::create(['user_id'=>$personnel->id,'event'=>'application.assistance_confirmation_corrected','target_type'=>'application','target_id'=>$locked->id,'metadata'=>['action'=>$data['action'],'remarks'=>trim($data['remarks'])],'ip_address'=>$request->ip()]);
        });
        return back()->with('status_success', $data['action'] === 'reverse' ? 'Assistance receipt confirmation reversed. The eligibility countdown has been cleared.' : 'Assistance receipt confirmed. The three-month eligibility countdown has started.');
    }

    public function updateUnresolvedCase(Request $request, Application $application): RedirectResponse
    {
        /** @var User|null $personnel */
        $personnel = Auth::guard('personnel')->user();
        abort_unless($personnel && in_array($personnel->role, ['personnel', 'supervisor', 'admin'], true), 403);
        if ($personnel->role === 'personnel' && (int) $application->assigned_social_worker_id !== (int) $personnel->id) {
            return back()->withErrors(['unresolved_case' => 'Only the assigned personnel may update this beneficiary case flag.']);
        }
        $data = $request->validate(['action' => ['required', Rule::in(['mark', 'resolve'])], 'remarks' => ['required', 'string', 'min:3', 'max:2000']]);
        DB::transaction(function () use ($application, $personnel, $data, $request) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            $isUnresolved = $data['action'] === 'mark';
            $locked->update([
                'unresolved_case' => $isUnresolved,
                'unresolved_case_cleared_at' => $isUnresolved ? null : now(),
                'unresolved_case_cleared_by' => $isUnresolved ? null : $personnel->id,
                'unresolved_case_remarks' => trim($data['remarks']),
            ]);
            AuditLog::create(['user_id' => $personnel->id, 'event' => $isUnresolved ? 'beneficiary.unresolved_case_marked' : 'beneficiary.unresolved_case_resolved', 'target_type' => 'application', 'target_id' => $locked->id, 'metadata' => ['client_id' => $locked->client_id, 'remarks' => trim($data['remarks'])], 'ip_address' => $request->ip()]);
        });
        return back()->with('status_success', $data['action'] === 'mark' ? 'Beneficiary marked as having an unresolved case.' : 'Unresolved-case flag cleared. The beneficiary will still be subject to all other eligibility checks.');
    }

}
