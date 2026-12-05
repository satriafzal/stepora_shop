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
      class="bg-white rounded-2xl overflow-hidden border border-black/[0.05] shadow-[0_12px_40px_rgba(0,0,0,0.04)] grid grid-cols-1 lg:grid-cols-12 min-h-[650px]"
    >
      <!-- Left Editorial Lifestyle Panel -->
      <div class="hidden lg:flex lg:col-span-5 relative overflow-hidden bg-[#2b2927] text-white p-10 flex-col justify-between">
        <img
          src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1000&q=85"
          alt="Join the Stepora sneaker community"
          class="absolute inset-0 w-full h-full object-cover object-center scale-105 select-none"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/20 pointer-events-none"></div>

        <!-- Top Wordmark & Badge -->
        <div class="relative z-10 flex items-center justify-between">
          <span class="font-serif italic text-3xl leading-none tracking-tight text-white select-none">
            stepora
          </span>
          <span class="inline-block px-3.5 py-1 rounded-full border border-white/40 bg-black/20 backdrop-blur-xs text-[10px] font-semibold tracking-[0.18em] uppercase">
            JOIN THE FLOCK
          </span>
        </div>

        <!-- Bottom Member Perks & Editorial Copy -->
        <div class="relative z-10 space-y-4">
          <WordReveal
            tag="p"
            text="NEW MEMBER PERKS"
            :immediate="true"
            :delay="0.15"
            wrapper-class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/80"
          />
          <WordReveal
            tag="h2"
            :text="'Every Great Step\nStarts Here.'"
            :immediate="true"
            :delay="0.25"
            :stagger="0.08"
            wrapper-class="font-serif text-4xl leading-[1.08] text-white"
          />

          <ul class="space-y-2 pt-2 text-xs text-white/85">
            <li>&bull; 10% welcome voucher (<strong class="font-semibold">STEPORA10</strong>) on first order</li>
            <li>&bull; Save favorite sneakers &amp; multi-address checkout</li>
            <li>&bull; Real-time shipment tracking &amp; verified buyer reviews</li>
          </ul>
        </div>
      </div>

      <!-- Right Register Form Panel -->
      <div class="lg:col-span-7 p-6 sm:p-10 md:p-14 flex flex-col justify-center">
        <div class="max-w-md w-full mx-auto space-y-6">
          <!-- Form Heading -->
          <div class="space-y-2">
            <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-neutral-400">
              CREATE ACCOUNT
            </p>
            <WordReveal
              tag="h1"
              text="Create Your Account"
              :immediate="true"
              :stagger="0.07"
              wrapper-class="font-serif text-3xl sm:text-4xl text-[#212121] leading-tight"
            />
            <p class="text-xs sm:text-sm text-neutral-500">
              Sudah punya akun?
              <router-link
                to="/login"
                class="font-semibold text-[#212121] underline underline-offset-4 hover:opacity-75 transition-opacity ml-0.5"
              >
                Masuk di sini
              </router-link>
            </p>
          </div>

          <!-- Global Error Banner -->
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

          <!-- Register Form: Email, Username, Password, Confirm Password (Placeholder-Only Inputs) -->
          <form @submit.prevent="handleRegister" novalidate class="space-y-4">
            <!-- 1. Email -->
            <div class="space-y-1.5">
              <label for="reg-email" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                Email
              </label>
              <input
                id="reg-email"
                v-model.trim="form.email"
                type="email"
                autocomplete="email"
                placeholder="Enter your email address"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.email ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.email = ''"
              />
              <AnimatePresence>
                <motion.p
                  v-if="errors.email"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600"
                >
                  {{ errors.email }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- 2. Username -->
            <div class="space-y-1.5">
              <label for="reg-username" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                Username
              </label>
              <input
                id="reg-username"
                v-model.trim="form.username"
                type="text"
                autocomplete="username"
                placeholder="Choose a username"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.username ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.username = ''"
              />
              <AnimatePresence>
                <motion.p
                  v-if="errors.username"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600"
                >
                  {{ errors.username }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- 3. Phone Number -->
            <div class="space-y-1.5">
              <label for="reg-phone" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                Phone Number
              </label>
              <input
                id="reg-phone"
                v-model.trim="form.phone"
                type="tel"
                autocomplete="tel"
                placeholder="e.g. 0812-3456-7890"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.phone ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.phone = ''"
              />
              <AnimatePresence>
                <motion.p
                  v-if="errors.phone"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600"
                >
                  {{ errors.phone }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- 4. Password -->
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="reg-password" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                  Password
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
                id="reg-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Create a password (min. 8 characters)"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.password ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.password = ''"
              />

              <!-- Subtle 4-Segment Password Strength Meter -->
              <div v-if="form.password.length > 0" class="pt-1 space-y-2">
                <div class="grid grid-cols-4 gap-1.5">
                  <div
                    v-for="bar in 4"
                    :key="bar"
                    class="h-1.5 rounded-full transition-colors duration-300"
                    :class="bar <= passwordStrength.score ? passwordStrength.color : 'bg-neutral-200'"
                  ></div>
                </div>
                <div class="flex items-center justify-between gap-2 text-[11px]">
                  <span class="text-neutral-500">
                    Kekuatan password:
                    <span class="font-semibold" :class="passwordStrength.textColor">
                      {{ passwordStrength.label }}
                    </span>
                  </span>
                </div>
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

              <AnimatePresence>
                <motion.p
                  v-if="errors.password"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600"
                >
                  {{ errors.password }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- 4. Confirm Password -->
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="reg-confirm-password" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                  Confirm Password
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
                id="reg-confirm-password"
                v-model="form.confirmPassword"
                :type="showConfirmPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Confirm your password"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.confirmPassword ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.confirmPassword = ''"
              />
              <AnimatePresence>
                <motion.p
                  v-if="errors.confirmPassword"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600"
                >
                  {{ errors.confirmPassword }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
              <motion.button
                type="submit"
                :disabled="authStore.loading"
                :while-hover="{ y: -1.5, scale: 1.005 }"
                :while-press="{ scale: 0.985 }"
                class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-[0.16em] uppercase hover:bg-neutral-800 disabled:opacity-60 transition-colors flex items-center justify-center shadow-sm cursor-pointer"
              >
                {{ authStore.loading ? 'Creating Account...' : 'Create Account' }}
              </motion.button>
            </div>
          </form>

          <p class="text-[11px] text-center text-neutral-400 pt-1 leading-relaxed">
            By creating an account, you agree to Stepora's Terms of Service and Privacy Policy.
          </p>
        </div>
      </div>
    </motion.div>
  </section>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import { useAuthStore } from '../stores/auth';
import WordReveal from '../components/animations/WordReveal.vue';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const form = reactive({
  email: '',
  username: '',
  phone: '',
  password: '',
  confirmPassword: '',
});

const errors = reactive({
  email: '',
  username: '',
  phone: '',
  password: '',
  confirmPassword: '',
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const serverError = ref('');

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

  let points = 1; // >= 8 chars
  if (val.length >= 12) {
    points += 1;
  }
  if (/[A-Za-z]/.test(val) && /\d/.test(val)) {
    points += 1;
  }
  if (/[A-Z]/.test(val) && /[a-z]/.test(val)) {
    points += 1;
  }
  if (/[^A-Za-z0-9]/.test(val)) {
    points += 1;
  }

  const score = Math.min(4, points);
  const map = {
    1: { label: 'Lemah', color: 'bg-red-400', textColor: 'text-red-600' },
    2: { label: 'Cukup', color: 'bg-amber-400', textColor: 'text-amber-700' },
    3: { label: 'Kuat', color: 'bg-emerald-500', textColor: 'text-emerald-700' },
    4: { label: 'Sangat Kuat', color: 'bg-emerald-600', textColor: 'text-emerald-700' },
  };

  return {
    score,
    ...(map[score] || map[1]),
  };
});

function validate() {
  let valid = true;
  errors.email = '';
  errors.username = '';
  errors.phone = '';
  errors.password = '';
  errors.confirmPassword = '';
  serverError.value = '';

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!form.email) {
    errors.email = 'Email wajib diisi.';
    valid = false;
  } else if (!emailPattern.test(form.email)) {
    errors.email = 'Format email tidak valid.';
    valid = false;
  }

  if (!form.username) {
    errors.username = 'Username wajib diisi.';
    valid = false;
  } else if (form.username.length < 3) {
    errors.username = 'Username minimal 3 karakter.';
    valid = false;
  }

  const digitsOnly = form.phone.replace(/\D/g, '');
  if (!form.phone) {
    errors.phone = 'Nomor telepon wajib diisi.';
    valid = false;
  } else if (!/^[0-9+\-\s()]+$/.test(form.phone) || digitsOnly.length < 9 || digitsOnly.length > 15) {
    errors.phone = 'Nomor telepon harus berisi 9–15 digit angka yang valid.';
    valid = false;
  }

  if (!form.password) {
    errors.password = 'Password wajib diisi.';
    valid = false;
  } else if (form.password.length < 8) {
    errors.password = 'Password minimal 8 karakter.';
    valid = false;
  }

  if (!form.confirmPassword) {
    errors.confirmPassword = 'Konfirmasi password wajib diisi.';
    valid = false;
  } else if (form.confirmPassword !== form.password) {
    errors.confirmPassword = 'Konfirmasi password tidak cocok.';
    valid = false;
  }

  return valid;
}

async function handleRegister() {
  if (!validate()) {
    return;
  }

  try {
    await authStore.register({
      email: form.email,
      username: form.username,
      phone: form.phone,
      password: form.password,
      password_confirmation: form.confirmPassword,
    });
    const isAdmin =
      authStore.user?.role === 'admin' || form.email.toLowerCase().trim() === 'admin@stepora.id';
    const displayName =
      authStore.user?.username || authStore.user?.name || form.username || form.email.split('@')[0];
    if (isAdmin) {
      sessionStorage.setItem('stepora_admin_login_welcome', displayName);
    } else {
      sessionStorage.setItem('stepora_login_welcome', displayName);
    }
    const fallbackTarget = isAdmin ? '/admin' : '/products';
    const redirectTarget =
      typeof route.query.redirect === 'string' && route.query.redirect.trim()
        ? route.query.redirect
        : fallbackTarget;
    router.push(redirectTarget);
  } catch (err) {
    const fieldErrors = err.response?.data?.errors;
    if (fieldErrors) {
      if (fieldErrors.email?.[0]) errors.email = fieldErrors.email[0];
      if (fieldErrors.username?.[0]) errors.username = fieldErrors.username[0];
      if (fieldErrors.phone?.[0]) errors.phone = fieldErrors.phone[0];
      if (fieldErrors.password?.[0]) errors.password = fieldErrors.password[0];
    }
    const firstFieldError = fieldErrors ? Object.values(fieldErrors).flat()[0] : null;
    serverError.value =
      firstFieldError ||
      err.response?.data?.message ||
      'Gagal membuat akun. Silakan periksa kembali data kamu.';
  }
}
</script>
