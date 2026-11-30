<?php

namespace Tests\Feature;

use App\Jobs\SendTransactionalEmail;
use App\Models\DemoRequest;
use App\Models\EmailNotification;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\User;
use App\Services\Email\EmailOutbox;
use App\Services\Settings\WebsiteSettings;
use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class TransactionalEmailTest extends TestCase
{
    public function test_opt_in_preferences_queue_customer_and_admin_emails_and_render_both_mime_parts(): void
    {
        $this->preferences();
        $this->contact()->assertRedirect();
        $this->demo()->assertRedirect();

        $this->assertDatabaseCount('jobs', 4);
        $this->assertDatabaseCount('email_notifications', 4);
        foreach ([
            ['contact_acknowledgement', 'customer@example.test'],
            ['contact_admin', 'ops@example.test'],
            ['demo_acknowledgement', 'demo@example.test'],
            ['demo_admin', 'ops@example.test'],
        ] as [$type, $recipient]) {
            $this->assertDatabaseHas('email_notifications', ['type' => $type, 'recipient' => $recipient, 'status' => 'queued']);
            $this->work();
        }
        $this->assertDatabaseCount('jobs', 0);
        $this->assertSame(4, EmailNotification::whereStatus('sent')->count());
        $messages = Mail::mailer('array')->getSymfonyTransport()->messages()
            ->map(fn ($message) => $message->getOriginalMessage())->keyBy(fn ($message) => $message->getSubject());
        $ack = $messages['We received your demo request'];
        $this->assertStringContainsString('Our team will contact you to confirm an appointment', $ack->getHtmlBody());
        $this->assertStringContainsString(DemoRequest::sole()->reference, $ack->getTextBody());
        $this->assertStringNotContainsString('Private customer request', $ack->getTextBody());
        $this->assertStringContainsString('/admin/enquiries/', $messages['New contact enquiry']->getTextBody());
        $this->assertStringContainsString('/admin/demo-requests/', $messages['New demo request']->getHtmlBody());
    }

    public function test_settings_default_off_and_recipient_list_validates_and_deduplicates(): void
    {
        $this->contact()->assertRedirect();
        $this->assertDatabaseCount('email_notifications', 0);
        $this->actingAs(User::factory()->admin()->create());
        $this->patchJson('/admin/settings/email', $this->emailSettings(['email_recipients' => 'not-an-email']))
            ->assertUnprocessable()->assertJsonValidationErrors('email_recipients');
        $this->patch('/admin/settings/email', $this->emailSettings([
            'email_customer_ack' => '0', 'email_recipients' => "OPS@example.test, ops@example.test\nteam@example.test",
        ]))->assertSessionHasNoErrors();
        $this->assertSame("ops@example.test\nteam@example.test", app(WebsiteSettings::class)->values()['email_recipients']);
        $this->assertArrayNotHasKey('email_recipients', app(WebsiteSettings::class)->publicValues());
        $this->demo()->assertRedirect();
        $this->assertSame(['ops@example.test', 'team@example.test'], EmailNotification::whereType('demo_admin')->pluck('recipient')->all());
        $this->assertDatabaseMissing('email_notifications', ['type' => 'demo_acknowledgement']);
    }

    public function test_jobs_are_published_after_commit_and_rolled_back_intents_are_discarded(): void
    {
        Bus::fake([SendTransactionalEmail::class]);
        $outbox = app(EmailOutbox::class);
        DB::beginTransaction();
        $this->assertTrue($outbox->add('contact_acknowledgement', 'one@example.test', 7, 'ENQ-7'));
        $this->assertFalse($outbox->add('contact_acknowledgement', 'ONE@example.test', 7, 'ENQ-7'));
        Bus::assertNothingDispatched();
        DB::rollBack();
        Bus::assertNothingDispatched();
        $this->assertDatabaseCount('email_notifications', 0);

        DB::transaction(function () use ($outbox): void {
            $outbox->add('contact_acknowledgement', 'one@example.test', 7, 'ENQ-7');
            Bus::assertNothingDispatched();
            $this->assertDatabaseHas('email_notifications', ['status' => 'pending']);
        });

        Bus::assertDispatchedTimes(SendTransactionalEmail::class, 1);
        $outbox->queuePending();
        Bus::assertDispatchedTimes(SendTransactionalEmail::class, 1);
    }

    public function test_customer_submission_survives_queue_unavailability_and_pending_intent_recovers(): void
    {
        $this->preferences(['email_admin_enabled' => '0']);
        $dispatcher = Bus::getFacadeRoot();
        Bus::shouldReceive('dispatch')->once()->andThrow(new RuntimeException('Queue unavailable.'));
        $this->contact()->assertRedirect();
        $this->assertDatabaseCount('contact_enquiries', 1);
        $this->assertDatabaseCount('jobs', 0);
        $this->assertDatabaseHas('email_notifications', ['status' => 'pending']);

        Bus::swap($dispatcher);
        $this->artisan('flowiq:queue-emails')->assertSuccessful();
        $this->work();
        $this->assertDatabaseHas('email_notifications', ['status' => 'sent', 'attempts' => 1]);
    }

    public function test_an_interrupted_transport_attempt_is_not_automatically_sent_again(): void
    {
        $this->preferences(['email_admin_enabled' => '0']);
        $this->contact()->assertRedirect();
        EmailNotification::sole()->update([
            'status' => 'sending', 'attempted_at' => now()->subMinutes(2), 'attempts' => 1,
        ]);

        $this->work();

        $this->assertDatabaseHas('email_notifications', ['status' => 'failed', 'error_code' => 'outcome_unknown', 'attempts' => 1]);
        $this->assertDatabaseCount('failed_jobs', 1);
        $this->assertCount(0, Mail::mailer('array')->getSymfonyTransport()->messages());
    }

    public function test_demo_changes_send_confirm_reschedule_and_cancel_once_and_skip_superseded_versions(): void
    {
        $this->preferences();
        $this->actingAs(User::factory()->admin()->create());
        $demo = DemoRequest::factory()->create();
        $path = '/admin/demo-requests/'.$demo->id;
        $schedule = ['scheduled_date' => now()->addDays(3)->toDateString(), 'scheduled_time' => '11:30', 'scheduled_timezone' => 'Asia/Kolkata', 'meeting_link' => 'https://example.test/meeting'];

        $this->patch($path.'/schedule', $schedule)->assertSessionHasNoErrors();
        $this->patch($path.'/schedule', $schedule)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('email_notifications', 1);
        $this->work();
        $this->patch($path.'/schedule', array_replace($schedule, ['scheduled_time' => '12:30']))->assertSessionHasNoErrors();
        $this->work();
        $this->patch($path.'/schedule', array_replace($schedule, ['scheduled_time' => '13:00']))->assertSessionHasNoErrors();
        $this->patch($path.'/status', ['status' => 'cancelled'])->assertSessionHasNoErrors();
        $this->patch($path.'/status', ['status' => 'cancelled'])->assertSessionHasNoErrors();
        $this->work();
        $this->work();
        $this->assertSame(4, EmailNotification::count());
        $this->assertDatabaseHas('email_notifications', ['type' => 'demo_rescheduled', 'status' => 'skipped', 'attempts' => 0]);

        $messages = Mail::mailer('array')->getSymfonyTransport()->messages()->map(fn ($sent) => $sent->getOriginalMessage());
        $this->assertSame(['Your demo is confirmed', 'Your demo has been rescheduled', 'Your demo appointment was cancelled'],
            $messages->map(fn ($message) => $message->getSubject())->all());
        $this->assertStringContainsString('11:30', $messages[0]->getTextBody());
        $this->assertStringContainsString('Asia/Kolkata', $messages[1]->getHtmlBody());
        $this->assertStringNotContainsString('example.test/meeting', $messages[2]->getHtmlBody());
    }

    public function test_clearing_an_appointment_sends_cancellation_and_disabling_delivery_skips_it(): void
    {
        $this->preferences();
        $this->actingAs(User::factory()->admin()->create());
        $demo = DemoRequest::factory()->scheduled()->create();
        $this->patch('/admin/demo-requests/'.$demo->id.'/schedule', ['clear_schedule' => '1'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('email_notifications', ['type' => 'demo_cancelled', 'status' => 'queued']);
        $this->preferences(['email_demo_changes' => '0']);
        $this->work();
        $this->assertDatabaseHas('email_notifications', ['type' => 'demo_cancelled', 'status' => 'skipped']);
    }

    public function test_queue_failure_is_sanitized_and_authorized_retry_creates_one_new_generation(): void
    {
        $this->preferences(['email_admin_enabled' => '0']);
        $this->contact()->assertRedirect();
        $mailer = app(MailChannel::class);
        $this->mock(MailChannel::class)->shouldReceive('send')->times(3)
            ->andThrow(new RuntimeException('Provider error containing private response text'));
        for ($i = 0; $i < 3; $i++) {
            $this->work();
            $this->travel(2)->minutes();
        }

        $email = EmailNotification::sole();
        $this->assertSame('failed', $email->status);
        $this->assertSame(3, $email->attempts);
        $this->assertDatabaseCount('contact_enquiries', 1);
        $this->assertDatabaseCount('failed_jobs', 1);
        $this->assertStringNotContainsString('private response text', DB::table('failed_jobs')->value('exception'));
        $path = '/admin/email-logs/'.$email->id.'/retry';

        $this->patch($path)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->patch($path)->assertForbidden();
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/admin/email-logs?status=failed&type=contact_acknowledgement&q=customer')
            ->assertOk()->assertSee('FlowIQ', false)->assertSee('The email transport or message preparation failed.')
            ->assertDontSee('private response text');
        $this->patch($path)->assertSessionHasNoErrors();
        $this->patchJson($path)->assertUnprocessable();
        $this->assertDatabaseCount('jobs', 1);

        $this->app->instance(MailChannel::class, $mailer);
        $this->work();
        $this->assertDatabaseHas('email_notifications', ['id' => $email->id, 'status' => 'sent', 'generation' => 2, 'attempts' => 4]);
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'email-logs', 'action' => 'retry_requested']);
        $this->assertDatabaseCount('contact_enquiries', 1);
    }

    public function test_due_follow_ups_use_timezone_and_assignee_or_configured_recipients_once(): void
    {
        $this->preferences();
        app(WebsiteSettings::class)->update('business', [
            'business_timezone' => 'Asia/Kolkata', 'lead_currency' => null, 'business_hours' => null,
        ]);
        $lead = Lead::factory()->create(['assigned_to' => User::factory()->admin()->create(['email' => 'assigned@example.test'])->id]);
        $due = LeadFollowUp::factory()->for($lead)->create(['due_at' => now()->subHour()]);
        LeadFollowUp::factory()->for($lead)->create(['status' => 'cancelled', 'due_at' => now()->subHour()]);
        LeadFollowUp::factory()->for($lead)->create(['due_at' => now()->addHour()]);
        LeadFollowUp::factory()->create(['due_at' => now()->subHour()]);

        $this->artisan('flowiq:follow-up-reminders')->expectsOutput('2 reminder(s) recorded.')->assertSuccessful();
        $this->artisan('flowiq:follow-up-reminders')->expectsOutput('0 reminder(s) recorded.')->assertSuccessful();
        $this->assertDatabaseHas('email_notifications', ['record_id' => $due->id, 'type' => 'follow_up', 'recipient' => 'assigned@example.test']);
        $this->assertDatabaseHas('email_notifications', ['type' => 'follow_up', 'recipient' => 'ops@example.test']);
        $this->work();
        $this->work();
        $text = Mail::mailer('array')->getSymfonyTransport()->messages()[0]->getOriginalMessage()->getTextBody();
        $this->assertStringContainsString('Asia/Kolkata', $text);
        $this->assertStringContainsString($lead->reference, $text);

        $this->preferences(['email_follow_ups' => '0']);
        LeadFollowUp::factory()->create(['due_at' => now()->subHour()]);
        $this->artisan('flowiq:follow-up-reminders')->expectsOutput('0 reminder(s) recorded.')->assertSuccessful();
        $this->assertDatabaseCount('email_notifications', 2);
    }

    public function test_email_logs_are_protected_and_recovery_publishes_pending_rows(): void
    {
        $this->get('/admin/email-logs')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/email-logs')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/email-logs')->assertOk()->assertSee('Inbox delivery is unverified');

        EmailNotification::query()->create([
            'event_key' => str_repeat('a', 64), 'type' => 'contact_acknowledgement', 'record_id' => 1,
            'record_reference' => 'ENQ-RECOVERY', 'recipient' => 'ops@example.test', 'status' => 'pending',
        ]);
        $this->artisan('flowiq:queue-emails')->assertSuccessful();
        $this->artisan('flowiq:queue-emails')->assertSuccessful();
        $this->assertDatabaseCount('jobs', 1);
        $this->assertDatabaseHas('email_notifications', ['record_reference' => 'ENQ-RECOVERY', 'status' => 'queued']);
    }

    private function work(): void
    {
        Artisan::call('queue:work', ['connection' => 'database', '--queue' => 'emails', '--once' => true, '--sleep' => 0]);
    }

    private function preferences(array $overrides = []): void
    {
        app(WebsiteSettings::class)->update('email', $this->emailSettings($overrides));
    }

    private function emailSettings(array $overrides = []): array
    {
        return $overrides + [
            'email_customer_ack' => '1', 'email_admin_enabled' => '1', 'email_demo_changes' => '1',
            'email_follow_ups' => '1', 'email_recipients' => 'ops@example.test',
        ];
    }

    private function contact()
    {
        return $this->post('/contact', [
            'full_name' => 'Test Customer', 'business_email' => 'customer@example.test', 'company_name' => 'Test Customer Co',
            'enquiry_type' => 'WhatsApp or Instagram Messaging Automation', 'related_product' => 'whatsapp-automation',
            'message' => 'Private customer request about our team workflows.', 'privacy_consent' => '1',
        ]);
    }

    private function demo()
    {
        return $this->post('/book-demo', [
            'first_name' => 'Test', 'last_name' => 'Customer', 'business_email' => 'demo@example.test',
            'company_name' => 'Test Customer Co', 'interested_product' => 'whatsapp-automation',
            'business_requirements' => 'Private customer request about a walkthrough.', 'privacy_consent' => '1',
        ]);
    }
}
