<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\ImageStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(): JsonResponse
    {
        $products = Product::with(['brand', 'category', 'images', 'variants'])
            ->latest('id')
            ->get()
            ->map(fn (Product $p) => $this->formatAdminProduct($p))
            ->values();

        return response()->json([
            'data' => $products,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProductPayload($request);
        $brand = $this->resolveBrand($validated['brand_id'] ?? null, $validated['brand'] ?? null);
        $category = $this->resolveCategory($validated['category_id'] ?? null, $validated['category'] ?? null);

        if (! $brand || ! $category) {
            return response()->json([
                'message' => 'Brand atau Kategori tidak ditemukan di master data.',
            ], 422);
        }

        $product = DB::transaction(function () use ($validated, $brand, $category) {
            $slug = trim((string) ($validated['slug'] ?? '')) ?: Str::slug($validated['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . strtolower(Str::random(4));
            }

            $product = Product::create([
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'name' => trim($validated['name']),
                'slug' => $slug,
                'gender' => $validated['gender'] ?? 'men',
                'badge' => $validated['badge'] ?? 'NEW',
                'description' => $validated['description'] ?? 'Sneakers kurasi resmi Stepora.',
                'material_info' => $validated['materialInfo'] ?? ($validated['material_info'] ?? null),
                'care_guide' => $validated['careGuide'] ?? ($validated['care_guide'] ?? null),
                'base_price' => (int) ($validated['price'] ?? $validated['base_price'] ?? 0),
                'is_new' => true,
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            $this->syncGallery($product, $validated['gallery'] ?? []);
            $this->syncVariants($product, $validated['variantMatrix'] ?? [], $brand->name);

            return $product->fresh(['brand', 'category', 'images', 'variants']);
        });

        return response()->json([
            'message' => "Produk baru \"{$product->name}\" berhasil ditambahkan.",
            'product' => $this->formatAdminProduct($product),
        ], 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $this->validateProductPayload($request, $product->id);
        $brand = $this->resolveBrand($validated['brand_id'] ?? null, $validated['brand'] ?? null) ?? $product->brand;
        $category = $this->resolveCategory($validated['category_id'] ?? null, $validated['category'] ?? null) ?? $product->category;

        $updated = DB::transaction(function () use ($product, $validated, $brand, $category) {
            $slug = trim((string) ($validated['slug'] ?? '')) ?: $product->slug;

            $product->update([
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'name' => trim($validated['name']),
                'slug' => $slug,
                'gender' => $validated['gender'] ?? $product->gender,
                'description' => $validated['description'] ?? $product->description,
                'material_info' => $validated['materialInfo'] ?? ($validated['material_info'] ?? $product->material_info),
                'care_guide' => $validated['careGuide'] ?? ($validated['care_guide'] ?? $product->care_guide),
                'base_price' => (int) ($validated['price'] ?? $validated['base_price'] ?? $product->base_price),
                'is_active' => array_key_exists('is_active', $validated)
                    ? (bool) $validated['is_active']
                    : $product->is_active,
            ]);

            if (array_key_exists('gallery', $validated)) {
                $this->syncGallery($product, $validated['gallery']);
            }
            if (array_key_exists('variantMatrix', $validated)) {
                $this->syncVariants($product, $validated['variantMatrix'], $brand->name);
            }

            return $product->fresh(['brand', 'category', 'images', 'variants']);
        });

        return response()->json([
            'message' => "Produk \"{$updated->name}\" berhasil diperbarui.",
            'product' => $this->formatAdminProduct($updated),
        ]);
    }

    public function toggleActive(Product $product): JsonResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return response()->json([
            'message' => $product->is_active
                ? "\"{$product->name}\" diaktifkan kembali."
                : "\"{$product->name}\" dipindahkan ke Arsip.",
            'product' => $this->formatAdminProduct($product->fresh(['brand', 'category', 'images', 'variants'])),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $name = $product->name;
        $product->delete();

        return response()->json([
            'message' => "Produk \"{$name}\" telah dihapus.",
        ]);
    }

    private function validateProductPayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('products', 'slug')->ignore($ignoreId)],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', 'string', 'in:men,women,unisex'],
            'badge' => ['nullable', 'string', 'max:40'],
            'price' => ['nullable', 'integer', 'min:0'],
            'base_price' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'materialInfo' => ['nullable', 'string'],
            'material_info' => ['nullable', 'string'],
            'careGuide' => ['nullable', 'string'],
            'care_guide' => ['nullable', 'string'],
            'gallery' => ['nullable', 'array'],
            'gallery.*.image_url' => ['required', 'string'],
            'gallery.*.color_tag' => ['nullable', 'string', 'max:80'],
            'gallery.*.is_primary' => ['nullable', 'boolean'],
            'variantMatrix' => ['nullable', 'array'],
            'variantMatrix.*.id' => ['nullable'],
            'variantMatrix.*.sku' => ['nullable', 'string', 'max:120'],
            'variantMatrix.*.type_variant' => ['nullable', 'string', 'max:80'],
            'variantMatrix.*.color' => ['required', 'string', 'max:80'],
            'variantMatrix.*.color_group' => ['nullable', 'string', 'max:40'],
            'variantMatrix.*.color_hex' => ['nullable', 'string', 'max:20'],
            'variantMatrix.*.size' => ['required'],
            'variantMatrix.*.price_adjustment' => ['nullable', 'integer'],
            'variantMatrix.*.stock' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function resolveBrand(?int $brandId, ?string $brandName): ?Brand
    {
        if ($brandId) {
            return Brand::find($brandId);
        }
        if ($brandName) {
            return Brand::whereRaw('LOWER(name) = ?', [strtolower(trim($brandName))])->first();
        }

        return Brand::first();
    }

    private function resolveCategory(?int $categoryId, ?string $categoryName): ?Category
    {
        if ($categoryId) {
            return Category::find($categoryId);
        }
        if ($categoryName) {
            return Category::whereRaw('LOWER(name) = ?', [strtolower(trim($categoryName))])->first();
        }

        return Category::first();
    }

    private function syncGallery(Product $product, array $gallery): void
    {
        $product->images()->delete();

        $defaultImg = 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80';
        if (empty($gallery)) {
            $gallery = [[
                'image_url' => $defaultImg,
                'color_tag' => 'Default',
                'is_primary' => true,
            ]];
        }

        $hasPrimary = collect($gallery)->contains(fn ($g) => ! empty($g['is_primary']));

        foreach (array_values($gallery) as $idx => $img) {
            $resolvedUrl = $this->imageStorage->resolveImageUrl($img['image_url'] ?? '', 'products') ?? $defaultImg;
            ProductImage::create([
                'product_id' => $product->id,
                'color_tag' => $img['color_tag'] ?? 'Default',
                'image_url' => $resolvedUrl,
                'sort_order' => $idx + 1,
                'is_primary' => $hasPrimary ? (bool) ($img['is_primary'] ?? false) : $idx === 0,
            ]);
        }
    }

    private function syncVariants(Product $product, array $variantRows, string $brandName): void
    {
        $keepIds = [];
        $brandPrefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $brandName) ?: 'SNK', 0, 3));

        foreach ($variantRows as $row) {
            $typeVariant = trim((string) ($row['type_variant'] ?? 'Standard Fit')) ?: 'Standard Fit';
            $color = trim((string) ($row['color'] ?? 'Default')) ?: 'Default';
            $size = (string) $row['size'];
            $colorGroup = $row['color_group'] ?? $this->guessColorGroup($color);
            $colorHex = $row['color_hex'] ?? '#EAE5DC';
            $priceAdj = (int) ($row['price_adjustment'] ?? 0);
            $stock = max(0, (int) ($row['stock'] ?? 0));

            $rawSku = trim((string) ($row['sku'] ?? ''));
            if ($rawSku === '') {
                $typeCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $typeVariant) ?: 'STD', 0, 3));
                $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $color) ?: 'CLR', 0, 3));
                $rawSku = sprintf('SNK-%s-%d-%s-%s-%s', $brandPrefix, $product->id, $typeCode, $colorCode, $size);
            }

            $existing = null;
            if (! empty($row['id']) && is_numeric($row['id'])) {
                $existing = ProductVariant::where('product_id', $product->id)
                    ->where('id', (int) $row['id'])
                    ->first();
            }
            if (! $existing) {
                $existing = ProductVariant::where('product_id', $product->id)
                    ->where('sku', $rawSku)
                    ->first();
            }

            // Ensure SKU uniqueness globally across products
            $sku = $rawSku;
            $conflictQuery = ProductVariant::where('sku', $sku);
            if ($existing) {
                $conflictQuery->where('id', '!=', $existing->id);
            }
            if ($conflictQuery->exists()) {
                $sku = $rawSku . '-' . strtoupper(Str::random(3));
            }

            if ($existing) {
                $existing->update([
                    'sku' => $sku,
                    'type_variant' => $typeVariant,
                    'color' => $color,
                    'color_group' => $colorGroup,
                    'color_hex' => $colorHex,
                    'size' => $size,
                    'price_adjustment' => $priceAdj,
                    'stock' => $stock,
                    'is_active' => true,
                ]);
                $keepIds[] = $existing->id;
            } else {
                $created = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $sku,
                    'type_variant' => $typeVariant,
                    'color' => $color,
                    'color_group' => $colorGroup,
                    'color_hex' => $colorHex,
                    'size' => $size,
                    'price_adjustment' => $priceAdj,
                    'stock' => $stock,
                    'is_active' => true,
                ]);
                $keepIds[] = $created->id;
            }
        }

        // Remove variants that were removed in modal (only delete ones for this product not in keepIds)
        ProductVariant::where('product_id', $product->id)
            ->when(! empty($keepIds), fn ($q) => $q->whereNotIn('id', $keepIds))
            ->delete();
    }

    private function guessColorGroup(string $color): string
    {
        $lower = strtolower($color);
        if (str_contains($lower, 'black') || str_contains($lower, 'obsidian') || str_contains($lower, 'grey') || str_contains($lower, 'charcoal')) {
            return 'Black';
        }
        if (str_contains($lower, 'cream') || str_contains($lower, 'oat') || str_contains($lower, 'sand') || str_contains($lower, 'parchment')) {
            return 'Cream';
        }
        if (str_contains($lower, 'sage') || str_contains($lower, 'olive') || str_contains($lower, 'green')) {
            return 'Olive';
        }
        if (str_contains($lower, 'blue') || str_contains($lower, 'navy') || str_contains($lower, 'slate')) {
            return 'Blue';
        }
        if (str_contains($lower, 'rose') || str_contains($lower, 'pink') || str_contains($lower, 'terracotta')) {
            return 'Rose';
        }
        if (str_contains($lower, 'red') || str_contains($lower, 'crimson')) {
            return 'Red';
        }

        return 'White';
    }

    private function formatAdminProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'brand_id' => $product->brand_id,
            'brand' => $product->brand?->name ?? 'Stepora',
            'category_id' => $product->category_id,
            'category' => $product->category?->name ?? 'Lifestyle',
            'gender' => $product->gender,
            'badge' => $product->badge,
            'price' => (int) $product->base_price,
            'base_price' => (int) $product->base_price,
            'sold_count' => (int) $product->sold_count,
            'is_active' => (bool) $product->is_active,
            'description' => $product->description,
            'materialInfo' => $product->material_info,
            'careGuide' => $product->care_guide,
            'gallery' => $product->images->sortBy('sort_order')->values()->map(fn ($img) => [
                'id' => $img->id,
                'image_url' => $img->image_url,
                'color_tag' => $img->color_tag ?: 'Default',
                'is_primary' => (bool) $img->is_primary,
            ])->all(),
            'variantMatrix' => $product->variants->values()->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'type_variant' => $v->type_variant,
                'color' => $v->color,
                'color_group' => $v->color_group,
                'color_hex' => $v->color_hex ?: '#EAE5DC',
                'size' => is_numeric($v->size) ? (int) $v->size : $v->size,
                'price_adjustment' => (int) $v->price_adjustment,
                'stock' => (int) $v->stock,
            ])->all(),
        ];
    }
}
