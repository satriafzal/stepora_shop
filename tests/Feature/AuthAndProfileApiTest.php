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
}
