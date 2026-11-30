<template>
  <Teleport to="body">
    <div
      v-if="modelValue && user"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
          <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-full bg-[#212121] text-white flex items-center justify-center font-bold text-sm uppercase shrink-0">
              {{ initials }}
            </div>

            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] truncate">
                  {{ user.name }}
                </h2>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                  :class="user.role === 'admin' ? 'bg-[#212121] text-white' : 'bg-[#f5f4f0] text-neutral-600'"
                >
                  {{ user.role === 'admin' ? 'Admin' : 'Customer' }}
                </span>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                  :class="user.status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700'"
                >
                  {{ user.status === 'active' ? 'Aktif' : 'Suspended' }}
                </span>
              </div>
              <p class="text-xs text-neutral-500 truncate mt-0.5">
                {{ user.email }} &bull; {{ user.phone }}
              </p>
            </div>
          </div>

          <button
            type="button"
            @click="closeModal"
            class="p-2 rounded-full hover:bg-neutral-100 text-neutral-500 transition-colors cursor-pointer shrink-0"
            aria-label="Tutup modal"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto p-6 space-y-5">
          <!-- Suspend Reason Banner -->
          <div
            v-if="user.status === 'suspended'"
            class="p-4 rounded-xl bg-red-50 border border-red-100 text-xs text-red-700 flex items-start gap-2.5"
          >
            <Ban class="w-4 h-4 shrink-0 mt-0.5" />
            <div>
              <p class="font-bold uppercase">Akun Sedang Disuspend</p>
              <p class="mt-0.5">
                {{ user.suspend_reason || 'Akun dinonaktifkan sementara oleh administrator.' }}
              </p>
            </div>
          </div>

          <!-- User Profile Meta -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
            <div class="p-4 rounded-xl bg-[#faf9f6] border border-neutral-100 space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Informasi Akun
              </p>
              <p class="text-neutral-600">
                Bergabung: <strong class="text-[#212121]">{{ user.joined_label }}</strong>
              </p>
              <p class="text-neutral-600">
                Terakhir Aktif: <strong class="text-[#212121]">{{ user.last_active_label || '-' }}</strong>
              </p>
            </div>

            <div class="p-4 rounded-xl bg-[#faf9f6] border border-neutral-100 space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Domisili Utama
              </p>
              <p class="font-semibold text-[#212121]">{{ user.city || 'Jakarta Selatan' }}</p>
              <p class="text-neutral-500 leading-relaxed truncate">
                {{ user.address_summary || 'Alamat pengiriman tersimpan di akun user' }}
              </p>
            </div>
          </div>

          <!-- 3 Compact Transaction Stats -->
          <div class="grid grid-cols-3 gap-3">
            <div class="p-4 rounded-xl bg-[#f5f4f0] space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Total Order
              </p>
              <p class="text-base sm:text-lg font-bold text-[#212121]">
                {{ stats.orderCount }}
              </p>
            </div>

            <div class="p-4 rounded-xl bg-[#f5f4f0] space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Order Selesai
              </p>
              <p class="text-base sm:text-lg font-bold text-emerald-700">
                {{ stats.completedCount }}
              </p>
            </div>

            <div class="p-4 rounded-xl bg-[#f5f4f0] space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                Total Belanja
              </p>
              <p class="text-sm sm:text-base font-bold text-[#212121] truncate">
                {{ formatRupiah(stats.totalSpent) }}
              </p>
            </div>
          </div>

          <!-- Recent Orders for this User -->
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <h3 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
                Riwayat Pesanan Terkait
              </h3>
              <span class="text-[11px] text-neutral-400">
                {{ userOrders.length }} transaksi tercatat di sesi ini
              </span>
            </div>

            <div
              v-if="userOrders.length === 0"
              class="p-6 rounded-2xl border border-dashed border-neutral-200 text-center space-y-1"
            >
              <ShoppingBag class="w-5 h-5 text-neutral-300 mx-auto" />
              <p class="text-xs font-semibold text-neutral-500">
                {{
                  user.role === 'admin'
                    ? 'Akun administrator pengelola toko.'
                    : 'Belum ada transaksi terbaru yang cocok pada sesi lokal.'
                }}
              </p>
            </div>

            <div v-else class="divide-y divide-neutral-100 border border-neutral-200/80 rounded-2xl overflow-hidden">
              <div
                v-for="order in userOrders"
                :key="order.order_code"
                class="p-3.5 bg-white flex items-center justify-between gap-3 text-xs"
              >
                <div class="min-w-0">
                  <p class="font-mono font-bold text-[#212121]">{{ order.order_code }}</p>
                  <p class="text-[11px] text-neutral-500 truncate">
                    {{ order.items?.[0]?.product_name_snapshot || '-' }} &bull; {{ order.created_label }}
                  </p>
                </div>

                <div class="text-right shrink-0 space-y-1">
                  <p class="font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</p>
                  <span
                    class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                    :class="statusMeta(order.status).badgeClass"
                  >
                    {{ statusMeta(order.status).label }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-white flex items-center justify-between gap-3 shrink-0">
          <div v-if="user.role === 'admin'" class="inline-flex items-center gap-1.5 text-[11px] text-neutral-400">
            <Lock class="w-3.5 h-3.5" />
            <span>Akun Admin dilindungi dari suspend</span>
          </div>

          <button
            v-else
            type="button"
            @click="$emit('request-toggle-status', user)"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
            :class="
              user.status === 'active'
                ? 'border border-red-200 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600'
                : 'bg-emerald-700 text-white hover:bg-emerald-800'
            "
          >
            <Ban v-if="user.status === 'active'" class="w-3.5 h-3.5" />
            <CircleCheck v-else class="w-3.5 h-3.5" />
            <span>{{ user.status === 'active' ? 'Suspend Akun' : 'Aktifkan Kembali' }}</span>
          </button>

          <button
            type="button"
            @click="closeModal"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer ml-auto"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue';
import { Ban, CircleCheck, Lock, ShoppingBag, X } from 'lucide-vue-next';
import { ORDER_STATUS_META } from '../../data/orders';
import { formatRupiah } from '../../utils/formatters';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  user: {
    type: Object,
    default: null,
  },
  userOrders: {
    type: Array,
    default: () => [],
  },
  stats: {
    type: Object,
    default: () => ({ orderCount: 0, totalSpent: 0, completedCount: 0 }),
  },
});

const emit = defineEmits(['update:modelValue', 'request-toggle-status']);

const initials = computed(() =>
  String(props.user?.name || 'US')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((p) => p[0])
    .join('')
    .toUpperCase()
);

function statusMeta(status) {
  return ORDER_STATUS_META[status] || ORDER_STATUS_META.pending_payment;
}

function closeModal() {
  emit('update:modelValue', false);
}
</script>
