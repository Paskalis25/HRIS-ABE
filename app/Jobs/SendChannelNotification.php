<?php

namespace App\Jobs;

use App\Models\IntegrationConnection;
use App\Services\AuditLogger;
use App\Services\Integrations\ChannelNotifierFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class SendChannelNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public string $channel,
        public string $recipient,
        public string $message,
        public string $idempotencyKey,
    ) {}

    public function handle(ChannelNotifierFactory $factory, AuditLogger $audit): void
    {
        $key = 'channel:notification:'.$this->idempotencyKey;
        if (! Cache::add($key, true, now()->addDay())) {
            return;
        }

        $sent = $factory->make($this->channel)->send($this->recipient, $this->message);
        $connection = IntegrationConnection::where('provider', $this->channel)->where('status', 'active')->first();
        $audit->log('channel.notification_sent', IntegrationConnection::class, $connection?->id, [
            'channel' => $this->channel,
            'status' => $sent ? 'success' : 'failed',
            'idempotency_key' => $this->idempotencyKey,
        ]);
    }
}
