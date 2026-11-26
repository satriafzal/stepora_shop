<template>
  <section class="relative px-2.5 sm:px-4 pt-3.5">
    <!-- Floating Promo Pill (Top-Left Overlap matching design reference) -->
    <AnimatePresence>
      <motion.div
        v-if="showBadge"
        :initial="{ opacity: 0, scale: 0.9, y: -8 }"
        :animate="{ opacity: 1, scale: 1, y: 0 }"
        :exit="{ opacity: 0, scale: 0.85 }"
        :transition="{ duration: 0.35, ease: 'easeOut' }"
        class="relative z-30 inline-flex items-center mb-2 sm:mb-0 sm:absolute sm:-top-2.5 sm:left-6 bg-[#181818] text-white rounded-full pl-4 pr-2.5 py-2 shadow-lg border border-white/10"
      >
        <button
          type="button"
          @click="promoModalOpen = true"
          class="text-xs font-bold tracking-[0.08em] uppercase hover:text-neutral-200 transition-colors cursor-pointer"
        >
          GET 10% OFF
        </button>
        <button
          type="button"
          @click="showBadge = false"
          class="ml-2.5 p-0.5 rounded-full text-white/75 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
          aria-label="Dismiss promo"
        >
          <X class="w-3.5 h-3.5" />
        </button>
      </motion.div>
    </AnimatePresence>

    <!-- 4-Column Studio Category Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
      <motion.div
        v-for="(category, index) in categoryCards"
        :key="category.label"
        :initial="{ opacity: 0, y: 28 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.55, delay: index * 0.08, ease: [0.22, 1, 0.36, 1] }"
      >
        <router-link
          :to="category.to"
          :style="{ backgroundColor: category.bgColor }"
          class="group relative h-[360px] sm:h-[420px] rounded-2xl overflow-hidden flex items-center justify-center p-6 block shadow-xs"
        >
          <!-- Subtle Radial Studio Spotlight -->
          <div
            class="absolute inset-0 opacity-40 pointer-events-none"
            style="background: radial-gradient(circle at 50% 52%, rgba(255,255,255,0.28) 0%, rgba(0,0,0,0.14) 85%);"
          ></div>

          <!-- Sneaker Studio Cutout / Side Profile Visual -->
          <div class="relative w-full h-full flex items-center justify-center">
            <img
              :src="category.image"
              :alt="category.label"
              loading="lazy"
              class="w-[86%] max-w-[290px] h-52 object-cover rounded-xl shadow-[0_22px_32px_-12px_rgba(0,0,0,0.38)] group-hover:scale-105 group-hover:-translate-y-1.5 transition-all duration-500 ease-out select-none"
            />
          </div>

          <!-- Centered Translucent Pill Button -->
          <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none">
            <span
              class="px-6 py-2 rounded-full border border-white/85 bg-black/20 backdrop-blur-[3px] text-white text-[11px] font-semibold tracking-[0.15em] uppercase group-hover:bg-white group-hover:text-[#212121] group-hover:border-white transition-all duration-300 shadow-xs"
            >
              {{ category.label }}
            </span>
          </div>
        </router-link>
      </motion.div>
    </div>

    <!-- Voucher Code Modal (Connected to PRD Voucher Feature) -->
    <AnimatePresence>
      <motion.div
        v-if="promoModalOpen"
        :initial="{ opacity: 0 }"
        :animate="{ opacity: 1 }"
        :exit="{ opacity: 0 }"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="promoModalOpen = false"
      >
        <motion.div
          :initial="{ opacity: 0, scale: 0.94, y: 16 }"
          :animate="{ opacity: 1, scale: 1, y: 0 }"
          :exit="{ opacity: 0, scale: 0.94, y: 12 }"
          :transition="{ type: 'spring', stiffness: 360, damping: 28 }"
          class="bg-[#f5f4f0] text-[#212121] rounded-2xl max-w-md w-full p-7 sm:p-8 relative shadow-2xl border border-black/10 space-y-5 text-center"
        >
          <button
            type="button"
            @click="promoModalOpen = false"
            class="absolute top-4 right-4 p-1.5 rounded-full hover:bg-black/5 text-neutral-500 hover:text-[#212121] cursor-pointer"
            aria-label="Close modal"
          >
            <X class="w-4 h-4" />
          </button>

          <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-neutral-500">
            WELCOME VOUCHER
          </p>
          <h3 class="font-serif text-3xl sm:text-4xl text-[#212121] leading-tight">
            Take 10% Off Your First Pair
          </h3>
          <p class="text-xs sm:text-sm text-neutral-600 leading-relaxed">
            Apply this voucher code at checkout on any full-price sneakers across Men's, Women's, and New Arrivals.
          </p>

          <div class="bg-white rounded-xl border border-neutral-200 p-3.5 flex items-center justify-between gap-3">
            <span class="font-mono font-bold tracking-[0.2em] text-sm sm:text-base text-[#212121] pl-2">
              STEPORA10
            </span>
            <button
              type="button"
              @click="copyCode"
              class="px-4 py-2 rounded-lg bg-[#212121] text-white text-[11px] font-bold tracking-[0.12em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
            >
              {{ copied ? 'COPIED!' : 'COPY CODE' }}
            </button>
          </div>
        </motion.div>
      </motion.div>
    </AnimatePresence>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { motion, AnimatePresence } from 'motion-v';
import { X } from 'lucide-vue-next';

const showBadge = ref(true);
const promoModalOpen = ref(false);
const copied = ref(false);

const categoryCards = [
  {
    label: 'NEW ARRIVALS',
    to: '/products?sort=newest',
    bgColor: '#5B7083',
    image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=85',
  },
  {
    label: 'MENS',
    to: '/products?gender=men',
    bgColor: '#595351',
    image: 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=800&q=85',
  },
  {
    label: 'WOMENS',
    to: '/products?gender=women',
    bgColor: '#8C6D6B',
    image: 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=800&q=85',
  },
  {
    label: 'BEST SELLERS',
    to: '/products?sort=best_selling',
    bgColor: '#7C847C',
    image: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=800&q=85',
  },
];

function copyCode() {
  navigator.clipboard?.writeText('STEPORA10');
  copied.value = true;
  setTimeout(() => {
    copied.value = false;
  }, 2500);
}
</script>
