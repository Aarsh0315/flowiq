<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CsvSanitizer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class FinalHardeningTest extends TestCase
{
    public function test_every_protected_admin_route_denies_guests_and_nonadministrators(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with((string) $route->getName(), 'admin.')
                && in_array('auth', $route->gatherMiddleware(), true))
            ->map(fn ($route) => [
                $route->methods()[0],
                '/'.preg_replace_callback('/\{([^}]+)\}/', fn ($match) => match ($match[1]) {
                    'type' => 'enquiry',
                    'section' => 'general',
                    'product' => 'whatsapp-automation',
                    default => '1',
                }, $route->uri()),
            ]);
        $this->assertGreaterThan(40, $routes->count());

        foreach ($routes as [$method, $uri]) {
            $this->call($method, $uri)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method, $uri]) {
            $this->call($method, $uri)->assertForbidden();
        }
    }

    public function test_headers_cover_public_pages_admin_pages_and_auth_redirects(): void
    {
        $this->assertBaselineHeaders($this->get('/')->assertOk());
        $this->assertBaselineHeaders($this->get('/admin/login')->assertOk())
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertBaselineHeaders($this->get('/admin/leads')->assertRedirect('/admin/login'))
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_existing_session_is_invalidated_after_a_password_change(): void
    {
        $admin = User::factory()->admin()->create();
        $previousHash = $admin->password;
        $admin->forceFill(['password' => 'SecondPassword123'])->save();

        $this->actingAs($admin)->withSession([
            'password_hash_web' => $previousHash,
        ])->get('/admin/profile')->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->assertTrue(Hash::check('SecondPassword123', $admin->password));
    }

    public function test_admin_sign_in_preserves_an_internal_intended_page(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'FirstPassword123']);
        $path = '/admin/leads?view=kanban';
        $this->get($path)->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'FirstPassword123'])
            ->assertRedirect($path);
    }

    public function test_contact_throttle_preserves_only_supported_scalar_input(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contact', [])->assertUnprocessable();
        }

        $this->post('/contact', ['full_name' => ['invalid'], 'company_name' => 'QA Company', 'unused' => 'discard'])
            ->assertSessionHasInput('company_name', 'QA Company')->assertSessionHasErrors('rate_limit');
        $this->assertNull(session()->getOldInput('full_name'));
        $this->assertNull(session()->getOldInput('unused'));
        $this->get('/contact')->assertOk()->assertSee('QA Company');
    }

    public function test_csv_sanitization_preserves_safe_text_and_escapes_control_prefixes(): void
    {
        $this->assertSame('Plain label', CsvSanitizer::sanitize('Plain label'));
        $this->assertSame("'\tIndented label", CsvSanitizer::sanitize("\tIndented label"));
        $this->assertSame("'\nIndented label", CsvSanitizer::sanitize("\rIndented label"));
        $this->assertSame("'\u{00A0}+123", CsvSanitizer::sanitize("\u{00A0}+123"));
    }

    private function assertBaselineHeaders(TestResponse $response): TestResponse
    {
        return $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy', "base-uri 'self'; frame-ancestors 'none'; object-src 'none'; form-action 'self'");
    }
}
