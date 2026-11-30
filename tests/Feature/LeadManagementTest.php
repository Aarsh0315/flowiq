<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\LeadSource;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadManagementTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/admin/leads';

    private const LEAD = [
        'full_name' => 'Priya Sharma',
        'email' => 'PRIYA@EXAMPLE.TEST',
        'phone' => '+91 98765 43210',
        'company_name' => 'Northwind Operations',
        'interested_product' => 'whatsapp-automation',
        'priority' => 'high',
        'estimated_value' => '4200.75',
        'currency' => 'INR',
        'internal_notes' => 'Discuss availability.',
    ];

    public function test_manual_creation_validates_assignment_and_preserves_decimal_values(): void
    {
        $admin = $this->signIn();
        $inactive = User::factory()->admin()->inactive()->create();
        $member = User::factory()->create();

        foreach ([$inactive, $member] as $user) {
            $this->postJson(self::URL, self::LEAD + ['assigned_to' => $user->id])
                ->assertUnprocessable()->assertJsonValidationErrors('assigned_to');
        }
        $this->postJson(self::URL, ['full_name' => 'No contact', 'priority' => 'normal'])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone']);
        $this->postJson(self::URL, array_replace(self::LEAD, ['currency' => 'XXX', 'estimated_value' => '4.001']))
            ->assertUnprocessable()->assertJsonValidationErrors(['currency', 'estimated_value']);

        $response = $this->post(self::URL, self::LEAD + ['assigned_to' => $admin->id]);
        $lead = Lead::sole();
        $response->assertRedirect(self::URL.'/'.$lead->id);

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id, 'email' => 'priya@example.test', 'phone_digits' => '919876543210',
            'priority' => 'high', 'status' => 'new', 'currency' => 'INR', 'estimated_value_minor' => 420075,
        ]);
        $this->assertSame($admin->id, $lead->assignee->id);
        $this->assertSame('manual', $lead->sources()->sole()->type);
        $this->assertSame($admin->id, $lead->activities()->sole()->actor_id);
        $this->get(self::URL.'/'.$lead->id)->assertOk()->assertSee('INR 4200.75')->assertSee('Lead created manually.');
    }

    public function test_a_phone_only_lead_can_be_created_and_omitted_edit_fields_are_preserved(): void
    {
        $this->signIn();
        $this->post(self::URL, [
            'full_name' => 'Phone prospect', 'phone' => '+44 7123 456789', 'priority' => 'normal',
            'estimated_value' => '125.10', 'currency' => 'GBP',
        ])->assertSessionHasNoErrors();

        $lead = Lead::sole();
        $this->patch(self::URL . '/' . $lead->id, [
            'full_name' => 'Updated prospect', 'email' => 'phone-prospect@example.test', 'priority' => 'high',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id, 'phone_digits' => '447123456789', 'estimated_value_minor' => 12510,
            'currency' => 'GBP', 'priority' => 'high',
        ]);
    }

    public function test_editing_a_lead_records_changes_and_an_inactive_owner_can_be_kept_or_cleared(): void
    {
        $this->signIn();
        $oldOwner = User::factory()->admin()->inactive()->create();
        $lead = Lead::factory()->create(['assigned_to' => $oldOwner->id]);
        $url = self::URL.'/'.$lead->id;

        $this->get($url.'/edit')->assertOk()->assertSee('(inactive)');
        $this->patch($url, self::LEAD + ['assigned_to' => $oldOwner->id])
            ->assertSessionHasNoErrors()->assertRedirect($url);
        $this->patch($url, array_replace(self::LEAD, [
            'assigned_to' => null, 'estimated_value' => null, 'internal_notes' => null,
        ]))->assertSessionHasNoErrors()->assertRedirect($url);

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id, 'assigned_to' => null, 'internal_notes' => null,
            'estimated_value_minor' => null, 'currency' => null,
        ]);
        $this->assertDatabaseCount('lead_activities', 2);
        $this->get($url)->assertOk()->assertSee('Updated assigned administrator, estimated value, currency, internal notes.');
    }

    public function test_manual_duplicate_detection_matches_normalized_email_and_phone_and_requires_confirmation(): void
    {
        $this->signIn();
        $lead = Lead::factory()->create(['email' => 'other@example.test', 'phone_digits' => '919876543210']);
        $lead->delete();
        $this->from(self::URL.'/create')->post(self::URL, self::LEAD)
            ->assertRedirect(self::URL.'/create')->assertSessionHasErrors('email');
        $this->get(self::URL.'/create')->assertSee('Matching Leads')->assertSee($lead->reference);
        $this->assertDatabaseCount('leads', 1);
        $this->post(self::URL, self::LEAD + ['separate_prospect' => '1'])->assertSessionHasNoErrors();
        $this->postJson(self::URL, array_replace(self::LEAD, ['phone' => '+1 412 555 0110']))
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->assertDatabaseCount('leads', 2);
    }

    public function test_enquiry_and_demo_conversion_preserve_originals_and_can_link_a_matching_lead(): void
    {
        $this->signIn();
        $enquiry = ContactEnquiry::factory()->create(['business_email' => 'buyer@example.test']);
        $demo = DemoRequest::factory()->create(['business_email' => 'buyer@example.test']);
        $enquiryData = $enquiry->refresh()->getAttributes();
        $demoData = $demo->refresh()->getAttributes();
        $enquiryUrl = self::URL."/convert/enquiry/{$enquiry->id}";
        $demoUrl = self::URL."/convert/demo/{$demo->id}";

        $this->get($enquiryUrl)->assertOk()->assertSee('Create lead from submission');
        $this->post($enquiryUrl)->assertSessionHasNoErrors();
        $lead = Lead::sole();
        $this->assertSame($enquiry->full_name, $lead->full_name);
        $this->post($enquiryUrl, ['separate_prospect' => '1'])->assertRedirect(self::URL.'/'.$lead->id);
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseCount('lead_sources', 1);

        $this->get($demoUrl)->assertOk()->assertSee('Link existing lead')->assertSee($lead->reference);
        $this->postJson($demoUrl)->assertUnprocessable()->assertJsonValidationErrors('lead_id');
        $unrelated = Lead::factory()->create();
        $this->postJson($demoUrl, ['lead_id' => $unrelated->id])->assertUnprocessable()->assertJsonValidationErrors('lead_id');
        $this->post($demoUrl, ['lead_id' => $lead->id])->assertRedirect(self::URL.'/'.$lead->id);
        $this->assertSame($enquiryData, $enquiry->refresh()->getAttributes());
        $this->assertSame($demoData, $demo->refresh()->getAttributes());
        $this->assertEqualsCanonicalizing(['enquiry', 'demo'], $lead->sources()->pluck('type')->all());
        $this->assertSame(2, $lead->activities()->count());
        $this->assertDatabaseCount('leads', 2);

        $this->get('/admin/enquiries/'.$enquiry->id)->assertOk()->assertSee($lead->reference);
        $this->get('/admin/demo-requests/'.$demo->id)->assertOk()->assertSee($lead->reference);
        $this->get($demoUrl)->assertRedirect(self::URL.'/'.$lead->id);

        $this->expectException(UniqueConstraintViolationException::class);
        LeadSource::factory()->for($unrelated)->create(['type' => 'demo', 'demo_request_id' => $demo->id]);
    }

    public function test_demo_conversion_creates_a_lead_from_an_archived_submission_and_requires_explicit_duplicate_override(): void
    {
        $this->signIn();
        Lead::factory()->create(['email' => 'returning@example.test']);
        $demo = DemoRequest::factory()->archived()->create([
            'business_email' => 'returning@example.test', 'country_code' => '+91 (India)',
            'phone_number' => '98765 43210', 'interested_product' => 'email-automation',
        ]);

        $url = self::URL.'/convert/demo/'.$demo->id;
        $this->postJson($url)->assertUnprocessable();
        $this->post($url, ['separate_prospect' => '1'])->assertSessionHasNoErrors();
        $lead = $demo->leadSource()->sole()->lead;
        $this->assertSame($demo->fullName(), $lead->full_name);
        $this->assertSame('+91 98765 43210', $lead->phone);
        $this->assertSame('email-automation', $lead->interested_product);
        $this->assertSoftDeleted($demo);
    }

    public function test_all_crm_endpoints_require_an_active_administrator(): void
    {
        $routes = [
            ['GET', ''], ['GET', '/create'], ['POST', ''], ['GET', '/export'],
            ['GET', '/follow-ups'], ['GET', '/convert/enquiry/1'], ['POST', '/convert/demo/1'],
            ['GET', '/1'], ['GET', '/1/edit'], ['PATCH', '/1'], ['PATCH', '/1/status'],
            ['DELETE', '/1'], ['PATCH', '/1/restore'], ['POST', '/1/follow-ups'], ['PATCH', '/1/follow-ups/1'],
        ];
        foreach ($routes as [$method, $suffix]) {
            $this->call($method, self::URL.$suffix)->assertRedirect('/admin/login');
        }

        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method, $suffix]) {
            $this->call($method, self::URL.$suffix)->assertForbidden();
        }
        $this->actingAs(User::factory()->admin()->inactive()->create())->get(self::URL)->assertRedirect('/admin/login');
    }

    public function test_pipeline_tracks_stage_changes_requires_loss_reason_and_allows_reopening(): void
    {
        $this->signIn();
        $lead = Lead::factory()->create();
        $url = self::URL.'/'.$lead->id;
        $this->get(self::URL.'?view=kanban')->assertOk()
            ->assertSee('Pipeline stages')->assertSee('Change stage')->assertSee($lead->full_name);

        foreach (['contacted', 'qualified', 'proposal_sent', 'negotiation', 'won'] as $stage) {
            $this->from($url)->patch($url.'/status', ['status' => $stage])->assertRedirect($url)->assertSessionHasNoErrors();
            $this->assertSame($stage, $lead->refresh()->status);
        }

        $this->patchJson($url.'/status', ['status' => 'lost', 'lost_reason' => '   '])
            ->assertUnprocessable()->assertJsonValidationErrors('lost_reason');
        $this->patchJson($url.'/status', ['status' => ['invalid']])->assertUnprocessable();
        $this->patch($url.'/status', ['status' => 'lost', 'lost_reason' => 'Budget deferred'])
            ->assertSessionHasNoErrors();
        $this->get($url)->assertSee('Budget deferred')->assertSee('Moved from Won to Lost.');
        $this->patch($url.'/status', ['status' => 'qualified'])->assertSessionHasNoErrors();
        $this->assertNull($lead->refresh()->lost_reason);
        $this->assertSame(7, $lead->activities()->count());
        $this->assertTrue($lead->activities()->where('description', 'like', '%Budget deferred%')->exists());
    }

    public function test_follow_ups_can_be_scheduled_rescheduled_completed_cancelled_and_filtered(): void
    {
        $this->signIn();
        $this->freezeTime();
        $lead = Lead::factory()->create();
        $url = self::URL.'/'.$lead->id;
        $future = now()->addDay()->format('Y-m-d\TH:i');
        $this->postJson($url.'/follow-ups', ['due_at' => '2000-01-01T12:00', 'type' => 'call'])
            ->assertUnprocessable()->assertJsonValidationErrors('due_at');
        $this->post($url.'/follow-ups', ['due_at' => $future, 'type' => 'whatsapp', 'notes' => 'Ask for an update.'])
            ->assertRedirect($url);
        $item = $lead->followUps()->sole();
        $itemUrl = $url.'/follow-ups/'.$item->id;
        $this->get(self::URL.'/follow-ups')->assertSee($lead->full_name)->assertSee('WhatsApp');
        $this->travel(2)->days();
        $this->get(self::URL.'/follow-ups?scope=overdue')->assertSee($lead->full_name);
        $this->get(self::URL.'/follow-ups')->assertDontSee($lead->full_name);

        $reschedule = now()->addDay()->format('Y-m-d\TH:i');
        $this->patch($itemUrl, [
            'action' => 'reschedule', 'type' => 'meeting', 'due_at' => $reschedule, 'notes' => 'Review proposal.',
        ])->assertRedirect($url);
        $this->assertSame('meeting', $item->refresh()->type);
        $this->assertSame($reschedule, $item->due_at->format('Y-m-d\TH:i'));
        $this->assertSame('Review proposal.', $item->notes);

        $otherLead = Lead::factory()->create();
        $this->patch(self::URL."/{$otherLead->id}/follow-ups/{$item->id}", ['action' => 'complete'])->assertNotFound();
        $this->patch($itemUrl, ['action' => 'complete'])->assertRedirect($url);
        $this->assertSame('completed', $item->refresh()->status);
        $this->assertNotNull($item->resolved_at);
        $this->patchJson($itemUrl, ['action' => 'cancel'])->assertUnprocessable()->assertJsonValidationErrors('action');

        $second = LeadFollowUp::factory()->for($lead)->create();
        $this->patch($url.'/follow-ups/'.$second->id, ['action' => 'cancel'])->assertRedirect($url);
        $this->assertSame('cancelled', $second->refresh()->status);
        $this->get($url)->assertOk()->assertSee('Meeting follow-up rescheduled')->assertSee('Call follow-up cancelled');
    }

    public function test_archive_retains_sources_and_follow_ups_until_restored(): void
    {
        $this->signIn();
        $lead = Lead::factory()->create();
        $source = LeadSource::factory()->for($lead)->enquiry()->create();
        $item = LeadFollowUp::factory()->for($lead)->create();
        $url = self::URL.'/'.$lead->id;
        $this->delete($url)->assertRedirect($url);
        $this->assertSoftDeleted($lead);
        $this->get($url)->assertOk()->assertSee('Restore lead')->assertSee($source->enquiry->reference);
        $this->get($url.'/edit')->assertNotFound();
        $this->post($url.'/follow-ups')->assertNotFound();
        $this->get(self::URL.'?scope=archived')->assertSee($lead->full_name);
        $this->get(self::URL)->assertDontSee($lead->full_name);
        $this->get(self::URL.'/follow-ups')->assertDontSee($lead->full_name);
        $this->post(self::URL.'/convert/enquiry/'.$source->contact_enquiry_id)->assertRedirect($url);
        $this->get('/admin/enquiries/'.$source->contact_enquiry_id)->assertSee($lead->reference)->assertSee('(archived)');

        $this->patch($url.'/restore')->assertRedirect($url);
        $this->assertNotSoftDeleted($lead);
        $this->assertSame('pending', $item->refresh()->status);
        $this->get(self::URL.'/follow-ups')->assertSee($lead->full_name);
        $this->get($url)->assertSee('Lead restored.');
    }

    public function test_lists_filters_pagination_and_csv_share_the_same_scope(): void
    {
        $admin = $this->signIn();
        $lead = Lead::factory()->create([
            'full_name' => 'Morgan 100% Match', 'company_name' => '=SUM(1,2)', 'assigned_to' => $admin->id,
            'status' => 'qualified', 'priority' => 'urgent', 'interested_product' => 'email-automation',
            'estimated_value_minor' => 801, 'currency' => 'USD', 'internal_notes' => "Quoted \"note\"\nLine two",
        ]);
        LeadSource::factory()->for($lead)->demo()->create();
        $archived = Lead::factory()->create(['full_name' => 'Archived Prospect']);
        $archived->delete();
        Lead::factory()->count(16)->create();

        $this->get(self::URL)->assertViewHas('leads', fn ($page) => $page->total() === 17 && $page->count() === 15);
        $this->get(self::URL.'?sort=oldest')->assertViewHas('leads', fn ($page) => $page->first()->is($lead));
        $this->get(self::URL.'?page=2')->assertViewHas('leads', fn ($page) => $page->count() === 2);
        $filters = '?q=100%25&status=qualified&priority=urgent&source=demo&product=email-automation&assigned_to='.$admin->id;
        $this->get(self::URL.$filters)->assertViewHas('leads', fn ($page) => $page->total() === 1 && $page->first()->is($lead));
        $this->get(self::URL.$filters.'&view=kanban')->assertViewHas('stageCounts', fn ($counts) => $counts['qualified'] === 1);

        $export = $this->get(self::URL.'/export'.$filters)->assertDownload()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')->assertHeader('X-Content-Type-Options', 'nosniff');
        $file = fopen('php://memory', 'w+');
        fwrite($file, $export->streamedContent());
        rewind($file);
        $row = array_combine(fgetcsv($file, escape: ''), fgetcsv($file, escape: ''));
        $this->assertFalse(fgetcsv($file, escape: ''));
        fclose($file);
        $this->assertSame($lead->reference, $row['Reference']);
        $this->assertSame("'=SUM(1,2)", $row['Company']);
        $this->assertSame($lead->internal_notes, $row['Internal Notes']);
        $this->assertSame('8.01', $row['Estimated Deal Value']);
        $this->assertSame('USD', $row['Currency']);
        $archiveCsv = $this->get(self::URL.'/export?scope=archived')->assertOk()->streamedContent();
        $this->assertStringContainsString($archived->reference, $archiveCsv);
        $this->assertStringNotContainsString($lead->reference, $archiveCsv);
    }

    public function test_dashboard_counts_leads_once_and_keeps_open_estimates_separate_by_currency(): void
    {
        $this->signIn();
        $first = Lead::factory()->create(['estimated_value_minor' => 100, 'currency' => 'USD']);
        $second = Lead::factory()->create(['estimated_value_minor' => 235, 'currency' => 'EUR', 'status' => 'qualified']);
        Lead::factory()->create(['estimated_value_minor' => 999, 'currency' => 'USD', 'status' => 'won']);
        $archived = Lead::factory()->create(['estimated_value_minor' => 999, 'currency' => 'EUR']);
        $archived->delete();

        LeadSource::factory()->for($first)->enquiry()->create();
        LeadSource::factory()->for($first)->demo()->create();
        LeadFollowUp::factory()->for($first)->create();
        LeadFollowUp::factory()->for($second)->create(['due_at' => now()->subMinute()]);
        LeadFollowUp::factory()->for($archived)->create();
        LeadFollowUp::factory()->for($second)->create(['status' => 'completed']);

        $this->get('/admin')->assertOk()->assertSee('Estimated Pipeline Value')->assertSee('Sales Pipeline')
            ->assertViewHas('leadSummary', fn ($summary) => $summary['total'] === 3 && $summary['active'] === 2
                && $summary['new'] === 1 && $summary['converted'] === 1 && $summary['stages']['won'] === 1
                && $summary['followUps'] === ['upcoming' => 1, 'overdue' => 1]
                && $summary['estimates'] === ['EUR' => 235, 'USD' => 100]);
    }

    private function signIn(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        return $admin;
    }
}
