<template>
  <AdminLayout
    title="Laporan Penjualan"
    subtitle="Rekap transaksi selesai berdasarkan rentang tanggal beserta export CSV dan cetak laporan."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="printReport"
          :disabled="filteredSales.length === 0"
          class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-neutral-300 bg-white hover:border-[#212121] disabled:opacity-40 text-[#212121] text-[11px] font-bold tracking-[0.12em] uppercase transition-colors cursor-pointer"
        >
          <Printer class="w-3.5 h-3.5" />
          <span class="hidden sm:inline">Cetak / PDF</span>
        </button>

        <button
          type="button"
          @click="exportCsv"
          :disabled="filteredSales.length === 0"
          class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 disabled:opacity-40 transition-colors cursor-pointer shadow-xs"
        >
          <Download class="w-3.5 h-3.5" />
          <span>Export CSV</span>
        </button>
      </div>
    </template>

    <div class="space-y-6">
      <!-- Filter Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex flex-wrap items-center gap-1.5">
            <button
              v-for="preset in datePresets"
              :key="preset.key"
              type="button"
              @click="applyDatePreset(preset.key)"
              class="px-3.5 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase transition-colors cursor-pointer"
              :class="
                activePreset === preset.key
                  ? 'bg-[#212121] text-white'
                  : 'bg-[#f5f4f0] text-neutral-600 hover:text-[#212121]'
              "
            >
              {{ preset.label }}
            </button>
          </div>

          <span class="text-[11px] text-neutral-500">
            Hanya menghitung transaksi berstatus <strong class="text-emerald-700">Selesai</strong>
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
          <div class="lg:col-span-4 relative">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari kode order, customer, atau brand..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="lg:col-span-3 flex items-center gap-2">
            <span class="text-[11px] font-semibold text-neutral-400 shrink-0">Dari</span>
            <input
              v-model="dateFrom"
              type="date"
              @change="activePreset = 'custom'"
              class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="lg:col-span-3 flex items-center gap-2">
            <span class="text-[11px] font-semibold text-neutral-400 shrink-0">Sampai</span>
            <input
              v-model="dateTo"
              type="date"
              @change="activePreset = 'custom'"
              class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="lg:col-span-2 flex items-center gap-2">
            <select
              v-model="paymentFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Metode</option>
              <option value="qris">QRIS</option>
              <option value="va">Virtual Account</option>
            </select>
          </div>
        </div>

        <div v-if="hasActiveFilters" class="flex items-center justify-between text-[11px] text-neutral-500 pt-1">
          <span>
            Menampilkan <strong class="text-[#212121]">{{ filteredSales.length }}</strong> transaksi selesai
          </span>
          <button
            type="button"
            @click="resetFilters"
            class="font-bold text-[#212121] underline underline-offset-4 cursor-pointer"
          >
            Reset Filter
          </button>
        </div>
      </section>

      <!-- 4 Compact Summary KPI Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Transaksi Selesai
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ filteredSales.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Rata-rata order: <strong class="text-[#212121]">{{ formatRupiah(averageOrderValue) }}</strong>
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Item Terjual
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ summaryTotals.itemsQty }} <span class="text-xs font-semibold text-neutral-500">pasang</span>
          </p>
          <p class="text-[11px] text-neutral-500">
            Akumulasi seluruh ukuran SKU
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-amber-700">
            Total Diskon Voucher
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ formatRupiah(summaryTotals.discount) }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Potongan promo terpakai
          </p>
        </div>

        <div class="bg-[#212121] text-white rounded-2xl border border-[#212121] p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-white/70">
            Pendapatan Bersih
          </p>
          <p class="text-xl sm:text-2xl font-bold text-white">
            {{ formatRupiah(summaryTotals.netRevenue) }}
          </p>
          <p class="text-[11px] text-white/75">
            Sudah termasuk ongkir &amp; potong diskon
          </p>
        </div>
      </section>

      <!-- 2 Visual Breakdown Cards -->
      <section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
        <!-- Pendapatan per Brand (7 Cols) -->
        <div class="xl:col-span-7 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
            <div>
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Pendapatan per Brand
              </h2>
              <p class="text-[11px] text-neutral-500 mt-0.5">
                Kontribusi omzet dan unit terjual per merek sneakers
              </p>
            </div>
            <ChartColumn class="w-4 h-4 text-neutral-400" />
          </div>

          <div v-if="brandBreakdown.length === 0" class="py-10 text-center text-xs text-neutral-400">
            Belum ada data pada rentang filter ini.
          </div>

          <div v-else class="space-y-4">
            <div v-for="row in brandBreakdown" :key="row.brand" class="space-y-1.5">
              <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                  <span class="font-bold text-[#212121]">{{ row.brand }}</span>
                  <span class="text-[11px] text-neutral-500">&bull; {{ row.qty }} pasang</span>
                </div>
                <span class="font-bold text-[#212121]">{{ formatRupiah(row.revenue) }}</span>
              </div>

              <div class="h-2 w-full rounded-full bg-[#f5f4f0] overflow-hidden">
                <div
                  class="h-full rounded-full bg-[#212121] transition-all duration-500"
                  :style="{ width: `${Math.round((row.revenue / maxBrandRevenue) * 100)}%` }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ringkasan Keuangan & Metode Bayar (5 Cols) -->
        <div class="xl:col-span-5 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-5">
          <div class="space-y-4">
            <div class="border-b border-neutral-100 pb-4">
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Ringkasan Keuangan &amp; Metode Bayar
              </h2>
              <p class="text-[11px] text-neutral-500 mt-0.5">
                Rekapitulasi nilai bruto, potongan promo, dan metode pembayaran
              </p>
            </div>

            <!-- Payment Split -->
            <div class="grid grid-cols-2 gap-3">
              <div class="p-3.5 rounded-xl bg-[#f5f4f0] space-y-1">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  QRIS Instan
                </p>
                <p class="text-base font-bold text-[#212121]">
                  {{ paymentSplit.qrisCount }} <span class="text-xs font-medium text-neutral-500">({{ paymentSplit.qrisPct }}%)</span>
                </p>
                <p class="text-[11px] text-neutral-600">{{ formatRupiah(paymentSplit.qrisTotal) }}</p>
              </div>

              <div class="p-3.5 rounded-xl bg-[#f5f4f0] space-y-1">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  Virtual Account
                </p>
                <p class="text-base font-bold text-[#212121]">
                  {{ paymentSplit.vaCount }} <span class="text-xs font-medium text-neutral-500">({{ paymentSplit.vaPct }}%)</span>
                </p>
                <p class="text-[11px] text-neutral-600">{{ formatRupiah(paymentSplit.vaTotal) }}</p>
              </div>
            </div>
          </div>

          <!-- Financial Breakdown Lines -->
          <div class="space-y-2.5 text-xs border-t border-neutral-100 pt-4">
            <div class="flex justify-between text-neutral-600">
              <span>Subtotal Produk Kotor</span>
              <span class="font-semibold text-[#212121]">{{ formatRupiah(summaryTotals.subtotal) }}</span>
            </div>
            <div class="flex justify-between text-emerald-700">
              <span>Total Diskon Voucher</span>
              <span class="font-bold">-{{ formatRupiah(summaryTotals.discount) }}</span>
            </div>
            <div class="flex justify-between text-neutral-600">
              <span>Total Ongkos Kirim</span>
              <span class="font-semibold text-[#212121]">{{ formatRupiah(summaryTotals.shipping) }}</span>
            </div>
            <div class="pt-3 border-t border-neutral-200 flex items-baseline justify-between">
              <span class="font-bold uppercase tracking-wider text-[#212121]">Total Pendapatan Bersih</span>
              <span class="text-base font-bold text-[#212121]">{{ formatRupiah(summaryTotals.netRevenue) }}</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Completed Transactions Table -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-neutral-100 flex items-center justify-between gap-3">
          <div>
            <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
              Rekap Transaksi Selesai
            </h2>
            <p class="text-[11px] text-neutral-500 mt-0.5">
              Rincian transaksi per order yang ikut diekspor ke CSV
            </p>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0] text-[#212121] text-[10px] font-bold">
            {{ filteredSales.length }} Baris
          </span>
        </div>

        <div v-if="filteredSales.length === 0" class="py-16 px-6 text-center space-y-3">
          <p class="text-sm font-bold text-[#212121] uppercase">Tidak Ada Transaksi Selesai</p>
          <p class="text-xs text-neutral-500">Coba ubah rentang tanggal atau filter pencarian di atas.</p>
          <button
            type="button"
            @click="resetFilters"
            class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
          >
            Tampilkan Semua Data
          </button>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Tanggal</th>
                <th class="py-3.5 px-4">Kode Order</th>
                <th class="py-3.5 px-4">Customer</th>
                <th class="py-3.5 px-4">Produk &amp; Qty</th>
                <th class="py-3.5 px-4">Metode Bayar</th>
                <th class="py-3.5 px-4 text-right">Subtotal</th>
                <th class="py-3.5 px-4 text-right">Diskon</th>
                <th class="py-3.5 px-4 text-right">Ongkir</th>
                <th class="py-3.5 px-5 text-right">Total Bersih</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr
                v-for="row in filteredSales"
                :key="row.order_code"
                class="hover:bg-[#f5f4f0]/60 transition-colors"
              >
                <td class="py-3.5 px-5 whitespace-nowrap text-neutral-600">
                  {{ row.date_label }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-[#212121]">
                  {{ row.order_code }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-[#212121]">
                  {{ row.customer_name }}
                </td>
                <td class="py-3.5 px-4 max-w-[230px]">
                  <p class="font-medium text-[#212121] truncate uppercase">{{ row.product_summary }}</p>
                  <p class="text-[11px] text-neutral-400">{{ row.brand }} &bull; {{ row.items_qty }} pasang</p>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-neutral-600">
                  {{ row.payment_method }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-right text-neutral-600">
                  {{ formatRupiah(row.subtotal) }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-right text-emerald-700 font-semibold">
                  {{ row.discount_amount > 0 ? `-${formatRupiah(row.discount_amount)}` : '-' }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-right text-neutral-600">
                  {{ row.shipping_cost === 0 ? 'Gratis' : formatRupiah(row.shipping_cost) }}
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-right font-bold text-[#212121]">
                  {{ formatRupiah(row.total_price) }}
                </td>
              </tr>
            </tbody>

            <tfoot class="bg-[#faf9f6] border-t-2 border-neutral-200 font-bold text-xs text-[#212121]">
              <tr>
                <td colspan="5" class="py-3.5 px-5 uppercase tracking-wider">
                  Total Periode Terfilter ({{ summaryTotals.itemsQty }} pasang)
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  {{ formatRupiah(summaryTotals.subtotal) }}
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap text-emerald-700">
                  -{{ formatRupiah(summaryTotals.discount) }}
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  {{ formatRupiah(summaryTotals.shipping) }}
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap text-sm">
                  {{ formatRupiah(summaryTotals.netRevenue) }}
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </section>
    </div>

    <!-- Feedback Toast -->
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
import { ChartColumn, Download, Printer, Search } from 'lucide-vue-next';
import { CATALOG_SNEAKERS } from '../../data/sneakers';
import { loadOrders } from '../../data/orders';
import { formatRupiah } from '../../utils/formatters';

const HISTORICAL_COMPLETED_SALES = [
  {
    order_code: 'SNK-20261127-7104',
    date_iso: '2026-11-27',
    date_label: '27 Nov 2026',
    customer_name: 'Salsa Maharani',
    brand: 'Nike',
    product_summary: 'AIR ZOOM PEGASUS 41 ROAD RUNNER',
    items_qty: 2,
    payment_method: 'QRIS',
    subtotal: 4198000,
    discount_amount: 150000,
    shipping_cost: 0,
    total_price: 4048000,
  },
  {
    order_code: 'SNK-20261124-6620',
    date_iso: '2026-11-24',
    date_label: '24 Nov 2026',
    customer_name: 'Nadia Kusuma',
    brand: 'New Balance',
    product_summary: 'NEW BALANCE 990V6 HERITAGE SUEDE',
    items_qty: 1,
    payment_method: 'Virtual Account Mandiri',
    subtotal: 2899000,
    discount_amount: 250000,
    shipping_cost: 0,
    total_price: 2649000,
  },
  {
    order_code: 'SNK-20261121-5501',
    date_iso: '2026-11-21',
    date_label: '21 Nov 2026',
    customer_name: 'Dimas Wahyudi',
    brand: 'Adidas',
    product_summary: 'ULTRABOOST LIGHT KNIT RUNNER',
    items_qty: 1,
    payment_method: 'QRIS',
    subtotal: 2499000,
    discount_amount: 50000,
    shipping_cost: 0,
    total_price: 2449000,
  },
  {
    order_code: 'SNK-20261115-4418',
    date_iso: '2026-11-15',
    date_label: '15 Nov 2026',
    customer_name: 'Clarissa Putri',
    brand: 'Asics',
    product_summary: 'ASICS GEL-KAYANO 14 RETRO MESH',
    items_qty: 1,
    payment_method: 'Virtual Account BNI',
    subtotal: 2199000,
    discount_amount: 0,
    shipping_cost: 45000,
    total_price: 2244000,
  },
  {
    order_code: 'SNK-20261110-3902',
    date_iso: '2026-11-10',
    date_label: '10 Nov 2026',
    customer_name: 'Raka Pratama',
    brand: 'Converse',
    product_summary: 'CONVERSE CHUCK 70 HIGH ORGANIC',
    items_qty: 2,
    payment_method: 'QRIS',
    subtotal: 2398000,
    discount_amount: 150000,
    shipping_cost: 0,
    total_price: 2248000,
  },
  {
    order_code: 'SNK-20261104-2811',
    date_iso: '2026-11-04',
    date_label: '04 Nov 2026',
    customer_name: 'Salsa Maharani',
    brand: 'Stepora',
    product_summary: "WOMEN'S CANVAS CRUISER SLIP ON",
    items_qty: 2,
    payment_method: 'Virtual Account BRI',
    subtotal: 2398000,
    discount_amount: 100000,
    shipping_cost: 25000,
    total_price: 2323000,
  },
];

function inferBrand(firstItem) {
  const catalogMatch = CATALOG_SNEAKERS.find((p) => p.id === firstItem?.product_id);
  if (catalogMatch) {
    return catalogMatch.brand;
  }
  const name = String(firstItem?.product_name_snapshot || '').toLowerCase();
  if (name.includes('nike') || name.includes('pegasus')) return 'Nike';
  if (name.includes('adidas') || name.includes('ultraboost')) return 'Adidas';
  if (name.includes('balance')) return 'New Balance';
  if (name.includes('asics')) return 'Asics';
  if (name.includes('converse') || name.includes('chuck')) return 'Converse';
  return 'Stepora';
}

const orders = loadOrders();
const pendingOrdersCount = computed(
  () => orders.filter((o) => o.status === 'processing').length
);

const allCompletedSales = computed(() => {
  const fromLive = orders
    .filter((o) => o.status === 'completed')
    .map((o) => {
      const firstItem = o.items?.[0];
      const qty = (o.items || []).reduce((sum, item) => sum + (Number(item.quantity) || 1), 0);
      const dateIso = String(o.created_at || new Date().toISOString()).slice(0, 10);
      return {
        order_code: o.order_code,
        date_iso: dateIso,
        date_label: o.created_label || dateIso,
        customer_name: o.address_snapshot?.recipient_name || 'Customer',
        brand: inferBrand(firstItem),
        product_summary: firstItem?.product_name_snapshot || '-',
        items_qty: qty,
        payment_method: o.payment_method || 'QRIS',
        subtotal: Number(o.subtotal) || 0,
        discount_amount: Number(o.discount_amount) || 0,
        shipping_cost: Number(o.shipping_cost) || 0,
        total_price: Number(o.total_price) || 0,
      };
    });

  const seenCodes = new Set(fromLive.map((r) => r.order_code));
  const combined = [...fromLive];
  HISTORICAL_COMPLETED_SALES.forEach((row) => {
    if (!seenCodes.has(row.order_code)) {
      combined.push(row);
    }
  });

  return combined.sort((a, b) => b.date_iso.localeCompare(a.date_iso));
});

// Filters
const activePreset = ref('all');
const dateFrom = ref('');
const dateTo = ref('');
const paymentFilter = ref('all');
const searchQuery = ref('');

const toastText = ref('');
let toastTimer = null;

const datePresets = [
  { key: 'all', label: 'Semua' },
  { key: '7d', label: '7 Hari Terakhir' },
  { key: '30d', label: '30 Hari Terakhir' },
  { key: 'month', label: 'Bulan Ini' },
];

function applyDatePreset(key) {
  activePreset.value = key;
  if (key === 'all') {
    dateFrom.value = '';
    dateTo.value = '';
    return;
  }

  const latestIso = allCompletedSales.value[0]?.date_iso || new Date().toISOString().slice(0, 10);
  const anchor = new Date(`${latestIso}T00:00:00`);

  if (key === '7d') {
    const start = new Date(anchor.getTime() - 6 * 86400000);
    dateFrom.value = start.toISOString().slice(0, 10);
    dateTo.value = latestIso;
    return;
  }

  if (key === '30d') {
    const start = new Date(anchor.getTime() - 29 * 86400000);
    dateFrom.value = start.toISOString().slice(0, 10);
    dateTo.value = latestIso;
    return;
  }

  if (key === 'month') {
    dateFrom.value = `${latestIso.slice(0, 7)}-01`;
    dateTo.value = latestIso;
  }
}

const hasActiveFilters = computed(
  () =>
    activePreset.value !== 'all' ||
    Boolean(dateFrom.value) ||
    Boolean(dateTo.value) ||
    paymentFilter.value !== 'all' ||
    Boolean(searchQuery.value)
);

const filteredSales = computed(() =>
  allCompletedSales.value.filter((row) => {
    if (dateFrom.value && row.date_iso < dateFrom.value) {
      return false;
    }
    if (dateTo.value && row.date_iso > dateTo.value) {
      return false;
    }
    if (paymentFilter.value === 'qris' && !row.payment_method.toLowerCase().includes('qris')) {
      return false;
    }
    if (
      paymentFilter.value === 'va' &&
      !row.payment_method.toLowerCase().includes('virtual account')
    ) {
      return false;
    }
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchCode = row.order_code.toLowerCase().includes(q);
      const matchCust = row.customer_name.toLowerCase().includes(q);
      const matchBrand = row.brand.toLowerCase().includes(q);
      const matchProd = row.product_summary.toLowerCase().includes(q);
      if (!matchCode && !matchCust && !matchBrand && !matchProd) {
        return false;
      }
    }
    return true;
  })
);

const summaryTotals = computed(() =>
  filteredSales.value.reduce(
    (acc, row) => {
      acc.itemsQty += row.items_qty;
      acc.subtotal += row.subtotal;
      acc.discount += row.discount_amount;
      acc.shipping += row.shipping_cost;
      acc.netRevenue += row.total_price;
      return acc;
    },
    { itemsQty: 0, subtotal: 0, discount: 0, shipping: 0, netRevenue: 0 }
  )
);

const averageOrderValue = computed(() => {
  if (filteredSales.value.length === 0) {
    return 0;
  }
  return Math.round(summaryTotals.value.netRevenue / filteredSales.value.length);
});

const brandBreakdown = computed(() => {
  const map = new Map();
  filteredSales.value.forEach((row) => {
    const cur = map.get(row.brand) || { brand: row.brand, qty: 0, revenue: 0 };
    cur.qty += row.items_qty;
    cur.revenue += row.total_price;
    map.set(row.brand, cur);
  });
  return Array.from(map.values()).sort((a, b) => b.revenue - a.revenue);
});

const maxBrandRevenue = computed(() =>
  Math.max(...brandBreakdown.value.map((b) => b.revenue), 1)
);

const paymentSplit = computed(() => {
  let qrisCount = 0;
  let qrisTotal = 0;
  let vaCount = 0;
  let vaTotal = 0;

  filteredSales.value.forEach((row) => {
    if (row.payment_method.toLowerCase().includes('qris')) {
      qrisCount += 1;
      qrisTotal += row.total_price;
    } else {
      vaCount += 1;
      vaTotal += row.total_price;
    }
  });

  const total = Math.max(1, filteredSales.value.length);
  const qrisPct = filteredSales.value.length ? Math.round((qrisCount / total) * 100) : 0;
  const vaPct = filteredSales.value.length ? 100 - qrisPct : 0;

  return { qrisCount, qrisTotal, qrisPct, vaCount, vaTotal, vaPct };
});

function resetFilters() {
  activePreset.value = 'all';
  dateFrom.value = '';
  dateTo.value = '';
  paymentFilter.value = 'all';
  searchQuery.value = '';
}

function csvCell(val) {
  const str = String(val ?? '').replace(/"/g, '""');
  return `"${str}"`;
}

function exportCsv() {
  if (filteredSales.value.length === 0) {
    return;
  }

  const headers = [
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
  ];

  const rows = filteredSales.value.map((row) =>
    [
      row.date_iso,
      row.order_code,
      row.customer_name,
      row.brand,
      row.product_summary,
      row.items_qty,
      row.payment_method,
      row.subtotal,
      row.discount_amount,
      row.shipping_cost,
      row.total_price,
    ]
      .map(csvCell)
      .join(',')
  );

  const csvContent = `\uFEFF${[headers.map(csvCell).join(','), ...rows].join('\r\n')}`;
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  const stamp = new Date().toISOString().slice(0, 10);
  link.href = url;
  link.setAttribute('download', `stepora-sales-report-${stamp}.csv`);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);

  showToast(`Export CSV berhasil (${filteredSales.value.length} transaksi selesai).`);
}

function escapeHtml(val) {
  return String(val ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function printReport() {
  if (filteredSales.value.length === 0) {
    return;
  }

  const win = window.open('', '_blank', 'width=960,height=720');
  if (!win) {
    window.print();
    return;
  }

  const periodLabel =
    dateFrom.value || dateTo.value
      ? `${dateFrom.value || 'Awal'} s/d ${dateTo.value || 'Sekarang'}`
      : 'Semua Periode';

  const tableRows = filteredSales.value
    .map(
      (row) => `
      <tr>
        <td style="padding:8px;border-bottom:1px solid #eee;">${escapeHtml(row.date_label)}</td>
        <td style="padding:8px;border-bottom:1px solid #eee;font-family:monospace;font-weight:bold;">${escapeHtml(row.order_code)}</td>
        <td style="padding:8px;border-bottom:1px solid #eee;">${escapeHtml(row.customer_name)}</td>
        <td style="padding:8px;border-bottom:1px solid #eee;">${escapeHtml(row.product_summary)} (${escapeHtml(row.items_qty)})</td>
        <td style="padding:8px;border-bottom:1px solid #eee;">${escapeHtml(row.payment_method)}</td>
        <td style="padding:8px;border-bottom:1px solid #eee;text-align:right;">${escapeHtml(formatRupiah(row.discount_amount))}</td>
        <td style="padding:8px;border-bottom:1px solid #eee;text-align:right;font-weight:bold;">${escapeHtml(formatRupiah(row.total_price))}</td>
      </tr>`
    )
    .join('');

  win.document.write(`<!DOCTYPE html>
  <html>
    <head>
      <title>Laporan Penjualan Stepora - ${escapeHtml(periodLabel)}</title>
      <style>
        body { font-family: system-ui, -apple-system, sans-serif; padding: 28px; color: #212121; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th { text-align: left; padding: 9px 8px; background: #f5f4f0; border-bottom: 2px solid #212121; font-size: 10px; text-transform: uppercase; }
        @media print { body { padding: 0; } }
      </style>
    </head>
    <body>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;border-bottom:2px solid #212121;padding-bottom:14px;">
        <div>
          <div style="font-family:Georgia,serif;font-style:italic;font-size:28px;font-weight:bold;">stepora</div>
          <div style="font-size:11px;color:#555;margin-top:2px;">Laporan Penjualan Transaksi Selesai &bull; Periode: <strong>${escapeHtml(periodLabel)}</strong></div>
        </div>
        <div style="text-align:right;font-size:11px;color:#555;">
          Total Transaksi: <strong>${filteredSales.value.length}</strong> &bull; Item Terjual: <strong>${summaryTotals.value.itemsQty} pasang</strong><br/>
          Pendapatan Bersih: <strong style="font-size:14px;color:#212121;">${escapeHtml(formatRupiah(summaryTotals.value.netRevenue))}</strong>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Kode Order</th>
            <th>Customer</th>
            <th>Produk (Qty)</th>
            <th>Pembayaran</th>
            <th style="text-align:right;">Diskon</th>
            <th style="text-align:right;">Total Bersih</th>
          </tr>
        </thead>
        <tbody>${tableRows}</tbody>
      </table>
    </body>
  </html>`);
  win.document.close();
  win.focus();
  setTimeout(() => {
    win.print();
  }, 200);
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
