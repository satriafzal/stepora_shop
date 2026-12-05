<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVouchersAndBannersApiTest extends TestCase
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

    public function test_non_admin_is_blocked_from_vouchers_and_banners_admin_endpoints(): void
    {
        $token = $this->customerToken();

        $this->withToken($token)->getJson('/api/admin/vouchers')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/banners')->assertForbidden();
    }

    public function test_admin_voucher_crud_toggle_and_customer_checkout_sync(): void
    {
        $adminToken = $this->adminToken();
        $customerToken = $this->customerToken();

        // List seeded vouchers
        $this->withToken($adminToken)
            ->getJson('/api/admin/vouchers')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'code', 'discount_type', 'discount_value', 'quota', 'start_date', 'expired_at', 'is_active']]]);

        // Create new percentage voucher
        $createRes = $this->withToken($adminToken)
            ->postJson('/api/admin/vouchers', [
                'code' => 'flash25',
                'discount_type' => 'percentage',
                'discount_value' => 25,
                'max_discount' => 300000,
                'min_purchase' => 1000000,
                'quota' => 50,
                'start_date' => now()->subDay()->format('Y-m-d'),
                'expired_at' => now()->addDays(14)->format('Y-m-d'),
                'is_active' => true,
            ])
            ->assertCreated()
            ->assertJsonPath('voucher.code', 'FLASH25')
            ->assertJsonPath('voucher.discount_value', 25);

        $voucherId = $createRes->json('voucher.id');

        // Duplicate code rejected
        $this->withToken($adminToken)
            ->postJson('/api/admin/vouchers', [
                'code' => 'FLASH25',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'quota' => 10,
                'start_date' => now()->format('Y-m-d'),
                'expired_at' => now()->addDays(5)->format('Y-m-d'),
            ])
            ->assertUnprocessable();

        // Customer can immediately validate the newly created voucher
        $this->app->make('auth')->forgetGuards();
        $this->withToken($customerToken)
            ->postJson('/api/vouchers/validate', [
                'code' => 'FLASH25',
                'subtotal' => 2000000,
            ])
            ->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('discount_amount', 300000); // 25% of 2M = 500k -> capped at 300k

        // Admin updates voucher to fixed Rp 120.000
        $this->app->make('auth')->forgetGuards();
        $this->withToken($adminToken)
            ->putJson("/api/admin/vouchers/{$voucherId}", [
                'code' => 'FLASH120',
                'discount_type' => 'fixed',
                'discount_value' => 120000,
                'min_purchase' => 500000,
                'quota' => 60,
                'start_date' => now()->subDay()->format('Y-m-d'),
                'expired_at' => now()->addDays(20)->format('Y-m-d'),
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('voucher.code', 'FLASH120')
            ->assertJsonPath('voucher.max_discount', null);

        // Toggle inactive -> customer validation fails
        $this->withToken($adminToken)
            ->patchJson("/api/admin/vouchers/{$voucherId}/toggle-active")
            ->assertOk()
            ->assertJsonPath('voucher.is_active', false);

        $this->app->make('auth')->forgetGuards();
        $this->withToken($customerToken)
            ->postJson('/api/vouchers/validate', [
                'code' => 'FLASH120',
                'subtotal' => 2000000,
            ])
            ->assertUnprocessable();

        // Delete voucher
        $this->app->make('auth')->forgetGuards();
        $this->withToken($adminToken)
            ->deleteJson("/api/admin/vouchers/{$voucherId}")
            ->assertOk();

        $this->assertDatabaseMissing('vouchers', ['id' => $voucherId]);
    }

    public function test_admin_banners_crud_upload_reorder_toggle_and_homepage_sync(): void
    {
        Storage::fake('public');
        $adminToken = $this->adminToken();

        // Create banner with base64 uploads for both split panels
        $createRes = $this->withToken($adminToken)
            ->postJson('/api/admin/banners', [
                'tag' => 'holiday drop 2026',
                'headline' => 'Crafted For Every Mile.',
                'callout' => "LIGHTWEIGHT.\nBREATHABLE.",
                'leftImage' => $this->tinyPngBase64,
                'rightImage' => $this->tinyPngBase64,
                'targetUrl' => '/products?collection=new',
                'is_active' => true,
            ])
            ->assertCreated()
            ->assertJsonPath('banner.tag', 'HOLIDAY DROP 2026')
            ->assertJsonPath('banner.headline', 'Crafted For Every Mile.');

        $bannerId = $createRes->json('banner.id');
        $leftUrl = $createRes->json('banner.leftImage');
        $rightUrl = $createRes->json('banner.rightImage');

        $this->assertStringStartsWith('/storage/banners/', $leftUrl);
        $this->assertStringStartsWith('/storage/banners/', $rightUrl);
        Storage::disk('public')->assertExists(ltrim(str_replace('/storage/', '', $leftUrl), '/'));
        Storage::disk('public')->assertExists(ltrim(str_replace('/storage/', '', $rightUrl), '/'));

        // Reorder: move the new banner to position #1
        $allIds = Banner::orderBy('sort_order')->pluck('id')->all();
        $reorderedIds = array_values(array_merge([$bannerId], array_filter($allIds, fn ($id) => $id !== $bannerId)));

        $this->withToken($adminToken)
            ->postJson('/api/admin/banners/reorder', ['order' => $reorderedIds])
            ->assertOk()
            ->assertJsonPath('data.0.id', $bannerId)
            ->assertJsonPath('data.0.sort_order', 1);

        // Storefront public /api/banners reflects new #1 slide immediately
        $this->getJson('/api/banners')
            ->assertOk()
            ->assertJsonPath('data.0.id', $bannerId)
            ->assertJsonPath('data.0.headline', 'Crafted For Every Mile.');

        // Update headline
        $this->withToken($adminToken)
            ->putJson("/api/admin/banners/{$bannerId}", [
                'tag' => 'HOLIDAY DROP',
                'headline' => 'Crafted For Every Step.',
                'callout' => 'UPDATED CALLOUT',
                'leftImage' => $leftUrl,
                'rightImage' => $rightUrl,
                'targetUrl' => '/products',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('banner.headline', 'Crafted For Every Step.');

        // Toggle inactive -> excluded from public /api/banners
        $this->withToken($adminToken)
            ->patchJson("/api/admin/banners/{$bannerId}/toggle-active")
            ->assertOk()
            ->assertJsonPath('banner.is_active', false);

        $publicIds = collect($this->getJson('/api/banners')->assertOk()->json('data'))->pluck('id')->all();
        $this->assertNotContains($bannerId, $publicIds);

        // Delete banner -> sort_order stays sequential 1..N
        $delRes = $this->withToken($adminToken)
            ->deleteJson("/api/admin/banners/{$bannerId}")
            ->assertOk();

        $this->assertDatabaseMissing('banners', ['id' => $bannerId]);
        $sortOrders = collect($delRes->json('data'))->pluck('sort_order')->all();
        $this->assertSame(range(1, count($sortOrders)), $sortOrders);
    }
}
