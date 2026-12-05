<template>
  <AdminLayout
    title="Moderasi Ulasan"
    subtitle="Tinjau ulasan pembeli terverifikasi dan atur visibilitas komentar di halaman produk."
    :pending-orders-count="pendingOrdersCount"
  >
    <div class="space-y-6">
      <!-- 4 Compact KPI Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <button
          type="button"
          @click="visibilityFilter = 'all'"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            visibilityFilter === 'all'
              ? 'border-[#212121] ring-1 ring-[#212121]'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Ulasan
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ reviews.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Dari pembeli terverifikasi
          </p>
        </button>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Rata-Rata Rating
          </p>
          <div class="flex items-center gap-1.5">
            <Star class="w-5 h-5 fill-amber-400 text-amber-400" />
            <p class="text-xl sm:text-2xl font-bold text-[#212121]">
              {{ averageVisibleRating }}
            </p>
            <span class="text-xs text-neutral-400 font-semibold">/ 5.0</span>
          </div>
          <p class="text-[11px] text-neutral-500">
            Berdasarkan ulasan yang tampil
          </p>
        </div>

        <button
          type="button"
          @click="toggleQuickVisibility('visible')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            visibilityFilter === 'visible'
              ? 'border-emerald-600 ring-1 ring-emerald-500'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-emerald-700">
            Ditampilkan
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ visibleCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Publik di halaman produk
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickVisibility('hidden')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            visibilityFilter === 'hidden'
              ? 'border-amber-500 ring-1 ring-amber-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-amber-700">
            Disembunyikan
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ hiddenCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Dimoderasi / ditandai spam
          </p>
        </button>
      </section>

      <!-- Filter Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-1.5">
          <button
            v-for="tab in visibilityTabs"
            :key="tab.key"
            type="button"
            @click="visibilityFilter = tab.key"
            class="px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              visibilityFilter === tab.key
                ? 'bg-[#212121] text-white'
                : 'bg-[#f5f4f0] text-neutral-500 hover:text-[#212121]'
            "
          >
            {{ tab.label }} ({{ tab.count }})
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
          <div class="lg:col-span-5 relative">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari produk, nama pembeli, atau isi ulasan..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="lg:col-span-2">
            <select
              v-model="ratingFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Rating</option>
              <option value="5">★ 5 Bintang</option>
              <option value="4">★ 4 Bintang</option>
              <option value="3">★ 3 Bintang</option>
              <option value="low">★ &le; 2 Bintang</option>
            </select>
          </div>

          <div class="lg:col-span-2">
            <select
              v-model="fitFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Fit</option>
              <option value="true_to_size">True to Size</option>
              <option value="too_small">Agak Sempit</option>
              <option value="too_large">Agak Longgar</option>
            </select>
          </div>

          <div class="lg:col-span-3 flex items-center justify-end gap-3">
            <button
              v-if="hasActiveFilters"
              type="button"
              @click="resetFilters"
              class="text-[11px] font-bold text-[#212121] underline underline-offset-4 cursor-pointer"
            >
              Reset Filter
            </button>
            <button
              type="button"
              :disabled="loading"
              @click="refreshReviews"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] disabled:opacity-50 text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer"
            >
              <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
              <span>Muat Ulang</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Editorial Review Moderation Cards -->
      <section v-if="loading && reviews.length === 0" class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center shadow-xs">
        <p class="text-xs font-bold uppercase tracking-widest text-neutral-400">
          Memuat daftar ulasan...
        </p>
      </section>

      <section v-else-if="filteredReviews.length === 0" class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-3 shadow-xs">
        <MessageSquare class="w-6 h-6 text-neutral-300 mx-auto" />
        <p class="text-sm font-bold text-[#212121] uppercase">Ulasan Tidak Ditemukan</p>
        <p class="text-xs text-neutral-500">Ubah filter rating, fit feedback, atau kata kunci pencarian.</p>
        <button
          type="button"
          @click="resetFilters"
          class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
        >
          Tampilkan Semua Ulasan
        </button>
      </section>

      <section v-else class="space-y-4">
        <article
          v-for="review in filteredReviews"
          :key="review.id"
          class="bg-white rounded-2xl border p-5 sm:p-6 shadow-xs space-y-4 transition-all"
          :class="
            review.is_visible
              ? 'border-neutral-200/80'
              : 'border-amber-200 bg-amber-50/20 opacity-85'
          "
        >
          <!-- Top Row: Product + Stars + Visibility -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-neutral-100 pb-4">
            <div class="flex items-center gap-3.5 min-w-0">
              <img
                :src="review.product_image"
                :alt="review.product_name"
                class="w-12 h-12 rounded-xl object-cover shrink-0 bg-[#f5f4f0] border border-neutral-100"
              />
              <div class="min-w-0">
                <p class="text-xs font-bold uppercase text-[#212121] truncate">
                  {{ review.product_name }}
                </p>
                <p class="text-[11px] text-neutral-500 truncate">
                  {{ review.variant_label }} &bull;
                  <span class="font-mono text-neutral-400">{{ review.order_code }}</span>
                </p>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
              <!-- Rating Stars -->
              <div class="inline-flex items-center gap-0.5 px-2.5 py-1 rounded-full bg-[#f5f4f0]">
                <Star
                  v-for="star in 5"
                  :key="star"
                  class="w-3.5 h-3.5"
                  :class="star <= review.rating ? 'fill-amber-400 text-amber-400' : 'text-neutral-300'"
                />
                <span class="ml-1 text-[11px] font-bold text-[#212121]">
                  {{ review.rating }}.0
                </span>
              </div>

              <!-- Fit Pill -->
              <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0] text-[10px] font-bold uppercase tracking-wider text-[#212121]">
                {{ fitLabel(review.fit_feedback) }}
              </span>

              <!-- Visibility Badge -->
              <span
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                :class="
                  review.is_visible
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-amber-100 text-amber-900'
                "
              >
                <span
                  class="w-1.5 h-1.5 rounded-full"
                  :class="review.is_visible ? 'bg-emerald-600' : 'bg-amber-600'"
                ></span>
                <span>{{ review.is_visible ? 'Ditampilkan' : 'Disembunyikan' }}</span>
              </span>
            </div>
          </div>

          <!-- Comment Body -->
          <div class="space-y-2">
            <p class="text-xs sm:text-[13px] text-[#212121] leading-relaxed">
              "{{ review.comment }}"
            </p>
            <div v-if="review.photo_url" class="pt-1">
              <a
                :href="review.photo_url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-block group relative rounded-xl overflow-hidden border border-neutral-200/80 bg-white hover:border-[#212121] transition-all"
                title="Buka foto ukuran penuh"
              >
                <img
                  :src="review.photo_url"
                  alt="Foto Ulasan Pembeli"
                  class="w-16 h-16 sm:w-20 sm:h-20 object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <span class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-bold">
                  Buka
                </span>
              </a>
            </div>
            <p v-if="!review.is_visible && review.moderation_note" class="text-[11px] text-amber-800 font-medium">
              Catatan Moderasi: {{ review.moderation_note }}
            </p>
          </div>

          <!-- Bottom Row: Author + Actions -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
            <div class="text-[11px] text-neutral-500">
              Oleh <strong class="text-[#212121]">{{ review.author_name }}</strong>
              &bull; {{ review.created_label }}
            </div>

            <div class="flex items-center gap-2 self-end sm:self-auto">
              <button
                type="button"
                @click="toggleVisibility(review)"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
                :class="
                  review.is_visible
                    ? 'bg-[#f5f4f0] text-[#212121] hover:bg-amber-100 hover:text-amber-900'
                    : 'bg-[#212121] text-white hover:bg-neutral-800'
                "
              >
                <EyeOff v-if="review.is_visible" class="w-3.5 h-3.5" />
                <Eye v-else class="w-3.5 h-3.5" />
                <span>{{ review.is_visible ? 'Sembunyikan' : 'Tampilkan' }}</span>
              </button>

              <button
                type="button"
                @click="confirmDelete(review)"
                class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                title="Hapus Ulasan"
              >
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </article>
      </section>
    </div>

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
                Konfirmasi Hapus Ulasan
              </p>
              <h3 class="text-base font-bold text-[#212121] uppercase">
                Hapus Ulasan dari {{ deleteTarget.author_name }}?
              </h3>
              <p class="text-xs text-neutral-500 leading-relaxed">
                Ulasan untuk <strong class="text-[#212121]">{{ deleteTarget.product_name }}</strong> akan dihapus permanen dari daftar moderasi.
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
              :disabled="deletingReview"
              @click="executeDelete"
              class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 disabled:opacity-50 transition-colors cursor-pointer"
            >
              {{ deletingReview ? 'Menghapus...' : 'Ya, Hapus Ulasan' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Toast Notification -->
    <ToastNotification :message="toastText" />
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import {
  Eye,
  EyeOff,
  MessageSquare,
  RefreshCw,
  Search,
  Star,
  Trash2,
  TriangleAlert,
} from '../../icons';
import api from '../../services/api';

const loading = ref(true);
const deletingReview = ref(false);

const reviews = ref([]);
const pendingOrdersCount = ref(0);

const visibilityFilter = ref('all');
const searchQuery = ref('');
const ratingFilter = ref('all');
const fitFilter = ref('all');
const deleteTarget = ref(null);
const toastText = ref('');
let toastTimer = null;

async function fetchReviews() {
  loading.value = true;
  try {
    const { data } = await api.get('/admin/reviews');
    reviews.value = Array.isArray(data.data) ? data.data : [];
    pendingOrdersCount.value = Number(data.pending_orders_count || 0);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal memuat ulasan dari database.');
  } finally {
    loading.value = false;
  }
}

const visibleCount = computed(() => reviews.value.filter((r) => r.is_visible).length);
const hiddenCount = computed(() => reviews.value.filter((r) => !r.is_visible).length);

const averageVisibleRating = computed(() => {
  const visible = reviews.value.filter((r) => r.is_visible);
  if (visible.length === 0) {
    return '0.0';
  }
  const sum = visible.reduce((acc, r) => acc + (Number(r.rating) || 0), 0);
  return (sum / visible.length).toFixed(1);
});

const visibilityTabs = computed(() => [
  { key: 'all', label: 'Semua', count: reviews.value.length },
  { key: 'visible', label: 'Ditampilkan', count: visibleCount.value },
  { key: 'hidden', label: 'Disembunyikan', count: hiddenCount.value },
]);

const hasActiveFilters = computed(
  () =>
    visibilityFilter.value !== 'all' ||
    Boolean(searchQuery.value) ||
    ratingFilter.value !== 'all' ||
    fitFilter.value !== 'all'
);

const filteredReviews = computed(() =>
  reviews.value.filter((r) => {
    if (visibilityFilter.value === 'visible' && !r.is_visible) {
      return false;
    }
    if (visibilityFilter.value === 'hidden' && r.is_visible) {
      return false;
    }
    if (ratingFilter.value === 'low' && Number(r.rating) > 2) {
      return false;
    }
    if (['5', '4', '3'].includes(ratingFilter.value) && Number(r.rating) !== Number(ratingFilter.value)) {
      return false;
    }
    if (fitFilter.value !== 'all' && r.fit_feedback !== fitFilter.value) {
      return false;
    }
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchProduct = String(r.product_name || '').toLowerCase().includes(q);
      const matchAuthor = String(r.author_name || '').toLowerCase().includes(q);
      const matchComment = String(r.comment || '').toLowerCase().includes(q);
      if (!matchProduct && !matchAuthor && !matchComment) {
        return false;
      }
    }
    return true;
  })
);

function fitLabel(fit) {
  const map = {
    true_to_size: 'True to Size',
    too_small: 'Agak Sempit',
    too_large: 'Agak Longgar',
  };
  return map[fit] || 'True to Size';
}

function toggleQuickVisibility(mode) {
  visibilityFilter.value = visibilityFilter.value === mode ? 'all' : mode;
}

function resetFilters() {
  visibilityFilter.value = 'all';
  searchQuery.value = '';
  ratingFilter.value = 'all';
  fitFilter.value = 'all';
}

async function refreshReviews() {
  await fetchReviews();
  showToast('Daftar ulasan berhasil disinkronkan dari database.');
}

async function toggleVisibility(review) {
  try {
    const { data } = await api.patch(`/admin/reviews/${review.id}/toggle-visibility`);
    const updated = data.review;
    const idx = reviews.value.findIndex((r) => r.id === review.id);
    if (idx !== -1 && updated) {
      reviews.value[idx] = updated;
    } else {
      review.is_visible = !review.is_visible;
    }
    showToast(data.message || 'Visibilitas ulasan diperbarui.');
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal mengubah visibilitas ulasan.');
  }
}

function confirmDelete(review) {
  deleteTarget.value = review;
}

async function executeDelete() {
  if (!deleteTarget.value || deletingReview.value) {
    return;
  }
  deletingReview.value = true;
  try {
    const targetId = deleteTarget.value.id;
    const author = deleteTarget.value.author_name;
    const { data } = await api.delete(`/admin/reviews/${targetId}`);
    reviews.value = reviews.value.filter((r) => r.id !== targetId);
    deleteTarget.value = null;
    showToast(data.message || `Ulasan dari ${author} telah dihapus.`);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal menghapus ulasan.');
  } finally {
    deletingReview.value = false;
  }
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

onMounted(() => {
  fetchReviews();
});
</script>
