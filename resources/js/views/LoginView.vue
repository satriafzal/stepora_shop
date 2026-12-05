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
          src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1000&q=85"
          alt="Stepora comfort knit sneaker"
          class="absolute inset-0 w-full h-full object-cover object-center scale-105 select-none"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/25 pointer-events-none"></div>

        <!-- Top Wordmark -->
        <div class="relative z-10 flex items-center justify-between">
          <span class="font-serif italic text-3xl leading-none tracking-tight text-white select-none">
            stepora
          </span>
          <span class="inline-block px-3.5 py-1 rounded-full border border-white/40 bg-black/20 backdrop-blur-xs text-[10px] font-semibold tracking-[0.18em] uppercase">
            MEMBER ACCESS
          </span>
        </div>

        <!-- Bottom Editorial Copy -->
        <div class="relative z-10 space-y-3">
          <WordReveal
            tag="p"
            text="WELCOME BACK"
            :immediate="true"
            :delay="0.15"
            wrapper-class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/80"
          />
          <WordReveal
            tag="h2"
            :text="'Step Back Into\nWild Comfort.'"
            :immediate="true"
            :delay="0.25"
            :stagger="0.08"
            wrapper-class="font-serif text-4xl leading-[1.08] text-white"
          />
          <p class="text-xs text-white/80 leading-relaxed max-w-xs pt-1">
            Sign in to access your saved sneaker variants, manage delivery addresses, and track active orders in real time.
          </p>
        </div>
      </div>

      <!-- Right Login Form Panel -->
      <div class="lg:col-span-7 p-6 sm:p-10 md:p-14 flex flex-col justify-center">
        <div class="max-w-md w-full mx-auto space-y-7">
          <!-- Form Heading -->
          <div class="space-y-2">
            <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-neutral-400">
              ACCOUNT LOGIN
            </p>
            <WordReveal
              tag="h1"
              text="Sign In to Stepora"
              :immediate="true"
              :stagger="0.07"
              wrapper-class="font-serif text-3xl sm:text-4xl text-[#212121] leading-tight"
            />
            <p class="text-xs sm:text-sm text-neutral-500">
              Belum punya akun?
              <router-link
                to="/register"
                class="font-semibold text-[#212121] underline underline-offset-4 hover:opacity-75 transition-opacity ml-0.5"
              >
                Daftar sekarang
              </router-link>
            </p>
          </div>

          <!-- Global Alert Banner -->
          <AnimatePresence>
            <motion.div
              v-if="successNotice"
              :initial="{ opacity: 0, y: -8 }"
              :animate="{ opacity: 1, y: 0 }"
              :exit="{ opacity: 0, y: -8 }"
              class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800"
            >
              {{ successNotice }}
            </motion.div>
          </AnimatePresence>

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

          <!-- Login Form: Email & Password (Clean Placeholder-Only Inputs) -->
          <form @submit.prevent="handleLogin" novalidate class="space-y-5">
            <!-- 1. Email Field -->
            <div class="space-y-1.5">
              <label for="login-email" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
                Email
              </label>
              <input
                id="login-email"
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
                  class="text-xs text-red-600 pt-0.5"
                >
                  {{ errors.email }}
                </motion.p>
              </AnimatePresence>
            </div>

            <!-- 2. Password Field -->
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label for="login-password" class="block text-[11px] font-bold tracking-[0.12em] uppercase text-[#212121]">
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
                id="login-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full px-4 py-3 rounded-xl bg-[#f8f7f4] border text-sm text-[#212121] placeholder-neutral-400 focus:outline-none focus:bg-white transition-all"
                :class="errors.password ? 'border-red-400 focus:border-red-500' : 'border-neutral-200 focus:border-[#212121]'"
                @input="errors.password = ''"
              />
              <AnimatePresence>
                <motion.p
                  v-if="errors.password"
                  :initial="{ opacity: 0, y: -4 }"
                  :animate="{ opacity: 1, y: 0 }"
                  :exit="{ opacity: 0 }"
                  class="text-xs text-red-600 pt-0.5"
                >
                  {{ errors.password }}
                </motion.p>
              </AnimatePresence>
              <div class="flex justify-end pt-0.5">
                <router-link
                  to="/forgot-password"
                  class="text-xs font-semibold text-neutral-500 hover:text-[#212121] underline underline-offset-4 transition-colors"
                >
                  Lupa password?
                </router-link>
              </div>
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
                {{ authStore.loading ? 'Signing In...' : 'Sign In' }}
              </motion.button>
            </div>
          </form>

          <!-- Bottom Note -->
          <p class="text-[11px] text-center text-neutral-400 pt-2 leading-relaxed">
            Protected by Stepora secure session authentication. By signing in, you agree to our Terms of Service &amp; Privacy Policy.
          </p>
        </div>
      </div>
    </motion.div>
  </section>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import { useAuthStore } from '../stores/auth';
import WordReveal from '../components/animations/WordReveal.vue';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const form = reactive({
  email: '',
  password: '',
});

const errors = reactive({
  email: '',
  password: '',
});

const showPassword = ref(false);
const serverError = ref('');
const successNotice = ref('');

onMounted(() => {
  const resetMsg = sessionStorage.getItem('stepora_password_reset_success');
  if (resetMsg) {
    sessionStorage.removeItem('stepora_password_reset_success');
    successNotice.value = resetMsg;
  }
});

function validate() {
  let valid = true;
  errors.email = '';
  errors.password = '';
  serverError.value = '';

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!form.email) {
    errors.email = 'Email wajib diisi.';
    valid = false;
  } else if (!emailPattern.test(form.email)) {
    errors.email = 'Format email tidak valid.';
    valid = false;
  }

  if (!form.password) {
    errors.password = 'Password wajib diisi.';
    valid = false;
  } else if (form.password.length < 8) {
    errors.password = 'Password minimal 8 karakter.';
    valid = false;
  }

  return valid;
}

async function handleLogin() {
  if (!validate()) {
    return;
  }

  try {
    await authStore.login({
      email: form.email,
      password: form.password,
    });
    const isAdmin =
      authStore.user?.role === 'admin' || form.email.toLowerCase().trim() === 'admin@stepora.id';
    const displayName =
      authStore.user?.username || authStore.user?.name || form.email.split('@')[0];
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
      if (fieldErrors.password?.[0]) errors.password = fieldErrors.password[0];
    }
    serverError.value =
      fieldErrors?.email?.[0] ||
      err.response?.data?.message ||
      'Email atau password tidak sesuai. Silakan coba lagi.';
  }
}
</script>
