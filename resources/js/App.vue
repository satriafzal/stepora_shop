<template>
  <div class="min-h-screen flex flex-col bg-[#f5f4f0] text-[#212121] font-sans selection:bg-[#212121] selection:text-white">
    <Navbar v-if="!currentRoute.meta.hideNavbar" />
    <main class="flex-1">
      <router-view v-slot="{ Component, route }">
        <AnimatePresence mode="wait">
          <motion.div
            :key="route.path"
            :initial="{ opacity: 0, y: 10 }"
            :animate="{ opacity: 1, y: 0 }"
            :exit="{ opacity: 0, y: -8 }"
            :transition="{ duration: 0.35, ease: [0.22, 1, 0.36, 1] }"
          >
            <component :is="Component" />
          </motion.div>
        </AnimatePresence>
      </router-view>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { watch, nextTick } from 'vue';
import { useRoute } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
import { useSmoothScroll } from './composables/useSmoothScroll';

gsap.registerPlugin(ScrollTrigger);

const currentRoute = useRoute();
const { scrollToTop } = useSmoothScroll();

watch(
  () => currentRoute.fullPath,
  async () => {
    scrollToTop(true);
    await nextTick();
    setTimeout(() => {
      ScrollTrigger.refresh();
    }, 380);
  }
);
</script>
