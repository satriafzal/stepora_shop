<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/products" class="hover:text-[#212121] transition-colors">Catalog</router-link>
        <span>/</span>
        <span class="text-[#212121] font-medium">My Orders</span>
      </div>

      <router-link
        to="/products"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        <span>Shop Sneakers</span>
      </router-link>
    </div>

    <!-- Header -->
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#212121] uppercase">
        Riwayat Pesanan
      </h1>
      <p class="text-xs sm:text-sm text-neutral-500 mt-0.5">
        Lacak status pengiriman, selesaikan pembayaran, dan berikan ulasan sepatu kamu.
      </p>
    </div>

    <!-- Status Filter Pills (PRD 3.6) -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
      <button
        v-for="tab in statusTabs"
        :key="tab.value"
        type="button"
        @click="activeStatus = tab.value"
        class="px-4 py-2 rounded-full text-xs font-bold tracking-wider uppercase shrink-0 border transition-colors cursor-pointer"
        :class="
          activeStatus === tab.value
            ? 'bg-[#212121] text-white border-[#212121]'
            : 'bg-white text-neutral-600 border-neutral-200/80 hover:border-[#212121]'
        "
      >
        <span>{{ tab.label }}</span>
        <span
          v-if="countByStatus(tab.value) > 0"
          class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px]"
          :class="activeStatus === tab.value ? 'bg-white/20 text-white' : 'bg-[#f5f4f0] text-[#212121]'"
        >
          {{ countByStatus(tab.value) }}
        </span>
      </button>
    </div>

    <!-- Loading Skeleton -->
    <div v-if="isLoading" class="space-y-4">
      <div
        v-for="n in 3"
        :key="n"
        class="bg-white rounded-2xl border border-neutral-200/80 p-6 space-y-4 shadow-sm animate-pulse"
      >
        <div class="flex justify-between">
          <div class="h-4 w-40 bg-[#f5f4f0] rounded"></div>
          <div class="h-5 w-24 bg-[#f5f4f0] rounded-full"></div>
        </div>
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-xl bg-[#f5f4f0]"></div>
          <div class="space-y-2 flex-1">
            <div class="h-4 w-1/2 bg-[#f5f4f0] rounded"></div>
            <div class="h-3 w-1/3 bg-[#f5f4f0] rounded"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty Filtered Orders State -->
    <div
      v-else-if="filteredOrders.length === 0"
      class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-3 shadow-sm"
    >
      <h2 class="text-base font-bold text-[#212121] uppercase">Tidak Ada Pesanan</h2>
      <p class="text-xs text-neutral-500 max-w-sm mx-auto">
        Belum ada riwayat pesanan pada status ini.
      </p>
    </div>

    <!-- Orders List -->
    <div v-else class="space-y-4">
      <article
        v-for="order in filteredOrders"
        :key="order.order_code"
        class="bg-white rounded-2xl border p-5 sm:p-6 space-y-4 shadow-sm transition-colors"
        :class="
          order.has_unread_update
            ? 'border-[#212121] ring-1 ring-[#212121]/10'
            : 'border-neutral-200/80 hover:border-neutral-300'
        "
      >
        <!-- Order Card Top Bar -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-100 pb-3.5">
          <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <span class="font-mono font-bold text-[#212121]">{{ order.order_code }}</span>
            <span
              v-if="order.has_unread_update"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-50 border border-red-200 text-red-600 text-[10px] font-bold uppercase tracking-wider"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
              Update Baru
            </span>
            <span class="text-neutral-300">&bull;</span>
            <span class="text-neutral-500">{{ formatOrderDate(order) }}</span>
            <span v-if="order.tracking_number" class="text-neutral-300">&bull;</span>
            <span v-if="order.tracking_number" class="text-neutral-500">
              Resi: <strong class="text-[#212121] font-mono">{{ order.tracking_number }}</strong>
            </span>
          </div>

          <span
            class="px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase"
            :class="statusMeta(order.status).badgeClass"
          >
            {{ statusMeta(order.status).label }}
          </span>
        </div>

        <!-- Order Items Preview & Total -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="space-y-3 flex-1 min-w-0">
            <div
              v-for="(item, idx) in order.items"
              :key="idx"
              class="flex items-center gap-3.5"
            >
              <img
                :src="item.image"
                :alt="item.product_name_snapshot"
                class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover shrink-0 bg-neutral-100"
              />
              <div class="min-w-0">
                <h3 class="text-xs sm:text-sm font-bold uppercase text-[#212121] truncate">
                  {{ item.product_name_snapshot }}
                </h3>
                <p class="text-xs text-neutral-500 mt-0.5">
                  {{ item.variant_snapshot?.color }} &bull; EU {{ item.variant_snapshot?.size }} &bull; Qty {{ item.quantity }}
                </p>
                <p class="text-xs font-semibold text-[#212121] mt-1">
                  {{ formatRupiah(item.unit_price) }}
                </p>
              </div>
            </div>
          </div>

          <!-- Right Column: Total Price & Action Button -->
          <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-neutral-100 shrink-0">
            <div class="sm:text-right">
              <p class="text-[11px] text-neutral-400 uppercase font-semibold">Total Tagihan</p>
              <p class="text-base font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</p>
            </div>

            <router-link
              :to="`/orders/${order.order_code}`"
              class="px-5 py-2.5 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors"
            >
              {{ actionLabel(order.status) }}
            </router-link>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { ArrowLeft } from '../icons';
import { ORDER_STATUS_META } from '../data/orders';
import { useOrderNotificationsStore } from '../stores/orderNotifications';
import api from '../services/api';
import { formatRupiah } from '../utils/formatters';

const orderNotificationsStore = useOrderNotificationsStore();
const orders = ref([]);
const isLoading = ref(true);
const activeStatus = ref('all');

const statusTabs = [
  { label: 'Semua', value: 'all' },
  { label: 'Menunggu Bayar', value: 'pending_payment' },
  { label: 'Dibayar', value: 'processing' },
  { label: 'Dikirim', value: 'shipped' },
  { label: 'Selesai', value: 'completed' },
  { label: 'Gagal / Batal', value: 'cancelled' },
];

onMounted(async () => {
  isLoading.value = true;
  try {
    const response = await api.get('/orders');
    orders.value = response.data?.data || [];
    orderNotificationsStore.setUnreadCount(response.data?.unread_count ?? 0);
  } catch {
    orders.value = [];
  } finally {
    isLoading.value = false;
  }
});

const filteredOrders = computed(() => {
  if (activeStatus.value === 'all') {
    return orders.value;
  }
  return orders.value.filter((o) => o.status === activeStatus.value);
});

function countByStatus(status) {
  if (status === 'all') {
    return orders.value.length;
  }
  return orders.value.filter((o) => o.status === status).length;
}

function statusMeta(status) {
  return ORDER_STATUS_META[status] || ORDER_STATUS_META.pending_payment;
}

function actionLabel(status) {
  if (status === 'pending_payment') {
    return 'Lanjutkan Pembayaran';
  }
  if (status === 'shipped') {
    return 'Lacak & Konfirmasi';
  }
  if (status === 'completed') {
    return 'Detail & Ulasan';
  }
  return 'Lihat Detail Pesanan';
}

function formatOrderDate(order) {
  if (order.created_label) {
    return order.created_label;
  }
  try {
    return new Date(order.created_at).toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric',
    });
  } catch {
    return '28 Nov 2026';
  }
}
</script>
