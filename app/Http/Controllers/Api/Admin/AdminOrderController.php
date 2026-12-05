<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->orderService->expireOverdueOrdersForUser();

        $query = Order::with(['items.review', 'user'])->latest('id');

        $status = $request->query('status');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('order_code', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $orders = $query->get()
            ->map(fn (Order $order) => $this->orderService->formatOrder($order))
            ->values();

        return response()->json([
            'data' => $orders,
        ]);
    }

    public function ship(Request $request, string $orderCode): JsonResponse
    {
        $validated = $request->validate([
            'courier_name' => ['required', 'string', 'max:120'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'courier_name.required' => 'Nama kurir wajib diisi.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        $order = Order::where('order_code', $orderCode)->first();
        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status !== 'processing') {
            return response()->json([
                'message' => 'Hanya pesanan berstatus Dibayar/Diproses yang bisa diinput resi.',
            ], 422);
        }

        $order->update([
            'courier_name' => trim($validated['courier_name']),
            'tracking_number' => strtoupper(trim($validated['tracking_number'])),
            'status' => 'shipped',
            'has_unread_update' => true,
        ]);

        return response()->json([
            'message' => "Resi {$order->tracking_number} ({$order->courier_name}) disimpan. Status berubah ke Dikirim.",
            'order' => $this->orderService->formatOrder($order->fresh(['items.review', 'user'])),
        ]);
    }

    public function complete(string $orderCode): JsonResponse
    {
        $order = Order::where('order_code', $orderCode)->first();
        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status !== 'shipped') {
            return response()->json([
                'message' => 'Hanya pesanan berstatus Dikirim yang dapat ditandai Selesai.',
            ], 422);
        }

        $order->update([
            'status' => 'completed',
            'has_unread_update' => true,
        ]);

        return response()->json([
            'message' => "Pesanan {$order->order_code} ditandai Selesai.",
            'order' => $this->orderService->formatOrder($order->fresh(['items.review', 'user'])),
        ]);
    }

    public function cancel(Request $request, string $orderCode): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $order = Order::where('order_code', $orderCode)->with('items')->first();
        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if (! in_array($order->status, ['pending_payment', 'processing'], true)) {
            return response()->json([
                'message' => 'Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.',
            ], 422);
        }

        $restoredUnits = (int) $order->items->sum('quantity');
        $reason = trim((string) ($validated['reason'] ?? '')) ?: 'Pesanan dibatalkan oleh admin.';
        $cancelled = $this->orderService->cancelOrder($order, $reason, ['pending_payment', 'processing'], true);

        return response()->json([
            'message' => "Pesanan {$order->order_code} dibatalkan ({$restoredUnits} pasang stok varian dipulihkan).",
            'restored_units' => $restoredUnits,
            'order' => $this->orderService->formatOrder($cancelled),
        ]);
    }
}
