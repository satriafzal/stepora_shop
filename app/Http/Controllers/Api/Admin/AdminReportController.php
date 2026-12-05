<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $rows = $this->buildCompletedSalesRows($request);
        $pendingOrdersCount = Order::where('status', 'processing')->count();

        $summary = [
            'count' => count($rows),
            'items_qty' => array_sum(array_column($rows, 'items_qty')),
            'subtotal' => array_sum(array_column($rows, 'subtotal')),
            'discount' => array_sum(array_column($rows, 'discount_amount')),
            'shipping' => array_sum(array_column($rows, 'shipping_cost')),
            'net_revenue' => array_sum(array_column($rows, 'total_price')),
        ];

        return response()->json([
            'data' => $rows,
            'summary' => $summary,
            'pending_orders_count' => $pendingOrdersCount,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->buildCompletedSalesRows($request);
        $stamp = now()->format('Y-m-d');
        $filename = "stepora-sales-report-{$stamp}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Excel opens Indonesian characters cleanly
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Tanggal',
                'Kode Order',
                'Customer',
                'Brand',
                'Produk',
                'Qty (Pasang)',
                'Metode Pembayaran',
                'Subtotal (Rp)',
                'Diskon (Rp)',
                'Ongkos Kirim (Rp)',
                'Total Bersih (Rp)',
            ]);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['date_iso'],
                    $row['order_code'],
                    $row['customer_name'],
                    $row['brand'],
                    $row['product_summary'],
                    $row['items_qty'],
                    $row['payment_method'],
                    $row['subtotal'],
                    $row['discount_amount'],
                    $row['shipping_cost'],
                    $row['total_price'],
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildCompletedSalesRows(Request $request): array
    {
        $query = Order::where('status', 'completed')
            ->with(['items.product.brand', 'user'])
            ->latest('created_at')
            ->latest('id');

        if ($request->filled('date_from')) {
            try {
                $from = Carbon::parse($request->query('date_from'))->startOfDay();
                $query->where('created_at', '>=', $from);
            } catch (\Throwable) {
                // ignore malformed date
            }
        }

        if ($request->filled('date_to')) {
            try {
                $to = Carbon::parse($request->query('date_to'))->endOfDay();
                $query->where('created_at', '<=', $to);
            } catch (\Throwable) {
                // ignore malformed date
            }
        }

        $payment = strtolower(trim((string) $request->query('payment', 'all')));
        if ($payment === 'qris') {
            $query->where('payment_type', 'qris');
        } elseif ($payment === 'va') {
            $query->where('payment_type', 'va');
        }

        $search = strtolower(trim((string) $request->query('search', '')));
        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

        $rows = $query->get()->map(function (Order $order) use ($monthNames) {
            $firstItem = $order->items->first();
            $brandName = $firstItem?->product?->brand?->name ?? $this->inferBrandName($firstItem?->product_name_snapshot ?? '');
            $itemsQty = (int) $order->items->sum('quantity');
            $created = $order->created_at ?? now();

            $customerName = is_array($order->address_snapshot)
                ? ($order->address_snapshot['recipient_name'] ?? $order->user?->name ?? 'Customer')
                : ($order->user?->name ?? 'Customer');

            return [
                'order_code' => $order->order_code,
                'date_iso' => $created->format('Y-m-d'),
                'date_label' => sprintf('%02d %s %d', $created->day, $monthNames[$created->month] ?? 'Jan', $created->year),
                'customer_name' => $customerName,
                'brand' => $brandName,
                'product_summary' => $firstItem?->product_name_snapshot ?? '-',
                'items_qty' => max(1, $itemsQty),
                'payment_type' => $order->payment_type ?: 'qris',
                'payment_method' => $order->payment_method ?: 'QRIS',
                'subtotal' => (int) $order->subtotal,
                'discount_amount' => (int) $order->discount_amount,
                'shipping_cost' => (int) $order->shipping_cost,
                'total_price' => (int) $order->total_price,
            ];
        });

        if ($search !== '') {
            $rows = $rows->filter(function (array $row) use ($search) {
                return str_contains(strtolower($row['order_code']), $search)
                    || str_contains(strtolower($row['customer_name']), $search)
                    || str_contains(strtolower($row['brand']), $search)
                    || str_contains(strtolower($row['product_summary']), $search);
            });
        }

        return $rows->values()->all();
    }

    private function inferBrandName(string $productName): string
    {
        $lower = strtolower($productName);
        if (str_contains($lower, 'nike') || str_contains($lower, 'pegasus')) {
            return 'Nike';
        }
        if (str_contains($lower, 'adidas') || str_contains($lower, 'ultraboost')) {
            return 'Adidas';
        }
        if (str_contains($lower, 'balance')) {
            return 'New Balance';
        }
        if (str_contains($lower, 'asics')) {
            return 'Asics';
        }
        if (str_contains($lower, 'converse') || str_contains($lower, 'chuck')) {
            return 'Converse';
        }

        return 'Stepora';
    }
}
