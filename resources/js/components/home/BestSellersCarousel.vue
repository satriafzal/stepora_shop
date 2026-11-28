<template>
  <section class="px-2.5 sm:px-4 pt-12 sm:pt-16">
    <!-- Header Row: Underlined Title + Circular Arrow Controls -->
    <div class="flex items-center justify-between px-1 sm:px-2 mb-5">
      <WordReveal
        tag="h2"
        text="BEST SELLERS"
        wrapper-class="text-xs sm:text-[13px] font-semibold tracking-[0.15em] uppercase text-[#212121] border-b-[1.5px] border-[#212121] pb-1"
      />

      <div class="flex items-center gap-2">
        <motion.button
          type="button"
          :while-hover="{ scale: 1.06 }"
          :while-press="{ scale: 0.92 }"
          @click="scrollCarousel(-1)"
          class="w-9 h-9 rounded-full border border-neutral-400/80 flex items-center justify-center text-[#212121] hover:bg-[#212121] hover:text-white hover:border-[#212121] transition-colors cursor-pointer"
          aria-label="Previous best sellers"
        >
          <ChevronLeft class="w-4 h-4" :stroke-width="1.6" />
        </motion.button>

        <motion.button
          type="button"
          :while-hover="{ scale: 1.06 }"
          :while-press="{ scale: 0.92 }"
          @click="scrollCarousel(1)"
          class="w-9 h-9 rounded-full border border-neutral-400/80 flex items-center justify-center text-[#212121] hover:bg-[#212121] hover:text-white hover:border-[#212121] transition-colors cursor-pointer"
          aria-label="Next best sellers"
        >
          <ChevronRight class="w-4 h-4" :stroke-width="1.6" />
        </motion.button>
      </div>
    </div>

    <!-- Horizontal Scrollable Product Track -->
    <div
      ref="trackRef"
      class="flex gap-3.5 overflow-x-auto no-scrollbar scroll-smooth pb-2"
    >
      <motion.article
        v-for="(product, idx) in products"
        :key="product.id"
        :initial="{ opacity: 0, y: 24 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.5, delay: Math.min(idx * 0.07, 0.28), ease: [0.22, 1, 0.36, 1] }"
        class="w-[278px] sm:w-[315px] lg:w-[calc(25%-10.5px)] min-w-[272px] shrink-0 bg-white rounded-2xl p-5 flex flex-col justify-between group relative border border-black/[0.03] hover:shadow-[0_12px_32px_rgba(0,0,0,0.06)] transition-shadow duration-300"
      >
        <!-- Top Row: Badge + Wishlist Toggle -->
        <div class="flex items-center justify-between z-10">
          <span class="bg-[#eceae3] text-[#212121] text-[10px] font-bold tracking-[0.1em] uppercase px-2.5 py-1 rounded-full">
            {{ product.badge }}
          </span>

          <motion.button
            type="button"
            :while-press="{ scale: 0.8 }"
            @click="toggleWishlist(product.id)"
            class="p-1.5 rounded-full text-neutral-400 hover:text-[#212121] transition-colors cursor-pointer"
            :aria-label="`Save ${product.name} to wishlist`"
          >
            <Heart
              class="w-4 h-4 transition-colors"
              :class="wishlistedIds.includes(product.id) ? 'fill-red-500 text-red-500' : ''"
              :stroke-width="1.7"
            />
          </motion.button>
        </div>

        <!-- Studio Sneaker Image + Interactive Variant Transition -->
        <div class="relative h-52 sm:h-56 my-3 rounded-xl overflow-hidden bg-[#f9f9f7] flex items-center justify-center">
          <router-link :to="`/products/${product.slug}`" class="w-full h-full flex items-center justify-center p-4">
            <AnimatePresence mode="wait">
              <motion.img
                :key="selectedVariant(product).color"
                :src="selectedVariant(product).image"
                :alt="`${product.name} in ${selectedVariant(product).color}`"
                loading="lazy"
                :initial="{ opacity: 0, scale: 0.96 }"
                :animate="{ opacity: 1, scale: 1 }"
                :exit="{ opacity: 0, scale: 0.96 }"
                :transition="{ duration: 0.24, ease: 'easeOut' }"
                class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-500 select-none"
              />
            </AnimatePresence>
          </router-link>

          <!-- Hover EU Size Quick-Add Drawer (Aligned with PRD SKU Variant Stock Check) -->
          <div
            class="absolute inset-x-2 bottom-2 bg-white/95 backdrop-blur-md rounded-xl p-2.5 border border-black/[0.06] shadow-md translate-y-[120%] opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 z-20"
          >
            <p class="text-[10px] font-bold tracking-[0.12em] uppercase text-neutral-500 mb-1.5 px-0.5">
              Quick Add &mdash; EU Size
            </p>
            <div class="grid grid-cols-6 gap-1">
              <button
                v-for="sizeObj in product.sizes"
                :key="sizeObj.eu"
                type="button"
                :disabled="sizeObj.stock === 0"
                @click="quickAddVariant(product, sizeObj.eu)"
                class="py-1 rounded-md text-[11px] font-semibold transition-colors"
                :class="
                  sizeObj.stock === 0
                    ? 'text-neutral-300 line-through cursor-not-allowed bg-neutral-50'
                    : 'text-[#212121] hover:bg-[#212121] hover:text-white bg-neutral-100/80 cursor-pointer'
                "
              >
                {{ sizeObj.eu }}
              </button>
            </div>
          </div>
        </div>

        <!-- Bottom Product Meta: Name, Active Colorway, Swatches & Price -->
        <div class="pt-1">
          <router-link :to="`/products/${product.slug}`" class="block">
            <h3 class="text-[11px] sm:text-xs font-bold tracking-[0.04em] uppercase text-[#212121] line-clamp-1 group-hover:opacity-75 transition-opacity">
              {{ product.name }}
            </h3>
          </router-link>
          <p class="text-xs text-neutral-500 mt-0.5">
            {{ selectedVariant(product).color }}
          </p>

          <div class="flex items-center justify-between mt-3.5">
            <!-- Color Variant Swatches -->
            <div class="flex items-center gap-2">
              <button
                v-for="(variant, vIndex) in product.variants"
                :key="variant.color"
                type="button"
                @click="activeVariantMap[product.id] = vIndex"
                class="w-5 h-5 rounded-full p-[2px] flex items-center justify-center transition-all cursor-pointer"
                :class="
                  (activeVariantMap[product.id] ?? 0) === vIndex
                    ? 'ring-1 ring-[#212121]'
                    : 'ring-1 ring-neutral-300 hover:ring-neutral-500'
                "
                :title="variant.color"
                :aria-label="`Select color ${variant.color}`"
              >
                <span
                  class="w-full h-full rounded-full border border-black/10"
                  :style="{ backgroundColor: variant.hex }"
                ></span>
              </button>
            </div>

            <!-- Price -->
            <span class="text-xs font-bold text-[#212121]">
              {{ formatRupiah(product.price) }}
            </span>
          </div>

          <!-- View Detail Product Button -->
          <router-link
            :to="`/products/${product.slug}`"
            class="mt-4 w-full py-2.5 px-4 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-[11px] font-bold tracking-[0.13em] uppercase text-center transition-colors block"
          >
            View Detail Product
          </router-link>
        </div>
      </motion.article>
    </div>

    <!-- Subtle Floating Add-to-Cart Toast -->
    <AnimatePresence>
      <motion.div
        v-if="toastMessage"
        :initial="{ opacity: 0, y: 20, scale: 0.95 }"
        :animate="{ opacity: 1, y: 0, scale: 1 }"
        :exit="{ opacity: 0, y: 14, scale: 0.95 }"
        class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-xl text-xs font-medium tracking-wide flex items-center gap-3"
      >
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span>{{ toastMessage }}</span>
        <router-link to="/cart" class="underline font-bold ml-1 hover:text-neutral-200">
          View Bag
        </router-link>
      </motion.div>
    </AnimatePresence>
  </section>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { motion, AnimatePresence } from 'motion-v';
