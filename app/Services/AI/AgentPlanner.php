<?php

namespace App\Services\AI;

use App\Contracts\LlmProvider;

class AgentPlanner
{
    public function __construct(
        private LlmProvider $llm,
        private AgentToolRegistry $registry,
    ) {}

    public function agents(): array
    {
        return ['helpdesk', 'employee', 'recruitment', 'hr_general'];
    }

    public function allowedTools(string $agentType): array
    {
        return match ($agentType) {
            'helpdesk' => ['knowledge.search'],
            'employee' => ['employee.self', 'leave.balance'],
            'recruitment' => ['candidate.summary', 'propose.shortlist'],
            'hr_general' => ['employee.self'],
            default => [],
        };
    }

    public function plan(string $agentType, string $goal, array $context = []): array
    {
        $deterministic = $this->deterministic($agentType, $goal, $context);
        $allowed = array_intersect(
            $this->allowedTools($agentType),
            array_keys($this->registry->definitions())
        );

        $prompt = 'Pilih maksimal 3 tool dari daftar ini: '.implode(', ', $allowed)
            .'. Jawab hanya JSON array nama tool. Tujuan: '.$goal
            .'. Konteks: '.implode(',', array_keys($context));
        $raw = $this->llm->complete($prompt, ['goal' => $goal, 'context' => $context]);
        $suggested = $this->parse($raw, $allowed);

        return array_values(array_unique(array_merge($deterministic, $suggested)));
    }

    private function deterministic(string $agentType, string $goal, array $context): array
    {
        $goal = strtolower($goal);

        return match ($agentType) {
            'helpdesk' => ['knowledge.search'],
            'employee' => str_contains($goal, 'cuti') ? ['employee.self', 'leave.balance'] : ['employee.self'],
            'recruitment' => str_contains($goal, 'shortlist')
                && ! empty($context['candidate_application_id'])
                ? ['propose.shortlist']
                : (empty($context['candidate_id']) ? [] : ['candidate.summary']),
            'hr_general' => ['employee.self'],
            default => [],
        };
    }

    private function parse(?string $raw, array $allowed): array
    {
        if (! $raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (is_string($decoded)) {
            $decoded = [$decoded];
        }
        if (! is_array($decoded)) {
            return [];
        }

        $tools = [];
        foreach ($decoded as $item) {
            if (is_string($item) && in_array($item, $allowed, true) && $this->registry->has($item)) {
                $tools[] = $item;
            }
        }

        return array_slice($tools, 0, 3);
    }
}
