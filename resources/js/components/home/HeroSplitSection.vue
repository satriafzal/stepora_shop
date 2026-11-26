<template>
  <section ref="heroRef" class="px-2.5 sm:px-4 -mt-[58px] pt-0">
    <div class="relative rounded-2xl overflow-hidden bg-[#2b2927] min-h-[580px] sm:min-h-[660px] lg:h-[84vh] max-h-[840px] grid grid-cols-1 lg:grid-cols-12 shadow-sm">
      <!-- Left Split: Urban Street-Style Lookbook -->
      <div class="relative hidden lg:block lg:col-span-5 overflow-hidden bg-[#3d3834]">
        <img
          ref="leftImageRef"
          src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=85"
          alt="Urban street style wearing comfortable sneakers"
          class="w-full h-[112%] -mt-[6%] object-cover object-center select-none will-change-transform"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-black/15 pointer-events-none"></div>

        <!-- Playful White Line-Art Botanical Doodles (Inspired by reference) -->
        <svg
          class="absolute left-3 top-28 w-16 h-32 text-white/80 pointer-events-none"
          viewBox="0 0 80 160"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M8 90 C 28 72, 42 86, 22 104 C 42 102, 48 122, 16 126" />
          <path d="M10 40 C 30 28, 36 48, 14 56" />
        </svg>
        <svg
          class="absolute right-6 top-32 w-24 h-44 text-white/85 pointer-events-none"
          viewBox="0 0 110 200"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M55 180 C 52 130, 62 95, 78 55" />
          <path d="M62 125 C 40 110, 36 88, 56 96" />
          <path d="M68 95 C 88 78, 98 96, 72 108" />
          <path d="M74 68 C 56 52, 58 34, 76 48" />
        </svg>
      </div>

      <!-- Right Split: Macro Sneaker & Cushion Callout -->
      <div class="relative col-span-1 lg:col-span-7 overflow-hidden flex flex-col justify-between bg-[#4a4640]">
        <!-- Vertical Ticker Ribbon on Left Border (Desktop) -->
        <div class="hidden lg:flex absolute left-0 top-0 bottom-0 w-7 bg-black/30 backdrop-blur-[2px] border-x border-white/20 z-20 flex-col items-center overflow-hidden pointer-events-none select-none">
          <div class="animate-marquee-vertical flex flex-col items-center gap-6 py-4 text-[10px] font-bold tracking-[0.26em] uppercase text-white/85 [writing-mode:vertical-rl] rotate-180 whitespace-nowrap">
            <span>DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull;</span>
            <span>DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull;</span>
          </div>
        </div>

        <!-- Hero Sneaker Photography -->
        <img
          ref="rightImageRef"
          src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1500&q=85"
          alt="Close-up knit sneaker cushioning on street pavement"
          class="absolute inset-0 w-full h-[112%] -top-[6%] object-cover object-center select-none will-change-transform"
        />

        <!-- Atmospheric Readability Gradient -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/20 to-black/15 pointer-events-none"></div>

        <!-- Top Spacer for Floating Navbar -->
        <div class="h-20 shrink-0"></div>

        <!-- Center-Left Playful Callout + Hand-Drawn Curved Arrow -->
        <motion.div
          :initial="{ opacity: 0, x: -18, rotate: -3 }"
          :animate="{ opacity: 1, x: 0, rotate: -2 }"
          :transition="{ duration: 0.7, delay: 0.45, ease: [0.22, 1, 0.36, 1] }"
          class="relative z-20 pl-8 sm:pl-14 lg:pl-16 my-auto max-w-[230px] select-none"
        >
          <p class="font-sans font-extrabold text-white text-sm sm:text-base leading-[1.15] tracking-wide uppercase drop-shadow-sm">
            EVER HAVE<br />
            A CLOUD HUG<br />
            YOUR FEET?
          </p>
          <svg
            class="w-16 h-12 text-white mt-1.5 ml-6 drop-shadow-sm"
            viewBox="0 0 80 60"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M12 6 C 16 36, 38 46, 68 42" />
            <path d="M58 34 L 70 42 L 59 51" />
          </svg>
        </motion.div>

        <!-- Bottom-Right Headline & Dual Pill Buttons -->
        <div class="relative z-20 p-6 sm:p-10 lg:p-12 flex flex-col items-start sm:items-end text-left sm:text-right space-y-4">
          <WordReveal
            tag="p"
            text="ALL NEW DASHER NZ COLLECTION"
            :immediate="true"
            :delay="0.15"
            :stagger="0.05"
            wrapper-class="text-[10px] sm:text-[11px] font-semibold tracking-[0.22em] uppercase text-white/90"
          />

          <WordReveal
            tag="h1"
            text="Wildly Comfortable. Super Natural."
            :immediate="true"
            :delay="0.3"
            :stagger="0.08"
            wrapper-class="text-2xl sm:text-4xl xl:text-[42px] font-medium tracking-tight text-white leading-[1.12]"
          />

          <motion.div
            :initial="{ opacity: 0, y: 14 }"
            :animate="{ opacity: 1, y: 0 }"
            :transition="{ duration: 0.55, delay: 0.65, ease: 'easeOut' }"
            class="flex flex-wrap items-center gap-2.5 pt-1.5"
          >
            <motion.div :while-hover="{ y: -2, scale: 1.02 }" :while-press="{ scale: 0.96 }">
              <router-link
                to="/products?gender=men"
                class="inline-block bg-white text-[#212121] hover:bg-[#212121] hover:text-white rounded-full px-6 sm:px-7 py-2.5 text-[11px] font-bold tracking-[0.14em] uppercase transition-colors shadow-sm"
              >
                SHOP MEN
              </router-link>
            </motion.div>

            <motion.div :while-hover="{ y: -2, scale: 1.02 }" :while-press="{ scale: 0.96 }">
              <router-link
                to="/products?gender=women"
                class="inline-block bg-white text-[#212121] hover:bg-[#212121] hover:text-white rounded-full px-6 sm:px-7 py-2.5 text-[11px] font-bold tracking-[0.14em] uppercase transition-colors shadow-sm"
              >
                SHOP WOMEN
              </router-link>
            </motion.div>
          </motion.div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { motion } from 'motion-v';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import WordReveal from '../animations/WordReveal.vue';

gsap.registerPlugin(ScrollTrigger);

const heroRef = ref(null);
const leftImageRef = ref(null);
const rightImageRef = ref(null);
let ctx = null;

onMounted(() => {
  ctx = gsap.context(() => {
    const targets = [leftImageRef.value, rightImageRef.value].filter(Boolean);
    if (!targets.length || !heroRef.value) {
      return;
    }

    gsap.to(targets, {
      yPercent: 6,
      ease: 'none',
      scrollTrigger: {
        trigger: heroRef.value,
        start: 'top top',
        end: 'bottom top',
        scrub: true,
      },
    });
  }, heroRef.value);
});

onBeforeUnmount(() => {
  if (ctx) {
    ctx.revert();
  }
});
</script>
