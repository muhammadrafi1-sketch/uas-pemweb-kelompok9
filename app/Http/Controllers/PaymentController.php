<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentVerificationRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-payments');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:20'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $payments = Payment::query()
            ->with(['order.buyer', 'order.product', 'verifier'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->whereHas('order', fn ($orderQuery) => $orderQuery->where('order_number', 'like', "%{$search}%"))
                    ->orWhereHas('order.buyer', fn ($buyerQuery) => $buyerQuery->where('name', 'like', "%{$search}%"));
            }))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments', 'filters'));
    }

    public function store(StorePaymentRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return back()->with('error', 'Pembayaran hanya dapat dikirim saat pesanan menunggu pembayaran.');
        }

        if ($order->payments()->where('status', Payment::STATUS_VERIFIED)->exists()) {
            return back()->with('error', 'Pesanan ini sudah memiliki pembayaran yang terverifikasi.');
        }

        $proofPath = null;

        try {
            if ($request->hasFile('proof')) {
                $proofPath = Storage::disk('public')->putFile('payment-proofs', $request->file('proof'));

                if ($proofPath === false) {
                    return back()->with('error', 'Bukti pembayaran gagal disimpan. Silakan coba lagi.');
                }
            }

            DB::transaction(function () use ($request, $order, $proofPath): void {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $request->string('payment_method')->toString(),
                    'amount' => $order->total_price,
                    'proof_path' => $proofPath,
                    'status' => Payment::STATUS_PENDING,
                    'paid_at' => now(),
                ]);

                $order->update(['status' => Order::STATUS_WAITING_VERIFICATION]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => $request->user()->id,
                    'status' => Order::STATUS_WAITING_VERIFICATION,
                    'notes' => 'Pembayaran dikirim dan menunggu verifikasi admin.',
                ]);
            });

            return back()->with('success', 'Pembayaran berhasil dikirim. Mohon tunggu verifikasi admin.');
        } catch (Throwable $exception) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            report($exception);

            return back()->with('error', 'Pembayaran gagal dikirim. Silakan coba lagi.');
        }
    }

    public function verify(PaymentVerificationRequest $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        try {
            DB::transaction(function () use ($request, $payment): void {
                if ($request->string('action')->toString() === 'verify') {
                    $payment->update([
                        'status' => Payment::STATUS_VERIFIED,
                        'verified_by' => $request->user()->id,
                        'verified_at' => now(),
                        'rejection_reason' => null,
                    ]);

                    $payment->order->update(['status' => Order::STATUS_PAID]);
                    $payment->order->product->update(['status' => Product::STATUS_SOLD]);

                    OrderStatusHistory::create([
                        'order_id' => $payment->order_id,
                        'changed_by' => $request->user()->id,
                        'status' => Order::STATUS_PAID,
                        'notes' => 'Pembayaran berhasil diverifikasi oleh admin.',
                    ]);

                    return;
                }

                $payment->update([
                    'status' => Payment::STATUS_REJECTED,
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                    'rejection_reason' => $request->string('rejection_reason')->toString(),
                ]);

                $payment->order->update(['status' => Order::STATUS_PENDING_PAYMENT]);
                $payment->order->product->update(['status' => Product::STATUS_RESERVED]);

                OrderStatusHistory::create([
                    'order_id' => $payment->order_id,
                    'changed_by' => $request->user()->id,
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'notes' => 'Pembayaran ditolak: '.$request->string('rejection_reason')->toString(),
                ]);
            });

            return back()->with('success', 'Pembayaran berhasil diproses.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Pembayaran gagal diproses.');
        }
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        Gate::authorize('delete-payments');

        if ($payment->status !== Payment::STATUS_REJECTED) {
            return back()->with('error', 'Hanya pembayaran yang ditolak yang dapat dihapus.');
        }

        $proofPath = $payment->proof_path;

        try {
            $payment->delete();

            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            return back()->with('success', 'Pembayaran berhasil dihapus.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Pembayaran gagal dihapus.');
        }
    }
}
