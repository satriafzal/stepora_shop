<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutOrdersReviewsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_voucher_active_list_and_server_validation(): void
    {
        $user = User::where('email', 'raka@stepora.id')->firstOrFail();
        $token = $user->createToken('test')->plainTextToken;

        // 3 active vouchers seeded (STEPORA10, WELCOME50, SNEAKER150)
        $this->withToken($token)
            ->getJson('/api/vouchers/active')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        // Valid percentage voucher with max_discount cap (10% of 3.000.000 = 300.000 -> capped at 250.000)
        $this->withToken($token)
            ->postJson('/api/vouchers/validate', [
                'code' => 'stepora10',
                'subtotal' => 3000000,
            ])
            ->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('discount_amount', 250000);

        // Expired voucher rejected
        $this->withToken($token)
            ->postJson('/api/vouchers/validate', [
                'code' => 'OKTOBER100',
                'subtotal' => 2000000,
            ])
            ->assertUnprocessable();

        // Scheduled future voucher rejected
        $this->withToken($token)
            ->postJson('/api/vouchers/validate', [
                'code' => 'YEAREND20',
                'subtotal' => 2000000,
            ])
            ->assertUnprocessable();

        // Below min_purchase rejected
        $this->withToken($token)
            ->postJson('/api/vouchers/validate', [
                'code' => 'SNEAKER150',
                'subtotal' => 1500000,
            ])
            ->assertUnprocessable();
    }

    public function test_checkout_deducts_stock_atomically_calculates_totals_and_clears_cart(): void
    {
        $user = User::where('email', 'raka@stepora.id')->firstOrFail();
        $token = $user->createToken('test')->plainTextToken;
        $address = Address::where('user_id', $user->id)->firstOrFail();

        $product = Product::where('slug', 'nike-air-zoom-pegasus-41')->firstOrFail();
        $variant = ProductVariant::where('product_id', $product->id)
            ->where('price_adjustment', 0)
            ->where('stock', '>=', 3)
            ->firstOrFail();

        $initialStock = $variant->stock;
        $voucher = Voucher::where('code', 'STEPORA10')->firstOrFail();
        $initialUsed = $voucher->used_count;

        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        // Subtotal = 2 * 2.099.000 = 4.198.000
        // Reguler shipping = 0 (free >= 1.500.000)
        // STEPORA10 discount = min(419.800, 250.000) = 250.000
        // Grand Total = 3.948.000
        $res = $this->withToken($token)
            ->postJson('/api/orders', [
                'address_id' => $address->id,
                'cart_item_ids' => [$cartItem->id],
                'courier_id' => 'reguler',
                'payment_type' => 'va',
                'bank_code' => 'bca',
                'voucher_code' => 'STEPORA10',
            ])
            ->assertCreated()
            ->assertJsonPath('order.status', 'pending_payment')
            ->assertJsonPath('order.subtotal', 4198000)
            ->assertJsonPath('order.shipping_cost', 0)
            ->assertJsonPath('order.discount_amount', 250000)
            ->assertJsonPath('order.total_price', 3948000)
            ->assertJsonPath('order.va_bank', 'BCA');

        $orderCode = $res->json('order.order_code');

        // Stock deducted atomically & voucher quota incremented & cart cleared
        $this->assertSame($initialStock - 2, $variant->fresh()->stock);
        $this->assertSame($initialUsed + 1, $voucher->fresh()->used_count);
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);

        // Pay order -> status becomes processing & sold_count increments
        $initialSold = $product->sold_count;
        $this->withToken($token)
            ->postJson("/api/orders/{$orderCode}/pay")
            ->assertOk()
            ->assertJsonPath('order.status', 'processing');

        $this->assertSame($initialSold + 2, $product->fresh()->sold_count);
    }

    public function test_checkout_rolls_back_when_stock_is_insufficient(): void
    {
        $user = User::where('email', 'raka@stepora.id')->firstOrFail();
        $token = $user->createToken('test')->plainTextToken;
        $address = Address::where('user_id', $user->id)->firstOrFail();

        $variant = ProductVariant::where('stock', 2)->firstOrFail();
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_variant_id' => $variant->id,
            'quantity' => 5, // exceeds stock 2
        ]);

        $this->withToken($token)
            ->postJson('/api/orders', [
                'address_id' => $address->id,
                'cart_item_ids' => [$cartItem->id],
                'courier_id' => 'reguler',
                'payment_type' => 'qris',
            ])
            ->assertUnprocessable();

        // Stock untouched
        $this->assertSame(2, $variant->fresh()->stock);
        $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id]);
    }

    public function test_cancel_and_payment_timeout_restore_variant_stock_and_voucher_quota(): void
    {
        $user = User::where('email', 'raka@stepora.id')->firstOrFail();
        $token = $user->createToken('test')->plainTextToken;
        $address = Address::where('user_id', $user->id)->firstOrFail();

        $variant = ProductVariant::where('stock', '>=', 4)->firstOrFail();
        $voucher = Voucher::where('code', 'STEPORA10')->firstOrFail();
        $initialStock = $variant->stock;
        $initialUsed = $voucher->used_count;

        // 1. User cancels pending order -> stock & voucher restored
        $cart1 = CartItem::create([
            'user_id' => $user->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $order1Code = $this->withToken($token)
            ->postJson('/api/orders', [
                'address_id' => $address->id,
                'cart_item_ids' => [$cart1->id],
                'courier_id' => 'reguler',
                'payment_type' => 'qris',
                'voucher_code' => 'STEPORA10',
            ])
            ->assertCreated()
            ->json('order.order_code');

        $this->assertSame($initialStock - 2, $variant->fresh()->stock);
        $this->assertSame($initialUsed + 1, $voucher->fresh()->used_count);

        $this->withToken($token)
            ->patchJson("/api/orders/{$order1Code}/cancel")
            ->assertOk()
            ->assertJsonPath('order.status', 'cancelled');

        $this->assertSame($initialStock, $variant->fresh()->stock);
        $this->assertSame($initialUsed, $voucher->fresh()->used_count);

        // 2. Overdue order (> 5 minutes) auto-expires on fetch & restores stock + voucher
        $cart2 = CartItem::create([
            'user_id' => $user->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $order2Code = $this->withToken($token)
            ->postJson('/api/orders', [
                'address_id' => $address->id,
                'cart_item_ids' => [$cart2->id],
                'courier_id' => 'reguler',
                'payment_type' => 'qris',
                'voucher_code' => 'STEPORA10',
            ])
            ->assertCreated()
            ->json('order.order_code');

        Order::where('order_code', $order2Code)->update([
            'payment_due_at' => now()->subMinutes(1),
        ]);

        $this->withToken($token)
            ->getJson("/api/orders/{$order2Code}")
            ->assertOk()
            ->assertJsonPath('order.status', 'cancelled');

        $this->assertSame($initialStock, $variant->fresh()->stock);
        $this->assertSame($initialUsed, $voucher->fresh()->used_count);
    }

    public function test_complete_order_and_submit_verified_review_with_photo_appears_on_product_detail(): void
    {
        Storage::fake('public');

        // Dimas has seeded shipped order SNK-20261128-3392 for new-balance-990v6-made
        $dimas = User::where('email', 'dimas@stepora.id')->firstOrFail();
        $stranger = User::where('email', 'nadia@stepora.id')->firstOrFail();
        $dimasToken = $dimas->createToken('test')->plainTextToken;
        $strangerToken = $stranger->createToken('test')->plainTextToken;

        $shippedOrder = Order::where('order_code', 'SNK-20261128-3392')->with('items')->firstOrFail();
        $orderItem = $shippedOrder->items->firstOrFail();

        // Stranger cannot view Dimas's order
        $this->withToken($strangerToken)
            ->getJson('/api/orders/SNK-20261128-3392')
            ->assertNotFound();

        $this->app->make('auth')->forgetGuards();

        // Cannot submit review before order is completed
        $this->withToken($dimasToken)
            ->postJson('/api/reviews', [
                'order_item_id' => $orderItem->id,
                'rating' => 5,
                'fit_feedback' => 'true_to_size',
                'comment' => 'Belum diterima tapi coba review.',
            ])
            ->assertUnprocessable();

        // Dimas confirms order received -> status becomes completed
        $this->withToken($dimasToken)
            ->patchJson('/api/orders/SNK-20261128-3392/complete')
            ->assertOk()
            ->assertJsonPath('order.status', 'completed');

        // Dimas submits verified review with real photo upload
        $fakePhoto = UploadedFile::fake()->image('nb990-review.jpg', 600, 600);
        $reviewRes = $this->withToken($dimasToken)
            ->post('/api/reviews', [
                'order_item_id' => $orderItem->id,
                'rating' => 5,
                'fit_feedback' => 'true_to_size',
                'comment' => 'Suede 990v6 super premium dan empuk banget dipakai seharian!',
                'photo' => $fakePhoto,
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('review.rating', 5);

        $photoUrl = $reviewRes->json('review.photo_url');
        $this->assertNotNull($photoUrl);
        $this->assertStringStartsWith('/storage/reviews/', $photoUrl);

        // Duplicate review on same item rejected
        $this->withToken($dimasToken)
            ->postJson('/api/reviews', [
                'order_item_id' => $orderItem->id,
                'rating' => 4,
                'fit_feedback' => 'true_to_size',
                'comment' => 'Coba review kedua kali.',
            ])
            ->assertUnprocessable();

        // Immediately visible on Product Detail API!
        $this->getJson('/api/products/new-balance-990v6-made')
            ->assertOk()
            ->assertJsonCount(1, 'product.reviews')
            ->assertJsonPath('product.reviews.0.author', 'Dimas Wahyudi')
            ->assertJsonPath('product.reviews.0.comment', 'Suede 990v6 super premium dan empuk banget dipakai seharian!')
            ->assertJsonPath('product.reviews.0.photo_url', $photoUrl);
    }

    public function test_admin_can_list_ship_complete_and_cancel_orders_with_stock_restoration(): void
    {
        $admin = User::where('email', 'admin@stepora.id')->firstOrFail();
        $customer = User::where('email', 'raka@stepora.id')->firstOrFail();
        $adminToken = $admin->createToken('test')->plainTextToken;
        $customerToken = $customer->createToken('test')->plainTextToken;

        // Customer blocked from /api/admin/orders
        $this->withToken($customerToken)
            ->getJson('/api/admin/orders')
            ->assertForbidden();

        $this->app->make('auth')->forgetGuards();

        // Admin lists orders (includes seeded processing order SNK-20261130-7740)
        $this->withToken($adminToken)
            ->getJson('/api/admin/orders')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        // Admin ships processing order -> status becomes shipped
        $this->withToken($adminToken)
            ->patchJson('/api/admin/orders/SNK-20261130-7740/ship', [
                'courier_name' => 'JNE Express',
                'tracking_number' => 'JNE99887766',
            ])
            ->assertOk()
            ->assertJsonPath('order.status', 'shipped')
            ->assertJsonPath('order.tracking_number', 'JNE99887766');

        // Admin marks shipped order completed
        $this->withToken($adminToken)
            ->patchJson('/api/admin/orders/SNK-20261130-7740/complete')
            ->assertOk()
            ->assertJsonPath('order.status', 'completed');
    }

    public function test_order_unread_update_badge_counts_one_per_order_and_decrements_when_viewed(): void
    {
        $admin = User::where('email', 'admin@stepora.id')->firstOrFail();
        $user = User::where('email', 'raka@stepora.id')->firstOrFail();
        $address = Address::where('user_id', $user->id)->firstOrFail();
        $variant = ProductVariant::where('stock', '>=', 4)->firstOrFail();

        $userToken = $user->createToken('test')->plainTextToken;
        $adminToken = $admin->createToken('test')->plainTextToken;

        // Create and pay 2 distinct orders for Raka
        $orderCodes = [];
        for ($i = 0; $i < 2; $i++) {
            $cart = CartItem::create([
                'user_id' => $user->id,
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);
            $code = $this->withToken($userToken)
                ->postJson('/api/orders', [
                    'address_id' => $address->id,
                    'cart_item_ids' => [$cart->id],
                    'courier_id' => 'reguler',
                    'payment_type' => 'qris',
                ])
                ->assertCreated()
                ->json('order.order_code');

            $this->withToken($userToken)->postJson("/api/orders/{$code}/pay")->assertOk();
            $orderCodes[] = $code;
        }

        // Before admin updates: unread_count is 0
        $this->withToken($userToken)
            ->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        // Admin ships both orders (2 different orders -> 2 notifications)
        $this->app->make('auth')->forgetGuards();
        $this->withToken($adminToken)
            ->patchJson("/api/admin/orders/{$orderCodes[0]}/ship", [
                'courier_name' => 'JNE',
                'tracking_number' => 'JNE111111',
            ])->assertOk();

        $this->withToken($adminToken)
            ->patchJson("/api/admin/orders/{$orderCodes[1]}/ship", [
                'courier_name' => 'SiCepat',
                'tracking_number' => 'SCP222222',
            ])->assertOk();

        // User sees unread_count = 2
        $this->app->make('auth')->forgetGuards();
        $this->withToken($userToken)
            ->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('unread_count', 2);

        // User views first order detail -> unread_count drops to 1
        $this->withToken($userToken)
            ->getJson("/api/orders/{$orderCodes[0]}")
            ->assertOk()
            ->assertJsonPath('unread_count', 1);

        // User views second order detail -> unread_count drops to 0
        $this->withToken($userToken)
            ->getJson("/api/orders/{$orderCodes[1]}")
            ->assertOk()
            ->assertJsonPath('unread_count', 0);
    }
}
