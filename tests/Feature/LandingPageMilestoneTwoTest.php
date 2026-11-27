<?php

namespace Tests\Feature;

use App\Services\Content\ProductContentService;
use Tests\TestCase;

class LandingPageMilestoneTwoTest extends TestCase
{
    public function test_products_overview_renders_only_five_enabled_public_products_while_preserving_internal_catalogue(): void
    {
        $service = app(ProductContentService::class);
        $this->assertCount(11, $service->getInternalProducts());
        $this->assertCount(5, $service->getAllProducts());

        $response = $this->get('/products');
        $response->assertStatus(200);

        $fivePublicProducts = [
            'WhatsApp Automation',
            'Instagram Automation',
            'AI Chatbots',
            'Email Automation',
            'AI Voice Agents',
        ];

        foreach ($fivePublicProducts as $productName) {
            $response->assertSee($productName, false);
        }

        $hiddenProducts = [
            'CRM Automation',
            'Document AI',
            'Appointment Automation',
            'E-commerce Automation',
            'Business Intelligence and Reporting',
            'Custom Workflow Automation',
        ];

        foreach ($hiddenProducts as $hiddenName) {
            $response->assertDontSee($hiddenName, false);
        }

        $response->assertSee('In Development', false);
        $response->assertSee('Concept Preview', false);
    }

    public function test_dark_theme_public_mockups_and_preserved_internal_illustrations_exist_on_disk(): void
    {
        $darkAssets = [
            'whatsapp-automation',
            'instagram-automation',
            'ai-chatbots',
            'email-automation',
            'ai-voice-agents',
        ];

        foreach ($darkAssets as $asset) {
            $path = public_path("images/products/dark/{$asset}.svg");
            $this->assertFileExists($path, "Missing dark product mockup {$asset}.svg");

            $svgContent = (string) file_get_contents($path);
            $this->assertStringContainsString('<svg', $svgContent);
            $this->assertStringContainsString('Concept Preview', $svgContent);
        }

        $preservedInternalAssets = [
            'crm-automation',
            'document-ai',
            'appointment-automation',
            'ecommerce-automation',
            'business-intelligence-and-reporting',
            'custom-workflow-automation',
        ];

        foreach ($preservedInternalAssets as $slug) {
            $this->assertFileExists(public_path("images/products/{$slug}.svg"));
        }
    }

    public function test_public_homepage_and_products_do_not_expose_internal_website_technology_stack(): void
    {
        $forbiddenTerms = [
            'Laravel',
            'MySQL',
            'Tailwind',
            'Three.js',
            'Docker',
            'Playwright',
            'Zapier',
        ];

        foreach (['/', '/products'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);

            $visibleText = strip_tags((string) preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $response->getContent()));

            foreach ($forbiddenTerms as $term) {
                $this->assertStringNotContainsStringIgnoringCase(
                    $term,
                    $visibleText,
                    "Internal technology stack term '{$term}' leaked onto public route {$uri}"
                );
            }
        }
    }

    public function test_consultation_preview_form_on_products_cannot_transmit_data_even_without_javascript(): void
    {
        $response = $this->get('/products');
        $html = $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<form[^>]*id="flowiq-consultation-preview-form"[^>]*>(.*?)<\/form>/s',
            $html
        );

        preg_match(
            '/<form[^>]*id="flowiq-consultation-preview-form"[^>]*>(.*?)<\/form>/s',
            $html,
            $matches
        );

        $formInnerHtml = $matches[1] ?? '';
        $this->assertNotEmpty($formInnerHtml);

        $this->assertDoesNotMatchRegularExpression(
            '/<(input|select|textarea)\b[^>]*\bname\s*=/i',
            $formInnerHtml,
            'Preview form on /products must not carry HTML name attributes.'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i',
            $formInnerHtml,
            'Preview form on /products must not contain a native type=submit button.'
        );
    }
}
