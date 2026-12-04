<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductPayloadFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(
        private readonly ProductPayloadFormatter $formatter
    ) {}

    public function banners(): JsonResponse
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Banner $b) => [
                'id' => $b->id,
                'tag' => $b->tag,
                'title' => $b->title,
                'headline' => $b->title,
                'subtitle' => $b->subtitle,
                'callout' => $b->subtitle,
                'left_image_url' => $b->left_image_url,
                'leftImage' => $b->left_image_url,
                'image_url' => $b->image_url,
                'rightImage' => $b->image_url,
                'target_url' => $b->target_url ?: '/products',
                'targetUrl' => $b->target_url ?: '/products',
                'sort_order' => $b->sort_order,
                'is_active' => $b->is_active,
            ]);

        return response()->json(['data' => $banners]);
    }

    public function brands(): JsonResponse
    {
        $brands = Brand::withCount([
            'products' => fn ($q) => $q->where('is_active', true),
        ])
            ->orderBy('id')
            ->get();

        return response()->json(['data' => $brands]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::withCount([
            'products' => fn ($q) => $q->where('is_active', true),
        ])
            ->orderBy('id')
            ->get();

        return response()->json(['data' => $categories]);
    }

    public function products(Request $request): JsonResponse
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with(['brand', 'category', 'variants', 'images', 'visibleReviews']);

        // Text search
        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        // Gender
        $gender = $request->query('gender');
        if (in_array($gender, ['men', 'women', 'unisex'], true)) {
            $query->where('gender', $gender);
        }

        // Collection shortcuts
        $collection = $request->query('collection');
        if ($collection === 'new') {
            $query->where('is_new', true);
        } elseif ($collection === 'wishlist') {
            $user = $request->user('sanctum');
            if ($user) {
                $wishlistIds = $user->wishlists()->pluck('product_id');
                $query->whereIn('id', $wishlistIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Brand filter (comma-separated or array)
        $brands = $this->parseListParam($request->query('brand'));
        if (! empty($brands)) {
            $lowerBrands = array_map('strtolower', $brands);
            $query->whereHas('brand', function ($b) use ($lowerBrands) {
                $b->whereIn(\DB::raw('LOWER(name)'), $lowerBrands)
                    ->orWhereIn(\DB::raw('LOWER(slug)'), $lowerBrands);
            });
        }

        // Category filter
        $categories = $this->parseListParam($request->query('category'));
        if (! empty($categories)) {
            $lowerCats = array_map('strtolower', $categories);
            $query->whereHas('category', function ($c) use ($lowerCats) {
                $c->whereIn(\DB::raw('LOWER(name)'), $lowerCats)
                    ->orWhereIn(\DB::raw('LOWER(slug)'), $lowerCats);
            });
        }

        // Color group / color name filter
        $colors = $this->parseListParam($request->query('color'));
        if (! empty($colors)) {
            $lowerColors = array_map('strtolower', $colors);
            $query->whereHas('variants', function ($v) use ($lowerColors) {
                $v->where('is_active', true)
                    ->where(function ($inner) use ($lowerColors) {
                        $inner->whereIn(\DB::raw('LOWER(color_group)'), $lowerColors)
                            ->orWhereIn(\DB::raw('LOWER(color)'), $lowerColors);
                    });
            });
        }

        // EU Size filter (STRICTLY stock > 0 per PRD)
        $sizes = $this->parseListParam($request->query('size'));
        if (! empty($sizes)) {
            $query->whereHas('variants', function ($v) use ($sizes) {
                $v->where('is_active', true)
                    ->whereIn('size', $sizes)
                    ->where('stock', '>', 0);
            });
        }

        // Price range filter
        if ($request->filled('minPrice') && is_numeric($request->query('minPrice'))) {
            $query->where('base_price', '>=', (int) $request->query('minPrice'));
        }
        if ($request->filled('maxPrice') && is_numeric($request->query('maxPrice')) && (int) $request->query('maxPrice') > 0) {
            $query->where('base_price', '<=', (int) $request->query('maxPrice'));
        }

        // Sorting
        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'best_selling' => $query->orderBy('sold_count', 'desc'),
            'rating_desc' => $query->withAvg('visibleReviews', 'rating')
                ->orderByDesc('visible_reviews_avg_rating')
                ->orderByDesc('sold_count'),
            default => $query->orderByDesc('is_new')->orderByDesc('id'),
        };

        $limit = min(50, max(1, (int) $request->query('limit', 9)));
        $paginated = $query->paginate($limit);

        $data = $paginated->getCollection()
            ->map(fn (Product $product) => $this->formatter->formatSummary($product))
            ->values();

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['brand', 'category', 'variants', 'images', 'visibleReviews.user', 'visibleReviews.orderItem'])
            ->first();

        if (! $product) {
            return response()->json([
                'message' => 'Produk sneakers tidak ditemukan.',
            ], 404);
        }

        $related = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'category', 'variants', 'images', 'visibleReviews'])
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 WHEN brand_id = ? THEN 1 ELSE 2 END', [
                $product->category_id,
                $product->brand_id,
            ])
            ->orderByDesc('sold_count')
            ->limit(4)
            ->get()
            ->map(fn (Product $rel) => $this->formatter->formatSummary($rel))
            ->values();

        return response()->json([
            'product' => $this->formatter->formatDetail($product),
            'related' => $related,
        ]);
    }

    /**
     * @return list<string>
     */
    private function parseListParam(mixed $param): array
    {
        if (is_array($param)) {
            return array_values(array_filter(array_map('trim', $param)));
        }

        if (is_string($param) && trim($param) !== '') {
            return array_values(array_filter(array_map('trim', explode(',', $param))));
        }

        return [];
    }
}
