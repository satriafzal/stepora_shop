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
              @click="resetDemoReviews"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer"
            >
              <RefreshCw class="w-3.5 h-3.5" />
              <span>Reset Demo</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Editorial Review Moderation Cards -->
      <section v-if="filteredReviews.length === 0" class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-3 shadow-xs">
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
              @click="executeDelete"
              class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 transition-colors cursor-pointer"
            >
              Ya, Hapus Ulasan
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Toast Notification -->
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
import {
  Eye,
  EyeOff,
  MessageSquare,
  RefreshCw,
  Search,
  Star,
  Trash2,
  TriangleAlert,
} from 'lucide-vue-next';
import { CATALOG_SNEAKERS } from '../../data/sneakers';
import { loadOrders } from '../../data/orders';

const STORAGE_KEY = 'stepora_admin_reviews';

function productMeta(id, fallbackName) {
  const found = CATALOG_SNEAKERS.find((p) => p.id === id) || CATALOG_SNEAKERS[0];
  return {
    name: found?.name || fallbackName,
    image: found?.variants?.[0]?.image || '',
  };
}

function buildDefaultReviews() {
  const p101 = productMeta(101, "WOMEN'S CANVAS CRUISER SLIP ON");
  const p102 = productMeta(102, "MEN'S AERO CRUISER SLIP ON");
  const p104 = productMeta(104, 'AIR ZOOM PEGASUS 41 ROAD RUNNER');
  const p105 = productMeta(105, 'NEW BALANCE 990V6 HERITAGE SUEDE');
  const p108 = productMeta(108, 'CONVERSE CHUCK 70 HIGH ORGANIC');

  return [
    {
      id: 'rev-1',
      product_id: 104,
      product_name: p104.name,
      product_image: p104.image,
      variant_label: 'Crimson Pulse • EU 42',
      order_code: 'SNK-20261125-5109',
      author_name: 'Raka Pratama',
      rating: 5,
      fit_feedback: 'true_to_size',
      comment:
        'Bantalannya empuk banget dipakai jalan seharian di kantor maupun commute. Ukuran EU 42 pas sesuai standar sepatu lari biasanya, sirkulasi udara di bagian upper juga adem.',
      photo_url: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80',
      created_label: '26 Nov 2026',
      is_visible: true,
      moderation_note: '',
    },
    {
      id: 'rev-2',
      product_id: 101,
      product_name: p101.name,
      product_image: p101.image,
      variant_label: 'Warm White • EU 38',
      order_code: 'SNK-20261120-4012',
      author_name: 'Nadia Kusuma',
      rating: 5,
      fit_feedback: 'true_to_size',
      comment:
        'Warnanya persis kayak di foto studio, clean dan gampang di-mix sama outfit kasual. Tanpa kaos kaki pun bagian collar dalamnya lembut dan nggak bikin lecet.',
      created_label: '22 Nov 2026',
      is_visible: true,
      moderation_note: '',
    },
    {
      id: 'rev-3',
      product_id: 102,
      product_name: p102.name,
      product_image: p102.image,
      variant_label: 'Blizzard • EU 43 (Wide Fit)',
      order_code: 'SNK-20261118-3392',
      author_name: 'Dimas Wahyudi',
      rating: 4,
      fit_feedback: 'too_small',
      comment:
        'Buat yang telapak kakinya agak lebar sangat disarankan pilih tipe Wide Fit atau naik 1 ukuran. Setelah pakai tipe Wide langsung nyaman banget buat dipakai jalan jauh.',
      created_label: '19 Nov 2026',
      is_visible: true,
      moderation_note: '',
    },
    {
      id: 'rev-4',
      product_id: 105,
      product_name: p105.name,
      product_image: p105.image,
      variant_label: 'Castlerock Grey • EU 41',
      order_code: 'SNK-20261115-2180',
      author_name: 'Salsa Maharani',
      rating: 5,
      fit_feedback: 'true_to_size',
      comment:
        'Material suede-nya terasa solid dan premium. Pengiriman express sampai besok paginya dalam kondisi box mulus tanpa penyok.',
      created_label: '16 Nov 2026',
      is_visible: true,
      moderation_note: '',
    },
    {
      id: 'rev-5',
      product_id: 108,
      product_name: p108.name,
      product_image: p108.image,
      variant_label: 'Parchment • EU 39',
      order_code: 'SNK-20261110-1904',
      author_name: 'Clarissa Putri',
      rating: 4,
      fit_feedback: 'too_large',
      comment:
        'Siluet high-top klasik Chuck 70 memang agak panjang di bagian toe box, masih aman banget kalau pakai kaos kaki tebal.',
      created_label: '12 Nov 2026',
      is_visible: true,
      moderation_note: '',
    },
    {
      id: 'rev-6',
      product_id: 102,
      product_name: p102.name,
      product_image: p102.image,
      variant_label: 'Obsidian Black • EU 42',
      order_code: 'SNK-20261108-1144',
      author_name: 'Bima Aditya',
      rating: 1,
      fit_feedback: 'true_to_size',
      comment:
        'PROMO MURAH KLIK LINK BIT.LY/TOKO-PALSU DISKON 90% SEKARANG JUGA!!!',
      created_label: '09 Nov 2026',
      is_visible: false,
      moderation_note: 'Disembunyikan otomatis karena terindikasi tautan spam/promosi eksternal.',
    },
  ];
}

