<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => str($name)->title()->toString(),
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(),
            'detailed_description' => fake()->paragraph(),
            'development_status' => 'planned',
            'is_visible' => false,
            'is_featured' => false,
            'display_order' => 100,
            'seo_title' => $name.' | FlowIQ',
            'meta_description' => fake()->sentence(),
        ];
    }
}
