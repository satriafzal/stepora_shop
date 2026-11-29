<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/orders" class="hover:text-[#212121] transition-colors">Orders</router-link>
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
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#212121] uppercase">
          Pengaturan Akun &amp; Alamat
        </h1>
        <p class="text-xs sm:text-sm text-neutral-500 mt-0.5">
          Kelola informasi profil, keamanan password, dan buku alamat pengiriman kamu.
        </p>
      </div>

      <button
        type="button"
        @click="handleLogout"
        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full border border-red-200 bg-red-50/70 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 text-[11px] font-bold tracking-[0.14em] uppercase transition-colors cursor-pointer self-start sm:self-auto"
      >
        <LogOut class="w-3.5 h-3.5" :stroke-width="2" />
        <span>Log Out</span>
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column: Profile Info & Security -->
      <div class="lg:col-span-5 space-y-5">
        <ProfileInfoCard
          :user="authStore.user"
          @save="saveProfile"
        />

        <ProfileSecurityCard
          @save-password="savePassword"
        />
      </div>

      <!-- Right Column: Address Manager -->
      <div class="lg:col-span-7">
        <ProfileAddressManager
          :addresses="addresses"
          @save-address="saveAddress"
          @set-default="setDefaultAddress"
          @delete="deleteAddress"
        />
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
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { LogOut } from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';
import ProfileInfoCard from '../components/profile/ProfileInfoCard.vue';
import ProfileSecurityCard from '../components/profile/ProfileSecurityCard.vue';
import ProfileAddressManager from '../components/profile/ProfileAddressManager.vue';

const router = useRouter();
const authStore = useAuthStore();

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

const toastText = ref('');
let toastTimer = null;

function saveProfile(formData) {
  if (authStore.user) {
    authStore.user.username = formData.username;
    authStore.user.email = formData.email;
    authStore.user.phone = formData.phone;
    localStorage.setItem('stepora_user', JSON.stringify(authStore.user));
  }
  showToast('Profil berhasil diperbarui.');
}

function savePassword({ current, newPassword, confirmPassword }, resetCallback) {
  if (newPassword.length < 8) {
    showToast('Password baru minimal 8 karakter.');
    return;
  }
  if (newPassword !== confirmPassword) {
    showToast('Konfirmasi password baru tidak cocok.');
    return;
  }
  if (resetCallback) {
    resetCallback();
  }
  showToast('Password berhasil diperbarui.');
}

function saveAddress(addrData) {
  if (addrData.id) {
    const idx = addresses.value.findIndex((a) => a.id === addrData.id);
    if (idx !== -1) {
      addresses.value[idx] = {
        ...addresses.value[idx],
        ...addrData,
      };
    }
    showToast('Alamat berhasil diperbarui.');
  } else {
    addresses.value.push({
      id: Date.now(),
      ...addrData,
      is_default: addresses.value.length === 0,
    });
    showToast('Alamat baru berhasil ditambahkan.');
  }
  persistAddresses();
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

function handleLogout() {
  authStore.logout();
  router.push('/');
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
