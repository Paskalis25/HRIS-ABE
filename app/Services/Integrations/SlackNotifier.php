<?php

namespace App\Services\Integrations;

use App\Contracts\ChannelNotifier;
use App\Models\IntegrationConnection;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Throwable;

class SlackNotifier implements ChannelNotifier
{
    public function send(string $recipient, string $message): bool
    {
        $connection = IntegrationConnection::where('provider', 'slack')
            ->where('status', 'active')
            ->first();
        $token = $connection?->credentials ?: config('services.slack.notifications.bot_user_oauth_token');
        if (! $token) {
            Log::warning('Slack notifier skipped: no active connection');

            return false;
        }

        try {
            $client = new Client(['timeout' => (int) config('llm.timeout', 30)]);
            $response = $client->post('https://slack.com/api/chat.postMessage', [
                'headers' => ['Authorization' => 'Bearer '.$token],
                'form_params' => [
                    'channel' => $recipient,
                    'text' => $message,
                ],
            ]);
            $body = json_decode((string) $response->getBody(), true);

            return (bool) ($body['ok'] ?? false);
        } catch (Throwable $e) {
            Log::warning('Slack notification failed', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
