<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public const PAYMENT_TIMEOUT_SECONDS = 300; // 5 minutes

    public const FREE_SHIPPING_THRESHOLD = 1500000;

    public const COURIERS = [
        'reguler' => [
            'id' => 'reguler',
            'name' => 'Reguler (JNE / SiCepat)',
            'cost' => 25000,
        ],
        'express' => [
            'id' => 'express',
            'name' => 'Express Next Day',
            'cost' => 45000,
        ],
        'sameday' => [
            'id' => 'sameday',
            'name' => 'Instant / Same Day',
            'cost' => 65000,
        ],
    ];

    public const VA_BANKS = [
        'bca' => ['code' => 'bca', 'name' => 'BCA', 'prefix' => '39012'],
        'bni' => ['code' => 'bni', 'name' => 'BNI', 'prefix' => '8810'],
        'bri' => ['code' => 'bri', 'name' => 'BRI', 'prefix' => '26215'],
        'mandiri' => ['code' => 'mandiri', 'name' => 'Mandiri', 'prefix' => '89508'],
    ];

    public function calculateShippingCost(string $courierId, int $subtotal): array
    {
        $courier = self::COURIERS[$courierId] ?? self::COURIERS['reguler'];
        $cost = ($courier['id'] === 'reguler' && $subtotal >= self::FREE_SHIPPING_THRESHOLD)
            ? 0
            : $courier['cost'];

        return [
            'name' => $courier['name'],
            'cost' => $cost,
        ];
    }

    public function generateVaNumber(string $prefix): string
    {
        $digits = $prefix;
        while (strlen($digits) < 16) {
            $digits .= (string) random_int(0, 9);
        }

        return $digits;
    }

    public function generateOrderCode(): string
    {
        $datePart = now()->format('Ymd');
        do {
            $code = sprintf('SNK-%s-%04d', $datePart, random_int(1000, 9999));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    public function expireOverdueOrdersForUser(?int $userId = null): void
    {
        $query = Order::where('status', 'pending_payment')
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<=', now());

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $overdueOrders = $query->with('items')->get();
        foreach ($overdueOrders as $order) {
            $this->cancelOrder(
                $order,
                'Batas waktu pembayaran habis. Pesanan otomatis dibatalkan.',
                ['pending_payment']
            );
        }
    }

    public function expirePendingOrderIfDue(Order $order): Order
    {
        if (
            $order->status === 'pending_payment' &&
            $order->payment_due_at &&
            $order->payment_due_at->isPast()
        ) {
            return $this->cancelOrder(
                $order,
                'Batas waktu pembayaran habis. Pesanan otomatis dibatalkan.',
                ['pending_payment']
            );
        }

        return $order;
    }

    /**
     * Atomically cancels an order and restores variant stock & voucher quota.
     *
     * @param  list<string>  $allowedStatuses
     */
    public function cancelOrder(
        Order $order,
        string $reason,
        array $allowedStatuses = ['pending_payment', 'processing'],
        bool $markUnreadForUser = false
    ): Order {
        return DB::transaction(function () use ($order, $reason, $allowedStatuses, $markUnreadForUser) {
            /** @var Order|null $locked */
            $locked = Order::where('id', $order->id)
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (! $locked || ! in_array($locked->status, $allowedStatuses, true)) {
                return $locked ?? $order;
            }

            $wasPaid = $locked->status === 'processing';

            $locked->update([
                'status' => 'cancelled',
                'cancel_reason' => $reason,
                'has_unread_update' => $markUnreadForUser,
            ]);

            foreach ($locked->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::where('id', $item->product_variant_id)
                        ->increment('stock', (int) $item->quantity);
                }

                if ($wasPaid && $item->product_id) {
                    Product::where('id', $item->product_id)
                        ->where('sold_count', '>=', (int) $item->quantity)
                        ->decrement('sold_count', (int) $item->quantity);
                }
            }

            if ($locked->voucher_id) {
                Voucher::where('id', $locked->voucher_id)
                    ->where('used_count', '>', 0)
                    ->decrement('used_count', 1);
            }

            return $locked->fresh(['items.review']);
        });
    }

    public function formatOrder(Order $order): array
    {
        $order->loadMissing(['items.review', 'user']);

        $dueLabel = match ($order->status) {
            'pending_payment' => $order->payment_due_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-',
            'cancelled' => $order->cancel_reason && str_contains(strtolower($order->cancel_reason), 'waktu')
                ? 'Kedaluwarsa'
                : 'Dibatalkan',
            default => 'Lunas',
        };

        return [
            'id' => $order->id,
            'order_code' => $order->order_code,
            'user_id' => $order->user_id,
            'customer_name' => $order->user?->name ?? ($order->address_snapshot['recipient_name'] ?? 'Customer'),
            'voucher_id' => $order->voucher_id,
            'voucher_code' => $order->voucher_code,
            'address_snapshot' => $order->address_snapshot,
            'subtotal' => (int) $order->subtotal,
            'shipping_cost' => (int) $order->shipping_cost,
            'discount_amount' => (int) $order->discount_amount,
            'total_price' => (int) $order->total_price,
            'courier_name' => $order->courier_name,
            'tracking_number' => $order->tracking_number,
            'payment_type' => $order->payment_type,
            'payment_method' => $order->payment_method,
            'va_bank' => $order->va_bank,
            'va_number' => $order->va_number,
            'payment_expires_at' => $order->payment_due_at?->toISOString(),
            'payment_due_at' => $order->payment_due_at?->toISOString(),
            'payment_due_label' => $dueLabel,
            'paid_at' => $order->paid_at?->toISOString(),
            'status' => $order->status,
            'has_unread_update' => (bool) $order->has_unread_update,
            'cancel_reason' => $order->cancel_reason,
            'created_at' => $order->created_at?->toISOString(),
            'created_label' => $order->created_at?->format('d M Y'),
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,
                'product_name_snapshot' => $item->product_name_snapshot,
                'image' => $item->image_snapshot ?: 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80',
                'variant_snapshot' => $item->variant_snapshot,
                'unit_price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'line_total' => (int) $item->line_total,
                'review' => $item->review ? [
                    'id' => $item->review->id,
                    'rating' => (int) $item->review->rating,
                    'fit_feedback' => $item->review->fit_feedback,
                    'comment' => $item->review->comment,
                    'photo_url' => $item->review->photo_url,
                    'is_visible' => (bool) $item->review->is_visible,
                    'created_at' => $item->review->created_at?->toISOString(),
                ] : null,
            ])->values()->all(),
        ];
    }
}
