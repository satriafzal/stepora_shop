<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'addresses' => $addresses,
        ]);
        
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $hasAny = $user->addresses()->exists();
        $makeDefault = (bool) ($validated['is_default'] ?? false) || ! $hasAny;

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $address = $user->addresses()->create([
            ...$validated,
            'is_default' => $makeDefault,
        ]);

        return response()->json([
            'message' => 'Alamat baru berhasil ditambahkan.',
            'address' => $address,
        ], 201);
    }

    public function update(Request $request, Address $address): JsonResponse
    {
        $user = $request->user();

        if ($address->user_id !== $user->id) {
            return response()->json(['message' => 'Alamat tidak ditemukan.'], 403);
        }

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['is_default'])) {
            $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update([
            ...$validated,
            'is_default' => array_key_exists('is_default', $validated)
                ? (bool) $validated['is_default']
                : $address->is_default,
        ]);

        return response()->json([
            'message' => 'Alamat berhasil diperbarui.',
            'address' => $address->fresh(),
        ]);
    }

    public function setDefault(Request $request, Address $address): JsonResponse
    {
        $user = $request->user();

        if ($address->user_id !== $user->id) {
            return response()->json(['message' => 'Alamat tidak ditemukan.'], 403);
        }

        $user->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return response()->json([
            'message' => 'Alamat utama berhasil diubah.',
            'address' => $address->fresh(),
        ]);
    }

    public function destroy(Request $request, Address $address): JsonResponse
    {
        $user = $request->user();

        if ($address->user_id !== $user->id) {
            return response()->json(['message' => 'Alamat tidak ditemukan.'], 403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $nextAddress = $user->addresses()->orderByDesc('id')->first();
            $nextAddress?->update(['is_default' => true]);
        }

        return response()->json([
            'message' => 'Alamat berhasil dihapus.',
        ]);
    }
}
