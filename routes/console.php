<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('onboarding:send-reminders')->dailyAt('08:00');
Schedule::command('app:system-health-check')->dailyAt('07:00');
Schedule::command('app:backup-application')->dailyAt('01:00');
Schedule::command('app:monitor-alerts')->hourly();
Schedule::command('queue:prune-failed', ['--hours' => 24])->dailyAt('02:00');
Schedule::command('app:prune-data')->dailyAt('03:00');
