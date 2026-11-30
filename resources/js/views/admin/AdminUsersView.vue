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
              @click="resetDemoUsers"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#f5f4f0] hover:bg-[#eceae4] text-[11px] font-semibold text-neutral-600 hover:text-[#212121] transition-colors cursor-pointer"
            >
              <RefreshCw class="w-3.5 h-3.5" />
              <span>Reset Demo</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Users Table Card -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div v-if="filteredUsers.length === 0" class="py-16 px-6 text-center space-y-3">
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
              @click="confirmToggleStatus"
              class="px-5 py-2.5 rounded-full text-white text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
              :class="
                statusPrompt.user.status === 'active'
                  ? 'bg-red-600 hover:bg-red-700'
                  : 'bg-emerald-700 hover:bg-emerald-800'
              "
            >
              {{ statusPrompt.user.status === 'active' ? 'Ya, Suspend Akun' : 'Ya, Aktifkan' }}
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
import AdminUserDetailModal from '../../components/admin/AdminUserDetailModal.vue';
import {
  Ban,
  CircleCheck,
  Eye,
  Lock,
  RefreshCw,
  Search,
  ShieldCheck,
} from 'lucide-vue-next';
import { loadOrders } from '../../data/orders';
import { formatRupiah } from '../../utils/formatters';

const STORAGE_KEY = 'stepora_admin_users';

const DEFAULT_USERS = [
  {
    id: 1,
    name: 'Raka Pratama',
    email: 'raka.pratama@stepora.id',
    phone: '0812-3456-7890',
    role: 'user',
    status: 'active',
    city: 'Jakarta Selatan',
    address_summary: 'Jl. Senopati Raya No. 45, Kebayoran Baru, DKI Jakarta',
    joined_label: '12 Okt 2026',
    last_active_label: 'Hari ini, 10:15',
    baseline_orders: 3,
    baseline_spent: 4297000,
    baseline_completed: 2,
    suspend_reason: null,
  },
  {
    id: 2,
    name: 'Nadia Kusuma',
    email: 'nadia.kusuma@gmail.com',
    phone: '0813-8899-1122',
    role: 'user',
    status: 'active',
    city: 'Jakarta Selatan',
    address_summary: 'Jl. Kemang Timur No. 18, Mampang Prapatan, DKI Jakarta',
    joined_label: '19 Okt 2026',
    last_active_label: 'Hari ini, 09:20',
    baseline_orders: 2,
    baseline_spent: 2698000,
    baseline_completed: 2,
    suspend_reason: null,
  },
  {
    id: 3,
    name: 'Dimas Wahyudi',
    email: 'dimas.wahyudi@yahoo.com',
    phone: '0817-4455-9900',
    role: 'user',
    status: 'active',
    city: 'Bandung',
    address_summary: 'Jl. Dago Pakar Barat No. 7, Coblong, Jawa Barat',
    joined_label: '02 Nov 2026',
    last_active_label: 'Kemarin, 16:45',
    baseline_orders: 1,
    baseline_spent: 1899000,
    baseline_completed: 1,
    suspend_reason: null,
  },
  {
    id: 4,
    name: 'Salsa Maharani',
    email: 'salsa.maharani@gmail.com',
    phone: '0821-7766-3311',
    role: 'user',
    status: 'active',
    city: 'Surabaya',
    address_summary: 'Jl. Darmo Permai Selatan No. 22, Dukuh Pakis, Jawa Timur',
    joined_label: '09 Nov 2026',
    last_active_label: '2 hari lalu',
    baseline_orders: 4,
    baseline_spent: 6150000,
    baseline_completed: 4,
    suspend_reason: null,
  },
  {
    id: 5,
    name: 'Bima Aditya',
    email: 'bima.aditya@gmail.com',
    phone: '0856-9911-2233',
    role: 'user',
    status: 'suspended',
    city: 'Tangerang Selatan',
    address_summary: 'Cluster The Zora BSD City Blok C8, Banten',
    joined_label: '14 Nov 2026',
    last_active_label: '24 Nov 2026',
    baseline_orders: 2,
    baseline_spent: 0,
    baseline_completed: 0,
    suspend_reason: 'Terindikasi melakukan checkout berulang tanpa penyelesaian pembayaran.',
  },
  {
    id: 6,
    name: 'Clarissa Putri',
    email: 'clarissa.putri@outlook.com',
    phone: '0811-2233-8899',
    role: 'user',
    status: 'active',
    city: 'Yogyakarta',
    address_summary: 'Jl. Palagan Tentara Pelajar KM 8, Sleman, DIY',
    joined_label: '21 Nov 2026',
    last_active_label: '3 hari lalu',
    baseline_orders: 1,
    baseline_spent: 1599000,
    baseline_completed: 1,
    suspend_reason: null,
  },
  {
    id: 7,
    name: 'Admin Stepora',
    email: 'admin@stepora.id',
    phone: '021-555-0192',
    role: 'admin',
    status: 'active',
    city: 'Jakarta Selatan',
    address_summary: 'Stepora Flagship Office, Kemang Raya No. 88',
    joined_label: '01 Okt 2026',
    last_active_label: 'Online sekarang',
    baseline_orders: 0,
    baseline_spent: 0,
    baseline_completed: 0,
    suspend_reason: null,
  },
];

