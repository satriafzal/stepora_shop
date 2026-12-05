<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogAndDashboardApiTest extends TestCase
{
    use RefreshDatabase;

    private string $tinyPngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function adminToken(): string
    {
        $admin = User::where('email', 'admin@stepora.id')->firstOrFail();

        return $admin->createToken('admin-test')->plainTextToken;
    }

    private function customerToken(): string
    {
        $customer = User::where('email', 'raka@stepora.id')->firstOrFail();

        return $customer->createToken('customer-test')->plainTextToken;
    }

    public function test_non_admin_is_blocked_from_admin_dashboard_products_brands_and_categories(): void
    {
        $token = $this->customerToken();

        $this->withToken($token)->getJson('/api/admin/dashboard')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/products')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/brands')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/categories')->assertForbidden();
    }

    public function test_admin_dashboard_returns_live_kpis_charts_low_stock_and_quick_restock_updates_sqlite(): void
    {
        $token = $this->adminToken();

        $variant = ProductVariant::whereHas('product', fn ($q) => $q->where('is_active', true))->orderBy('id')->firstOrFail();
        $variant->update(['stock' => 0, 'is_active' => true]);

        $response = $this->withToken($token)
            ->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'kpis' => [
                    'monthly_revenue',
                    'today_revenue',
                    'total_orders',
                    'today_orders',
                    'completed_orders',
                    'processing_orders',
                    'pending_payment_orders',
                    'total_customers',
                    'new_customers_week',
                ],
                'charts' => ['7d', '30d', '12m'],
                'low_stock',
                'top_products',
                'recent_orders',
            ])
            ->assertJsonCount(7, 'charts.7d')
            ->assertJsonCount(4, 'charts.30d')
            ->assertJsonCount(12, 'charts.12m');

        $lowStockIds = collect($response->json('low_stock'))->pluck('id')->all();
        $this->assertContains($variant->id, $lowStockIds);

        // Quick restock +6 -> stock becomes 6 (> 5 so it leaves low_stock)
        $this->withToken($token)
            ->patchJson("/api/admin/variants/{$variant->id}/restock", ['amount' => 6])
            ->assertOk()
            ->assertJsonPath('variant.stock', 6);

        $this->assertSame(6, (int) $variant->fresh()->stock);

        $afterResponse = $this->withToken($token)->getJson('/api/admin/dashboard')->assertOk();
        $afterLowStockIds = collect($afterResponse->json('low_stock'))->pluck('id')->all();
        $this->assertNotContains($variant->id, $afterLowStockIds);
    }

    public function test_admin_brands_and_categories_crud_and_relational_delete_protection(): void
    {
        Storage::fake('public');
        $token = $this->adminToken();

        // Linked brand & category cannot be deleted (422)
        $linkedBrand = Brand::whereHas('products')->firstOrFail();
        $linkedCategory = Category::whereHas('products')->firstOrFail();

        $this->withToken($token)
            ->deleteJson("/api/admin/brands/{$linkedBrand->id}")
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'linked_products']);

        $this->withToken($token)
            ->deleteJson("/api/admin/categories/{$linkedCategory->id}")
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'linked_products']);

        // Create Brand with base64 logo
        $createBrandRes = $this->withToken($token)
            ->postJson('/api/admin/brands', [
                'name' => 'Kanky Lab',
                'origin' => 'Bandung, Indonesia',
                'logo_url' => $this->tinyPngBase64,
                'description' => 'Sneakers lokal kualitas ekspor.',
            ])
            ->assertCreated()
            ->assertJsonPath('brand.name', 'Kanky Lab')
            ->assertJsonPath('brand.slug', 'kanky-lab');

        $brandId = $createBrandRes->json('brand.id');
        $logoUrl = $createBrandRes->json('brand.logo_url');
        $this->assertStringStartsWith('/storage/brands/', $logoUrl);
        Storage::disk('public')->assertExists(ltrim(str_replace('/storage/', '', $logoUrl), '/'));

        // Update Brand
        $this->withToken($token)
            ->putJson("/api/admin/brands/{$brandId}", [
                'name' => 'Kanky Official',
                'slug' => 'kanky-official',
                'origin' => 'Bandung',
                'logo_url' => $logoUrl,
                'description' => 'Updated desc',
            ])
            ->assertOk()
            ->assertJsonPath('brand.name', 'Kanky Official');

        // Delete unlinked Brand
        $this->withToken($token)
            ->deleteJson("/api/admin/brands/{$brandId}")
            ->assertOk();
        $this->assertDatabaseMissing('brands', ['id' => $brandId]);

        // Create, Update, Delete Category
        $createCatRes = $this->withToken($token)
            ->postJson('/api/admin/categories', [
                'name' => 'Trail Running',
                'description' => 'Sepatu trail grip kuat.',
            ])
            ->assertCreated()
            ->assertJsonPath('category.slug', 'trail-running');

        $catId = $createCatRes->json('category.id');

        $this->withToken($token)
            ->putJson("/api/admin/categories/{$catId}", [
                'name' => 'Trail & Outdoor',
                'slug' => 'trail-outdoor',
                'description' => 'Updated trail category',
            ])
            ->assertOk()
            ->assertJsonPath('category.name', 'Trail & Outdoor');

        $this->withToken($token)
            ->deleteJson("/api/admin/categories/{$catId}")
            ->assertOk();
        $this->assertDatabaseMissing('categories', ['id' => $catId]);
    }

    public function test_admin_product_crud_gallery_upload_sku_matrix_archive_and_storefront_sync(): void
    {
        Storage::fake('public');
        $token = $this->adminToken();

        $brand = Brand::firstOrFail();
        $category = Category::firstOrFail();

        // Create product with base64 image + 2 SKU variants
        $createRes = $this->withToken($token)
            ->postJson('/api/admin/products', [
                'name' => 'Stepora Cloud Stride Pro',
                'slug' => 'stepora-cloud-stride-pro',
                'brand' => $brand->name,
                'category' => $category->name,
                'gender' => 'unisex',
                'price' => 1750000,
                'is_active' => true,
                'description' => 'Sneakers ringan untuk mobilitas harian.',
                'materialInfo' => 'Engineered Knit & Bio-EVA',
                'gallery' => [
                    [
                        'image_url' => $this->tinyPngBase64,
                        'color_tag' => 'Warm White',
                        'is_primary' => true,
                    ],
                ],
                'variantMatrix' => [
                    [
                        'sku' => 'SNK-TEST-STRIDE-41',
                        'type_variant' => 'Standard Fit',
                        'color' => 'Warm White',
                        'color_hex' => '#EAE5DC',
                        'size' => 41,
                        'price_adjustment' => 0,
                        'stock' => 12,
                    ],
                    [
                        'sku' => 'SNK-TEST-STRIDE-42',
                        'type_variant' => 'Wide Fit',
                        'color' => 'Warm White',
                        'color_hex' => '#EAE5DC',
                        'size' => 42,
                        'price_adjustment' => 50000,
                        'stock' => 4,
                    ],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('product.slug', 'stepora-cloud-stride-pro')
            ->assertJsonCount(1, 'product.gallery')
            ->assertJsonCount(2, 'product.variantMatrix');

        $productId = $createRes->json('product.id');
        $savedImageUrl = $createRes->json('product.gallery.0.image_url');
        $firstVariantId = $createRes->json('product.variantMatrix.0.id');

        $this->assertStringStartsWith('/storage/products/', $savedImageUrl);
        Storage::disk('public')->assertExists(ltrim(str_replace('/storage/', '', $savedImageUrl), '/'));

        // Immediately visible in Storefront Catalog API
        $this->getJson('/api/products/stepora-cloud-stride-pro')
            ->assertOk()
            ->assertJsonPath('product.name', 'Stepora Cloud Stride Pro');

        // Update product: change price, update 1 variant stock, drop 2nd variant, add 3rd variant
        $this->withToken($token)
            ->putJson("/api/admin/products/{$productId}", [
                'name' => 'Stepora Cloud Stride V2',
                'slug' => 'stepora-cloud-stride-pro',
                'brand' => $brand->name,
                'category' => $category->name,
                'gender' => 'men',
                'price' => 1850000,
                'is_active' => true,
                'gallery' => [
                    [
                        'image_url' => $savedImageUrl,
                        'color_tag' => 'Warm White',
                        'is_primary' => true,
                    ],
                ],
                'variantMatrix' => [
                    [
                        'id' => $firstVariantId,
                        'sku' => 'SNK-TEST-STRIDE-41',
                        'type_variant' => 'Standard Fit',
                        'color' => 'Warm White',
                        'color_hex' => '#EAE5DC',
                        'size' => 41,
                        'price_adjustment' => 0,
                        'stock' => 20,
                    ],
                    [
                        'sku' => 'SNK-TEST-STRIDE-43',
                        'type_variant' => 'Standard Fit',
                        'color' => 'Obsidian Black',
                        'color_hex' => '#1A1A1A',
                        'size' => 43,
                        'price_adjustment' => 0,
                        'stock' => 8,
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('product.name', 'Stepora Cloud Stride V2')
            ->assertJsonPath('product.price', 1850000)
            ->assertJsonCount(2, 'product.variantMatrix');

        $this->assertDatabaseHas('product_variants', [
            'id' => $firstVariantId,
            'stock' => 20,
        ]);
        $this->assertDatabaseMissing('product_variants', [
            'sku' => 'SNK-TEST-STRIDE-42',
        ]);
        $this->assertDatabaseHas('product_variants', [
            'sku' => 'SNK-TEST-STRIDE-43',
            'stock' => 8,
        ]);

        // Archive product -> hidden from Storefront
        $this->withToken($token)
            ->patchJson("/api/admin/products/{$productId}/toggle-active")
            ->assertOk()
            ->assertJsonPath('product.is_active', false);

        $this->getJson('/api/products/stepora-cloud-stride-pro')->assertNotFound();

        // Delete product
        $this->withToken($token)
            ->deleteJson("/api/admin/products/{$productId}")
            ->assertOk();

        $this->assertDatabaseMissing('products', ['id' => $productId]);
        $this->assertSame(0, ProductVariant::where('product_id', $productId)->count());
    }
}
