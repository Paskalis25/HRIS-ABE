<?php

namespace App\Console\Commands;

use App\Models\Candidate;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Services\KnowledgeRetrievalService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:benchmark {--iterations=10 : Jumlah pengulangan per pengukuran}')]
#[Description('Mengukur waktu query utama aplikasi')]
class BenchmarkApplication extends Command
{
    public function handle(KnowledgeRetrievalService $retrieval): int
    {
        $iterations = max(1, (int) $this->option('iterations'));
        $measure = function (string $label, callable $callback) use ($iterations) {
            $start = microtime(true);
            for ($i = 0; $i < $iterations; $i++) {
                $callback();
            }
            $this->line($label.': '.round((microtime(true) - $start) * 1000 / $iterations, 2).' ms/iterasi');
        };

        DB::enableQueryLog();
        $measure('Employee list', fn () => Employee::with(['department', 'position'])->limit(50)->get());
        $measure('Candidate list', fn () => Candidate::limit(50)->get());
        $measure('Leave requests', fn () => LeaveRequest::with(['employee', 'leaveType'])->limit(50)->get());

        $user = User::first();
        if ($user) {
            $measure('Knowledge retrieval', fn () => $retrieval->search('kebijakan cuti', $user));
        }
        DB::disableQueryLog();

        $this->info('Total query dicatat: '.count(DB::getQueryLog()));

        return self::SUCCESS;
    }
}
