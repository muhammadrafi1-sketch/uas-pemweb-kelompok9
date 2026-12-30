<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_manage_users(): void
    {
        $this->actingAs(User::factory()->superadmin()->create())
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_admin_can_not_manage_users(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_manage_reviews_and_payments_but_not_categories(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('reviews.index'))->assertOk();
        $this->actingAs($admin)->get(route('payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('categories.index'))->assertForbidden();
    }

    public function test_superadmin_can_manage_categories(): void
    {
        $this->actingAs(User::factory()->superadmin()->create())
            ->get(route('categories.index'))
            ->assertOk();
    }

    public function test_only_superadmin_can_delete_products_and_reviews(): void
    {
        $admin = User::factory()->admin()->create();
        $superadmin = User::factory()->superadmin()->create();
        $product = Product::factory()->create();
        $review = Review::factory()->create();

        $this->actingAs($admin)->delete(route('products.destroy', $product))->assertForbidden();
        $this->actingAs($admin)->delete(route('reviews.destroy', $review))->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('reviews', ['id' => $review->id]);

        $this->actingAs($superadmin)->delete(route('products.destroy', $product))->assertSessionHas('success');
        $this->actingAs($superadmin)->delete(route('reviews.destroy', $review))->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_all_roles_are_defined(): void
    {
        $this->assertSame([
            User::ROLE_SUPERADMIN,
            User::ROLE_ADMIN,
            User::ROLE_MODERATOR,
            User::ROLE_BUYER,
        ], User::ROLES);
    }

    public function test_moderator_can_moderate_reviews_but_not_other_admin_menus(): void
    {
        $moderator = User::factory()->moderator()->create();
        $review = Review::factory()->create(['is_visible' => true]);

        $this->actingAs($moderator)->get(route('dashboard'))->assertOk();
        $this->actingAs($moderator)->get(route('reviews.index'))->assertOk();
        $this->actingAs($moderator)
            ->patch(route('reviews.toggle-visibility', $review))
            ->assertSessionHas('success');

        $this->assertFalse($review->fresh()->is_visible);

        $this->actingAs($moderator)->get(route('products.manage'))->assertForbidden();
        $this->actingAs($moderator)->get(route('payments.index'))->assertForbidden();
        $this->actingAs($moderator)->get(route('categories.index'))->assertForbidden();
        $this->actingAs($moderator)->get(route('users.index'))->assertForbidden();
    }

    public function test_moderator_can_view_orders_but_can_not_update_status(): void
    {
        $moderator = User::factory()->moderator()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PAID]);

        $this->actingAs($moderator)->get(route('orders.index'))->assertOk();
        $this->actingAs($moderator)->get(route('orders.show', $order))->assertOk();
        $this->actingAs($moderator)
            ->patch(route('orders.update-status', $order), ['status' => Order::STATUS_PROCESSING])
            ->assertForbidden();
    }

    public function test_only_superadmin_can_delete_rejected_payments(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $superadmin = User::factory()->superadmin()->create();
        $payment = Payment::factory()->for(Order::factory())->rejected()->create([
            'proof_path' => 'payment-proofs/proof.jpg',
        ]);
        Storage::disk('public')->put('payment-proofs/proof.jpg', 'bukti');

        $this->actingAs($admin)
            ->delete(route('payments.destroy', $payment))
            ->assertForbidden();

        $this->assertDatabaseHas('payments', ['id' => $payment->id]);

        $this->actingAs($superadmin)
            ->delete(route('payments.destroy', $payment))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
        Storage::disk('public')->assertMissing('payment-proofs/proof.jpg');
    }

    public function test_verified_payment_can_not_be_deleted(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $payment = Payment::factory()->for(Order::factory())->verified()->create();

        $this->actingAs($superadmin)
            ->delete(route('payments.destroy', $payment))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', ['id' => $payment->id]);
    }

    public function test_buyer_can_not_manage_categories(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('categories.index'))
            ->assertForbidden();
    }

    public function test_admin_and_superadmin_can_manage_products_and_buyer_can_not(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->superadmin()->create()] as $manager) {
            $this->actingAs($manager)
                ->get(route('products.manage'))
                ->assertOk();
        }

        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('products.manage'))
            ->assertForbidden();
    }

    public function test_superadmin_can_update_a_user_role_and_status(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $user = User::factory()->buyer()->create();

        $this->actingAs($superadmin)
            ->patch(route('users.update', $user), [
                'role' => User::ROLE_ADMIN,
                'is_active' => false,
            ])
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertFalse($user->is_active);
    }

    public function test_admin_can_not_update_a_user_role_or_status(): void
    {
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($admin)
            ->patch(route('users.update', $buyer), [
                'role' => User::ROLE_ADMIN,
                'is_active' => false,
            ])
            ->assertForbidden();

        $buyer->refresh();

        $this->assertSame(User::ROLE_BUYER, $buyer->role);
        $this->assertTrue($buyer->is_active);
    }

    public function test_admin_can_advance_an_order_status(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PAID]);

        $this->actingAs($admin)
            ->patch(route('orders.update-status', $order), ['status' => Order::STATUS_PROCESSING])
            ->assertSessionHas('success');

        $this->assertSame(Order::STATUS_PROCESSING, $order->fresh()->status);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING_PAYMENT]);

        $this->actingAs($admin)
            ->patch(route('orders.update-status', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
    }

    public function test_buyer_can_not_change_order_status(): void
    {
        $order = Order::factory()->create(['status' => Order::STATUS_PAID]);

        $this->actingAs(User::factory()->buyer()->create())
            ->patch(route('orders.update-status', $order), ['status' => Order::STATUS_PROCESSING])
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('products.manage'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }
}
