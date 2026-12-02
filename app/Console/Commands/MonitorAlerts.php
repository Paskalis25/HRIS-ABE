<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

#[Signature('app:monitor-alerts')]
#[Description('Mendeteksi failed job/disk penuh dan mengirim alert ke superadmin')]
class MonitorAlerts extends Command
{
    public function handle(NotificationService $notifications): int
    {
        $healthCode = Artisan::call('app:system-health-check');
        $failedJobs = DB::table('failed_jobs')->count();
        $free = disk_free_space(base_path()) ?: 0;
        $total = disk_total_space(base_path()) ?: 1;
        $diskPercent = 100 - ($free / $total * 100);

        $issues = [];
        if ($healthCode !== self::SUCCESS) {
            $issues[] = 'Health check gagal.';
        }
        if ($failedJobs > 0) {
            $issues[] = "Failed job: {$failedJobs}.";
        }
        if ($diskPercent > 85) {
            $issues[] = 'Penggunaan disk di atas 85%.';
        }

        if ($issues === []) {
            $this->info('Tidak ada alert.');

            return self::SUCCESS;
        }

        $key = 'monitor:alert:'.now()->format('YmdH');
        if (! Cache::add($key, true, now()->addHour())) {
            $this->info('Alert sudah dikirim pada jam ini.');

            return self::SUCCESS;
        }

        $message = implode(' ', $issues);
        $admins = User::whereHas('roles', fn ($query) => $query->where('name', 'superadmin'))->get();
        foreach ($admins as $admin) {
            $notifications->notify($admin, 'Alert monitoring HRIS', $message);
        }
        $this->warn($message);

        return self::SUCCESS;
    }
}
