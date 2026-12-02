<?php

namespace App\Contracts;

interface LlmProvider
{
    public function complete(string $prompt, array $context = []): ?string;

    public function usage(): array;
}
