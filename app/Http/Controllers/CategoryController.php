<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-categories');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $categories = Category::query()
            ->withCount('products')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->when(($filters['status'] ?? null) === 'active', fn ($query) => $query->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'filters'));
    }

    public function create(): View
    {
        Gate::authorize('manage-categories');

        return view('categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        try {
            Category::create([
                ...$request->validated(),
                'slug' => $this->uniqueSlug($request->string('name')->toString()),
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Kategori gagal ditambahkan.');
        }
    }

    public function edit(Category $category): View
    {
        Gate::authorize('manage-categories');

        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        try {
            $category->update([
                ...$request->validated(),
                'slug' => $this->uniqueSlug($request->string('name')->toString(), $category->id),
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Kategori gagal diperbarui.');
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('manage-categories');

        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        try {
            $category->delete();

            return back()->with('success', 'Kategori berhasil dihapus.');
        } catch (QueryException) {
            return back()->with('error', 'Kategori masih terhubung dengan data lain.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Kategori gagal dihapus.');
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
