<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function active(): JsonResponse
    {
        $now = now();

        $vouchers = Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $now))
            ->where(fn ($q) => $q->whereNull('expired_at')->orWhere('expired_at', '>=', $now))
            ->whereColumn('used_count', '<', 'quota')
            ->orderBy('min_purchase')
            ->get()
            ->map(fn (Voucher $v) => [
                'id' => $v->id,
                'code' => $v->code,
                'discount_type' => $v->discount_type,
                'discount_value' => (int) $v->discount_value,
                'max_discount' => $v->max_discount ? (int) $v->max_discount : null,
                'min_purchase' => (int) $v->min_purchase,
                'quota' => (int) $v->quota,
                'used_count' => (int) $v->used_count,
                'remaining_quota' => max(0, (int) $v->quota - (int) $v->used_count),
            ]);

        return response()->json(['data' => $vouchers]);
    }

    public function validateCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'subtotal' => ['required', 'integer', 'min:0'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $subtotal = (int) $validated['subtotal'];
        $voucher = Voucher::whereRaw('UPPER(code) = ?', [$code])->first();

        $error = $this->checkVoucherEligibility($voucher, $subtotal);
        if ($error !== null) {
            return response()->json([
                'valid' => false,
                'message' => $error,
            ], 422);
        }

        $discountAmount = $voucher->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'message' => "Voucher {$voucher->code} berhasil diterapkan!",
            'discount_amount' => $discountAmount,
            'voucher' => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'discount_type' => $voucher->discount_type,
                'discount_value' => (int) $voucher->discount_value,
                'max_discount' => $voucher->max_discount ? (int) $voucher->max_discount : null,
                'min_purchase' => (int) $voucher->min_purchase,
            ],
        ]);
    }

    public static function checkVoucherEligibility(?Voucher $voucher, int $subtotal): ?string
    {
        if (! $voucher) {
            return 'Kode voucher tidak ditemukan.';
        }

        if (! $voucher->is_active) {
            return "Voucher {$voucher->code} sedang tidak aktif.";
        }

        $now = now();
        if ($voucher->start_date && $voucher->start_date->isFuture()) {
            return "Voucher {$voucher->code} baru mulai berlaku pada {$voucher->start_date->format('d M Y')}.";
        }

        if ($voucher->expired_at && $voucher->expired_at->isPast()) {
            return "Masa berlaku voucher {$voucher->code} sudah habis.";
        }

        if ($voucher->used_count >= $voucher->quota) {
            return "Kuota pemakaian voucher {$voucher->code} sudah habis.";
        }

        if ($subtotal < $voucher->min_purchase) {
            $formattedMin = 'Rp ' . number_format($voucher->min_purchase, 0, ',', '.');

            return "Minimal belanja untuk kode {$voucher->code} adalah {$formattedMin}.";
        }

        return null;
    }
}
