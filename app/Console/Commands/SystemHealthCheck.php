<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

#[Signature('app:system-health-check')]
#[Description('Memeriksa koneksi database, migrasi, queue, dan storage')]
class SystemHealthCheck extends Command
{
    public function handle(): int
    {
        $failed = false;

        try {
            DB::connection()->getPdo();
            $this->info('DB: OK');
        } catch (\Throwable $e) {
            $failed = true;
            $this->error('DB: GAGAL - '.$e->getMessage());
        }

        $pending = collect(DB::select('select * from migrations'))->count();
        $this->info('Migrasi tercatat: '.$pending);

        try {
            $jobs = DB::table('jobs')->count();
            $failedJobs = Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0;
            $this->info("Queue: {$jobs} menunggu, {$failedJobs} gagal");
        } catch (\Throwable $e) {
            $failed = true;
            $this->error('Queue: GAGAL - '.$e->getMessage());
        }

        foreach ([storage_path('framework'), storage_path('app')] as $path) {
            if (! File::isWritable($path)) {
                $failed = true;
                $this->error('Storage tidak dapat ditulis: '.$path);
            }
        }

        if ($failed) {
            $this->error('Health check gagal.');

            return self::FAILURE;
        }
        $this->info('Health check lulus.');

        return self::SUCCESS;
    }
}
