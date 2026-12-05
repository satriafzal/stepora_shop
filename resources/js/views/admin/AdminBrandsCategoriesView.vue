<template>
  <AdminLayout
    title="Brands & Categories"
    subtitle="Kelola master data merek sneakers dan kategori tipe sepatu."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <button
        type="button"
        @click="openCreateModal"
        class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer shadow-xs"
      >
        <Plus class="w-3.5 h-3.5" />
        <span>{{ activeTab === 'brands' ? 'Tambah Brand' : 'Tambah Kategori' }}</span>
      </button>
    </template>

    <div class="space-y-6">
      <!-- 4 Compact KPI Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Brands
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ brands.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Partner &amp; in-house label
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Kategori
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ categories.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Tipe siluet sneakers
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Produk Terdaftar
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ totalLinkedProductsCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Tersinkron dari katalog SQLite
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-emerald-700">
            Relasi Terproteksi
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ protectedRelationsCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Dipakai produk aktif (anti-hapus paksa)
          </p>
        </div>
      </section>

      <!-- Tab Switcher & Search Bar -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Segmented Tabs -->
        <div class="inline-flex items-center p-1 rounded-full bg-[#f5f4f0] self-start md:self-auto">
          <button
            type="button"
            @click="switchTab('brands')"
            class="px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              activeTab === 'brands'
                ? 'bg-[#212121] text-white'
                : 'text-neutral-500 hover:text-[#212121]'
            "
          >
            Brands ({{ brands.length }})
          </button>
          <button
            type="button"
            @click="switchTab('categories')"
            class="px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              activeTab === 'categories'
                ? 'bg-[#212121] text-white'
                : 'text-neutral-500 hover:text-[#212121]'
            "
          >
            Categories ({{ categories.length }})
          </button>
        </div>

        <!-- Search & Reset -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1 md:max-w-md justify-end">
          <div class="relative flex-1">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              :placeholder="activeTab === 'brands' ? 'Cari nama atau slug brand...' : 'Cari nama atau slug kategori...'"
              class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <button
            type="button"
            :disabled="loading"
            @click="refreshMasterData"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] disabled:opacity-50 text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer shrink-0"
            title="Muat ulang master data dari server"
          >
            <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
            <span>Muat Ulang</span>
          </button>
        </div>
      </section>

      <!-- TAB 1: BRANDS TABLE -->
      <section v-if="activeTab === 'brands'" class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="filteredBrands.length === 0" class="py-16 px-6 text-center space-y-2">
          <p class="text-sm font-bold text-[#212121] uppercase">Brand Tidak Ditemukan</p>
          <p class="text-xs text-neutral-500">Ubah kata kunci pencarian atau tambahkan brand baru.</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Brand</th>
                <th class="py-3.5 px-4">Slug</th>
                <th class="py-3.5 px-4">Deskripsi</th>
                <th class="py-3.5 px-4">Produk Aktif</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr v-for="brand in filteredBrands" :key="brand.id" class="hover:bg-[#f5f4f0]/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#f5f4f0] border border-neutral-200/80 overflow-hidden flex items-center justify-center shrink-0">
                      <img
                        v-if="brand.logo_url"
                        :src="brand.logo_url"
                        :alt="brand.name"
                        class="w-full h-full object-cover"
                      />
                      <span v-else class="text-xs font-bold uppercase text-neutral-500">
                        {{ brand.name.slice(0, 2) }}
                      </span>
                    </div>
                    <div>
                      <p class="font-bold text-[#212121] text-sm">{{ brand.name }}</p>
                      <p class="text-[11px] text-neutral-400">{{ brand.origin || 'Partner Brand' }}</p>
                    </div>
                  </div>
                </td>

                <td class="py-3.5 px-4 font-mono text-[11px] text-neutral-600 whitespace-nowrap">
                  {{ brand.slug }}
                </td>

                <td class="py-3.5 px-4 max-w-[300px]">
                  <p class="text-neutral-600 line-clamp-2 leading-relaxed">
                    {{ brand.description || '-' }}
                  </p>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="
                      (brand.linked_products?.length || 0) > 0
                        ? 'bg-[#212121] text-white'
                        : 'bg-[#f5f4f0] text-neutral-500'
                    "
                  >
                    <ShieldCheck
                      v-if="(brand.linked_products?.length || 0) > 0"
                      class="w-3 h-3"
                    />
                    <span>{{ brand.linked_products?.length || 0 }} Produk</span>
                  </span>
                </td>

                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1">
                    <button
                      type="button"
                      @click="openEditModal('brand', brand)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Edit Brand"
                    >
                      <Pencil class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="requestDelete('brand', brand)"
                      class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                      title="Hapus Brand"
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

      <!-- TAB 2: CATEGORIES TABLE -->
      <section v-else class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="filteredCategories.length === 0" class="py-16 px-6 text-center space-y-2">
          <p class="text-sm font-bold text-[#212121] uppercase">Kategori Tidak Ditemukan</p>
          <p class="text-xs text-neutral-500">Ubah kata kunci pencarian atau tambahkan kategori baru.</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Kategori / Tipe</th>
                <th class="py-3.5 px-4">Slug</th>
                <th class="py-3.5 px-4">Deskripsi</th>
                <th class="py-3.5 px-4">Produk Aktif</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr v-for="category in filteredCategories" :key="category.id" class="hover:bg-[#f5f4f0]/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#f5f4f0] text-[#212121] flex items-center justify-center shrink-0">
                      <Tags class="w-4 h-4" />
                    </div>
                    <p class="font-bold text-[#212121] text-sm">{{ category.name }}</p>
                  </div>
                </td>

                <td class="py-3.5 px-4 font-mono text-[11px] text-neutral-600 whitespace-nowrap">
                  {{ category.slug }}
                </td>

                <td class="py-3.5 px-4 max-w-[340px]">
                  <p class="text-neutral-600 line-clamp-2 leading-relaxed">
                    {{ category.description || '-' }}
                  </p>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="
                      (category.linked_products?.length || 0) > 0
                        ? 'bg-[#212121] text-white'
                        : 'bg-[#f5f4f0] text-neutral-500'
                    "
                  >
                    <ShieldCheck
                      v-if="(category.linked_products?.length || 0) > 0"
                      class="w-3 h-3"
                    />
                    <span>{{ category.linked_products?.length || 0 }} Produk</span>
                  </span>
                </td>

                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1">
                    <button
                      type="button"
                      @click="openEditModal('category', category)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Edit Kategori"
                    >
                      <Pencil class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="requestDelete('category', category)"
                      class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                      title="Hapus Kategori"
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

    <!-- Create / Edit Master Data Modal -->
    <AdminMasterDataModal
      v-model="modalOpen"
      :mode="modalMode"
      :item="editingItem"
      :saving="savingItem"
      :error-message="modalError"
      @save="handleSaveItem"
    />

    <!-- Delete Confirmation & Active-Relation Protection Modal -->
    <Teleport to="body">
      <div
        v-if="deletePrompt"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
        @click.self="deletePrompt = null"
      >
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-neutral-200">
          <!-- Blocked by active products -->
          <template v-if="deletePrompt.linkedProducts.length > 0">
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <Lock class="w-5 h-5" />
              </div>

              <div class="space-y-1">
                <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-amber-700">
                  Relasi Produk Aktif
                </p>
                <h3 class="text-base font-bold text-[#212121] uppercase">
                  {{ deletePrompt.item.name }} Tidak Dapat Dihapus
                </h3>
                <p class="text-xs text-neutral-500 leading-relaxed">
                  {{ deletePrompt.type === 'brand' ? 'Brand' : 'Kategori' }} ini masih digunakan oleh
                  <strong class="text-[#212121]">{{ deletePrompt.linkedProducts.length }} produk aktif</strong>.
                  Arsipkan atau pindahkan produk terkait di menu Products terlebih dahulu.
                </p>
              </div>
            </div>

            <div class="p-3.5 rounded-xl bg-[#f5f4f0] border border-neutral-200/70 space-y-1.5 max-h-40 overflow-y-auto">
              <p class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">
                Produk Terkait:
              </p>
              <ul class="space-y-1 text-xs font-semibold text-[#212121]">
                <li v-for="prodName in deletePrompt.linkedProducts" :key="prodName" class="truncate">
                  &bull; {{ prodName }}
                </li>
              </ul>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-1">
              <button
                type="button"
                @click="deletePrompt = null"
                class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                Mengerti
              </button>
            </div>
          </template>

          <!-- Allowed delete confirmation -->
          <template v-else>
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                <TriangleAlert class="w-5 h-5" />
              </div>

              <div class="space-y-1">
                <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-red-600">
                  Konfirmasi Hapus
                </p>
                <h3 class="text-base font-bold text-[#212121] uppercase">
                  Hapus {{ deletePrompt.item.name }}?
                </h3>
                <p class="text-xs text-neutral-500 leading-relaxed">
                  {{ deletePrompt.type === 'brand' ? 'Brand' : 'Kategori' }} ini tidak memiliki produk aktif terkait sehingga aman untuk dihapus dari master data.
                </p>
              </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-1">
              <button
                type="button"
                @click="deletePrompt = null"
                class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold uppercase tracking-wider text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
              >
                Batal
              </button>
              <button
                type="button"
                :disabled="deletingItem"
                @click="executeDelete"
                class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 disabled:opacity-50 transition-colors cursor-pointer"
              >
                {{ deletingItem ? 'Menghapus...' : 'Ya, Hapus' }}
              </button>
            </div>
          </template>
        </div>
      </div>
    </Teleport>

    <!-- Feedback Toast -->
    <ToastNotification :message="toastText" />
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import AdminMasterDataModal from '../../components/admin/AdminMasterDataModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import {
  Lock,
  Pencil,
  Plus,
  RefreshCw,
  Search,
  ShieldCheck,
  Tags,
  Trash2,
  TriangleAlert,
} from '../../icons';
import api from '../../services/api';

