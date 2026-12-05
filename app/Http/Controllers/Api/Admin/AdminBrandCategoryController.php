<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Services\ImageStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBrandCategoryController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    // ---------------- BRANDS ----------------

    public function indexBrands(): JsonResponse
    {
        $brands = Brand::with(['products' => fn ($q) => $q->select('id', 'brand_id', 'name')])
            ->orderBy('id')
            ->get()
            ->map(fn (Brand $b) => [
                'id' => $b->id,
                'name' => $b->name,
                'slug' => $b->slug,
                'origin' => $b->origin,
                'logo_url' => $b->logo_url,
                'description' => $b->description,
                'products_count' => $b->products->count(),
                'linked_products' => $b->products->pluck('name')->values()->all(),
            ]);

        return response()->json(['data' => $brands]);
    }

    public function storeBrand(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:brands,slug'],
            'origin' => ['nullable', 'string', 'max:100'],
            'logo_url' => ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.unique' => 'Nama brand sudah terdaftar.',
            'slug.unique' => 'Slug brand sudah digunakan.',
        ]);

        $slug = trim((string) ($validated['slug'] ?? '')) ?: Str::slug($validated['name']);
        $logoUrl = $this->imageStorage->resolveImageUrl($validated['logo_url'] ?? null, 'brands');

        $brand = Brand::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'origin' => $validated['origin'] ?? null,
            'logo_url' => $logoUrl,
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'message' => "Brand \"{$brand->name}\" berhasil ditambahkan.",
            'brand' => [
                ...$brand->toArray(),
                'products_count' => 0,
                'linked_products' => [],
            ],
        ], 201);
    }

    public function updateBrand(Request $request, Brand $brand): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('brands', 'name')->ignore($brand->id)],
            'slug' => ['nullable', 'string', 'max:120', Rule::unique('brands', 'slug')->ignore($brand->id)],
            'origin' => ['nullable', 'string', 'max:100'],
            'logo_url' => ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.unique' => 'Nama brand sudah digunakan.',
            'slug.unique' => 'Slug brand sudah digunakan.',
        ]);

        $slug = trim((string) ($validated['slug'] ?? '')) ?: Str::slug($validated['name']);
        $logoUrl = array_key_exists('logo_url', $validated)
            ? $this->imageStorage->resolveImageUrl($validated['logo_url'], 'brands')
            : $brand->logo_url;

        $brand->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'origin' => $validated['origin'] ?? null,
            'logo_url' => $logoUrl,
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'message' => "Brand \"{$brand->name}\" berhasil diperbarui.",
            'brand' => $brand->fresh(),
        ]);
    }

    public function destroyBrand(Brand $brand): JsonResponse
    {
        $linkedCount = $brand->products()->count();
        if ($linkedCount > 0) {
            return response()->json([
                'message' => "Brand \"{$brand->name}\" tidak dapat dihapus karena masih digunakan oleh {$linkedCount} produk.",
                'linked_products' => $brand->products()->pluck('name')->values()->all(),
            ], 422);
        }

        $name = $brand->name;
        $brand->delete();

        return response()->json([
            'message' => "Brand \"{$name}\" berhasil dihapus.",
        ]);
    }

    // ---------------- CATEGORIES ----------------

    public function indexCategories(): JsonResponse
    {
        $categories = Category::with(['products' => fn ($q) => $q->select('id', 'category_id', 'name')])
            ->orderBy('id')
            ->get()
            ->map(fn (Category $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'products_count' => $c->products->count(),
                'linked_products' => $c->products->pluck('name')->values()->all(),
            ]);

        return response()->json(['data' => $categories]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.unique' => 'Nama kategori sudah terdaftar.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ]);

        $slug = trim((string) ($validated['slug'] ?? '')) ?: Str::slug($validated['name']);

        $category = Category::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'message' => "Kategori \"{$category->name}\" berhasil ditambahkan.",
            'category' => [
                ...$category->toArray(),
                'products_count' => 0,
                'linked_products' => [],
            ],
        ], 201);
    }

    public function updateCategory(Request $request, Category $category): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:120', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.unique' => 'Nama kategori sudah digunakan.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ]);

        $slug = trim((string) ($validated['slug'] ?? '')) ?: Str::slug($validated['name']);

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'message' => "Kategori \"{$category->name}\" berhasil diperbarui.",
            'category' => $category->fresh(),
        ]);
    }

    public function destroyCategory(Category $category): JsonResponse
    {
        $linkedCount = $category->products()->count();
        if ($linkedCount > 0) {
            return response()->json([
                'message' => "Kategori \"{$category->name}\" tidak dapat dihapus karena masih digunakan oleh {$linkedCount} produk.",
                'linked_products' => $category->products()->pluck('name')->values()->all(),
            ], 422);
        }

        $name = $category->name;
        $category->delete();

        return response()->json([
            'message' => "Kategori \"{$name}\" berhasil dihapus.",
        ]);
    }
}
