<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogWishlistCartApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_catalog_endpoints_return_seeded_data(): void
    {
        $this->getJson('/api/banners')
            ->assertOk()
            ->assertJsonCount(4, 'data');

        $this->getJson('/api/brands')
            ->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'products_count']]]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(6, 'data');

        $this->getJson('/api/products?limit=9')
            ->assertOk()
            ->assertJsonCount(9, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonPath('meta.last_page', 2);
    }

    public function test_products_filtering_respects_brand_search_price_and_ready_stock_size(): void
    {
        // Filter by brand Nike
        $this->getJson('/api/products?brand=Nike')
            ->assertOk()
            ->assertJsonPath('meta.total', 2);

        // Filter by search text
        $this->getJson('/api/products?q=Pegasus')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.slug', 'nike-air-zoom-pegasus-41');

        // Filter by price range
        $this->getJson('/api/products?minPrice=3000000')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.slug', 'new-balance-990v6-made');

        // Size EU 40 on Canvas Cruiser has stock = 0, so filtering Stepora + size 40 should NOT include Canvas Cruiser
        $res = $this->getJson('/api/products?brand=Stepora&size=40')->assertOk();
        $slugs = collect($res->json('data'))->pluck('slug')->all();
        $this->assertNotContains('stepora-canvas-cruiser-slip-on', $slugs);
        $this->assertContains('stepora-aero-cruiser-slip-on', $slugs);
    }

    public function test_product_detail_returns_only_visible_reviews_and_related_items(): void
    {
        // Aero Cruiser has 1 hidden spam review -> should return 0 visible reviews
        $this->getJson('/api/products/stepora-aero-cruiser-slip-on')
            ->assertOk()
            ->assertJsonCount(0, 'product.reviews')
            ->assertJsonCount(4, 'related');

        // Pegasus 41 has 1 visible verified review with photo
        $this->getJson('/api/products/nike-air-zoom-pegasus-41')
            ->assertOk()
            ->assertJsonCount(1, 'product.reviews')
            ->assertJsonPath('product.reviews.0.rating', 5);

        $this->getJson('/api/products/non-existent-slug')
            ->assertNotFound();
    }

    public function test_authenticated_user_can_manage_wishlist_and_filter_wishlist_collection(): void
    {
        $user = User::where('email', 'dimas@stepora.id')->firstOrFail();
        $token = $user->createToken('test')->plainTextToken;
        $product = Product::where('slug', 'nike-air-zoom-pegasus-41')->firstOrFail();

        $this->withToken($token)
            ->postJson('/api/wishlist', ['product_id' => $product->id])
            ->assertCreated()
            ->assertJsonPath('wishlisted', true);

        $this->withToken($token)
            ->getJson('/api/wishlist')
            ->assertOk()
            ->assertJsonPath('product_ids.0', $product->id);

        $this->withToken($token)
            ->getJson('/api/products?collection=wishlist')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.id', $product->id);

        $this->withToken($token)
            ->deleteJson("/api/wishlist/{$product->id}")
            ->assertOk()
            ->assertJsonPath('wishlisted', false);

        $this->withToken($token)
            ->getJson('/api/wishlist')
            ->assertOk()
            ->assertJsonCount(0, 'product_ids');
    }

    public function test_cart_crud_enforces_variant_stock_limits_and_ownership(): void
    {
        $owner = User::where('email', 'raka@stepora.id')->firstOrFail();
        $stranger = User::where('email', 'nadia@stepora.id')->firstOrFail();
        $ownerToken = $owner->createToken('test')->plainTextToken;
        $strangerToken = $stranger->createToken('test')->plainTextToken;

        // Variant with stock = 2
        $limitedVariant = ProductVariant::where('stock', 2)->firstOrFail();
        // Variant with stock = 0
        $outOfStockVariant = ProductVariant::where('stock', 0)->firstOrFail();

        // Out of stock variant rejected
        $this->withToken($ownerToken)
            ->postJson('/api/cart', [
                'product_variant_id' => $outOfStockVariant->id,
                'quantity' => 1,
            ])
            ->assertUnprocessable();

        // Add 1 unit succeeds
        $addRes = $this->withToken($ownerToken)
            ->postJson('/api/cart', [
                'product_variant_id' => $limitedVariant->id,
                'quantity' => 1,
            ])
            ->assertCreated()
            ->assertJsonPath('total_count', 1);

        $cartItemId = $addRes->json('cart_item_id');

        // Adding 1 more merges quantity to 2 (at max stock)
        $this->withToken($ownerToken)
            ->postJson('/api/cart', [
                'product_variant_id' => $limitedVariant->id,
                'quantity' => 1,
            ])
            ->assertCreated()
            ->assertJsonPath('total_count', 2);

        // Adding 1 more exceeds stock (3 > 2) -> rejected 422
        $this->withToken($ownerToken)
            ->postJson('/api/cart', [
                'product_variant_id' => $limitedVariant->id,
                'quantity' => 1,
            ])
            ->assertUnprocessable();

        // Updating quantity above stock -> rejected 422
        $this->withToken($ownerToken)
            ->patchJson("/api/cart/{$cartItemId}", ['quantity' => 5])
            ->assertUnprocessable();

        // Stranger cannot touch owner's cart item
        $this->app->make('auth')->forgetGuards();
        $this->withToken($strangerToken)
            ->deleteJson("/api/cart/{$cartItemId}")
            ->assertForbidden();

        // Owner updates quantity to 1 and then deletes
        $this->app->make('auth')->forgetGuards();
        $this->withToken($ownerToken)
            ->patchJson("/api/cart/{$cartItemId}", ['quantity' => 1])
            ->assertOk()
            ->assertJsonPath('total_count', 1);

        $this->withToken($ownerToken)
            ->deleteJson("/api/cart/{$cartItemId}")
            ->assertOk()
            ->assertJsonPath('total_count', 0);
    }
}
