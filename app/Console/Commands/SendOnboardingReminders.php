<?php

namespace App\Console\Commands;

use App\Jobs\SendOnboardingReminder;
use App\Models\OnboardingCase;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('onboarding:send-reminders')]
#[Description('Mengirim pengingat onboarding untuk tugas dan dokumen yang tertunda')]
class SendOnboardingReminders extends Command
{
    public function handle(): int
    {
        $date = now()->toDateString();

        OnboardingCase::where('status', 'in_progress')->chunkById(100, function ($cases) use ($date) {
            foreach ($cases as $case) {
                $hasDueTask = $case->tasks()
                    ->where('status', '!=', 'done')
                    ->whereDate('due_date', '<=', $date)
                    ->exists();

                $hasPendingDoc = $case->documents()
                    ->where('required', true)
                    ->whereIn('status', ['pending', 'sent'])
                    ->exists();

                if ($hasDueTask) {
                    SendOnboardingReminder::dispatch($case->id, 'pending_task', "onboarding-task-{$case->id}-{$date}");
                }

                if ($hasPendingDoc) {
                    SendOnboardingReminder::dispatch($case->id, 'pending_document', "onboarding-document-{$case->id}-{$date}");
                }
            }
        });

        $this->info('Onboarding reminders dispatched.');

        return self::SUCCESS;
    }
}
