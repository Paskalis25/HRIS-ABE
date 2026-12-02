<?php

namespace App\Services\Integrations;

use App\Contracts\ChannelNotifier;
use InvalidArgumentException;

class ChannelNotifierFactory
{
    public function make(string $channel): ChannelNotifier
    {
        return match ($channel) {
            'teams' => app(TeamsNotifier::class),
            'slack' => app(SlackNotifier::class),
            default => throw new InvalidArgumentException('Channel tidak didukung: '.$channel),
        };
    }
}
