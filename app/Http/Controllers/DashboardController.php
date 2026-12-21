<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = match (true) {
            $user->isAdmin() => [
                'Pengguna' => User::count(),
                'Produk Tersedia' => Product::available()->count(),
                'Total Pesanan' => Order::count(),
                'Pembayaran Menunggu' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            ],
            $user->isSeller() => [
                'Produk Saya' => Product::where('seller_id', $user->id)->count(),
                'Pesanan Masuk' => Order::where('seller_id', $user->id)->count(),
                'Pesanan Selesai' => Order::where('seller_id', $user->id)->where('status', Order::STATUS_COMPLETED)->count(),
                'Pendapatan' => Payment::whereHas('order', fn ($query) => $query->where('seller_id', $user->id))
                    ->where('status', Payment::STATUS_VERIFIED)
                    ->sum('amount'),
            ],
            default => [
                'Pesanan Saya' => Order::where('buyer_id', $user->id)->count(),
                'Menunggu Pembayaran' => Order::where('buyer_id', $user->id)->where('status', Order::STATUS_PENDING_PAYMENT)->count(),
                'Pesanan Selesai' => Order::where('buyer_id', $user->id)->where('status', Order::STATUS_COMPLETED)->count(),
                'Total Belanja' => Payment::whereHas('order', fn ($query) => $query->where('buyer_id', $user->id))
                    ->where('status', Payment::STATUS_VERIFIED)
                    ->sum('amount'),
            ],
        };

        $latestOrders = Order::query()
            ->with(['product', 'buyer', 'seller'])
            ->when($user->isBuyer(), fn ($query) => $query->where('buyer_id', $user->id))
            ->when($user->isSeller(), fn ($query) => $query->where('seller_id', $user->id))
            ->latest('ordered_at')
            ->take(5)
            ->get();

        $latestReviews = Review::query()
            ->with(['reviewer', 'product', 'seller'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('is_visible', true))
            ->when($user->isSeller(), fn ($query) => $query->where('seller_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'latestOrders', 'latestReviews'));
    }
}
