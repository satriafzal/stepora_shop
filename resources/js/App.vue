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
import { watch, nextTick, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
import { useSmoothScroll } from './composables/useSmoothScroll';
import { useAuthStore } from './stores/auth';

gsap.registerPlugin(ScrollTrigger);

const currentRoute = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const { scrollToTop } = useSmoothScroll();

onMounted(async () => {
  if (!authStore.isAuthenticated) {
    return;
  }

  const verifiedUser = await authStore.fetchUser();
  if (!verifiedUser) {
    if (currentRoute.meta.requiresAuth) {
      router.replace({ path: '/login', query: { redirect: currentRoute.fullPath } });
    }
    return;
  }

  const allowedRoles = currentRoute.meta.allowedRoles;
  if (Array.isArray(allowedRoles) && !allowedRoles.includes(verifiedUser.role)) {
    router.replace(verifiedUser.role === 'admin' ? '/admin' : '/products');
  } else if (currentRoute.meta.guestOnly) {
    router.replace(verifiedUser.role === 'admin' ? '/admin' : '/products');
  }
});

watch(
  () => currentRoute.fullPath,
  async () => {
    scrollToTop(true);
    await nextTick();
    ScrollTrigger.refresh();
  }
);
</script>
