<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $order = Order::factory()->completed()->create();

        return [
            'order_id' => $order->id,
            'reviewer_id' => $order->buyer_id,
            'seller_id' => $order->seller_id,
            'product_id' => $order->product_id,
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->sentence(12),
            'is_visible' => true,
        ];
    }
}
