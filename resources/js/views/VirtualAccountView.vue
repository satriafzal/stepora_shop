<template>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-xs text-neutral-500">
      <router-link to="/" class="hover:text-[#212121] transition-colors">Home</router-link>
      <span>/</span>
      <span class="text-[#212121] font-medium">Pembayaran Virtual Account</span>
    </div>

    <!-- Order Not Found -->
    <section
      v-if="!order"
      class="bg-white rounded-2xl border border-neutral-200/80 py-14 px-6 text-center space-y-4 shadow-sm"
    >
      <h1 class="text-lg font-bold uppercase text-[#212121]">Pesanan Tidak Ditemukan</h1>
      <router-link
        to="/orders"
        class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
      >
        Lihat Pesanan Saya
      </router-link>
    </section>

    <!-- Expired / Failed -->
    <section
      v-else-if="order.status === 'cancelled'"
      class="bg-white rounded-2xl border border-neutral-200/80 py-12 px-6 text-center space-y-4 shadow-sm"
    >
      <div class="w-14 h-14 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto">
        <X class="w-7 h-7" />
      </div>
      <div class="space-y-1">
        <h1 class="text-xl font-bold uppercase text-[#212121]">Pesanan Gagal Dibuat</h1>
        <p class="text-xs sm:text-sm text-neutral-500 max-w-sm mx-auto">
          {{ order.cancel_reason || 'Batas waktu pembayaran habis.' }} Item kamu masih tersimpan di keranjang.
        </p>
      </div>
      <router-link
        to="/cart"
        class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
      >
        Kembali ke Keranjang
      </router-link>
    </section>

    <!-- Pending Virtual Account Payment -->
    <section
      v-else-if="order.status === 'pending_payment'"
      class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-7 space-y-6 shadow-sm"
    >
      <!-- Header + Countdown -->
      <div class="flex items-start justify-between gap-4 border-b border-neutral-100 pb-4">
        <div>
          <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">Virtual Account</p>
          <h1 class="text-xl font-bold uppercase text-[#212121]">Bank {{ order.va_bank }}</h1>
          <p class="text-[11px] font-mono text-neutral-500 mt-0.5">{{ order.order_code }}</p>
        </div>
        <div class="text-right">
          <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">Sisa Waktu</p>
          <p
            class="font-mono text-2xl font-bold"
            :class="remainingSeconds <= 60 ? 'text-red-600' : 'text-[#212121]'"
          >
            {{ formatted }}
          </p>
        </div>
      </div>

      <div class="h-1.5 w-full rounded-full bg-neutral-100 overflow-hidden">
        <div
          class="h-full transition-all duration-1000 ease-linear"
          :class="remainingSeconds <= 60 ? 'bg-red-500' : 'bg-[#212121]'"
          :style="{ width: `${(remainingSeconds / PAYMENT_TIMEOUT_SECONDS) * 100}%` }"
        ></div>
      </div>

      <!-- VA Number -->
      <div class="p-4 rounded-2xl bg-[#f5f4f0] space-y-1.5">
        <p class="text-[11px] font-bold tracking-wider uppercase text-neutral-500">Nomor Virtual Account</p>
        <div class="flex items-center justify-between gap-3">
          <p class="font-mono text-lg sm:text-2xl font-bold tracking-wider text-[#212121]">
            {{ formattedVaNumber }}
          </p>
          <button
            type="button"
            @click="copyText(order.va_number, 'va')"
            class="px-4 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-wider uppercase shrink-0 cursor-pointer"
          >
            {{ copiedField === 'va' ? 'Tersalin' : 'Salin' }}
          </button>
        </div>
      </div>

      <!-- Amount -->
      <div class="p-4 rounded-2xl border border-neutral-200 flex items-center justify-between gap-3">
        <div>
          <p class="text-[11px] font-bold tracking-wider uppercase text-neutral-500">Total Pembayaran</p>
          <p class="text-lg font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</p>
        </div>
        <button
          type="button"
          @click="copyText(String(order.total_price), 'amount')"
          class="px-4 py-2 rounded-full border border-[#212121] text-[#212121] text-[11px] font-bold tracking-wider uppercase shrink-0 cursor-pointer"
        >
          {{ copiedField === 'amount' ? 'Tersalin' : 'Salin' }}
        </button>
      </div>

      <!-- Instructions -->
      <div class="space-y-2">
        <p class="text-[11px] font-bold tracking-wider uppercase text-[#212121]">Cara Pembayaran</p>
        <ol class="space-y-1.5 text-xs text-neutral-600 list-decimal list-inside">
          <li>Buka aplikasi m-banking atau ATM {{ order.va_bank }}.</li>
          <li>Pilih menu <strong>Transfer &rarr; Virtual Account</strong>.</li>
          <li>Masukkan nomor Virtual Account di atas.</li>
          <li>Pastikan nama merchant <strong>STEPORA FOOTWEAR</strong> dan nominal sudah sesuai.</li>
          <li>Konfirmasi dengan PIN. Status pesanan akan otomatis berubah menjadi lunas.</li>
        </ol>
      </div>

      <!-- NOTE [PAYMENT-GATEWAY]: Tombol simulasi ini diganti webhook payment gateway saat tahap backend -->
      <div class="space-y-2 pt-2 border-t border-neutral-100">
        <button
          type="button"
          @click="simulatePayment"
          class="w-full py-3.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
        >
          Simulasi: Saya Sudah Bayar
        </button>
        <router-link
          :to="`/orders/${order.order_code}`"
          class="block text-center text-xs font-semibold text-neutral-500 hover:text-[#212121]"
        >
          Bayar Nanti &mdash; Lihat Detail Pesanan
        </router-link>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { X } from 'lucide-vue-next';
import { useCartStore } from '../stores/cart';
import { useCountdown } from '../composables/useCountdown';
import { PAYMENT_TIMEOUT_SECONDS, findOrder, markOrderExpired, markOrderPaid } from '../data/orders';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();

const order = ref(findOrder(route.params.code));
const copiedField = ref('');

const { formatted, remainingSeconds, isExpired } = useCountdown(() =>
  order.value?.status === 'pending_payment' ? order.value.payment_expires_at : null
);

const formattedVaNumber = computed(() =>
  (order.value?.va_number || '').replace(/(.{4})/g, '$1 ').trim()
);

onMounted(() => {
  if (order.value?.status === 'processing') {
    router.replace(`/payment/success/${order.value.order_code}`);
  }
});

watch(
  isExpired,
  (expired) => {
    if (expired && order.value?.status === 'pending_payment') {
      order.value = markOrderExpired(order.value.order_code);
    }
  },
  { immediate: true }
);

function simulatePayment() {
  const updated = markOrderPaid(order.value.order_code);
  order.value = updated;
  if (updated?.status === 'processing') {
    cartStore.removeByKeys(updated.items.map((item) => item.cart_key).filter(Boolean));
    router.replace(`/payment/success/${updated.order_code}`);
  }
}

function copyText(text, field) {
  navigator.clipboard?.writeText(text);
  copiedField.value = field;
  setTimeout(() => {
    copiedField.value = '';
  }, 2000);
}

function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(number);
}
</script>
