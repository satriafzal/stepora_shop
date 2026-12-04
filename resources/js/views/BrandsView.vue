<template>
  <div class="max-w-[1600px] mx-auto px-2.5 sm:px-4 pt-4 pb-16 space-y-6">
    <!-- Editorial Header -->
    <section class="bg-white rounded-2xl border border-black/[0.04] p-6 sm:p-10 shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
      <div class="max-w-2xl space-y-3">
        <nav class="flex items-center gap-2 text-[11px] font-semibold tracking-[0.14em] uppercase text-neutral-400">
          <router-link to="/products" class="hover:text-[#212121] transition-colors">Catalog</router-link>
          <span>/</span>
          <span class="text-[#212121]">Brands</span>
        </nav>

        <WordReveal
          tag="h1"
          text="Curated Sneaker Brands"
          :immediate="true"
          :stagger="0.07"
          wrapper-class="font-serif text-3xl sm:text-5xl text-[#212121] leading-[1.06] tracking-tight"
        />

        <WordReveal
          tag="p"
          text="Every pair in our store comes directly from verified brand partners and our in-house natural knit footwear lab."
          :immediate="true"
          :delay="0.15"
          :stagger="0.02"
          wrapper-class="text-xs sm:text-sm text-neutral-500 leading-relaxed"
        />
      </div>
    </section>

    <!-- Brands Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
      <motion.article
        v-for="(brand, idx) in brandShowcases"
        :key="brand.name"
        :initial="{ opacity: 0, y: 24 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :while-hover="{ y: -4 }"
        :transition="{ duration: 0.45, delay: idx * 0.06, ease: [0.22, 1, 0.36, 1] }"
        class="group bg-white rounded-2xl overflow-hidden border border-black/[0.04] flex flex-col justify-between shadow-[0_2px_12px_rgba(0,0,0,0.02)] hover:shadow-[0_14px_34px_rgba(0,0,0,0.06)] transition-shadow"
      >
        <!-- Brand Visual Banner -->
        <div
          class="relative h-56 overflow-hidden flex items-center justify-center p-6"
          :style="{ backgroundColor: brand.accentBg }"
        >
          <img
            :src="brand.image"
            :alt="brand.name"
            loading="lazy"
            class="w-4/5 h-44 object-cover rounded-xl shadow-lg group-hover:scale-105 transition-transform duration-500 select-none"
          />
          <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-black/30 backdrop-blur-xs border border-white/40 text-white text-[10px] font-bold tracking-[0.14em] uppercase">
            {{ countForBrand(brand.name) }} Silhouettes
          </span>
        </div>

        <!-- Brand Story & CTA -->
        <div class="p-6 sm:p-7 space-y-4 flex-1 flex flex-col justify-between">
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <h2 class="font-serif text-3xl text-[#212121]">{{ brand.name }}</h2>
              <span class="text-[10px] font-bold tracking-[0.14em] uppercase text-neutral-400">
                {{ brand.origin }}
              </span>
            </div>
            <p class="text-xs sm:text-[13px] text-neutral-600 leading-relaxed">
              {{ brand.description }}
            </p>
          </div>

          <div class="pt-2">
            <router-link
              :to="`/products?brand=${encodeURIComponent(brand.name)}`"
              class="inline-flex items-center justify-center w-full py-2.5 px-5 rounded-full border border-[#212121] text-[#212121] group-hover:bg-[#212121] group-hover:text-white text-[11px] font-bold tracking-[0.14em] uppercase transition-colors"
            >
              Explore {{ brand.name }} &rarr;
            </router-link>
          </div>
        </div>
      </motion.article>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { motion } from 'motion-v';
import WordReveal from '../components/animations/WordReveal.vue';
import api from '../services/api';

const brandStyles = {
  Stepora: {
    origin: 'In-House Lab',
    accentBg: '#5B7083',
    image: 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=800&q=85',
  },
  Nike: {
    origin: 'Beaverton, OR',
    accentBg: '#595351',
    image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=85',
  },
  'New Balance': {
    origin: 'Boston, MA',
    accentBg: '#7C847C',
    image: 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=800&q=85',
  },
  Adidas: {
    origin: 'Herzogenaurach',
    accentBg: '#6A6F73',
    image: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=800&q=85',
  },
  Asics: {
    origin: 'Kobe, Japan',
    accentBg: '#7A6867',
    image: 'https://images.unsplash.com/photo-1584735175315-9d5df23860e6?auto=format&fit=crop&w=800&q=85',
  },
  Converse: {
    origin: 'Malden, MA',
    accentBg: '#8C6D6B',
    image: 'https://images.unsplash.com/photo-1607522370275-f14206abe5d3?auto=format&fit=crop&w=800&q=85',
  },
};

const brandShowcases = ref([]);
const brandCounts = ref({});

onMounted(async () => {
  try {
    const response = await api.get('/brands');
    const rows = response.data?.data || [];
    brandShowcases.value = rows.map((b) => {
      const style = brandStyles[b.name] || {
        origin: b.origin || 'Official Partner',
        accentBg: '#5B7083',
        image:
          b.logo_url ||
          'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=800&q=85',
      };
      brandCounts.value[b.name] = b.products_count ?? 0;
      return {
        name: b.name,
        origin: b.origin || style.origin,
        accentBg: style.accentBg,
        image: b.logo_url || style.image,
        description:
          b.description ||
          'Koleksi sneakers terkurasi resmi dengan jaminan keaslian dan ketersediaan ukuran real-time.',
      };
    });
  } catch {
    brandShowcases.value = [];
  }
});

function countForBrand(brandName) {
  return brandCounts.value[brandName] ?? 0;
}
</script>
