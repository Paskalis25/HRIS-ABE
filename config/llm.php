<?php

return [
    'provider' => env('LLM_PROVIDER', 'null'),
    'endpoint' => env('LLM_ENDPOINT'),
    'model' => env('LLM_MODEL'),
    'api_key' => env('LLM_API_KEY'),
    'timeout' => (int) env('LLM_TIMEOUT', 30),
    'max_tokens' => (int) env('LLM_MAX_TOKENS', 1000),
    'cost_per_1k_prompt' => (float) env('LLM_COST_PER_1K_PROMPT', 0),
    'cost_per_1k_completion' => (float) env('LLM_COST_PER_1K_COMPLETION', 0),
    'prompt_retention_days' => (int) env('LLM_PROMPT_RETENTION_DAYS', 7),
];
