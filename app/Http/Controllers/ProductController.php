<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'condition' => ['nullable', 'string', 'max:20'],
        ]);

        $products = Product::query()
            ->with(['category', 'seller'])
            ->available()
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('storage', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%");
            }))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->when($filters['condition'] ?? null, fn ($query, $condition) => $query->where('condition_grade', $condition))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $stats = [
            'available' => Product::available()->count(),
            'series' => $categories->count(),
            'reviews' => Review::where('is_visible', true)->count(),
        ];

        return view('products.index', compact('products', 'categories', 'filters', 'stats'));
    }

    public function show(Product $product): View
    {
        $product->load([
            'category',
            'seller',
            'reviews' => fn ($query) => $query->where('is_visible', true)->with('reviewer')->latest(),
        ]);

        $relatedProducts = Product::query()
            ->with(['category', 'seller'])
            ->available()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function manage(Request $request): View
    {
        Gate::authorize('manage-products');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:20'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $products = Product::query()
            ->with(['category', 'seller'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.manage', compact('products', 'categories', 'filters'));
    }

    public function create(): View
    {
        Gate::authorize('manage-products');

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['seller_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['name']);

        $imagePath = null;

        try {
            if ($request->hasFile('image')) {
                $imagePath = Storage::disk('public')->putFile('products', $request->file('image'));
                $data['image_path'] = $imagePath;
            }

            DB::transaction(fn () => Product::create($data));

            return redirect()->route('products.manage')
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            report($exception);

            return back()->withInput()->with('error', 'Produk gagal disimpan. Silakan coba lagi.');
        }
    }

    public function edit(Product $product): View
    {
        Gate::authorize('manage-products');

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('manage-products');

        $data = $request->safe()->except('image');

        if (! in_array($product->status, [Product::STATUS_AVAILABLE, Product::STATUS_ARCHIVED], true)) {
            unset($data['status']);
        }

        $newImage = null;
        $oldImage = $product->image_path;

        try {
            if ($request->hasFile('image')) {
                $newImage = Storage::disk('public')->putFile('products', $request->file('image'));
                $data['image_path'] = $newImage;
            }

            DB::transaction(fn () => $product->update($data));

            if ($newImage && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return redirect()->route('products.manage')
                ->with('success', 'Produk berhasil diperbarui.');
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            report($exception);

            return back()->withInput()->with('error', 'Produk gagal diperbarui. Silakan coba lagi.');
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete-products');

        try {
            DB::transaction(function () use ($product): void {
                $imagePath = $product->image_path;
                $product->delete();

                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
            });

            return back()->with('success', 'Produk berhasil dihapus.');
        } catch (QueryException) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Produk gagal dihapus.');
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);

        do {
            $suffix = '-'.Str::lower(Str::random(6));
            $slug = Str::substr($base, 0, 191 - strlen($suffix)).$suffix;
        } while (Product::where('slug', $slug)->exists());

        return $slug;
    }
}
