<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/" class="hover:text-[#212121] transition-colors">Home</router-link>
        <span>/</span>
        <span class="text-[#212121] font-medium">My Profile &amp; Address Book</span>
      </div>

      <router-link
        to="/orders"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <span>Lihat Riwayat Pesanan &rarr;</span>
      </router-link>
    </div>

    <!-- Header -->
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#212121] uppercase">
        Pengaturan Akun &amp; Alamat
      </h1>
      <p class="text-xs sm:text-sm text-neutral-500 mt-0.5">
        Kelola informasi profil, keamanan password, dan buku alamat pengiriman kamu.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column (5 Cols): Profile Information & Change Password (PRD 3.1) -->
      <div class="lg:col-span-5 space-y-5">
        <!-- 1. Informasi Profil -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
          <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
            Informasi Profil
          </h2>

          <form @submit.prevent="saveProfile" class="space-y-3.5">
            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Username / Nama Lengkap
              </label>
              <input
                v-model.trim="profileForm.username"
                type="text"
                required
                placeholder="Masukkan nama atau username"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Email
              </label>
              <input
                v-model.trim="profileForm.email"
                type="email"
                required
                placeholder="Masukkan alamat email"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Nomor Telepon
              </label>
              <input
                v-model.trim="profileForm.phone"
                type="text"
                required
                placeholder="Masukkan nomor telepon aktif"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <button
              type="submit"
              class="w-full py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
            >
              Simpan Perubahan Profil
            </button>
          </form>
        </section>

        <!-- 2. Ubah Password -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
          <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
            Ubah Password
          </h2>

          <form @submit.prevent="savePassword" class="space-y-3.5">
            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Password Saat Ini
              </label>
              <input
                v-model="passwordForm.current"
                type="password"
                required
                placeholder="Masukkan password saat ini"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Password Baru
              </label>
              <input
                v-model="passwordForm.newPassword"
                type="password"
                required
                placeholder="Minimal 8 karakter"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Konfirmasi Password Baru
              </label>
              <input
                v-model="passwordForm.confirmPassword"
                type="password"
                required
                placeholder="Ulangi password baru"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <button
              type="submit"
              class="w-full py-2.5 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-xs font-bold tracking-widest uppercase transition-colors cursor-pointer"
            >
              Perbarui Password
            </button>
          </form>
        </section>
      </div>

      <!-- Right Column (7 Cols): Buku Alamat Pengiriman (PRD 3.1: Add, Edit, Delete, Set Default) -->
      <div class="lg:col-span-7 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-5 shadow-sm">
        <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
          <div>
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
              Buku Alamat Pengiriman
            </h2>
            <p class="text-xs text-neutral-500 mt-0.5">
              Tandai satu alamat sebagai Alamat Utama untuk proses checkout otomatis.
            </p>
          </div>

          <button
            type="button"
            @click="openAddressForm()"
            class="px-4 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-wider uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
          >
            + Tambah Alamat
          </button>
        </div>

        <!-- Inline Add / Edit Address Form -->
        <form
          v-if="addressFormOpen"
          @submit.prevent="saveAddress"
          class="p-4 rounded-2xl bg-[#f5f4f0] space-y-3"
        >
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">
              {{ editingAddressId ? 'Edit Alamat' : 'Tambah Alamat Baru' }}
            </span>
            <button
              type="button"
              @click="addressFormOpen = false"
              class="text-xs text-neutral-500 hover:text-[#212121] cursor-pointer"
            >
              Batal
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input
              v-model.trim="addressForm.label"
              type="text"
              required
              placeholder="Label alamat (cth: Rumah / Kantor / Kos)"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
            <input
              v-model.trim="addressForm.recipient_name"
              type="text"
              required
              placeholder="Nama lengkap penerima"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input
              v-model.trim="addressForm.phone"
              type="text"
              required
              placeholder="Nomor telepon penerima"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
            <input
              v-model.trim="addressForm.city"
              type="text"
              required
              placeholder="Kota / Kabupaten"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input
              v-model.trim="addressForm.province"
              type="text"
              required
              placeholder="Provinsi"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
            <input
              v-model.trim="addressForm.postal_code"
              type="text"
              required
              placeholder="Kode Pos"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
            />
          </div>

          <input
            v-model.trim="addressForm.address_line"
            type="text"
            required
            placeholder="Detail nama jalan, nomor rumah, RT/RW, patokan"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
          />

          <div class="flex justify-end pt-1">
            <button
              type="submit"
              class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 cursor-pointer"
            >
              Simpan Alamat
            </button>
          </div>
        </form>

        <!-- Saved Addresses Cards -->
        <div class="space-y-3">
          <div
            v-for="addr in addresses"
            :key="addr.id"
            class="p-4 sm:p-5 rounded-2xl border text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all"
            :class="
              addr.is_default
                ? 'border-[#212121] bg-[#f8f7f4]'
                : 'border-neutral-200'
            "
          >
            <div class="space-y-1">
              <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-white border border-neutral-200 text-[10px] font-bold uppercase text-[#212121]">
                  {{ addr.label }}
                </span>
                <span
                  v-if="addr.is_default"
                  class="px-2.5 py-0.5 rounded-full bg-[#212121] text-white text-[10px] font-bold uppercase"
                >
                  Alamat Utama
                </span>
              </div>

              <p class="font-bold text-[#212121] pt-1">
                {{ addr.recipient_name }} &bull; <span class="font-normal text-neutral-500">{{ addr.phone }}</span>
              </p>
              <p class="text-neutral-600 leading-relaxed">
                {{ addr.address_line }}, {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}
              </p>
            </div>

            <!-- Address Actions -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
              <button
                v-if="!addr.is_default"
                type="button"
                @click="setDefaultAddress(addr.id)"
                class="px-3 py-1.5 rounded-full border border-neutral-300 hover:border-[#212121] text-[11px] font-semibold text-[#212121] transition-colors cursor-pointer"
              >
                Set Utama
              </button>
              <button
                type="button"
                @click="openAddressForm(addr)"
                class="px-3 py-1.5 rounded-full bg-[#f5f4f0] hover:bg-neutral-200 text-[11px] font-semibold text-[#212121] transition-colors cursor-pointer"
              >
                Edit
              </button>
              <button
                v-if="addresses.length > 1"
                type="button"
                @click="deleteAddress(addr.id)"
                class="p-1.5 rounded-full text-neutral-400 hover:text-red-600 transition-colors cursor-pointer"
                title="Hapus alamat"
              >
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Simple Toast Notification -->
    <div
      v-if="toastText"
      class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium"
    >
      {{ toastText }}
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Trash2 } from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();

const profileForm = reactive({
  username: authStore.user?.username || 'Raka Pratama',
  email: authStore.user?.email || 'raka.pratama@stepora.id',
  phone: authStore.user?.phone || '0812-3456-7890',
});

const passwordForm = reactive({
  current: '',
  newPassword: '',
  confirmPassword: '',
});

const addresses = ref(
  JSON.parse(localStorage.getItem('stepora_addresses') || 'null') || [
    {
      id: 1,
      label: 'Rumah',
      recipient_name: 'Raka Pratama',
      phone: '0812-3456-7890',
      address_line: 'Jl. Senopati Raya No. 45, Kebayoran Baru',
      city: 'Jakarta Selatan',
      province: 'DKI Jakarta',
      postal_code: '12190',
      is_default: true,
    },
    {
      id: 2,
      label: 'Kantor',
      recipient_name: 'Raka Pratama',
      phone: '0812-3456-7890',
      address_line: 'Menara Sudirman Lt. 12, Jl. Jend. Sudirman Kav. 60',
      city: 'Jakarta Selatan',
      province: 'DKI Jakarta',
      postal_code: '12190',
      is_default: false,
    },
  ]
);

const addressFormOpen = ref(false);
const editingAddressId = ref(null);
const addressForm = reactive({
  label: '',
  recipient_name: '',
  phone: '',
  address_line: '',
  city: '',
  province: '',
  postal_code: '',
});

const toastText = ref('');
let toastTimer = null;

function saveProfile() {
  if (authStore.user) {
    authStore.user.username = profileForm.username;
    authStore.user.email = profileForm.email;
    authStore.user.phone = profileForm.phone;
    localStorage.setItem('stepora_user', JSON.stringify(authStore.user));
  }
  showToast('Profil berhasil diperbarui.');
}

function savePassword() {
  if (passwordForm.newPassword.length < 8) {
    showToast('Password baru minimal 8 karakter.');
    return;
  }
  if (passwordForm.newPassword !== passwordForm.confirmPassword) {
    showToast('Konfirmasi password baru tidak cocok.');
    return;
  }
  passwordForm.current = '';
  passwordForm.newPassword = '';
  passwordForm.confirmPassword = '';
  showToast('Password berhasil diperbarui.');
}

function openAddressForm(addr = null) {
  if (addr) {
    editingAddressId.value = addr.id;
    addressForm.label = addr.label;
    addressForm.recipient_name = addr.recipient_name;
    addressForm.phone = addr.phone;
    addressForm.address_line = addr.address_line;
    addressForm.city = addr.city;
    addressForm.province = addr.province;
    addressForm.postal_code = addr.postal_code;
  } else {
    editingAddressId.value = null;
    addressForm.label = '';
    addressForm.recipient_name = '';
    addressForm.phone = '';
    addressForm.address_line = '';
    addressForm.city = '';
    addressForm.province = '';
    addressForm.postal_code = '';
  }
  addressFormOpen.value = true;
}

function saveAddress() {
  if (editingAddressId.value) {
    const idx = addresses.value.findIndex((a) => a.id === editingAddressId.value);
    if (idx !== -1) {
      addresses.value[idx] = {
        ...addresses.value[idx],
        ...addressForm,
      };
    }
    showToast('Alamat berhasil diperbarui.');
  } else {
    addresses.value.push({
      id: Date.now(),
      ...addressForm,
      is_default: addresses.value.length === 0,
    });
    showToast('Alamat baru berhasil ditambahkan.');
  }
  persistAddresses();
  addressFormOpen.value = false;
}

function setDefaultAddress(id) {
  addresses.value.forEach((a) => {
    a.is_default = a.id === id;
  });
  addresses.value.sort((a, b) => Number(b.is_default) - Number(a.is_default));
  persistAddresses();
  showToast('Alamat utama berhasil diubah.');
}

function deleteAddress(id) {
  const target = addresses.value.find((a) => a.id === id);
  addresses.value = addresses.value.filter((a) => a.id !== id);
  if (target?.is_default && addresses.value.length > 0) {
    addresses.value[0].is_default = true;
  }
  persistAddresses();
  showToast('Alamat dihapus.');
}

function persistAddresses() {
  localStorage.setItem('stepora_addresses', JSON.stringify(addresses.value));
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
