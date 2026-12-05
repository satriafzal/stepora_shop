<template>
  <div class="min-h-screen bg-[#f5f4f0] text-[#212121] flex">
    <!-- Mobile Backdrop -->
    <div
      v-if="mobileSidebarOpen"
      @click="mobileSidebarOpen = false"
      class="fixed inset-0 z-40 bg-black/40 backdrop-blur-[1px] lg:hidden"
    ></div>

    <!-- Left Sidebar -->
    <aside
      class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-white border-r border-neutral-200/80 flex flex-col justify-between transition-transform duration-200 ease-out"
      :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
      <!-- Top Brand + Navigation -->
      <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
        <div class="flex items-center justify-between px-2">
          <router-link to="/admin" class="flex items-center gap-2.5 select-none">
            <span class="font-serif italic text-[28px] leading-none tracking-tight text-[#212121]">
              stepora
            </span>
            <span class="bg-[#212121] text-white text-[9px] font-bold tracking-[0.2em] uppercase px-2 py-0.5 rounded-full">
              ADMIN
            </span>
          </router-link>

          <button
            type="button"
            @click="mobileSidebarOpen = false"
            class="lg:hidden p-1.5 rounded-lg text-neutral-500 hover:bg-neutral-100 cursor-pointer"
            aria-label="Close Sidebar"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <!-- Grouped Sidebar Navigation -->
        <nav class="space-y-5">
          <div v-for="group in navGroups" :key="group.title" class="space-y-1">
            <p class="px-3 text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
              {{ group.title }}
            </p>

            <button
              v-for="item in group.items"
              :key="item.key"
              type="button"
              @click="handleMenuClick(item)"
              class="w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-xs transition-colors cursor-pointer text-left"
              :class="
                isMenuActive(item)
                  ? 'bg-[#212121] text-white font-semibold shadow-xs'
                  : 'text-neutral-600 hover:bg-[#f5f4f0] hover:text-[#212121] font-medium'
              "
            >
              <span class="flex items-center gap-2.5 min-w-0">
                <component :is="item.icon" class="w-4 h-4 shrink-0" :stroke-width="1.8" />
                <span class="truncate">{{ item.label }}</span>
              </span>

              <span
                v-if="item.key === 'orders' && pendingOrdersCount > 0"
                class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                :class="
                  isMenuActive(item)
                    ? 'bg-white text-[#212121]'
                    : 'bg-amber-100 text-amber-800'
                "
              >
                {{ pendingOrdersCount }}
              </span>
            </button>
          </div>
        </nav>
      </div>

      <!-- Footer: Admin Identity + Logout -->
      <div class="p-4 border-t border-neutral-100 space-y-3 bg-white">
        <div class="flex items-center justify-between gap-2">
          <router-link
            to="/admin/profile"
            @click="mobileSidebarOpen = false"
            class="flex-1 flex items-center gap-2.5 min-w-0 px-2 py-1.5 rounded-xl transition-colors"
            :class="
              route.path === '/admin/profile'
                ? 'bg-[#212121] text-white'
                : 'hover:bg-[#f5f4f0] text-[#212121]'
            "
            title="Buka Profil Admin"
          >
            <div
              class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center text-[11px] font-bold uppercase shrink-0"
              :class="
                route.path === '/admin/profile'
                  ? 'bg-white text-[#212121]'
                  : 'bg-[#212121] text-white'
              "
            >
              <img
                v-if="adminProfileStore.profile.avatarUrl"
                :src="adminProfileStore.profile.avatarUrl"
                :alt="adminProfileStore.profile.name"
                class="w-full h-full object-cover"
              />
              <span v-else>{{ adminProfileStore.initials }}</span>
            </div>

            <div class="min-w-0">
              <p class="text-xs font-bold truncate">
                {{ adminProfileStore.profile.name }}
              </p>
              <p
                class="text-[11px] truncate"
                :class="route.path === '/admin/profile' ? 'text-white/75' : 'text-neutral-400'"
              >
                {{ adminProfileStore.profile.email }}
              </p>
            </div>
          </router-link>

          <button
            type="button"
            @click="handleLogout"
            class="p-2 rounded-xl text-neutral-500 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer shrink-0"
            title="Log Out"
            aria-label="Log Out"
          >
            <LogOut class="w-4 h-4" />
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Sticky Topbar -->
      <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-neutral-200/80 px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          <button
            type="button"
            @click="mobileSidebarOpen = true"
            class="lg:hidden p-2 -ml-1 rounded-xl text-[#212121] hover:bg-neutral-100 cursor-pointer"
            aria-label="Open Sidebar"
          >
            <Menu class="w-5 h-5" />
          </button>

          <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-bold tracking-tight text-[#212121] uppercase truncate">
              {{ title }}
            </h1>
            <p v-if="subtitle" class="text-[11px] text-neutral-500 truncate hidden sm:block">
              {{ subtitle }}
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[11px] font-semibold text-neutral-600">
            {{ formattedToday }}
          </span>
          <slot name="actions" />
          <router-link
            to="/admin/profile"
            class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center text-xs font-bold uppercase transition-all shrink-0"
            :class="
              route.path === '/admin/profile'
                ? 'bg-[#212121] text-white ring-2 ring-[#212121] ring-offset-2'
                : 'bg-[#f5f4f0] text-[#212121] hover:bg-[#212121] hover:text-white border border-neutral-200'
            "
            title="Profil Admin"
            aria-label="Profil Admin"
          >
            <img
              v-if="adminProfileStore.profile.avatarUrl"
              :src="adminProfileStore.profile.avatarUrl"
              :alt="adminProfileStore.profile.name"
              class="w-full h-full object-cover"
            />
            <span v-else>{{ adminProfileStore.initials }}</span>
          </router-link>
        </div>
      </header>

      <!-- Page Body -->
      <main class="flex-1 p-5 sm:p-8 max-w-[1440px] w-full mx-auto">
        <slot />
      </main>
    </div>

    <!-- Logout Confirmation Modal -->
    <LogoutConfirmModal
      v-model="logoutModalOpen"
      :loading="loggingOut"
      @confirm="confirmLogout"
    />

    <!-- Toast Notification (Top-Center) -->
    <Teleport to="body">
      <div class="fixed top-6 inset-x-0 z-[80] flex justify-center px-4 pointer-events-none">
        <Transition
          enter-active-class="transition-all duration-250 ease-out"
          enter-from-class="opacity-0 -translate-y-4 scale-95"
          enter-to-class="opacity-100 translate-y-0 scale-100"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 translate-y-0 scale-100"
          leave-to-class="opacity-0 -translate-y-3 scale-95"
        >
          <div
            v-if="toastText"
            class="pointer-events-auto w-full max-w-md bg-[#212121] text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-white/15 text-sm font-semibold tracking-wide flex items-center justify-between gap-3"
          >
            <div class="flex items-center gap-3 min-w-0">
              <CircleCheck class="w-5 h-5 text-emerald-400 shrink-0" :stroke-width="2" />
              <span class="leading-snug">{{ toastText }}</span>
            </div>

            <button
              type="button"
              @click="toastText = ''"
              class="p-1 rounded-full text-neutral-400 hover:text-white hover:bg-white/10 transition-colors cursor-pointer shrink-0"
              aria-label="Tutup notifikasi"
            >
              <X class="w-4 h-4" />
            </button>
          </div>
        </Transition>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
  ChartColumn,
  CircleCheck,
  Image,
  LayoutDashboard,
  LogOut,
  Menu,
  MessageSquare,
  Package,
  ShoppingCart,
  Tags,
  TicketPercent,
  Users,
  X,
} from '../../icons';
import { useAuthStore } from '../../stores/auth';
import { useAdminProfileStore } from '../../stores/adminProfile';
import LogoutConfirmModal from '../common/LogoutConfirmModal.vue';

