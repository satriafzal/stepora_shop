<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->orderService->expireOverdueOrdersForUser($user->id);

        $query = $user->orders()
            ->with(['items.review'])
            ->latest('id');

        $status = $request->query('status');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->get()
            ->map(fn (Order $o) => $this->orderService->formatOrder($o))
            ->values();

        $unreadCount = $user->orders()
            ->where('has_unread_update', true)
            ->count();

        return response()->json([
            'data' => $orders,
            'unread_count' => $unreadCount,
        ]);
    }

    public function show(Request $request, string $orderCode): JsonResponse
    {
        $user = $request->user();
        $order = $user
            ->orders()
            ->where('order_code', $orderCode)
            ->with(['items.review'])
            ->first();

        if (! $order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        $order = $this->orderService->expirePendingOrderIfDue($order);

        if ($order->has_unread_update) {
            $order->update(['has_unread_update' => false]);
            $order->refresh();
        }

        $unreadCount = $user->orders()
            ->where('has_unread_update', true)
            ->count();

        return response()->json([
            'order' => $this->orderService->formatOrder($order),
            'unread_count' => $unreadCount,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id' => ['required', 'integer'],
            'cart_item_ids' => ['required', 'array', 'min:1'],
            'cart_item_ids.*' => ['integer'],
            'courier_id' => ['required', 'string', 'in:reguler,express,sameday'],
            'payment_type' => ['required', 'string', 'in:qris,va'],
            'bank_code' => ['nullable', 'string', 'in:bca,bni,bri,mandiri'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
        ], [
            'address_id.required' => 'Pilih alamat pengiriman terlebih dahulu.',
            'cart_item_ids.required' => 'Pilih minimal 1 item untuk checkout.',
        ]);

        $user = $request->user();

        // Release any overdue orders first so stock is accurate
        $this->orderService->expireOverdueOrdersForUser($user->id);

        $address = Address::where('id', $validated['address_id'])
            ->where('user_id', $user->id)
            ->first();

        if (! $address) {
            return response()->json([
                'message' => 'Alamat pengiriman tidak valid.',
            ], 422);
        }

        $cartItems = CartItem::where('user_id', $user->id)
            ->whereIn('id', $validated['cart_item_ids'])
            ->with(['variant.product.images'])
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'message' => 'Item yang dipilih tidak ditemukan di keranjang kamu.',
            ], 422);
        }

        try {
            $order = DB::transaction(function () use ($user, $address, $cartItems, $validated) {
                $subtotal = 0;
                $preparedItems = [];

                // 1. Atomic stock deduction per variant (Anti-Overselling)
                foreach ($cartItems as $cartItem) {
                    $variant = $cartItem->variant;
                    $product = $variant?->product;

                    if (! $variant || ! $product || ! $variant->is_active || ! $product->is_active) {
                        throw ValidationException::withMessages([
                            'cart_item_ids' => ['Salah satu produk di keranjang sudah tidak tersedia.'],
                        ]);
                    }

                    $qty = (int) $cartItem->quantity;

                    $affected = ProductVariant::where('id', $variant->id)
                        ->where('stock', '>=', $qty)
                        ->decrement('stock', $qty);

                    if ($affected === 0) {
                        $freshStock = (int) (ProductVariant::where('id', $variant->id)->value('stock') ?? 0);
                        throw ValidationException::withMessages([
                            'cart_item_ids' => [
                                "Stok {$product->name} ({$variant->color}, EU {$variant->size}) tidak mencukupi. Tersisa {$freshStock} pasang.",
                            ],
                        ]);
                    }

                    $unitPrice = (int) $product->base_price + (int) $variant->price_adjustment;
                    $lineTotal = $unitPrice * $qty;
                    $subtotal += $lineTotal;

                    $images = $product->images ?? collect();
                    $colorImg = $images
                        ->first(fn ($img) => strcasecmp((string) $img->color_tag, (string) $variant->color) === 0)
                        ?->image_url;
                    $primaryImg = $images->firstWhere('is_primary', true)?->image_url
                        ?? $images->first()?->image_url;

                    $preparedItems[] = [
                        'product_id' => $product->id,
                        'product_variant_id' => $variant->id,
                        'product_name_snapshot' => $product->name,
                        'image_snapshot' => $colorImg ?? $primaryImg,
                        'variant_snapshot' => [
                            'sku' => $variant->sku,
                            'color' => $variant->color,
                            'size' => $variant->size,
                            'type' => $variant->type_variant,
                        ],
                        'unit_price' => $unitPrice,
                        'quantity' => $qty,
                        'line_total' => $lineTotal,
                    ];
                }

                // 2. Server-side Voucher validation & atomic quota increment
                $voucher = null;
                $discountAmount = 0;
                $rawVoucherCode = trim((string) ($validated['voucher_code'] ?? ''));

                if ($rawVoucherCode !== '') {
                    $upperCode = strtoupper($rawVoucherCode);
                    $voucher = Voucher::whereRaw('UPPER(code) = ?', [$upperCode])
                        ->lockForUpdate()
                        ->first();

                    $voucherError = VoucherController::checkVoucherEligibility($voucher, $subtotal);
                    if ($voucherError !== null) {
                        throw ValidationException::withMessages([
                            'voucher_code' => [$voucherError],
                        ]);
                    }

                    $quotaUpdated = Voucher::where('id', $voucher->id)
                        ->whereColumn('used_count', '<', 'quota')
                        ->increment('used_count', 1);

                    if ($quotaUpdated === 0) {
                        throw ValidationException::withMessages([
                            'voucher_code' => ["Kuota pemakaian voucher {$voucher->code} sudah habis."],
                        ]);
                    }

                    $discountAmount = $voucher->calculateDiscount($subtotal);
                }

                // 3. Server-side Shipping & Grand Total calculation
                $shipping = $this->orderService->calculateShippingCost($validated['courier_id'], $subtotal);
                $totalPrice = max(0, $subtotal + $shipping['cost'] - $discountAmount);

                $isVa = $validated['payment_type'] === 'va';
                $bankCode = ($validated['bank_code'] ?? null) ?: 'bca';
                $bank = OrderService::VA_BANKS[$bankCode] ?? OrderService::VA_BANKS['bca'];

                $order = Order::create([
                    'order_code' => $this->orderService->generateOrderCode(),
                    'user_id' => $user->id,
                    'voucher_id' => $voucher?->id,
                    'voucher_code' => $voucher?->code,
                    'address_snapshot' => [
                        'label' => $address->label,
                        'recipient_name' => $address->recipient_name,
                        'phone' => $address->phone,
                        'address_line' => $address->address_line,
                        'city' => $address->city,
                        'province' => $address->province,
                        'postal_code' => $address->postal_code,
                    ],
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shipping['cost'],
                    'discount_amount' => $discountAmount,
                    'total_price' => $totalPrice,
                    'courier_name' => $shipping['name'],
                    'payment_type' => $validated['payment_type'],
                    'payment_method' => $isVa ? "Virtual Account {$bank['name']}" : 'QRIS',
                    'va_bank' => $isVa ? $bank['name'] : null,
                    'va_number' => $isVa ? $this->orderService->generateVaNumber($bank['prefix']) : null,
                    'payment_due_at' => now()->addSeconds(OrderService::PAYMENT_TIMEOUT_SECONDS),
                    'status' => 'pending_payment',
                ]);

                foreach ($preparedItems as $itemData) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        ...$itemData,
                    ]);
                }

                // 4. Remove checked-out items from user's Cart
                CartItem::where('user_id', $user->id)
                    ->whereIn('id', $cartItems->pluck('id'))
                    ->delete();

                return $order->fresh(['items.review']);
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        return response()->json([
            'message' => 'Pesanan berhasil dibuat. Selesaikan pembayaran dalam 5 menit.',
            'order' => $this->orderService->formatOrder($order),
        ], 201);
    }

    public function pay(Request $request, string $orderCode): JsonResponse
    {
        $order = $request->user()
            ->orders()
            ->where('order_code', $orderCode)
            ->with('items')
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $order = $this->orderService->expirePendingOrderIfDue($order);
        if ($order->status === 'cancelled') {
            return response()->json([
                'message' => 'Waktu pembayaran sudah habis. Pesanan otomatis dibatalkan.',
                'order' => $this->orderService->formatOrder($order),
            ], 422);
        }

        if ($order->status !== 'pending_payment') {
            return response()->json([
                'message' => 'Pesanan ini sudah dibayar sebelumnya.',
                'order' => $this->orderService->formatOrder($order),
            ]);
        }

        $paidOrder = DB::transaction(function () use ($order) {
            $locked = Order::where('id', $order->id)->with('items')->lockForUpdate()->first();
            $locked->update([
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            foreach ($locked->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)
                        ->increment('sold_count', (int) $item->quantity);
                }
            }

            return $locked->fresh(['items.review']);
        });

        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi!',
            'order' => $this->orderService->formatOrder($paidOrder),
        ]);
    }

    public function cancel(Request $request, string $orderCode): JsonResponse
    {
        $order = $request->user()
            ->orders()
            ->where('order_code', $orderCode)
            ->with('items')
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status !== 'pending_payment') {
            return response()->json([
                'message' => 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.',
            ], 422);
        }

        $cancelled = $this->orderService->cancelOrder(
            $order,
            'Pesanan dibatalkan oleh pembeli.',
            ['pending_payment']
        );

        return response()->json([
            'message' => 'Pesanan berhasil dibatalkan. Stok varian telah dikembalikan.',
            'order' => $this->orderService->formatOrder($cancelled),
        ]);
    }

    public function complete(Request $request, string $orderCode): JsonResponse
    {
        $order = $request->user()
            ->orders()
            ->where('order_code', $orderCode)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status !== 'shipped') {
            return response()->json([
                'message' => 'Hanya pesanan berstatus Dikirim yang dapat dikonfirmasi selesai.',
            ], 422);
        }

        $order->update(['status' => 'completed']);

        return response()->json([
            'message' => 'Terima kasih! Pesanan telah dikonfirmasi selesai.',
            'order' => $this->orderService->formatOrder($order->fresh(['items.review'])),
        ]);
    }
}
