<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_admin_can_manage_categories_reviews_and_payments(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('reviews.index'))->assertOk();
        $this->actingAs($admin)->get(route('payments.index'))->assertOk();
    }

    public function test_only_three_roles_are_defined(): void
    {
        $this->assertSame([
            User::ROLE_SUPERADMIN,
            User::ROLE_ADMIN,
            User::ROLE_BUYER,
        ], User::ROLES);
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
