<template>
  <AdminLayout
    title="Manajemen Pesanan"
    subtitle="Monitor transaksi masuk, input nomor resi pengiriman, dan cetak dokumen pesanan."
    :pending-orders-count="processingCount"
  >
    <template #actions>
      <button
        type="button"
        @click="resetDemoOrders"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-[#212121] text-[11px] font-bold tracking-[0.12em] uppercase transition-colors cursor-pointer"
        title="Muat ulang data order"
      >
        <RefreshCw class="w-3.5 h-3.5" />
        <span class="hidden sm:inline">Refresh Order</span>
      </button>
    </template>

    <div class="space-y-6">
      <!-- 4 Compact KPI Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <button
          type="button"
          @click="statusFilter = 'all'"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'all'
              ? 'border-[#212121] ring-1 ring-[#212121]'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Pesanan
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ orders.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Menunggu bayar: <strong class="text-[#212121]">{{ pendingPaymentCount }}</strong>
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('processing')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'processing'
              ? 'border-amber-500 ring-1 ring-amber-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-amber-700">
            Perlu Dikirim
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ processingCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Sudah lunas, siap input resi
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('shipped')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'shipped'
              ? 'border-purple-500 ring-1 ring-purple-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-purple-700">
            Dalam Pengiriman
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ shippedCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Resi aktif di ekspedisi
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('completed')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'completed'
              ? 'border-emerald-600 ring-1 ring-emerald-500'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-emerald-700">
            Pesanan Selesai
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ completedCount }}
          </p>
          <p class="text-[11px] text-neutral-500 truncate">
            Omzet selesai: <strong class="text-[#212121]">{{ formatRupiah(completedRevenue) }}</strong>
          </p>
        </button>
      </section>

      <!-- Filter Card: Status Tabs + Search + Date Range -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-4">
        <!-- Status Tabs -->
        <div class="flex flex-wrap items-center gap-1.5">
          <button
            v-for="tab in statusTabs"
            :key="tab.key"
            type="button"
            @click="statusFilter = tab.key"
            class="px-3.5 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              statusFilter === tab.key
                ? 'bg-[#212121] text-white'
                : 'bg-[#f5f4f0] text-neutral-600 hover:text-[#212121]'
            "
          >
            {{ tab.label }} ({{ tab.count }})
          </button>
        </div>

        <!-- Search & Date Range -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
          <div class="lg:col-span-5 relative">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari kode order, nama pembeli, atau no. resi..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="lg:col-span-3 flex items-center gap-2">
            <span class="text-[11px] font-semibold text-neutral-400 shrink-0">Dari</span>
            <input
              v-model="dateFrom"
              type="date"
              class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="lg:col-span-3 flex items-center gap-2">
            <span class="text-[11px] font-semibold text-neutral-400 shrink-0">Sampai</span>
            <input
              v-model="dateTo"
              type="date"
              class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="lg:col-span-1 flex justify-end">
            <button
              v-if="hasActiveFilters"
              type="button"
              @click="resetFilters"
              class="text-[11px] font-bold text-[#212121] underline underline-offset-4 cursor-pointer whitespace-nowrap"
            >
              Reset
            </button>
          </div>
        </div>
      </section>

      <!-- Orders Table Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="filteredOrders.length === 0" class="py-16 px-6 text-center space-y-3">
          <p class="text-sm font-bold text-[#212121] uppercase">Pesanan Tidak Ditemukan</p>
          <p class="text-xs text-neutral-500">Ubah filter status, kata kunci, atau rentang tanggal.</p>
          <button
            type="button"
            @click="resetFilters"
            class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
          >
            Tampilkan Semua Pesanan
          </button>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Kode Order &amp; Tanggal</th>
                <th class="py-3.5 px-4">Customer &amp; Kota</th>
                <th class="py-3.5 px-4">Item</th>
                <th class="py-3.5 px-4">Pembayaran</th>
                <th class="py-3.5 px-4">Total</th>
                <th class="py-3.5 px-4">Kurir &amp; Resi</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr
                v-for="order in filteredOrders"
                :key="order.order_code"
                class="hover:bg-[#f5f4f0]/60 transition-colors"
              >
                <!-- Order Code & Date -->
                <td class="py-3.5 px-5 whitespace-nowrap">
                  <button
                    type="button"
                    @click="openDetailModal(order)"
                    class="font-mono font-bold text-[#212121] hover:underline underline-offset-4 cursor-pointer text-left"
                  >
                    {{ order.order_code }}
                  </button>
                  <p class="text-[11px] text-neutral-400 mt-0.5">
                    {{ order.created_label || 'Baru saja' }}
                  </p>
                </td>

                <!-- Customer & City -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-bold text-[#212121]">
                    {{ order.address_snapshot?.recipient_name || 'Customer' }}
                  </p>
                  <p class="text-[11px] text-neutral-500">
                    {{ order.address_snapshot?.city || '-' }}
                  </p>
                </td>

                <!-- Item Summary -->
                <td class="py-3.5 px-4 max-w-[210px]">
                  <p class="font-medium text-[#212121] truncate uppercase">
                    {{ order.items?.[0]?.product_name_snapshot || '-' }}
                  </p>
                  <p class="text-[11px] text-neutral-500">
                    {{ totalItemsCount(order) }} pasang
                    <span v-if="(order.items?.length || 0) > 1">
                      (+{{ order.items.length - 1 }} produk lain)
                    </span>
                  </p>
                </td>

                <!-- Payment Method -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-medium text-[#212121]">{{ order.payment_method }}</p>
                  <p class="text-[10px] text-neutral-400">{{ order.payment_due_label || '-' }}</p>
                </td>

                <!-- Total -->
                <td class="py-3.5 px-4 font-bold text-[#212121] whitespace-nowrap">
                  {{ formatRupiah(order.total_price) }}
                </td>

                <!-- Courier & Resi -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-medium text-[#212121]">{{ order.courier_name || '-' }}</p>
                  <p v-if="order.tracking_number" class="font-mono text-[11px] text-neutral-500">
                    {{ order.tracking_number }}
                  </p>
                  <p v-else class="text-[10px] text-neutral-400 italic">Belum ada resi</p>
                </td>

                <!-- Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span
                    class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="statusMeta(order.status).badgeClass"
                  >
                    {{ statusMeta(order.status).label }}
                  </span>
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1">
                    <button
                      v-if="order.status === 'processing'"
                      type="button"
                      @click="openDetailModal(order)"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#212121] text-white text-[10px] font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer mr-1"
                    >
                      <Truck class="w-3 h-3" />
                      <span>Input Resi</span>
                    </button>

                    <button
                      type="button"
                      @click="openDetailModal(order)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Lihat Detail Pesanan"
                    >
                      <Eye class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="openPrintModal({ order, docType: 'invoice' })"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Cetak Invoice"
                    >
                      <FileText class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="openPrintModal({ order, docType: 'label' })"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Cetak Label Pengiriman"
                    >
                      <Printer class="w-4 h-4" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- Order Detail + Shipping + Cancel Modal -->
    <AdminOrderDetailModal
      v-model="detailModalOpen"
      :order="selectedOrder"
      @ship="handleShipOrder"
      @cancel="handleCancelOrder"
      @complete="handleCompleteOrder"
      @print="openPrintModal"
    />

    <!-- Print-Friendly Invoice & Label Modal -->
    <AdminOrderPrintModal
      v-model="printModalOpen"
      :order="printTargetOrder"
      :initial-doc-type="printDocType"
    />

    <!-- Toast Feedback -->
    <ToastNotification :message="toastText" />
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import AdminOrderDetailModal from '../../components/admin/AdminOrderDetailModal.vue';
import AdminOrderPrintModal from '../../components/admin/AdminOrderPrintModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import { Eye, FileText, Printer, RefreshCw, Search, Truck } from '../../icons';
import { ORDER_STATUS_META } from '../../data/orders';
import api from '../../services/api';
import { formatRupiah } from '../../utils/formatters';

const route = useRoute();
const orders = ref([]);
const isLoading = ref(true);

// Filters (supports deep-linking from Admin Dashboard)
const validStatuses = ['all', 'pending_payment', 'processing', 'shipped', 'completed', 'cancelled'];
const initialStatus =
  typeof route.query.status === 'string' && validStatuses.includes(route.query.status)
    ? route.query.status
    : 'all';
const statusFilter = ref(initialStatus);
const searchQuery = ref(typeof route.query.q === 'string' ? route.query.q : '');
const dateFrom = ref('');
const dateTo = ref('');

// Modals & Toast
const detailModalOpen = ref(false);
const selectedOrderCode = ref(null);
const printModalOpen = ref(false);
const printTargetOrder = ref(null);
const printDocType = ref('invoice');

const toastText = ref('');
let toastTimer = null;

async function refreshOrders() {
  isLoading.value = true;
  try {
    const response = await api.get('/admin/orders');
    orders.value = response.data?.data || [];
  } catch {
    showToast('Gagal memuat daftar pesanan dari server.');
  } finally {
    isLoading.value = false;
  }
}

onMounted(() => {
  refreshOrders();
});

const selectedOrder = computed(
  () => orders.value.find((o) => o.order_code === selectedOrderCode.value) || null
);

// KPI Metrics
const pendingPaymentCount = computed(
  () => orders.value.filter((o) => o.status === 'pending_payment').length
);
const processingCount = computed(
  () => orders.value.filter((o) => o.status === 'processing').length
);
const shippedCount = computed(
  () => orders.value.filter((o) => o.status === 'shipped').length
);
const completedCount = computed(
  () => orders.value.filter((o) => o.status === 'completed').length
);
const cancelledCount = computed(
  () => orders.value.filter((o) => o.status === 'cancelled').length
);
const completedRevenue = computed(() =>
  orders.value
    .filter((o) => o.status === 'completed')
    .reduce((sum, o) => sum + (Number(o.total_price) || 0), 0)
);

const statusTabs = computed(() => [
  { key: 'all', label: 'Semua', count: orders.value.length },
  { key: 'processing', label: 'Perlu Dikirim', count: processingCount.value },
  { key: 'pending_payment', label: 'Menunggu Bayar', count: pendingPaymentCount.value },
  { key: 'shipped', label: 'Dikirim', count: shippedCount.value },
  { key: 'completed', label: 'Selesai', count: completedCount.value },
  { key: 'cancelled', label: 'Dibatalkan', count: cancelledCount.value },
]);

const hasActiveFilters = computed(
  () =>
    statusFilter.value !== 'all' ||
    Boolean(searchQuery.value) ||
    Boolean(dateFrom.value) ||
    Boolean(dateTo.value)
);

const filteredOrders = computed(() =>
  orders.value.filter((order) => {
    if (statusFilter.value !== 'all' && order.status !== statusFilter.value) {
      return false;
    }

    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchCode = String(order.order_code || '').toLowerCase().includes(q);
      const matchCustomer = String(order.address_snapshot?.recipient_name || '')
        .toLowerCase()
        .includes(q);
      const matchResi = String(order.tracking_number || '').toLowerCase().includes(q);
      if (!matchCode && !matchCustomer && !matchResi) {
        return false;
      }
    }

    const orderDate = String(order.created_at || '').slice(0, 10);
    if (dateFrom.value && orderDate && orderDate < dateFrom.value) {
      return false;
    }
    if (dateTo.value && orderDate && orderDate > dateTo.value) {
      return false;
    }

    return true;
  })
);

function toggleQuickStatus(status) {
  statusFilter.value = statusFilter.value === status ? 'all' : status;
}

function resetFilters() {
  statusFilter.value = 'all';
  searchQuery.value = '';
  dateFrom.value = '';
  dateTo.value = '';
}

async function resetDemoOrders() {
  await refreshOrders();
  showToast('Daftar pesanan diperbarui dari database.');
}

function statusMeta(status) {
  return ORDER_STATUS_META[status] || ORDER_STATUS_META.pending_payment;
}

function totalItemsCount(order) {
  return (order.items || []).reduce((sum, item) => sum + (Number(item.quantity) || 1), 0);
}

function openDetailModal(order) {
  selectedOrderCode.value = order.order_code;
  detailModalOpen.value = true;
}

function openPrintModal({ order, docType }) {
  printTargetOrder.value = order;
  printDocType.value = docType || 'invoice';
  printModalOpen.value = true;
}

async function handleShipOrder({ orderCode, courierName, trackingNumber }) {
  try {
    const response = await api.patch(`/admin/orders/${orderCode}/ship`, {
      courier_name: courierName,
      tracking_number: trackingNumber,
    });
    await refreshOrders();
    showToast(
      response.data?.message ||
        `Resi ${trackingNumber} (${courierName}) disimpan. Status berubah ke Dikirim.`
    );
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal menyimpan nomor resi.');
  }
}

async function handleCancelOrder({ orderCode, reason }) {
  try {
    const response = await api.patch(`/admin/orders/${orderCode}/cancel`, { reason });
    await refreshOrders();
    showToast(response.data?.message || `Pesanan ${orderCode} berhasil dibatalkan.`);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal membatalkan pesanan.');
  }
}

async function handleCompleteOrder(orderCode) {
  try {
    const response = await api.patch(`/admin/orders/${orderCode}/complete`);
    await refreshOrders();
    showToast(response.data?.message || `Pesanan ${orderCode} ditandai Selesai.`);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal menandai pesanan selesai.');
  }
}

function showToast(msg) {
  toastText.value = msg;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, 3200);
}
</script>