import { ChevronLeft, ChevronRight, Heart } from 'lucide-vue-next';
import { useCartStore } from '../../stores/cart';
import WordReveal from '../animations/WordReveal.vue';

const cartStore = useCartStore();
const trackRef = ref(null);
const activeVariantMap = reactive({});
const wishlistedIds = ref([]);
const toastMessage = ref('');
let toastTimeout = null;

const products = [
  {
    id: 101,
    slug: 'stepora-canvas-cruiser-slip-on',
    name: "WOMEN'S CANVAS CRUISER SLIP ON",
    price: 1199000,
    badge: 'NEW',
    variants: [
      {
        color: 'Warm White',
        hex: '#EAE5DC',
        image: 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Sage Mist',
        hex: '#9BA59B',
        image: 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 37, stock: 5 },
      { eu: 38, stock: 8 },
      { eu: 39, stock: 4 },
      { eu: 40, stock: 0 },
      { eu: 41, stock: 6 },
      { eu: 42, stock: 3 },
    ],
  },
  {
    id: 102,
    slug: 'stepora-aero-cruiser-slip-on',
    name: "MEN'S AERO CRUISER SLIP ON",
    price: 1499000,
    badge: 'NEW',
    variants: [
      {
        color: 'Blizzard',
        hex: '#F0F1F3',
        image: 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Core Slate',
        hex: '#5D6B78',
        image: 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 40, stock: 7 },
      { eu: 41, stock: 5 },
      { eu: 42, stock: 9 },
      { eu: 43, stock: 4 },
      { eu: 44, stock: 2 },
      { eu: 45, stock: 0 },
    ],
  },
  {
    id: 103,
    slug: 'stepora-runner-nz-knit',
    name: "WOMEN'S RUNNER NZ SLIP ON",
    price: 1599000,
    badge: 'NEW',
    variants: [
      {
        color: 'Mushroom',
        hex: '#B8ADA1',
        image: 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Dusty Rose',
        hex: '#C49A98',
        image: 'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 37, stock: 4 },
      { eu: 38, stock: 6 },
      { eu: 39, stock: 2 },
      { eu: 40, stock: 5 },
      { eu: 41, stock: 0 },
      { eu: 42, stock: 3 },
    ],
  },
  {
    id: 104,
    slug: 'nike-air-zoom-pegasus-41',
    name: 'AIR ZOOM PEGASUS 41 ROAD RUNNER',
    price: 2099000,
    badge: 'BEST SELLER',
    variants: [
      {
        color: 'Anthracite',
        hex: '#4A494B',
        image: 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Crimson Pulse',
        hex: '#B83333',
        image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 39, stock: 6 },
      { eu: 40, stock: 4 },
      { eu: 41, stock: 8 },
      { eu: 42, stock: 5 },
      { eu: 43, stock: 3 },
      { eu: 44, stock: 2 },
    ],
  },
  {
    id: 106,
    slug: 'adidas-ultraboost-light-26',
    name: 'ULTRABOOST LIGHTKNIT 26',
    price: 2499000,
    badge: 'BEST SELLER',
    variants: [
      {
        color: 'Volt Olive',
        hex: '#768A6E',
        image: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Obsidian',
        hex: '#232325',
        image: 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 40, stock: 3 },
      { eu: 41, stock: 7 },
      { eu: 42, stock: 4 },
      { eu: 43, stock: 0 },
      { eu: 44, stock: 5 },
      { eu: 45, stock: 2 },
    ],
  },
  {
    id: 109,
    slug: 'nike-dunk-low-retro-court',
    name: 'COURT VISION DUNK LOW RETRO',
    price: 1749000,
    badge: 'NEW',
    variants: [
      {
        color: 'Chalk Cream',
        hex: '#EDEAE2',
        image: 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=700&q=80',
      },
      {
        color: 'Navy Ink',
        hex: '#2D3A4B',
        image: 'https://images.unsplash.com/photo-1584735175315-9d5df23860e6?auto=format&fit=crop&w=700&q=80',
      },
    ],
    sizes: [
      { eu: 38, stock: 4 },
      { eu: 39, stock: 6 },
      { eu: 40, stock: 5 },
      { eu: 41, stock: 3 },
      { eu: 42, stock: 7 },
      { eu: 43, stock: 4 },
    ],
  },
];

function selectedVariant(product) {
  const index = activeVariantMap[product.id] ?? 0;
  return product.variants[index] || product.variants[0];
}

function scrollCarousel(direction) {
  if (!trackRef.value) {
    return;
  }
  const scrollAmount = trackRef.value.clientWidth * 0.75;
  trackRef.value.scrollBy({
    left: direction * scrollAmount,
    behavior: 'smooth',
  });
}

function toggleWishlist(productId) {
  const idx = wishlistedIds.value.indexOf(productId);
  if (idx > -1) {
    wishlistedIds.value.splice(idx, 1);
  } else {
    wishlistedIds.value.push(productId);
  }
}

function quickAddVariant(product, euSize) {
  const variant = selectedVariant(product);
  cartStore.addItem(
    {
      id: product.id,
      name: product.name,
      price: product.price,
      image: variant.image,
    },
    euSize,
    variant.color
  );

  toastMessage.value = `Added ${product.name} (${variant.color}, EU ${euSize})`;
  if (toastTimeout) {
    clearTimeout(toastTimeout);
  }
  toastTimeout = setTimeout(() => {
    toastMessage.value = '';
  }, 3200);
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value);
}
</script>
