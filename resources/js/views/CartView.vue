<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb & Continue Shopping -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/products" class="hover:text-[#212121] transition-colors">Catalog</router-link>
        <span>/</span>
        <span class="text-[#212121] font-medium">Shopping Bag</span>
      </div>

      <router-link
        to="/products"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        <span>Continue Shopping</span>
      </router-link>
    </div>

    <!-- Page Header -->
    <div class="flex items-baseline justify-between">
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#212121] uppercase">
        Shopping Bag
        <span class="text-sm font-medium text-neutral-400 normal-case ml-1">
          ({{ cartStore.totalCount }} {{ cartStore.totalCount === 1 ? 'pair' : 'pairs' }})
        </span>
      </h1>
    </div>

    <!-- Empty Cart State -->
    <div
      v-if="cartStore.items.length === 0"
      class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-4 shadow-sm"
    >
      <div class="w-14 h-14 rounded-full bg-[#f5f4f0] flex items-center justify-center mx-auto text-[#212121]">
        <ShoppingBag class="w-6 h-6" />
      </div>
      <div class="space-y-1">
        <h2 class="text-lg font-bold text-[#212121] uppercase">Keranjang Belanja Masih Kosong</h2>
        <p class="text-xs sm:text-sm text-neutral-500 max-w-md mx-auto">
          Belum ada sepatu di dalam keranjang kamu. Yuk jelajahi koleksi sneakers terbaru dan pilih ukuran favoritmu.
        </p>
      </div>
      <div class="pt-2">
        <router-link
          to="/products"
          class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors"
        >
          Explore Sneakers
        </router-link>
      </div>
    </div>

    <!-- Active Cart Grid (Items List + Sticky Summary) -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column (8 Cols): Select All Bar + Cart Item Cards -->
      <div class="lg:col-span-8 space-y-3">
        <!-- Select All / Bulk Delete Bar -->
        <div class="bg-white rounded-2xl border border-neutral-200/80 px-5 py-3.5 flex items-center justify-between shadow-sm">
          <label class="inline-flex items-center gap-3 text-xs font-semibold text-[#212121] cursor-pointer select-none">
            <input
              type="checkbox"
              :checked="cartStore.allSelected"
              @change="cartStore.toggleSelectAll($event.target.checked)"
              class="w-4 h-4 rounded accent-[#212121] cursor-pointer"
            />
            <span>Pilih Semua ({{ cartStore.items.length }} varian)</span>
          </label>

          <button
            v-if="cartStore.selectedCount > 0"
            type="button"
            @click="cartStore.removeSelected()"
            class="text-xs font-semibold text-neutral-500 hover:text-red-600 transition-colors cursor-pointer"
          >
            Hapus Terpilih
          </button>
        </div>

        <!-- Cart Item Rows -->
        <div
          v-for="(item, index) in cartStore.items"
          :key="`${item.id}-${item.size}-${item.color}`"
          class="bg-white rounded-2xl border p-4 sm:p-5 flex items-center gap-3.5 sm:gap-5 transition-all shadow-sm"
          :class="item.selected !== false ? 'border-neutral-200/90' : 'border-neutral-200/50 opacity-65'"
        >
          <!-- Item Checkbox (PRD 3.4: Select specific items for checkout) -->
          <input
            type="checkbox"
            :checked="item.selected !== false"
            @change="cartStore.toggleSelect(index)"
            class="w-4 h-4 rounded accent-[#212121] shrink-0 cursor-pointer"
            :aria-label="`Select ${item.name}`"
          />

          <!-- Product Thumbnail (Edge-to-Edge without cream border) -->
          <router-link
            :to="`/products/${item.slug || item.id}`"
            class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden shrink-0 block bg-neutral-100"
          >
            <img
              :src="item.image"
              :alt="item.name"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 select-none"
            />
          </router-link>

          <!-- Product Info & Controls -->
          <div class="flex-1 min-w-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                {{ item.brand || 'Stepora' }}
              </p>
              <router-link
                :to="`/products/${item.slug || item.id}`"
                class="block text-xs sm:text-sm font-bold uppercase text-[#212121] truncate hover:opacity-75 transition-opacity"
              >
                {{ item.name }}
              </router-link>

              <!-- Variant Tags (Color & EU Size) -->
              <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                <span class="px-2.5 py-0.5 rounded-full bg-[#f5f4f0] text-[11px] font-medium text-neutral-700">
                  {{ item.color || 'Warm White' }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#f5f4f0] text-[11px] font-semibold text-[#212121]">
                  EU {{ item.size || 42 }}
                </span>
              </div>

              <p class="text-xs font-bold text-[#212121] pt-1">
                {{ formatRupiah(item.price) }}
                <span v-if="item.quantity > 1" class="text-neutral-400 font-normal ml-1">
                  (&times; {{ item.quantity }} = {{ formatRupiah(item.price * item.quantity) }})
                </span>
              </p>
            </div>

            <!-- Quantity Stepper & Delete Button -->
            <div class="flex items-center justify-between sm:justify-end gap-3 pt-2 sm:pt-0 border-t sm:border-t-0 border-neutral-100">
              <div class="flex flex-col items-end gap-1">
                <div class="inline-flex items-center bg-[#f5f4f0] rounded-full px-1.5 py-1">
                  <button
                    type="button"
                    @click="cartStore.updateQuantity(index, item.quantity - 1)"
                    class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold text-[#212121] hover:bg-white transition-colors cursor-pointer"
                    aria-label="Decrease quantity"
                  >
                    -
                  </button>
                  <span class="w-7 text-center text-xs font-bold text-[#212121]">
                    {{ item.quantity }}
                  </span>
                  <button
                    type="button"
                    :disabled="item.quantity >= (item.maxStock || 10)"
                    @click="handleUpdateQty(index, item.quantity + 1)"
                    class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold text-[#212121] disabled:opacity-30 hover:bg-white transition-colors cursor-pointer"
                    aria-label="Increase quantity"
                  >
                    +
                  </button>
                </div>
                <span
                  v-if="item.quantity >= (item.maxStock || 10)"
                  class="text-[10px] font-medium text-amber-700"
                >
                  Maks. stok ({{ item.maxStock || 10 }})
                </span>
              </div>

              <button
                type="button"
                @click="cartStore.removeItem(index)"
                class="p-2 rounded-full text-neutral-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                title="Hapus item"
                aria-label="Remove item"
              >
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column (4 Cols): Order Summary Card -->
      <div class="lg:col-span-4 bg-white rounded-2xl border border-neutral-200/80 p-6 space-y-5 lg:sticky lg:top-20 shadow-sm">
        <h2 class="text-sm font-bold tracking-widest uppercase text-[#212121]">
          Ringkasan Belanja
        </h2>

        <!-- Free Shipping Threshold Meter -->
        <div class="p-3.5 rounded-xl bg-[#f5f4f0] space-y-2">
          <p v-if="remainingForFreeShipping > 0" class="text-xs text-neutral-600">
            Tambah <strong class="text-[#212121]">{{ formatRupiah(remainingForFreeShipping) }}</strong> lagi untuk dapat <strong class="text-[#212121]">Gratis Ongkir</strong>!
          </p>
          <p v-else class="text-xs font-semibold text-emerald-700">
            ✓ Pesanan kamu memenuhi syarat Gratis Ongkir!
          </p>
          <div class="h-1.5 w-full rounded-full bg-neutral-200 overflow-hidden">
            <div
              class="h-full bg-[#212121] transition-all duration-300"
              :style="{ width: `${freeShippingProgress}%` }"
            ></div>
          </div>
        </div>

        <!-- Price Breakdown -->
        <div class="space-y-2.5 text-xs text-neutral-600 pt-2 border-t border-neutral-100">
          <div class="flex justify-between">
            <span>Total Item Dipilih</span>
            <span class="font-semibold text-[#212121]">{{ cartStore.selectedCount }} pasang</span>
          </div>
          <div class="flex justify-between">
            <span>Subtotal</span>
            <span class="font-bold text-[#212121]">{{ formatRupiah(cartStore.subtotal) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Estimasi Pengiriman</span>
            <span v-if="cartStore.subtotal >= FREE_SHIPPING_THRESHOLD" class="font-semibold text-emerald-700">
              Gratis
            </span>
            <span v-else class="text-neutral-500">
              Dihitung saat Checkout
            </span>
          </div>
        </div>

        <!-- Total Row -->
        <div class="flex items-baseline justify-between pt-4 border-t border-neutral-100">
          <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">Subtotal</span>
          <span class="text-lg font-bold text-[#212121]">{{ formatRupiah(cartStore.subtotal) }}</span>
        </div>

        <!-- Proceed to Checkout CTA -->
        <div class="space-y-2.5 pt-1">
          <button
            type="button"
            :disabled="cartStore.selectedCount === 0"
            @click="proceedToCheckout"
            class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-40 transition-colors cursor-pointer"
          >
            {{
              cartStore.selectedCount > 0
                ? `Checkout (${cartStore.selectedCount} Item)`
                : 'Pilih Minimal 1 Item'
            }}
          </button>

          <p class="text-[11px] text-neutral-400 text-center">
            Kode voucher promo dapat dimasukkan pada halaman Checkout.
          </p>
        </div>
      </div>
    </div>
    <!-- Toast Feedback -->
    <div
      v-if="toastText"
      class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium"
    >
      {{ toastText }}
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { ArrowLeft, ShoppingBag, Trash2 } from '../icons';
import { useCartStore } from '../stores/cart';
import { formatRupiah } from '../utils/formatters';

const router = useRouter();
const cartStore = useCartStore();

const FREE_SHIPPING_THRESHOLD = 1500000;
const toastText = ref('');
let toastTimer = null;

onMounted(() => {
  cartStore.fetchCart();
});

const remainingForFreeShipping = computed(() =>
  Math.max(0, FREE_SHIPPING_THRESHOLD - cartStore.subtotal)
);

const freeShippingProgress = computed(() =>
  Math.min(100, Math.round((cartStore.subtotal / FREE_SHIPPING_THRESHOLD) * 100))
);

async function handleUpdateQty(index, nextQty) {
  const result = await cartStore.updateQuantity(index, nextQty);
  if (result && !result.ok && result.message) {
    toastText.value = result.message;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastText.value = '';
    }, 3000);
  }
}

function proceedToCheckout() {
  if (cartStore.selectedCount === 0) {
    return;
  }
  router.push('/checkout');
}
</script>
