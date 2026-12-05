<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBannerController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->sortedBanners(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $leftImage = $this->imageStorage->resolveImageUrl(
            $validated['leftImage'] ?? ($validated['left_image_url'] ?? null),
            'banners'
        );
        $rightImage = $this->imageStorage->resolveImageUrl(
            $validated['rightImage'] ?? ($validated['image_url'] ?? null),
            'banners'
        );

        $nextOrder = (int) ($validated['sort_order'] ?? ((int) Banner::max('sort_order') + 1));

        $banner = Banner::create([
            'tag' => strtoupper(trim((string) ($validated['tag'] ?? 'NEW DROP'))),
            'title' => trim((string) ($validated['headline'] ?? ($validated['title'] ?? ''))),
            'subtitle' => $validated['callout'] ?? ($validated['subtitle'] ?? ''),
            'left_image_url' => $leftImage,
            'image_url' => $rightImage ?: $leftImage,
            'target_url' => trim((string) ($validated['targetUrl'] ?? ($validated['target_url'] ?? '/products'))) ?: '/products',
            'sort_order' => max(1, $nextOrder),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return response()->json([
            'message' => "Slide baru \"{$banner->title}\" ditambahkan ke Homepage.",
            'banner' => $this->formatBanner($banner),
            'data' => $this->sortedBanners(),
        ], 201);
    }

    public function update(Request $request, Banner $banner): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $leftRaw = $validated['leftImage'] ?? ($validated['left_image_url'] ?? null);
        $rightRaw = $validated['rightImage'] ?? ($validated['image_url'] ?? null);

        $leftImage = $leftRaw !== null
            ? ($this->imageStorage->resolveImageUrl($leftRaw, 'banners') ?? $banner->left_image_url)
            : $banner->left_image_url;

        $rightImage = $rightRaw !== null
            ? ($this->imageStorage->resolveImageUrl($rightRaw, 'banners') ?? $banner->image_url)
            : $banner->image_url;

        $banner->update([
            'tag' => strtoupper(trim((string) ($validated['tag'] ?? $banner->tag))),
            'title' => trim((string) ($validated['headline'] ?? ($validated['title'] ?? $banner->title))),
            'subtitle' => $validated['callout'] ?? ($validated['subtitle'] ?? $banner->subtitle),
            'left_image_url' => $leftImage,
            'image_url' => $rightImage,
            'target_url' => trim((string) ($validated['targetUrl'] ?? ($validated['target_url'] ?? $banner->target_url))) ?: '/products',
            'sort_order' => max(1, (int) ($validated['sort_order'] ?? $banner->sort_order)),
            'is_active' => array_key_exists('is_active', $validated)
                ? (bool) $validated['is_active']
                : $banner->is_active,
        ]);

        return response()->json([
            'message' => "Slide \"{$banner->title}\" diperbarui & disinkronkan ke Homepage.",
            'banner' => $this->formatBanner($banner->fresh()),
            'data' => $this->sortedBanners(),
        ]);
    }

    public function toggleActive(Banner $banner): JsonResponse
    {
        $banner->update([
            'is_active' => ! $banner->is_active,
        ]);

        $fresh = $banner->fresh();

        return response()->json([
            'message' => $fresh->is_active
                ? "Slide \"{$fresh->title}\" diaktifkan di Homepage."
                : "Slide \"{$fresh->title}\" disembunyikan dari Homepage.",
            'banner' => $this->formatBanner($fresh),
            'data' => $this->sortedBanners(),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'integer', 'exists:banners,id'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach (array_values($validated['order']) as $index => $bannerId) {
                Banner::where('id', (int) $bannerId)->update([
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return response()->json([
            'message' => 'Urutan slide hero banner diperbarui.',
            'data' => $this->sortedBanners(),
        ]);
    }

    public function destroy(Banner $banner): JsonResponse
    {
        $title = $banner->title;

        DB::transaction(function () use ($banner) {
            $banner->delete();

            Banner::orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->values()
                ->each(function (Banner $item, int $idx) {
                    if ((int) $item->sort_order !== $idx + 1) {
                        $item->update(['sort_order' => $idx + 1]);
                    }
                });
        });

        return response()->json([
            'message' => "Slide \"{$title}\" telah dihapus.",
            'data' => $this->sortedBanners(),
        ]);
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'tag' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:200'],
            'title' => ['nullable', 'string', 'max:200'],
            'callout' => ['nullable', 'string', 'max:300'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'leftImage' => ['nullable', 'string'],
            'left_image_url' => ['nullable', 'string'],
            'rightImage' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'targetUrl' => ['nullable', 'string', 'max:255'],
            'target_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (trim((string) ($validated['headline'] ?? ($validated['title'] ?? ''))) === '') {
            abort(422, 'Headline banner wajib diisi.');
        }

        return $validated;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function sortedBanners(): array
    {
        return Banner::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Banner $b) => $this->formatBanner($b))
            ->values()
            ->all();
    }

    private function formatBanner(Banner $b): array
    {
        return [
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
            'sort_order' => (int) $b->sort_order,
            'is_active' => (bool) $b->is_active,
        ];
    }
}
