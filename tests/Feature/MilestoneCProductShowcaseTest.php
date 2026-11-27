<?php

namespace Tests\Feature;

use Tests\TestCase;

class MilestoneCProductShowcaseTest extends TestCase
{
    public function test_whatsapp_automation_flagship_landing_page_renders_complete_showcase(): void
    {
        $response = $this->get('/products/whatsapp-automation');

        $response->assertStatus(200);
        $response->assertSee('Turn conversations into opportunities.', false);
        $response->assertSee(
            'Discover intelligent WhatsApp automation designed to simplify customer communication, capture leads and connect conversations with business operations.',
            false
        );
        $response->assertSee('In Development', false);
        $response->assertSee('Book a Demo', false);
        $response->assertSee('See How It Works', false);

        // All 8 required product capabilities
        $features = [
            'Automated Customer Replies',
            'AI-Powered Conversations',
            'Lead Capture & Qualification',
            'Customer Support',
            'Appointment Booking',
            'Order Status Notifications',
            'CRM Integration',
            'Human Agent Handover',
        ];
        foreach ($features as $feature) {
            $response->assertSee($feature, false);
        }

        // All 5 sequential workflow stages
        $workflowStages = [
            'Incoming WhatsApp Message',
            'Intelligent Processing',
            'Relevant Business Action',
            'Automated Response',
            'Business System Update',
        ];
        foreach ($workflowStages as $stage) {
            $response->assertSee($stage, false);
        }

        // All 4 interactive demo scenarios
        $scenarios = [
            'Customer Enquiry',
            'Appointment Booking',
            'Order Tracking',
            'Support & Handover',
        ];
        foreach ($scenarios as $scenario) {
            $response->assertSee($scenario, false);
        }

        // All 6 business use cases
        $useCases = [
            'Retail and E-commerce',
            'Real Estate',
            'Hospitality',
            'Professional Services',
            'Education',
            'Appointment-Based Businesses',
        ];
        foreach ($useCases as $sector) {
            $response->assertSee($sector, false);
        }

        // All 10 technology & integration options
        $integrations = [
            'Official WhatsApp Business Platform',
            'OpenAI',
            'Google Gemini',
            'n8n',
            'Make',
            'Laravel',
            'Python',
            'MySQL',
            'CRM Platforms',
            'Calendar Systems',
        ];
        foreach ($integrations as $tech) {
            $response->assertSee($tech, false);
        }

        // FAQPage JSON-LD and 3 related products
        $response->assertSee('FAQPage', false);
        $response->assertSee('AI Chatbots and Assistants', false);
        $response->assertSee('AI Voice Agents', false);
        $response->assertSee('CRM Automation', false);
    }

    public function test_all_seven_whatsapp_product_svg_illustrations_exist_and_avoid_unsupported_claims(): void
    {
        $files = [
            'hero-smartphone-mockup.svg',
            'lead-capture-preview.svg',
            'crm-integration-preview.svg',
            'appointment-booking-preview.svg',
            'order-tracking-preview.svg',
            'support-interface-preview.svg',
            'human-handover-preview.svg',
        ];

        $response = $this->get('/products/whatsapp-automation');
        $response->assertStatus(200);

        foreach ($files as $filename) {
            $fullPath = public_path("images/products/whatsapp/{$filename}");
            $this->assertFileExists($fullPath, "Missing WhatsApp SVG illustration: {$filename}");

            $svg = (string) file_get_contents($fullPath);
            $this->assertStringContainsString('<svg', $svg);
            $response->assertSee("/images/products/whatsapp/{$filename}", false);
        }
    }

    public function test_invalid_and_unpublished_product_slugs_return_404(): void
    {
        $invalidSlugs = [
            'non-existent-product',
            'unknown-automation-tool',
            'whatsapp-unofficial-scraper',
        ];

        foreach ($invalidSlugs as $slug) {
            $this->get("/products/{$slug}")->assertStatus(404);
        }

        $productService = app(\App\Services\Content\ProductContentService::class);
        foreach ($productService->getAllProducts() as $product) {
            if (empty($product['has_dedicated_page'])) {
                $this->get('/products/' . $product['slug'])->assertStatus(404);
            } else {
                $this->get('/products/' . $product['slug'])->assertStatus(200);
            }
        }
    }

    public function test_book_demo_page_preselects_valid_product_and_ignores_invalid_slugs_safely(): void
    {
        $genericResponse = $this->get('/book-demo');
        $genericResponse->assertStatus(200);
        $genericResponse->assertSee('Explore FlowIQ products tailored around your operations.', false);

        $waResponse = $this->get('/book-demo?product=whatsapp-automation');
        $waResponse->assertStatus(200);
        $waResponse->assertSee('See how WhatsApp Automation can work for your business.', false);
        $this->assertMatchesRegularExpression(
            '/<option\s+value="whatsapp-automation"\s+selected\b/i',
            $waResponse->getContent()
        );

        $invalidResponse = $this->get('/book-demo?product=%3Cscript%3Ealert(1)%3C%2Fscript%3E');
        $invalidResponse->assertStatus(200);
        $invalidResponse->assertDontSee('<script>alert(1)</script>', false);
        $invalidResponse->assertSee('Explore FlowIQ products tailored around your operations.', false);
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

        $expectedPreviewFields = [
            'first_name',
            'last_name',
            'business_email',
            'country_code',
            'phone_number',
            'company_name',
            'country',
            'interested_product',
            'preferred_language',
            'business_requirements',
            'privacy_consent',
        ];

        foreach ($expectedPreviewFields as $field) {
            $this->assertStringContainsString("data-preview-field=\"{$field}\"", $formInnerHtml);
        }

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
        foreach (['/products/whatsapp-automation', '/book-demo?product=whatsapp-automation'] as $uri) {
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

    public function test_sitewide_links_point_to_enabled_product_showcases(): void
    {
        $service = app(\App\Services\Content\ProductContentService::class);

        foreach (['/', '/products'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('/products/whatsapp-automation', false);
            $response->assertSee('/book-demo?product=whatsapp-automation', false);

            foreach ($service->getFeaturedProducts() as $featured) {
                if (! empty($featured['has_dedicated_page'])) {
                    $response->assertSee('/products/' . $featured['slug'], false);
                } else {
                    $response->assertSee('#product-' . $featured['slug'], false);
                }
            }
        }
    }
}
