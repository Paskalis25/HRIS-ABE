<?php

namespace Tests\Feature;

use App\Contracts\LlmProvider;
use App\Services\AI\AgentPlanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LlmPlannerSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_llm_suggestions_are_validated_against_tool_registry(): void
    {
        app()->bind(LlmProvider::class, fn () => new class implements LlmProvider
        {
            public function complete(string $prompt, array $context = []): ?string
            {
                return json_encode(['knowledge.search', 'employee.delete_all', 'propose.shortlist']);
            }

            public function usage(): array
            {
                return ['prompt_tokens' => 10, 'completion_tokens' => 5, 'cost_estimate' => 0.0001];
            }
        });

        $plan = app(AgentPlanner::class)->plan('helpdesk', 'kebijakan cuti');

        $this->assertSame(['knowledge.search'], $plan);
        $this->assertNotContains('employee.delete_all', $plan);
        $this->assertNotContains('propose.shortlist', $plan);
    }
}