const loading = ref(true);
const savingItem = ref(false);
const deletingItem = ref(false);
const modalError = ref('');

const brands = ref([]);
const categories = ref([]);
const pendingOrdersCount = ref(0);

const activeTab = ref('brands');
const searchQuery = ref('');

const modalOpen = ref(false);
const modalMode = ref('brand');
const editingItem = ref(null);
const deletePrompt = ref(null);

const toastText = ref('');
let toastTimer = null;

async function fetchMasterData() {
  loading.value = true;
  try {
    const [brandsRes, categoriesRes, ordersRes] = await Promise.all([
      api.get('/admin/brands'),
      api.get('/admin/categories'),
      api.get('/admin/orders').catch(() => ({ data: { data: [] } })),
    ]);

    brands.value = Array.isArray(brandsRes.data?.data) ? brandsRes.data.data : [];
    categories.value = Array.isArray(categoriesRes.data?.data) ? categoriesRes.data.data : [];

    const ordersData = Array.isArray(ordersRes.data?.data) ? ordersRes.data.data : [];
    pendingOrdersCount.value = ordersData.filter((o) => o.status === 'processing').length;
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal memuat master data dari server.');
  } finally {
    loading.value = false;
  }
}

const totalLinkedProductsCount = computed(() =>
  brands.value.reduce((sum, b) => sum + (b.products_count || b.linked_products?.length || 0), 0)
);

