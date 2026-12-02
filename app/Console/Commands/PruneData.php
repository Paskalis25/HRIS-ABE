<?php

namespace App\Console\Commands;

use App\Services\AuditLogger;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:prune-data {--dry-run : Tampilkan yang akan dihapus tanpa menghapus}')]
#[Description('Menghapus data sesuai kebijakan retensi')]
class PruneData extends Command
{
    public function handle(AuditLogger $audit): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $tables = [
            'candidates' => 'candidates',
            'helpdesk_conversations' => 'helpdesk_conversations',
            'agent_runs' => 'agent_runs',
            'audit_logs' => 'audit_logs',
            'sensitive_cases' => 'sensitive_cases',
        ];

        $total = 0;
        foreach ($tables as $key => $table) {
            $days = (int) config('privacy.retention_days.'.$key, 365);
            $cutoff = now()->subDays($days);
            $query = DB::table($table)->where('created_at', '<', $cutoff);
            $count = $query->count();
            $total += $count;

            if (! $dryRun && $count > 0) {
                $query->delete();
            }
            $this->line($table.': '.$count.' records (retention '.$days.' hari)'.($dryRun ? ' [dry-run]' : ''));
        }

        if (! $dryRun) {
            $audit->log('privacy.data_pruned', null, null, ['total' => $total]);
        }
        $this->info($dryRun ? 'Dry-run selesai.' : 'Pruning selesai: '.$total.' records.');

        return self::SUCCESS;
    }
}