defineProps({
  title: {
    type: String,
    default: 'Dashboard',
  },
  subtitle: {
    type: String,
    default: '',
  },
  pendingOrdersCount: {
    type: Number,
    default: 0,
  },
});

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const adminProfileStore = useAdminProfileStore();

const mobileSidebarOpen = ref(false);
const toastText = ref('');
let toastTimer = null;

const navGroups = [
  {
    title: 'Overview',
    items: [
      { key: 'dashboard', label: 'Dashboard', to: '/admin', ready: true, icon: LayoutDashboard },
    ],
  },
  {
    title: 'Store',
    items: [
      { key: 'products', label: 'Products', to: '/admin/products', ready: true, icon: Package },
      { key: 'master', label: 'Brands & Categories', to: '/admin/brands', ready: true, icon: Tags },
      { key: 'orders', label: 'Orders', to: '/admin/orders', ready: true, icon: ShoppingCart },
    ],
  },
  {
    title: 'Marketing & Users',
    items: [
      { key: 'vouchers', label: 'Vouchers', to: '/admin/vouchers', ready: true, icon: TicketPercent },
      { key: 'banners', label: 'Hero Banners', to: '/admin/banners', ready: true, icon: Image },
      { key: 'users', label: 'Users', to: '/admin/users', ready: true, icon: Users },
      { key: 'reviews', label: 'Reviews', to: '/admin/reviews', ready: true, icon: MessageSquare },
    ],
  },
  {
    title: 'Analytics',
    items: [
      { key: 'reports', label: 'Sales Reports', to: '/admin/reports', ready: true, icon: ChartColumn },
    ],
  },
];

const formattedToday = computed(() =>
  new Intl.DateTimeFormat('id-ID', {
    weekday: 'short',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  }).format(new Date())
);

function isMenuActive(item) {
  return item.ready && (route.path === item.to || (item.to !== '/admin' && route.path.startsWith(item.to)));
}

function handleMenuClick(item) {
  if (item.ready) {
    router.push(item.to);
    mobileSidebarOpen.value = false;
    return;
  }
  showToast(`Halaman ${item.label} belum dibuat.`);
}

const logoutModalOpen = ref(false);
const loggingOut = ref(false);

function handleLogout() {
  logoutModalOpen.value = true;
}

async function confirmLogout() {
  loggingOut.value = true;
  try {
    await authStore.logout();
    logoutModalOpen.value = false;
    router.replace('/');
  } finally {
    loggingOut.value = false;
  }
}

function showToast(msg, duration = 3000) {
  toastText.value = msg;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, duration);
}

onMounted(() => {
  if (authStore.user) {
    adminProfileStore.syncFromAuthUser(authStore.user);
  }
  const adminWelcome = sessionStorage.getItem('stepora_admin_login_welcome');
  if (adminWelcome) {
    sessionStorage.removeItem('stepora_admin_login_welcome');
    showToast('Selamat datang, Admin!', 4000);
  }
});
</script>
