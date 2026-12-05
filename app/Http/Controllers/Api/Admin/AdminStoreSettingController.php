<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminStoreSettingController extends Controller
{
    public function show(): JsonResponse
    {
        $setting = StoreSetting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'STEPORA OFFICIAL',
                'warehouse_city' => 'Jakarta Selatan',
                'warehouse_address' => 'Jl. Kemang Raya No. 88, Mampang Prapatan, Jakarta Selatan 12730',
                'support_email' => 'support@stepora.id',
                'support_phone' => '021-5088-9910',
            ]
        );

        return response()->json([
            'store_info' => $this->formatSetting($setting),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'warehouseName' => ['nullable', 'string', 'max:120'],
            'store_name' => ['nullable', 'string', 'max:120'],
            'supportEmail' => ['nullable', 'email', 'max:255'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'support_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'warehouse_address' => ['nullable', 'string', 'max:500'],
            'warehouse_city' => ['nullable', 'string', 'max:120'],
        ]);

        $setting = StoreSetting::firstOrCreate(
            ['id' => 1],
            ['store_name' => 'STEPORA OFFICIAL']
        );

        $setting->update([
            'store_name' => $validated['store_name'] ?? $validated['warehouseName'] ?? $setting->store_name,
            'warehouse_city' => $validated['warehouse_city'] ?? $setting->warehouse_city,
            'warehouse_address' => $validated['warehouse_address'] ?? $validated['address'] ?? $setting->warehouse_address,
            'support_email' => $validated['support_email'] ?? $validated['supportEmail'] ?? $setting->support_email,
            'support_phone' => $validated['support_phone'] ?? $validated['phone'] ?? $setting->support_phone,
        ]);

        return response()->json([
            'message' => 'Identitas toko & gudang berhasil disimpan.',
            'store_info' => $this->formatSetting($setting->fresh()),
        ]);
    }

    private function formatSetting(StoreSetting $setting): array
    {
        return [
            'id' => $setting->id,
            'store_name' => $setting->store_name,
            'warehouseName' => $setting->store_name,
            'warehouse_city' => $setting->warehouse_city,
            'warehouse_address' => $setting->warehouse_address,
            'address' => $setting->warehouse_address,
            'support_email' => $setting->support_email,
            'supportEmail' => $setting->support_email,
            'support_phone' => $setting->support_phone,
            'phone' => $setting->support_phone,
        ];
    }
}
