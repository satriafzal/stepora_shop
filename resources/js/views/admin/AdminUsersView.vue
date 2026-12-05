<template>
  <AdminLayout
    title="Manajemen User"
    subtitle="Kelola daftar pembeli terdaftar, total transaksi per user, dan kontrol status akun."
    :pending-orders-count="pendingOrdersCount"
  >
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
            Total User Terdaftar
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ users.length }}
          </p>
          <p class="text-[11px] text-neutral-500">
            {{ customerCount }} Customer &bull; {{ adminCount }} Admin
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
            Akun Aktif
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ activeUsersCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Bebas login &amp; bertransaksi
          </p>
        </button>

        <button
          type="button"
          @click="toggleQuickStatus('suspended')"
          class="bg-white rounded-2xl border p-4 sm:p-5 shadow-xs space-y-1.5 text-left transition-all cursor-pointer"
          :class="
            statusFilter === 'suspended'
              ? 'border-red-500 ring-1 ring-red-400'
              : 'border-neutral-200/80 hover:border-neutral-300'
          "
        >
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-red-600">
            Akun Suspended
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ suspendedUsersCount }}
          </p>
          <p class="text-[11px] text-neutral-500">
            Akses akun dibatasi sementara
          </p>
        </button>

        <div class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-1.5">
          <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
            Total Transaksi User
          </p>
          <p class="text-xl sm:text-2xl font-bold text-[#212121]">
            {{ totalCustomerTransactions }}
          </p>
          <p class="text-[11px] text-neutral-500 truncate">
            Akumulasi: <strong class="text-[#212121]">{{ formatRupiah(totalCustomerSpend) }}</strong>
          </p>
        </div>
      </section>

      <!-- Filter Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-1.5">
          <button
            v-for="tab in statusTabs"
            :key="tab.key"
            type="button"
            @click="statusFilter = tab.key"
            class="px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition-colors cursor-pointer"
            :class="
              statusFilter === tab.key
                ? 'bg-[#212121] text-white'
                : 'bg-[#f5f4f0] text-neutral-500 hover:text-[#212121]'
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
              placeholder="Cari nama user, email, atau nomor telepon..."
              class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="lg:col-span-3">
            <select
              v-model="roleFilter"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
            >
              <option value="all">Semua Role</option>
              <option value="user">Customer</option>
              <option value="admin">Admin</option>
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
              @click="refreshUsers"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] disabled:opacity-50 text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer"
            >
              <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
              <span>Muat Ulang</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Users Table Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="loading && users.length === 0" class="py-16 px-6 text-center">
          <p class="text-xs font-bold uppercase tracking-widest text-neutral-400">
            Memuat daftar user...
          </p>
        </div>

        <div v-else-if="filteredUsers.length === 0" class="py-16 px-6 text-center space-y-3">
          <p class="text-sm font-bold text-[#212121] uppercase">User Tidak Ditemukan</p>
          <p class="text-xs text-neutral-500">Ubah kata kunci pencarian atau filter status di atas.</p>
          <button
            type="button"
            @click="resetFilters"
            class="px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider cursor-pointer"
          >
            Tampilkan Semua User
          </button>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
              <tr>
                <th class="py-3.5 px-5">User &amp; Kontak</th>
                <th class="py-3.5 px-4">Role</th>
                <th class="py-3.5 px-4">Bergabung</th>
                <th class="py-3.5 px-4">Total Transaksi</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
              <tr
                v-for="user in filteredUsers"
                :key="user.id"
                class="hover:bg-[#f5f4f0]/60 transition-colors"
                :class="user.status === 'suspended' ? 'opacity-75' : ''"
              >
                <!-- User & Contact -->
                <td class="py-3.5 px-5 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <div
                      class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs uppercase shrink-0"
                      :class="
                        user.role === 'admin'
                          ? 'bg-[#212121] text-white'
                          : 'bg-[#f5f4f0] text-[#212121]'
                      "
                    >
                      {{ userInitials(user.name) }}
                    </div>
                    <div>
                      <p class="font-bold text-[#212121]">{{ user.name }}</p>
                      <p class="text-[11px] text-neutral-500">
                        {{ user.email }} &bull; {{ user.phone }}
                      </p>
                    </div>
                  </div>
                </td>

                <!-- Role -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="
                      user.role === 'admin'
                        ? 'bg-[#212121] text-white'
                        : 'bg-[#f5f4f0] text-neutral-700'
                    "
                  >
                    <ShieldCheck v-if="user.role === 'admin'" class="w-3 h-3" />
                    <span>{{ user.role === 'admin' ? 'Admin' : 'Customer' }}</span>
                  </span>
                </td>

                <!-- Joined -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-medium text-[#212121]">{{ user.joined_label }}</p>
                  <p class="text-[11px] text-neutral-400">{{ user.city }}</p>
                </td>

                <!-- Total Transaksi -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <template v-if="user.role === 'admin'">
                    <span class="text-[11px] text-neutral-400 italic">Pengelola Toko</span>
                  </template>
                  <template v-else>
                    <p class="font-bold text-[#212121]">
                      {{ getUserStats(user).orderCount }} Transaksi
                    </p>
                    <p class="text-[11px] text-neutral-500">
                      {{ formatRupiah(getUserStats(user).totalSpent) }}
                    </p>
                  </template>
                </td>

                <!-- Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="
                      user.status === 'active'
                        ? 'bg-emerald-100 text-emerald-800'
                        : 'bg-red-100 text-red-700'
                    "
                  >
                    <span
                      class="w-1.5 h-1.5 rounded-full"
                      :class="user.status === 'active' ? 'bg-emerald-600' : 'bg-red-600'"
                    ></span>
                    <span>{{ user.status === 'active' ? 'Aktif' : 'Suspended' }}</span>
                  </span>
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      @click="openDetailModal(user)"
                      class="p-2 rounded-xl text-neutral-500 hover:bg-[#f5f4f0] hover:text-[#212121] transition-colors cursor-pointer"
                      title="Lihat Detail User"
                    >
                      <Eye class="w-4 h-4" />
                    </button>

                    <span
                      v-if="user.role === 'admin'"
                      class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-[#f5f4f0] text-neutral-400 text-[10px] font-bold uppercase"
                      title="Akun Admin Terlindungi"
                    >
                      <Lock class="w-3 h-3" />
                      <span>Terlindungi</span>
                    </span>

                    <button
                      v-else
                      type="button"
                      @click="requestToggleStatus(user)"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
                      :class="
                        user.status === 'active'
                          ? 'border border-red-200 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600'
                          : 'bg-emerald-700 text-white hover:bg-emerald-800'
                      "
                    >
                      <Ban v-if="user.status === 'active'" class="w-3 h-3" />
                      <CircleCheck v-else class="w-3 h-3" />
                      <span>{{ user.status === 'active' ? 'Suspend' : 'Aktifkan' }}</span>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- User Detail & Order History Modal -->
    <AdminUserDetailModal
      v-model="detailModalOpen"
      :user="selectedUser"
      :user-orders="selectedUser ? getLiveOrdersForUser(selectedUser) : []"
      :stats="selectedUser ? getUserStats(selectedUser) : { orderCount: 0, totalSpent: 0, completedCount: 0 }"
      @request-toggle-status="requestToggleStatus"
    />

    <!-- Status Toggle Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="statusPrompt"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
        @click.self="statusPrompt = null"
      >
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-neutral-200">
          <div class="flex items-start gap-3.5">
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
              :class="
                statusPrompt.user.status === 'active'
                  ? 'bg-red-50 text-red-600'
                  : 'bg-emerald-50 text-emerald-700'
              "
            >
              <Ban v-if="statusPrompt.user.status === 'active'" class="w-5 h-5" />
              <CircleCheck v-else class="w-5 h-5" />
            </div>

            <div class="space-y-1">
              <p
                class="text-[10px] font-bold tracking-[0.18em] uppercase"
                :class="statusPrompt.user.status === 'active' ? 'text-red-600' : 'text-emerald-700'"
              >
                {{ statusPrompt.user.status === 'active' ? 'Konfirmasi Suspend' : 'Aktifkan Kembali' }}
              </p>
              <h3 class="text-base font-bold text-[#212121] uppercase">
                {{
                  statusPrompt.user.status === 'active'
                    ? `Suspend ${statusPrompt.user.name}?`
                    : `Aktifkan ${statusPrompt.user.name}?`
                }}
              </h3>
              <p class="text-xs text-neutral-500 leading-relaxed">
                {{
                  statusPrompt.user.status === 'active'
                    ? 'Akun yang disuspend tidak dapat melakukan checkout maupun login ke storefront sampai diaktifkan kembali.'
                    : 'Akun ini akan diaktifkan kembali sehingga dapat login dan bertransaksi normal.'
                }}
              </p>
            </div>
          </div>

          <div v-if="statusPrompt.user.status === 'active'" class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Alasan Suspend (Opsional)
            </label>
            <input
              v-model.trim="statusPrompt.reason"
              type="text"
              placeholder="cth: Terindikasi pesanan fiktif berulang"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <div class="flex items-center justify-end gap-2.5 pt-1">
            <button
              type="button"
              @click="statusPrompt = null"
              class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold uppercase tracking-wider text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="button"
              :disabled="updatingStatus"
              @click="confirmToggleStatus"
              class="px-5 py-2.5 rounded-full text-white text-xs font-bold uppercase tracking-wider disabled:opacity-50 transition-colors cursor-pointer"
              :class="
                statusPrompt.user.status === 'active'
                  ? 'bg-red-600 hover:bg-red-700'
                  : 'bg-emerald-700 hover:bg-emerald-800'
              "
            >
              {{
                updatingStatus
                  ? 'Memproses...'
                  : statusPrompt.user.status === 'active'
                    ? 'Ya, Suspend Akun'
                    : 'Ya, Aktifkan'
              }}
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
import AdminUserDetailModal from '../../components/admin/AdminUserDetailModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import {
  Ban,
  CircleCheck,
  Eye,
  Lock,
  RefreshCw,
  Search,
  ShieldCheck,
} from '../../icons';
import { formatRupiah } from '../../utils/formatters';
import api from '../../services/api';

const loading = ref(true);
const updatingStatus = ref(false);

const users = ref([]);
const pendingOrdersCount = ref(0);

const statusFilter = ref('all');
const roleFilter = ref('all');
const searchQuery = ref('');

const detailModalOpen = ref(false);
const selectedUserId = ref(null);
const statusPrompt = ref(null);
const toastText = ref('');
let toastTimer = null;

async function fetchUsers() {
  loading.value = true;
  try {
    const { data } = await api.get('/admin/users');
    users.value = Array.isArray(data.data) ? data.data : [];
    pendingOrdersCount.value = Number(data.pending_orders_count || 0);
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal memuat daftar user.');
  } finally {
    loading.value = false;
  }
}

function getLiveOrdersForUser(user) {
  return Array.isArray(user?.orders) ? user.orders : [];
}

function getUserStats(user) {
  return (
    user?.stats || {
      orderCount: 0,
      totalSpent: 0,
      completedCount: 0,
    }
  );
}

const selectedUser = computed(
  () => users.value.find((u) => u.id === selectedUserId.value) || null
);

// KPI Metrics
const customerCount = computed(() => users.value.filter((u) => u.role === 'user').length);
const adminCount = computed(() => users.value.filter((u) => u.role === 'admin').length);
const activeUsersCount = computed(() => users.value.filter((u) => u.status === 'active').length);
const suspendedUsersCount = computed(
  () => users.value.filter((u) => u.status === 'suspended').length
);

const totalCustomerTransactions = computed(() =>
  users.value
    .filter((u) => u.role === 'user')
    .reduce((sum, u) => sum + getUserStats(u).orderCount, 0)
);
const totalCustomerSpend = computed(() =>
  users.value
    .filter((u) => u.role === 'user')
    .reduce((sum, u) => sum + getUserStats(u).totalSpent, 0)
);

const statusTabs = computed(() => [
  { key: 'all', label: 'Semua', count: users.value.length },
  { key: 'active', label: 'Aktif', count: activeUsersCount.value },
  { key: 'suspended', label: 'Suspended', count: suspendedUsersCount.value },
]);

const hasActiveFilters = computed(
  () => statusFilter.value !== 'all' || roleFilter.value !== 'all' || Boolean(searchQuery.value)
);

const filteredUsers = computed(() =>
  users.value.filter((u) => {
    if (statusFilter.value !== 'all' && u.status !== statusFilter.value) {
      return false;
    }
    if (roleFilter.value !== 'all' && u.role !== roleFilter.value) {
      return false;
    }
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase();
      const matchName = String(u.name || '').toLowerCase().includes(q);
      const matchEmail = String(u.email || '').toLowerCase().includes(q);
      const matchPhone = String(u.phone || '').toLowerCase().includes(q);
      if (!matchName && !matchEmail && !matchPhone) {
        return false;
      }
    }
    return true;
  })
);

