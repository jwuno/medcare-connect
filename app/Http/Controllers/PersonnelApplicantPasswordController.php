<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PersonnelApplicantPasswordController extends Controller
{
    public function reset(
        Application $application,
        User $user
    ): RedirectResponse {
        /** @var User|null $personnel */
        $personnel = Auth::guard('personnel')->user();

        if (! $personnel) {
            abort(403);
        }

        /*
         * Only the assigned personnel or an administrator
         * can reset the applicant's portal password.
         */
        $canReset =
            $personnel->role === 'admin'
            || (int) $application->assigned_social_worker_id === (int) $personnel->id;

        if (! $canReset) {
            abort(403, 'You are not authorized to reset the password for this application.');
        }

        /*
         * Make sure the applicant account being reset actually
         * belongs to this application.
         */
        if ((int) $application->user_id !== (int) $user->id) {
            abort(404);
        }

        /*
         * Generate a new temporary password.
         */
        $temporaryPassword = Str::random(8);

        /*
         * The User model already uses Laravel's "hashed" cast,
         * so assign the plain temporary password here.
         */
        $user->update([
            'password' => $temporaryPassword,
            'must_change_password' => true,
        ]);
        \App\Models\AuditLog::create(['user_id'=>$personnel->id,'event'=>'applicant.password_reset','target_type'=>'user','target_id'=>$user->id,'metadata'=>['application_id'=>$application->id,'must_change_password'=>true],'ip_address'=>request()->ip()]);

        return back()->with(
            'password_reset',
            "Password reset successfully. Temporary password: {$temporaryPassword}"
        );
    }
}