<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ReviewFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_review_a_completed_order(): void
    {
        $order = Order::factory()->completed()->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('reviews.store', $order), [
                'rating' => 5,
                'comment' => 'Barang sesuai deskripsi.',
            ])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'reviewer_id' => $order->buyer_id,
            'seller_id' => $order->seller_id,
            'product_id' => $order->product_id,
            'rating' => 5,
            'comment' => 'Barang sesuai deskripsi.',
            'is_visible' => true,
        ]);
    }

    public function test_buyer_can_not_review_an_unfinished_order(): void
    {
        $order = Order::factory()->waitingVerification()->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('reviews.store', $order), ['rating' => 5])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_buyer_can_not_review_another_buyers_order(): void
    {
        $order = Order::factory()->completed()->create();

        $this->actingAs(User::factory()->buyer()->create())
            ->post(route('reviews.store', $order), ['rating' => 5])
            ->assertForbidden();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_buyer_can_only_review_an_order_once(): void
    {
        $order = Order::factory()->completed()->create();
        $reviewUrl = route('reviews.store', $order);
        $this->actingAs($order->buyer)->from(route('orders.show', $order));
        $this->post($reviewUrl, ['rating' => 4])->assertSessionHas('success');

        $this->post($reviewUrl, ['rating' => 2])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', ['order_id' => $order->id, 'rating' => 4]);
    }

    #[TestWith([0])]
    #[TestWith([6])]
    #[TestWith([4.5])]
    public function test_review_requires_an_integer_rating_between_one_and_five(int|float $rating): void
    {
        $order = Order::factory()->completed()->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('reviews.store', $order), ['rating' => $rating])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_admin_can_hide_a_review_from_public_pages(): void
    {
        $review = Review::factory()->create(['comment' => 'Kondisi baterai sesuai iklan.']);
        $productUrl = route('products.show', $review->product);

        $this->get(route('home'))->assertOk()->assertSee($review->comment);
        $this->get($productUrl)->assertOk()->assertSee($review->comment);

        $this->actingAs(User::factory()->admin()->create())
            ->from(route('reviews.index'))
            ->patch(route('reviews.toggle-visibility', $review))
            ->assertRedirect(route('reviews.index'))
            ->assertSessionHas('success');

        $this->assertFalse($review->fresh()->is_visible);
        $this->get(route('home'))->assertOk()->assertDontSee($review->comment);
        $this->get($productUrl)->assertOk()->assertDontSee($review->comment);
    }

    public function test_buyer_can_not_moderate_reviews(): void
    {
        $review = Review::factory()->create();
        $this->actingAs(User::factory()->buyer()->create());

        $this->patch(route('reviews.toggle-visibility', $review))->assertForbidden();
        $this->delete(route('reviews.destroy', $review))->assertForbidden();

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_visible' => true]);
    }
}
