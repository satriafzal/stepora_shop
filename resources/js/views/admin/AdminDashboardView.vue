<template>
  <AdminLayout
    title="Dashboard"
    subtitle="Ringkasan performa toko, tren penjualan, stok menipis, dan pesanan terbaru."
    :pending-orders-count="ordersNeedProcessCount"
  >
    <div class="space-y-6">
      <!-- Section 1: 4 KPI Cards -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- 1. Omzet Bulan Ini -->
        <router-link
          to="/admin/reports"
          class="bg-white rounded-2xl border border-neutral-200/80 hover:border-[#212121]/40 p-5 shadow-xs space-y-3 transition-colors group"
        >
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-neutral-400 group-hover:text-[#212121] transition-colors">
              Omzet Bulan Ini
            </span>
            <div class="w-9 h-9 rounded-xl bg-[#f5f4f0] flex items-center justify-center text-[#212121]">
              <Wallet class="w-4 h-4" />
            </div>
          </div>
          <div>
            <p class="text-xl sm:text-2xl font-bold tracking-tight text-[#212121]">
              {{ formatRupiah(monthlyRevenue) }}
            </p>
            <div class="flex items-center justify-between gap-2 mt-2">
              <span class="text-[11px] text-neutral-500">
                Hari ini: <strong class="text-[#212121]">{{ formatRupiah(todayRevenue) }}</strong>
              </span>
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                <TrendingUp class="w-3 h-3" />
                +18.4%
              </span>
            </div>
          </div>
        </router-link>

        <!-- 2. Total Pesanan -->
        <router-link
          to="/admin/orders"
          class="bg-white rounded-2xl border border-neutral-200/80 hover:border-[#212121]/40 p-5 shadow-xs space-y-3 transition-colors group"
        >
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-neutral-400 group-hover:text-[#212121] transition-colors">
              Total Pesanan
            </span>
            <div class="w-9 h-9 rounded-xl bg-[#f5f4f0] flex items-center justify-center text-[#212121]">
              <ShoppingCart class="w-4 h-4" />
            </div>
          </div>
          <div>
            <p class="text-xl sm:text-2xl font-bold tracking-tight text-[#212121]">
              {{ totalOrdersDisplay }}
            </p>
            <div class="flex items-center justify-between gap-2 mt-2 text-[11px] text-neutral-500">
              <span>Hari ini: <strong class="text-[#212121]">{{ todayOrdersCount }}</strong></span>
              <span>Selesai: <strong class="text-emerald-700">{{ completedOrdersCount }}</strong></span>
            </div>
          </div>
        </router-link>

        <!-- 3. Perlu Diproses -->
        <router-link
          to="/admin/orders?status=processing"
          class="bg-white rounded-2xl border border-neutral-200/80 hover:border-amber-400 p-5 shadow-xs space-y-3 transition-colors group"
        >
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-neutral-400 group-hover:text-[#212121] transition-colors">
              Perlu Diproses
            </span>
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center text-amber-700">
              <Clock class="w-4 h-4" />
            </div>
          </div>
          <div>
            <div class="flex items-baseline gap-2">
              <p class="text-xl sm:text-2xl font-bold tracking-tight text-[#212121]">
                {{ processingOrdersCount }}
              </p>
              <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold uppercase">
                Siap Kirim
              </span>
            </div>
            <p class="text-[11px] text-neutral-500 mt-2">
              Menunggu bayar: <strong class="text-[#212121]">{{ pendingPaymentCount }}</strong> pesanan
            </p>
          </div>
        </router-link>

        <!-- 4. Total Customer -->
        <router-link
          to="/admin/users"
          class="bg-white rounded-2xl border border-neutral-200/80 hover:border-[#212121]/40 p-5 shadow-xs space-y-3 transition-colors group"
        >
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-neutral-400 group-hover:text-[#212121] transition-colors">
              Total Customer
            </span>
            <div class="w-9 h-9 rounded-xl bg-[#f5f4f0] flex items-center justify-center text-[#212121]">
              <Users class="w-4 h-4" />
            </div>
          </div>
          <div>
            <p class="text-xl sm:text-2xl font-bold tracking-tight text-[#212121]">
              1,248
            </p>
            <div class="flex items-center justify-between gap-2 mt-2">
              <span class="text-[11px] text-neutral-500">Akun aktif terverifikasi</span>
              <span class="px-2 py-0.5 rounded-full bg-[#f5f4f0] text-[#212121] text-[10px] font-bold">
                +24 minggu ini
              </span>
            </div>
          </div>
        </router-link>
      </section>

      <!-- Section 2: Sales Chart (8 Cols) + Low-Stock Alert (4 Cols) -->
      <section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
        <!-- Grafik Tren Penjualan -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-neutral-100 pb-4">
            <div>
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Tren Penjualan
              </h2>
              <p class="text-xs text-neutral-500 mt-0.5">
                Ringkasan omzet dan volume transaksi berdasarkan rentang waktu.
              </p>
            </div>

            <div class="inline-flex items-center p-1 rounded-full bg-[#f5f4f0] self-start sm:self-auto">
              <button
                v-for="tab in chartRanges"
                :key="tab.key"
                type="button"
                @click="selectChartRange(tab.key)"
                class="px-3.5 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase transition-colors cursor-pointer"
                :class="
                  activeRange === tab.key
                    ? 'bg-[#212121] text-white'
                    : 'text-neutral-500 hover:text-[#212121]'
                "
              >
                {{ tab.label }}
              </button>
            </div>
          </div>

          <!-- Period Summary + Interactive Highlight -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-[#f5f4f0] rounded-xl p-4">
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Total Periode
              </p>
              <p class="text-sm sm:text-base font-bold text-[#212121] mt-0.5">
                {{ formatRupiah(periodSummary.total) }}
              </p>
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Rata-Rata / Titik
              </p>
              <p class="text-sm sm:text-base font-bold text-[#212121] mt-0.5">
                {{ formatRupiah(periodSummary.average) }}
              </p>
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Detail ({{ activePoint.label }})
              </p>
              <p class="text-sm sm:text-base font-bold text-[#212121] mt-0.5">
                {{ formatRupiah(activePoint.revenue) }}
                <span class="text-[11px] font-medium text-neutral-500">({{ activePoint.orders }} trx)</span>
              </p>
            </div>
          </div>

          <!-- Vertical Bar Chart -->
          <div class="pt-4">
            <div class="h-56 flex items-end gap-2 sm:gap-3 border-b border-neutral-200/70 pb-3">
              <button
                v-for="(point, idx) in activeSeries"
                :key="point.label"
                type="button"
                @mouseenter="selectedBarIndex = idx"
                @click="selectedBarIndex = idx"
                class="flex-1 h-full flex flex-col justify-end items-center gap-2 group cursor-pointer focus:outline-none"
              >
                <span
                  class="text-[10px] font-bold transition-opacity whitespace-nowrap hidden sm:block"
                  :class="selectedBarIndex === idx ? 'opacity-100 text-[#212121]' : 'opacity-0 group-hover:opacity-100 text-neutral-500'"
                >
                  {{ formatCompactRupiah(point.revenue) }}
                </span>
                <div class="w-full flex-1 flex items-end justify-center">
                  <div
                    class="w-full max-w-[36px] rounded-t-lg transition-all duration-300"
                    :class="
                      selectedBarIndex === idx
                        ? 'bg-[#212121]'
                        : 'bg-[#212121]/20 group-hover:bg-[#212121]/60'
                    "
                    :style="{ height: `${Math.max(12, Math.round((point.revenue / maxBarRevenue) * 100))}%` }"
                  ></div>
                </div>
              </button>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 pt-2.5">
              <span
                v-for="(point, idx) in activeSeries"
                :key="`${point.label}-lbl`"
                class="flex-1 text-center text-[10px] font-semibold uppercase tracking-wider truncate"
                :class="selectedBarIndex === idx ? 'text-[#212121] font-bold' : 'text-neutral-400'"
              >
                {{ point.label }}
              </span>
            </div>
          </div>
        </div>

        <!-- Low-Stock Alert -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs flex flex-col">
          <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <TriangleAlert class="w-4 h-4" />
              </div>
              <div>
                <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                  Low-Stock Alert
                </h2>
                <p class="text-[11px] text-neutral-500">Varian dengan stok &le; 5 pasang</p>
              </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
              <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold">
                {{ lowStockAlerts.length }} Item
              </span>
              <router-link
                to="/admin/products?stock=low"
                class="inline-flex items-center gap-0.5 text-[11px] font-bold text-[#212121] hover:opacity-70 transition-opacity"
                title="Kelola semua produk stok menipis"
              >
                <span>Kelola</span>
                <ArrowUpRight class="w-3.5 h-3.5" />
              </router-link>
            </div>
          </div>

          <div v-if="lowStockAlerts.length === 0" class="flex-1 flex flex-col items-center justify-center py-10 text-center space-y-2">
            <p class="text-xs font-bold text-[#212121] uppercase">Semua Stok Aman</p>
            <p class="text-xs text-neutral-500">Tidak ada ukuran dengan stok di bawah 5 pasang.</p>
          </div>

          <div v-else class="divide-y divide-neutral-100 overflow-y-auto max-h-[340px] pr-1 mt-2">
            <div
              v-for="item in lowStockAlerts"
              :key="item.key"
              class="py-3 flex items-center justify-between gap-3"
            >
              <router-link
                :to="{ path: '/admin/products', query: { q: item.name } }"
                class="flex items-center gap-3 min-w-0 group"
              >
                <img
                  :src="item.image"
                  :alt="item.name"
                  class="w-11 h-11 rounded-xl object-cover shrink-0 bg-[#f5f4f0]"
                />
                <div class="min-w-0">
                  <p class="text-xs font-bold text-[#212121] group-hover:underline truncate uppercase">{{ item.name }}</p>
                  <p class="text-[11px] text-neutral-500 truncate">
                    {{ item.brand }} &bull; {{ item.color }} &bull; EU {{ item.size }}
                  </p>
                </div>
              </router-link>

              <div class="flex flex-col items-end gap-1.5 shrink-0">
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                  :class="item.stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-900'"
                >
                  {{ item.stock === 0 ? 'Habis' : `Sisa ${item.stock}` }}
                </span>
                <button
                  type="button"
                  @click="restockVariant(item.key)"
                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#212121] text-white text-[10px] font-bold uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
                >
                  <Plus class="w-3 h-3" />
                  <span>5 Stok</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 3: Top 5 Sneakers Terlaris (5 Cols) + Pesanan Terbaru (7 Cols) -->
      <section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Top 5 Sneakers Terlaris -->
        <div class="xl:col-span-5 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
            <div>
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Top 5 Sneakers Terlaris
              </h2>
              <p class="text-[11px] text-neutral-500 mt-0.5">Berdasarkan total unit terjual</p>
            </div>
            <span class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">
              Best Sellers
            </span>
          </div>

          <div class="space-y-4">
            <div
              v-for="(product, idx) in topProducts"
              :key="product.id"
              class="space-y-2"
            >
              <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-6 text-xs font-mono font-bold text-neutral-400 shrink-0">
                    #0{{ idx + 1 }}
                  </span>
                  <img
                    :src="product.image"
                    :alt="product.name"
                    class="w-11 h-11 rounded-xl object-cover shrink-0 bg-[#f5f4f0]"
                  />
                  <div class="min-w-0">
                    <p class="text-xs font-bold text-[#212121] truncate uppercase">{{ product.name }}</p>
                    <p class="text-[11px] text-neutral-500">{{ product.brand }}</p>
                  </div>
                </div>

                <div class="text-right shrink-0">
                  <p class="text-xs font-bold text-[#212121]">{{ product.soldCount }} terjual</p>
                  <p class="text-[11px] text-neutral-500">{{ formatRupiah(product.revenue) }}</p>
                </div>
              </div>

              <div class="h-1.5 w-full rounded-full bg-[#f5f4f0] overflow-hidden">
                <div
                  class="h-full rounded-full bg-[#212121] transition-all duration-500"
                  :style="{ width: `${Math.round((product.soldCount / maxTopSold) * 100)}%` }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="xl:col-span-7 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
            <div>
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Pesanan Terbaru
              </h2>
              <p class="text-[11px] text-neutral-500 mt-0.5">
                Transaksi terkini dari pelanggan storefront
              </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
              <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0] text-[#212121] text-[10px] font-bold">
                {{ orders.length }} Transaksi
              </span>
              <router-link
                to="/admin/orders"
                class="inline-flex items-center gap-0.5 text-[11px] font-bold text-[#212121] hover:opacity-70 transition-opacity"
              >
                <span>Semua Pesanan</span>
                <ArrowUpRight class="w-3.5 h-3.5" />
              </router-link>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="border-b border-neutral-100 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  <th class="pb-3 pr-4">Kode Order</th>
                  <th class="pb-3 pr-4">Customer</th>
                  <th class="pb-3 pr-4">Item</th>
                  <th class="pb-3 pr-4">Pembayaran</th>
                  <th class="pb-3 pr-4">Total</th>
                  <th class="pb-3 text-right">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-neutral-100">
                <tr v-for="order in recentOrders" :key="order.order_code" class="hover:bg-[#f5f4f0]/60 transition-colors">
                  <td class="py-3.5 pr-4 font-mono font-bold text-[#212121] whitespace-nowrap">
                    <router-link
                      :to="{ path: '/admin/orders', query: { q: order.order_code } }"
                      class="hover:underline"
                    >
                      {{ order.order_code }}
                    </router-link>
                  </td>
                  <td class="py-3.5 pr-4">
                    <p class="font-semibold text-[#212121] whitespace-nowrap">
                      {{ order.address_snapshot?.recipient_name || 'Customer' }}
                    </p>
                    <p class="text-[10px] text-neutral-400">{{ order.created_label || 'Baru saja' }}</p>
                  </td>
                  <td class="py-3.5 pr-4 max-w-[190px]">
                    <p class="font-medium text-[#212121] truncate uppercase">
                      {{ order.items?.[0]?.product_name_snapshot || '-' }}
                    </p>
                    <p v-if="(order.items?.length || 0) > 1" class="text-[10px] text-neutral-400">
                      +{{ order.items.length - 1 }} item lainnya
                    </p>
                  </td>
                  <td class="py-3.5 pr-4 text-neutral-600 whitespace-nowrap">
                    {{ order.payment_method }}
                  </td>
                  <td class="py-3.5 pr-4 font-bold text-[#212121] whitespace-nowrap">
                    {{ formatRupiah(order.total_price) }}
                  </td>
                  <td class="py-3.5 text-right whitespace-nowrap">
                    <span
                      class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                      :class="statusMeta(order.status).badgeClass"
                    >
                      {{ statusMeta(order.status).label }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>

    <!-- Restock Feedback Toast -->
    <div
      v-if="toastText"
      class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium"
    >
      {{ toastText }}
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import {
  ArrowUpRight,
  Clock,
  Plus,
  ShoppingCart,
  TrendingUp,
  TriangleAlert,
  Users,
  Wallet,
} from '../../icons';
import { CATALOG_SNEAKERS } from '../../data/sneakers';
import { ORDER_STATUS_META, loadOrders } from '../../data/orders';
import { formatRupiah } from '../../utils/formatters';

const orders = ref(loadOrders());

// Reactive stock inventory copy so quick restock works immediately in UI
const stockInventory = ref(
  CATALOG_SNEAKERS.flatMap((product) => {
    const primaryVariant = product.variants[0] || {};
    return product.sizes.map((sizeObj) => ({
      key: `${product.id}-${sizeObj.eu}`,
      name: product.name,
      brand: product.brand,
      color: primaryVariant.color || 'Default',
      image: primaryVariant.image || '',
      size: sizeObj.eu,
      stock: sizeObj.stock,
    }));
  })
);

const toastText = ref('');
let toastTimer = null;

// KPI Metrics
const validOrders = computed(() =>
  orders.value.filter((o) => o.status !== 'cancelled')
);

const monthlyRevenue = computed(() => {
  const baselineMonthly = 184500000;
  const orderSum = validOrders.value.reduce((acc, o) => acc + (o.total_price || 0), 0);
  return baselineMonthly + orderSum;
});

const todayRevenue = computed(() => {
  const todayOrderSum = validOrders.value
    .slice(0, 2)
    .reduce((acc, o) => acc + (o.total_price || 0), 0);
  return 6850000 + todayOrderSum;
});

const totalOrdersDisplay = computed(() => 142 + orders.value.length);
const todayOrdersCount = computed(() => 8 + Math.min(orders.value.length, 4));
const completedOrdersCount = computed(
  () => 124 + orders.value.filter((o) => o.status === 'completed').length
);
const processingOrdersCount = computed(
  () => orders.value.filter((o) => o.status === 'processing').length
);
const pendingPaymentCount = computed(
  () => orders.value.filter((o) => o.status === 'pending_payment').length
);
const ordersNeedProcessCount = computed(() => processingOrdersCount.value);

// Chart Data & Interactivity
const chartRanges = [
  { key: '7d', label: '7 Hari' },
  { key: '30d', label: '30 Hari' },
  { key: '12m', label: '12 Bulan' },
];

const chartDataMap = {
  '7d': [
    { label: 'Sen', revenue: 12400000, orders: 9 },
    { label: 'Sel', revenue: 15800000, orders: 11 },
    { label: 'Rab', revenue: 11200000, orders: 8 },
    { label: 'Kam', revenue: 19600000, orders: 14 },
    { label: 'Jum', revenue: 24300000, orders: 17 },
    { label: 'Sab', revenue: 29800000, orders: 21 },
    { label: 'Min', revenue: 26500000, orders: 18 },
  ],
  '30d': [
    { label: 'Mgg 1', revenue: 42800000, orders: 31 },
    { label: 'Mgg 2', revenue: 48600000, orders: 36 },
    { label: 'Mgg 3', revenue: 39200000, orders: 28 },
    { label: 'Mgg 4', revenue: 58900000, orders: 43 },
  ],
  '12m': [
    { label: 'Jan', revenue: 112000000, orders: 82 },
    { label: 'Feb', revenue: 124000000, orders: 91 },
    { label: 'Mar', revenue: 138000000, orders: 98 },
    { label: 'Apr', revenue: 129000000, orders: 94 },
    { label: 'Mei', revenue: 154000000, orders: 110 },
    { label: 'Jun', revenue: 162000000, orders: 118 },
    { label: 'Jul', revenue: 149000000, orders: 105 },
    { label: 'Agu', revenue: 171000000, orders: 124 },
    { label: 'Sep', revenue: 166000000, orders: 119 },
    { label: 'Okt', revenue: 179000000, orders: 131 },
    { label: 'Nov', revenue: 192000000, orders: 142 },
    { label: 'Des', revenue: 210000000, orders: 154 },
  ],
};

const activeRange = ref('7d');
const selectedBarIndex = ref(5);

const activeSeries = computed(() => chartDataMap[activeRange.value] || chartDataMap['7d']);
const maxBarRevenue = computed(() =>
  Math.max(...activeSeries.value.map((p) => p.revenue), 1)
);
const activePoint = computed(
  () => activeSeries.value[selectedBarIndex.value] || activeSeries.value[0]
);
const periodSummary = computed(() => {
  const total = activeSeries.value.reduce((acc, p) => acc + p.revenue, 0);
  const average = Math.round(total / Math.max(activeSeries.value.length, 1));
  return { total, average };
});

function selectChartRange(rangeKey) {
  activeRange.value = rangeKey;
  const series = chartDataMap[rangeKey] || [];
  selectedBarIndex.value = Math.max(series.length - 1, 0);
}

function formatCompactRupiah(val) {
  if (val >= 1000000) {
    return `${(val / 1000000).toFixed(1).replace('.0', '')} jt`;
  }
  return formatRupiah(val);
}

// Low-Stock Alerts (stock <= 5)
const lowStockAlerts = computed(() =>
  stockInventory.value
    .filter((item) => item.stock <= 5)
    .sort((a, b) => a.stock - b.stock)
);

function restockVariant(key) {
  const target = stockInventory.value.find((item) => item.key === key);
  if (!target) {
    return;
  }
  target.stock += 5;
  showToast(`Stok ${target.name} (EU ${target.size}) ditambah +5 (Total: ${target.stock})`);
}

// Top 5 Best Sellers
const topProducts = computed(() =>
  [...CATALOG_SNEAKERS]
    .sort((a, b) => (b.soldCount || 0) - (a.soldCount || 0))
    .slice(0, 5)
    .map((p) => ({
      id: p.id,
      name: p.name,
      brand: p.brand,
      soldCount: p.soldCount || 0,
      revenue: (p.soldCount || 0) * p.price,
      image: p.variants?.[0]?.image || '',
    }))
);

const maxTopSold = computed(() =>
  Math.max(...topProducts.value.map((p) => p.soldCount), 1)
);

// Recent Orders
const recentOrders = computed(() => orders.value.slice(0, 6));

function statusMeta(status) {
  return ORDER_STATUS_META[status] || ORDER_STATUS_META.pending_payment;
}

function showToast(msg) {
  toastText.value = msg;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, 3000);
}
</script>
