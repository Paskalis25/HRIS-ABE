<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

#[Signature('app:backup-application')]
#[Description('Membuat backup database dan menyimpan file konfigurasi penting')]
class BackupApplication extends Command
{
    public function handle(): int
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);
        $stamp = now()->format('Y-m-d_His');
        $connection = config('database.default');

        if ($connection === 'sqlite') {
            $source = config('database.connections.sqlite.database');
            if (! File::exists($source)) {
                $this->error('Database sqlite tidak ditemukan.');

                return self::FAILURE;
            }
            File::copy($source, $directory.'/database_'.$stamp.'.sqlite');
        } else {
            $config = config('database.connections.'.$connection);
            $binary = env('MYSQLDUMP_PATH', 'mysqldump');
            $process = new Process([
                $binary,
                '--host='.$config['host'],
                '--port='.$config['port'],
                '--user='.$config['username'],
                '--password='.$config['password'],
                $config['database'],
            ]);
            $process->setTimeout(300);
            $process->run();
            if (! $process->isSuccessful()) {
                $this->error('mysqldump gagal: '.$process->getErrorOutput());

                return self::FAILURE;
            }
            File::put($directory.'/database_'.$stamp.'.sql', $process->getOutput());
        }

        $this->prune($directory);
        $this->info('Backup selesai: '.$directory);

        return self::SUCCESS;
    }

    private function prune(string $directory): void
    {
        $retentionDays = (int) config('backup.retention_days', 7);
        foreach (File::files($directory) as $file) {
            if ($file->getMTime() < now()->subDays($retentionDays)->getTimestamp()) {
                File::delete($file->getPathname());
            }
        }
    }
}
