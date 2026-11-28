<template>
  <div class="min-h-screen flex flex-col bg-[#f5f4f0] text-[#212121] font-sans selection:bg-[#212121] selection:text-white">
    <Navbar v-if="!currentRoute.meta.hideNavbar" />
    <main class="flex-1">
      <router-view />
    </main>
    <Footer v-if="currentRoute.name === 'home'" />
  </div>
</template>

<script setup>
import { watch, nextTick } from 'vue';
import { useRoute } from 'vue-router';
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
    ScrollTrigger.refresh();
  }
);
</script>
