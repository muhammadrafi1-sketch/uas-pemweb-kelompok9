<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Product::factory()->create();

        return [
            'order_number' => 'ORD-'.fake()->unique()->numerify('######'),
            'buyer_id' => User::factory()->buyer(),
            'seller_id' => $product->seller_id,
            'product_id' => $product->id,
            'shipping_address' => fake()->address(),
            'shipping_cost' => fake()->numberBetween(0, 5) * 10000,
            'total_price' => $product->price,
            'status' => Order::STATUS_PENDING_PAYMENT,
            'notes' => fake()->optional()->sentence(),
            'ordered_at' => now(),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Order::STATUS_COMPLETED,
        ]);
    }

    public function waitingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Order::STATUS_WAITING_VERIFICATION,
        ]);
    }
}