function userInitials(name) {
  return String(name || 'US')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((p) => p[0])
    .join('')
    .toUpperCase();
}

function toggleQuickStatus(status) {
  statusFilter.value = statusFilter.value === status ? 'all' : status;
}

function resetFilters() {
  statusFilter.value = 'all';
  roleFilter.value = 'all';
  searchQuery.value = '';
}

async function refreshUsers() {
  await fetchUsers();
  showToast('Daftar user berhasil disinkronkan dari database.');
}

function openDetailModal(user) {
  selectedUserId.value = user.id;
  detailModalOpen.value = true;
}

function requestToggleStatus(user) {
  if (user.role === 'admin') {
    return;
  }
  statusPrompt.value = {
    user,
    reason: '',
  };
}

async function confirmToggleStatus() {
  if (!statusPrompt.value || updatingStatus.value) {
    return;
  }
  const { user, reason } = statusPrompt.value;
  if (!user || user.role === 'admin') {
    statusPrompt.value = null;
    return;
  }

  updatingStatus.value = true;
  try {
    const { data } = await api.patch(`/admin/users/${user.id}/toggle-status`, {
      reason: reason || null,
    });
    const updated = data.user;
    const idx = users.value.findIndex((u) => u.id === user.id);
    if (idx !== -1 && updated) {
      users.value[idx] = updated;
    }
    statusPrompt.value = null;
    showToast(data.message || 'Status akun berhasil diperbarui.');
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal mengubah status akun.');
  } finally {
    updatingStatus.value = false;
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
  fetchUsers();
});
</script>
