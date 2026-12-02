<?php

namespace App\Jobs;

use App\Models\OnboardingCase;
use App\Services\AuditLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendOnboardingReminder implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $onboardingCaseId,
        public string $type,
        public string $idempotencyKey,
    ) {}

    public function handle(AuditLogger $audit): void
    {
        $case = OnboardingCase::find($this->onboardingCaseId);
        if (! $case) {
            return;
        }

        $inserted = DB::table('onboarding_reminders')->insertOrIgnore([
            'onboarding_case_id' => $case->id,
            'type' => $this->type,
            'idempotency_key' => $this->idempotencyKey,
            'sent_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted === 0) {
            return;
        }

        Log::info('Onboarding reminder dispatched', [
            'onboarding_case_id' => $case->id,
            'type' => $this->type,
            'idempotency_key' => $this->idempotencyKey,
        ]);

        $audit->log('onboarding.reminder_sent', OnboardingCase::class, $case->id, [
            'type' => $this->type,
            'idempotency_key' => $this->idempotencyKey,
        ]);
    }
}
