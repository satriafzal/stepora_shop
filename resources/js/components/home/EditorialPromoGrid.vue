<template>
  <section class="px-2.5 sm:px-4 pt-6 pb-8 space-y-3.5">
    <!-- 3-Column Editorial Lifestyle Promo Cards (Pure Editorial Images without Buttons) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3.5">
      <motion.article
        v-for="(card, idx) in editorialCards"
        :key="card.image"
        :initial="{ opacity: 0, y: 32 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, delay: idx * 0.1, ease: [0.22, 1, 0.36, 1] }"
        class="group relative h-[480px] sm:h-[560px] rounded-2xl overflow-hidden bg-[#2c2a28]"
      >
        <router-link :to="card.to" class="block w-full h-full">
          <img
            :src="card.image"
            alt="Editorial Sneaker Look"
            loading="lazy"
            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out select-none"
          />
        </router-link>
      </motion.article>
    </div>

    <!-- 3-Column Brand Value & Material Pillar Cards -->
    <div id="materials" class="grid grid-cols-1 md:grid-cols-3 gap-3.5 pt-1">
      <motion.div
        v-for="(pillar, idx) in valuePillars"
        :key="pillar.heading"
        :initial="{ opacity: 0, y: 24 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.2 }"
        :while-hover="{ y: -3 }"
        :transition="{ duration: 0.5, delay: idx * 0.08, ease: [0.22, 1, 0.36, 1] }"
        class="bg-white rounded-2xl p-7 sm:p-9 space-y-3.5 border border-black/[0.03] shadow-[0_2px_10px_rgba(0,0,0,0.02)]"
      >
        <WordReveal
          tag="h4"
          :text="pillar.heading"
          :stagger="0.05"
          wrapper-class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]"
        />

        <WordReveal
          tag="p"
          :text="pillar.body"
          :stagger="0.018"
          :duration="0.6"
          wrapper-class="text-xs sm:text-[13.5px] text-neutral-700 leading-[1.65]"
        />
      </motion.div>
    </div>
  </section>
</template>

<script setup>
import { motion } from 'motion-v';
import WordReveal from '../animations/WordReveal.vue';

const editorialCards = [
  {
    image: 'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?auto=format&fit=crop&w=1000&q=85',
    to: '/products?collection=travel',
  },
  {
    image: 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1000&q=85',
    to: '/products?sort=newest',
  },
  {
    image: 'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?auto=format&fit=crop&w=1000&q=85',
    to: '/products?collection=summer-colors',
  },
];

const valuePillars = [
  {
    heading: 'WEAR ALL DAY COMFORT',
    body: 'Lightweight, bouncy, and wildly comfortable, Stepora shoes make any outing feel effortless. Slip in, lace up, or slide them on and enjoy the comfy support.',
  },
  {
    heading: 'DESIGNED FOR EVERYDAY WEAR',
    body: 'Easy-to-wear styles made for daily routines, weekend plans, travel, and everything in between — complete with real verified-buyer fit feedback.',
  },
  {
    heading: 'MATERIALS FROM THE EARTH',
    body: 'We replace heavy synthetics with breathable natural alternatives wherever we can. Like merino knit, tree fiber, and sugarcane foam. Soft, breathable, and built to last—win, win, win.',
  },
];
</script>
