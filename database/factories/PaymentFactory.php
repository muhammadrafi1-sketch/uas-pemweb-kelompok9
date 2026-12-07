<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'payment_method' => fake()->randomElement(array_keys(Payment::METHODS)),
            'amount' => fake()->numberBetween(30, 150) * 100000,
            'proof_path' => null,
            'status' => Payment::STATUS_PENDING,
            'paid_at' => now(),
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null,
        ];
    }

    public function verified(?User $admin = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin?->id ?? User::factory()->admin(),
            'verified_at' => now(),
        ]);
    }

    public function rejected(string $reason = 'Bukti pembayaran tidak valid.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Payment::STATUS_REJECTED,
            'rejection_reason' => $reason,
        ]);
    }
}
