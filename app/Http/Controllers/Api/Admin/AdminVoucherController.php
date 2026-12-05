<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AdminVoucherController extends Controller
{
    public function index(): JsonResponse
    {
        $vouchers = Voucher::latest('id')
            ->get()
            ->map(fn (Voucher $v) => $this->formatVoucher($v))
            ->values();

        return response()->json([
            'data' => $vouchers,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $voucher = Voucher::create($this->mapToColumns($validated, 0));

        return response()->json([
            'message' => "Voucher \"{$voucher->code}\" berhasil dibuat.",
            'voucher' => $this->formatVoucher($voucher),
        ], 201);
    }

    public function update(Request $request, Voucher $voucher): JsonResponse
    {
        $validated = $this->validatePayload($request, $voucher);

        $voucher->update($this->mapToColumns($validated, (int) $voucher->used_count));

        return response()->json([
            'message' => "Voucher \"{$voucher->code}\" berhasil diperbarui.",
            'voucher' => $this->formatVoucher($voucher->fresh()),
        ]);
    }

    public function toggleActive(Voucher $voucher): JsonResponse
    {
        $voucher->update([
            'is_active' => ! $voucher->is_active,
        ]);

        $fresh = $voucher->fresh();

        return response()->json([
            'message' => $fresh->is_active
                ? "Voucher \"{$fresh->code}\" diaktifkan."
                : "Voucher \"{$fresh->code}\" dinonaktifkan.",
            'voucher' => $this->formatVoucher($fresh),
        ]);
    }

    public function destroy(Voucher $voucher): JsonResponse
    {
        $code = $voucher->code;
        $voucher->delete();

        return response()->json([
            'message' => "Voucher \"{$code}\" telah dihapus.",
        ]);
    }

    private function validatePayload(Request $request, ?Voucher $existing = null): array
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
        ]);

        $minQuota = $existing ? max(1, (int) $existing->used_count) : 1;

        $rules = [
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('vouchers', 'code')->ignore($existing?->id),
            ],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => [
                'required',
                'integer',
                'min:1',
                $request->input('discount_type') === 'percentage' ? 'max:90' : 'max:100000000',
            ],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'min_purchase' => ['nullable', 'integer', 'min:0'],
            'quota' => ['required', 'integer', "min:{$minQuota}"],
            'start_date' => ['required', 'date'],
            'expired_at' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ];

        return $request->validate($rules, [
            'code.unique' => 'Kode voucher sudah terdaftar. Gunakan kode lain.',
            'code.regex' => 'Kode voucher hanya boleh berisi huruf kapital, angka, tanda hubung, atau garis bawah.',
            'discount_value.max' => 'Persentase diskon maksimal 90%.',
            'expired_at.after_or_equal' => 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.',
            'quota.min' => "Kuota tidak boleh lebih kecil dari jumlah yang sudah dipakai ({$minQuota}).",
        ]);
    }

    private function mapToColumns(array $validated, int $usedCount): array
    {
        $isPercent = $validated['discount_type'] === 'percentage';
        $maxDiscount = $isPercent && ! empty($validated['max_discount']) && (int) $validated['max_discount'] > 0
            ? (int) $validated['max_discount']
            : null;

        return [
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => (int) $validated['discount_value'],
            'max_discount' => $maxDiscount,
            'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
            'quota' => max(max(1, $usedCount), (int) $validated['quota']),
            'start_date' => Carbon::parse($validated['start_date'])->startOfDay(),
            'expired_at' => Carbon::parse($validated['expired_at'])->endOfDay(),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];
    }

    private function formatVoucher(Voucher $v): array
    {
        return [
            'id' => $v->id,
            'code' => $v->code,
            'discount_type' => $v->discount_type,
            'discount_value' => (int) $v->discount_value,
            'max_discount' => $v->max_discount !== null ? (int) $v->max_discount : null,
            'min_purchase' => (int) $v->min_purchase,
            'quota' => (int) $v->quota,
            'used_count' => (int) $v->used_count,
            'start_date' => $v->start_date ? $v->start_date->format('Y-m-d') : null,
            'expired_at' => $v->expired_at ? $v->expired_at->format('Y-m-d') : null,
            'is_active' => (bool) $v->is_active,
        ];
    }
}
