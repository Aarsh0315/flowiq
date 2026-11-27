<?php

namespace Tests\Feature;

use App\Services\Content\ProductContentService;
use Tests\TestCase;

class MilestoneDBatchD2Test extends TestCase
{
    public function test_hidden_operations_products_return_404_publicly_while_remaining_preserved_internally(): void
    {
        $hiddenSlugs = [
            'crm-automation',
            'document-ai',
            'appointment-automation',
        ];

        $service = app(ProductContentService::class);

        foreach ($hiddenSlugs as $slug) {
            $this->get("/products/{$slug}")->assertStatus(404);

            $internalRecord = $service->getProductBySlug($slug, false);
            $this->assertNotNull($internalRecord, "Internal product {$slug} must remain preserved in codebase.");
            $this->assertNull($service->getProductBySlug($slug, true));
            $this->assertFileExists(public_path("images/products/{$slug}/hero-mockup.svg"));
        }
    }
}
