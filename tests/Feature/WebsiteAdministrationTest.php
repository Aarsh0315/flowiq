<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\Product;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\Admin\AdminAudit;
use App\Services\Settings\WebsiteSettings;
use Database\Seeders\WebsiteSettingSeeder;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebsiteAdministrationTest extends TestCase
{
    private const OLD_PASSWORD = 'OriginalPassword123';

    public function test_migration_and_initializer_keep_existing_values_and_leave_contact_details_empty(): void
    {
        $this->assertSame('FlowIQ', WebsiteSetting::findOrFail('business_name')->value);
        $this->assertTrue(WebsiteSetting::findOrFail('notify_enquiries')->value);
        $this->assertNull(WebsiteSetting::findOrFail('business_email')->value);
        $this->assertNull(WebsiteSetting::findOrFail('linkedin')->value);
        $this->assertDatabaseCount('website_settings', collect(config('website'))->sum(fn ($section) => count($section)));

        $this->signIn();
        $this->patch('/admin/settings/general', [
            'business_name' => 'FlowIQ Operations', 'brand_tagline' => 'Better follow-ups', 'company_description' => 'Company profile.',
        ])->assertSessionHasNoErrors();
        $snapshot = WebsiteSetting::findOrFail('business_name')->getAttributes();
        $this->seed(WebsiteSettingSeeder::class);
        $this->seed(WebsiteSettingSeeder::class);
        $this->assertSame($snapshot, WebsiteSetting::findOrFail('business_name')->getAttributes());
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'settings', 'action' => 'updated', 'record_reference' => 'General Settings']);
    }

    public function test_settings_apply_to_public_content_and_seo_while_product_overrides_win(): void
    {
        $this->signIn();
        $this->get('/contact')->assertOk()->assertDontSee('Contact information');
        $this->patch('/admin/settings/content', [
            'homepage_headline' => "Clearer customer work.\nStart here.",
            'homepage_description' => 'Homepage overview with <FlowIQ> notation.',
            'about_text' => 'Our public about text.',
            'contact_intro' => 'Our public contact introduction.',
            'footer_description' => 'Public footer description.',
            'cta_text' => 'Request a walkthrough',
        ])->assertSessionHasNoErrors();
        $this->patch('/admin/settings/general', [
            'business_name' => 'FlowIQ Teams', 'brand_tagline' => 'Work with clarity', 'company_description' => 'Organization overview with <FlowIQ> notation.',
        ])->assertSessionHasNoErrors();
        $this->patch('/admin/settings/seo', [
            'seo_title' => 'FlowIQ Default SEO',
            'seo_description' => 'Updated default search description.',
            'social_image' => 'https://assets.example.test/flowiq.png',
        ])->assertSessionHasNoErrors();
        $this->patch('/admin/settings/contact', [
            'business_email' => 'hello@example.test', 'phone_number' => '+91 99999 00000',
            'whatsapp_number' => null, 'business_address' => "Floor 2\nBusiness district",
        ])->assertSessionHasNoErrors();
        $this->patch('/admin/settings/social', [
            'linkedin' => 'https://www.linkedin.com/company/example', 'instagram' => null, 'facebook' => null,
            'youtube' => null, 'x' => null, 'github' => null,
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertSeeInOrder(['Clearer customer work.', 'Start here.'])
            ->assertSee('Homepage overview with &lt;FlowIQ&gt; notation.', false)
            ->assertSee('FlowIQ Teams')->assertSee('Work with clarity')->assertSee('Public footer description.')
            ->assertSee('Request a walkthrough')->assertSee('<title>FlowIQ Default SEO</title>', false)
            ->assertSee('Updated default search description.')->assertSee('https://assets.example.test/flowiq.png')
            ->assertSee('https://www.linkedin.com/company/example')->assertDontSee('<FlowIQ>', false);
        $this->get('/about')->assertOk()->assertSee('Our public about text.');
        $this->get('/contact')->assertOk()->assertSee('Our public contact introduction.')
            ->assertSee('mailto:hello@example.test', false)->assertSee('tel:+919999900000', false)
            ->assertSee('Floor 2')->assertDontSee('https://wa.me/', false);
        $seoTitle = Product::whereSlug('whatsapp-automation')->sole()->seo_title;
        $this->get('/products/whatsapp-automation')->assertOk()->assertSee($seoTitle)
            ->assertDontSee('FlowIQ Default SEO')->assertSee('data-demo-start', false);
        $this->assertArrayNotHasKey('notify_enquiries', app(WebsiteSettings::class)->publicValues());
        $this->assertArrayNotHasKey('lead_currency', app(WebsiteSettings::class)->publicValues());

        $this->patch('/admin/settings/contact', [
            'business_email' => null, 'phone_number' => null, 'whatsapp_number' => null, 'business_address' => null,
        ])->assertSessionHasNoErrors();
        $this->assertNull(WebsiteSetting::findOrFail('business_email')->value);
        $this->get('/contact')->assertDontSee('mailto:hello@example.test', false);
    }

    public function test_settings_reject_invalid_types_and_external_urls_and_ignore_unknown_keys(): void
    {
        $this->signIn();
        $this->patchJson('/admin/settings/social', [
            'linkedin' => 'http://www.linkedin.com/company/example', 'instagram' => null, 'facebook' => null,
            'youtube' => null, 'x' => ['value' => 'https://x.com/example'], 'github' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors(['linkedin', 'x']);
        $this->patchJson('/admin/settings/business', [
            'business_timezone' => 'Invalid/Zone', 'lead_currency' => 'ZZZ', 'business_hours' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors(['business_timezone', 'lead_currency']);
        $this->patchJson('/admin/settings/contact', [
            'business_email' => 'invalid', 'phone_number' => 'call me', 'whatsapp_number' => '123', 'business_address' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors(['business_email', 'phone_number', 'whatsapp_number']);
        $this->patch('/admin/settings/general', [
            'business_name' => 'FlowIQ', 'brand_tagline' => 'Intelligence in Motion', 'company_description' => WebsiteSetting::findOrFail('company_description')->value,
            'api_key' => 'unused-example',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('website_settings', ['key' => 'api_key']);
        $this->assertDatabaseCount('admin_activity_logs', 0);
    }

    public function test_business_defaults_apply_to_new_entries_without_rewriting_historical_times_or_currency(): void
    {
        $this->signIn();
        $lead = Lead::factory()->create(['estimated_value_minor' => 2500, 'currency' => 'USD']);
        $item = LeadFollowUp::factory()->for($lead)->create();
        $scheduled = DemoRequest::factory()->scheduled('Asia/Kolkata')->create();
        $unscheduled = DemoRequest::factory()->create();
        $slot = $scheduled->scheduled_at->toDateTimeString();
        $due = $item->due_at->toDateTimeString();

        $this->patch('/admin/settings/business', [
            'business_timezone' => 'Europe/London', 'lead_currency' => 'GBP', 'business_hours' => 'Monday to Friday',
        ])->assertSessionHasNoErrors();

        $this->get('/admin/leads/create')->assertViewHas('lead', fn (Lead $draft) => $draft->currency === 'GBP');
        $this->get('/admin/demo-requests/'.$unscheduled->id)->assertViewHas('businessTimezone', 'Europe/London');
        $this->post('/admin/leads', [
            'full_name' => 'New customer', 'email' => 'new@example.test', 'priority' => 'normal', 'estimated_value' => '10.50',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('leads', ['email' => 'new@example.test', 'currency' => 'GBP', 'estimated_value_minor' => 1050]);
        $this->assertSame('USD', $lead->refresh()->currency);
        $this->assertSame('Asia/Kolkata', $scheduled->refresh()->scheduled_timezone);
        $this->assertSame($slot, $scheduled->scheduled_at->toDateTimeString());
        $this->assertSame($due, $item->refresh()->due_at->toDateTimeString());
    }

    public function test_preferences_filter_in_app_alerts_without_reading_or_resolving_records(): void
    {
        $this->signIn();
        $enquiry = ContactEnquiry::factory()->create();
        $demo = DemoRequest::factory()->create();
        LeadFollowUp::factory()->create(['due_at' => now()->addHour()]);
        LeadFollowUp::factory()->create(['due_at' => now()->subHour()]);
        LeadFollowUp::factory()->create(['due_at' => now()->addDays(3)]);

        $this->get('/admin')->assertViewHas('unreadTotalCount', 4)
            ->assertSee('Follow-ups due in the next 24 hours')->assertSee('Overdue follow-ups');
        $this->patch('/admin/settings/notifications', [
            'notify_enquiries' => '0', 'notify_demos' => '1', 'notify_upcoming' => '0', 'notify_overdue' => '0',
        ])->assertSessionHasNoErrors();
        $this->assertFalse(WebsiteSetting::findOrFail('notify_enquiries')->value);
        $this->get('/admin')->assertViewHas('unreadTotalCount', 1)->assertViewHas('unreadEnquiriesCount', 0)
            ->assertDontSee('Follow-ups due in the next 24 hours');
        $this->assertNull($enquiry->refresh()->read_at);
        $this->assertNull($demo->refresh()->read_at);
        $this->assertSame(3, LeadFollowUp::whereStatus('pending')->count());
    }

    public function test_profile_protects_email_and_roles_and_records_safe_summaries(): void
    {
        $user = $this->signIn();
        $other = User::factory()->create();
        $this->get('/admin/profile')->assertOk()->assertSee($user->roleLabel());
        $this->patch('/admin/profile', [
            'name' => 'Updated name', 'email' => $user->email, 'role' => 'super_admin', 'is_admin' => false, 'is_active' => false,
        ])->assertSessionHasNoErrors();
        $this->assertSame('admin', $user->refresh()->role);
        $this->assertTrue($user->isAdmin());
        $this->patchJson('/admin/profile', ['name' => $user->name, 'email' => 'new@example.test'])
            ->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->patchJson('/admin/profile', [
            'name' => $user->name, 'email' => $other->email, 'current_password' => self::OLD_PASSWORD,
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->patch('/admin/profile', [
            'name' => $user->name, 'email' => 'NEW@EXAMPLE.TEST', 'current_password' => self::OLD_PASSWORD,
        ])->assertSessionHasNoErrors();
        $this->assertSame('new@example.test', $user->refresh()->email);
        $log = AdminActivityLog::where('module', 'profile')->latest('id')->firstOrFail();
        $this->assertSame(['Email'], $log->changed_fields);
        $this->assertStringNotContainsString('new@example.test', $log->toJson());
    }

    public function test_password_change_requires_current_password_and_new_credentials_work(): void
    {
        $user = $this->signIn();
        $payload = ['password' => 'ReplacementPassword123', 'password_confirmation' => 'ReplacementPassword123'];
        $this->patchJson('/admin/profile/password', $payload + ['current_password' => 'incorrect'])
            ->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->patchJson('/admin/profile/password', $payload + ['current_password' => ['incorrect']])
            ->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->patchJson('/admin/profile/password', [
            'current_password' => self::OLD_PASSWORD,
            'password' => "Invalid\0Password123",
            'password_confirmation' => "Invalid\0Password123",
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->patch('/admin/profile/password', $payload + ['current_password' => self::OLD_PASSWORD])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check($payload['password'], $user->refresh()->password));
        $this->assertFalse(Hash::check(self::OLD_PASSWORD, $user->password));
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'profile', 'action' => 'password_changed', 'actor_id' => $user->id, 'changed_fields' => '[]']);
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => $user->email, 'password' => $payload['password']])->assertRedirect('/admin');
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'authentication', 'action' => 'logout', 'actor_id' => $user->id]);
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'authentication', 'action' => 'login', 'actor_id' => $user->id]);
        $this->assertStringNotContainsString($payload['password'], AdminActivityLog::all()->toJson());
    }

    public function test_audit_records_meaningful_mutations_and_omits_customer_data(): void
    {
        $actor = $this->signIn();
        $enquiry = ContactEnquiry::factory()->create();
        $demo = DemoRequest::factory()->create();

        $this->get('/admin/enquiries/'.$enquiry->id)->assertOk();
        $this->assertDatabaseCount('admin_activity_logs', 0);
        $this->patch('/admin/enquiries/'.$enquiry->id.'/notes', ['internal_notes' => 'Private customer note'])->assertSessionHasNoErrors();
        $this->patch('/admin/demo-requests/'.$demo->id.'/schedule', [
            'scheduled_date' => now()->addDay()->toDateString(), 'scheduled_time' => '10:15', 'scheduled_timezone' => 'UTC',
            'meeting_link' => 'https://example.test/private-meeting',
        ])->assertSessionHasNoErrors();

        $this->post('/admin/leads', ['full_name' => 'Private Lead Name', 'email' => 'private@example.test', 'priority' => 'normal'])
            ->assertSessionHasNoErrors();
        $lead = Lead::sole();
        $this->patch('/admin/leads/'.$lead->id.'/status', ['status' => 'qualified'])->assertSessionHasNoErrors();
        $this->post('/admin/leads/'.$lead->id.'/follow-ups', [
            'type' => 'call', 'due_at' => now()->addDay()->format('Y-m-d\TH:i'), 'notes' => 'Private follow-up note',
        ])->assertSessionHasNoErrors();
        $item = $lead->followUps()->sole();
        $this->patch('/admin/leads/'.$lead->id.'/follow-ups/'.$item->id, ['action' => 'complete'])->assertSessionHasNoErrors();
        $this->patch('/admin/products/whatsapp-automation/publication', ['is_visible' => '0'])->assertSessionHasNoErrors();

        foreach ([
            ['enquiries', 'updated', $enquiry->id], ['demo-requests', 'scheduled', $demo->id],
            ['leads', 'created', $lead->id], ['leads', 'stage_changed', $lead->id],
            ['follow-ups', 'scheduled', $item->id], ['follow-ups', 'completed', $item->id],
        ] as [$module, $action, $id]) {
            $this->assertDatabaseHas('admin_activity_logs', ['actor_id' => $actor->id, 'module' => $module, 'action' => $action, 'record_id' => $id]);
        }
        $this->assertDatabaseHas('admin_activity_logs', ['module' => 'products', 'action' => 'publication_changed', 'record_reference' => 'whatsapp-automation']);
        $data = AdminActivityLog::all()->toJson();
        foreach (['Private customer note', 'private-meeting', 'Private Lead Name', 'private@example.test', 'Private follow-up note'] as $private) {
            $this->assertStringNotContainsString($private, $data);
        }
    }

    public function test_activity_logs_are_searchable_filtered_paginated_and_read_only(): void
    {
        $actor = $this->signIn();
        $audit = app(AdminAudit::class);
        for ($i = 0; $i < 22; $i++) {
            $audit->record($actor, 'products', 'updated', $i + 1, 'Reference-'.$i, ['SEO title']);
        }

        $this->get('/admin/activity-logs')->assertViewHas('logs', fn ($logs) => $logs->total() === 22 && $logs->count() === 20);
        $this->get('/admin/activity-logs?page=2')->assertViewHas('logs', fn ($logs) => $logs->count() === 2);
        $this->get('/admin/activity-logs?module=products&action=updated&actor='.$actor->id.'&q=Reference-21')
            ->assertViewHas('logs', fn ($logs) => $logs->total() === 1);
        $log = AdminActivityLog::latest('id')->firstOrFail();
        $this->get('/admin/activity-logs/'.$log->id)->assertOk()->assertSee('Changed fields')->assertSee('SEO title');
        $this->delete('/admin/activity-logs/'.$log->id)->assertStatus(405);
        $this->assertDatabaseCount('admin_activity_logs', 22);
    }

    public function test_new_routes_require_active_admin_and_profile_targets_only_the_signed_in_user(): void
    {
        $routes = [
            ['GET', '/admin/settings'], ['PATCH', '/admin/settings/general'],
            ['GET', '/admin/activity-logs'], ['GET', '/admin/activity-logs/1'],
            ['GET', '/admin/profile'], ['PATCH', '/admin/profile'], ['PATCH', '/admin/profile/password'],
        ];
        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertForbidden();
        }
        $this->actingAs(User::factory()->admin()->inactive()->create())->get('/admin/profile')->assertRedirect('/admin/login');
    }

    private function signIn(): User
    {
        $user = User::factory()->admin('admin')->create(['password' => self::OLD_PASSWORD]);
        $this->actingAs($user);

        return $user;
    }
}
