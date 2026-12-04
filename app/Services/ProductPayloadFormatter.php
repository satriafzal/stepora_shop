<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductPayloadFormatter
{
    public const FIT_LABELS = [
        'too_small' => 'Too Small',
        'true_to_size' => 'True to Size',
        'too_large' => 'Too Large',
    ];

    public function formatSummary(Product $product): array
    {
        $activeVariants = $product->variants->where('is_active', true)->values();
        $images = $product->images->sortBy('sort_order')->values();
        $visibleReviews = $product->relationLoaded('visibleReviews')
            ? $product->visibleReviews
            : collect();

        $reviewsCount = $visibleReviews->count();
        $rating = $reviewsCount > 0
            ? round((float) $visibleReviews->avg('rating'), 1)
            : 4.8;

        $colorVariants = $this->buildColorVariants($activeVariants, $images);
        $typeVariants = $this->buildTypeVariants($activeVariants);
        $sizes = $this->buildAggregatedSizes($activeVariants);

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'brand_id' => $product->brand_id,
            'brand' => $product->brand?->name ?? 'Stepora',
            'category_id' => $product->category_id,
            'category' => $product->category?->name ?? 'Lifestyle',
            'gender' => $product->gender,
            'price' => (int) $product->base_price,
            'base_price' => (int) $product->base_price,
            'rating' => $rating,
            'reviewsCount' => $reviewsCount,
            'soldCount' => (int) $product->sold_count,
            'isNew' => (bool) $product->is_new,
            'badge' => $product->badge ?: ($product->is_new ? 'NEW' : 'POPULAR'),
            'createdAt' => $product->created_at?->toDateString(),
            'description' => $product->description,
            'materialInfo' => $product->material_info,
            'careGuide' => $product->care_guide,
            'typeVariants' => $typeVariants,
            'variants' => $colorVariants,
            'sizes' => $sizes,
            'skuMatrix' => $activeVariants->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'type_variant' => $v->type_variant,
                'color' => $v->color,
                'color_group' => $v->color_group,
                'color_hex' => $v->color_hex,
                'size' => is_numeric($v->size) ? (int) $v->size : $v->size,
                'price_adjustment' => (int) $v->price_adjustment,
                'stock' => (int) $v->stock,
            ])->values()->all(),
        ];
    }

    public function formatDetail(Product $product): array
    {
        $summary = $this->formatSummary($product);
        $visibleReviews = $product->relationLoaded('visibleReviews')
            ? $product->visibleReviews
            : collect();

        $totalReviews = $visibleReviews->count();
        if ($totalReviews > 0) {
            $tooSmall = (int) round(($visibleReviews->where('fit_feedback', 'too_small')->count() / $totalReviews) * 100);
            $trueToSize = (int) round(($visibleReviews->where('fit_feedback', 'true_to_size')->count() / $totalReviews) * 100);
            $tooLarge = max(0, 100 - $tooSmall - $trueToSize);
        } else {
            $tooSmall = 8;
            $trueToSize = 86;
            $tooLarge = 6;
        }

        $reviews = $visibleReviews->map(function ($review) {
            $snapshot = $review->orderItem?->variant_snapshot ?? [];
            $sizePart = ! empty($snapshot['size']) ? 'EU ' . $snapshot['size'] : null;
            $typePart = $snapshot['type'] ?? $snapshot['color'] ?? null;
            $variantBought = collect([$sizePart, $typePart])->filter()->implode(' • ') ?: 'Verified Purchase';

            return [
                'id' => $review->id,
                'author' => $review->user?->name ?? 'Verified Buyer',
                'date' => $review->created_at?->format('d M Y') ?? '',
                'rating' => (int) $review->rating,
                'fitFeedback' => $review->fit_feedback,
                'fitLabel' => self::FIT_LABELS[$review->fit_feedback] ?? 'True to Size',
                'variantBought' => $variantBought,
                'comment' => $review->comment,
                'photo_url' => $review->photo_url,
            ];
        })->values()->all();

        return [
            ...$summary,
            'fitSummary' => [
                'tooSmall' => $tooSmall,
                'trueToSize' => $trueToSize,
                'tooLarge' => $tooLarge,
            ],
            'reviews' => $reviews,
        ];
    }

    private function buildColorVariants(Collection $variants, Collection $images): array
    {
        $fallbackImage = $images->firstWhere('is_primary', true)?->image_url
            ?? $images->first()?->image_url
            ?? 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80';

        $grouped = $variants->groupBy('color');
        $result = [];

        foreach ($grouped as $color => $groupVariants) {
            $first = $groupVariants->first();
            $colorPhotos = $images
                ->filter(fn ($img) => strcasecmp((string) $img->color_tag, (string) $color) === 0)
                ->pluck('image_url')
                ->values()
                ->all();

            if (empty($colorPhotos)) {
                $colorPhotos = [$fallbackImage];
            }

            $result[] = [
                'color' => $color,
                'colorGroup' => $first->color_group ?: 'White',
                'hex' => $first->color_hex ?: '#EAE5DC',
                'image' => $colorPhotos[0],
                'gallery' => $colorPhotos,
            ];
        }

        if (empty($result)) {
            $result[] = [
                'color' => 'Default',
                'colorGroup' => 'White',
                'hex' => '#EAE5DC',
                'image' => $fallbackImage,
                'gallery' => [$fallbackImage],
            ];
        }

        return $result;
    }

    private function buildTypeVariants(Collection $variants): array
    {
        $types = [];
        foreach ($variants as $v) {
            $label = $v->type_variant ?: 'Standard Fit';
            if (! isset($types[$label])) {
                $types[$label] = [
                    'id' => strtolower(preg_replace('/[^a-z0-9]+/i', '_', $label)),
                    'label' => $label,
                    'priceAdjustment' => (int) $v->price_adjustment,
                ];
            }
        }

        if (empty($types)) {
            $types['Standard Fit'] = [
                'id' => 'standard_fit',
                'label' => 'Standard Fit',
                'priceAdjustment' => 0,
            ];
        }

        return array_values($types);
    }

    private function buildAggregatedSizes(Collection $variants): array
    {
        $grouped = $variants->groupBy('size');
        $sizes = [];

        foreach ($grouped as $sizeKey => $sizeVariants) {
            $eu = is_numeric($sizeKey) ? (int) $sizeKey : $sizeKey;
            $sizes[] = [
                'eu' => $eu,
                'stock' => (int) $sizeVariants->max('stock'),
                'totalStock' => (int) $sizeVariants->sum('stock'),
            ];
        }

        usort($sizes, fn ($a, $b) => (int) $a['eu'] <=> (int) $b['eu']);

        return $sizes;
    }
}
