<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(): JsonResponse
    {
        $users = User::with([
            'addresses',
            'orders' => fn ($q) => $q->with(['items.review'])->latest('id'),
        ])
            ->orderByRaw("CASE WHEN role = 'admin' THEN 1 ELSE 0 END")
            ->latest('id')
            ->get()
            ->map(fn (User $u) => $this->formatUser($u))
            ->values();

        $pendingOrdersCount = Order::where('status', 'processing')->count();

        return response()->json([
            'data' => $users,
            'pending_orders_count' => $pendingOrdersCount,
        ]);
    }

    public function toggleStatus(Request $request, User $user): JsonResponse
    {
        if ($user->isAdmin()) {
            return response()->json([
                'message' => 'Akun administrator dilindungi dan tidak dapat disuspend.',
            ], 422);
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($user->status === 'active') {
            $reason = trim((string) ($validated['reason'] ?? '')) ?: 'Akun disuspend oleh administrator.';
            $user->update([
                'status' => 'suspended',
                'suspend_reason' => $reason,
            ]);
            // Immediately revoke active Sanctum API tokens for the suspended user
            $user->tokens()->delete();

            $message = "Akun \"{$user->name}\" berhasil disuspend.";
        } else {
            $user->update([
                'status' => 'active',
                'suspend_reason' => null,
            ]);

            $message = "Akun \"{$user->name}\" telah diaktifkan kembali.";
        }

        $fresh = $user->fresh(['addresses', 'orders.items.review']);

        return response()->json([
            'message' => $message,
            'user' => $this->formatUser($fresh),
        ]);
    }

    private function formatUser(User $user): array
    {
        $defaultAddress = $user->addresses->firstWhere('is_default', true) ?? $user->addresses->first();
        $orders = $user->orders->sortByDesc('id')->values();
        $validOrders = $orders->where('status', '!=', 'cancelled');

        $stats = [
            'orderCount' => $orders->count(),
            'completedCount' => $orders->where('status', 'completed')->count(),
            'totalSpent' => (int) $validOrders->sum('total_price'),
        ];

        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $joinedLabel = $user->created_at
            ? sprintf('%02d %s %d', $user->created_at->day, $monthNames[$user->created_at->month] ?? 'Jan', $user->created_at->year)
            : '-';

        $latestOrder = $orders->first();
        $lastActive = $latestOrder?->updated_at ?? $user->updated_at;
        $lastActiveLabel = $lastActive
            ? $lastActive->locale('id')->diffForHumans()
            : '-';

        $addressSummary = $defaultAddress
            ? trim(implode(', ', array_filter([
                $defaultAddress->address_line,
                $defaultAddress->district,
                $defaultAddress->city,
                $defaultAddress->province,
            ])))
            : 'Belum ada alamat tersimpan';

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone ?: '-',
            'role' => $user->role,
            'status' => $user->status ?: 'active',
            'suspend_reason' => $user->suspend_reason,
            'city' => $defaultAddress?->city ?: 'Indonesia',
            'address_summary' => $addressSummary,
            'joined_label' => $joinedLabel,
            'last_active_label' => $user->isAdmin() ? 'Pengelola Toko' : $lastActiveLabel,
            'stats' => $stats,
            'orders' => $orders->take(20)->map(fn (Order $o) => $this->orderService->formatOrder($o))->values()->all(),
        ];
    }
}
