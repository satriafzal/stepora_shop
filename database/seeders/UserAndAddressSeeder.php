<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndAddressSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        User::updateOrCreate(
            ['email' => 'admin@stepora.id'],
            [
                'name' => 'Admin Stepora',
                'username' => 'admin_stepora',
                'phone' => '0812-9000-1122',
                'password' => $password,
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $raka = User::updateOrCreate(
            ['email' => 'raka@stepora.id'],
            [
                'name' => 'Raka Pratama',
                'username' => 'rakapratama',
                'phone' => '0812-3456-7890',
                'password' => $password,
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $nadia = User::updateOrCreate(
            ['email' => 'nadia@stepora.id'],
            [
                'name' => 'Nadia Kusuma',
                'username' => 'nadiakusuma',
                'phone' => '0813-8899-1122',
                'password' => $password,
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $dimas = User::updateOrCreate(
            ['email' => 'dimas@stepora.id'],
            [
                'name' => 'Dimas Wahyudi',
                'username' => 'dimasw',
                'phone' => '0856-7788-4433',
                'password' => $password,
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'salsa@stepora.id'],
            [
                'name' => 'Salsa Maharani',
                'username' => 'salsamhr',
                'phone' => '0819-4422-7700',
                'password' => $password,
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'bima@stepora.id'],
            [
                'name' => 'Bima Aditya',
                'username' => 'bimaaditya',
                'phone' => '0821-3344-5566',
                'password' => $password,
                'role' => 'user',
                'status' => 'suspended',
                'suspend_reason' => 'Aktivitas spam ulasan dengan tautan promosi eksternal.',
                'email_verified_at' => now(),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $raka->id, 'label' => 'Rumah'],
            [
                'recipient_name' => 'Raka Pratama',
                'phone' => '0812-3456-7890',
                'address_line' => 'Jl. Senopati Raya No. 45, Kebayoran Baru',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12190',
                'is_default' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $raka->id, 'label' => 'Kantor'],
            [
                'recipient_name' => 'Raka Pratama',
                'phone' => '0812-3456-7890',
                'address_line' => 'Menara Sudirman Lt. 14, Jl. Jend. Sudirman Kav. 60',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12190',
                'is_default' => false,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $nadia->id, 'label' => 'Rumah'],
            [
                'recipient_name' => 'Nadia Kusuma',
                'phone' => '0813-8899-1122',
                'address_line' => 'Jl. Kemang Timur No. 18, Mampang Prapatan',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12730',
                'is_default' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $dimas->id, 'label' => 'Rumah'],
            [
                'recipient_name' => 'Dimas Wahyudi',
                'phone' => '0856-7788-4433',
                'address_line' => 'Jl. Braga No. 82, Sumur Bandung',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40111',
                'is_default' => true,
            ]
        );

        StoreSetting::firstOrCreate(
            ['store_name' => 'STEPORA OFFICIAL'],
            [
                'warehouse_city' => 'Jakarta Selatan',
                'warehouse_address' => 'Jl. Kemang Raya No. 88, Mampang Prapatan, Jakarta Selatan 12730',
                'support_email' => 'support@stepora.id',
                'support_phone' => '021-5088-9910',
            ]
        );
    }
}
