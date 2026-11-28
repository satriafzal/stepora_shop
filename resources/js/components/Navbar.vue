<template>
  <div class="relative z-50">
    <!-- Top Dark Announcement Bar -->
    <div class="bg-[#212121] text-white h-9 px-3 sm:px-6 flex items-center justify-between text-[11px] tracking-wide">
      <button
        type="button"
        @click="prevAnnouncement"
        class="p-1 text-white/70 hover:text-white transition-colors cursor-pointer"
        aria-label="Previous announcement"
      >
        <ChevronLeft class="w-3.5 h-3.5" />
      </button>

      <div class="overflow-hidden flex-1 text-center px-2">
        <AnimatePresence mode="wait">
          <motion.p
            :key="activeAnnouncementIndex"
            :initial="{ opacity: 0, y: 8 }"
            :animate="{ opacity: 1, y: 0 }"
            :exit="{ opacity: 0, y: -8 }"
            :transition="{ duration: 0.25, ease: 'easeOut' }"
            class="truncate font-normal text-white/95"
          >
            {{ announcements[activeAnnouncementIndex] }}
          </motion.p>
        </AnimatePresence>
      </div>

      <button
        type="button"
        @click="nextAnnouncement"
        class="p-1 text-white/70 hover:text-white transition-colors cursor-pointer"
        aria-label="Next announcement"
      >
        <ChevronRight class="w-3.5 h-3.5" />
      </button>
    </div>

    <!-- Floating Pill / Contained Header Bar -->
    <header class="sticky top-2.5 z-50 px-4 sm:px-7 pt-2.5">
      <motion.div
        :initial="{ opacity: 0, y: -14 }"
        :animate="{ opacity: 1, y: 0 }"
        :transition="{ duration: 0.55, ease: [0.22, 1, 0.36, 1] }"
        class="bg-white/95 backdrop-blur-md rounded-xl border border-black/[0.05] shadow-[0_4px_20px_rgba(0,0,0,0.04)] px-4 sm:px-7 h-14 flex items-center justify-between"
      >
        <!-- Left: Organic Editorial Wordmark -->
        <div class="flex items-center gap-3">
          <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden p-1.5 -ml-1 text-[#212121] hover:bg-neutral-100 rounded-lg transition-colors cursor-pointer"
            aria-label="Toggle Menu"
          >
            <X v-if="mobileMenuOpen" class="w-5 h-5" />
            <Menu v-else class="w-5 h-5" />
          </button>

          <router-link to="/" class="group flex items-center select-none" aria-label="Stepora Home">
            <span class="font-serif italic text-[26px] sm:text-[28px] leading-none tracking-tight text-[#212121] group-hover:opacity-75 transition-opacity">
              stepora
            </span>
          </router-link>
        </div>

        <!-- Center: Primary Page Navigation (HOME, CATALOG, NEW ARRIVALS, BRANDS) -->
        <nav class="hidden md:flex items-center gap-8 text-[11px] font-semibold tracking-[0.14em] uppercase text-[#212121]">
          <router-link
            v-for="item in navLinks"
            :key="item.label"
            :to="item.to"
            class="relative py-1 hover:opacity-70 transition-opacity after:content-[''] after:absolute after:bottom-0 after:left-0 after:h-[1.5px] after:bg-[#212121] after:transition-all after:duration-300"
            :class="isLinkActive(item) ? 'after:w-full' : 'after:w-0 hover:after:w-full'"
          >
            {{ item.label }}
          </router-link>
        </nav>

        <!-- Right: Search, Wishlist, Account, Cart Icons -->
        <div class="flex items-center gap-1 sm:gap-1.5">
          <motion.button
            type="button"
            :while-hover="{ scale: 1.08 }"
            :while-press="{ scale: 0.92 }"
            @click="toggleSearch"
            class="p-2 rounded-full text-[#212121] hover:bg-neutral-100 transition-colors cursor-pointer"
            aria-label="Search sneakers"
          >
            <Search class="w-[18px] h-[18px]" :stroke-width="1.7" />
          </motion.button>

          <router-link
            to="/products?collection=wishlist"
            class="hidden sm:inline-flex p-2 rounded-full text-[#212121] hover:bg-neutral-100 transition-colors"
            title="Saved Favorites"
          >
            <Heart class="w-[18px] h-[18px]" :stroke-width="1.7" />
          </router-link>

          <!-- User Account / Login Link -->
          <div v-if="authStore.isAuthenticated" class="relative flex items-center">
            <button
              type="button"
              @click="accountMenuOpen = !accountMenuOpen"
              class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[#212121] hover:bg-neutral-100 transition-colors cursor-pointer"
              title="Account"
            >
              <User class="w-[18px] h-[18px]" :stroke-width="1.7" />
              <span class="hidden lg:inline text-[11px] font-semibold tracking-wide max-w-[90px] truncate">
                {{ authStore.user?.username || 'Account' }}
              </span>
            </button>

            <AnimatePresence>
              <motion.div
                v-if="accountMenuOpen"
                :initial="{ opacity: 0, y: 8, scale: 0.96 }"
                :animate="{ opacity: 1, y: 0, scale: 1 }"
                :exit="{ opacity: 0, y: 6, scale: 0.96 }"
                :transition="{ duration: 0.18 }"
                class="absolute right-0 top-11 w-48 bg-white rounded-xl border border-black/[0.06] shadow-xl p-2 z-50"
              >
                <div class="px-3 py-2 border-b border-neutral-100">
                  <p class="text-xs font-bold text-[#212121] truncate">{{ authStore.user?.username }}</p>
                  <p class="text-[11px] text-neutral-400 truncate">{{ authStore.user?.email }}</p>
                </div>
                <router-link
                  to="/profile"
                  @click="accountMenuOpen = false"
                  class="mt-1 w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-[#212121] hover:bg-neutral-100 transition-colors"
                >
                  <span>My Profile &amp; Address</span>
                </router-link>
                <router-link
                  to="/orders"
                  @click="accountMenuOpen = false"
                  class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-[#212121] hover:bg-neutral-100 transition-colors"
                >
                  <span>My Orders</span>
                </router-link>
                <button
                  type="button"
                  @click="handleLogout"
                  class="mt-1 w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                >
                  <LogOut class="w-3.5 h-3.5" />
                  <span>Sign Out</span>
                </button>
              </motion.div>
            </AnimatePresence>
          </div>

          <router-link
            v-else
            to="/login"
            class="p-2 rounded-full text-[#212121] hover:bg-neutral-100 transition-colors"
            title="Sign In / Register"
          >
            <User class="w-[18px] h-[18px]" :stroke-width="1.7" />
          </router-link>

          <router-link
            to="/cart"
            class="relative p-2 rounded-full text-[#212121] hover:bg-neutral-100 transition-colors"
            title="Shopping Bag"
          >
            <ShoppingBag class="w-[18px] h-[18px]" :stroke-width="1.7" />
            <AnimatePresence>
              <motion.span
                v-if="cartStore.totalCount > 0"
                :key="cartStore.totalCount"
                :initial="{ scale: 0.4, opacity: 0 }"
                :animate="{ scale: 1, opacity: 1 }"
                :exit="{ scale: 0.4, opacity: 0 }"
                :transition="{ type: 'spring', stiffness: 450, damping: 22 }"
                class="absolute top-0.5 right-0.5 bg-[#212121] text-white text-[10px] min-w-[17px] h-[17px] px-1 rounded-full flex items-center justify-center font-bold"
              >
                {{ cartStore.totalCount }}
              </motion.span>
            </AnimatePresence>
          </router-link>
        </div>
      </motion.div>

      <!-- Expandable Quick Search Bar -->
      <AnimatePresence>
        <motion.div
          v-if="searchOpen"
          :initial="{ opacity: 0, y: -10, scale: 0.99 }"
          :animate="{ opacity: 1, y: 0, scale: 1 }"
          :exit="{ opacity: 0, y: -10, scale: 0.99 }"
          :transition="{ duration: 0.22, ease: 'easeOut' }"
          class="mt-2 bg-white rounded-xl border border-black/[0.06] shadow-lg px-4 sm:px-6 py-3.5 flex items-center gap-3"
        >
          <Search class="w-4 h-4 text-neutral-400 shrink-0" />
          <form @submit.prevent="submitSearch" class="flex-1 flex items-center gap-3">
            <input
              ref="searchInputRef"
              v-model="searchQuery"
              type="text"
              placeholder="Search sneakers by model, brand, color, or EU size..."
              class="w-full text-sm text-[#212121] placeholder-neutral-400 focus:outline-none bg-transparent"
            />
            <button
              type="submit"
              class="text-[11px] font-bold tracking-[0.14em] uppercase px-4 py-1.5 rounded-full bg-[#212121] text-white hover:bg-neutral-800 transition-colors cursor-pointer"
            >
              Search
            </button>
          </form>
          <button
            type="button"
            @click="searchOpen = false"
            class="p-1 text-neutral-400 hover:text-[#212121] cursor-pointer"
            aria-label="Close search"
          >
            <X class="w-4 h-4" />
          </button>
        </motion.div>
      </AnimatePresence>

      <!-- Mobile Navigation Drawer -->
      <AnimatePresence>
        <motion.div
          v-if="mobileMenuOpen"
          :initial="{ opacity: 0, y: -12 }"
          :animate="{ opacity: 1, y: 0 }"
          :exit="{ opacity: 0, y: -12 }"
          :transition="{ duration: 0.24, ease: 'easeOut' }"
          class="md:hidden mt-2 bg-white rounded-xl border border-black/[0.06] shadow-xl p-5 space-y-4"
        >
          <nav class="flex flex-col gap-3 text-xs font-semibold tracking-[0.14em] uppercase text-[#212121]">
            <router-link
              v-for="item in navLinks"
              :key="item.label"
              :to="item.to"
              @click="mobileMenuOpen = false"
              class="py-2 border-b border-neutral-100 flex items-center justify-between"
            >
              <span>{{ item.label }}</span>
              <ChevronRight class="w-4 h-4 text-neutral-400" />
            </router-link>

            <div v-if="!authStore.isAuthenticated" class="pt-2 flex items-center gap-2.5">
              <router-link
                to="/login"
                @click="mobileMenuOpen = false"
                class="flex-1 py-2.5 text-center rounded-full border border-[#212121] text-[#212121] text-[11px] font-bold tracking-[0.14em] uppercase"
              >
                Sign In
              </router-link>
              <router-link
                to="/register"
                @click="mobileMenuOpen = false"
                class="flex-1 py-2.5 text-center rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase"
              >
                Register
              </router-link>
            </div>
            <div v-else class="pt-2 flex items-center justify-between border-t border-neutral-100">
              <div>
                <p class="text-xs font-bold text-[#212121]">{{ authStore.user?.username }}</p>
                <p class="text-[11px] text-neutral-400 normal-case tracking-normal">{{ authStore.user?.email }}</p>
              </div>
              <button
                type="button"
                @click="handleLogout(); mobileMenuOpen = false;"
                class="px-4 py-2 rounded-full bg-red-50 text-red-600 text-[11px] font-bold tracking-[0.12em] uppercase cursor-pointer"
              >
                Sign Out
              </button>
            </div>
          </nav>
        </motion.div>
      </AnimatePresence>
    </header>
  </div>
</template>

<script setup>
import { ref, nextTick, onMounted, onBeforeUnmount } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import { ChevronLeft, ChevronRight, Search, ShoppingBag, Heart, User, LogOut, Menu, X } from 'lucide-vue-next';
import { useCartStore } from '../stores/cart';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const route = useRoute();
const cartStore = useCartStore();
const authStore = useAuthStore();

const navLinks = [
  { key: 'home', label: 'Home', to: '/' },
  { key: 'catalog', label: 'Catalog', to: '/products' },
  { key: 'new', label: 'New Arrivals', to: '/products?collection=new' },
  { key: 'brands', label: 'Brands', to: '/brands' },
  { key: 'orders', label: 'Orders', to: '/orders' },
];

function isLinkActive(item) {
  if (item.key === 'home') {
    return route.path === '/';
  }
  if (item.key === 'brands') {
    return route.path === '/brands';
  }
  if (item.key === 'orders') {
    return route.path.startsWith('/orders') || route.path === '/profile';
  }
  if (item.key === 'new') {
    return route.path === '/products' && (route.query.collection === 'new' || route.query.sort === 'newest');
  }
  if (item.key === 'catalog') {
    return (
      route.path === '/products' &&
      route.query.collection !== 'new' &&
      route.query.collection !== 'wishlist' &&
      route.query.sort !== 'newest'
    );
  }
  return false;
}

const announcements = [
  'Due to increased demand on limited sneaker drops, orders ship within 1–3 business days.',
  'Free express shipping across Indonesia on orders above Rp 1.500.000 — Use code STEPORA10.',
  'Verified Authentic & True-to-Size Fit Guarantee — Easy 14-day size exchange.',
];

const activeAnnouncementIndex = ref(0);
const searchOpen = ref(false);
const searchQuery = ref('');
const searchInputRef = ref(null);
const mobileMenuOpen = ref(false);
const accountMenuOpen = ref(false);
let announcementTimer = null;

function nextAnnouncement() {
  activeAnnouncementIndex.value = (activeAnnouncementIndex.value + 1) % announcements.length;
}

function prevAnnouncement() {
  activeAnnouncementIndex.value =
    (activeAnnouncementIndex.value - 1 + announcements.length) % announcements.length;
}

async function toggleSearch() {
  searchOpen.value = !searchOpen.value;
  if (searchOpen.value) {
    await nextTick();
    searchInputRef.value?.focus();
  }
}

function submitSearch() {
  if (!searchQuery.value.trim()) {
    return;
  }
  router.push({ path: '/products', query: { q: searchQuery.value.trim() } });
  searchOpen.value = false;
  searchQuery.value = '';
}

function handleLogout() {
  authStore.logout();
  accountMenuOpen.value = false;
  router.push('/login');
}

onMounted(() => {
  announcementTimer = setInterval(() => {
    nextAnnouncement();
  }, 6000);
});

onBeforeUnmount(() => {
  if (announcementTimer) {
    clearInterval(announcementTimer);
  }
});
</script>
