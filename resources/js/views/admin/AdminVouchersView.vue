<template>
  <AdminLayout
    title="Manajemen Voucher"
    subtitle="Kelola kode promo diskon, minimal belanja, kuota, dan masa berlaku."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <button
        type="button"
        @click="openCreateModal"
        class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer shadow-xs"
      >
        <Plus class="w-3.5 h-3.5" />
        <span>Tambah Voucher</span>
      </button>
    </template>

    <div class="space-y-6">
      <!-- 4 Compact KPI Cards -->
      <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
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
            Total Voucher
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ vouchers.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Terjadwal: <strong class="text-[#212121]">{{ scheduledCount }}</strong>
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
            Voucher Aktif
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ activeCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Siap dipakai di checkout
          </p>
        </button>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Pemakaian
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ totalUsedCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Dari total kuota <strong class="text-[#212121]">{{ totalQuotaCount }}</strong>
          </p>
        </div>

        <button
          type="button"
          @click="toggleQuickStatus('expired')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'expired'
              ? 'border-red-500 ring-1 ring-red-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-red-600">
            Kedaluwarsa / Habis
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ expiredOrExhaustedCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Klik untuk lihat voucher kedaluwarsa
          </p>
        </button>
      </section>

      <!-- Filter Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-1.5">
          <button
            v-for="tab in statusTabs"
            :key="tab.key"
            type="button"
            @click="statusFilter = tab.key"
            class="px-3.5 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              statusFilter === tab.key
                ? 'bg-[#212121] text-white'
                : 'bg-[#f5f4f0] text-neutral-600 hover:text-[#212121]'
            "
          >
            {{ tab.label }} ({{ tab.count }})
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
          <div class="lg:col-span-6 relative">
            <Search class="w-4 h-4 text-neutral-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              v-model.trim="searchQuery"
              type="text"
              placeholder="Cari kode voucher (cth: STEPORA10)..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="lg:col-span-3">
            <select
              v-model="typeFilter"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Tipe</option>
              <option value="percentage">Persentase (%)</option>
              <option value="fixed">Nominal (Rp)</option>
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
              @click="refreshVouchers"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] disabled:opacity-50 text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer"
            >
              <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
              <span>Muat Ulang</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Vouchers Table Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="loading && vouchers.length === 0" class="py-16 px-6 text-center">
          <p class="text-xs font-bold uppercase tracking-widest text-neutral-400">
            Memuat daftar voucher...
          </p>
        </div>

        <div v-else-if="filteredVouchers.length === 0" class="py-16 px-6 text-center space-y-3">
          <p class="text-sm font-bold text-[#212121] uppercase">Voucher Tidak Ditemukan</p>
          <p class="text-xs text-neutral-500">Ubah filter status, kata kunci, atau buat voucher baru.</p>
          <button
            type="button"
            @click="resetFilters"
            class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
          >
            Tampilkan Semua Voucher
          </button>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">Kode Voucher</th>
                <th class="py-3.5 px-4">Tipe &amp; Nilai Diskon</th>
                <th class="py-3.5 px-4">Min. Belanja</th>
                <th class="py-3.5 px-4">Kuota Pemakaian</th>
                <th class="py-3.5 px-4">Masa Berlaku</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr
                v-for="voucher in filteredVouchers"
                :key="voucher.id"
                class="hover:bg-[#f5f4f0]/60 transition-colors"
                :class="!voucher.is_active ? 'opacity-75' : ''"
              >
                <!-- Kode Voucher + Copy -->
                <td class="py-3.5 px-5 whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-[#f5f4f0] text-[#212121] flex items-center justify-center shrink-0">
                      <TicketPercent class="w-4 h-4" />
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-[#f5f4f0] font-mono font-bold text-xs tracking-wider text-[#212121]">
                      {{ voucher.code }}
                    </span>
                    <button
                      type="button"
                      @click="copyCode(voucher.code)"
                      class="p-1.5 rounded-lg text-neutral-400 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Salin kode voucher"
                    >
                      <Copy class="w-3.5 h-3.5" />
                    </button>
                  </div>
                </td>

                <!-- Tipe & Nilai Diskon -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-bold text-[#212121]">
                    <span v-if="voucher.discount_type === 'percentage'">
                      Diskon {{ voucher.discount_value }}%
                    </span>
                    <span v-else>
                      Potongan {{ formatRupiah(voucher.discount_value) }}
                    </span>
                  </p>
                  <p class="text-[11px] text-neutral-500">
                    <span v-if="voucher.discount_type === 'percentage'">
                      {{ voucher.max_discount ? `Maks. ${formatRupiah(voucher.max_discount)}` : 'Tanpa batas maks.' }}
                    </span>
                    <span v-else>Nominal tetap</span>
                  </p>
                </td>

                <!-- Min Belanja -->
                <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-[#212121]">
                  {{ voucher.min_purchase > 0 ? formatRupiah(voucher.min_purchase) : 'Tanpa Min.' }}
                </td>

                <!-- Kuota -->
                <td class="py-3.5 px-4 whitespace-nowrap min-w-[140px]">
                  <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                      <span class="font-bold text-[#212121]">{{ voucher.used_count }} / {{ voucher.quota }}</span>
                      <span class="text-neutral-400">{{ quotaPercent(voucher) }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-[#f5f4f0] overflow-hidden">
                      <div
                        class="h-full rounded-full transition-all duration-300"
                        :class="voucher.used_count >= voucher.quota ? 'bg-red-500' : 'bg-[#212121]'"
                        :style="{ width: `${quotaPercent(voucher)}%` }"
                      ></div>
                    </div>
                  </div>
                </td>

                <!-- Masa Berlaku -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-medium text-[#212121]">{{ formatDateShort(voucher.start_date) }}</p>
                  <p class="text-[11px] text-neutral-500">s/d {{ formatDateShort(voucher.expired_at) }}</p>
                </td>

                <!-- Status + Toggle -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <span
                      class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                      :class="statusBadgeClass(voucher)"
                    >
                      {{ statusLabel(voucher) }}
                    </span>

                    <button
                      type="button"
                      @click="toggleVoucherActive(voucher)"
                      class="text-[10px] font-bold underline underline-offset-4 text-neutral-500 hover:text-[#212121] cursor-pointer"
                    >
                      {{ voucher.is_active ? 'Matikan' : 'Aktifkan' }}
                    </button>
                  </div>
                </td>

                <!-- Aksi -->
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1">
                    <button
                      type="button"
                      @click="openEditModal(voucher)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Edit Voucher"
                    >
                      <Pencil class="w-4 h-4" />
                    </button>

                    <button
                      type="button"
                      @click="confirmDelete(voucher)"
                      class="p-2 rounded-xl text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                      title="Hapus Voucher"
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

    <!-- Create / Edit Voucher Modal -->
    <AdminVoucherModal
      v-model="modalOpen"
      :voucher="editingVoucher"
      :existing-codes="vouchers.map((v) => v.code)"
      :saving="savingVoucher"
      :error-message="modalError"
      @save="handleSaveVoucher"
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
                Konfirmasi Hapus Voucher
              </p>
              <h3 class="text-base font-bold text-[#212121] uppercase">
                Hapus Kode {{ deleteTarget.code }}?
              </h3>
              <p class="text-xs text-neutral-500 leading-relaxed">
                Kode voucher ini sudah digunakan <strong class="text-[#212121]">{{ deleteTarget.used_count }}</strong> kali dan akan dihapus dari daftar promo aktif.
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
              :disabled="deletingVoucher"
              @click="executeDelete"
              class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 disabled:opacity-50 transition-colors cursor-pointer"
            >
              {{ deletingVoucher ? 'Menghapus...' : 'Ya, Hapus Voucher' }}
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
import AdminVoucherModal from '../../components/admin/AdminVoucherModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import {
  Copy,
  Pencil,
  Plus,
  RefreshCw,
  Search,
  TicketPercent,
  Trash2,
  TriangleAlert,
} from '../../icons';
import { getVoucherStatus } from '../../data/vouchers';
import { formatRupiah } from '../../utils/formatters';
import api from '../../services/api';

const loading = ref(true);
const savingVoucher = ref(false);
const deletingVoucher = ref(false);
const modalError = ref('');

const vouchers = ref([]);
const pendingOrdersCount = ref(0);

const statusFilter = ref('all');
const searchQuery = ref('');
const typeFilter = ref('all');

const modalOpen = ref(false);
const editingVoucher = ref(null);
const deleteTarget = ref(null);
const toastText = ref('');
let toastTimer = null;

async function fetchVouchers() {
  loading.value = true;
  try {
    const [vouchersRes, ordersRes] = await Promise.all([
      api.get('/admin/vouchers'),
      api.get('/admin/orders').catch(() => ({ data: { data: [] } })),
    ]);

    vouchers.value = Array.isArray(vouchersRes.data?.data) ? vouchersRes.data.data : [];
    const ordersData = Array.isArray(ordersRes.data?.data) ? ordersRes.data.data : [];
    pendingOrdersCount.value = ordersData.filter((o) => o.status === 'processing').length;
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal memuat daftar voucher.');
  } finally {
    loading.value = false;
  }
}

function getComputedStatus(voucher) {
  return getVoucherStatus(voucher);
}

function statusLabel(voucher) {
  const map = {
    active: 'Aktif',
    scheduled: 'Terjadwal',
    exhausted: 'Kuota Habis',
    expired: 'Kedaluwarsa',
    inactive: 'Nonaktif',
  };
  return map[getComputedStatus(voucher)] || 'Aktif';
}

function statusBadgeClass(voucher) {
  const map = {
    active: 'bg-emerald-100 text-emerald-800',
    scheduled: 'bg-sky-100 text-sky-800',
    exhausted: 'bg-amber-100 text-amber-900',
    expired: 'bg-red-100 text-red-700',
    inactive: 'bg-neutral-200 text-neutral-700',
  };
  return map[getComputedStatus(voucher)] || 'bg-neutral-100 text-neutral-700';
}

// KPI Computeds
const activeCount = computed(
  () => vouchers.value.filter((v) => getComputedStatus(v) === 'active').length
);
const scheduledCount = computed(
  () => vouchers.value.filter((v) => getComputedStatus(v) === 'scheduled').length
);
const inactiveCount = computed(
  () => vouchers.value.filter((v) => getComputedStatus(v) === 'inactive').length
);
const exhaustedCount = computed(
  () => vouchers.value.filter((v) => getComputedStatus(v) === 'exhausted').length
);
const expiredCount = computed(
  () => vouchers.value.filter((v) => getComputedStatus(v) === 'expired').length
);
const expiredOrExhaustedCount = computed(() => expiredCount.value + exhaustedCount.value);

const totalUsedCount = computed(() =>
  vouchers.value.reduce((sum, v) => sum + (Number(v.used_count) || 0), 0)
);
const totalQuotaCount = computed(() =>
  vouchers.value.reduce((sum, v) => sum + (Number(v.quota) || 0), 0)
);

const statusTabs = computed(() => [
  { key: 'all', label: 'Semua', count: vouchers.value.length },
  { key: 'active', label: 'Aktif', count: activeCount.value },
  { key: 'scheduled', label: 'Terjadwal', count: scheduledCount.value },
  { key: 'inactive', label: 'Nonaktif', count: inactiveCount.value },
  { key: 'exhausted', label: 'Kuota Habis', count: exhaustedCount.value },
  { key: 'expired', label: 'Kedaluwarsa', count: expiredCount.value },
]);

const hasActiveFilters = computed(
  () => statusFilter.value !== 'all' || Boolean(searchQuery.value) || typeFilter.value !== 'all'
);

const filteredVouchers = computed(() =>
  vouchers.value.filter((v) => {
    if (statusFilter.value !== 'all' && getComputedStatus(v) !== statusFilter.value) {
      return false;
    }
    if (typeFilter.value !== 'all' && v.discount_type !== typeFilter.value) {
      return false;
    }
    if (searchQuery.value && !String(v.code || '').toLowerCase().includes(searchQuery.value.toLowerCase())) {
      return false;
    }
    return true;
  })
);

function quotaPercent(voucher) {
  const q = Math.max(1, Number(voucher.quota) || 1);
  return Math.min(100, Math.round(((Number(voucher.used_count) || 0) / q) * 100));
}

function formatDateShort(dateStr) {
  if (!dateStr) {
    return '-';
  }
  const dt = new Date(`${dateStr}T00:00:00`);
  if (Number.isNaN(dt.getTime())) {
    return dateStr;
  }
  return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function toggleQuickStatus(status) {
  statusFilter.value = statusFilter.value === status ? 'all' : status;
}

function resetFilters() {
  statusFilter.value = 'all';
  searchQuery.value = '';
  typeFilter.value = 'all';
}

async function refreshVouchers() {
  await fetchVouchers();
  showToast('Daftar voucher berhasil disinkronkan dari database.');
}

function openCreateModal() {
  editingVoucher.value = null;
  modalError.value = '';
  modalOpen.value = true;
}

function openEditModal(voucher) {
  editingVoucher.value = voucher;
  modalError.value = '';
  modalOpen.value = true;
}

async function handleSaveVoucher(payload) {
  savingVoucher.value = true;
  modalError.value = '';
  try {
    if (payload.id) {
      const { data } = await api.put(`/admin/vouchers/${payload.id}`, payload);
      const updated = data.voucher;
      const idx = vouchers.value.findIndex((v) => v.id === updated.id);
      if (idx !== -1) {
        vouchers.value[idx] = updated;
      }
      showToast(data.message || `Voucher "${updated.code}" berhasil diperbarui.`);
    } else {
      const { data } = await api.post('/admin/vouchers', payload);
      const created = data.voucher;
      vouchers.value.unshift(created);
      showToast(data.message || `Voucher "${created.code}" berhasil dibuat.`);
    }
    modalOpen.value = false;
  } catch (err) {
    const errors = err.response?.data?.errors;
    const firstFieldError = errors ? Object.values(errors).flat()[0] : null;
    modalError.value =
      firstFieldError || err.response?.data?.message || 'Gagal menyimpan voucher.';
  } finally {
    savingVoucher.value = false;
  }
}

async function toggleVoucherActive(voucher) {
  try {
    const { data } = await api.patch(`/admin/vouchers/${voucher.id}/toggle-active`);
    const updated = data.voucher;
    const idx = vouchers.value.findIndex((v) => v.id === voucher.id);
    if (idx !== -1 && updated) {
      vouchers.value[idx] = updated;
    } else {
      voucher.is_active = !voucher.is_active;
    }
    showToast(data.message || 'Status voucher diperbarui.');
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal mengubah status voucher.');
  }
}

function confirmDelete(voucher) {
  deleteTarget.value = voucher;
}

async function executeDelete() {
  if (!deleteTarget.value || deletingVoucher.value) {
    return;
  }
  deletingVoucher.value = true;
  try {
    const targetId = deleteTarget.value.id;
    const deletedCode = deleteTarget.value.code;
    const { data } = await api.delete(`/admin/vouchers/${targetId}`);
    vouchers.value = vouchers.value.filter((v) => v.id !== targetId);
    deleteTarget.value = null;
    showToast(data.message || `Voucher "${deletedCode}" telah dihapus.`);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal menghapus voucher.');
  } finally {
    deletingVoucher.value = false;
  }
}

async function copyCode(code) {
  try {
    await navigator.clipboard.writeText(code);
  } catch {
    // ignore clipboard fallback
  }
  showToast(`Kode "${code}" disalin ke clipboard.`);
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
  fetchVouchers();
});
</script>
