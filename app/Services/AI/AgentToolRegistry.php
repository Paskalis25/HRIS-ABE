<?php

namespace App\Services\AI;

use App\Models\AgentApproval;
use App\Models\AgentRun;
use App\Models\Candidate;
use App\Models\LeaveBalance;
use App\Models\User;
use App\Services\KnowledgeRetrievalService;
use Illuminate\Support\Facades\DB;

class AgentToolRegistry
{
    public function __construct(private KnowledgeRetrievalService $retrieval) {}

    public function definitions(): array
    {
        return [
            'knowledge.search' => [
                'permission' => 'helpdesk.ask',
                'fields' => ['query'],
                'handler' => function (User $user, array $input): array {
                    $results = $this->retrieval->search((string) ($input['query'] ?? ''), $user);

                    return $results->map(fn ($chunk) => [
                        'document_id' => $chunk->document?->id,
                        'chunk_id' => $chunk->id,
                        'title' => $chunk->document?->title,
                        'version' => $chunk->document?->version,
                        'content' => $chunk->content,
                    ])->values()->all();
                },
            ],
            'employee.self' => [
                'permission' => 'leave.view_own',
                'fields' => [],
                'handler' => fn (User $user, array $input): array => $user->employee ? [
                    'id' => $user->employee->id,
                    'name' => $user->employee->full_name,
                    'status' => $user->employee->employment_status,
                ] : [],
            ],
            'leave.balance' => [
                'permission' => 'leave.view_own',
                'fields' => ['leave_type_id'],
                'handler' => function (User $user, array $input): array {
                    $employee = $user->employee;
                    if (! $employee || empty($input['leave_type_id'])) {
                        return [];
                    }
                    $balance = LeaveBalance::where('employee_id', $employee->id)
                        ->where('leave_type_id', $input['leave_type_id'])
                        ->where('year', now()->year)
                        ->first();

                    return $balance ? [
                        'entitlement' => $balance->entitlement,
                        'used' => $balance->used,
                        'remaining' => $balance->remaining,
                    ] : [];
                },
            ],
            'candidate.summary' => [
                'permission' => 'candidates.view',
                'fields' => ['candidate_id'],
                'handler' => function (User $user, array $input): array {
                    $candidate = Candidate::find($input['candidate_id'] ?? null);

                    return $candidate ? [
                        'id' => $candidate->id,
                        'name' => $candidate->full_name,
                        'current_title' => $candidate->current_title,
                        'summary' => $candidate->summary,
                    ] : [];
                },
            ],
            'propose.shortlist' => [
                'permission' => 'candidates.shortlist',
                'fields' => ['candidate_application_id'],
                'handler' => function (User $user, array $input, AgentRun $run): array {
                    $approval = AgentApproval::create([
                        'agent_run_id' => $run->id,
                        'action' => 'shortlist_candidate',
                        'payload' => ['candidate_application_id' => $input['candidate_application_id'] ?? null],
                        'status' => 'pending',
                    ]);

                    return ['status' => 'waiting_approval', 'approval_id' => $approval->id];
                },
            ],
        ];
    }

    public function has(string $name): bool
    {
        return array_key_exists($name, $this->definitions());
    }

    public function execute(string $name, User $user, array $input, AgentRun $run): array
    {
        $definition = $this->definitions()[$name] ?? null;
        if (! $definition) {
            throw new \InvalidArgumentException('Tool tidak terdaftar: '.$name);
        }
        if (! empty($definition['permission']) && ! $user->can($definition['permission'])) {
            throw new \RuntimeException('Permission tool ditolak: '.$name);
        }

        $cleanInput = array_intersect_key($input, array_flip($definition['fields']));
        $output = call_user_func($definition['handler'], $user, $cleanInput, $run);
        $output = $this->sanitize($output);

        DB::table('agent_tool_calls')->insert([
            'agent_run_id' => $run->id,
            'tool_name' => $name,
            'sanitized_input' => json_encode($this->sanitize($cleanInput)),
            'sanitized_output' => json_encode($output),
            'status' => 'success',
            'idempotency_key' => $run->id.':'.$name.':'.md5(json_encode($cleanInput)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $output;
    }

    private function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            $clean = [];
            foreach ($value as $key => $item) {
                if (is_string($key) && preg_match('/(password|token|secret|rekening|account_number|api_key)/i', $key)) {
                    continue;
                }
                $clean[$key] = $this->sanitize($item);
            }

            return $clean;
        }

        return $value;
    }
}
