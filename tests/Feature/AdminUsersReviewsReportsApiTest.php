<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersReviewsReportsApiTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_non_admin_is_blocked_from_users_reviews_and_reports_endpoints(): void
    {
        $token = $this->customerToken();

        $this->withToken($token)->getJson('/api/admin/users')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/reviews')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/reports')->assertForbidden();
        $this->withToken($token)->get('/api/admin/reports/export')->assertForbidden();
    }

    public function test_admin_users_list_and_suspend_revokes_tokens_and_blocks_login_while_protecting_admin(): void
    {
        $admin = User::where('email', 'admin@stepora.id')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $customer = User::where('email', 'raka@stepora.id')->firstOrFail();
        $customerToken = $customer->createToken('customer-session')->plainTextToken;

        // List users with real stats & orders
        $this->withToken($adminToken)
            ->getJson('/api/admin/users')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'email', 'role', 'status', 'stats' => ['orderCount', 'completedCount', 'totalSpent'], 'orders'],
                ],
                'pending_orders_count',
            ]);

        // Admin account is protected from suspend (422)
        $this->withToken($adminToken)
            ->patchJson("/api/admin/users/{$admin->id}/toggle-status")
            ->assertUnprocessable();

        // Suspend customer -> revokes tokens & blocks login
        $this->withToken($adminToken)
            ->patchJson("/api/admin/users/{$customer->id}/toggle-status", [
                'reason' => 'Pesanan fiktif berulang.',
            ])
            ->assertOk()
            ->assertJsonPath('user.status', 'suspended')
            ->assertJsonPath('user.suspend_reason', 'Pesanan fiktif berulang.');

        $this->assertSame(0, $customer->tokens()->count());

        // Old token rejected (401)
        $this->app->make('auth')->forgetGuards();
        $this->withToken($customerToken)
            ->getJson('/api/profile')
            ->assertUnauthorized();

        // Login blocked (403)
        $this->postJson('/api/auth/login', [
            'email' => 'raka@stepora.id',
            'password' => 'password123',
        ])->assertForbidden();

        // Reactivate customer -> login works again
        $this->app->make('auth')->forgetGuards();
        $this->withToken($adminToken)
            ->patchJson("/api/admin/users/{$customer->id}/toggle-status")
            ->assertOk()
            ->assertJsonPath('user.status', 'active')
            ->assertJsonPath('user.suspend_reason', null);

        $this->app->make('auth')->forgetGuards();
        $this->postJson('/api/auth/login', [
            'email' => 'raka@stepora.id',
            'password' => 'password123',
        ])->assertOk();
    }

    public function test_admin_reviews_moderation_toggle_visibility_syncs_with_storefront_and_delete(): void
    {
        $adminToken = $this->adminToken();

        $this->withToken($adminToken)
            ->getJson('/api/admin/reviews')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'product_id', 'product_name', 'author_name', 'rating', 'is_visible']],
                'pending_orders_count',
            ]);

        $review = Review::where('is_visible', true)->with('product')->firstOrFail();
        $slug = $review->product->slug;

        // Visible review appears in storefront product detail
        $beforeIds = collect($this->getJson("/api/products/{$slug}")->assertOk()->json('product.reviews'))
            ->pluck('id')
            ->all();
        $this->assertContains($review->id, $beforeIds);

        // Hide review
        $this->withToken($adminToken)
            ->patchJson("/api/admin/reviews/{$review->id}/toggle-visibility", [
                'moderation_note' => 'Spam link terdeteksi',
            ])
            ->assertOk()
            ->assertJsonPath('review.is_visible', false)
            ->assertJsonPath('review.moderation_note', 'Spam link terdeteksi');

        // Hidden review disappears from storefront product detail
        $hiddenIds = collect($this->getJson("/api/products/{$slug}")->assertOk()->json('product.reviews'))
            ->pluck('id')
            ->all();
        $this->assertNotContains($review->id, $hiddenIds);

        // Show review again -> reappears
        $this->withToken($adminToken)
            ->patchJson("/api/admin/reviews/{$review->id}/toggle-visibility")
            ->assertOk()
            ->assertJsonPath('review.is_visible', true);

        $restoredIds = collect($this->getJson("/api/products/{$slug}")->assertOk()->json('product.reviews'))
            ->pluck('id')
            ->all();
        $this->assertContains($review->id, $restoredIds);

        // Delete review permanently
        $this->withToken($adminToken)
            ->deleteJson("/api/admin/reviews/{$review->id}")
            ->assertOk();

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_admin_reports_returns_completed_orders_filters_and_exports_valid_csv(): void
    {
        $adminToken = $this->adminToken();

        $completedCount = Order::where('status', 'completed')->count();
        $this->assertGreaterThan(0, $completedCount);

        $reportRes = $this->withToken($adminToken)
            ->getJson('/api/admin/reports')
            ->assertOk()
            ->assertJsonCount($completedCount, 'data')
            ->assertJsonStructure([
                'data' => [
                    ['order_code', 'date_iso', 'date_label', 'customer_name', 'brand', 'product_summary', 'items_qty', 'payment_method', 'total_price'],
                ],
                'summary' => ['count', 'items_qty', 'subtotal', 'discount', 'shipping', 'net_revenue'],
                'pending_orders_count',
            ]);

        $firstOrderCode = $reportRes->json('data.0.order_code');

        // Payment filter works
        $qrisCount = Order::where('status', 'completed')->where('payment_type', 'qris')->count();
        $this->withToken($adminToken)
            ->getJson('/api/admin/reports?payment=qris')
            ->assertOk()
            ->assertJsonCount($qrisCount, 'data');

        // Export CSV endpoint streams valid UTF-8 BOM CSV with header + completed order
        $csvRes = $this->withToken($adminToken)
            ->get('/api/admin/reports/export')
            ->assertOk();

        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $csvContent = $csvRes->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('Kode Order', $csvContent);
        $this->assertStringContainsString($firstOrderCode, $csvContent);
    }
}
