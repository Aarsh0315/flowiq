<?php

namespace Tests\Feature;

use Tests\TestCase;

class MilestoneDBatchD1Test extends TestCase
{
    public function test_all_public_products_share_the_landing_hierarchy(): void
    {
        $products = app(\App\Services\Content\ProductContentService::class)->getAllProducts();

        $this->assertCount(5, $products);

        foreach ($products as $product) {
            $response = $this->get('/products/' . $product['slug']);

            $response->assertOk();
            $response->assertSeeInOrder([
                'class="product-breadcrumb"',
                'class="product-status"',
                'id="product-heading"',
                'product-hero-visual',
                'id="product-capabilities"',
                'id="interactive-demo"',
                'id="product-final-heading"',
            ], false);
        }
    }

    public function test_public_communication_product_pages_render_without_internal_stack_leakage(): void
    {
        $matrix = [
            'ai-voice-agents' => [
                'status' => 'Concept Preview',
                'voice_preview' => 'data-voice-demo',
            ],
            'ai-chatbots-and-assistants' => [
                'status' => 'In Development',
                'preview' => 'data-bot-demo',
            ],
            'email-automation' => [
                'status' => 'Concept Preview',
                'email_preview' => 'data-em-demo',
            ],
        ];

        foreach ($matrix as $slug => $expected) {
            $response = $this->get("/products/{$slug}");
            $response->assertStatus(200);
            $response->assertSee($expected['status'], false);
            $response->assertSee("/book-demo?product={$slug}", false);
            if (isset($expected['preview'])) {
                $response->assertSee($expected['preview'], false);
                $response->assertSee('Fictional simulation', false);
                $response->assertSee('Sample returns policy', false);
                $response->assertDontSee('FAQPage', false);
            } else {
                $response->assertSee('FAQPage', false);
                if (isset($expected['voice_preview'])) {
                    $response->assertSee($expected['voice_preview'], false);
                    $response->assertSee('Simulated transcript', false);
                    $response->assertSee('Awaiting human confirmation', false);
                }
                if (isset($expected['email_preview'])) {
                    $response->assertSee($expected['email_preview'], false);
                    $response->assertSee('Awaiting human approval', false);
                    $response->assertSee('Potential integrations', false);
                }
            }
            $response->assertDontSee('Laravel', false);
            $response->assertDontSee('MySQL', false);
            $response->assertDontSee('CRM Automation', false);
            $response->assertDontSee('Document AI', false);

            $html = $response->getContent();
            preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $hrefMatches);
            foreach (array_unique($hrefMatches[1] ?? []) as $targetId) {
                $this->assertMatchesRegularExpression('/id="' . preg_quote($targetId, '/') . '"/', $html);
            }

            $demoResp = $this->get("/book-demo?product={$slug}");
            $demoResp->assertStatus(200);
            $this->assertMatchesRegularExpression('/<option\s+value="' . preg_quote($slug, '/') . '"\s+selected\b/i', $demoResp->getContent());
        }
    }
}