const protectedRelationsCount = computed(() => {
  const protectedBrands = brands.value.filter(
    (b) => (b.linked_products?.length || 0) > 0
  ).length;
  const protectedCategories = categories.value.filter(
    (c) => (c.linked_products?.length || 0) > 0
  ).length;
  return protectedBrands + protectedCategories;
});

const filteredBrands = computed(() => {
  if (!searchQuery.value) {
    return brands.value;
  }
  const q = searchQuery.value.toLowerCase();
  return brands.value.filter(
    (b) => b.name.toLowerCase().includes(q) || b.slug.toLowerCase().includes(q)
  );
});

const filteredCategories = computed(() => {
  if (!searchQuery.value) {
    return categories.value;
  }
  const q = searchQuery.value.toLowerCase();
  return categories.value.filter(
    (c) => c.name.toLowerCase().includes(q) || c.slug.toLowerCase().includes(q)
  );
});

function switchTab(tab) {
  activeTab.value = tab;
  searchQuery.value = '';
}

function openCreateModal() {
  modalMode.value = activeTab.value === 'brands' ? 'brand' : 'category';
  editingItem.value = null;
  modalError.value = '';
  modalOpen.value = true;
}

function openEditModal(mode, item) {
  modalMode.value = mode;
  editingItem.value = item;
  modalError.value = '';
  modalOpen.value = true;
}

async function handleSaveItem(payload) {
  savingItem.value = true;
  modalError.value = '';

  const isBrand = modalMode.value === 'brand';
  const baseEndpoint = isBrand ? '/admin/brands' : '/admin/categories';

  try {
    if (payload.id) {
      const { data } = await api.put(`${baseEndpoint}/${payload.id}`, payload);
      showToast(data.message || 'Data berhasil diperbarui.');
    } else {
      const { data } = await api.post(baseEndpoint, payload);
      showToast(data.message || 'Data baru berhasil ditambahkan.');
    }

    modalOpen.value = false;
    await fetchMasterData();
  } catch (err) {
    const errors = err.response?.data?.errors;
    const firstFieldError = errors ? Object.values(errors).flat()[0] : null;
    modalError.value =
      firstFieldError || err.response?.data?.message || 'Gagal menyimpan data.';
  } finally {
    savingItem.value = false;
  }
}

function requestDelete(type, item) {
  deletePrompt.value = {
    type,
    item,
    linkedProducts: Array.isArray(item.linked_products) ? item.linked_products : [],
  };
}

async function executeDelete() {
  if (!deletePrompt.value || deletePrompt.value.linkedProducts.length > 0 || deletingItem.value) {
    return;
  }

  deletingItem.value = true;
  const { type, item } = deletePrompt.value;
  const endpoint = type === 'brand' ? `/admin/brands/${item.id}` : `/admin/categories/${item.id}`;

  try {
    const { data } = await api.delete(endpoint);
    if (type === 'brand') {
      brands.value = brands.value.filter((b) => b.id !== item.id);
    } else {
      categories.value = categories.value.filter((c) => c.id !== item.id);
    }
    deletePrompt.value = null;
    showToast(data.message || `"${item.name}" telah dihapus.`);
  } catch (err) {
    const linked = err.response?.data?.linked_products;
    if (Array.isArray(linked) && linked.length > 0) {
      deletePrompt.value.linkedProducts = linked;
    } else {
      deletePrompt.value = null;
      showToast(err.response?.data?.message || 'Gagal menghapus data.');
    }
  } finally {
    deletingItem.value = false;
  }
}

async function refreshMasterData() {
  await fetchMasterData();
  showToast('Master data Brands & Categories berhasil disinkronkan.');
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
  fetchMasterData();
});
</script>
