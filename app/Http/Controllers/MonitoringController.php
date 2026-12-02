<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $pending = DB::table('jobs')->count();
        $failed = DB::table('failed_jobs')->orderByDesc('failed_at')->limit(50)->get();
        $failedCount = DB::table('failed_jobs')->count();
        $diskFree = disk_free_space(base_path());
        $diskTotal = disk_total_space(base_path());

        return view('monitoring.index', compact('pending', 'failed', 'failedCount', 'diskFree', 'diskTotal'));
    }

    public function retry(Request $request)
    {
        $data = $request->validate(['id' => ['required', 'integer']]);
        Artisan::call('queue:retry', ['id' => [$data['id']]]);
        $this->audit->log('monitoring.queue_retried', null, $data['id']);

        return back()->with('status', 'Job diantrekan ulang.');
    }

    public function delete(Request $request)
    {
        $data = $request->validate(['id' => ['required', 'integer']]);
        DB::table('failed_jobs')->where('id', $data['id'])->delete();
        $this->audit->log('monitoring.failed_job_deleted', null, $data['id']);

        return back()->with('status', 'Failed job dihapus.');
    }

    public function prune()
    {
        Artisan::call('queue:prune-failed', ['--hours' => 24]);
        $this->audit->log('monitoring.failed_jobs_pruned');

        return back()->with('status', 'Failed job lama dibersihkan.');
    }
}
