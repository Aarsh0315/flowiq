<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ContactEnquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'website_url' => '',
            'full_name' => 'Avery Morgan',
            'business_email' => 'AVERY@ACME-LOGISTICS.EXAMPLE',
            'company_name' => 'Acme Logistics Ltd',
            'enquiry_type' => 'WhatsApp or Instagram Messaging Automation',
            'related_product' => 'whatsapp-automation',
            'message' => 'We would like to streamline daily customer shipment enquiries across WhatsApp.',
            'privacy_consent' => '1',
        ], $overrides);
    }

    public function test_public_contact_form_stores_valid_enquiry_and_displays_confirmation_reference(): void
    {
        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $contactPostRoute = Route::getRoutes()->getByName('contact.store');
        $this->assertNotNull($contactPostRoute);
        $this->assertContains('web', $contactPostRoute->gatherMiddleware());
        $this->assertContains(ValidateCsrfToken::class, $kernel->getMiddlewareGroups()['web'] ?? []);

        $response = $this->post('/contact', $this->validPayload());

        $response->assertRedirect(route('contact.index') . '#flowiq-contact-form');
        $response->assertSessionHas('contact_submitted');

        $this->assertDatabaseCount('contact_enquiries', 1);

        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::query()->firstOrFail();
        $this->assertSame('Avery Morgan', $enquiry->full_name);
        $this->assertSame('avery@acme-logistics.example', $enquiry->business_email);
        $this->assertSame('Acme Logistics Ltd', $enquiry->company_name);
        $this->assertSame('whatsapp-automation', $enquiry->related_product);
        $this->assertSame(ContactEnquiry::STATUS_NEW, $enquiry->status);
        $this->assertTrue($enquiry->isUnread());
        $this->assertMatchesRegularExpression('/^ENQ-\d{8}-[A-Z0-9]{4}$/', $enquiry->reference);

        $followUp = $this->get('/contact');
        $followUp->assertSee($enquiry->reference, false);
        $followUp->assertSee('Thank you, Avery Morgan', false);
    }

    public function test_public_contact_form_rejects_invalid_fields_spam_honeypot_and_hidden_products(): void
    {
        // Missing required fields & invalid email
        $invalid = $this->from('/contact')->post('/contact', [
            'full_name' => '',
            'business_email' => 'not-an-email',
            'company_name' => '',
            'enquiry_type' => 'Invalid Topic',
            'related_product' => 'crm-automation', // hidden internal product must be rejected
            'message' => 'Too short',
        ]);

        $invalid->assertRedirect('/contact');
        $invalid->assertSessionHasErrors([
            'full_name',
            'business_email',
            'company_name',
            'enquiry_type',
            'related_product',
            'message',
            'privacy_consent',
        ]);
        $this->assertDatabaseCount('contact_enquiries', 0);

        // Honeypot filled by bot
        $honeypot = $this->from('/contact')->post('/contact', $this->validPayload([
            'website_url' => 'https://bot-spam.example',
        ]));
        $honeypot->assertRedirect('/contact');
        $honeypot->assertSessionHasErrors('website_url');
        $this->assertDatabaseCount('contact_enquiries', 0);

        // Link-stuffing spam payload (4+ URLs)
        $linkSpam = $this->from('/contact')->post('/contact', $this->validPayload([
            'message' => 'Visit https://a.test https://b.test https://c.test and https://d.test now!',
        ]));
        $linkSpam->assertRedirect('/contact');
        $linkSpam->assertSessionHasErrors('message');
        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    public function test_duplicate_submission_protection_and_rate_limiting_guard_public_endpoint(): void
    {
        RateLimiter::clear('127.0.0.1');

        // First submission succeeds
        $this->post('/contact', $this->validPayload())->assertSessionHas('contact_submitted');
        $this->assertDatabaseCount('contact_enquiries', 1);

        // Identical duplicate within 15 minutes is rejected cleanly
        $duplicate = $this->from('/contact')->post('/contact', $this->validPayload());
        $duplicate->assertRedirect('/contact');
        $duplicate->assertSessionHasErrors('duplicate');
        $this->assertDatabaseCount('contact_enquiries', 1);

        // Distinct enquiries up to the 5/minute per-IP threshold succeed, then 6th request is rate-limited
        for ($i = 1; $i <= 3; $i++) {
            $this->post('/contact', $this->validPayload([
                'business_email' => "client{$i}@company.example",
                'message' => "Unique workflow requirement number {$i} for customer support triage.",
            ]))->assertSessionHas('contact_submitted');
        }

        // 6th POST in the same minute exceeds Limit::perMinute(5)
        $throttled = $this->from('/contact')->post('/contact', $this->validPayload([
            'business_email' => 'sixth@company.example',
            'message' => 'Sixth submission within sixty seconds from the same IP.',
        ]));
        $throttled->assertRedirect(route('contact.index') . '#flowiq-contact-form');
        $throttled->assertSessionHasErrors('rate_limit');

        $jsonThrottled = $this->postJson('/contact', $this->validPayload([
            'business_email' => 'json@company.example',
        ]));
        $jsonThrottled->assertStatus(429);
    }

    public function test_all_admin_enquiry_routes_reject_guests_and_non_admin_users(): void
    {
        $enquiry = ContactEnquiry::factory()->create();
        $regularUser = User::factory()->create(['is_admin' => false]);

        // Unauthenticated visitors redirect to /admin/login
        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->get('/admin/enquiries/export')->assertRedirect('/admin/login');
        $this->get("/admin/enquiries/{$enquiry->id}")->assertRedirect('/admin/login');
        $this->patch("/admin/enquiries/{$enquiry->id}/status", ['status' => 'contacted'])->assertRedirect('/admin/login');
        $this->patch("/admin/enquiries/{$enquiry->id}/notes", ['internal_notes' => 'x'])->assertRedirect('/admin/login');
        $this->patch("/admin/enquiries/{$enquiry->id}/read", ['state' => 'read'])->assertRedirect('/admin/login');
        $this->delete("/admin/enquiries/{$enquiry->id}")->assertRedirect('/admin/login');
        $this->patch("/admin/enquiries/{$enquiry->id}/restore")->assertRedirect('/admin/login');

        // Authenticated non-admin users receive 403 Forbidden (zero PII exposure)
        $this->actingAs($regularUser)->get('/admin/enquiries')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/enquiries/export')->assertForbidden();
        $this->actingAs($regularUser)
            ->get("/admin/enquiries/{$enquiry->id}")
            ->assertForbidden()
            ->assertDontSee($enquiry->business_email);
        $this->actingAs($regularUser)->patch("/admin/enquiries/{$enquiry->id}/status", ['status' => 'contacted'])->assertForbidden();
        $this->actingAs($regularUser)->patch("/admin/enquiries/{$enquiry->id}/notes", ['internal_notes' => 'hack'])->assertForbidden();
        $this->actingAs($regularUser)->delete("/admin/enquiries/{$enquiry->id}")->assertForbidden();
    }

    public function test_admin_can_search_filter_sort_and_paginate_contact_enquiries(): void
    {
        $admin = User::factory()->admin()->create();

        $target = ContactEnquiry::factory()->create([
            'full_name' => 'Kavita Deshmukh',
            'business_email' => 'kavita@horizon-clinics.example',
            'company_name' => 'Horizon Clinics 100%',
            'related_product' => 'ai-voice-agents',
            'status' => ContactEnquiry::STATUS_IN_PROGRESS,
            'read_at' => null,
            'submitted_at' => now()->subHours(2),
        ]);

        $other = ContactEnquiry::factory()->read()->create([
            'full_name' => 'Zaid Khan',
            'business_email' => 'zaid@meridian.example',
            'company_name' => 'Meridian Retail',
            'related_product' => 'email-automation',
            'status' => ContactEnquiry::STATUS_RESOLVED,
            'submitted_at' => now()->subDay(),
        ]);

        // Search including SQLite LIKE wildcard %
        $searchResp = $this->actingAs($admin)->get('/admin/enquiries?q=' . urlencode('100%'));
        $searchResp->assertStatus(200);
        $searchResp->assertSee('Kavita Deshmukh', false);
        $searchResp->assertDontSee('Zaid Khan', false);

        // Filter by status + unread + product
        $filterResp = $this->actingAs($admin)->get('/admin/enquiries?status=in_progress&read=unread&product=ai-voice-agents');
        $filterResp->assertStatus(200);
        $filterResp->assertSee($target->reference, false);
        $filterResp->assertDontSee($other->reference, false);

        // Pagination (> 15 items)
        ContactEnquiry::factory()->count(16)->create();
        $page1 = $this->actingAs($admin)->get('/admin/enquiries?sort=oldest');
        $page1->assertStatus(200);
        $page1->assertSee('Page 1 / 2', false);
    }

    public function test_admin_can_view_details_toggle_read_update_status_save_notes_archive_and_restore(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Rohan Admin']);

        $enquiry = ContactEnquiry::factory()->create([
            'full_name' => 'Neha Kulkarni',
            'status' => ContactEnquiry::STATUS_NEW,
            'read_at' => null,
        ]);

        // Viewing detail automatically marks unread enquiry as read
        $detail = $this->actingAs($admin)->get("/admin/enquiries/{$enquiry->id}");
        $detail->assertStatus(200);
        $detail->assertSee('Neha Kulkarni', false);
        $detail->assertSee($enquiry->message, false);

        $enquiry->refresh();
        $this->assertNotNull($enquiry->read_at);

        // Toggle back to unread
        $this->actingAs($admin)
            ->from("/admin/enquiries/{$enquiry->id}")
            ->patch("/admin/enquiries/{$enquiry->id}/read", ['state' => 'unread'])
            ->assertRedirect("/admin/enquiries/{$enquiry->id}");

        $enquiry->refresh();
        $this->assertNull($enquiry->read_at);

        // Invalid status is rejected; all 5 valid statuses are accepted
        $this->actingAs($admin)
            ->from("/admin/enquiries/{$enquiry->id}")
            ->patch("/admin/enquiries/{$enquiry->id}/status", ['status' => 'unknown_state'])
            ->assertSessionHasErrors('status');

        foreach (ContactEnquiry::validStatuses() as $validStatus) {
            $this->actingAs($admin)
                ->patch("/admin/enquiries/{$enquiry->id}/status", ['status' => $validStatus])
                ->assertSessionHas('admin_notice');
            $this->assertSame($validStatus, $enquiry->fresh()->status);
        }

        // Save internal notes & record author
        $this->actingAs($admin)
            ->patch("/admin/enquiries/{$enquiry->id}/notes", [
                'internal_notes' => 'Spoke with Neha; scheduling follow-up discovery call next week.',
            ])
            ->assertSessionHas('admin_notice');

        $enquiry->refresh();
        $this->assertSame('Spoke with Neha; scheduling follow-up discovery call next week.', $enquiry->internal_notes);
        $this->assertSame($admin->id, $enquiry->notes_updated_by);
        $this->assertNotNull($enquiry->notes_updated_at);

        // Archive (soft delete)
        $this->actingAs($admin)
            ->delete("/admin/enquiries/{$enquiry->id}", ['redirect_to_index' => '1'])
            ->assertRedirect('/admin/enquiries');

        $this->assertSoftDeleted('contact_enquiries', ['id' => $enquiry->id]);

        // Archived enquiry appears under ?scope=archived, not active inbox
        $activeInbox = $this->actingAs($admin)->get('/admin/enquiries');
        $activeInbox->assertDontSee('Neha Kulkarni', false);
        $activeInbox->assertSee('No contact enquiries received yet', false);

        $archivedInbox = $this->actingAs($admin)->get('/admin/enquiries?scope=archived');
        $archivedInbox->assertSee('Neha Kulkarni', false);
        $archivedInbox->assertSee($enquiry->reference, false);

        // Restore archived enquiry
        $this->actingAs($admin)
            ->patch("/admin/enquiries/{$enquiry->id}/restore")
            ->assertSessionHas('admin_notice');

        $this->assertNotSoftDeleted('contact_enquiries', ['id' => $enquiry->id]);
        $this->actingAs($admin)->get('/admin/enquiries')->assertSee($enquiry->reference, false);
    }

    public function test_csv_export_neutralizes_formula_injection_payloads_and_respects_filters(): void
    {
        $admin = User::factory()->admin()->create();

        $dangerous = ContactEnquiry::factory()->create([
            'full_name' => '=CMD|\' /C calc\'!A0',
            'company_name' => '+SUM(1,2)',
            'message' => "  @IMPORTXML(\"https://evil.example\", \"//a\")",
            'internal_notes' => "-2+3",
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ]);

        $excluded = ContactEnquiry::factory()->create([
            'full_name' => 'Excluded Normal Row',
            'status' => ContactEnquiry::STATUS_CLOSED,
        ]);

        $response = $this->actingAs($admin)->get('/admin/enquiries/export?status=contacted');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));

        $csv = $response->streamedContent();

        $this->assertStringContainsString($dangerous->reference, $csv);
        $this->assertStringNotContainsString($excluded->reference, $csv);

        // Verify every formula trigger was prefixed with a single quote (')
        $this->assertStringContainsString("'=CMD|", $csv);
        $this->assertStringContainsString("'+SUM(1,2)", $csv);
        $this->assertStringContainsString("'  @IMPORTXML", $csv);
        $this->assertStringContainsString("'-2+3", $csv);
    }

    public function test_admin_dashboard_integrates_live_enquiry_metrics_recent_list_and_unread_notifications(): void
    {
        $admin = User::factory()->admin()->create();

        $unreadNew = ContactEnquiry::factory()->create([
            'full_name' => 'Siddharth Nair',
            'company_name' => 'Crestline Studio',
            'status' => ContactEnquiry::STATUS_NEW,
            'read_at' => null,
            'submitted_at' => now(),
        ]);

        ContactEnquiry::factory()->read()->create([
            'full_name' => 'Meera Joshi',
            'status' => ContactEnquiry::STATUS_IN_PROGRESS,
            'submitted_at' => now()->subDays(2),
        ]);

        // Archived enquiries must not inflate active dashboard counts
        ContactEnquiry::factory()->archived()->create();

        $dashboard = $this->actingAs($admin)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Contact Enquiries is live: 2 total (1 new, 1 unread)', false);
        $dashboard->assertSee('1 new', false);
        $dashboard->assertSee('1 unread', false);
        $dashboard->assertSee('Last 7 days · 2 enquiries', false);
        $dashboard->assertSee('Siddharth Nair', false);
        $dashboard->assertSee('Meera Joshi', false);
        $dashboard->assertSee('data-unread-bell-badge', false);

        // Unrelated dashboard modules remain untouched at zero
        $dashboard->assertSee('Total Demo Requests', false);
        $dashboard->assertSee('No demo requests yet', false);
        $dashboard->assertSee('0 scheduled', false);
    }
}
