<?php

namespace App\Services\AI;

use App\Contracts\LlmProvider;
use App\Jobs\RunAgentJob;
use App\Models\AgentKnowledgeSource;
use App\Models\AgentRun;
use App\Models\AgentStep;
use App\Models\User;
use App\Services\AuditLogger;

class AgentOrchestrator
{
    public function __construct(
        private AgentPlanner $planner,
        private AgentToolRegistry $registry,
        private AuditLogger $audit,
        private LlmProvider $llm,
    ) {}

    public function start(User $user, string $agentType, string $goal, array $context = [], ?string $idempotencyKey = null): AgentRun
    {
        abort_unless(in_array($agentType, $this->planner->agents(), true), 422, 'Agent tidak dikenal.');

        $idempotencyKey = $idempotencyKey ?: sha1($user->id.'|'.$agentType.'|'.$goal.'|'.json_encode($context));
        $run = AgentRun::firstOrCreate(
            ['idempotency_key' => $idempotencyKey],
            [
                'initiated_by' => $user->id,
                'agent_type' => $agentType,
                'goal' => $goal,
                'context' => $context,
                'status' => 'queued',
            ],
        );

        if ($run->wasRecentlyCreated || $run->status === 'queued') {
            RunAgentJob::dispatch($run->id);
        }

        return $run;
    }

    public function run(AgentRun $run): AgentRun
    {
        if (in_array($run->status, ['completed', 'failed', 'waiting_approval', 'canceled'], true)) {
            return $run;
        }

        $run->update([
            'status' => 'running',
            'started_at' => now(),
        ]);
        $this->audit->log('agent.run.started', AgentRun::class, $run->id, [
            'agent_type' => $run->agent_type,
        ]);

        $user = $run->initiator;
        $plan = $this->planner->plan($run->agent_type, $run->goal, $run->context ?: []);
        $usage = $this->llm->usage();
        $run->update([
            'provider' => config('llm.provider', 'null'),
            'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
            'completion_tokens' => $usage['completion_tokens'] ?? 0,
            'cost_estimate' => $usage['cost_estimate'] ?? 0,
        ]);
        $outputs = [];
        $waiting = false;

        foreach (array_slice($plan, 0, 5) as $index => $toolName) {
            $started = microtime(true);
            $step = AgentStep::create([
                'agent_run_id' => $run->id,
                'step_index' => $index,
                'tool_name' => $toolName,
                'status' => 'running',
                'input' => $run->context ?: [],
            ]);

            try {
                $output = $this->registry->execute($toolName, $user, $run->context ?: [], $run);
                $step->update([
                    'status' => 'completed',
                    'output' => $output,
                    'duration_ms' => (int) ((microtime(true) - $started) * 1000),
                ]);
                $outputs = array_merge($outputs, $output);
                $this->recordSources($run, $output);
                if (($output['status'] ?? null) === 'waiting_approval') {
                    $waiting = true;
                    break;
                }
            } catch (\Throwable $e) {
                $step->update([
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                    'duration_ms' => (int) ((microtime(true) - $started) * 1000),
                ]);
                $run->update([
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                    'finished_at' => now(),
                    'summary' => substr(json_encode($outputs), 0, 2000) ?: null,
                ]);
                $this->audit->log('agent.run.failed', AgentRun::class, $run->id, [
                    'error' => $e->getMessage(),
                ]);

                return $run->fresh();
            }
        }

        $run->update([
            'status' => $waiting ? 'waiting_approval' : 'completed',
            'finished_at' => now(),
            'summary' => substr(json_encode($outputs), 0, 2000) ?: null,
        ]);
        $this->audit->log('agent.run.finished', AgentRun::class, $run->id, [
            'status' => $waiting ? 'waiting_approval' : 'completed',
        ]);

        return $run->fresh();
    }

    private function recordSources(AgentRun $run, array $output): void
    {
        $items = isset($output[0]) && is_array($output[0]) ? $output : [$output];
        foreach ($items as $item) {
            if (! is_array($item) || empty($item['title'])) {
                continue;
            }
            AgentKnowledgeSource::create([
                'agent_run_id' => $run->id,
                'document_id' => $item['document_id'] ?? null,
                'chunk_id' => $item['chunk_id'] ?? null,
                'source_title' => $item['title'],
                'version' => $item['version'] ?? null,
            ]);
        }
    }
}
