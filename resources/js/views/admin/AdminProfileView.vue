<template>
  <AdminLayout
    title="Profil Admin"
    subtitle="Kelola informasi akun administrator, keamanan password, dan identitas pengirim toko."
    :pending-orders-count="pendingOrdersCount"
  >
    <template #actions>
      <button
        type="button"
        @click="handleLogout"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-red-200 bg-red-50/70 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 text-[11px] font-bold tracking-[0.12em] uppercase transition-colors cursor-pointer"
      >
        <LogOut class="w-3.5 h-3.5" />
        <span>Log Out</span>
      </button>
    </template>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column (5 Cols): Admin Identity + Store / Warehouse Info -->
      <div class="lg:col-span-5 space-y-6">
        <!-- Admin Identity Card -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-6 shadow-xs space-y-5">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-[#212121] text-white overflow-hidden flex items-center justify-center font-bold text-lg uppercase shrink-0 border border-neutral-200">
              <img
                v-if="adminProfileStore.profile.avatarUrl"
                :src="adminProfileStore.profile.avatarUrl"
                :alt="adminProfileStore.profile.name"
                class="w-full h-full object-cover"
              />
              <span v-else>{{ adminProfileStore.initials }}</span>
            </div>

            <div class="min-w-0 space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-[#212121] truncate">
                  {{ adminProfileStore.profile.name }}
                </h2>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#212121] text-white text-[10px] font-bold uppercase tracking-wider">
                  <ShieldCheck class="w-3 h-3" />
                  <span>{{ adminProfileStore.profile.roleTitle }}</span>
                </span>
              </div>
              <p class="text-xs text-neutral-500 truncate">
                {{ adminProfileStore.profile.email }}
              </p>
              <p class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                <span>Sesi Admin Aktif</span>
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2 pt-1">
            <label class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-[11px] font-bold uppercase tracking-wider text-[#212121] cursor-pointer transition-colors">
              <Upload class="w-3.5 h-3.5" />
              <span>Ganti Foto</span>
              <input type="file" accept="image/*" class="hidden" @change="handleAvatarUpload" />
            </label>

            <button
              v-if="adminProfileStore.profile.avatarUrl"
              type="button"
              @click="removeAvatar"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-red-200 text-red-600 hover:bg-red-50 text-[11px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
            >
              <Trash2 class="w-3.5 h-3.5" />
              <span>Hapus Foto</span>
            </button>
          </div>

          <div class="pt-4 border-t border-neutral-100 grid grid-cols-2 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-[#faf9f6] border border-neutral-100">
              <p class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Username</p>
              <p class="font-mono font-semibold text-[#212121] mt-0.5 truncate">
                @{{ adminProfileStore.profile.username }}
              </p>
            </div>
            <div class="p-3 rounded-xl bg-[#faf9f6] border border-neutral-100">
              <p class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Hak Akses</p>
              <p class="font-semibold text-[#212121] mt-0.5 truncate">
                Full Store Access
              </p>
            </div>
          </div>
        </section>

        <!-- Identitas Toko / Warehouse Card -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-6 shadow-xs space-y-4">
          <div class="border-b border-neutral-100 pb-3">
            <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
              Identitas Toko &amp; Gudang Pengirim
            </h2>
            <p class="text-[11px] text-neutral-500 mt-0.5">
              Dipakai sebagai alamat pengirim pada Invoice dan Label Pengiriman.
            </p>
          </div>

          <form @submit.prevent="saveStoreInfo" class="space-y-3.5">
            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Nama Gudang / Pengirim
              </label>
              <input
                v-model.trim="storeForm.warehouseName"
                type="text"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-semibold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="space-y-1">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Email Support Toko
                </label>
                <input
                  v-model.trim="storeForm.supportEmail"
                  type="email"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>

              <div class="space-y-1">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Telepon Gudang
                </label>
                <input
                  v-model.trim="storeForm.phone"
                  type="text"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Alamat Lengkap Gudang
              </label>
              <textarea
                v-model.trim="storeForm.address"
                rows="2"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              ></textarea>
            </div>

            <button
              type="submit"
              class="w-full py-2.5 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-xs font-bold tracking-widest uppercase transition-colors cursor-pointer"
            >
              Simpan Info Toko
            </button>
          </form>
        </section>
      </div>

      <!-- Right Column (7 Cols): Profile Form + Security Form -->
      <div class="lg:col-span-7 space-y-6">
        <!-- Card 1: Informasi Profil Admin -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-6 shadow-xs space-y-4">
          <div class="border-b border-neutral-100 pb-3">
            <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
              Informasi Profil Admin
            </h2>
            <p class="text-[11px] text-neutral-500 mt-0.5">
              Perubahan langsung diperbarui di sidebar dan topbar dashboard admin.
            </p>
          </div>

          <form @submit.prevent="saveProfile" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="space-y-1">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Nama Lengkap
                </label>
                <input
                  v-model.trim="profileForm.name"
                  type="text"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>

              <div class="space-y-1">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Username
                </label>
                <input
                  v-model.trim="profileForm.username"
                  type="text"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 font-mono text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="space-y-1">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Email Admin
                </label>
                <input
                  v-model.trim="profileForm.email"
                  type="email"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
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
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Jabatan / Role Label
              </label>
              <input
                v-model.trim="profileForm.roleTitle"
                type="text"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="flex justify-end pt-1">
              <button
                type="submit"
                class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                Simpan Perubahan Profil
              </button>
            </div>
          </form>
        </section>

        <!-- Card 2: Ubah Password Admin -->
        <section class="bg-white rounded-2xl border border-neutral-200/80 p-6 shadow-xs space-y-4">
          <div class="flex items-center gap-2.5 border-b border-neutral-100 pb-3">
            <div class="w-8 h-8 rounded-xl bg-[#f5f4f0] text-[#212121] flex items-center justify-center shrink-0">
              <Lock class="w-4 h-4" />
            </div>
            <div>
              <h2 class="text-xs font-bold tracking-[0.14em] uppercase text-[#212121]">
                Keamanan &amp; Ubah Password
              </h2>
              <p class="text-[11px] text-neutral-500 mt-0.5">
                Gunakan minimal 8 karakter untuk menjaga keamanan akses dashboard admin.
              </p>
            </div>
          </div>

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

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
            </div>

            <div class="flex justify-end pt-1">
              <button
                type="submit"
                class="px-6 py-2.5 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-xs font-bold tracking-widest uppercase transition-colors cursor-pointer"
              >
                Perbarui Password
              </button>
            </div>
          </form>
        </section>
      </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <LogoutConfirmModal
      v-model="logoutModalOpen"
      :loading="loggingOut"
      @confirm="confirmLogout"
    />

    <!-- Feedback Toast -->
    <ToastNotification :message="toastText" />
  </AdminLayout>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import AdminLayout from '../../components/admin/AdminLayout.vue';
import LogoutConfirmModal from '../../components/common/LogoutConfirmModal.vue';
import ToastNotification from '../../components/common/ToastNotification.vue';
import { Lock, LogOut, ShieldCheck, Trash2, Upload } from '../../icons';
import { useAuthStore } from '../../stores/auth';
import { useAdminProfileStore } from '../../stores/adminProfile';
import api from '../../services/api';

const router = useRouter();
const authStore = useAuthStore();
const adminProfileStore = useAdminProfileStore();

const pendingOrdersCount = ref(0);

const profileForm = reactive({
  name: adminProfileStore.profile.name,
  username: adminProfileStore.profile.username,
  email: adminProfileStore.profile.email,
  phone: adminProfileStore.profile.phone,
  roleTitle: adminProfileStore.profile.roleTitle,
});

const storeForm = reactive({
  warehouseName: adminProfileStore.storeInfo.warehouseName,
  supportEmail: adminProfileStore.storeInfo.supportEmail,
  phone: adminProfileStore.storeInfo.phone,
  address: adminProfileStore.storeInfo.address,
});

const passwordForm = reactive({
  current: '',
  newPassword: '',
  confirmPassword: '',
});

const toastText = ref('');
let toastTimer = null;

function extractErrorMessage(err, fallback) {
  const firstFieldError = err.response?.data?.errors
    ? Object.values(err.response.data.errors).flat()[0]
    : null;
  return firstFieldError || err.response?.data?.message || fallback;
}

function syncFormsFromStore() {
  profileForm.name = adminProfileStore.profile.name;
  profileForm.username = adminProfileStore.profile.username;
  profileForm.email = adminProfileStore.profile.email;
  profileForm.phone = adminProfileStore.profile.phone;
  profileForm.roleTitle = adminProfileStore.profile.roleTitle;

  storeForm.warehouseName = adminProfileStore.storeInfo.warehouseName;
  storeForm.supportEmail = adminProfileStore.storeInfo.supportEmail;
  storeForm.phone = adminProfileStore.storeInfo.phone;
  storeForm.address = adminProfileStore.storeInfo.address;
}

onMounted(async () => {
  api
    .get('/admin/orders')
    .then(({ data }) => {
      const orders = Array.isArray(data?.data) ? data.data : [];
      pendingOrdersCount.value = orders.filter((o) => o.status === 'processing').length;
    })
    .catch(() => {});

  try {
    await adminProfileStore.fetchFromApi();
    syncFormsFromStore();
  } catch {
    adminProfileStore.syncFromAuthUser(authStore.user);
    syncFormsFromStore();
  }
});

function handleAvatarUpload(event) {
  const file = event.target.files?.[0];
  if (!file) {
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    if (typeof reader.result === 'string') {
      adminProfileStore.setAvatar(reader.result);
      showToast('Foto profil admin berhasil diperbarui.');
    }
  };
  reader.readAsDataURL(file);
  event.target.value = '';
}

function removeAvatar() {
  adminProfileStore.setAvatar('');
  showToast('Foto profil dihapus.');
}

async function saveProfile() {
  try {
    const result = await authStore.updateProfile({
      name: profileForm.name,
      username: profileForm.username,
      email: profileForm.email,
      phone: profileForm.phone,
    });
    adminProfileStore.updateProfile({
      name: result?.user?.name || profileForm.name,
      username: result?.user?.username || profileForm.username,
      email: result?.user?.email || profileForm.email,
      phone: result?.user?.phone || profileForm.phone,
      roleTitle: profileForm.roleTitle,
    });
    showToast(result?.message || 'Profil admin berhasil diperbarui.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal memperbarui profil admin.'));
  }
}

async function saveStoreInfo() {
  try {
    const result = await adminProfileStore.saveStoreInfoToApi({ ...storeForm });
    syncFormsFromStore();
    showToast(result?.message || 'Identitas toko & gudang berhasil disimpan.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal menyimpan identitas toko & gudang.'));
  }
}

async function savePassword() {
  if (passwordForm.newPassword.length < 8) {
    showToast('Password baru minimal 8 karakter.');
    return;
  }
  if (passwordForm.newPassword !== passwordForm.confirmPassword) {
    showToast('Konfirmasi password baru tidak cocok.');
    return;
  }

  try {
    const result = await authStore.updatePassword({
      current_password: passwordForm.current,
      password: passwordForm.newPassword,
      password_confirmation: passwordForm.confirmPassword,
    });
    passwordForm.current = '';
    passwordForm.newPassword = '';
    passwordForm.confirmPassword = '';
    showToast(result?.message || 'Password admin berhasil diperbarui.');
  } catch (err) {
    showToast(extractErrorMessage(err, 'Gagal memperbarui password admin.'));
  }
}

const logoutModalOpen = ref(false);
const loggingOut = ref(false);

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
