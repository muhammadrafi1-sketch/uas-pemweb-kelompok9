<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_create_an_order_and_product_becomes_reserved(): void
    {
        $buyer = User::factory()->buyer()->create();
        $product = Product::factory()->create(['status' => Product::STATUS_AVAILABLE]);

        $response = $this->actingAs($buyer)->post(route('orders.store'), [
            'product_id' => $product->id,
            'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
            'notes' => 'Tolong dikemas dengan aman.',
        ]);

        $order = Order::query()->where('buyer_id', $buyer->id)->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $response->assertSessionHas('success');

        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->status);
        $this->assertSame($product->seller_id, $order->seller_id);
        $this->assertSame(Product::STATUS_RESERVED, $product->fresh()->status);
        $this->assertSame((float) $product->price + 20000, (float) $order->total_price);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'status' => Order::STATUS_PENDING_PAYMENT,
        ]);
    }

    public function test_buyer_can_not_buy_their_own_product(): void
    {
        $user = User::factory()->buyer()->create();
        $product = Product::factory()->create(['seller_id' => $user->id]);

        $response = $this->actingAs($user)
            ->from(route('orders.create', ['product' => $product->id]))
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
            ]);

        $response->assertRedirect(route('orders.create', ['product' => $product->id]));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(Product::STATUS_AVAILABLE, $product->fresh()->status);
    }

    public function test_order_requires_an_existing_product_and_valid_shipping_details(): void
    {
        $buyer = User::factory()->buyer()->create();
        $product = Product::factory()->create();

        $this->actingAs($buyer)
            ->from(route('orders.create', ['product' => $product->id]))
            ->post(route('orders.store'), [
                'product_id' => $product->id + 1,
                'shipping_address' => '',
                'notes' => str_repeat('a', 1001),
            ])
            ->assertRedirect(route('orders.create', ['product' => $product->id]))
            ->assertSessionHasErrors(['product_id', 'shipping_address', 'notes']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(Product::STATUS_AVAILABLE, $product->fresh()->status);
    }

    public function test_buyer_can_not_order_an_unavailable_product(): void
    {
        $buyer = User::factory()->buyer()->create();
        $product = Product::factory()->create(['status' => Product::STATUS_RESERVED]);

        $response = $this->actingAs($buyer)
            ->from(route('orders.create', ['product' => $product->id]))
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
            ]);

        $response->assertRedirect(route('orders.create', ['product' => $product->id]));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(Product::STATUS_RESERVED, $product->fresh()->status);
    }

    public function test_admin_can_not_create_an_order(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_buyer_can_cancel_a_pending_order(): void
    {
        $order = Order::factory()->create();
        $order->product->update(['status' => Product::STATUS_RESERVED]);

        $response = $this->actingAs($order->buyer)
            ->patch(route('orders.cancel', $order));

        $response->assertSessionHas('success');
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(Product::STATUS_AVAILABLE, $order->product->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'status' => Order::STATUS_CANCELLED,
        ]);
    }

    public function test_buyer_can_not_cancel_a_completed_order(): void
    {
        $order = Order::factory()->completed()->create();

        $response = $this->actingAs($order->buyer)
            ->patch(route('orders.cancel', $order));

        $response->assertSessionHas('error');
        $this->assertSame(Order::STATUS_COMPLETED, $order->fresh()->status);
    }

    public function test_cancelling_an_order_awaiting_verification_rejects_its_pending_payment(): void
    {
        $order = Order::factory()->waitingVerification()->create();
        $order->product->update(['status' => Product::STATUS_RESERVED]);
        $payment = Payment::factory()->for($order)->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->patch(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('success');

        $this->assertSame(Payment::STATUS_REJECTED, $payment->fresh()->status);
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(Product::STATUS_AVAILABLE, $order->product->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'changed_by' => $order->buyer_id,
            'status' => Order::STATUS_CANCELLED,
        ]);
    }

    public function test_buyer_can_not_cancel_another_buyers_order(): void
    {
        $order = Order::factory()->create();
        $order->product->update(['status' => Product::STATUS_RESERVED]);

        $this->actingAs(User::factory()->buyer()->create())
            ->patch(route('orders.cancel', $order))
            ->assertForbidden();

        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
        $this->assertSame(Product::STATUS_RESERVED, $order->product->fresh()->status);
    }

    public function test_buyer_only_sees_their_own_orders(): void
    {
        $buyer = User::factory()->buyer()->create();
        $ownOrder = Order::factory()->create(['buyer_id' => $buyer->id]);
        $otherOrder = Order::factory()->create();

        $this->actingAs($buyer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($ownOrder->order_number)
            ->assertDontSee($otherOrder->order_number);
    }

    public function test_orders_can_be_filtered_by_status(): void
    {
        $buyer = User::factory()->buyer()->create();
        $pending = Order::factory()->create(['buyer_id' => $buyer->id]);
        $completed = Order::factory()->completed()->create(['buyer_id' => $buyer->id]);

        $this->actingAs($buyer)
            ->get(route('orders.index', ['status' => Order::STATUS_COMPLETED]))
            ->assertOk()
            ->assertSee($completed->order_number)
            ->assertDontSee($pending->order_number);
    }

    public function test_orders_can_be_filtered_by_date_range(): void
    {
        $buyer = User::factory()->buyer()->create();
        $oldOrder = Order::factory()->create([
            'buyer_id' => $buyer->id,
            'ordered_at' => now()->subDays(10),
        ]);
        $recentOrder = Order::factory()->create([
            'buyer_id' => $buyer->id,
            'ordered_at' => now(),
        ]);

        $this->actingAs($buyer)
            ->get(route('orders.index', [
                'from' => now()->subDays(2)->toDateString(),
                'to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee($recentOrder->order_number)
            ->assertDontSee($oldOrder->order_number);
    }

    public function test_buyer_can_not_view_another_buyers_order(): void
    {
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_admin_can_view_all_orders(): void
    {
        $ownOrder = Order::factory()->create();
        $otherOrder = Order::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($ownOrder->order_number)
            ->assertSee($otherOrder->order_number);

        $this->get(route('orders.show', $ownOrder))->assertOk();
        $this->get(route('orders.show', $otherOrder))->assertOk();
    }
}
