<template>
  <section class="max-w-[1200px] mx-auto px-3 sm:px-6 py-6 sm:py-10">
    <!-- Top Back to Home Action -->
    <div class="mb-5 flex justify-end">
      <motion.div
        class="inline-block"
        :while-hover="{ x: -3 }"
        :while-press="{ scale: 0.97 }"
      >
        <router-link
          to="/"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-black/[0.06] shadow-xs text-[11px] font-bold tracking-[0.14em] uppercase text-[#212121] hover:bg-[#212121] hover:text-white transition-colors"
        >
          <span>&larr;</span>
          <span>Back to Home</span>
        </router-link>
      </motion.div>
    </div>

    <motion.div
      :initial="{ opacity: 0, y: 20 }"
      :animate="{ opacity: 1, y: 0 }"
      :transition="{ duration: 0.55, ease: [0.22, 1, 0.36, 1] }"
      class="bg-white rounded-2xl overflow-hidden border border-black/[0.05] shadow-[0_12px_40px_rgba(0,0,0,0.04)] grid grid-cols-1 lg:grid-cols-12 min-h-[600px]"
    >
      <!-- Left Editorial Sneaker Visual Panel -->
      <div class="hidden lg:flex lg:col-span-5 relative overflow-hidden bg-[#2b2927] text-white p-10 flex-col justify-between">
        <img
          src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1000&q=85"
          alt="Stepora account recovery"
          class="absolute inset-0 w-full h-full object-cover object-center scale-105 select-none"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/25 pointer-events-none"></div>

        <!-- Top Wordmark -->
        <div class="relative z-10 flex items-center justify-between">
          <span class="font-serif italic text-3xl leading-none tracking-tight text-white select-none">
            stepora
          </span>
          <span class="inline-block px-3.5 py-1 rounded-full border border-white/40 bg-black/20 backdrop-blur-xs text-[10px] font-semibold tracking-[0.18em] uppercase">
            ACCOUNT RECOVERY
          </span>
        </div>

        <!-- Bottom Editorial Copy -->
        <div class="relative z-10 space-y-3">
          <WordReveal
            tag="p"
            text="PASSWORD RECOVERY"
            :immediate="true"
            :delay="0.15"
            wrapper-class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/80"
          />
          <WordReveal
            tag="h2"
            :text="'Reset Securely.\nBack on Track.'"
            :immediate="true"
            :delay="0.25"
            :stagger="0.08"
            wrapper-class="font-serif text-4xl leading-[1.08] text-white"
          />
          <p class="text-xs text-white/80 leading-relaxed max-w-xs pt-1">
            Masukkan email akun Stepora kamu untuk menerima kode verifikasi 6 digit dan buat password baru dengan aman.
          </p>
        </div>
      </div>

      <!-- Right Recovery Form Panel -->
      <div class="lg:col-span-7 p-6 sm:p-10 md:p-14 flex flex-col justify-center">
        <div class="max-w-md w-full mx-auto space-y-6">
          <!-- Step Indicator -->
          <div class="flex items-center gap-2 text-[10px] font-bold tracking-[0.16em] uppercase">
            <span
              class="px-2.5 py-1 rounded-full"
              :class="step === 1 ? 'bg-[#212121] text-white' : 'bg-emerald-50 text-emerald-700'"
            >
              1. Verifikasi Email
            </span>
            <span class="text-neutral-300">&rarr;</span>
            <span
              class="px-2.5 py-1 rounded-full"
              :class="step === 2 ? 'bg-[#212121] text-white' : 'bg-[#f5f4f0] text-neutral-400'"
            >
              2. Buat Password Baru
            </span>
          </div>

          <!-- Heading -->
          <div class="space-y-2">
            <WordReveal
              tag="h1"
              :text="step === 1 ? 'Forgot Your Password?' : 'Create New Password'"
              :immediate="true"
              :stagger="0.06"
              wrapper-class="font-serif text-3xl sm:text-4xl text-[#212121] leading-tight"
            />
            <p class="text-xs sm:text-sm text-neutral-500 leading-relaxed">
              <template v-if="step === 1">
                Masukkan alamat email yang terdaftar di Stepora. Kami akan mengirimkan kode reset 6 digit ke email tersebut.
              </template>
              <template v-else>
                Masukkan kode verifikasi 6 digit untuk <strong class="text-[#212121]">{{ form.email }}</strong> beserta password baru kamu.
              </template>
            </p>
          </div>

          <!-- Error Alert -->
          <AnimatePresence>
            <motion.div
              v-if="serverError"
              :initial="{ opacity: 0, y: -8 }"
              :animate="{ opacity: 1, y: 0 }"
              :exit="{ opacity: 0, y: -8 }"
              class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700"
            >
              {{ serverError }}
            </motion.div>
          </AnimatePresence>

          <!-- Info Alert -->
          <AnimatePresence>
            <motion.div
              v-if="infoMessage"
              :initial="{ opacity: 0, y: -8 }"
              :animate="{ opacity: 1, y: 0 }"
              :exit="{ opacity: 0, y: -8 }"
              class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-2"
            >
              <p>{{ infoMessage }}</p>
              <div
                v-if="devResetCode"
                class="flex items-center justify-between gap-2 pt-2 border-t border-emerald-200/80"
              >
                <span class="text-[11px] text-emerald-900">
                  Kode Reset (Dev Preview):
                  <strong class="font-mono text-sm tracking-[0.2em] ml-1">{{ devResetCode }}</strong>
                </span>
                <button
                  type="button"
                  @click="form.code = devResetCode"
                  class="px-2.5 py-1 rounded-full bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider hover:bg-emerald-800 transition-colors cursor-pointer shrink-0"
                >
                  Pakai Kode
                </button>
              </div>
            </motion.div>
          </AnimatePresence>

          <!-- STEP 1: Request Reset Code -->
          <form v-if="step === 1" @submit.prevent="handleRequestCode" novalidate class="space-y-5">
            <div class="space-y-1.5">
              <label for="forgot-email" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                Email Terdaftar
              </label>
              <input
                id="forgot-email"
                v-model.trim="form.email"
                type="email"
                autocomplete="email"
                placeholder="Enter your registered email"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.email ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.email = ''"
              />
              <p v-if="errors.email" class="text-xs text-red-600 pt-0.5">{{ errors.email }}</p>
            </div>

            <div class="pt-1">
              <motion.button
                type="submit"
                :disabled="loading"
                :while-hover="{ y: -1.5, scale: 1.005 }"
                :while-press="{ scale: 0.985 }"
                class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-[0.16em] uppercase hover:bg-neutral-800 disabled:opacity-60 transition-colors flex items-center justify-center shadow-sm cursor-pointer"
              >
                {{ loading ? 'Mengirim Kode...' : 'Kirim Kode Reset' }}
              </motion.button>
            </div>
          </form>

          <!-- STEP 2: Verify Code & Set New Password -->
          <form v-else @submit.prevent="handleResetPassword" novalidate class="space-y-4">
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="reset-code" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                  Kode Verifikasi (6 Digit)
                </label>
                <button
                  type="button"
                  :disabled="loading"
                  @click="handleRequestCode"
                  class="text-[11px] font-semibold text-neutral-500 hover:text-[#212121] underline underline-offset-2 cursor-pointer"
                >
                  Kirim ulang kode
                </button>
              </div>
              <input
                id="reset-code"
                v-model.trim="form.code"
                type="text"
                inputmode="numeric"
                maxlength="6"
                placeholder="Contoh: 482910"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border font-mono tracking-[0.25em] text-sm text-[#212121] placeholder:tracking-normal placeholder:font-sans placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.code ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.code = ''"
              />
              <p v-if="errors.code" class="text-xs text-red-600 pt-0.5">{{ errors.code }}</p>
            </div>

            <!-- New Password -->
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="reset-password" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                  Password Baru
                </label>
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="text-[11px] font-semibold tracking-wider uppercase text-neutral-500 hover:text-[#212121] transition-colors cursor-pointer"
                >
                  {{ showPassword ? 'Hide' : 'Show' }}
                </button>
              </div>
              <input
                id="reset-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.password ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.password = ''"
              />

              <!-- Password Strength Meter -->
              <div v-if="form.password.length > 0" class="pt-1 space-y-2">
                <div class="grid grid-cols-4 gap-1.5">
                  <div
                    v-for="bar in 4"
                    :key="bar"
                    class="h-1.5 rounded-full transition-colors duration-300"
                    :class="bar <= passwordStrength.score ? passwordStrength.color : 'bg-neutral-200'"
                  ></div>
                </div>
                <p class="text-[11px] text-neutral-500">
                  Kekuatan password:
                  <span class="font-semibold" :class="passwordStrength.textColor">
                    {{ passwordStrength.label }}
                  </span>
                </p>
                <div class="flex flex-wrap gap-1.5">
                  <span
                    v-for="rule in passwordRules"
                    :key="rule.label"
                    class="px-2 py-0.5 rounded-full text-[10px] font-semibold transition-colors"
                    :class="
                      rule.passed
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                        : 'bg-[#f5f4f0] text-neutral-400 border border-transparent'
                    "
                  >
                    {{ rule.passed ? '✓' : '•' }} {{ rule.label }}
                  </span>
                </div>
              </div>

              <p v-if="errors.password" class="text-xs text-red-600 pt-0.5">{{ errors.password }}</p>
            </div>

            <!-- Confirm New Password -->
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="reset-confirm-password" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                  Konfirmasi Password Baru
                </label>
                <button
                  type="button"
                  @click="showConfirmPassword = !showConfirmPassword"
                  class="text-[11px] font-semibold tracking-wider uppercase text-neutral-500 hover:text-[#212121] transition-colors cursor-pointer"
                >
                  {{ showConfirmPassword ? 'Hide' : 'Show' }}
                </button>
              </div>
              <input
                id="reset-confirm-password"
                v-model="form.confirmPassword"
                :type="showConfirmPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.confirmPassword ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.confirmPassword = ''"
              />
              <p v-if="errors.confirmPassword" class="text-xs text-red-600 pt-0.5">{{ errors.confirmPassword }}</p>
            </div>

            <div class="pt-1 space-y-2.5">
              <motion.button
                type="submit"
                :disabled="loading"
                :while-hover="{ y: -1.5, scale: 1.005 }"
                :while-press="{ scale: 0.985 }"
                class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-[0.16em] uppercase hover:bg-neutral-800 disabled:opacity-60 transition-colors flex items-center justify-center shadow-sm cursor-pointer"
              >
                {{ loading ? 'Menyimpan Password...' : 'Simpan Password Baru' }}
              </motion.button>

              <button
                type="button"
                @click="backToStepOne"
                class="w-full py-2 text-xs font-semibold text-neutral-500 hover:text-[#212121] transition-colors cursor-pointer"
              >
                Ganti alamat email
              </button>
            </div>
          </form>

          <!-- Back to Login -->
          <div class="pt-2 border-t border-neutral-100 text-center">
            <p class="text-xs text-neutral-500">
              Sudah ingat password kamu?
              <router-link
                to="/login"
                class="font-semibold text-[#212121] underline underline-offset-4 hover:opacity-75 transition-opacity ml-0.5"
              >
                Kembali ke Sign In
              </router-link>
            </p>
          </div>
        </div>
      </div>
    </motion.div>
  </section>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import WordReveal from '../components/animations/WordReveal.vue';
import api from '../services/api';

const router = useRouter();

const step = ref(1);
const loading = ref(false);
const serverError = ref('');
const infoMessage = ref('');
const devResetCode = ref('');
const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = reactive({
  email: '',
  code: '',
  password: '',
  confirmPassword: '',
});

const errors = reactive({
  email: '',
  code: '',
  password: '',
  confirmPassword: '',
});

const passwordRules = computed(() => {
  const val = form.password;
  return [
    { label: 'Min. 8 karakter', passed: val.length >= 8 },
    { label: 'Huruf besar & kecil', passed: /[A-Z]/.test(val) && /[a-z]/.test(val) },
    { label: 'Angka', passed: /\d/.test(val) },
    { label: 'Simbol (!@#)', passed: /[^A-Za-z0-9]/.test(val) },
  ];
});

const passwordStrength = computed(() => {
  const val = form.password;
  if (!val) {
    return { score: 0, label: '', color: 'bg-neutral-200', textColor: 'text-neutral-500' };
  }

  if (val.length < 8) {
    return {
      score: 1,
      label: val.length < 6 ? 'Terlalu pendek' : 'Lemah',
      color: 'bg-red-400',
      textColor: 'text-red-600',
    };
  }

  let points = 1;
  if (val.length >= 12) points += 1;
  if (/[A-Za-z]/.test(val) && /\d/.test(val)) points += 1;
  if (/[A-Z]/.test(val) && /[a-z]/.test(val)) points += 1;
  if (/[^A-Za-z0-9]/.test(val)) points += 1;

  const score = Math.min(4, points);
  const map = {
    1: { label: 'Lemah', color: 'bg-red-400', textColor: 'text-red-600' },
    2: { label: 'Cukup', color: 'bg-amber-400', textColor: 'text-amber-700' },
    3: { label: 'Kuat', color: 'bg-emerald-500', textColor: 'text-emerald-700' },
    4: { label: 'Sangat Kuat', color: 'bg-emerald-600', textColor: 'text-emerald-700' },
  };

  return { score, ...(map[score] || map[1]) };
});

async function handleRequestCode() {
  errors.email = '';
  serverError.value = '';

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!form.email) {
    errors.email = 'Email wajib diisi.';
    return;
  }
  if (!emailPattern.test(form.email)) {
    errors.email = 'Format email tidak valid.';
    return;
  }

  loading.value = true;
  try {
    const response = await api.post('/auth/forgot-password', {
      email: form.email,
    });
    infoMessage.value = response.data?.message || 'Kode verifikasi telah dikirim ke email kamu.';
    devResetCode.value = response.data?.dev_reset_code || '';
    step.value = 2;
  } catch (err) {
    const fieldErrors = err.response?.data?.errors;
    if (fieldErrors?.email?.[0]) {
      errors.email = fieldErrors.email[0];
    }
    serverError.value =
      fieldErrors?.email?.[0] ||
      err.response?.data?.message ||
      'Gagal mengirim kode reset password.';
  } finally {
    loading.value = false;
  }
}

async function handleResetPassword() {
  errors.code = '';
  errors.password = '';
  errors.confirmPassword = '';
  serverError.value = '';

  let valid = true;
  if (!form.code || form.code.length !== 6) {
    errors.code = 'Masukkan kode verifikasi 6 digit.';
    valid = false;
  }
  if (!form.password || form.password.length < 8) {
    errors.password = 'Password baru minimal 8 karakter.';
    valid = false;
  }
  if (!form.confirmPassword) {
    errors.confirmPassword = 'Konfirmasi password wajib diisi.';
    valid = false;
  } else if (form.confirmPassword !== form.password) {
    errors.confirmPassword = 'Konfirmasi password tidak cocok.';
    valid = false;
  }

  if (!valid) {
    return;
  }

  loading.value = true;
  try {
    const response = await api.post('/auth/reset-password', {
      email: form.email,
      code: form.code,
      password: form.password,
      password_confirmation: form.confirmPassword,
    });
    sessionStorage.setItem(
      'stepora_password_reset_success',
      response.data?.message || 'Password berhasil direset! Silakan login dengan password baru kamu.'
    );
    router.push('/login');
  } catch (err) {
    const fieldErrors = err.response?.data?.errors;
    if (fieldErrors) {
      if (fieldErrors.code?.[0]) errors.code = fieldErrors.code[0];
      if (fieldErrors.password?.[0]) errors.password = fieldErrors.password[0];
    }
    const firstErr = fieldErrors ? Object.values(fieldErrors).flat()[0] : null;
    serverError.value =
      firstErr || err.response?.data?.message || 'Gagal mereset password. Coba periksa kembali kode kamu.';
  } finally {
    loading.value = false;
  }
}

function backToStepOne() {
  step.value = 1;
  form.code = '';
  form.password = '';
  form.confirmPassword = '';
  infoMessage.value = '';
  devResetCode.value = '';
  serverError.value = '';
}
</script>
