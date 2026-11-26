<template>
  <section ref="heroRef" class="px-2.5 sm:px-4 -mt-[58px] pt-0">
    <div class="relative rounded-2xl overflow-hidden bg-[#2b2927] min-h-[580px] sm:min-h-[660px] lg:h-[84vh] max-h-[840px] grid grid-cols-1 lg:grid-cols-12 shadow-sm">
      <!-- Left Split: Dynamic Urban Lookbook Image Slider -->
      <div ref="leftPanelRef" class="relative hidden lg:block lg:col-span-5 overflow-hidden bg-[#3d3834]">
        <div ref="leftParallaxRef" class="absolute inset-0 w-full h-[112%] -top-[6%] will-change-transform">
          <AnimatePresence>
            <motion.img
              :key="`left-${activeSlideIndex}`"
              :src="currentSlide.leftImage"
              :alt="currentSlide.tag"
              :initial="{ opacity: 0, scale: 1.06 }"
              :animate="{ opacity: 1, scale: 1 }"
              :exit="{ opacity: 0 }"
              :transition="{ duration: 0.65, ease: [0.22, 1, 0.36, 1] }"
              class="absolute inset-0 w-full h-full object-cover object-center select-none"
            />
          </AnimatePresence>
        </div>

        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-black/15 pointer-events-none z-10"></div>

        <!-- Playful White Line-Art Botanical Doodles -->
        <svg
          class="absolute left-3 top-28 w-16 h-32 text-white/80 pointer-events-none z-10"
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
          class="absolute right-6 top-32 w-24 h-44 text-white/85 pointer-events-none z-10"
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

      <!-- Right Split: Macro Sneaker Image Slider, Content & Bottom-Right Controls -->
      <div class="relative col-span-1 lg:col-span-7 overflow-hidden flex flex-col justify-between bg-[#4a4640]">
        <!-- Vertical Ticker Ribbon on Left Border (Desktop) -->
        <div class="hidden lg:flex absolute left-0 top-0 bottom-0 w-7 bg-black/30 backdrop-blur-[2px] border-x border-white/20 z-20 flex-col items-center overflow-hidden pointer-events-none select-none">
          <div class="animate-marquee-vertical flex flex-col items-center gap-6 py-4 text-[10px] font-bold tracking-[0.26em] uppercase text-white/85 [writing-mode:vertical-rl] rotate-180 whitespace-nowrap">
            <span>DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull;</span>
            <span>DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull; DASHER NZ &bull; AERO KNIT &bull;</span>
          </div>
        </div>

        <!-- Animated Right Hero Sneaker Photography -->
        <div ref="rightParallaxRef" class="absolute inset-0 w-full h-[112%] -top-[6%] will-change-transform">
          <AnimatePresence>
            <motion.img
              :key="`right-${activeSlideIndex}`"
              :src="currentSlide.rightImage"
              :alt="currentSlide.headline"
              :initial="{ opacity: 0, scale: 1.06 }"
              :animate="{ opacity: 1, scale: 1 }"
              :exit="{ opacity: 0 }"
              :transition="{ duration: 0.65, ease: [0.22, 1, 0.36, 1] }"
              class="absolute inset-0 w-full h-full object-cover object-center select-none"
            />
          </AnimatePresence>
        </div>

        <!-- Atmospheric Readability Gradient -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/15 pointer-events-none z-10"></div>

        <!-- Top Spacer for Floating Navbar -->
        <div class="h-20 shrink-0"></div>

        <!-- Center-Left Playful Callout + Hand-Drawn Curved Arrow -->
        <motion.div
          :initial="{ opacity: 0, x: -18, rotate: -3 }"
          :animate="{ opacity: 1, x: 0, rotate: -2 }"
          :transition="{ duration: 0.7, delay: 0.35, ease: [0.22, 1, 0.36, 1] }"
          class="relative z-20 pl-8 sm:pl-14 lg:pl-16 my-auto max-w-[230px] select-none"
        >
          <p class="font-sans font-extrabold text-white text-sm sm:text-base leading-[1.15] tracking-wide uppercase drop-shadow-sm whitespace-pre-line">
            {{ currentSlide.callout }}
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

        <!-- Bottom Area: Headline + CTAs & Bottom-Right Slide Switcher Controls -->
        <div class="relative z-20 p-6 sm:p-10 lg:pl-16 lg:pr-10 lg:pb-10 flex flex-col gap-6">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <!-- Left/Main Hero Copy & CTA Pills -->
            <div class="space-y-3.5 max-w-xl">
              <AnimatePresence mode="wait">
                <motion.p
                  :key="currentSlide.tag"
                  :initial="{ opacity: 0, y: 6 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0, y: -6 }"
                  :transition="{ duration: 0.25 }"
                  class="text-[10px] sm:text-[11px] font-semibold tracking-[0.22em] uppercase text-white/90"
                >
                  {{ currentSlide.tag }}
                </motion.p>
              </AnimatePresence>

              <WordReveal
                tag="h1"
                text="Wildly Comfortable. Super Natural."
                :immediate="true"
                :delay="0.25"
                :stagger="0.08"
                wrapper-class="text-2xl sm:text-4xl xl:text-[42px] font-medium tracking-tight text-white leading-[1.12]"
              />

              <motion.div
                :initial="{ opacity: 0, y: 14 }"
                :animate="{ opacity: 1, y: 0 }"
                :transition="{ duration: 0.55, delay: 0.55, ease: 'easeOut' }"
                class="flex flex-wrap items-center gap-2.5 pt-1"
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

            <!-- Pojok Kanan Bawah: Manual Slide Switcher Buttons & Indicators -->
            <div class="self-end flex items-center gap-3 bg-black/35 backdrop-blur-md border border-white/20 rounded-full pl-4 pr-2 py-1.5 shadow-lg">
              <!-- Slide Indicator Dots -->
              <div class="flex items-center gap-1.5">
                <button
                  v-for="(slide, idx) in heroSlides"
                  :key="slide.id"
                  type="button"
                  @click="goToSlide(idx)"
                  class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                  :class="idx === activeSlideIndex ? 'w-6 bg-white' : 'w-1.5 bg-white/45 hover:bg-white/75'"
                  :aria-label="`Go to slide ${idx + 1}`"
                ></button>
              </div>

              <!-- Prev / Next Buttons -->
              <div class="flex items-center gap-1.5 pl-1">
                <motion.button
                  type="button"
                  :while-hover="{ scale: 1.08 }"
                  :while-press="{ scale: 0.9 }"
                  @click="prevSlide"
                  class="w-8 h-8 rounded-full border border-white/50 bg-white/10 text-white hover:bg-white hover:text-[#212121] hover:border-white flex items-center justify-center transition-colors cursor-pointer"
                  aria-label="Previous slide"
                >
                  <ChevronLeft class="w-4 h-4" :stroke-width="2" />
                </motion.button>

                <motion.button
                  type="button"
                  :while-hover="{ scale: 1.08 }"
                  :while-press="{ scale: 0.9 }"
                  @click="nextSlide"
                  class="w-8 h-8 rounded-full border border-white/50 bg-white/10 text-white hover:bg-white hover:text-[#212121] hover:border-white flex items-center justify-center transition-colors cursor-pointer"
                  aria-label="Next slide"
                >
                  <ChevronRight class="w-4 h-4" :stroke-width="2" />
                </motion.button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { motion, AnimatePresence } from 'motion-v';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import WordReveal from '../animations/WordReveal.vue';

