<?php

namespace App\Services\AI;

use App\Contracts\LlmProvider;

class NullLlmProvider implements LlmProvider
{
    public function complete(string $prompt, array $context = []): ?string
    {
        return null;
    }

    public function usage(): array
    {
        return ['prompt_tokens' => 0, 'completion_tokens' => 0, 'cost_estimate' => 0];
    }
}