function mergeOrderReviews(existingList, orders) {
  const seenIds = new Set(existingList.map((r) => r.id));
  const merged = [...existingList];

  orders.forEach((order) => {
    (order.items || []).forEach((item, idx) => {
      if (!item.review) {
        return;
      }
      const reviewId = `order-${order.order_code}-${idx}`;
      if (seenIds.has(reviewId)) {
        return;
      }
      seenIds.add(reviewId);
      merged.unshift({
        id: reviewId,
        product_id: item.product_id,
        product_name: item.product_name_snapshot,
        product_image: item.image,
        variant_label: `${item.variant_snapshot?.color || '-'} • EU ${item.variant_snapshot?.size || '-'}`,
        order_code: order.order_code,
        author_name: order.address_snapshot?.recipient_name || 'Customer',
        rating: Number(item.review.rating) || 5,
        fit_feedback: item.review.fit_feedback || 'true_to_size',
        comment: item.review.comment || '',
        photo_url: item.review.photo_url || null,
        created_label: order.created_label || 'Baru saja',
        is_visible: true,
        moderation_note: '',
      });
    });
  });

  return merged;
}

const orders = loadOrders();

function loadInitialReviews() {
  let base = [];
  try {
    const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
    if (Array.isArray(raw) && raw.length > 0) {
      base = raw;
    }
  } catch {
    base = [];
  }
  if (base.length === 0) {
    base = buildDefaultReviews();
  }
  const merged = mergeOrderReviews(base, orders);
  localStorage.setItem(STORAGE_KEY, JSON.stringify(merged));
  return merged;
}

const reviews = ref(loadInitialReviews());
const pendingOrdersCount = computed(
  () => orders.filter((o) => o.status === 'processing').length
);

const visibilityFilter = ref('all');
const searchQuery = ref('');
const ratingFilter = ref('all');
const fitFilter = ref('all');
const deleteTarget = ref(null);
const toastText = ref('');
let toastTimer = null;

function persistReviews() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(reviews.value));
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

function resetDemoReviews() {
  reviews.value = mergeOrderReviews(buildDefaultReviews(), orders);
  persistReviews();
  showToast('Daftar ulasan dikembalikan ke data demo awal.');
}

function toggleVisibility(review) {
  review.is_visible = !review.is_visible;
  if (review.is_visible) {
    review.moderation_note = '';
    showToast(`Ulasan dari ${review.author_name} sekarang ditampilkan di halaman produk.`);
  } else {
    review.moderation_note = 'Disembunyikan oleh administrator.';
    showToast(`Ulasan dari ${review.author_name} disembunyikan.`);
  }
  persistReviews();
}

function confirmDelete(review) {
  deleteTarget.value = review;
}

function executeDelete() {
  if (!deleteTarget.value) {
    return;
  }
  const author = deleteTarget.value.author_name;
  reviews.value = reviews.value.filter((r) => r.id !== deleteTarget.value.id);
  deleteTarget.value = null;
  persistReviews();
  showToast(`Ulasan dari ${author} telah dihapus.`);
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
