<?php

namespace App\Services\Integrations;

use App\Contracts\ChannelNotifier;
use App\Models\IntegrationConnection;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Throwable;

class TeamsNotifier implements ChannelNotifier
{
    public function send(string $recipient, string $message): bool
    {
        $connection = IntegrationConnection::where('provider', 'teams')
            ->where('status', 'active')
            ->first();
        $webhook = $connection?->credentials ?: config('services.integrations.teams_webhook_url');
        if (! $webhook) {
            Log::warning('Teams notifier skipped: no active connection');

            return false;
        }

        try {
            $client = new Client(['timeout' => (int) config('llm.timeout', 30)]);
            $response = $client->post($webhook, [
                'json' => ['text' => $recipient.': '.$message],
            ]);

            return $response->getStatusCode() < 300;
        } catch (Throwable $e) {
            Log::warning('Teams notification failed', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