function loadInitialUsers() {
  try {
    const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
    if (Array.isArray(raw) && raw.length > 0) {
      return raw;
    }
  } catch {
    // fallback to seed users
  }
  const seeded = DEFAULT_USERS.map((u) => ({ ...u }));
  localStorage.setItem(STORAGE_KEY, JSON.stringify(seeded));
  return seeded;
}

const users = ref(loadInitialUsers());
const allOrders = ref(loadOrders());

const pendingOrdersCount = computed(
  () => allOrders.value.filter((o) => o.status === 'processing').length
);

const statusFilter = ref('all');
const roleFilter = ref('all');
const searchQuery = ref('');

const detailModalOpen = ref(false);
const selectedUserId = ref(null);
const statusPrompt = ref(null);
const toastText = ref('');
let toastTimer = null;

function persistUsers() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(users.value));
}

function getLiveOrdersForUser(user) {
  const targetName = String(user?.name || '').trim().toLowerCase();
  if (!targetName || user.role === 'admin') {
    return [];
  }
  return allOrders.value.filter(
    (o) => String(o.address_snapshot?.recipient_name || '').trim().toLowerCase() === targetName
  );
}

function getUserStats(user) {
  const liveOrders = getLiveOrdersForUser(user);
  const validLive = liveOrders.filter((o) => o.status !== 'cancelled');
  const liveSpent = validLive.reduce((sum, o) => sum + (Number(o.total_price) || 0), 0);
  const liveCompleted = liveOrders.filter((o) => o.status === 'completed').length;

  return {
    orderCount: (Number(user.baseline_orders) || 0) + liveOrders.length,
    totalSpent: (Number(user.baseline_spent) || 0) + liveSpent,
    completedCount: (Number(user.baseline_completed) || 0) + liveCompleted,
  };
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
      const matchName = u.name.toLowerCase().includes(q);
      const matchEmail = u.email.toLowerCase().includes(q);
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

function resetDemoUsers() {
  users.value = DEFAULT_USERS.map((u) => ({ ...u }));
  persistUsers();
  showToast('Daftar user dikembalikan ke data demo awal.');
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

function confirmToggleStatus() {
  if (!statusPrompt.value) {
    return;
  }
  const { user, reason } = statusPrompt.value;
  const target = users.value.find((u) => u.id === user.id);
  if (!target || target.role === 'admin') {
    statusPrompt.value = null;
    return;
  }

  if (target.status === 'active') {
    target.status = 'suspended';
    target.suspend_reason = reason || 'Akun disuspend oleh administrator.';
    showToast(`Akun "${target.name}" berhasil disuspend.`);
  } else {
    target.status = 'active';
    target.suspend_reason = null;
    showToast(`Akun "${target.name}" telah diaktifkan kembali.`);
  }

  persistUsers();
  statusPrompt.value = null;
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
