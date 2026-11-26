<template>
  <section class="px-2.5 sm:px-4 pt-6 pb-8 space-y-3.5">
    <!-- 3-Column Editorial Lifestyle Promo Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3.5">
      <motion.article
        v-for="(card, idx) in editorialCards"
        :key="card.title"
        :initial="{ opacity: 0, y: 32 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, delay: idx * 0.1, ease: [0.22, 1, 0.36, 1] }"
        class="group relative h-[480px] sm:h-[560px] rounded-2xl overflow-hidden flex flex-col justify-between p-6 sm:p-7 bg-[#2c2a28]"
      >
        <!-- Full-Bleed Photography -->
        <img
          :src="card.image"
          :alt="card.title.replace('\n', ' ')"
          loading="lazy"
          class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out select-none"
        />

        <!-- Subtle Scrim for Typography Contrast -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/25 to-black/55 pointer-events-none"></div>

        <!-- Top Spacer -->
        <div class="h-6"></div>

        <!-- Centered Editorial Serif Title with GSAP Word-by-Word Scroll Reveal -->
        <div class="relative z-10 my-auto px-4 text-center">
          <WordReveal
            tag="h3"
            :text="card.title"
            :stagger="0.09"
            wrapper-class="font-serif text-4xl sm:text-[44px] leading-[1.08] font-normal text-white tracking-tight drop-shadow-xs"
          />
        </div>

        <!-- Bottom Outline Pill Action Buttons -->
        <div
          class="relative z-10 grid gap-2.5"
          :class="card.actions.length === 2 ? 'grid-cols-2' : 'grid-cols-1'"
        >
          <router-link
            v-for="action in card.actions"
            :key="action.label"
            :to="action.to"
            class="py-2.5 px-4 rounded-full border border-white/80 text-white text-[10px] sm:text-[11px] font-bold tracking-[0.15em] uppercase text-center backdrop-blur-[2px] hover:bg-white hover:text-[#212121] hover:border-white transition-all duration-300"
          >
            {{ action.label }}
          </router-link>
        </div>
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
    title: 'Summer Travel\nEssentials',
    image: 'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?auto=format&fit=crop&w=1000&q=85',
    actions: [
      { label: 'SHOP MEN', to: '/products?gender=men&collection=travel' },
      { label: 'SHOP WOMEN', to: '/products?gender=women&collection=travel' },
    ],
  },
  {
    title: 'New Arrivals',
    image: 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1000&q=85',
    actions: [
      { label: 'SHOP MEN', to: '/products?gender=men&sort=newest' },
      { label: 'SHOP WOMEN', to: '/products?gender=women&sort=newest' },
    ],
  },
  {
    title: 'Fresh Colors For\nSummer',
    image: 'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?auto=format&fit=crop&w=1000&q=85',
    actions: [
      { label: 'SHOP WOMEN', to: '/products?gender=women&collection=summer-colors' },
    ],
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
