<template>
  <footer class="bg-[#212121] text-white mt-auto">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-14 pt-16 pb-10">
      <!-- Top Grid: Email Subscription + 4 Directory Columns -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8">
        <!-- Newsletter Column -->
        <div class="lg:col-span-5 space-y-5">
          <WordReveal
            tag="h3"
            text="SUBSCRIBE TO OUR EMAILS"
            wrapper-class="text-[11px] font-semibold tracking-[0.16em] uppercase text-white/90"
          />

          <form @submit.prevent="handleSubscribe" class="max-w-md">
            <div class="bg-white rounded-full flex items-center pl-5 pr-1.5 py-1.5 shadow-sm">
              <input
                v-model="emailInput"
                type="email"
                required
                placeholder="Email Address"
                class="w-full bg-transparent text-xs sm:text-sm text-[#212121] placeholder-neutral-500 focus:outline-none"
              />
              <motion.button
                type="submit"
                :while-hover="{ scale: 1.03 }"
                :while-press="{ scale: 0.96 }"
                class="px-4 py-2 rounded-full text-[11px] font-bold tracking-[0.14em] uppercase text-[#212121] hover:bg-neutral-100 transition-colors shrink-0 cursor-pointer"
              >
                SIGN UP
              </motion.button>
            </div>
          </form>

          <AnimatePresence>
            <motion.p
              v-if="subscribed"
              :initial="{ opacity: 0, y: 6 }"
              :animate="{ opacity: 1, y: 0 }"
              :exit="{ opacity: 0 }"
              class="text-xs text-emerald-400 font-medium"
            >
              You're on the list! Use code <span class="font-bold underline">STEPORA10</span> for 10% off.
            </motion.p>
          </AnimatePresence>
        </div>

        <!-- Links Columns -->
        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-8 text-xs">
          <!-- HELP -->
          <div class="space-y-4">
            <h4 class="text-[11px] font-semibold tracking-[0.15em] uppercase text-white/80">HELP</h4>
            <ul class="space-y-2.5 text-neutral-300">
              <li><a href="mailto:help@stepora.id" class="hover:text-white transition-colors">help@stepora.id</a></li>
              <li><router-link to="/products" class="hover:text-white transition-colors">FAQ/Contact Us</router-link></li>
              <li><router-link to="/cart" class="hover:text-white transition-colors">Order Tracking</router-link></li>
              <li><router-link to="/products" class="hover:text-white transition-colors">Returns/Exchanges</router-link></li>
            </ul>
          </div>

          <!-- SHOP -->
          <div class="space-y-4">
            <h4 class="text-[11px] font-semibold tracking-[0.15em] uppercase text-white/80">SHOP</h4>
            <ul class="space-y-2.5 text-neutral-300">
              <li><router-link to="/products?gender=men" class="hover:text-white transition-colors">Men's Shoes</router-link></li>
              <li><router-link to="/products?gender=women" class="hover:text-white transition-colors">Women's Shoes</router-link></li>
              <li><router-link to="/products?category=running" class="hover:text-white transition-colors">Running Sneakers</router-link></li>
              <li><router-link to="/products?category=lifestyle" class="hover:text-white transition-colors">Slip-Ons & Lifestyle</router-link></li>
            </ul>
          </div>

          <!-- COMPANY -->
          <div class="space-y-4">
            <h4 class="text-[11px] font-semibold tracking-[0.15em] uppercase text-white/80">COMPANY</h4>
            <ul class="space-y-2.5 text-neutral-300">
              <li><a href="#story" class="hover:text-white transition-colors">Our Story</a></li>
              <li><a href="#materials" class="hover:text-white transition-colors">Our Materials</a></li>
              <li><a href="#materials" class="hover:text-white transition-colors">Materials &amp; Making</a></li>
              <li><a href="#care" class="hover:text-white transition-colors">Shoe Care</a></li>
              <li><a href="#press" class="hover:text-white transition-colors">Press</a></li>
              <li><a href="#responsibility" class="hover:text-white transition-colors leading-relaxed">Stepora Responsible Craft Program</a></li>
              <li><a href="#offers" class="hover:text-white transition-colors">Community Offers</a></li>
            </ul>
          </div>

          <!-- EXTRA LINKS -->
          <div class="space-y-4 sm:pt-7">
            <ul class="space-y-2.5 text-neutral-300">
              <li><a href="#blog" class="hover:text-white transition-colors">Our Blog</a></li>
              <li><a href="#patents" class="hover:text-white transition-colors">Cushion Tech</a></li>
              <li><a href="#size-guide" class="hover:text-white transition-colors">EU Size Guide</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Social Icons Row -->
      <div class="mt-16 space-y-4">
        <p class="text-[11px] font-semibold tracking-[0.16em] uppercase text-white/90">
          FOLLOW THE FLOCK
        </p>
        <div class="flex flex-wrap items-center gap-3">
          <motion.a
            v-for="social in socialLinks"
            :key="social.name"
            :href="social.href"
            :aria-label="social.name"
            :while-hover="{ y: -3, scale: 1.06 }"
            :while-press="{ scale: 0.94 }"
            class="w-9 h-9 rounded-full border border-white/60 flex items-center justify-center text-white hover:bg-white hover:text-[#212121] transition-colors"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path :d="social.svgPath" />
            </svg>
          </motion.a>
        </div>
      </div>

      <!-- Region Selector -->
      <div class="mt-12">
        <button
          type="button"
          @click="currencyRegion = currencyRegion === 'ID' ? 'US' : 'ID'"
          class="inline-flex items-center gap-2 text-xs font-medium text-white/90 hover:text-white cursor-pointer"
        >
          <span>{{ currencyRegion }}</span>
          <ChevronDown class="w-3.5 h-3.5 text-white/70" />
        </button>
      </div>

      <!-- Bottom Legal Divider -->
      <div class="border-t border-white/10 mt-8 pt-6 flex flex-wrap items-center justify-between gap-4 text-[11px] text-neutral-400">
        <p>&copy; STEPORA LLC 2026 . All Rights Reserved</p>
        <div class="flex flex-wrap items-center gap-6 sm:gap-10">
          <a href="#refund" class="hover:text-white transition-colors">Refund policy</a>
          <a href="#privacy" class="hover:text-white transition-colors">Privacy policy</a>
          <a href="#terms" class="hover:text-white transition-colors">Terms of service</a>
          <a href="#privacy-choices" class="hover:text-white transition-colors">Do Not Sell My Personal Information</a>
          <a href="#authenticity" class="hover:text-white transition-colors">Authenticity Guarantee</a>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import { motion, AnimatePresence } from 'motion-v';
