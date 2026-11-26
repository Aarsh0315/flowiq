<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneTwoTest extends TestCase
{
    public function test_streamlined_homepage_sections_and_preserved_anchors_render_cleanly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $expectedSectionIds = [
            'hero-top',
            'ecosystem',
            'services',
            'automation-lab',
            'solutions',
            'industries',
            'demonstrations',
            'why-flowiq',
            'security',
            'process',
            'about',
            'faq',
            'consultation',
        ];

        foreach ($expectedSectionIds as $sectionId) {
            $response->assertSee('id="' . $sectionId . '"', false);
        }
    }

    public function test_technology_showcase_includes_core_and_proposed_technologies(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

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

    public function test_automation_demo_renders_four_business_steps_and_six_technical_nodes(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Interactive Simulation · Fictional Example Data', false);

        foreach (['Customer Enquiry', 'Intelligent Processing', 'Automated Action', 'Business Result'] as $bStep) {
            $response->assertSee($bStep, false);
        }

        foreach (['Customer Enquiry', 'AI Processing', 'Data Validation', 'CRM Update', 'Notification', 'Follow-up'] as $techStage) {
            $response->assertSee($techStage, false);
        }
    }

    public function test_solutions_process_principles_and_faq_render_properly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // 8 Industries
        foreach (['Real Estate', 'Healthcare', 'E-commerce', 'Education', 'Retail', 'Hospitality', 'Professional Services', 'Small and Medium Businesses'] as $industry) {
            $response->assertSee($industry, false);
        }

        // 4 Public Process Steps
        foreach (['Discover', 'Design', 'Build', 'Optimize'] as $publicStep) {
            $response->assertSee($publicStep, false);
        }

        // 4 Proposed Solution Blueprints
        foreach (['Intelligent Lead Management', 'Automated Invoice Processing', 'AI Customer Support Assistant', 'Business Reporting Automation', 'Proposed Solution Blueprint'] as $blueprint) {
            $response->assertSee($blueprint, false);
        }

        $response->assertSee('FAQPage', false);
    }

    public function test_consultation_preview_form_cannot_transmit_data_even_without_javascript(): void
    {
        $response = $this->get('/');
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

        // Ensure no input, select, or textarea inside the preview form has a `name="..."` attribute
        $this->assertDoesNotMatchRegularExpression(
            '/<(input|select|textarea)\b[^>]*\bname\s*=/i',
            $formInnerHtml,
            'Preview consultation form fields must not carry HTML name attributes so they cannot serialize data when JavaScript is disabled.'
        );

        // Ensure no button inside the preview form has `type="submit"`
        $this->assertDoesNotMatchRegularExpression(
            '/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i',
            $formInnerHtml,
            'Preview consultation form must not contain a native type="submit" button.'
        );
    }
}
