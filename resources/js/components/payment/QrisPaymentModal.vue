<template>
  <div
    class="fixed inset-0 z-50 bg-black/55 flex items-center justify-center p-4"
    data-lenis-prevent
    @click.self="emit('close')"
  >
    <div class="bg-white rounded-2xl max-w-sm w-full overflow-hidden shadow-xl border border-neutral-200">
      <!-- Header -->
      <div class="px-5 py-4 border-b border-neutral-100 flex items-center justify-between">
        <div>
          <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">Pembayaran</p>
          <h3 class="text-sm font-bold uppercase tracking-wider text-[#212121]">QRIS</h3>
        </div>
        <button
          type="button"
          @click="emit('close')"
          class="p-1.5 rounded-full hover:bg-neutral-100 text-neutral-500 cursor-pointer"
          aria-label="Tutup"
        >
          <X class="w-4 h-4" />
        </button>
      </div>

      <!-- Pending: QR Code + Countdown -->
      <div v-if="currentStatus === 'pending_payment'" class="p-5 space-y-4 text-center">
        <div class="flex items-center justify-center gap-2">
          <span class="text-xs text-neutral-500">Bayar dalam</span>
          <span
            class="px-3 py-1 rounded-full font-mono text-sm font-bold"
            :class="remainingSeconds <= 60 ? 'bg-red-50 text-red-600' : 'bg-[#f5f4f0] text-[#212121]'"
          >
            {{ formatted }}
          </span>
        </div>

        <!-- QR Code (simulasi visual — QR asli dari payment gateway saat backend) -->
        <div class="mx-auto w-52 h-52 p-3 rounded-2xl border border-neutral-200 bg-white">
          <svg :viewBox="`0 0 ${QR_SIZE} ${QR_SIZE}`" class="w-full h-full" shape-rendering="crispEdges">
            <rect
              v-for="cell in qrCells"
              :key="`${cell.x}-${cell.y}`"
              :x="cell.x"
              :y="cell.y"
              width="1"
              height="1"
              fill="#212121"
            />
          </svg>
        </div>

        <div class="space-y-0.5">
          <p class="text-[11px] font-bold tracking-widest uppercase text-neutral-400">STEPORA FOOTWEAR</p>
          <p class="text-xl font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</p>
          <p class="text-[11px] font-mono text-neutral-500">{{ order.order_code }}</p>
        </div>

        <!-- Progress bar waktu -->
        <div class="h-1.5 w-full rounded-full bg-neutral-100 overflow-hidden">
          <div
            class="h-full transition-all duration-1000 ease-linear"
            :class="remainingSeconds <= 60 ? 'bg-red-500' : 'bg-[#212121]'"
            :style="{ width: `${(remainingSeconds / PAYMENT_TIMEOUT_SECONDS) * 100}%` }"
          ></div>
        </div>

        <p class="text-xs text-neutral-500 leading-relaxed">
          Scan kode QR menggunakan GoPay, OVO, DANA, ShopeePay, atau aplikasi m-banking. Status akan otomatis berubah setelah pembayaran berhasil.
        </p>

        <!-- NOTE [PAYMENT-GATEWAY]: Tombol simulasi ini diganti webhook payment gateway saat integrasi produksi -->
        <button
          type="button"
          :disabled="paying"
          @click="simulatePayment"
          class="w-full py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-60 transition-colors cursor-pointer"
        >
          {{ paying ? 'Memverifikasi Pembayaran...' : 'Simulasi: Saya Sudah Bayar' }}
        </button>

        <button
          type="button"
          @click="emit('close')"
          class="text-xs font-semibold text-neutral-500 hover:text-[#212121] cursor-pointer"
        >
          Bayar Nanti
        </button>
      </div>

      <!-- Expired / Failed -->
      <div v-else class="p-6 space-y-4 text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto">
          <X class="w-6 h-6" />
        </div>
        <div class="space-y-1">
          <h4 class="text-base font-bold uppercase text-[#212121]">Waktu Pembayaran Habis</h4>
          <p class="text-xs text-neutral-500">
            Pesanan <span class="font-mono font-semibold">{{ order.order_code }}</span> gagal dibuat. Item kamu masih tersimpan di keranjang.
          </p>
        </div>
        <div class="flex flex-col gap-2">
          <router-link
            to="/cart"
            @click="emit('close')"
            class="w-full py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
          >
            Kembali ke Keranjang
          </router-link>
          <button
            type="button"
            @click="emit('close')"
            class="text-xs font-semibold text-neutral-500 hover:text-[#212121] cursor-pointer"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { X } from '../../icons';
import { useCountdown } from '../../composables/useCountdown';
import { PAYMENT_TIMEOUT_SECONDS } from '../../data/orders';
import api from '../../services/api';

const props = defineProps({
  order: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['paid', 'close']);

const QR_SIZE = 25;
const currentStatus = ref(props.order.status);
const paying = ref(false);

const { formatted, remainingSeconds, isExpired } = useCountdown(() =>
  currentStatus.value === 'pending_payment' ? props.order.payment_expires_at : null
);

watch(
  isExpired,
  async (expired) => {
    if (expired && currentStatus.value === 'pending_payment') {
      try {
        await api.get(`/orders/${props.order.order_code}`);
      } catch {
        // ignore network error
      }
      currentStatus.value = 'cancelled';
    }
  },
  { immediate: true }
);

async function simulatePayment() {
  if (paying.value) return;
  paying.value = true;
  try {
    const response = await api.post(`/orders/${props.order.order_code}/pay`);
    const updated = response.data?.order;
    if (updated?.status === 'processing') {
      emit('paid', updated);
      return;
    }
    currentStatus.value = 'cancelled';
  } catch {
    currentStatus.value = 'cancelled';
  } finally {
    paying.value = false;
  }
}

function hashString(value) {
  let hash = 2166136261;
  for (const char of value) {
    hash ^= char.charCodeAt(0);
    hash = Math.imul(hash, 16777619);
  }
  return hash >>> 0;
}

function finderValue(x, y) {
  const origins = [
    [0, 0],
    [QR_SIZE - 7, 0],
    [0, QR_SIZE - 7],
  ];
  for (const [originX, originY] of origins) {
    const localX = x - originX;
    const localY = y - originY;
    if (localX >= -1 && localX <= 7 && localY >= -1 && localY <= 7) {
      if (localX < 0 || localY < 0 || localX > 6 || localY > 6) {
        return false;
      }
      const isRing = localX === 0 || localX === 6 || localY === 0 || localY === 6;
      const isCore = localX >= 2 && localX <= 4 && localY >= 2 && localY <= 4;
      return isRing || isCore;
    }
  }
  return null;
}

const qrCells = computed(() => {
  let seed = hashString(props.order.order_code) || 1;
  const nextBit = () => {
    seed = (Math.imul(seed, 1103515245) + 12345) >>> 0;
    return (seed >>> 16) & 1;
  };

  const cells = [];
  for (let y = 0; y < QR_SIZE; y += 1) {
    for (let x = 0; x < QR_SIZE; x += 1) {
      const finder = finderValue(x, y);
      if (finder !== null) {
        if (finder) {
          cells.push({ x, y });
        }
        continue;
      }
      if (nextBit()) {
        cells.push({ x, y });
      }
    }
  }
  return cells;
});

function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(number);
}
</script>
