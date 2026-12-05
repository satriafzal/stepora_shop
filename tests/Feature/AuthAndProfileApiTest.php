<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_sanctum_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'baru@stepora.id',
            'username' => 'Satria Afzal',
            'phone' => '0812-8899-7766',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'name', 'username', 'email', 'phone', 'role', 'status'],
            ])
            ->assertJsonPath('user.role', 'user')
            ->assertJsonPath('user.status', 'active');

        $this->assertDatabaseHas('users', [
            'email' => 'baru@stepora.id',
            'username' => 'Satria Afzal',
            'role' => 'user',
        ]);
    }

    public function test_register_rejects_invalid_phone_and_duplicate_email(): void
    {
        User::create([
            'name' => 'Existing',
            'username' => 'existing_user',
            'email' => 'taken@stepora.id',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/auth/register', [
            'email' => 'taken@stepora.id',
            'username' => 'new_user',
            'phone' => '12345',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'phone', 'password']);
    }

    public function test_active_user_can_login_fetch_me_and_logout(): void
    {
        User::create([
            'name' => 'Raka Pratama',
            'username' => 'rakapratama',
            'email' => 'raka@stepora.id',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'raka@stepora.id',
            'password' => 'password123',
        ]);

        $login->assertOk()->assertJsonPath('user.email', 'raka@stepora.id');
        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.username', 'rakapratama');

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_suspended_user_cannot_login(): void
    {
        User::create([
            'name' => 'Bima',
            'username' => 'bima',
            'email' => 'bima@stepora.id',
            'phone' => '081234567891',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'suspended',
            'suspend_reason' => 'Spam ulasan',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'bima@stepora.id',
            'password' => 'password123',
        ])
            ->assertForbidden()
            ->assertJsonPath('reason', 'Spam ulasan');
    }

    public function test_admin_rbac_protects_admin_routes(): void
    {
        $customer = User::create([
            'name' => 'Customer',
            'username' => 'cust1',
            'email' => 'cust@stepora.id',
            'phone' => '081234567892',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin1',
            'email' => 'admin@stepora.id',
            'phone' => '081234567893',
            'password' => 'password123',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $custToken = $customer->createToken('test')->plainTextToken;
        $adminToken = $admin->createToken('test')->plainTextToken;

        $this->withToken($custToken)
            ->getJson('/api/admin/me')
            ->assertForbidden();

        $this->app->make('auth')->forgetGuards();

        $this->withToken($adminToken)
            ->getJson('/api/admin/me')
            ->assertOk()
            ->assertJsonPath('user.role', 'admin');
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $user = User::create([
            'name' => 'Nadia',
            'username' => 'nadia',
            'email' => 'nadia@stepora.id',
            'phone' => '081388991122',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->putJson('/api/profile', [
                'username' => 'nadia_kusuma',
                'email' => 'nadia.new@stepora.id',
                'phone' => '081399001122',
            ])
            ->assertOk()
            ->assertJsonPath('user.username', 'nadia_kusuma');

        $this->withToken($token)
            ->putJson('/api/profile/password', [
                'current_password' => 'wrongpassword',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertUnprocessable();

        $this->withToken($token)
            ->putJson('/api/profile/password', [
                'current_password' => 'password123',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertOk();

        $this->assertTrue(Hash::check('newpass1234', $user->fresh()->password));
    }

    public function test_user_address_crud_and_ownership_protection(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'username' => 'owner1',
            'email' => 'owner@stepora.id',
            'phone' => '081234567894',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $stranger = User::create([
            'name' => 'Stranger',
            'username' => 'stranger1',
            'email' => 'stranger@stepora.id',
            'phone' => '081234567895',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $ownerToken = $owner->createToken('test')->plainTextToken;
        $strangerToken = $stranger->createToken('test')->plainTextToken;

        // First address automatically becomes default
        $first = $this->withToken($ownerToken)
            ->postJson('/api/addresses', [
                'label' => 'Rumah',
                'recipient_name' => 'Owner',
                'phone' => '081234567894',
                'address_line' => 'Jl. Melati No. 1',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12190',
            ])
            ->assertCreated()
            ->assertJsonPath('address.is_default', true);

        $firstId = $first->json('address.id');

        // Second address not default initially
        $second = $this->withToken($ownerToken)
            ->postJson('/api/addresses', [
                'label' => 'Kantor',
                'recipient_name' => 'Owner',
                'phone' => '081234567894',
                'address_line' => 'Jl. Sudirman No. 10',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12190',
            ])
            ->assertCreated()
            ->assertJsonPath('address.is_default', false);

        $secondId = $second->json('address.id');

        // Stranger cannot touch owner's address
        $this->app->make('auth')->forgetGuards();
        $this->withToken($strangerToken)
            ->deleteJson("/api/addresses/{$firstId}")
            ->assertForbidden();

        // Set second as default
        $this->app->make('auth')->forgetGuards();
        $this->withToken($ownerToken)
            ->patchJson("/api/addresses/{$secondId}/default")
            ->assertOk()
            ->assertJsonPath('address.is_default', true);

        $this->assertFalse(Address::find($firstId)->is_default);

        // Delete default address promotes remaining address to default
        $this->withToken($ownerToken)
            ->deleteJson("/api/addresses/{$secondId}")
            ->assertOk();

        $this->assertTrue(Address::find($firstId)->is_default);
    }

    public function test_admin_can_update_own_profile_and_store_settings_while_customer_is_forbidden(): void
    {
        $customer = User::create([
            'name' => 'Customer Biasa',
            'username' => 'cust_store',
            'email' => 'cust.store@stepora.id',
            'phone' => '081234567896',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Stepora',
            'username' => 'admin_stepora',
            'email' => 'admin@stepora.id',
            'phone' => '081290001122',
            'password' => 'password123',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $custToken = $customer->createToken('test')->plainTextToken;
        $adminToken = $admin->createToken('test')->plainTextToken;

        // Customer blocked from admin store-settings
        $this->withToken($custToken)
            ->getJson('/api/admin/store-settings')
            ->assertForbidden();

        $this->app->make('auth')->forgetGuards();

        // Admin updates own profile
        $this->withToken($adminToken)
            ->putJson('/api/profile', [
                'name' => 'Satria Admin',
                'username' => 'satria_admin',
                'email' => 'admin@stepora.id',
                'phone' => '081299887766',
            ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Satria Admin');

        // Admin fetches & updates store settings in SQLite
        $this->withToken($adminToken)
            ->getJson('/api/admin/store-settings')
            ->assertOk()
            ->assertJsonStructure(['store_info' => ['warehouseName', 'address', 'phone', 'supportEmail']]);

        $this->withToken($adminToken)
            ->putJson('/api/admin/store-settings', [
                'warehouseName' => 'STEPORA HUB BANDUNG',
                'supportEmail' => 'care@stepora.id',
                'phone' => '022-7788-9900',
                'address' => 'Jl. Riau No. 120, Bandung',
            ])
            ->assertOk()
            ->assertJsonPath('store_info.warehouseName', 'STEPORA HUB BANDUNG');

        $this->assertDatabaseHas('store_settings', [
            'store_name' => 'STEPORA HUB BANDUNG',
            'support_email' => 'care@stepora.id',
        ]);
    }

    public function test_user_can_request_and_complete_forgot_password_reset(): void
    {
        $user = User::create([
            'name' => 'Satria User',
            'username' => 'satria_reset',
            'email' => 'satria.reset@stepora.id',
            'phone' => '081234567899',
            'password' => 'oldpassword123',
            'role' => 'user',
            'status' => 'active',
        ]);

        // Unknown email rejected
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'nobody@stepora.id',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);

        // Valid email generates 6-digit reset code
        $forgot = $this->postJson('/api/auth/forgot-password', [
            'email' => 'satria.reset@stepora.id',
        ])->assertOk()->assertJsonStructure(['message', 'dev_reset_code']);

        $code = $forgot->json('dev_reset_code');
        $this->assertSame(6, strlen($code));

        // Wrong code rejected
        $this->postJson('/api/auth/reset-password', [
            'email' => 'satria.reset@stepora.id',
            'code' => '000000',
            'password' => 'NewStrongPass!23',
            'password_confirmation' => 'NewStrongPass!23',
        ])->assertUnprocessable()->assertJsonValidationErrors(['code']);

        // Valid code resets password and removes token
        $this->postJson('/api/auth/reset-password', [
            'email' => 'satria.reset@stepora.id',
            'code' => $code,
            'password' => 'NewStrongPass!23',
            'password_confirmation' => 'NewStrongPass!23',
        ])->assertOk();

        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'satria.reset@stepora.id',
        ]);

        // Old password fails, new password succeeds
        $this->postJson('/api/auth/login', [
            'email' => 'satria.reset@stepora.id',
            'password' => 'oldpassword123',
        ])->assertUnprocessable();

        $this->postJson('/api/auth/login', [
            'email' => 'satria.reset@stepora.id',
            'password' => 'NewStrongPass!23',
        ])->assertOk()->assertJsonPath('user.email', 'satria.reset@stepora.id');
    }
}
