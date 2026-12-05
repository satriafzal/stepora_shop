<template>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    <section
      v-if="isLoading"
      class="bg-white rounded-2xl border border-neutral-200/80 py-14 px-6 text-center space-y-3 shadow-sm animate-pulse"
    >
      <div class="w-14 h-14 rounded-full bg-[#f5f4f0] mx-auto"></div>
      <div class="h-6 w-52 bg-[#f5f4f0] rounded mx-auto"></div>
      <div class="h-4 w-64 bg-[#f5f4f0] rounded mx-auto"></div>
    </section>

    <section
      v-else-if="!order || (order.status !== 'processing' && order.status !== 'shipped' && order.status !== 'completed')"
      class="bg-white rounded-2xl border border-neutral-200/80 py-14 px-6 text-center space-y-4 shadow-sm"
    >
      <h1 class="text-lg font-bold uppercase text-[#212121]">Pembayaran Belum Ditemukan</h1>
      <p class="text-xs text-neutral-500">Status pembayaran untuk pesanan ini belum berhasil.</p>
      <router-link
        to="/orders"
        class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
      >
        Lihat Pesanan Saya
      </router-link>
    </section>

    <section
      v-else
      class="bg-white rounded-2xl border border-neutral-200/80 p-6 sm:p-10 text-center space-y-6 shadow-sm"
    >
      <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto">
        <Check class="w-7 h-7" />
      </div>

      <div class="space-y-1.5">
        <p class="text-[11px] font-bold tracking-widest uppercase text-neutral-400">PAYMENT SUCCESS</p>
        <h1 class="text-2xl sm:text-3xl font-bold uppercase text-[#212121]">Pembayaran Berhasil</h1>
        <p class="text-xs sm:text-sm text-neutral-500">
          Pesanan <strong class="font-mono text-[#212121]">{{ order.order_code }}</strong> sedang kami siapkan.
        </p>
      </div>

      <div class="bg-[#f5f4f0] rounded-2xl p-5 text-left space-y-2.5 text-xs">
        <div class="flex justify-between">
          <span class="text-neutral-500">Metode Pembayaran</span>
          <span class="font-semibold text-[#212121]">{{ order.payment_method }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-neutral-500">Kurir Pengiriman</span>
          <span class="font-semibold text-[#212121]">{{ order.courier_name }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-neutral-500">Jumlah Item</span>
          <span class="font-semibold text-[#212121]">{{ totalQuantity }} pasang</span>
        </div>
        <div class="pt-2 border-t border-neutral-200/80">
          <p class="text-neutral-500 mb-0.5">Dikirim ke:</p>
          <p class="font-bold text-[#212121]">{{ order.address_snapshot?.recipient_name }}</p>
          <p class="text-neutral-600">
            {{ order.address_snapshot?.address_line }}, {{ order.address_snapshot?.city }}
          </p>
        </div>
        <div class="pt-2 border-t border-neutral-200/80 flex justify-between text-sm font-bold text-[#212121]">
          <span>Total Dibayar</span>
          <span>{{ formatRupiah(order.total_price) }}</span>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <router-link
          :to="`/orders/${order.order_code}`"
          class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors"
        >
          Lihat Detail Pesanan
        </router-link>
        <router-link
          to="/products"
          class="w-full sm:w-auto px-7 py-3 rounded-full border border-[#212121] text-[#212121] text-xs font-bold tracking-widest uppercase hover:bg-[#212121] hover:text-white transition-colors"
        >
          Lanjut Belanja
        </router-link>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { Check } from '../icons';
import api from '../services/api';
import { formatRupiah } from '../utils/formatters';

const route = useRoute();
const order = ref(null);
const isLoading = ref(true);

const totalQuantity = computed(() =>
  (order.value?.items || []).reduce((sum, item) => sum + (item.quantity || 1), 0)
);

onMounted(async () => {
  try {
    const response = await api.get(`/orders/${route.params.code}`);
    order.value = response.data?.order || null;
  } catch {
    order.value = null;
  } finally {
    isLoading.value = false;
  }
});
</script>
