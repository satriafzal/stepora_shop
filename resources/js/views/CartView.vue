<template>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-black uppercase tracking-tight text-neutral-900 mb-8">Keranjang Belanja</h1>

    <div v-if="cartStore.items.length === 0" class="text-center py-20 bg-white rounded-2xl border border-neutral-200">
      <svg class="w-16 h-16 mx-auto text-neutral-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
      </svg>
      <h3 class="text-lg font-bold text-neutral-900">Keranjang Kamu Masih Kosong</h3>
      <p class="text-sm text-neutral-500 mt-1 mb-6">Yuk temukan sneakers impianmu sekarang!</p>
      <router-link
        to="/products"
        class="inline-block px-6 py-3 bg-neutral-900 text-white font-bold text-sm uppercase rounded-xl hover:bg-neutral-800 transition-colors"
      >
        Mulai Belanja
      </router-link>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2 space-y-4">
        <div
          v-for="(item, index) in cartStore.items"
          :key="index"
          class="flex items-center justify-between p-4 bg-white rounded-2xl border border-neutral-200"
        >
          <div class="flex items-center space-x-4">
            <div class="w-20 h-20 bg-neutral-100 rounded-xl flex items-center justify-center">
              <svg class="w-10 h-10 text-neutral-400" fill="currentColor" viewBox="0 0 24 24">
                <path d="M21.5 15.5c-.83 0-1.5.67-1.5 1.5v.5H4v-1c0-.55-.45-1-1-1s-1 .45-1 1v2c0 .55.45 1 1 1h18c.55 0 1-.45 1-1v-2c0-.83-.67-1.5-1.5-1.5zM20 7.5c-1.38 0-2.5 1.12-2.5 2.5v1.2L14.7 9.8c-.38-.25-.86-.25-1.24 0L10.5 11.7V9c0-.55-.45-1-1-1s-1 .45-1 1v4.3L4.9 12c-.54-.36-1.28-.21-1.64.33-.36.54-.21 1.28.33 1.64l4 2.67c.38.25.86.25 1.24 0L12 14.5l3.17 2.14c.38.25.86.25 1.24 0l4.5-3.03c.67-.45 1.09-1.21 1.09-2.02V10c0-1.38-1.12-2.5-2.5-2.5z"/>
              </svg>
            </div>
            <div>
              <h4 class="font-bold text-neutral-900">{{ item.name }}</h4>
              <p class="text-xs text-neutral-500">Size: {{ item.size || 42 }} | Color: {{ item.color || 'Default' }}</p>
              <p class="text-sm font-black text-neutral-900 mt-1">{{ formatRupiah(item.price) }}</p>
            </div>
          </div>
          <div class="flex items-center space-x-3">
            <button
              @click="cartStore.updateQuantity(index, item.quantity - 1)"
              class="w-8 h-8 rounded-lg border border-neutral-200 flex items-center justify-center font-bold text-neutral-600 hover:bg-neutral-100"
            >
              -
            </button>
            <span class="text-sm font-bold">{{ item.quantity }}</span>
            <button
              @click="cartStore.updateQuantity(index, item.quantity + 1)"
              class="w-8 h-8 rounded-lg border border-neutral-200 flex items-center justify-center font-bold text-neutral-600 hover:bg-neutral-100"
            >
              +
            </button>
            <button
              @click="cartStore.removeItem(index)"
              class="text-red-500 hover:text-red-700 ml-4 p-1 cursor-pointer"
              title="Hapus"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Checkout summary -->
      <div class="bg-white rounded-2xl border border-neutral-200 p-6 space-y-4 h-fit">
        <h3 class="text-lg font-black uppercase tracking-tight text-neutral-900">Ringkasan Pesanan</h3>
        <div class="space-y-2 text-sm text-neutral-600 pt-2 border-t border-neutral-100">
          <div class="flex justify-between">
            <span>Subtotal</span>
            <span class="font-bold text-neutral-900">{{ formatRupiah(cartStore.subtotal) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Estimasi Pengiriman</span>
            <span class="text-green-600 font-semibold">Gratis Ongkir</span>
          </div>
        </div>
        <div class="flex justify-between text-base font-black text-neutral-900 pt-4 border-t border-neutral-100">
          <span>Total</span>
          <span>{{ formatRupiah(cartStore.subtotal) }}</span>
        </div>
        <button class="w-full py-3.5 bg-neutral-900 text-white font-bold rounded-xl uppercase text-sm tracking-wider hover:bg-neutral-800 transition-colors shadow-lg cursor-pointer">
          Lanjut ke Pembayaran
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCartStore } from '../stores/cart';

const cartStore = useCartStore();

function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(number);
}
</script>
