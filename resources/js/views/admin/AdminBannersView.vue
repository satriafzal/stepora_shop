<template>
  <AdminLayout
    title="Hero Banners"
    subtitle="Atur slide hero banner yang tampil di halaman utama (Homepage) secara langsung."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <div class="flex items-center gap-2">
        <router-link
          to="/"
          target="_blank"
          class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-neutral-300 bg-white hover:border-[#212121] text-[#212121] text-[11px] font-bold tracking-[0.12em] uppercase transition-colors"
        >
          <span>Preview Home</span>
          <ExternalLink class="w-3.5 h-3.5" />
        </router-link>

        <button
          type="button"
          @click="openCreateModal"
          class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer shadow-xs"
        >
          <Plus class="w-3.5 h-3.5" />
          <span>Tambah Banner</span>
        </button>
      </div>
    </template>

    <div class="space-y-6">
      <!-- 3 Compact KPI Cards -->
      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <button
          type="button"
          @click="statusFilter = 'all'"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'all'
              ? 'border-[#212121] ring-1 ring-[#212121]'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Slide Banner
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ banners.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Slide slider hero utama
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('active')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'active'
              ? 'border-emerald-600 ring-1 ring-emerald-500'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-emerald-700">
            Aktif di Homepage
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ activeCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Ditampilkan sesuai urutan slide
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('inactive')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'inactive'
              ? 'border-neutral-600 ring-1 ring-neutral-500'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-500">
            Nonaktif / Draft
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ inactiveCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Disembunyikan dari slider homepage
          </p>
        </button>
      </section>

      <!-- Filter Bar -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="inline-flex items-center p-1 rounded-full bg-[#f5f4f0] self-start md:self-auto">
          <button
            v-for="tab in statusTabs"
            :key="tab.key"
            type="button"
            @click="statusFilter = tab.key"
            class="px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              statusFilter === tab.key
                ? 'bg-[#212121] text-white'
                : 'text-neutral-500 hover:text-[#212121]'
            "
          >
            {{ tab.label }} ({{ tab.count }})
          </button>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1 md:max-w-md justify-end">
          <div class="relative flex-1">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari headline, tag, atau callout banner..."
              class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <button
            type="button"
            @click="handleReset"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer shrink-0"
            title="Kembalikan slide bawaan awal"
          >
            <RefreshCw class="w-3.5 h-3.5" />
            <span>Reset Demo</span>
          </button>
        </div>
      </section>

      <!-- Visual Split-Banner Cards List -->
      <section v-if="filteredBanners.length === 0" class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-2 shadow-xs">
        <p class="text-sm font-bold text-[#212121] uppercase">Slide Banner Tidak Ditemukan</p>
        <p class="text-xs text-neutral-500">Ubah filter atau tambahkan slide hero banner baru.</p>
      </section>

      <section v-else class="space-y-4">
        <article
          v-for="(banner, idx) in filteredBanners"
          :key="banner.id"
          class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs flex flex-col lg:flex-row lg:items-center gap-5 transition-all"
          :class="!banner.is_active ? 'opacity-75' : ''"
        >
          <!-- Mini 5/7 Split Banner Thumbnail -->
          <div class="w-full lg:w-80 h-40 rounded-xl overflow-hidden bg-[#2b2927] grid grid-cols-12 shrink-0 border border-neutral-200 relative">
            <div class="col-span-5 relative bg-[#3d3834]">
              <img
                :src="banner.leftImage"
                :alt="banner.tag"
                class="w-full h-full object-cover"
              />
            </div>
            <div class="col-span-7 relative bg-[#4a4640]">
              <img
                :src="banner.rightImage"
                :alt="banner.headline"
                class="w-full h-full object-cover"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            </div>

            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-black/70 backdrop-blur-xs text-white font-mono text-[10px] font-bold">
              #{{ String(banner.sort_order).padStart(2, '0') }}
            </span>
          </div>

          <!-- Banner Content Info -->
          <div class="flex-1 min-w-0 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <span
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                :class="banner.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-700'"
              >
                <span
                  class="w-1.5 h-1.5 rounded-full"
                  :class="banner.is_active ? 'bg-emerald-600' : 'bg-neutral-500'"
                ></span>
                <span>{{ banner.is_active ? 'Aktif di Home' : 'Nonaktif' }}</span>
              </span>

              <span class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
                {{ banner.tag }}
              </span>
            </div>

            <h3 class="text-base sm:text-lg font-bold text-[#212121] tracking-tight">
              {{ banner.headline }}
            </h3>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-neutral-500">
              <p class="truncate max-w-md">
                Callout: <span class="font-semibold text-[#212121]">{{ formatCalloutInline(banner.callout) }}</span>
              </p>
              <p class="font-mono text-[11px] text-neutral-500">
                Link: <span class="text-[#212121]">{{ banner.targetUrl || '/products' }}</span>
              </p>
            </div>
          </div>

          <!-- Reorder & Action Controls -->
          <div class="flex flex-wrap lg:flex-col items-center lg:items-end justify-between gap-2.5 shrink-0 border-t lg:border-t-0 pt-3 lg:pt-0 border-neutral-100">
            <!-- Order Controls -->
            <div class="inline-flex items-center gap-1">
              <button
                type="button"
                :disabled="idx === 0 || Boolean(searchQuery) || statusFilter !== 'all'"
                @click="moveOrder(banner.id, -1)"
                class="p-2 rounded-xl border border-neutral-200 text-[#212121] hover:bg-[#f5f4f0] disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer transition-colors"
                title="Naikkan urutan"
              >
                <ArrowUp class="w-3.5 h-3.5" />
              </button>
              <button
                type="button"
                :disabled="idx === filteredBanners.length - 1 || Boolean(searchQuery) || statusFilter !== 'all'"
                @click="moveOrder(banner.id, 1)"
                class="p-2 rounded-xl border border-neutral-200 text-[#212121] hover:bg-[#f5f4f0] disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer transition-colors"
                title="Turunkan urutan"
              >
                <ArrowDown class="w-3.5 h-3.5" />
              </button>
            </div>

            <!-- Edit / Toggle / Delete -->
            <div class="inline-flex items-center gap-1.5">
              <button
                type="button"
                @click="toggleActive(banner)"
                class="px-3 py-1.5 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-[11px] font-bold uppercase tracking-wider text-[#212121] transition-colors cursor-pointer"
              >
                {{ banner.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
              </button>

              <button
                type="button"
                @click="openEditModal(banner)"
                class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                title="Edit Banner"
              >
                <Pencil class="w-4 h-4" />
              </button>

              <button
                type="button"
                @click="confirmDelete(banner)"
                class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                title="Hapus Banner"
              >
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </article>
      </section>
    </div>

    <!-- Create / Edit Hero Banner Modal -->
    <AdminBannerModal
      v-model="modalOpen"
      :banner="editingBanner"
      :next-sort-order="banners.length + 1"
      @save="handleSaveBanner"
    />

    <!-- Delete Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="deleteTarget"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
        @click.self="deleteTarget = null"
      >
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-neutral-200">
          <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
              <TriangleAlert class="w-5 h-5" />
            </div>

            <div class="space-y-1">
              <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-red-600">
                Konfirmasi Hapus Banner
              </p>
              <h3 class="text-base font-bold text-[#212121] uppercase">
                Hapus Slide #{{ deleteTarget.sort_order }}?
              </h3>
              <p class="text-xs text-neutral-500 leading-relaxed">
                Slide <strong class="text-[#212121]">"{{ deleteTarget.headline }}"</strong> akan dihapus dari slider hero homepage.
              </p>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2.5 pt-1">
            <button
              type="button"
              @click="deleteTarget = null"
              class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold uppercase tracking-wider text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="button"
              @click="executeDelete"
              class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 transition-colors cursor-pointer"
            >
              Ya, Hapus Banner
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Feedback Toast -->
    <div
      v-if="toastText"
      class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium"
    >
      {{ toastText }}
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import AdminBannerModal from '../../components/admin/AdminBannerModal.vue';
import {
  ArrowDown,
  ArrowUp,
  ExternalLink,
  Pencil,
  Plus,
  RefreshCw,
  Search,
  Trash2,
  TriangleAlert,
} from 'lucide-vue-next';
import { loadHeroBanners, resetHeroBanners, saveHeroBanners } from '../../data/banners';
import { loadOrders } from '../../data/orders';

const banners = ref(loadHeroBanners());
const pendingOrdersCount = computed(
  () => loadOrders().filter((o) => o.status === 'processing').length
);

const statusFilter = ref('all');
const searchQuery = ref('');
const modalOpen = ref(false);
const editingBanner = ref(null);
const deleteTarget = ref(null);

const toastText = ref('');
let toastTimer = null;

const activeCount = computed(() => banners.value.filter((b) => b.is_active !== false).length);
const inactiveCount = computed(() => banners.value.filter((b) => b.is_active === false).length);

const statusTabs = computed(() => [
  { key: 'all', label: 'Semua', count: banners.value.length },
  { key: 'active', label: 'Aktif', count: activeCount.value },
  { key: 'inactive', label: 'Nonaktif', count: inactiveCount.value },
]);

const filteredBanners = computed(() =>
  banners.value.filter((b) => {
    if (statusFilter.value === 'active' && b.is_active === false) {
      return false;
    }
    if (statusFilter.value === 'inactive' && b.is_active !== false) {
      return false;
    }
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchHeadline = String(b.headline || '').toLowerCase().includes(q);
      const matchTag = String(b.tag || '').toLowerCase().includes(q);
      const matchCallout = String(b.callout || '').toLowerCase().includes(q);
      if (!matchHeadline && !matchTag && !matchCallout) {
        return false;
      }
    }
    return true;
  })
);

function formatCalloutInline(text) {
  return String(text || '-').replace(/\n+/g, ' ');
}

function toggleQuickStatus(status) {
  statusFilter.value = statusFilter.value === status ? 'all' : status;
}

function openCreateModal() {
  editingBanner.value = null;
  modalOpen.value = true;
}

function openEditModal(banner) {
  editingBanner.value = banner;
  modalOpen.value = true;
}

function handleSaveBanner(payload) {
  const list = [...banners.value];
  const idx = list.findIndex((b) => b.id === payload.id);
  if (idx !== -1) {
    list[idx] = payload;
    showToast(`Slide "${payload.headline}" diperbarui & disinkronkan ke Homepage.`);
  } else {
    list.push(payload);
    showToast(`Slide baru "${payload.headline}" ditambahkan ke Homepage.`);
  }
  banners.value = saveHeroBanners(list);
}

function moveOrder(id, delta) {
  const idx = banners.value.findIndex((b) => b.id === id);
  const swapIdx = idx + delta;
  if (idx === -1 || swapIdx < 0 || swapIdx >= banners.value.length) {
    return;
  }

  const list = banners.value.map((item) => ({ ...item }));
  const temp = list[idx];
  list[idx] = list[swapIdx];
  list[swapIdx] = temp;

  list.forEach((item, i) => {
    item.sort_order = i + 1;
  });

  banners.value = saveHeroBanners(list);
  showToast('Urutan slide hero banner diperbarui.');
}

function toggleActive(banner) {
  const list = banners.value.map((item) =>
    item.id === banner.id ? { ...item, is_active: item.is_active === false } : { ...item }
  );
  banners.value = saveHeroBanners(list);
  const nextActive = banner.is_active === false;
  showToast(
    nextActive
      ? `Slide "${banner.headline}" diaktifkan di Homepage.`
      : `Slide "${banner.headline}" disembunyikan dari Homepage.`
  );
}

function confirmDelete(banner) {
  deleteTarget.value = banner;
}

function executeDelete() {
  if (!deleteTarget.value) {
    return;
  }
  const title = deleteTarget.value.headline;
  const list = banners.value.filter((b) => b.id !== deleteTarget.value.id);
  banners.value = saveHeroBanners(list);
  deleteTarget.value = null;
  showToast(`Slide "${title}" telah dihapus.`);
}

function handleReset() {
  banners.value = resetHeroBanners();
  showToast('Slide hero banner dikembalikan ke tampilan awal.');
}

function showToast(msg) {
  toastText.value = msg;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, 3000);
}
</script>
