<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneOneTest extends TestCase
{
    public function test_homepage_renders_phase_e1_1_workflow_hero_and_brand_messaging(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Intelligence in motion', false);
        $response->assertSee('Connect everything.', false);
        $response->assertSee('Automate what matters.', false);
        $response->assertSee(
            'Intelligent automation designed to simplify customer communication and connect everyday business operations.',
            false
        );
        $response->assertSee('Explore Products', false);
        $response->assertSee('Book a Demo', false);
        $response->assertSee('Making automation simpler.', false);
    }

    public function test_homepage_showcases_only_five_public_products_and_four_business_benefits(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $publicProducts = [
            'WhatsApp Automation',
            'Instagram Automation',
            'AI Chatbots',
            'Email Automation',
            'AI Voice Agents',
        ];

        foreach ($publicProducts as $productName) {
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

        $benefits = [
            'Reduce repetitive manual work',
            'Simplify customer communication',
            'Connect everyday business operations',
            'Create more time for meaningful work',
        ];

        foreach ($benefits as $benefit) {
            $response->assertSee($benefit, false);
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

    public function test_homepage_defaults_to_light_and_renders_all_workflows_without_webgl(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('data-theme="light"', false);
        $response->assertSee('data-theme-toggle', false);
        $response->assertSee('Workflow scenarios', false);
        $response->assertSee('Potential integrations', false);
        $response->assertDontSee('data-hero-canvas', false);

        $this->assertSame(5, substr_count($response->getContent(), 'class="workflow-panel"'));
        $this->assertSame(20, substr_count($response->getContent(), 'data-workflow-node'));
        $response->assertSee('data-workflow-next', false);
        $response->assertDontSee('data-workflow-replay', false);
        $response->assertDontSee('data-workflow-play-label', false);
        $this->assertSame(12, substr_count($response->getContent(), 'data-ecosystem-app'));
    }
}
