<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredProducts = Product::query()
            ->with(['category', 'seller'])
            ->available()
            ->orderByDesc('id')
            ->get()
            ->unique('category_id')
            ->take(8)
            ->values();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->available()])
            ->orderBy('name')
            ->take(8)
            ->get();

        $reviews = Review::query()
            ->with(['reviewer', 'product'])
            ->where('is_visible', true)
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'products' => Product::available()->count(),
            'admins' => User::whereIn('role', [User::ROLE_SUPERADMIN, User::ROLE_ADMIN])->count(),
            'reviews' => Review::where('is_visible', true)->count(),
        ];

        return view('home', compact('featuredProducts', 'categories', 'reviews', 'stats'));
    }
}
