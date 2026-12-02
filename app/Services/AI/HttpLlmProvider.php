<?php

namespace App\Services\AI;

use App\Contracts\LlmProvider;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Throwable;

class HttpLlmProvider implements LlmProvider
{
    private Client $client;

    private array $lastUsage = ['prompt_tokens' => 0, 'completion_tokens' => 0, 'cost_estimate' => 0];

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => (int) config('llm.timeout', 30),
        ]);
    }

    public function complete(string $prompt, array $context = []): ?string
    {
        $endpoint = config('llm.endpoint');
        $key = config('llm.api_key');
        if (! $endpoint || ! $key) {
            return null;
        }

        try {
            $response = $this->client->post($endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer '.$key,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => config('llm.model'),
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'max_tokens' => (int) config('llm.max_tokens', 1000),
                    'metadata' => ['context_keys' => array_keys($context)],
                ],
            ]);
            $body = json_decode((string) $response->getBody(), true);
        } catch (Throwable $e) {
            Log::warning('LLM request failed', ['error' => $e->getMessage()]);

            return null;
        }

        $promptTokens = (int) ($body['usage']['prompt_tokens'] ?? 0);
        $completionTokens = (int) ($body['usage']['completion_tokens'] ?? 0);
        $cost = ($promptTokens / 1000) * (float) config('llm.cost_per_1k_prompt', 0)
            + ($completionTokens / 1000) * (float) config('llm.cost_per_1k_completion', 0);
        $this->lastUsage = [
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'cost_estimate' => round($cost, 6),
        ];

        return $body['choices'][0]['message']['content']
            ?? $body['output_text']
            ?? null;
    }

    public function usage(): array
    {
        return $this->lastUsage;
    }
}
