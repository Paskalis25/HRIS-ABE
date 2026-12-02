<?php

namespace App\Contracts;

interface ChannelNotifier
{
    public function send(string $recipient, string $message): bool;
}
