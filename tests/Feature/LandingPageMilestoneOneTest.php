<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneOneTest extends TestCase
{
    public function test_homepage_renders_milestone_b_hero_and_brand_messaging(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FlowIQ Technologies', false);
        $response->assertSee('Intelligence in Motion.', false);
        $response->assertSee('Less manual work.', false);
        $response->assertSee('More possibilities.', false);
        $response->assertSee(
            'Discover intelligent automation, AI-powered products and custom technology designed to transform the way businesses operate.',
            false
        );
        $response->assertSee('Explore Products', false);
        $response->assertSee("Let's Talk", false);
    }

    public function test_homepage_showcases_six_featured_products_and_five_custom_services(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $featuredProducts = [
            'WhatsApp Automation',
            'AI Voice Agents',
            'AI Chatbots and Assistants',
            'CRM Automation',
            'Document AI',
            'Email Automation',
        ];

        foreach ($featuredProducts as $productName) {
            $response->assertSee($productName, false);
        }

        $customServices = [
            'AI Development',
            'Business Automation',
            'Custom Software Development',
            'API Integrations',
            'Technology Consulting',
        ];

        foreach ($customServices as $serviceName) {
            $response->assertSee($serviceName, false);
        }
    }

    public function test_all_in_page_anchor_links_on_homepage_resolve_to_valid_dom_ids(): void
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
