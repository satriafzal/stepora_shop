<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Services\ProductPayloadFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(
        private readonly ProductPayloadFormatter $formatter
    ) {}

    public function index(Request $request): JsonResponse
    {
        $wishlists = $request->user()
            ->wishlists()
            ->with(['product.brand', 'product.category', 'product.variants', 'product.images', 'product.visibleReviews'])
            ->latest()
            ->get();

        $productIds = $wishlists->pluck('product_id')->values()->all();
        $items = $wishlists
            ->map(fn (Wishlist $w) => $w->product && $w->product->is_active
                ? $this->formatter->formatSummary($w->product)
                : null)
            ->filter()
            ->values();

        return response()->json([
            'product_ids' => $productIds,
            'items' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $wishlist = Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
        ]);

        return response()->json([
            'message' => 'Produk disimpan ke daftar favorit.',
            'product_id' => $wishlist->product_id,
            'wishlisted' => true,
        ], 201);
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        $request->user()
            ->wishlists()
            ->where('product_id', $product->id)
            ->delete();

        return response()->json([
            'message' => 'Produk dihapus dari daftar favorit.',
            'product_id' => $product->id,
            'wishlisted' => false,
        ]);
    }
}
