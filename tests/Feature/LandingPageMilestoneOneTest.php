<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneOneTest extends TestCase
{
    public function test_landing_page_renders_flowiq_brand_and_hero_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FlowIQ Technologies', false);
        $response->assertSee('Intelligence in', false);
        $response->assertSee('Motion.', false);
        $response->assertSee(
            'We build intelligent automation, AI solutions and custom technology that simplify operations and help businesses grow.',
            false
        );
        $response->assertSee('Explore Solutions', false);
        $response->assertSee("Let's Talk", false);
    }

    public function test_primary_and_detailed_service_categories_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $primaryCategories = [
            'AI Solutions and Agents',
            'Business and Workflow Automation',
            'Software and API Integrations',
            'Custom Software Development',
            'Sales and Communication Automation',
            'Data and Cloud Solutions',
        ];

        foreach ($primaryCategories as $category) {
            $response->assertSee($category, false);
        }

        $detailedServices = [
            'AI Agents and Intelligent Assistants',
            'Business Process Automation',
            'Workflow Automation',
            'Robotic Process Automation',
            'Marketing and Sales Automation',
            'WhatsApp and Communication Automation',
            'Document and Data Automation',
            'API and Software Integrations',
            'Custom Software Development',
            'Cloud and IT Automation',
        ];

        foreach ($detailedServices as $serviceTitle) {
            $response->assertSee($serviceTitle, false);
        }
    }

    public function test_all_in_page_anchor_links_resolve_to_valid_dom_ids(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $hrefMatches);
        $targetIds = array_unique($hrefMatches[1] ?? []);

        $this->assertNotEmpty($targetIds);

        foreach ($targetIds as $targetId) {
            $this->assertMatchesRegularExpression(
                '/id="' . preg_quote($targetId, '/') . '"/',
                $html,
                "Anchor link #{$targetId} does not have a matching id=\"{$targetId}\" in the DOM."
            );
        }
    }

    public function test_seo_metadata_light_default_theme_and_webgl_fallback_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('data-theme="light"', false);
        $response->assertSee('data-theme-toggle', false);
        $response->assertSee('data-hero-canvas', false);
        $response->assertSee('data-hero-fallback', false);
    }
}