gsap.registerPlugin(ScrollTrigger);

const SLIDE_DURATION_MS = 2000;

const heroSlides = [
  {
    id: 1,
    tag: 'ALL NEW DASHER NZ COLLECTION',
    callout: 'EVER HAVE\nA CLOUD HUG\nYOUR FEET?',
    leftImage: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=85',
    rightImage: 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1500&q=85',
    headline: 'Wildly Comfortable. Super Natural.',
  },
  {
    id: 2,
    tag: 'AERO PULSE PERFORMANCE DROP',
    callout: 'LIGHTER THAN\nYOUR MORNING\nSTRIDE.',
    leftImage: 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1200&q=85',
    rightImage: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1500&q=85',
    headline: 'Engineered Cushioning.',
  },
  {
    id: 3,
    tag: 'CLOUD CRUISER EVERYDAY SERIES',
    callout: 'ZERO BREAK-IN.\nALL DAY\nSOFTNESS.',
    leftImage: 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=85',
    rightImage: 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1500&q=85',
    headline: 'Clean Monochrome Silhouettes.',
  },
  {
    id: 4,
    tag: 'TERRA STRIDE NATURAL KNIT',
    callout: 'BREATHABLE\nKNIT FOR\nEVERY MILE.',
    leftImage: 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1200&q=85',
    rightImage: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1500&q=85',
    headline: 'Built For Street & Trail.',
  },
];

const activeSlideIndex = ref(0);
const heroRef = ref(null);
const leftParallaxRef = ref(null);
const rightParallaxRef = ref(null);

let slideInterval = null;
let gsapCtx = null;

const currentSlide = computed(() => heroSlides[activeSlideIndex.value]);

function startAutoSlide() {
  stopAutoSlide();
  slideInterval = setInterval(() => {
    activeSlideIndex.value = (activeSlideIndex.value + 1) % heroSlides.length;
  }, SLIDE_DURATION_MS);
}

function stopAutoSlide() {
  if (slideInterval) {
    clearInterval(slideInterval);
    slideInterval = null;
  }
}

function nextSlide() {
  activeSlideIndex.value = (activeSlideIndex.value + 1) % heroSlides.length;
  startAutoSlide();
}

function prevSlide() {
  activeSlideIndex.value =
    (activeSlideIndex.value - 1 + heroSlides.length) % heroSlides.length;
  startAutoSlide();
}

function goToSlide(index) {
  activeSlideIndex.value = index;
  startAutoSlide();
}

function preloadSlideImages() {
  heroSlides.forEach((slide) => {
    const imgLeft = new Image();
    imgLeft.src = slide.leftImage;
    const imgRight = new Image();
    imgRight.src = slide.rightImage;
  });
}

onMounted(() => {
  preloadSlideImages();
  startAutoSlide();

  gsapCtx = gsap.context(() => {
    const targets = [leftParallaxRef.value, rightParallaxRef.value].filter(Boolean);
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
  stopAutoSlide();
  if (gsapCtx) {
    gsapCtx.revert();
  }
});
</script>
