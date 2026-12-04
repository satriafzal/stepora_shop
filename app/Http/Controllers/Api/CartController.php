<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80';

    public function index(Request $request): JsonResponse
    {
        $items = $this->getFormattedCartItems($request->user()->id);

        return response()->json([
            'items' => $items,
            'total_count' => collect($items)->sum('quantity'),
            'subtotal' => collect($items)->sum('line_total'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'size' => ['nullable'],
            'color' => ['nullable', 'string'],
            'type_variant' => ['nullable', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $variant = null;
        if (! empty($validated['product_variant_id'])) {
            $variant = ProductVariant::with('product')->find($validated['product_variant_id']);
        } elseif (! empty($validated['product_id'])) {
            $variantQuery = ProductVariant::with('product')
                ->where('product_id', $validated['product_id'])
                ->where('is_active', true);

            if (! empty($validated['size'])) {
                $variantQuery->where('size', (string) $validated['size']);
            }
            if (! empty($validated['color'])) {
                $variantQuery->where('color', $validated['color']);
            }
            if (! empty($validated['type_variant'])) {
                $variantQuery->where('type_variant', $validated['type_variant']);
            }

            $variant = $variantQuery->orderByDesc('stock')->first();
        }

        if (! $variant || ! $variant->is_active || ! $variant->product?->is_active) {
            return response()->json([
                'message' => 'Varian produk tidak ditemukan atau sedang tidak aktif.',
            ], 404);
        }

        if ($variant->stock <= 0) {
            return response()->json([
                'message' => 'Stok ukuran yang dipilih sedang habis.',
            ], 422);
        }

        $addQty = (int) ($validated['quantity'] ?? 1);
        $userId = $request->user()->id;

        $existing = CartItem::where('user_id', $userId)
            ->where('product_variant_id', $variant->id)
            ->first();

        $newQty = ($existing?->quantity ?? 0) + $addQty;
        if ($newQty > $variant->stock) {
            return response()->json([
                'message' => "Stok varian {$variant->color} EU {$variant->size} hanya tersisa {$variant->stock} pasang.",
                'available_stock' => $variant->stock,
            ], 422);
        }

        if ($existing) {
            $existing->update(['quantity' => $newQty]);
            $cartItem = $existing->fresh();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'product_variant_id' => $variant->id,
                'quantity' => $addQty,
            ]);
        }

        $items = $this->getFormattedCartItems($userId);

        return response()->json([
            'message' => 'Produk ditambahkan ke keranjang.',
            'cart_item_id' => $cartItem->id,
            'items' => $items,
            'total_count' => collect($items)->sum('quantity'),
            'subtotal' => collect($items)->sum('line_total'),
        ], 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Item keranjang tidak ditemukan.'], 403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $variant = $cartItem->variant;
        if (! $variant || $variant->stock <= 0) {
            return response()->json([
                'message' => 'Stok varian ini sedang habis.',
                'available_stock' => 0,
            ], 422);
        }

        if ($validated['quantity'] > $variant->stock) {
            return response()->json([
                'message' => "Jumlah melebihi stok tersedia (maks. {$variant->stock} pasang).",
                'available_stock' => $variant->stock,
            ], 422);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        $items = $this->getFormattedCartItems($request->user()->id);

        return response()->json([
            'message' => 'Jumlah item diperbarui.',
            'items' => $items,
            'total_count' => collect($items)->sum('quantity'),
            'subtotal' => collect($items)->sum('line_total'),
        ]);
    }

    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Item keranjang tidak ditemukan.'], 403);
        }

        $cartItem->delete();

        $items = $this->getFormattedCartItems($request->user()->id);

        return response()->json([
            'message' => 'Item dihapus dari keranjang.',
            'items' => $items,
            'total_count' => collect($items)->sum('quantity'),
            'subtotal' => collect($items)->sum('line_total'),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->user()->cartItems()->delete();

        return response()->json([
            'message' => 'Keranjang dikosongkan.',
            'items' => [],
            'total_count' => 0,
            'subtotal' => 0,
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function getFormattedCartItems(int $userId): array
    {
        $cartItems = CartItem::where('user_id', $userId)
            ->with(['variant.product.brand', 'variant.product.images'])
            ->latest('id')
            ->get();

        return $cartItems->map(function (CartItem $item) {
            $variant = $item->variant;
            $product = $variant?->product;

            if (! $variant || ! $product) {
                return null;
            }

            $unitPrice = (int) $product->base_price + (int) $variant->price_adjustment;
            $images = $product->images ?? collect();
            $colorImage = $images
                ->first(fn ($img) => strcasecmp((string) $img->color_tag, (string) $variant->color) === 0)
                ?->image_url;
            $primaryImage = $images->firstWhere('is_primary', true)?->image_url
                ?? $images->first()?->image_url;

            $colorLabel = $variant->type_variant && $variant->type_variant !== 'Standard Fit'
                ? "{$variant->color} ({$variant->type_variant})"
                : $variant->color;

            return [
                'cart_item_id' => $item->id,
                'product_variant_id' => $variant->id,
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'brand' => $product->brand?->name ?? 'Stepora',
                'sku' => $variant->sku,
                'type_variant' => $variant->type_variant,
                'color' => $colorLabel,
                'raw_color' => $variant->color,
                'size' => is_numeric($variant->size) ? (int) $variant->size : $variant->size,
                'price' => $unitPrice,
                'quantity' => (int) $item->quantity,
                'maxStock' => (int) $variant->stock,
                'line_total' => $unitPrice * (int) $item->quantity,
                'image' => $colorImage ?? $primaryImage ?? self::DEFAULT_IMAGE,
            ];
        })->filter()->values()->all();
    }
}
