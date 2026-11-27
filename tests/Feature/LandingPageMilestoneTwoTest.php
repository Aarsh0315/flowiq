<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneTwoTest extends TestCase
{
    public function test_products_catalogue_route_renders_all_ten_proposed_products(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);

        $allTenProducts = [
            'WhatsApp Automation',
            'AI Voice Agents',
            'AI Chatbots and Assistants',
            'CRM Automation',
            'Document AI',
            'Email Automation',
            'Appointment Automation',
            'E-commerce Automation',
            'Business Intelligence and Reporting',
            'Custom Workflow Automation',
        ];

        foreach ($allTenProducts as $productName) {
            $response->assertSee($productName, false);
        }

        // Verify accurate non-available development statuses
        $response->assertSee('In Development', false);
        $response->assertSee('Concept Preview', false);
        $response->assertSee('Coming Soon', false);
    }

    public function test_all_ten_product_svg_illustrations_exist_on_disk_with_concept_preview_label(): void
    {
        $slugs = [
            'whatsapp-automation',
            'ai-voice-agents',
            'ai-chatbots-and-assistants',
            'crm-automation',
            'document-ai',
            'email-automation',
            'appointment-automation',
            'ecommerce-automation',
            'business-intelligence-and-reporting',
            'custom-workflow-automation',
        ];

        foreach ($slugs as $slug) {
            $path = public_path("images/products/{$slug}.svg");
            $this->assertFileExists($path, "Missing product illustration for {$slug}");

            $svgContent = file_get_contents($path);
            $this->assertStringContainsString('<svg', (string) $svgContent);
            $this->assertStringContainsString('Product Concept Preview', (string) $svgContent);
        }
    }

    public function test_technology_ecosystem_includes_verified_and_explored_technologies(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Verified Capability', false);
        $response->assertSee('Explored', false);

        $technologies = [
            'Laravel',
            'PHP',
            'Python',
            'n8n',
            'Make',
            'Zapier',
            'OpenAI',
            'Google Gemini',
            'MySQL',
            'Docker',
            'Playwright',
        ];

        foreach ($technologies as $tech) {
            $response->assertSee($tech, false);
        }
    }

    public function test_consultation_preview_form_cannot_transmit_data_even_without_javascript(): void
    {
        foreach (['/', '/products'] as $uri) {
            $response = $this->get($uri);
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
                "Preview form on {$uri} must not carry HTML name attributes."
            );

            $this->assertDoesNotMatchRegularExpression(
                '/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i',
                $formInnerHtml,
                "Preview form on {$uri} must not contain a native type=submit button."
            );
        }
    }
}