import { ChevronDown } from 'lucide-vue-next';
import WordReveal from './animations/WordReveal.vue';

const emailInput = ref('');
const subscribed = ref(false);
const currencyRegion = ref('ID');

function handleSubscribe() {
  if (!emailInput.value.trim()) {
    return;
  }
  subscribed.value = true;
  emailInput.value = '';
  setTimeout(() => {
    subscribed.value = false;
  }, 5000);
}

const socialLinks = [
  {
    name: 'Instagram',
    href: '#instagram',
    svgPath: 'M16 3H8C5.2 3 3 5.2 3 8v8c0 2.8 2.2 5 5 5h8c2.8 0 5-2.2 5-5V8c0-2.8-2.2-5-5-5zm-4 12.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7zm4.5-7.8a.8.8 0 1 1 0-1.6.8.8 0 0 1 0 1.6z',
  },
  {
    name: 'Pinterest',
    href: '#pinterest',
    svgPath: 'M12 3a9 9 0 0 0-3.3 17.4c-.1-.7-.2-1.8 0-2.6l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.8-2.5.9 0 1.3.6 1.3 1.4 0 .9-.6 2.2-.9 3.4-.2 1 .5 1.8 1.5 1.8 1.8 0 3.2-1.9 3.2-4.6 0-2.4-1.7-4.1-4.2-4.1-2.9 0-4.6 2.2-4.6 4.4 0 .9.3 1.8.8 2.3.1.1.1.2.1.3l-.3 1.1c-.1.2-.2.3-.4.2-1.2-.6-2-2.4-2-3.9 0-3.2 2.3-6.1 6.7-6.1 3.5 0 6.2 2.5 6.2 5.8 0 3.5-2.2 6.3-5.2 6.3-1 0-2-.5-2.3-1.2l-.6 2.4c-.2.9-.9 2-1.3 2.7A9 9 0 1 0 12 3z',
  },
  {
    name: 'Facebook',
    href: '#facebook',
    svgPath: 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z',
  },
  {
    name: 'X',
    href: '#x',
    svgPath: 'M4 4l16 16M20 4L4 20',
  },
  {
    name: 'TikTok',
    href: '#tiktok',
    svgPath: 'M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5',
  },
  {
    name: 'YouTube',
    href: '#youtube',
    svgPath: 'M22.5 6.4a2.8 2.8 0 0 0-2-2C18.8 4 12 4 12 4s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6zM9.8 15.5v-7l6.2 3.5-6.2 3.5z',
  },
];
</script>
