<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PersonnelReportController extends Controller
{
    private function range(Request $request): array
    {
        $request->validate(['range'=>['nullable','in:today,3_days,7_days,30_days,3_months,1_year,custom'],'start_date'=>['nullable','date'],'end_date'=>['nullable','date','after_or_equal:start_date']]);
        $preset = $request->input('range', '30_days');
        $end = now()->endOfDay();
        $start = match ($preset) {
            'today' => now()->startOfDay(),
            '3_days' => now()->subDays(2)->startOfDay(),
            '7_days' => now()->subDays(6)->startOfDay(),
            '3_months' => now()->subMonths(3)->startOfDay(),
            '1_year' => now()->subYear()->startOfDay(),
            'custom' => Carbon::parse($request->input('start_date', now()->subDays(29)->toDateString()))->startOfDay(),
            default => now()->subDays(29)->startOfDay(),
        };
        if ($preset === 'custom' && $request->filled('end_date')) $end = Carbon::parse($request->input('end_date'))->endOfDay();
        if ($start->gt($end)) abort(422, 'Start date must not be after end date.');
        return [$start, $end, $preset];
    }

    public function index(Request $request): View
    {
        abort_unless(in_array(Auth::guard('personnel')->user()?->role, ['admin','supervisor'], true), 403);
        [$start,$end,$preset] = $this->range($request);
        $events = ApplicationStatusHistory::whereBetween('created_at', [$start,$end]);
        $personnel = User::whereIn('role',['personnel','supervisor','admin'])->where('is_active',true)->orderBy('name')->get();
        $activity = $personnel->map(function ($user) use ($start,$end) {
            $actions = ApplicationStatusHistory::where('user_id',$user->id)->whereBetween('created_at',[$start,$end]);
            return [
                'name'=>$user->name,
                'assigned'=>DB::table('case_assignments')->where('to_user_id',$user->id)->whereBetween('created_at',[$start,$end])->count(),
                'actions'=>AuditLog::where('user_id',$user->id)->whereBetween('created_at',[$start,$end])->count(),
                'verified'=>ApplicationStatusHistory::where('user_id',$user->id)->where('to_status','verified')->whereBetween('created_at',[$start,$end])->count(),
                'endorsed'=>ApplicationStatusHistory::where('user_id',$user->id)->where('to_status','approved_for_endorsement')->whereBetween('created_at',[$start,$end])->count(),
            ];
        });
        $stageCounts = collect(Application::STATUSES)->mapWithKeys(fn($s)=>[$s=>Application::where('status',$s)->count()]);
        $stageDurations = collect(Application::STATUSES)->mapWithKeys(function ($stage) use ($start,$end) {
            $entries = ApplicationStatusHistory::where('to_status',$stage)->whereBetween('created_at',[$start,$end])->get();
            $days = [];
            foreach ($entries as $entry) {
                $exit = ApplicationStatusHistory::where('application_id',$entry->application_id)->where('created_at','>',$entry->created_at)->orderBy('created_at')->value('created_at');
                if ($exit) $days[] = Carbon::parse($entry->created_at)->diffInHours(Carbon::parse($exit))/24;
            }
            return [$stage, count($days) ? round(array_sum($days)/count($days),1) : null];
        });
        return view('personnel.reports.index', compact('start','end','preset','activity','stageCounts','stageDurations'));
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless(in_array(Auth::guard('personnel')->user()?->role, ['admin','supervisor'], true), 403);
        [$start,$end] = $this->range($request);
        $filename = 'pswdo-aggregate-report-'.$start->format('Ymd').'-'.$end->format('Ymd').'.csv';
        return response()->streamDownload(function () use ($start,$end) {
            $out = fopen('php://output','w');
            fputcsv($out,['Personnel','Assignments received','Actions taken','Moved to Verified','Moved to Endorsement']);
            $users = User::whereIn('role',['personnel','supervisor','admin'])->orderBy('name')->get();
            foreach ($users as $user) {
                fputcsv($out,[$user->name,
                    DB::table('case_assignments')->where('to_user_id',$user->id)->whereBetween('created_at',[$start,$end])->count(),
                    AuditLog::where('user_id',$user->id)->whereBetween('created_at',[$start,$end])->count(),
                    ApplicationStatusHistory::where('user_id',$user->id)->where('to_status','verified')->whereBetween('created_at',[$start,$end])->count(),
                    ApplicationStatusHistory::where('user_id',$user->id)->where('to_status','approved_for_endorsement')->whereBetween('created_at',[$start,$end])->count()]);
            }
            fputcsv($out,[]);
            fputcsv($out,['Overall current counts by stage']);
            fputcsv($out,['Stage','Applications']);
            foreach (Application::STATUSES as $status) fputcsv($out,[$status,Application::where('status',$status)->count()]);
            fclose($out);
        },$filename,['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
