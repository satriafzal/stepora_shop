<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6 sm:pt-10 pb-28 md:pb-10 space-y-8">
    <!-- Loading Skeleton -->
    <div v-if="isLoading && !sneaker" class="bg-white rounded-2xl border border-neutral-200/80 p-6 sm:p-8 shadow-sm animate-pulse">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-6 space-y-3">
          <div class="h-80 sm:h-[400px] rounded-2xl bg-[#f5f4f0]"></div>
          <div class="grid grid-cols-4 gap-2.5">
            <div v-for="n in 4" :key="n" class="h-20 sm:h-24 rounded-xl bg-[#f5f4f0]"></div>
          </div>
        </div>
        <div class="md:col-span-6 space-y-4">
          <div class="h-4 w-32 bg-[#f5f4f0] rounded"></div>
          <div class="h-8 w-3/4 bg-[#f5f4f0] rounded"></div>
          <div class="h-6 w-40 bg-[#f5f4f0] rounded"></div>
          <div class="h-28 w-full bg-[#f5f4f0] rounded-xl mt-6"></div>
          <div class="h-12 w-full bg-[#f5f4f0] rounded-full"></div>
        </div>
      </div>
    </div>

    <!-- Not Found State -->
    <div v-else-if="notFound || !sneaker" class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-4 shadow-sm">
      <h1 class="text-xl font-bold uppercase text-[#212121]">Produk Tidak Ditemukan</h1>
      <p class="text-xs text-neutral-500">Sneakers yang kamu cari tidak tersedia atau sudah diarsipkan.</p>
      <router-link
        to="/products"
        class="inline-block px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors"
      >
        Kembali ke Katalog
      </router-link>
    </div>

    <template v-else>
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/products" class="hover:text-[#212121] transition-colors">Catalog</router-link>
        <span>/</span>
        <span class="text-[#212121] font-medium truncate max-w-[180px] sm:max-w-xs">{{ sneaker.name }}</span>
      </div>

      <router-link
        to="/products"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        <span>Back</span>
      </router-link>
    </div>

    <!-- Main Product Card (Clean & Proportionate 2-Column Layout) -->
    <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-8 shadow-sm">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <!-- Left (6 Cols): Direct Edge-to-Edge Sneaker Gallery (No Cream Frame) -->
        <div class="md:col-span-6 space-y-3">
          <!-- Main Image Container -->
          <div class="relative rounded-2xl h-80 sm:h-[400px] overflow-hidden">
            <span class="absolute top-3.5 left-3.5 z-10 bg-white text-[#212121] text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full shadow-sm">
              {{ sneaker.badge }}
            </span>

            <button
              type="button"
              @click="prevPhoto"
              class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-[#212121] text-[#212121] hover:text-white flex items-center justify-center shadow-sm transition-colors cursor-pointer"
              aria-label="Previous photo"
            >
              <ChevronLeft class="w-4 h-4" />
            </button>

            <img
              :src="currentGallery[activePhotoIdx] || activeVariant.image"
              :alt="`${sneaker.name} - ${activeVariant.color}`"
              class="w-full h-full object-cover rounded-2xl transition-all duration-300 select-none"
            />

            <button
              type="button"
              @click="nextPhoto"
              class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-[#212121] text-[#212121] hover:text-white flex items-center justify-center shadow-sm transition-colors cursor-pointer"
              aria-label="Next photo"
            >
              <ChevronRight class="w-4 h-4" />
            </button>
          </div>

          <!-- 4 Angle Thumbnails (Edge-to-Edge without Cream Padding) -->
          <div class="grid grid-cols-4 gap-2.5">
            <button
              v-for="(imgUrl, idx) in currentGallery"
              :key="idx"
              type="button"
              @click="activePhotoIdx = idx"
              class="h-20 sm:h-24 rounded-xl overflow-hidden border-2 transition-all cursor-pointer"
              :class="
                activePhotoIdx === idx
                  ? 'border-[#212121] opacity-100'
                  : 'border-transparent opacity-60 hover:opacity-100'
              "
            >
              <img
                :src="imgUrl"
                :alt="`Thumbnail ${idx + 1}`"
                class="w-full h-full object-cover select-none"
              />
            </button>
          </div>
        </div>

        <!-- Right (6 Cols): Clean Variant Selection & Details -->
        <div class="md:col-span-6 space-y-5">
          <!-- Brand, Title & Price -->
          <div class="space-y-1.5 border-b border-neutral-100 pb-4">
            <div class="flex items-center justify-between text-xs text-neutral-500">
              <span class="font-bold tracking-widest uppercase text-[11px]">
                {{ sneaker.brand }} &bull; {{ sneaker.category }}
              </span>
              <span class="font-semibold text-[#212121]">
                ★ {{ sneaker.rating.toFixed(1) }} ({{ sneaker.reviewsCount }})
              </span>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#212121] uppercase">
              {{ sneaker.name }}
            </h1>

            <div class="flex items-center gap-2 pt-0.5">
              <span class="text-lg font-bold text-[#212121]">
                {{ formatRupiah(finalUnitPrice) }}
              </span>
              <span
                v-if="selectedTypeVariant.priceAdjustment > 0"
                class="text-[11px] font-medium text-neutral-500"
              >
                (+{{ formatRupiah(selectedTypeVariant.priceAdjustment) }} {{ selectedTypeVariant.label }})
              </span>
            </div>
          </div>

          <!-- 1. Type Selector -->
          <div class="space-y-2">
            <span class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Tipe: <strong class="text-[#212121]">{{ selectedTypeVariant.label }}</strong>
            </span>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="(tVar, tIdx) in sneaker.typeVariants"
                :key="tVar.id"
                type="button"
                @click="selectedTypeIdx = tIdx"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer"
                :class="
                  selectedTypeIdx === tIdx
                    ? 'bg-[#212121] text-white border-[#212121]'
                    : 'bg-[#f5f4f0] text-[#212121] border-transparent hover:border-neutral-300'
                "
              >
                {{ tVar.label }}
              </button>
            </div>
          </div>

          <!-- 2. Color Swatches -->
          <div class="space-y-2">
            <span class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Warna: <strong class="text-[#212121]">{{ activeVariant.color }}</strong>
            </span>
            <div class="flex items-center gap-2.5">
              <button
                v-for="(variant, vIdx) in sneaker.variants"
                :key="variant.color"
                type="button"
                @click="selectColorVariant(vIdx)"
                class="w-7 h-7 rounded-full p-0.5 flex items-center justify-center transition-all cursor-pointer"
                :class="
                  selectedColorIdx === vIdx
                    ? 'ring-2 ring-[#212121]'
                    : 'ring-1 ring-neutral-300 hover:ring-neutral-500'
                "
                :title="variant.color"
              >
                <span
                  class="w-full h-full rounded-full border border-black/10"
                  :style="{ backgroundColor: variant.hex }"
                ></span>
              </button>
            </div>
          </div>

          <!-- 3. EU Size Grid + Size Chart Modal Link -->
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Ukuran (EU)
                </span>
                <span
                  v-if="selectedSizeObj && selectedSizeObj.stock <= 5 && selectedSizeObj.stock > 0"
                  class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full"
                >
                  Tersisa {{ selectedSizeObj.stock }} pasang
                </span>
              </div>

              <button
                type="button"
                @click="sizeChartOpen = true"
                class="text-xs font-semibold text-[#212121] underline underline-offset-4 hover:opacity-70 cursor-pointer"
              >
                Size Chart
              </button>
            </div>

            <div class="grid grid-cols-5 gap-2">
              <button
                v-for="sizeItem in availableSizes"
                :key="sizeItem.eu"
                type="button"
                :disabled="sizeItem.stock === 0"
                @click="selectSize(sizeItem)"
                class="py-2 rounded-xl text-xs font-bold border transition-colors"
                :class="
                  sizeItem.stock === 0
                    ? 'bg-neutral-100 text-neutral-300 border-neutral-200 line-through cursor-not-allowed'
                    : selectedSizeEu === sizeItem.eu
                      ? 'bg-[#212121] text-white border-[#212121] cursor-pointer'
                      : 'bg-[#f5f4f0] text-[#212121] border-transparent hover:border-[#212121] cursor-pointer'
                "
              >
                {{ sizeItem.eu }}
              </button>
            </div>
          </div>

          <!-- Quantity + Add to Bag + Wishlist Row -->
          <div class="flex items-center gap-2.5 pt-2">
            <!-- Quantity -->
            <div class="inline-flex items-center bg-[#f5f4f0] rounded-full px-1.5 py-1">
              <button
                type="button"
                :disabled="quantity <= 1"
                @click="quantity = Math.max(1, quantity - 1)"
                class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold text-[#212121] disabled:opacity-30 hover:bg-white cursor-pointer"
              >
                -
              </button>
              <span class="w-7 text-center text-xs font-bold text-[#212121]">{{ quantity }}</span>
              <button
                type="button"
                :disabled="!selectedSizeObj || quantity >= selectedSizeObj.stock"
                @click="quantity = Math.min(selectedSizeObj?.stock || 1, quantity + 1)"
                class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold text-[#212121] disabled:opacity-30 hover:bg-white cursor-pointer"
              >
                +
              </button>
            </div>

            <!-- Add to Bag -->
            <button
              type="button"
              :disabled="!selectedSizeObj || selectedSizeObj.stock === 0"
              @click="handleAddToCart"
              class="flex-1 py-3 px-5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-40 transition-colors cursor-pointer"
            >
              Add to Bag
            </button>

            <!-- Wishlist Heart -->
            <button
              type="button"
              @click="toggleWishlist"
              class="w-10 h-10 rounded-full bg-[#f5f4f0] hover:bg-neutral-200/70 flex items-center justify-center text-[#212121] transition-colors shrink-0 cursor-pointer"
              aria-label="Save to wishlist"
            >
              <Heart
                class="w-4 h-4"
                :class="isWishlisted ? 'fill-red-500 text-red-500' : ''"
              />
            </button>
          </div>

          <!-- Simple Clean Info Tabs (Deskripsi / Material / Perawatan) -->
          <div class="pt-4 border-t border-neutral-100 space-y-2.5">
            <div class="flex items-center gap-4 border-b border-neutral-100 pb-2">
              <button
                v-for="tab in infoTabs"
                :key="tab.id"
                type="button"
                @click="activeInfoTab = tab.id"
                class="text-[11px] font-bold tracking-wider uppercase pb-1 transition-colors cursor-pointer"
                :class="
                  activeInfoTab === tab.id
                    ? 'text-[#212121] border-b-2 border-[#212121]'
                    : 'text-neutral-400 hover:text-neutral-600'
                "
              >
                {{ tab.title }}
              </button>
            </div>
            <p class="text-xs text-neutral-600 leading-relaxed">
              {{ activeTabContent }}
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Simple Customer Reviews & Fit Bar -->
    <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-7 space-y-5 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-neutral-100 pb-4">
        <div>
          <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">VERIFIED REVIEWS</p>
          <h2 class="text-lg font-bold text-[#212121]">
            ★ {{ sneaker.rating.toFixed(1) }} &mdash; {{ sneaker.reviewsCount }} Ulasan Pembeli
          </h2>
        </div>

        <div class="flex items-center gap-2 text-xs">
          <span class="text-neutral-500">Kecocokan Ukuran:</span>
          <span class="px-3 py-1 rounded-full bg-[#f5f4f0] font-bold text-[#212121]">
            {{ sneaker.fitSummary.trueToSize }}% True to Size
          </span>
        </div>
      </div>

      <div v-if="sneaker.reviews?.length" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div
          v-for="review in sneaker.reviews"
          :key="review.id"
          class="p-4 rounded-xl bg-[#f5f4f0] space-y-2.5 flex flex-col justify-between"
        >
          <div class="space-y-2">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-[#212121]">★ {{ review.rating }}.0</span>
              <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full bg-white text-neutral-600">
                {{ review.fitLabel }}
              </span>
            </div>
            <p class="text-xs text-neutral-700 leading-relaxed">
              "{{ review.comment }}"
            </p>
            <div v-if="review.photo_url" class="pt-1">
              <img
                :src="review.photo_url"
                alt="Foto Ulasan Pembeli"
                class="w-14 h-14 sm:w-16 sm:h-16 rounded-lg object-cover border border-neutral-200/80 bg-white shadow-xs"
              />
            </div>
          </div>

          <div class="pt-2 border-t border-neutral-200/60 flex items-center justify-between text-[11px] text-neutral-500">
            <span class="font-semibold text-[#212121]">{{ review.author }}</span>
            <span>{{ review.variantBought }}</span>
          </div>
        </div>
      </div>
      <p v-else class="text-xs text-neutral-500 py-4 text-center bg-[#f5f4f0] rounded-xl">
        Belum ada ulasan terverifikasi untuk produk ini. Jadilah yang pertama mengulas setelah pesanan selesai!
      </p>
    </section>

    <!-- Related Sneakers (Compact 4-Column Cards matching Home/Catalog) -->
    <section class="space-y-4">
      <div class="flex items-center justify-between px-1">
        <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
          Related Sneakers
        </h2>
        <router-link to="/products" class="text-xs font-semibold text-neutral-500 hover:text-[#212121]">
          View All &rarr;
        </router-link>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <router-link
          v-for="rel in relatedSneakers"
          :key="rel.id"
          :to="`/products/${rel.slug}`"
          class="bg-white rounded-2xl p-4 border border-neutral-200/70 hover:shadow-md transition-all flex flex-col justify-between group"
        >
          <div class="h-36 sm:h-44 rounded-xl overflow-hidden mb-3">
            <img
              :src="rel.variants[0].image"
              :alt="rel.name"
              loading="lazy"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
          </div>

          <div>
            <p class="text-[10px] font-bold tracking-wider uppercase text-neutral-400">{{ rel.brand }}</p>
            <h3 class="text-xs font-bold uppercase text-[#212121] line-clamp-1 mt-0.5">
              {{ rel.name }}
            </h3>
            <p class="text-xs font-bold text-[#212121] mt-2">{{ formatRupiah(rel.price) }}</p>
          </div>
        </router-link>
      </div>
    </section>

    <!-- Size Chart Modal -->
    <Teleport to="body">
      <div
        v-if="sizeChartOpen"
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        @click.self="sizeChartOpen = false"
      >
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-xl border border-neutral-200">
          <div class="px-5 py-4 border-b border-neutral-100 flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#212121]">
              Panduan Ukuran (Size Chart)
            </h3>
            <button
              type="button"
              @click="sizeChartOpen = false"
              class="p-1 rounded-full hover:bg-neutral-100 text-neutral-500 cursor-pointer"
            >
              <X class="w-4 h-4" />
            </button>
          </div>

          <div class="p-5 overflow-x-auto">
            <table class="w-full text-xs text-left">
              <thead class="bg-[#f5f4f0] text-[11px] font-bold uppercase text-[#212121]">
                <tr>
                  <th class="py-2.5 px-3">EU</th>
                  <th class="py-2.5 px-3">US Men</th>
                  <th class="py-2.5 px-3">US Women</th>
                  <th class="py-2.5 px-3">UK</th>
                  <th class="py-2.5 px-3">CM</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-neutral-100">
                <tr
                  v-for="row in SIZE_CHART_DATA"
                  :key="row.eu"
                  :class="selectedSizeEu === row.eu ? 'bg-[#212121] text-white font-bold' : ''"
                >
                  <td class="py-2 px-3 font-semibold">EU {{ row.eu }}</td>
                  <td class="py-2 px-3">{{ row.usMen }}</td>
                  <td class="py-2 px-3">{{ row.usWomen }}</td>
                  <td class="py-2 px-3">{{ row.uk }}</td>
                  <td class="py-2 px-3">{{ row.cm }} cm</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Sticky Mobile Bottom Action Bar -->
    <div
      class="fixed bottom-0 inset-x-0 z-40 md:hidden bg-white/95 backdrop-blur-md border-t border-neutral-200/90 px-4 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_-12px_rgba(0,0,0,0.14)]"
    >
      <div class="flex items-center justify-between gap-3">
        <!-- Price & Active Variant Summary -->
        <div class="min-w-0">
          <p class="text-[11px] text-neutral-500 truncate">
            <span>{{ activeVariant.color }}</span>
            <span class="mx-1">&bull;</span>
            <span v-if="selectedSizeObj && selectedSizeObj.stock > 0" class="font-semibold text-[#212121]">
              EU {{ selectedSizeEu }}<template v-if="quantity > 1"> &times;{{ quantity }}</template>
            </span>
            <span v-else class="font-semibold text-red-600">Stok Habis</span>
          </p>
          <p class="text-sm font-bold text-[#212121] tracking-tight truncate">
            {{ formatRupiah(finalUnitPrice * quantity) }}
          </p>
        </div>

        <!-- Wishlist + Sticky Add to Bag -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            @click="toggleWishlist"
            class="w-10 h-10 rounded-full bg-[#f5f4f0] active:scale-95 flex items-center justify-center text-[#212121] transition-transform cursor-pointer"
            aria-label="Save to wishlist"
          >
            <Heart
              class="w-4 h-4"
              :class="isWishlisted ? 'fill-red-500 text-red-500' : ''"
            />
          </button>

          <button
            type="button"
            :disabled="!selectedSizeObj || selectedSizeObj.stock === 0"
            @click="handleAddToCart"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase active:scale-[0.98] disabled:opacity-40 transition-all cursor-pointer"
          >
            <ShoppingBag class="w-4 h-4 shrink-0" />
            <span>{{ !selectedSizeObj || selectedSizeObj.stock === 0 ? 'Habis' : 'Add to Bag' }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Simple Toast Notification -->
    <div
      v-if="toastText"
      class="fixed bottom-24 md:bottom-6 right-4 sm:right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium flex items-center gap-3 max-w-[calc(100vw-2rem)]"
    >
      <span class="truncate">{{ toastText }}</span>
      <router-link to="/cart" class="underline font-bold shrink-0">
        View Bag
      </router-link>
    </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowLeft, ChevronLeft, ChevronRight, Heart, ShoppingBag, X } from '../icons';
import { useCartStore } from '../stores/cart';
import { useWishlistStore } from '../stores/wishlist';
import { SIZE_CHART_DATA } from '../data/sneakers';
import api from '../services/api';
import { formatRupiah } from '../utils/formatters';

const route = useRoute();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();

const sneaker = ref(null);
const relatedSneakers = ref([]);
const isLoading = ref(true);
const notFound = ref(false);

const selectedTypeIdx = ref(0);
const selectedColorIdx = ref(0);
const selectedSizeEu = ref(null);
const activePhotoIdx = ref(0);
const quantity = ref(1);
const activeInfoTab = ref('description');
const sizeChartOpen = ref(false);

const toastText = ref('');
let toastTimer = null;

async function fetchProductDetail(slug) {
  if (!slug) return;
  isLoading.value = true;
  notFound.value = false;
  try {
    const response = await api.get(`/products/${slug}`);
    sneaker.value = response.data?.product || null;
    relatedSneakers.value = response.data?.related || [];
    selectedTypeIdx.value = 0;
    selectedColorIdx.value = 0;
    activePhotoIdx.value = 0;
    quantity.value = 1;
    syncDefaultAvailableSize();
  } catch (err) {
    sneaker.value = null;
    relatedSneakers.value = [];
    if (err.response?.status === 404) {
      notFound.value = true;
    }
  } finally {
    isLoading.value = false;
  }
}

watch(
  () => route.params.slug,
  (slug) => {
    fetchProductDetail(slug);
  },
  { immediate: true }
);

const selectedTypeVariant = computed(
  () =>
    sneaker.value?.typeVariants?.[selectedTypeIdx.value] ||
    sneaker.value?.typeVariants?.[0] || { id: 'std', label: 'Standard Fit', priceAdjustment: 0 }
);

const activeVariant = computed(
  () =>
    sneaker.value?.variants?.[selectedColorIdx.value] ||
    sneaker.value?.variants?.[0] || { color: 'Default', hex: '#EAE5DC', image: '', gallery: [] }
);

const currentGallery = computed(() =>
  activeVariant.value.gallery?.length ? activeVariant.value.gallery : [activeVariant.value.image].filter(Boolean)
);

const availableSizes = computed(() => {
  if (!sneaker.value) return [];
  const matrix = sneaker.value.skuMatrix || [];
  if (!matrix.length) {
    return sneaker.value.sizes || [];
  }

  const matched = matrix.filter(
    (row) =>
      row.type_variant === selectedTypeVariant.value.label &&
      row.color === activeVariant.value.color
  );

  if (!matched.length) {
    return sneaker.value.sizes || [];
  }

  return [...matched]
    .sort((a, b) => Number(a.size) - Number(b.size))
    .map((row) => ({
      eu: row.size,
      stock: row.stock,
      variantId: row.id,
      sku: row.sku,
      priceAdjustment: row.price_adjustment,
    }));
});

function syncDefaultAvailableSize() {
  const sizes = availableSizes.value;
  const currentStillValid = sizes.find((s) => s.eu === selectedSizeEu.value && s.stock > 0);
  if (currentStillValid) {
    if (quantity.value > currentStillValid.stock) {
      quantity.value = currentStillValid.stock;
    }
    return;
  }
  const firstAvailable = sizes.find((s) => s.stock > 0);
  selectedSizeEu.value = firstAvailable ? firstAvailable.eu : null;
  quantity.value = 1;
}

watch([selectedTypeIdx, selectedColorIdx], () => {
  syncDefaultAvailableSize();
});

const selectedSizeObj = computed(() =>
  availableSizes.value.find((s) => s.eu === selectedSizeEu.value)
);

const finalUnitPrice = computed(() => {
  if (!sneaker.value) return 0;
  const adj =
    selectedSizeObj.value?.priceAdjustment ?? selectedTypeVariant.value?.priceAdjustment ?? 0;
  return sneaker.value.price + adj;
});

const isWishlisted = computed(() => (sneaker.value ? wishlistStore.has(sneaker.value.id) : false));

const infoTabs = [
  { id: 'description', title: 'Deskripsi' },
  { id: 'materials', title: 'Material' },
  { id: 'care', title: 'Perawatan' },
];

const activeTabContent = computed(() => {
  if (!sneaker.value) return '';
  if (activeInfoTab.value === 'materials') {
    return sneaker.value.materialInfo;
  }
  if (activeInfoTab.value === 'care') {
    return sneaker.value.careGuide;
  }
  return sneaker.value.description;
});

function selectColorVariant(idx) {
  selectedColorIdx.value = idx;
  activePhotoIdx.value = 0;
}

function selectSize(sizeItem) {
  if (sizeItem.stock === 0) {
    return;
  }
  selectedSizeEu.value = sizeItem.eu;
  if (quantity.value > sizeItem.stock) {
    quantity.value = sizeItem.stock;
  }
}

function nextPhoto() {
  if (!currentGallery.value.length) return;
  activePhotoIdx.value = (activePhotoIdx.value + 1) % currentGallery.value.length;
}

function prevPhoto() {
  if (!currentGallery.value.length) return;
  activePhotoIdx.value =
    (activePhotoIdx.value - 1 + currentGallery.value.length) % currentGallery.value.length;
}

async function handleAddToCart() {
  if (!sneaker.value || !selectedSizeObj.value || selectedSizeObj.value.stock === 0) {
    return;
  }

  const variantLabel = `${activeVariant.value.color} (${selectedTypeVariant.value.label})`;
  const result = await cartStore.addItem(
    {
      id: sneaker.value.id,
      slug: sneaker.value.slug,
      name: sneaker.value.name,
      brand: sneaker.value.brand,
      price: finalUnitPrice.value,
      image: activeVariant.value.image,
      raw_color: activeVariant.value.color,
      type_variant: selectedTypeVariant.value.label,
    },
    selectedSizeEu.value,
    variantLabel,
    quantity.value,
    selectedSizeObj.value.variantId || null
  );

  if (result.ok) {
    showToast(`Added ${quantity.value}x ${sneaker.value.name} (EU ${selectedSizeEu.value})`);
  } else {
    showToast(result.message || 'Gagal menambahkan ke keranjang.');
  }
}

async function toggleWishlist() {
  if (!sneaker.value) return;
  try {
    const added = await wishlistStore.toggle(sneaker.value.id);
    showToast(added ? 'Saved to favorites' : 'Removed from favorites');
  } catch {
    showToast('Gagal memperbarui wishlist.');
  }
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
