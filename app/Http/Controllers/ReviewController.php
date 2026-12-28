<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-reviews');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', 'in:visible,hidden'],
        ]);

        $reviews = Review::query()
            ->with(['product', 'reviewer', 'seller', 'order'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($productQuery) => $productQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('reviewer', fn ($reviewerQuery) => $reviewerQuery->where('name', 'like', "%{$search}%"));
            }))
            ->when(($filters['visibility'] ?? null) === 'visible', fn ($query) => $query->where('is_visible', true))
            ->when(($filters['visibility'] ?? null) === 'hidden', fn ($query) => $query->where('is_visible', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reviews.index', compact('reviews', 'filters'));
    }

    public function store(StoreReviewRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_COMPLETED) {
            return back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        if ($order->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        try {
            DB::transaction(fn () => Review::create([
                'order_id' => $order->id,
                'reviewer_id' => $request->user()->id,
                'seller_id' => $order->seller_id,
                'product_id' => $order->product_id,
                'rating' => $request->integer('rating'),
                'comment' => $request->input('comment'),
                'is_visible' => true,
            ]));

            return back()->with('success', 'Ulasan berhasil dikirim.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Ulasan gagal dikirim.');
        }
    }

    public function toggleVisibility(Review $review): RedirectResponse
    {
        Gate::authorize('manage-reviews');

        try {
            $review->update(['is_visible' => ! $review->is_visible]);

            return back()->with('success', 'Visibilitas ulasan berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Visibilitas ulasan gagal diperbarui.');
        }
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('manage-reviews');

        try {
            $review->delete();

            return back()->with('success', 'Ulasan berhasil dihapus.');
        } catch (QueryException) {
            return back()->with('error', 'Ulasan masih terhubung dengan data lain.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Ulasan gagal dihapus.');
        }
    }
}
