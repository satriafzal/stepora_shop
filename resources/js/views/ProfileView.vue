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

    <!-- Logout Confirmation Modal -->
    <LogoutConfirmModal
      v-model="logoutModalOpen"
      :loading="loggingOut"
      @confirm="confirmLogout"
    />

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
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { LogOut } from '../icons';
import { useAuthStore } from '../stores/auth';
import api from '../services/api';
import ProfileInfoCard from '../components/profile/ProfileInfoCard.vue';
import ProfileSecurityCard from '../components/profile/ProfileSecurityCard.vue';
import ProfileAddressManager from '../components/profile/ProfileAddressManager.vue';
import LogoutConfirmModal from '../components/common/LogoutConfirmModal.vue';

const router = useRouter();
const authStore = useAuthStore();

const addresses = ref([]);
const logoutModalOpen = ref(false);
const loggingOut = ref(false);
const toastText = ref('');
let toastTimer = null;

function extractErrorMessage(err, fallback) {
  const firstFieldError = err.response?.data?.errors
    ? Object.values(err.response.data.errors).flat()[0]
    : null;
  return firstFieldError || err.response?.data?.message || fallback;
}

async function fetchAddresses() {
  try {
    const response = await api.get('/addresses');
    addresses.value = response.data?.addresses || [];
    localStorage.setItem('stepora_addresses', JSON.stringify(addresses.value));
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal memuat buku alamat.'));
  }
}

onMounted(async () => {
  await authStore.fetchUser();
  await fetchAddresses();
});

async function saveProfile(formData) {
  try {
    const result = await authStore.updateProfile({
      name: formData.username,
      username: formData.username,
      email: formData.email,
      phone: formData.phone,
    });
    showToast(result?.message || 'Profil berhasil diperbarui.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal memperbarui profil.'));
  }
}

async function savePassword({ current, newPassword, confirmPassword }, resetCallback) {
  if (newPassword.length < 8) {
    showToast('Password baru minimal 8 karakter.');
    return;
  }
  if (newPassword !== confirmPassword) {
    showToast('Konfirmasi password baru tidak cocok.');
    return;
  }

  try {
    const result = await authStore.updatePassword({
      current_password: current,
      password: newPassword,
      password_confirmation: confirmPassword,
    });
    if (resetCallback) {
      resetCallback();
    }
    showToast(result?.message || 'Password berhasil diperbarui.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal memperbarui password.'));
  }
}

async function saveAddress(addrData) {
  try {
    if (addrData.id) {
      await api.put(`/addresses/${addrData.id}`, addrData);
      showToast('Alamat berhasil diperbarui.');
    } else {
      await api.post('/addresses', addrData);
      showToast('Alamat baru berhasil ditambahkan.');
    }
    await fetchAddresses();
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal menyimpan alamat.'));
  }
}

async function setDefaultAddress(id) {
  try {
    await api.patch(`/addresses/${id}/default`);
    await fetchAddresses();
    showToast('Alamat utama berhasil diubah.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal mengubah alamat utama.'));
  }
}

async function deleteAddress(id) {
  try {
    await api.delete(`/addresses/${id}`);
    await fetchAddresses();
    showToast('Alamat dihapus.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal menghapus alamat.'));
  }
}

function handleLogout() {
  logoutModalOpen.value = true;
}

async function confirmLogout() {
  loggingOut.value = true;
  try {
    await authStore.logout();
    logoutModalOpen.value = false;
    router.replace('/');
  } finally {
    loggingOut.value = false;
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
</script>
