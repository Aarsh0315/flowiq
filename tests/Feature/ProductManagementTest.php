<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\Product;
use App\Models\User;
use App\Services\Content\ProductContentService;
use Database\Seeders\ProductSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    private const WHATSAPP = 'whatsapp-automation';

    private const PUBLIC = ['whatsapp-automation', 'instagram-automation', 'ai-chatbots-and-assistants', 'email-automation', 'ai-voice-agents'];

    private const ADMIN = '/admin/products/whatsapp-automation';

    public function test_migration_imports_all_configured_products_and_reseeding_preserves_admin_changes(): void
    {
        $service = app(ProductContentService::class);
        $this->assertSame(array_column($service->getConfiguredProducts(), 'slug'), Product::inDisplayOrder()->pluck('slug')->all());
        $this->assertSame(self::PUBLIC, $service->getPublicSlugs());
        $this->assertDatabaseCount('products', 11);
        $this->assertDatabaseHas('products', ['slug' => 'document-ai', 'is_visible' => false, 'development_status' => 'planned']);

        $product = $this->whatsApp();
        $product->update(['name' => 'Updated product', 'is_visible' => false, 'display_order' => 50]);
        $snapshot = $product->refresh()->getAttributes();
        $this->seed(ProductSeeder::class);
        $this->seed(ProductSeeder::class);

        $this->assertSame($snapshot, $product->refresh()->getAttributes());
        $this->assertDatabaseCount('products', 11);
        $this->assertSame(array_slice(self::PUBLIC, 1), $service->getPublicSlugs());
    }

    public function test_admin_edits_product_content_order_status_and_escaped_seo_without_changing_visibility(): void
    {
        $this->signIn();
        $product = $this->whatsApp();
        $changes = [
            'name' => 'WhatsApp for Teams',
            'short_description' => 'A concise catalogue summary.',
            'detailed_description' => 'A detailed product introduction for teams.',
            'development_status' => 'beta',
            'display_order' => 99,
            'seo_title' => 'Search title & FlowIQ',
            'meta_description' => 'Search summary with <FlowIQ> notation.',
        ];
        $this->get(self::ADMIN.'/edit')->assertOk()->assertSee('Meta description');
        $this->patchJson(self::ADMIN, $changes + ['slug' => 'renamed-slug'])->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patch(self::ADMIN, $changes)->assertRedirect(self::ADMIN)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', $changes + ['slug' => self::WHATSAPP, 'is_visible' => true, 'is_featured' => true]);
        $this->assertSame($product->id, $this->whatsApp()->id);

        $this->get('/products/whatsapp-automation')->assertOk()
            ->assertSee('WhatsApp for Teams')->assertSee('Beta')->assertSee($changes['detailed_description'])
            ->assertSee('<title>Search title &amp; FlowIQ</title>', false)
            ->assertSee('<meta name="description" content="Search summary with &lt;FlowIQ&gt; notation.">', false)
            ->assertDontSee('<FlowIQ>', false)
            ->assertSee('data-demo-start', false);
        $this->get('/products')->assertSee($changes['short_description'])
            ->assertSeeInOrder(['id="product-instagram-automation"', 'id="product-whatsapp-automation"'], false);
        $this->get('/')->assertSeeInOrder(['id="showcase-tab-instagram-automation"', 'id="showcase-tab-whatsapp-automation"'], false);
        $this->get('/admin/products?q=Teams&status=beta&visibility=public&featured=yes')->assertOk()
            ->assertViewHas('products', fn ($page) => $page->count() === 1 && $page->first()->is($product));
    }

    public function test_publication_and_homepage_feature_controls_are_independent_of_status(): void
    {
        $this->signIn();
        $this->patch(self::ADMIN.'/publication', ['is_featured' => '0'])->assertRedirect(self::ADMIN);
        $this->get('/')->assertDontSee('id="showcase-tab-whatsapp-automation"', false)
            ->assertSee('id="workflow-tab-whatsapp-automation"', false);
        $this->get('/products/whatsapp-automation')->assertOk();

        $this->patch(self::ADMIN.'/publication', ['is_visible' => '0', 'is_featured' => '1'])->assertRedirect(self::ADMIN);
        $this->assertDatabaseHas('products', ['slug' => self::WHATSAPP, 'development_status' => 'in_development', 'is_featured' => true, 'is_visible' => false]);

        foreach (['/', '/products', '/contact', '/book-demo?product=whatsapp-automation', '/sitemap.xml'] as $uri) {
            $this->get($uri)->assertOk()->assertDontSee(self::WHATSAPP, false);
        }
        $this->get('/products/whatsapp-automation')->assertNotFound();
        $this->get(self::ADMIN)->assertDontSee('Preview public page');

        $this->postJson('/contact', [
            'full_name' => 'Tester Name', 'business_email' => 'f5@example.test', 'company_name' => 'QA Team',
            'enquiry_type' => 'WhatsApp or Instagram Messaging Automation', 'related_product' => self::WHATSAPP,
            'message' => 'We would like to discuss customer follow-up workflows.', 'privacy_consent' => '1',
        ])->assertUnprocessable()->assertJsonValidationErrors('related_product');
        $this->postJson('/book-demo', [
            'first_name' => 'Tester', 'last_name' => 'Name', 'business_email' => 'f5@example.test',
            'company_name' => 'QA Team', 'interested_product' => self::WHATSAPP,
            'business_requirements' => 'We would like to discuss customer follow-up workflows.', 'privacy_consent' => '1',
        ])->assertUnprocessable()->assertJsonValidationErrors('interested_product');

        $this->patch(self::ADMIN.'/publication', ['is_visible' => '1'])->assertRedirect(self::ADMIN);
        $this->get('/contact')->assertSee('value="whatsapp-automation"', false);
        $this->get('/book-demo?product=whatsapp-automation')->assertViewHas('selectedProduct', fn ($product) => $product['slug'] === self::WHATSAPP);
        $this->get('/sitemap.xml')->assertSee('/products/whatsapp-automation', false);
        $this->get(self::ADMIN)->assertSee('Preview public page');
    }

    public function test_only_an_explicit_publication_can_enable_a_previously_hidden_configured_page(): void
    {
        $this->signIn();
        $this->get('/products/crm-automation')->assertNotFound();

        $product = Product::whereSlug('crm-automation')->firstOrFail();
        $product->update(['development_status' => 'available']);
        $this->get('/products/crm-automation')->assertNotFound();

        $this->patch('/admin/products/crm-automation/publication', ['is_visible' => '1'])->assertSessionHasNoErrors();
        $this->get('/products/crm-automation')->assertOk()->assertSee('CRM Automation')->assertSee('Available')
            ->assertDontSee('Laravel &amp; PHP', false);
        $this->get('/contact')->assertSee('value="crm-automation"', false);

        $unconfigured = Product::factory()->create(['slug' => 'unconfigured-product']);
        $this->patchJson("/admin/products/{$unconfigured->slug}/publication", ['is_visible' => '1'])
            ->assertUnprocessable()->assertJsonValidationErrors('is_visible');
        $this->get('/products/unconfigured-product')->assertNotFound();
    }

    public function test_hidden_products_remain_linked_to_crm_records_and_statistics(): void
    {
        $this->signIn();
        $product = $this->whatsApp();
        $enquiry = ContactEnquiry::factory()->create(['related_product' => $product->slug]);
        $demo = DemoRequest::factory()->archived()->create(['interested_product' => $product->slug]);
        $lead = Lead::factory()->create(['interested_product' => $product->slug]);
        $this->patch(self::ADMIN.'/publication', ['is_visible' => '0'])->assertSessionHasNoErrors();

        foreach ([$enquiry, $demo, $lead] as $record) {
            $this->assertTrue($record->refresh()->product->is($product));
        }
        $this->get(self::ADMIN)->assertOk()->assertViewHas('product', fn (Product $loaded) => $loaded->enquiries_count === 1 && $loaded->demo_requests_count === 1 && $loaded->archived_demo_requests_count === 1);
        $this->get('/admin/enquiries?product='.$product->slug)->assertSee($enquiry->reference);
        $this->get('/admin/demo-requests?scope=archived&product='.$product->slug)->assertSee($demo->reference);
        $this->get('/admin/leads/'.$lead->id.'/edit')->assertOk()->assertSee($product->name);
        $this->post('/admin/leads/convert/enquiry/'.$enquiry->id)->assertSessionHasNoErrors();
        $this->assertSame($product->slug, $enquiry->leadSource()->sole()->lead->interested_product);
    }

    public function test_sqlite_protects_slugs_and_products_referenced_by_customer_records(): void
    {
        $product = $this->whatsApp();
        $this->assertRejectedWrite(fn () => DB::table('products')->where('id', $product->id)->update(['slug' => 'new-slug']), 'Product slugs are immutable');

        $enquiry = ContactEnquiry::factory()->create(['related_product' => $product->slug]);
        $demo = DemoRequest::factory()->archived()->create(['interested_product' => 'instagram-automation']);
        $lead = Lead::factory()->create(['interested_product' => 'email-automation']);
        $lead->delete();

        foreach ([$enquiry->related_product, $demo->interested_product, $lead->interested_product] as $slug) {
            $this->assertRejectedWrite(fn () => DB::table('products')->where('slug', $slug)->delete(), 'Product has historical customer references');
        }
        $this->assertDatabaseCount('products', 11);
    }

    public function test_product_admin_routes_require_an_active_admin_and_have_no_delete_endpoint(): void
    {
        $routes = [
            ['GET', '/admin/products'], ['GET', self::ADMIN], ['GET', self::ADMIN.'/edit'],
            ['PATCH', self::ADMIN], ['PATCH', self::ADMIN.'/publication'],
        ];
        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertForbidden();
        }
        $this->actingAs(User::factory()->admin()->inactive()->create())->get(self::ADMIN)->assertRedirect('/admin/login');
        $this->signIn();
        $this->delete(self::ADMIN)->assertStatus(405);
    }

    public function test_empty_public_catalogue_keeps_public_pages_and_contact_available(): void
    {
        Product::query()->update(['is_visible' => false]);
        $this->get('/')->assertOk()->assertSee('Browse Products');
        $this->get('/products')->assertOk()->assertSee('No products are currently listed');
        $this->get('/contact')->assertOk()->assertSee('name="related_product"', false);
        $this->get('/book-demo')->assertOk()->assertSee('Demo requests are currently unavailable')->assertDontSee('name="interested_product"', false);
    }

    private function whatsApp(): Product
    {
        return Product::whereSlug(self::WHATSAPP)->firstOrFail();
    }

    private function signIn(): void
    {
        $this->actingAs(User::factory()->admin()->create());
    }

    private function assertRejectedWrite(callable $write, string $message): void
    {
        try {
            $write();
            $this->fail('Expected SQLite to reject this write.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString($message, $exception->getMessage());
        }
    }
}
