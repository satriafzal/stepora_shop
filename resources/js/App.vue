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
import { watch, nextTick, onMounted, onBeforeUnmount } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
import { useSmoothScroll } from './composables/useSmoothScroll';
import { useAuthStore } from './stores/auth';
import { useWishlistStore } from './stores/wishlist';
import { useCartStore } from './stores/cart';
import { useOrderNotificationsStore } from './stores/orderNotifications';

gsap.registerPlugin(ScrollTrigger);

const currentRoute = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const wishlistStore = useWishlistStore();
const cartStore = useCartStore();
const orderNotificationsStore = useOrderNotificationsStore();
const { scrollToTop } = useSmoothScroll();

async function syncCustomerStores() {
  if (authStore.isAuthenticated && !authStore.isAdmin) {
    await Promise.all([
      wishlistStore.fetchWishlist(),
      cartStore.fetchCart(),
      orderNotificationsStore.fetchUnreadCount(true),
    ]);
    orderNotificationsStore.startRealtimeSync();
  } else {
    wishlistStore.clear();
    cartStore.resetLocal();
    orderNotificationsStore.clear();
  }
}

watch(
  () => [authStore.isAuthenticated, authStore.user?.role],
  () => {
    syncCustomerStores();
  }
);

onMounted(async () => {
  if (!authStore.isAuthenticated) {
    return;
  }

  const verifiedUser = await authStore.fetchUser();
  if (!verifiedUser) {
    wishlistStore.clear();
    cartStore.resetLocal();
    if (currentRoute.meta.requiresAuth) {
      router.replace({ path: '/login', query: { redirect: currentRoute.fullPath } });
    }
    return;
  }

  await syncCustomerStores();

  const allowedRoles = currentRoute.meta.allowedRoles;
  if (Array.isArray(allowedRoles) && !allowedRoles.includes(verifiedUser.role)) {
    router.replace(verifiedUser.role === 'admin' ? '/admin' : '/products');
  } else if (currentRoute.meta.guestOnly) {
    router.replace(verifiedUser.role === 'admin' ? '/admin' : '/products');
  }
});

onBeforeUnmount(() => {
  orderNotificationsStore.stopRealtimeSync();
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
