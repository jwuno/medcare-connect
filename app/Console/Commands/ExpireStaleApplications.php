<?php

namespace App\Console\Commands;

use App\Models\Application;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireStaleApplications extends Command
{
    protected $signature = 'macms:expire-stale-applications';
    protected $description = 'Expire unreviewed and overdue compliance applications after seven days.';

    public function handle(): int
    {
        $now = now();
        $applications = Application::query()->where(function ($query) use ($now) {
            $query->where(function ($q) use ($now) {
                $q->where('status', 'submitted')->whereNotNull('submitted_at')->where('submitted_at', '<=', $now->copy()->subDays(7));
            })->orWhere(function ($q) use ($now) {
                $q->where('status', 'for_compliance')->whereNotNull('compliance_requested_at')->where('compliance_requested_at', '<=', $now->copy()->subDays(7));
            });
        })->get();

        foreach ($applications as $application) {
            DB::transaction(function () use ($application) {
                $locked = Application::whereKey($application->id)->lockForUpdate()->first();
                if (! $locked || ! in_array($locked->status, ['submitted', 'for_compliance'], true)) return;
                $from = $locked->status;
                $locked->update(['status' => 'expired', 'expired_at' => now()]);
                $locked->statusHistories()->create([
                    'user_id' => null,
                    'from_status' => $from,
                    'to_status' => 'expired',
                    'action' => 'Application expired automatically',
                    'remarks' => $from === 'for_compliance' ? 'The requested compliance documents were not submitted within seven days.' : 'The application was not reviewed within seven days of submission.',
                ]);
            });
        }
        $this->info($applications->count().' application(s) checked for expiration.');
        return self::SUCCESS;
    }
}
