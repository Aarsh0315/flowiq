<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_admin_login(): void
    {
        $protectedPaths = [
            '/admin',
            '/admin/enquiries',
            '/admin/demo-requests',
            '/admin/leads',
            '/admin/products',
            '/admin/settings',
            '/admin/activity-logs',
            '/admin/profile',
        ];

        foreach ($protectedPaths as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }

        $this->post('/admin/logout')->assertRedirect('/admin/login');
    }

    public function test_admin_login_screen_renders_cleanly_and_public_registration_does_not_exist(): void
    {
        $login = $this->get('/admin/login');
        $login->assertStatus(200);
        $login->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $login->assertSee('Sign in to FlowIQ', false);
        $login->assertSee('data-admin-theme-toggle', false);
        $login->assertSee('name="_token"', false);

        // Ensure no public or admin registration routes exist
        $this->get('/register')->assertStatus(404);
        $this->post('/register')->assertStatus(404);
        $this->get('/admin/register')->assertStatus(404);
        $this->post('/admin/register')->assertStatus(404);
    }

    public function test_csrf_protection_middleware_is_enforced_on_admin_post_routes(): void
    {
        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $loginRoute = Route::getRoutes()->getByName('admin.login.store');
        $logoutRoute = Route::getRoutes()->getByName('admin.logout');

        $this->assertNotNull($loginRoute);
        $this->assertNotNull($logoutRoute);

        $this->assertContains('web', $loginRoute->gatherMiddleware());
        $this->assertContains('web', $logoutRoute->gatherMiddleware());
        $this->assertContains(ValidateCsrfToken::class, $kernel->getMiddlewareGroups()['web'] ?? []);
    }

    public function test_active_administrator_can_authenticate_and_session_is_regenerated(): void
    {
        $admin = User::factory()->admin('super_admin')->create([
            'name' => 'Aarsh Admin',
            'email' => 'admin@flowiq.test',
            'password' => Hash::make('StrongPass123!'),
        ]);

        $initialSessionId = $this->app['session']->getId();

        $response = $this->post('/admin/login', [
            'email' => '  ADMIN@flowiq.test ',
            'password' => 'StrongPass123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($initialSessionId, $this->app['session']->getId());

        $admin->refresh();
        $this->assertNotNull($admin->last_login_at);
        $this->assertNotEmpty($admin->last_login_ip);

        // Authenticated admin visiting /admin/login is redirected to /admin
        $this->get('/admin/login')->assertRedirect('/admin');
    }

    public function test_non_admin_users_are_denied_admin_login_and_routes(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'member@flowiq.test',
            'password' => Hash::make('StrongPass123!'),
            'is_admin' => false,
        ]);

        // Non-admin cannot log in through /admin/login
        $loginAttempt = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'member@flowiq.test',
            'password' => 'StrongPass123!',
        ]);

        $loginAttempt->assertRedirect('/admin/login');
        $loginAttempt->assertSessionHasErrors('email');
        $this->assertGuest();

        // Non-admin session receives 403 Forbidden on /admin routes
        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/leads')->assertForbidden();
    }

    public function test_inactive_administrators_cannot_login_or_retain_active_session(): void
    {
        $inactiveAdmin = User::factory()->admin()->inactive()->create([
            'email' => 'inactive@flowiq.test',
            'password' => Hash::make('StrongPass123!'),
        ]);

        $inactiveAttempt = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'inactive@flowiq.test',
            'password' => 'StrongPass123!',
        ]);

        $inactiveAttempt->assertRedirect('/admin/login');
        $inactiveAttempt->assertSessionHasErrors('email');
        $this->assertGuest();

        // Mid-session deactivated admin is forced out cleanly
        $this->actingAs($inactiveAdmin)
            ->get('/admin')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_endpoint_enforces_rate_limiting_after_five_failed_attempts(): void
    {
        Event::fake([Lockout::class]);

        $admin = User::factory()->admin()->create([
            'email' => 'ratelimit@flowiq.test',
            'password' => Hash::make('CorrectPass123!'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $resp = $this->from('/admin/login')->post('/admin/login', [
                'email' => 'ratelimit@flowiq.test',
                'password' => 'WrongPassword!',
            ]);
            $resp->assertRedirect('/admin/login');
            $resp->assertSessionHasErrors('email');
        }

        // 6th attempt triggers Lockout even if the right password is supplied
        $lockedResp = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'ratelimit@flowiq.test',
            'password' => 'CorrectPass123!',
        ]);

        $lockedResp->assertRedirect('/admin/login');
        $lockedResp->assertSessionHasErrors('email');
        $this->assertGuest();
        Event::assertDispatched(Lockout::class);

        // Clearing the limiter allows valid sign-in again
        RateLimiter::clear('ratelimit@flowiq.test|127.0.0.1');
        $this->post('/admin/login', [
            'email' => 'ratelimit@flowiq.test',
            'password' => 'CorrectPass123!',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_administrator_can_logout_securely_and_get_logout_is_disallowed(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/logout')
            ->assertStatus(405);

        $logout = $this->actingAs($admin)->post('/admin/logout');
        $logout->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_artisan_admin_create_command_provisions_admin_securely_and_validates_inputs(): void
    {
        // Interactive execution
        $this->artisan('admin:create')
            ->expectsQuestion('Administrator full name', 'Priya Sharma')
            ->expectsQuestion('Administrator email address', 'PRIYA@FLOWIQ.TEST')
            ->expectsQuestion('Password (minimum 10 characters, mixed case & numbers)', 'SecureFlowIQ99')
            ->expectsQuestion('Confirm password', 'SecureFlowIQ99')
            ->assertExitCode(0);

        $created = User::query()->where('email', 'priya@flowiq.test')->first();
        $this->assertNotNull($created);
        $this->assertTrue($created->isAdmin());
        $this->assertSame('super_admin', $created->role);
        $this->assertNotSame('SecureFlowIQ99', $created->password);
        $this->assertTrue(Hash::check('SecureFlowIQ99', $created->password));

        // Duplicate email is rejected
        $this->artisan('admin:create', [
            '--name' => 'Duplicate User',
            '--email' => 'priya@flowiq.test',
            '--password' => 'SecureFlowIQ99',
        ])->assertExitCode(1);

        // Weak password is rejected
        $this->artisan('admin:create', [
            '--name' => 'Weak Password Admin',
            '--email' => 'weak@flowiq.test',
            '--password' => 'weakpass',
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'weak@flowiq.test']);
    }

    public function test_admin_dashboard_and_coming_soon_modules_render_all_required_sections_and_zero_states(): void
    {
        $admin = User::factory()->admin('super_admin')->create([
            'name' => 'FlowIQ Lead Admin',
            'email' => 'lead@flowiq.test',
        ]);

        $dashboard = $this->actingAs($admin)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        // Sidebar items
        $sidebarItems = [
            'Dashboard',
            'Contact Enquiries',
            'Demo Requests',
            'Leads',
            'Products',
            'Website Settings',
            'Activity Logs',
            'Admin Profile',
            'Logout',
            'Coming Soon',
        ];
        foreach ($sidebarItems as $label) {
            $dashboard->assertSee($label, false);
        }

        // Dashboard metrics, charts, recent panels, notifications & quick actions
        $dashboardElements = [
            'Total Enquiries',
            'Total Demo Requests',
            'New Leads',
            'Converted Leads',
            'Enquiry Activity',
            'Product Interest',
            'WhatsApp Automation',
            'Instagram Automation',
            'AI Chatbots',
            'Email Automation',
            'AI Voice Agents',
            'Recent Enquiries',
            'No contact enquiries yet',
            'Recent Demo Requests',
            'No demo requests yet',
            'Notifications',
            'Quick Actions',
            'data-sidebar-collapse-toggle',
            'data-admin-theme-toggle',
        ];
        foreach ($dashboardElements as $text) {
            $dashboard->assertSee($text, false);
        }

        // Active Contact Enquiries module renders live inbox (not Coming Soon)
        $enquiriesResp = $this->actingAs($admin)->get('/admin/enquiries');
        $enquiriesResp->assertStatus(200);
        $enquiriesResp->assertSee('Contact Enquiries', false);
        $enquiriesResp->assertSee('Active Inbox', false);
        $enquiriesResp->assertSee('Export CSV', false);

        $this->get('/admin/demo-requests')
            ->assertOk()
            ->assertSee('Active Queue')
            ->assertSee('Export CSV');

        $this->get('/admin/leads')->assertOk()->assertSee('Create Lead')->assertSee('Kanban');

        $this->get('/admin/products')->assertOk()->assertSee('Product Catalogue');

        // Remaining sidebar modules render their Coming Soon previews.
        $comingSoonModules = [
            'settings' => 'Website Settings',
            'activity-logs' => 'Activity Logs',
            'profile' => 'Admin Profile',
        ];

        foreach ($comingSoonModules as $slug => $title) {
            $modResp = $this->actingAs($admin)->get("/admin/{$slug}");
            $modResp->assertStatus(200);
            $modResp->assertSee($title, false);
            $modResp->assertSee('Coming Soon', false);
        }

        $this->actingAs($admin)->get('/admin/unknown-module')->assertStatus(404);
    }
}
