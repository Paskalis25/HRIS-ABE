<?php

namespace App\Jobs;

use App\Models\AgentRun;
use App\Services\AI\AgentOrchestrator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunAgentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public int $agentRunId) {}

    public function handle(AgentOrchestrator $orchestrator): void
    {
        $run = AgentRun::find($this->agentRunId);
        if (! $run) {
            return;
        }
        $orchestrator->run($run);
    }
}
