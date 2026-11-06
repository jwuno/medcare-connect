<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Notifications\ApplicationAutomaticallyCancelled;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireStaleApplications extends Command
{
    protected $signature = 'macms:expire-stale-applications';
    protected $description = 'Automatically cancel applications with overdue requested compliance documents.';

    public function handle(): int
    {
        $cutoff = now()->subDays(7);
        $ids = Application::query()
            ->where('status', 'for_compliance')
            ->whereNotNull('compliance_requested_at')
            ->where('compliance_requested_at', '<=', $cutoff)
            ->pluck('id');

        $cancelled = 0;
        foreach ($ids as $id) {
            $application = DB::transaction(function () use ($id) {
                $locked = Application::whereKey($id)->lockForUpdate()->first();
                if (! $locked || $locked->status !== 'for_compliance' || ! $locked->compliance_requested_at || $locked->compliance_requested_at->gt(now()->subDays(7))) {
                    return null;
                }

                $from = $locked->status;
                $locked->update(['status' => 'cancelled', 'expired_at' => now()]);
                $locked->statusHistories()->create([
                    'user_id' => null,
                    'from_status' => $from,
                    'to_status' => 'cancelled',
                    'action' => 'Application cancelled automatically',
                    'remarks' => 'The requested compliance documents were not submitted within seven days of the compliance request.',
                ]);
                return $locked->fresh(['user', 'client']);
            });

            if ($application) {
                // Notify only the applicant account that submitted this application.
                if ($application->user) {
                    $application->user->notify(new ApplicationAutomaticallyCancelled($application));
                }
                $cancelled++;
            }
        }

        $this->info($cancelled.' application(s) automatically cancelled after the compliance deadline.');
        return self::SUCCESS;
    }
}
