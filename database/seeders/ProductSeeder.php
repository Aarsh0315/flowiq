<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Services\Content\ProductContentService;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $content = app(ProductContentService::class);
        $publicSlugs = array_flip(config('products.public_slugs', []));
        $configured = $content->getConfiguredProducts();
        $now = now();

        foreach ($configured as $index => $base) {
            $slug = $base['slug'];
            $detail = $content->buildConfiguredDetail($base, $configured);
            $visible = isset($publicSlugs[$slug]);

            Product::query()->insertOrIgnore([
                'slug' => $slug,
                'name' => $base['name'],
                'short_description' => $base['short_description'],
                'detailed_description' => $detail['hero']['description'] ?? $base['short_description'],
                'development_status' => match ($base['status']) {
                    'In Development' => 'in_development',
                    'Coming Soon' => 'coming_soon',
                    default => 'planned',
                },
                'is_visible' => $visible,
                'is_featured' => $base['is_featured'],
                'display_order' => ($visible ? $publicSlugs[$slug] : count($publicSlugs) + $index) * 10 + 10,
                'seo_title' => $detail['seo']['title'] ?? $base['name'].' | FlowIQ',
                'meta_description' => $detail['seo']['description'] ?? $base['short_description'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
