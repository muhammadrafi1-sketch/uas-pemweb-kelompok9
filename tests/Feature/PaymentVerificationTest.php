<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_submit_payment_proof(): void
    {
        Storage::fake('public');
        $order = Order::factory()->create();
        $order->product->update(['status' => Product::STATUS_RESERVED]);

        $response = $this->actingAs($order->buyer)->post(route('payments.store', $order), [
            'payment_method' => 'bank_transfer',
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHas('success');

        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertNotNull($payment->proof_path);
        Storage::disk('public')->assertExists($payment->proof_path);
        $this->assertSame(Order::STATUS_WAITING_VERIFICATION, $order->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'status' => Order::STATUS_WAITING_VERIFICATION,
        ]);
    }

    public function test_proof_is_required_for_bank_transfer(): void
    {
        $order = Order::factory()->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('payments.store', $order), [
                'payment_method' => 'bank_transfer',
            ])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_payment_is_not_recorded_when_the_proof_cannot_be_saved(): void
    {
        $order = Order::factory()->create();
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('putFile')
            ->once()
            ->with('payment-proofs', Mockery::type(UploadedFile::class))
            ->andReturn(false);
        Storage::set('public', $disk);

        $response = $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('payments.store', $order), [
                'payment_method' => 'bank_transfer',
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ]);

        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('order_status_histories', 0);
        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
        $response->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error', 'Bukti pembayaran gagal disimpan. Silakan coba lagi.');
    }

    public function test_buyer_can_not_pay_for_another_buyers_order(): void
    {
        Storage::fake('public');
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->buyer()->create())
            ->post(route('payments.store', $order), [
                'payment_method' => 'cod',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_admin_can_verify_a_payment(): void
    {
        $payment = Payment::factory()->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->patch(route('payments.verify', $payment), ['action' => 'verify']);

        $response->assertSessionHas('success');

        $payment->refresh();

        $this->assertSame(Payment::STATUS_VERIFIED, $payment->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);
        $this->assertSame(Order::STATUS_PAID, $payment->order->fresh()->status);
        $this->assertSame(Product::STATUS_SOLD, $payment->order->product->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $payment->order_id,
            'status' => Order::STATUS_PAID,
        ]);
    }

    public function test_admin_can_reject_a_payment(): void
    {
        $payment = Payment::factory()->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->patch(route('payments.verify', $payment), [
                'action' => 'reject',
                'rejection_reason' => 'Nominal tidak sesuai.',
            ]);

        $response->assertSessionHas('success');

        $payment->refresh();

        $this->assertSame(Payment::STATUS_REJECTED, $payment->status);
        $this->assertSame('Nominal tidak sesuai.', $payment->rejection_reason);
        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $payment->order->fresh()->status);
        $this->assertSame(Product::STATUS_RESERVED, $payment->order->product->fresh()->status);
    }

    public function test_rejection_reason_is_required_when_rejecting(): void
    {
        $payment = Payment::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('payments.index'))
            ->patch(route('payments.verify', $payment), ['action' => 'reject'])
            ->assertRedirect(route('payments.index'))
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
    }

    public function test_buyer_can_submit_a_new_payment_after_rejection(): void
    {
        $order = Order::factory()->create();
        $rejectedPayment = Payment::factory()->for($order)->rejected()->create();

        $this->actingAs($order->buyer)
            ->from(route('orders.show', $order))
            ->post(route('payments.store', $order), ['payment_method' => 'cod'])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('success');

        $this->assertSame(Payment::STATUS_REJECTED, $rejectedPayment->fresh()->status);
        $this->assertSame(Order::STATUS_WAITING_VERIFICATION, $order->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'cod',
            'amount' => $order->total_price,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    public function test_non_admin_can_not_verify_payments(): void
    {
        $payment = Payment::factory()->create();

        foreach ([User::factory()->seller()->create(), User::factory()->buyer()->create()] as $user) {
            $this->actingAs($user)
                ->patch(route('payments.verify', $payment), ['action' => 'verify'])
                ->assertForbidden();
        }

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
    }

    public function test_non_admin_can_not_view_payment_queue(): void
    {
        $this->actingAs(User::factory()->seller()->create())
            ->get(route('payments.index'))
            ->assertForbidden();
    }
}
