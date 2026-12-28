<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $products = null;
        $orders = null;

        if ($search !== '') {
            $products = Product::query()
                ->with(['category', 'seller'])
                ->available()
                ->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('storage', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(12, ['*'], 'products_page')
                ->withQueryString();

            if ($request->user()) {
                $orders = Order::query()
                    ->with(['product', 'buyer', 'seller', 'latestPayment'])
                    ->where(function ($query) use ($search): void {
                        $query->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('product', fn ($productQuery) => $productQuery->where('name', 'like', "%{$search}%"));
                    })
                    ->when($request->user()->isBuyer(), fn ($query) => $query->where('buyer_id', $request->user()->id))
                    ->when($request->user()->isSeller(), fn ($query) => $query->where('seller_id', $request->user()->id))
                    ->latest('ordered_at')
                    ->paginate(8, ['*'], 'orders_page')
                    ->withQueryString();
            }
        }

        return view('search', compact('search', 'products', 'orders'));
    }
}
