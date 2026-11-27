<?php

namespace Tests\Feature;

use App\Services\Content\ProductContentService;
use Tests\TestCase;

class MilestoneCProductShowcaseTest extends TestCase
{
    public function test_whatsapp_and_instagram_flagship_product_pages_render_cleanly(): void
    {
        $wa = $this->get('/products/whatsapp-automation');
        $wa->assertStatus(200);
        $wa->assertSee('Turn conversations into opportunities.', false);
        $wa->assertSee('Intelligent WhatsApp automation designed to simplify customer communication and everyday business enquiries.', false);
        $wa->assertSee('In Development', false);
        $wa->assertSee('/images/ecosystem/whatsapp.svg', false);
        $wa->assertSee('Fictional simulation', false);
        $wa->assertSee('data-product-demo-compact', false);
        $wa->assertDontSee('data-demo-scenario', false);
        $wa->assertSee('Book a Demo', false);
        $wa->assertDontSee('CRM Automation', false);
        $wa->assertDontSee('Laravel', false);

        $ig = $this->get('/products/instagram-automation');
        $ig->assertStatus(200);
        $ig->assertSee('Turn engagement into opportunities.', false);
        $ig->assertSee('Intelligent Instagram automation designed to simplify customer interactions, capture enquiries and support meaningful conversations.', false);
        $ig->assertSee('Concept Preview', false);
        $ig->assertSee('/images/ecosystem/instagram.svg', false);
        $ig->assertSee('Comment-to-DM automation', false);
        $ig->assertSee('Fictional simulation', false);
        $ig->assertSee('Potential integrations', false);
        $ig->assertSee('data-ig-pause', false);
    }

    public function test_invalid_and_hidden_product_slugs_return_404(): void
    {
        $unavailableSlugs = [
            'non-existent-product',
            'unknown-automation-tool',
            'whatsapp-unofficial-scraper',
            'crm-automation',
            'document-ai',
            'appointment-automation',
            'ecommerce-automation',
            'business-intelligence-and-reporting',
            'custom-workflow-automation',
        ];

        foreach ($unavailableSlugs as $slug) {
            $this->get("/products/{$slug}")->assertStatus(404);
        }

        $productService = app(ProductContentService::class);
        foreach ($productService->getAllProducts() as $product) {
            $this->get('/products/' . $product['slug'])->assertStatus(200);
        }
    }

    public function test_book_demo_page_preselects_only_public_products_and_ignores_hidden_or_invalid_slugs(): void
    {
        $genericResponse = $this->get('/book-demo');
        $genericResponse->assertStatus(200);
        $genericResponse->assertSee("Let's automate your business.", false);
        $genericResponse->assertDontSee('sales-product-preview', false);

        $waResponse = $this->get('/book-demo?product=whatsapp-automation');
        $waResponse->assertStatus(200);
        $waResponse->assertSee('Automated customer replies around the clock · Conversational lead capture', false);
        $this->assertMatchesRegularExpression(
            '/<option\s+value="whatsapp-automation"\s+selected\b/i',
            $waResponse->getContent()
        );

        $hiddenProductResponse = $this->get('/book-demo?product=crm-automation');
        $hiddenProductResponse->assertStatus(200);
        $hiddenProductResponse->assertDontSee('CRM Automation', false);
        $hiddenProductResponse->assertSee('Select a product to see what you could explore.', false);
        $genericResponse->assertDontSee('value="custom-solution"', false);

        $invalidResponse = $this->get('/book-demo?product=%3Cscript%3Ealert(1)%3C%2Fscript%3E');
        $invalidResponse->assertStatus(200);
        $invalidResponse->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_book_demo_preview_form_cannot_transmit_data_even_without_javascript(): void
    {
        $response = $this->get('/book-demo?product=whatsapp-automation');
        $html = $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<form[^>]*id="flowiq-book-demo-preview-form"[^>]*>(.*?)<\/form>/s',
            $html
        );

        preg_match(
            '/<form[^>]*id="flowiq-book-demo-preview-form"[^>]*>(.*?)<\/form>/s',
            $html,
            $matches
        );

        $formInnerHtml = $matches[1] ?? '';
        $this->assertNotEmpty($formInnerHtml);

        $this->assertDoesNotMatchRegularExpression(
            '/<(input|select|textarea)\b[^>]*\bname\s*=/i',
            $formInnerHtml,
            'Book a Demo preview form must not carry HTML name attributes.'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i',
            $formInnerHtml,
            'Book a Demo preview form must not contain a native type=submit button.'
        );
    }

    public function test_all_in_page_anchors_resolve_on_product_page_and_book_demo_page(): void
    {
        foreach (['/products/whatsapp-automation', '/products/instagram-automation', '/book-demo?product=whatsapp-automation'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $html = $response->getContent();

            preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $hrefMatches);
            $targetIds = array_unique($hrefMatches[1] ?? []);
            $this->assertNotEmpty($targetIds);

            foreach ($targetIds as $targetId) {
                $this->assertMatchesRegularExpression(
                    '/id="' . preg_quote($targetId, '/') . '"/',
                    $html,
                    "Anchor link #{$targetId} on {$uri} does not have a matching id=\"{$targetId}\"."
                );
            }
        }
    }
}
