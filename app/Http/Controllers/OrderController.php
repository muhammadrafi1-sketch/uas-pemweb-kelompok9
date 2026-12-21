<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public const SHIPPING_COST = 20000;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $orders = Order::query()
            ->with(['product', 'buyer', 'seller', 'latestPayment'])
            ->when($request->user()->isBuyer(), fn ($query) => $query->where('buyer_id', $request->user()->id))
            ->when($request->user()->isSeller(), fn ($query) => $query->where('seller_id', $request->user()->id))
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($productQuery) => $productQuery->where('name', 'like', "%{$search}%"));
            }))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('ordered_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('ordered_at', '<=', $to))
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'filters'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        abort_unless($request->user()->isBuyer(), 403);

        $product = Product::query()
            ->with(['category', 'seller'])
            ->available()
            ->find($request->integer('product'));

        if (! $product) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak tersedia atau sudah dipesan orang lain.');
        }

        return view('orders.create', [
            'product' => $product,
            'shippingCost' => self::SHIPPING_COST,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $product = Product::query()->with('seller')->available()->find($request->integer('product_id'));

        if (! $product) {
            return back()->withInput()->with('error', 'Produk tidak tersedia atau sudah dipesan orang lain.');
        }

        if ($product->seller_id === $request->user()->id) {
            return back()->withInput()->with('error', 'Anda tidak dapat membeli produk milik sendiri.');
        }

        try {
            $order = DB::transaction(function () use ($request, $product): ?Order {
                $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->first();

                if (! $lockedProduct || ! $lockedProduct->isAvailable()) {
                    return null;
                }

                $shippingCost = self::SHIPPING_COST;
                $totalPrice = (float) $lockedProduct->price + $shippingCost;

                $order = Order::create([
                    'order_number' => $this->generateOrderNumber(),
                    'buyer_id' => $request->user()->id,
                    'seller_id' => $lockedProduct->seller_id,
                    'product_id' => $lockedProduct->id,
                    'shipping_address' => $request->string('shipping_address')->toString(),
                    'shipping_cost' => $shippingCost,
                    'total_price' => $totalPrice,
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'notes' => $request->input('notes'),
                    'ordered_at' => now(),
                ]);

                $lockedProduct->update(['status' => Product::STATUS_RESERVED]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => $request->user()->id,
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'notes' => 'Pesanan dibuat dan menunggu pembayaran.',
                ]);

                return $order;
            });

            if (! $order) {
                return back()->withInput()->with('error', 'Produk tidak tersedia atau sudah dipesan orang lain.');
            }

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Pesanan gagal dibuat. Silakan coba lagi.');
        }
    }

    public function show(Order $order): View
    {
        $this->authorizeOrderAccess($order);

        $order->load([
            'product.category',
            'product.seller',
            'buyer',
            'seller',
            'payments.verifier',
            'statusHistories.changedBy',
            'review.reviewer',
        ]);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        abort_unless(request()->user()->isBuyer() && $order->buyer_id === request()->user()->id, 403);

        if (! in_array($order->status, [Order::STATUS_PENDING_PAYMENT, Order::STATUS_WAITING_VERIFICATION], true)) {
            return back()->with('error', 'Pesanan ini sudah diproses sehingga tidak dapat dibatalkan.');
        }

        try {
            DB::transaction(function () use ($order): void {
                $order->update(['status' => Order::STATUS_CANCELLED]);
                $order->product->update(['status' => Product::STATUS_AVAILABLE]);

                $order->payments()
                    ->where('status', Payment::STATUS_PENDING)
                    ->update([
                        'status' => Payment::STATUS_REJECTED,
                        'rejection_reason' => 'Pesanan dibatalkan oleh pembeli.',
                    ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => request()->user()->id,
                    'status' => Order::STATUS_CANCELLED,
                    'notes' => 'Pesanan dibatalkan oleh pembeli.',
                ]);
            });

            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Pesanan gagal dibatalkan.');
        }
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage-orders');

        $newStatus = $request->string('status')->toString();

        if (! in_array($newStatus, $order->allowedNextStatuses(), true)) {
            return back()->with('error', 'Perubahan status tidak valid untuk pesanan ini.');
        }

        try {
            DB::transaction(function () use ($request, $order, $newStatus): void {
                $order->update(['status' => $newStatus]);

                if ($newStatus === Order::STATUS_CANCELLED) {
                    $order->product->update(['status' => Product::STATUS_AVAILABLE]);
                    $order->payments()
                        ->where('status', Payment::STATUS_PENDING)
                        ->update([
                            'status' => Payment::STATUS_REJECTED,
                            'rejection_reason' => 'Pesanan dibatalkan oleh admin.',
                        ]);
                }

                if (in_array($newStatus, [Order::STATUS_PAID, Order::STATUS_COMPLETED], true)) {
                    $order->product->update(['status' => Product::STATUS_SOLD]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => $request->user()->id,
                    'status' => $newStatus,
                    'notes' => $request->input('notes') ?: 'Status pesanan diperbarui oleh admin.',
                ]);
            });

            return back()->with('success', 'Status pesanan berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Status pesanan gagal diperbarui.');
        }
    }

    private function authorizeOrderAccess(Order $order): void
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isBuyer() && $order->buyer_id === $user->id) {
            return;
        }

        if ($user->isSeller() && $order->seller_id === $user->id) {
            return;
        }

        abort(403);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
