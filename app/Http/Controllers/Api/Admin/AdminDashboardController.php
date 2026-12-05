<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(): JsonResponse
    {
        $this->orderService->expireOverdueOrdersForUser();

        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfToday = $now->copy()->startOfDay();
        $startOfWeek = $now->copy()->subDays(7);

        // KPI Orders
        $allOrders = Order::with(['items.review', 'user'])->latest('id')->get();
        $validOrders = $allOrders->where('status', '!=', 'cancelled');

        $monthlyRevenue = (int) $validOrders
            ->filter(fn (Order $o) => $o->created_at && $o->created_at->gte($startOfMonth))
            ->sum('total_price');

        $todayRevenue = (int) $validOrders
            ->filter(fn (Order $o) => $o->created_at && $o->created_at->gte($startOfToday))
            ->sum('total_price');

        $totalOrders = $allOrders->count();
        $todayOrders = $allOrders
            ->filter(fn (Order $o) => $o->created_at && $o->created_at->gte($startOfToday))
            ->count();
        $completedOrders = $allOrders->where('status', 'completed')->count();
        $processingOrders = $allOrders->where('status', 'processing')->count();
        $pendingPaymentOrders = $allOrders->where('status', 'pending_payment')->count();

        // KPI Customers
        $totalCustomers = User::where('role', 'user')->count();
        $newCustomersWeek = User::where('role', 'user')
            ->where('created_at', '>=', $startOfWeek)
            ->count();

        // Sales Chart Series (7d, 30d, 12m) from real SQLite orders
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $series7d = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $dayOrders = $validOrders->filter(fn (Order $o) => $o->created_at && $o->created_at->isSameDay($day));
            $series7d[] = [
                'label' => $dayNames[$day->dayOfWeek] . ' ' . $day->format('d'),
                'revenue' => (int) $dayOrders->sum('total_price'),
                'orders' => $dayOrders->count(),
            ];
        }

        $series30d = [];
        for ($w = 3; $w >= 0; $w--) {
            $rangeEnd = $now->copy()->subDays($w * 7)->endOfDay();
            $rangeStart = $rangeEnd->copy()->subDays(6)->startOfDay();
            $weekOrders = $validOrders->filter(
                fn (Order $o) => $o->created_at && $o->created_at->between($rangeStart, $rangeEnd)
            );
            $series30d[] = [
                'label' => 'Mgg ' . (4 - $w),
                'revenue' => (int) $weekOrders->sum('total_price'),
                'orders' => $weekOrders->count(),
            ];
        }

        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $series12m = [];
        for ($m = 11; $m >= 0; $m--) {
            $monthDate = Carbon::now()->startOfMonth()->subMonths($m);
            $monthOrders = $validOrders->filter(
                fn (Order $o) => $o->created_at && $o->created_at->year === $monthDate->year && $o->created_at->month === $monthDate->month
            );
            $series12m[] = [
                'label' => $monthNames[$monthDate->month],
                'revenue' => (int) $monthOrders->sum('total_price'),
                'orders' => $monthOrders->count(),
            ];
        }

        // Low-Stock Alerts (variant stock <= 5 on active products)
        $lowStockVariants = ProductVariant::where('is_active', true)
            ->where('stock', '<=', 5)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->with(['product.brand', 'product.images'])
            ->orderBy('stock')
            ->orderBy('id')
            ->limit(25)
            ->get()
            ->map(function (ProductVariant $v) {
                $product = $v->product;
                $images = $product?->images ?? collect();
                $colorImg = $images
                    ->first(fn ($img) => strcasecmp((string) $img->color_tag, (string) $v->color) === 0)
                    ?->image_url;
                $primaryImg = $images->firstWhere('is_primary', true)?->image_url
                    ?? $images->first()?->image_url
                    ?? 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=400&q=80';

                return [
                    'id' => $v->id,
                    'key' => (string) $v->id,
                    'sku' => $v->sku,
                    'name' => $product?->name ?? 'Sneakers',
                    'brand' => $product?->brand?->name ?? 'Stepora',
                    'color' => $v->color,
                    'type_variant' => $v->type_variant,
                    'size' => $v->size,
                    'stock' => (int) $v->stock,
                    'image' => $colorImg ?? $primaryImg,
                ];
            })
            ->values();

        // Top 5 Sneakers Terlaris
        $topProducts = Product::where('is_active', true)
            ->with(['brand', 'images'])
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get()
            ->map(function (Product $p) {
                $primaryImg = $p->images->firstWhere('is_primary', true)?->image_url
                    ?? $p->images->first()?->image_url
                    ?? 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=400&q=80';

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'brand' => $p->brand?->name ?? 'Stepora',
                    'soldCount' => (int) $p->sold_count,
                    'revenue' => (int) $p->sold_count * (int) $p->base_price,
                    'image' => $primaryImg,
                ];
            })
            ->values();

        // Recent 6 Orders
        $recentOrders = $allOrders
            ->take(6)
            ->map(fn (Order $o) => $this->orderService->formatOrder($o))
            ->values();

        return response()->json([
            'kpis' => [
                'monthly_revenue' => $monthlyRevenue,
                'today_revenue' => $todayRevenue,
                'total_orders' => $totalOrders,
                'today_orders' => $todayOrders,
                'completed_orders' => $completedOrders,
                'processing_orders' => $processingOrders,
                'pending_payment_orders' => $pendingPaymentOrders,
                'total_customers' => $totalCustomers,
                'new_customers_week' => $newCustomersWeek,
            ],
            'charts' => [
                '7d' => $series7d,
                '30d' => $series30d,
                '12m' => $series12m,
            ],
            'low_stock' => $lowStockVariants,
            'top_products' => $topProducts,
            'recent_orders' => $recentOrders,
        ]);
    }

    public function restockVariant(Request $request, ProductVariant $variant): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $amount = (int) ($validated['amount'] ?? 5);
        $variant->increment('stock', $amount);
        $variant->refresh();

        return response()->json([
            'message' => "Stok {$variant->product?->name} ({$variant->color}, EU {$variant->size}) ditambah +{$amount} (Total: {$variant->stock}).",
            'variant' => [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'stock' => (int) $variant->stock,
            ],
        ]);
    }
}
