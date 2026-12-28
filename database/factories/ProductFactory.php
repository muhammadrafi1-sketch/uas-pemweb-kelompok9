<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $model = fake()->randomElement(['iPhone 11', 'iPhone 12', 'iPhone 13', 'iPhone 14', 'iPhone 15', 'iPhone 16']);
        $storage = fake()->randomElement(['64GB', '128GB', '256GB', '512GB']);
        $condition = fake()->randomElement(array_keys(Product::CONDITIONS));
        $name = "{$model} {$storage}";

        return [
            'category_id' => Category::factory(),
            'seller_id' => User::factory()->seller(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraphs(2, true),
            'price' => fake()->numberBetween(35, 150) * 100000,
            'condition_grade' => $condition,
            'storage' => $storage,
            'color' => fake()->randomElement(['Midnight', 'Starlight', 'Blue', 'Purple', 'Red', 'Green']),
            'battery_health' => fake()->numberBetween(80, 100),
            'image_path' => null,
            'status' => Product::STATUS_AVAILABLE,
        ];
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Product::STATUS_SOLD,
        ]);
    }
}
