<?php

namespace Tests\Feature;

use App\Models\DemoRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoRequestManagementTest extends TestCase
{
    use RefreshDatabase;

    private const QUEUE = '/admin/demo-requests';

    private const SUBMISSION = [
        'first_name' => '  Priya ',
        'last_name' => 'Sharma',
        'business_email' => 'PRIYA@EXAMPLE.TEST',
        'company_name' => 'Flow Operations',
        'interested_product' => 'whatsapp-automation',
        'business_requirements' => 'We want to automate follow-up for inbound requests.',
        'privacy_consent' => '1',
    ];

    public function test_public_request_normalizes_fields_and_confirms_receipt(): void
    {
        $response = $this->post('/book-demo', self::SUBMISSION);
        $demo = DemoRequest::sole();

        $response->assertRedirect(route('demo.show', ['product' => 'whatsapp-automation']) . '#flowiq-book-demo-form')
            ->assertSessionHas('demo_submitted.reference', $demo->reference);

        $this->assertDatabaseHas('demo_requests', [
            'id' => $demo->id,
            'first_name' => 'Priya',
            'business_email' => 'priya@example.test',
            'preferred_contact_method' => 'email',
            'status' => DemoRequest::STATUS_NEW,
            'scheduled_at' => null,
            'read_at' => null,
            'privacy_consent' => true,
        ]);

        $this->get('/book-demo?product=whatsapp-automation')->assertOk()
            ->assertSee($demo->reference)
            ->assertSee('does not confirm an appointment');
    }

    public function test_public_request_enforces_consent_products_phone_and_spam_validation(): void
    {
        $this->from('/book-demo')->post('/book-demo', array_replace(self::SUBMISSION, [
            'privacy_consent' => '0',
            'interested_product' => 'crm-automation',
            'preferred_contact_method' => 'whatsapp',
            'website_url' => 'https://example.test',
        ]))->assertRedirect()->assertSessionHasErrors([
            'privacy_consent', 'interested_product', 'phone_number', 'website_url',
        ]);

        $this->postJson('/book-demo', array_replace(self::SUBMISSION, [
            'business_requirements' => str_repeat('https://example.test ', 4),
        ]))->assertUnprocessable()->assertJsonValidationErrors('business_requirements');

        $this->assertDatabaseCount('demo_requests', 0);
    }

    public function test_duplicate_window_includes_archived_requests_and_submissions_are_throttled(): void
    {
        $this->post('/book-demo', self::SUBMISSION)->assertSessionHas('demo_submitted');
        DemoRequest::sole()->delete();

        $this->postJson('/book-demo', self::SUBMISSION)->assertUnprocessable()->assertJsonValidationErrors('duplicate');
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/book-demo', [])->assertUnprocessable();
        }
        $this->postJson('/book-demo', self::SUBMISSION)->assertTooManyRequests();
        $this->assertDatabaseCount('demo_requests', 1);

        $this->travel(16)->minutes();
        $this->post('/book-demo', self::SUBMISSION)->assertSessionHas('demo_submitted');
        $this->assertDatabaseCount('demo_requests', 2);
    }

    public function test_every_demo_admin_route_requires_an_active_admin(): void
    {
        $routes = [
            ['GET', ''], ['GET', '/export'], ['GET', '/1'],
            ['PATCH', '/1/status'], ['PATCH', '/1/schedule'], ['PATCH', '/1/notes'],
            ['PATCH', '/1/read'], ['DELETE', '/1'], ['PATCH', '/1/restore'],
        ];

        foreach ($routes as [$method, $suffix]) {
            $this->call($method, self::QUEUE . $suffix)->assertRedirect('/admin/login');
        }

        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method, $suffix]) {
            $this->call($method, self::QUEUE . $suffix)->assertForbidden();
        }
    }

    public function test_sidebar_dashboard_and_queue_use_live_demo_data(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $first = DemoRequest::factory()->scheduled()->create([
            'first_name' => 'Priya',
            'last_name' => 'Sharma',
            'interested_product' => 'whatsapp-automation',
        ]);
        $second = DemoRequest::factory()->scheduled()->read()->create();
        $archived = DemoRequest::factory()->archived()->create();
        DemoRequest::factory()->count(15)->create();

        $this->get('/admin')->assertOk()
            ->assertSee(route('admin.demo-requests.index'), false)
            ->assertSee('Manage Demo Requests')
            ->assertViewHas('demoSummary', ['total' => 17, 'new' => 15, 'unread' => 16, 'upcoming_scheduled' => 2]);

        $this->get(self::QUEUE)->assertOk()->assertViewHas('activeNav', 'demo-requests')
            ->assertViewHas('demoRequests', fn ($page) => $page->count() === 15 && $page->total() === 17);
        $this->get(self::QUEUE . '?page=2')->assertViewHas('demoRequests', fn ($page) => $page->count() === 2);
        $this->get(self::QUEUE . '?q=PRIYA+SHARMA&status=scheduled&read=unread&product=whatsapp-automation')
            ->assertSee($first->reference)->assertDontSee($second->reference)->assertDontSee($archived->reference);
        $this->get(self::QUEUE . '?sort=scheduled_soonest')
            ->assertViewHas('demoRequests', fn ($page) => $page->first()->is($second));
        $this->get(self::QUEUE . '?scope=archived')
            ->assertSee($archived->reference)->assertDontSee($first->reference);
    }

    public function test_admin_can_schedule_reschedule_clear_and_update_status(): void
    {
        $this->travelTo(now()->setDate(2026, 1, 1)->setTime(12, 0, 0));
        $this->actingAs(User::factory()->admin()->create());
        $demo = DemoRequest::factory()->create();
        $detail = self::QUEUE . '/' . $demo->id;

        $this->from($detail)->patch($detail . '/status', ['status' => 'completed'])->assertSessionHasErrors('status');
        $this->patch($detail . '/status', ['status' => 'scheduled'])->assertSessionHasErrors('status');
        $this->patch($detail . '/status', ['status' => 'contacted'])->assertSessionHasNoErrors();

        $schedule = [
            'scheduled_date' => '2026-04-01',
            'scheduled_time' => '00:15',
            'scheduled_timezone' => 'Asia/Kolkata',
            'meeting_link' => 'https://meet.example.test/flowiq',
        ];
        $this->patch($detail . '/schedule', $schedule)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('demo_requests', [
            'id' => $demo->id,
            'status' => 'scheduled',
            'scheduled_at' => '2026-03-31 18:45:00',
            'scheduled_timezone' => 'Asia/Kolkata',
            'meeting_link' => $schedule['meeting_link'],
        ]);
        $this->get($detail)->assertOk()->assertSee('00:15 (Asia/Kolkata)')->assertSee('UTC: 2026-03-31 18:45');

        $this->patch($detail . '/schedule', array_replace($schedule, [
            'scheduled_timezone' => 'Europe/London',
            'meeting_link' => '',
        ]))->assertSessionHasNoErrors();
        $this->assertSame('2026-03-31 23:15:00', $demo->refresh()->scheduled_at->toDateTimeString());
        $this->assertNull($demo->meeting_link);
        $this->patch($detail . '/status', ['status' => 'completed'])->assertSessionHasNoErrors();
        $this->patch($detail . '/status', ['status' => 'scheduled'])->assertSessionHasNoErrors();
        $this->patch($detail . '/schedule', ['clear_schedule' => '1'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('demo_requests', [
            'id' => $demo->id, 'status' => 'contacted', 'scheduled_at' => null,
            'scheduled_timezone' => null, 'meeting_link' => null,
        ]);
    }

    public function test_schedule_rejects_invalid_or_ambiguous_wall_times_and_links(): void
    {
        $this->travelTo(now()->setDate(2026, 1, 1)->setTime(12, 0, 0));
        $this->actingAs(User::factory()->admin()->create());
        $demo = DemoRequest::factory()->create();
        $detail = self::QUEUE . '/' . $demo->id;
        $base = [
            'scheduled_date' => '2026-03-08',
            'scheduled_time' => '02:30',
            'scheduled_timezone' => 'America/New_York',
        ];

        $this->from($detail)->patch($detail . '/schedule', $base)
            ->assertSessionHasErrors('scheduled_time');
        $this->patch($detail . '/schedule', array_replace($base, [
            'scheduled_date' => '2026-11-01', 'scheduled_time' => '01:30',
        ]))->assertSessionHasErrors('scheduled_time');
        $this->patch($detail . '/schedule', array_replace($base, [
            'scheduled_date' => '2026-01-01', 'scheduled_timezone' => 'UTC',
        ]))->assertSessionHasErrors('scheduled_date');
        $this->patch($detail . '/schedule', array_replace($base, [
            'scheduled_timezone' => ['UTC'], 'meeting_link' => 'http://meet.example.test',
        ]))->assertSessionHasErrors(['scheduled_timezone', 'meeting_link']);
        $this->get($detail)->assertOk()->assertSee('Please select a valid timezone.');
        $this->assertNull($demo->refresh()->scheduled_at);
    }

    public function test_admin_can_toggle_read_save_notes_archive_and_restore(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $demo = DemoRequest::factory()->create();
        $other = DemoRequest::factory()->create();
        $detail = self::QUEUE . '/' . $demo->id;

        $this->get($detail)->assertOk();
        $this->assertNotNull($demo->refresh()->read_at);
        $this->from($detail)->patch($detail . '/read', ['state' => 'unread'])->assertRedirect($detail);
        $this->get($detail)->assertOk();
        $this->assertNull($demo->refresh()->read_at);
        $this->get($detail)->assertOk();
        $this->assertNotNull($demo->refresh()->read_at);
        $this->patch($detail . '/read', ['state' => 'unread'])->assertRedirect();
        $this->get(self::QUEUE . '/' . $other->id)->assertOk();
        $this->assertNotNull($other->refresh()->read_at);

        $this->patch($detail . '/notes', ['internal_notes' => '  Show the reporting workflow.  '])->assertSessionHasNoErrors();
        $this->assertSame('Show the reporting workflow.', $demo->refresh()->internal_notes);
        $this->assertSame($admin->id, $demo->notesAuthor->id);
        $this->assertNotNull($demo->notes_updated_at);

        $this->delete($detail, ['redirect_to_index' => '1'])->assertRedirect(self::QUEUE);
        $this->assertSoftDeleted($demo);
        $this->get(self::QUEUE)->assertViewHas('demoRequests', fn ($page) => ! $page->contains('id', $demo->id));
        $this->get(self::QUEUE . '?scope=archived')->assertSee($demo->reference);
        $this->get($detail)->assertOk()->assertSee('Restore')->assertSee('Show the reporting workflow.');
        $this->patch($detail . '/restore')->assertRedirect($detail);
        $this->assertNotSoftDeleted($demo);

        $this->patch($detail . '/notes', ['internal_notes' => ''])->assertSessionHasNoErrors();
        $this->assertNull($demo->refresh()->internal_notes);
    }

    public function test_csv_respects_filters_and_archive_scope_and_escapes_formulas(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $demo = DemoRequest::factory()->scheduled()->create([
            'interested_product' => 'whatsapp-automation',
            'company_name' => '=SUM(1,2)',
            'internal_notes' => "Quote \"example\"\nNew line",
            'scheduled_at' => '2026-12-10 05:30:00',
        ]);
        $other = DemoRequest::factory()->create();
        $archived = DemoRequest::factory()->scheduled()->archived()->create(['interested_product' => 'whatsapp-automation']);

        $export = $this->get(self::QUEUE . '/export?status=scheduled&product=whatsapp-automation');
        $export->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8')->assertDownload();
        $csv = $export->streamedContent();
        $this->assertStringContainsString($demo->reference, $csv);
        $this->assertStringNotContainsString($other->reference, $csv);
        $this->assertStringNotContainsString($archived->reference, $csv);
        $stream = fopen('php://memory', 'w+');
        fwrite($stream, $csv);
        rewind($stream);
        $row = array_combine(fgetcsv($stream, escape: ''), fgetcsv($stream, escape: ''));
        fclose($stream);
        $this->assertSame("'=SUM(1,2)", $row['Company Name']);
        $this->assertSame($demo->internal_notes, $row['Internal Notes']);
        $this->assertSame('2026-12-10 11:00', $row['Scheduled At (Local)']);
        $this->assertSame('2026-12-10 05:30:00', $row['Scheduled At (UTC)']);

        $archivedCsv = $this->get(self::QUEUE . '/export?scope=archived')->assertOk()->streamedContent();
        $this->assertStringContainsString($archived->reference, $archivedCsv);
        $this->assertStringNotContainsString($demo->reference, $archivedCsv);
    }
}
