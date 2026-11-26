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
        $response->assertSee('Transform Your Business with Intelligent Automation.', false);
        $response->assertSee(
            'FlowIQ designs intelligent automation systems, AI-powered solutions and custom digital technologies that help businesses simplify operations, connect systems and scale efficiently.',
            false
        );
        $response->assertSee('Explore Our Solutions', false);
        $response->assertSee('Book a Consultation', false);
    }

    public function test_navigation_and_all_ten_proposed_services_render_with_preview_badge(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Development Preview', false);

        $expectedServices = [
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

        foreach ($expectedServices as $serviceTitle) {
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

    public function test_seo_metadata_theme_boot_and_webgl_fallback_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('data-theme="dark"', false);
        $response->assertSee('data-theme-toggle', false);
        $response->assertSee('data-hero-canvas', false);
        $response->assertSee('data-hero-fallback', false);
    }
}
