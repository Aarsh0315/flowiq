<?php

use App\Services\Email\EmailEvents;
use App\Services\Email\EmailOutbox;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('flowiq:queue-emails', function (EmailOutbox $outbox) {
    $outbox->queuePending();
})->purpose('Queue outstanding FlowIQ transactional emails');

Artisan::command('flowiq:follow-up-reminders', function (EmailEvents $events) {
    $this->info($events->dueFollowUps().' reminder(s) recorded.');
})->purpose('Record a reminder for each due follow-up');

Schedule::command('flowiq:follow-up-reminders')->everyMinute()->withoutOverlapping(5);
Schedule::command('flowiq:queue-emails')->everyMinute()->withoutOverlapping(5);
