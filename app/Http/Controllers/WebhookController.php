<?php

namespace App\Http\Controllers;

use App\Models\ExternalChannelAccount;
use App\Models\HelpdeskConversation;
use App\Services\AuditLogger;
use App\Services\HelpdeskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private HelpdeskService $helpdesk,
        private AuditLogger $audit,
    ) {}

    public function teams(Request $request): JsonResponse
    {
        $secret = config('services.integrations.teams_signing_secret');
        if (! $secret) {
            abort(503, 'Teams webhook belum dikonfigurasi.');
        }
        $this->verify($request, $secret, 'teams', $request->header('X-Teams-Timestamp'));

        $payload = $request->json()->all();
        $externalId = $payload['from']['id'] ?? $payload['member']['id'] ?? null;
        $question = $payload['text'] ?? null;
        $this->handleIncoming('teams', $externalId, $question, $payload);

        return response()->json(['ok' => true]);
    }

    public function slack(Request $request): JsonResponse
    {
        $secret = config('services.integrations.slack_signing_secret');
        if (! $secret) {
            abort(503, 'Slack webhook belum dikonfigurasi.');
        }
        $timestamp = $request->header('X-Slack-Request-Timestamp');
        $signature = $request->header('X-Slack-Signature');
        $base = 'v0:'.$timestamp.':'.$request->getContent();
        $expected = 'v0='.hash_hmac('sha256', $base, $secret);
        if (! $timestamp || ! $signature || ! hash_equals($expected, $signature)) {
            abort(401, 'Signature tidak valid.');
        }
        $this->guardReplay('slack', $signature);
        $this->validateTimestamp($timestamp);

        $payload = $request->json()->all();
        if (($payload['type'] ?? null) === 'url_verification') {
            return response()->json(['challenge' => $payload['challenge'] ?? null]);
        }
        $externalId = $payload['event']['user'] ?? null;
        $question = $payload['event']['text'] ?? null;
        $this->handleIncoming('slack', $externalId, $question, $payload);

        return response()->json(['ok' => true]);
    }

    private function verify(Request $request, string $secret, string $channel, ?string $timestamp): void
    {
        $signature = $request->header('X-Teams-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        $provided = str_starts_with((string) $signature, 'sha256=')
            ? substr($signature, 7)
            : (string) $signature;
        if (! $signature || ! hash_equals($expected, $provided)) {
            abort(401, 'Signature tidak valid.');
        }
        $this->guardReplay($channel, $provided);
        if ($timestamp) {
            $this->validateTimestamp($timestamp);
        }
    }

    private function guardReplay(string $channel, string $signature): void
    {
        $key = 'webhook:replay:'.$channel.':'.hash('sha256', $signature);
        if (! Cache::add($key, true, now()->addSeconds(config('services.integrations.webhook_tolerance_seconds', 300)))) {
            abort(409, 'Webhook duplikat ditolak.');
        }
    }

    private function validateTimestamp(string $timestamp): void
    {
        if (! is_numeric($timestamp)
            || abs(time() - (int) $timestamp) > config('services.integrations.webhook_tolerance_seconds', 300)) {
            abort(401, 'Timestamp webhook tidak valid.');
        }
    }

    private function handleIncoming(string $channel, ?string $externalId, ?string $question, array $payload): void
    {
        $account = null;
        if ($externalId) {
            $account = ExternalChannelAccount::where('channel', $channel)
                ->where(function ($query) use ($externalId) {
                    $query->where('external_user_id', $externalId)
                        ->orWhere('external_id', $externalId);
                })
                ->first();
        }

        $user = $account?->user;
        if (! $user || ! $question || ! $user->can('helpdesk.ask')) {
            Log::info('Webhook diterima tanpa pengguna/pertanyaan yang valid', [
                'channel' => $channel,
                'external_id' => $externalId,
            ]);
            $this->audit->log('webhook.received', null, null, ['channel' => $channel, 'processed' => false]);

            return;
        }

        $conversation = $this->helpdesk->ask($user, $question, $channel);
        $this->audit->log('webhook.received', HelpdeskConversation::class, $conversation->id, [
            'channel' => $channel,
            'processed' => true,
        ]);
    }
}
