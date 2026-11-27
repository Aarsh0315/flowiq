<?php

namespace Tests\Feature;

use App\Services\Content\ProductContentService;
use Tests\TestCase;

class MilestoneDBatchD3Test extends TestCase
{
    public function test_hidden_advanced_products_return_404_and_five_public_products_have_unique_titles(): void
    {
        $hiddenSlugs = [
            'ecommerce-automation',
            'business-intelligence-and-reporting',
            'custom-workflow-automation',
        ];

        $service = app(ProductContentService::class);

        foreach ($hiddenSlugs as $slug) {
            $this->get("/products/{$slug}")->assertStatus(404);
            $this->assertNotNull($service->getProductBySlug($slug, false));
            $this->assertFileExists(public_path("images/products/{$slug}/hero-mockup.svg"));
        }

        $publicProducts = $service->getAllProducts();
        $this->assertCount(5, $publicProducts);
        $this->assertSame(
            [
                'whatsapp-automation',
                'instagram-automation',
                'ai-chatbots-and-assistants',
                'email-automation',
                'ai-voice-agents',
            ],
            array_column($publicProducts, 'slug')
        );

        $seenTitles = [];
        foreach ($publicProducts as $product) {
            $slug = $product['slug'];
            $page = $this->get("/products/{$slug}");
            $page->assertStatus(200);

            preg_match('/<title>(.*?)<\/title>/s', $page->getContent(), $titleMatch);
            $title = trim($titleMatch[1] ?? '');
            $this->assertNotEmpty($title);
            $this->assertNotContains($title, $seenTitles, "Duplicate <title> detected on /products/{$slug}");
            $seenTitles[] = $title;
        }
    }
}
