<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reviews = Review::with(['user', 'product.images', 'orderItem.order'])
            ->latest('id')
            ->get()
            ->map(fn (Review $r) => $this->formatReview($r))
            ->values();

        $pendingOrdersCount = Order::where('status', 'processing')->count();

        return response()->json([
            'data' => $reviews,
            'pending_orders_count' => $pendingOrdersCount,
        ]);
    }

    public function toggleVisibility(Request $request, Review $review): JsonResponse
    {
        $validated = $request->validate([
            'moderation_note' => ['nullable', 'string', 'max:500'],
        ]);

        $nextVisible = ! $review->is_visible;
        $note = $nextVisible
            ? null
            : (trim((string) ($validated['moderation_note'] ?? '')) ?: 'Disembunyikan oleh administrator.');

        $review->update([
            'is_visible' => $nextVisible,
            'moderation_note' => $note,
        ]);

        $fresh = $review->fresh(['user', 'product.images', 'orderItem.order']);
        $author = $fresh->user?->name ?? 'Customer';

        return response()->json([
            'message' => $nextVisible
                ? "Ulasan dari {$author} sekarang ditampilkan di halaman produk."
                : "Ulasan dari {$author} disembunyikan dari halaman produk.",
            'review' => $this->formatReview($fresh),
        ]);
    }

    public function destroy(Review $review): JsonResponse
    {
        $author = $review->user?->name ?? 'Customer';
        $review->delete();

        return response()->json([
            'message' => "Ulasan dari {$author} telah dihapus permanen.",
        ]);
    }

    private function formatReview(Review $review): array
    {
        $product = $review->product;
        $orderItem = $review->orderItem;
        $variantSnapshot = is_array($orderItem?->variant_snapshot) ? $orderItem->variant_snapshot : [];

        $primaryImg = $product?->images?->firstWhere('is_primary', true)?->image_url
            ?? $product?->images?->first()?->image_url
            ?? $orderItem?->image_snapshot
            ?? 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=400&q=80';

        $color = $variantSnapshot['color'] ?? 'Standard';
        $size = $variantSnapshot['size'] ?? null;
        $type = $variantSnapshot['type_variant'] ?? null;
        $variantParts = array_filter([
            $color,
            $size ? "EU {$size}" : null,
            $type && $type !== 'Standard Fit' ? "({$type})" : null,
        ]);

        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $createdLabel = $review->created_at
            ? sprintf('%02d %s %d', $review->created_at->day, $monthNames[$review->created_at->month] ?? 'Jan', $review->created_at->year)
            : '-';

        return [
            'id' => $review->id,
            'product_id' => $review->product_id,
            'product_name' => $orderItem?->product_name_snapshot ?? $product?->name ?? 'Sneakers',
            'product_image' => $primaryImg,
            'variant_label' => ! empty($variantParts) ? implode(' • ', $variantParts) : 'Verified Buyer',
            'order_code' => $orderItem?->order?->order_code ?? '-',
            'author_name' => $review->user?->name ?? 'Customer',
            'rating' => (int) $review->rating,
            'fit_feedback' => $review->fit_feedback ?: 'true_to_size',
            'comment' => $review->comment ?: '',
            'photo_url' => $review->photo_url,
            'created_label' => $createdLabel,
            'is_visible' => (bool) $review->is_visible,
            'moderation_note' => $review->moderation_note ?: '',
        ];
    }
}
