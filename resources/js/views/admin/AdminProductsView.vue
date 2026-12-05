<template>
  <AdminLayout
    title="Manajemen Produk"
    subtitle="Kelola katalog sneakers, galeri warna, dan matrix stok varian SKU."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <button
        type="button"
        @click="openCreateModal"
        class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer shadow-xs"
      >
        <Plus class="w-3.5 h-3.5" />
        <span>Tambah Produk</span>
      </button>
    </template>

    <div class="space-y-6">
      <!-- 4 Compact KPI Summary Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Produk
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ products.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            <strong class="text-emerald-700">{{ activeProductsCount }}</strong> Aktif &bull;
            <strong class="text-neutral-600">{{ archivedProductsCount }}</strong> Arsip
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Varian SKU
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ totalSkuCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Kombinasi tipe, warna &amp; ukuran
          </p>
        </div>

        <button
          type="button"
          @click="toggleQuickStockFilter('low')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            stockFilter === 'low'
              ? 'border-amber-500 ring-1 ring-amber-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-amber-700">
            Low Stock (&le; 5)
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ lowStockSkuCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Klik untuk filter produk menipis
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStockFilter('out')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            stockFilter === 'out'
              ? 'border-red-500 ring-1 ring-red-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-red-600">
            Varian Habis (0)
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ outOfStockSkuCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Klik untuk filter produk habis
          </p>
        </button>
      </section>

      <!-- Filter & Search Bar Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
          <!-- Search -->
          <div class="lg:col-span-4 relative">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari nama produk, brand, atau SKU..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <!-- Brand Filter -->
          <div class="lg:col-span-2">
            <select
              v-model="brandFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Brand</option>
              <option v-for="brand in brandOptions" :key="brand" :value="brand">
                {{ brand }}
              </option>
            </select>
          </div>

          <!-- Category Filter -->
          <div class="lg:col-span-2">
            <select
              v-model="categoryFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Kategori</option>
              <option v-for="cat in categoryOptions" :key="cat" :value="cat">
                {{ cat }}
              </option>
            </select>
          </div>

          <!-- Visibility Status Filter -->
          <div class="lg:col-span-2">
            <select
              v-model="statusFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Status</option>
              <option value="active">Aktif</option>
              <option value="archived">Arsip</option>
            </select>
          </div>

          <!-- Stock Condition Filter -->
          <div class="lg:col-span-2">
            <select
              v-model="stockFilter"
              class="w-full px-3 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Stok</option>
              <option value="safe">Stok Aman</option>
              <option value="low">Low Stock (&le; 5)</option>
              <option value="out">Ada Stok Habis</option>
            </select>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-neutral-500 pt-1">
          <span>
            Menampilkan <strong class="text-[#212121]">{{ filteredProducts.length }}</strong> dari {{ products.length }} produk
          </span>

          <div class="flex items-center gap-3">
            <button
              v-if="hasActiveFilters"
              type="button"
              @click="resetFilters"
              class="font-bold text-[#212121] underline underline-offset-4 cursor-pointer"
            >
              Reset Filter
            </button>
            <button
              type="button"
              :disabled="loading"
              @click="refreshProducts"
              class="inline-flex items-center gap-1 text-neutral-400 hover:text-[#212121] disabled:opacity-50 transition-colors cursor-pointer"
              title="Muat ulang katalog dari server"
            >
              <RefreshCw class="w-3 h-3" :class="loading ? 'animate-spin' : ''" />
              <span>Muat Ulang</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Products Table Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="loading && products.length === 0" class="py-16 px-6 text-center space-y-2">
          <p class="text-xs font-bold uppercase tracking-widest text-neutral-400">
            Memuat katalog produk...
          </p>
        </div>

        <div v-else-if="filteredProducts.length === 0" class="py-16 px-6 text-center space-y-3">
          <p class="text-sm font-bold text-[#212121] uppercase">Tidak Ada Produk yang Cocok</p>
          <p class="text-xs text-neutral-500">Coba ubah kata kunci pencarian atau reset filter di atas.</p>
          <button
            type="button"
            @click="resetFilters"
            class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
          >
            Tampilkan Semua Produk
          </button>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Produk</th>
                <th class="py-3.5 px-4">Brand &amp; Kategori</th>
                <th class="py-3.5 px-4">Harga Dasar</th>
                <th class="py-3.5 px-4">Varian &amp; Warna</th>
                <th class="py-3.5 px-4">Stok</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr
                v-for="product in filteredProducts"
                :key="product.id"
                class="hover:bg-[#f5f4f0]/60 transition-colors"
                :class="!product.is_active ? 'opacity-70' : ''"
              >
                <!-- Produk -->
                <td class="py-3.5 px-5 min-w-[250px]">
                  <div class="flex items-center gap-3.5">
                    <img
                      :src="primaryImage(product)"
                      :alt="product.name"
                      class="w-12 h-12 rounded-xl object-cover shrink-0 bg-[#f5f4f0] border border-neutral-100"
                    />
                    <div class="min-w-0">
                      <p class="font-bold text-[#212121] uppercase truncate max-w-[230px]">
                        {{ product.name }}
                      </p>
                      <p class="text-[11px] font-mono text-neutral-400 truncate max-w-[230px]">
                        /{{ product.slug }} &bull; <span class="uppercase">{{ product.gender }}</span>
                      </p>
                    </div>
                  </div>
                </td>

                <!-- Brand & Kategori -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-bold text-[#212121]">{{ product.brand }}</p>
                  <p class="text-[11px] text-neutral-500">{{ product.category }}</p>
                </td>

                <!-- Harga Dasar -->
                <td class="py-3.5 px-4 font-bold text-[#212121] whitespace-nowrap">
                  {{ formatRupiah(product.price) }}
                </td>

                <!-- Varian & Warna -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <button
                    type="button"
                    @click="openEditModal(product, 'variants')"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] transition-colors cursor-pointer"
                    title="Kelola Matrix Varian SKU"
                  >
                    <span class="flex items-center -space-x-1">
                      <span
                        v-for="clr in uniqueColors(product)"
                        :key="clr.color"
                        class="w-3.5 h-3.5 rounded-full border border-white ring-1 ring-black/10"
                        :style="{ backgroundColor: clr.hex }"
                        :title="clr.color"
                      ></span>
                    </span>
                    <span class="text-[11px] font-semibold text-[#212121]">
                      {{ uniqueColors(product).length }} Warna &bull; {{ product.variantMatrix.length }} SKU
                    </span>
                  </button>
                </td>

                <!-- Stok -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="space-y-1">
                    <p class="font-bold text-[#212121]">
                      {{ productTotalStock(product) }} pasang
                    </p>
                    <span
                      v-if="productOutCount(product) > 0"
                      class="inline-block px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-bold uppercase"
                    >
                      {{ productOutCount(product) }} Habis
                    </span>
                    <span
                      v-else-if="productLowCount(product) > 0"
                      class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase"
                    >
                      {{ productLowCount(product) }} Low
                    </span>
                    <span
                      v-else
                      class="inline-block px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase"
                    >
                      Aman
                    </span>
                  </div>
                </td>

                <!-- Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <button
                    type="button"
                    @click="toggleArchive(product)"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
                    :class="
                      product.is_active
                        ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200/70'
                        : 'bg-neutral-200 text-neutral-700 hover:bg-neutral-300'
                    "
                  >
                    <span
                      class="w-1.5 h-1.5 rounded-full"
                      :class="product.is_active ? 'bg-emerald-600' : 'bg-neutral-500'"
                    ></span>
                    <span>{{ product.is_active ? 'Aktif' : 'Arsip' }}</span>
                  </button>
                </td>

                <!-- Aksi -->
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1">
                    <button
                      type="button"
                      @click="openEditModal(product, 'info')"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Edit Produk"
                    >
                      <Pencil class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="openPreviewModal(product)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Quick Preview Produk"
                    >
                      <Eye class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="toggleArchive(product)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      :title="product.is_active ? 'Arsipkan Produk' : 'Aktifkan Produk'"
                    >
                      <Archive class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="confirmDelete(product)"
                      class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                      title="Hapus Produk"
                    >
                      <Trash2 class="w-4 h-4" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- Create / Edit Product + Gallery + Matrix Modal -->
    <AdminProductModal
      v-model="modalOpen"
      :product="editingProduct"
      :initial-tab="modalInitialTab"
      :brands="brandOptions"
      :categories="categoryOptions"
      :saving="savingProduct"
      :error-message="modalError"
      @save="handleSaveProduct"
    />

    <!-- Quick Preview Product Modal -->
    <AdminProductPreviewModal
      v-model="previewModalOpen"
      :product="previewProduct"
      @edit="(p) => openEditModal(p, 'info')"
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
                Konfirmasi Hapus Produk
              </p>
              <h3 class="text-base font-bold text-[#212121] uppercase">
                Hapus {{ deleteTarget.name }}?
              </h3>
              <p class="text-xs text-neutral-500 leading-relaxed">
                Tindakan ini akan menghapus seluruh galeri foto serta {{ deleteTarget.variantMatrix.length }} varian SKU dari daftar katalog admin.
              </p>
            </div>
          </div>

          <!-- Product Preview Card -->
          <div class="p-3 rounded-xl bg-[#f5f4f0] border border-neutral-200/70 flex items-center gap-3">
            <img
              :src="primaryImage(deleteTarget)"
              :alt="deleteTarget.name"
              class="w-12 h-12 rounded-xl object-cover shrink-0 bg-white border border-neutral-200/70"
            />
            <div class="min-w-0">
              <p class="text-xs font-bold text-[#212121] uppercase truncate">
                {{ deleteTarget.name }}
              </p>
              <p class="text-[11px] text-neutral-500">
                {{ deleteTarget.brand }} &bull; {{ deleteTarget.variantMatrix.length }} Varian SKU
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
              :disabled="deletingProduct"
              @click="executeDelete"
              class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 disabled:opacity-50 transition-colors cursor-pointer"
            >
              {{ deletingProduct ? 'Menghapus...' : 'Ya, Hapus Produk' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Feedback Toast -->
    <ToastNotification :message="toastText" />
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import AdminProductModal from '../../components/admin/AdminProductModal.vue';
import AdminProductPreviewModal from '../../components/admin/AdminProductPreviewModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import { Archive, Eye, Pencil, Plus, RefreshCw, Search, Trash2, TriangleAlert } from '../../icons';
import { formatRupiah } from '../../utils/formatters';
import api from '../../services/api';

const loading = ref(true);
const savingProduct = ref(false);
const deletingProduct = ref(false);
const modalError = ref('');

const products = ref([]);
const brandsList = ref([]);
const categoriesList = ref([]);
const pendingOrdersCount = ref(0);

const brandOptions = computed(() => brandsList.value.map((b) => b.name));
const categoryOptions = computed(() => categoriesList.value.map((c) => c.name));

const route = useRoute();

// Filters (supports deep-linking from Admin Dashboard)
const validStockFilters = ['all', 'low', 'out', 'safe'];
const initialStockFilter =
  typeof route.query.stock === 'string' && validStockFilters.includes(route.query.stock)
    ? route.query.stock
    : 'all';
const searchQuery = ref(typeof route.query.q === 'string' ? route.query.q : '');
const brandFilter = ref('all');
const categoryFilter = ref('all');
const statusFilter = ref('all');
const stockFilter = ref(initialStockFilter);

// Modal & Toast States
const modalOpen = ref(false);
const editingProduct = ref(null);
const modalInitialTab = ref('info');
const previewModalOpen = ref(false);
const previewProduct = ref(null);
const deleteTarget = ref(null);
const toastText = ref('');
let toastTimer = null;

async function fetchAllData() {
  loading.value = true;
  try {
    const [prodRes, brandRes, catRes, ordersRes] = await Promise.all([
      api.get('/admin/products'),
      api.get('/admin/brands'),
      api.get('/admin/categories'),
      api.get('/admin/orders').catch(() => ({ data: { data: [] } })),
    ]);

    products.value = Array.isArray(prodRes.data?.data) ? prodRes.data.data : [];
    brandsList.value = Array.isArray(brandRes.data?.data) ? brandRes.data.data : [];
    categoriesList.value = Array.isArray(catRes.data?.data) ? catRes.data.data : [];

    const ordersData = Array.isArray(ordersRes.data?.data) ? ordersRes.data.data : [];
    pendingOrdersCount.value = ordersData.filter((o) => o.status === 'processing').length;
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal memuat katalog produk dari server.');
  } finally {
    loading.value = false;
  }
}

// Product helpers
function primaryImage(product) {
  const primary = product.gallery?.find((g) => g.is_primary) || product.gallery?.[0];
  return (
    primary?.image_url ||
    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=400&q=80'
  );
}

function uniqueColors(product) {
  const seen = new Map();
  (product.variantMatrix || []).forEach((v) => {
    if (!seen.has(v.color)) {
      seen.set(v.color, { color: v.color, hex: v.color_hex || '#EAE5DC' });
    }
  });
  return Array.from(seen.values());
}

function productTotalStock(product) {
  return (product.variantMatrix || []).reduce((sum, v) => sum + (Number(v.stock) || 0), 0);
}

function productLowCount(product) {
  return (product.variantMatrix || []).filter((v) => v.stock > 0 && v.stock <= 5).length;
}

function productOutCount(product) {
  return (product.variantMatrix || []).filter((v) => v.stock === 0).length;
}

// KPI Metrics
const activeProductsCount = computed(() => products.value.filter((p) => p.is_active).length);
const archivedProductsCount = computed(() => products.value.filter((p) => !p.is_active).length);
const totalSkuCount = computed(() =>
  products.value.reduce((sum, p) => sum + (p.variantMatrix?.length || 0), 0)
);
const lowStockSkuCount = computed(() =>
  products.value.reduce((sum, p) => sum + productLowCount(p), 0)
);
const outOfStockSkuCount = computed(() =>
  products.value.reduce((sum, p) => sum + productOutCount(p), 0)
);

const hasActiveFilters = computed(
  () =>
    Boolean(searchQuery.value) ||
    brandFilter.value !== 'all' ||
    categoryFilter.value !== 'all' ||
    statusFilter.value !== 'all' ||
    stockFilter.value !== 'all'
);

const filteredProducts = computed(() =>
  products.value.filter((p) => {
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchName = p.name.toLowerCase().includes(q);
      const matchBrand = p.brand.toLowerCase().includes(q);
      const matchSku = (p.variantMatrix || []).some((v) => v.sku.toLowerCase().includes(q));
      if (!matchName && !matchBrand && !matchSku) {
        return false;
      }
    }

    if (brandFilter.value !== 'all' && p.brand !== brandFilter.value) {
      return false;
    }

    if (categoryFilter.value !== 'all' && p.category !== categoryFilter.value) {
      return false;
    }

    if (statusFilter.value === 'active' && !p.is_active) {
      return false;
    }
    if (statusFilter.value === 'archived' && p.is_active) {
      return false;
    }

    if (stockFilter.value === 'low' && productLowCount(p) === 0) {
      return false;
    }
    if (stockFilter.value === 'out' && productOutCount(p) === 0) {
      return false;
    }
    if (stockFilter.value === 'safe' && (productLowCount(p) > 0 || productOutCount(p) > 0)) {
      return false;
    }

    return true;
  })
);

function toggleQuickStockFilter(mode) {
  stockFilter.value = stockFilter.value === mode ? 'all' : mode;
}

function resetFilters() {
  searchQuery.value = '';
  brandFilter.value = 'all';
  categoryFilter.value = 'all';
  statusFilter.value = 'all';
  stockFilter.value = 'all';
}

async function refreshProducts() {
  await fetchAllData();
  showToast('Katalog produk berhasil disinkronkan dari database.');
}

function openCreateModal() {
  editingProduct.value = null;
  modalInitialTab.value = 'info';
  modalError.value = '';
  modalOpen.value = true;
}

function openEditModal(product, tab = 'info') {
  editingProduct.value = product;
  modalInitialTab.value = tab;
  modalError.value = '';
  modalOpen.value = true;
}

function openPreviewModal(product) {
  previewProduct.value = product;
  previewModalOpen.value = true;
}

async function handleSaveProduct(payload) {
  savingProduct.value = true;
  modalError.value = '';
  try {
    if (payload.id) {
      const { data } = await api.put(`/admin/products/${payload.id}`, payload);
      const updated = data.product;
      const idx = products.value.findIndex((p) => p.id === updated.id);
      if (idx !== -1) {
        products.value[idx] = updated;
      }
      showToast(data.message || `Produk "${updated.name}" berhasil diperbarui.`);
    } else {
      const { data } = await api.post('/admin/products', payload);
      const created = data.product;
      products.value.unshift(created);
      showToast(data.message || `Produk baru "${created.name}" berhasil ditambahkan.`);
    }
    modalOpen.value = false;
  } catch (err) {
    const errors = err.response?.data?.errors;
    const firstFieldError = errors ? Object.values(errors).flat()[0] : null;
    modalError.value =
      firstFieldError || err.response?.data?.message || 'Gagal menyimpan produk.';
  } finally {
    savingProduct.value = false;
  }
}

async function toggleArchive(product) {
  try {
    const { data } = await api.patch(`/admin/products/${product.id}/toggle-active`);
    const updated = data.product;
    const idx = products.value.findIndex((p) => p.id === product.id);
    if (idx !== -1 && updated) {
      products.value[idx] = updated;
    } else {
      product.is_active = !product.is_active;
    }
    showToast(
      data.message ||
        (product.is_active
          ? `"${product.name}" diaktifkan kembali.`
          : `"${product.name}" dipindahkan ke Arsip.`)
    );
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal mengubah status produk.');
  }
}

function confirmDelete(product) {
  deleteTarget.value = product;
}

async function executeDelete() {
  if (!deleteTarget.value || deletingProduct.value) {
    return;
  }
  deletingProduct.value = true;
  try {
    const targetId = deleteTarget.value.id;
    const removedName = deleteTarget.value.name;
    const { data } = await api.delete(`/admin/products/${targetId}`);
    products.value = products.value.filter((p) => p.id !== targetId);
    deleteTarget.value = null;
    showToast(data.message || `Produk "${removedName}" telah dihapus.`);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal menghapus produk.');
  } finally {
    deletingProduct.value = false;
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
  fetchAllData();
});
</script>
