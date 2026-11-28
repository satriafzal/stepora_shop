<template>
  <section class="px-2.5 sm:px-4 pt-14 sm:pt-20 space-y-8">
    <!-- Header: Editorial Tagline & Word-by-Word Title -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 px-1 sm:px-2">
      <div class="space-y-3 max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-200/60 border border-neutral-300/60 text-[10px] font-bold tracking-[0.16em] uppercase text-[#212121]">
          <span class="w-1.5 h-1.5 rounded-full bg-[#212121]"></span>
          The Stepora Standard
        </div>

        <WordReveal
          tag="h2"
          text="CURATED FOR THE STREETS. ARCHIVED FOR THE CULTURE."
          wrapper-class="font-serif text-3xl sm:text-5xl text-[#212121] leading-[1.08] tracking-tight"
        />

        <p class="text-xs sm:text-sm text-neutral-600 leading-relaxed max-w-xl">
          Kami bukan sekadar marketplace sepatu. Stepora adalah platform kurasi terpercaya bagi para penikmat siluet ikonis, rilisan retrospektif langka, dan jaminan keaslian tanpa kompromi.
        </p>
      </div>

      <!-- Quick Trust Indicators -->
      <div class="flex items-center gap-4 text-xs font-semibold tracking-wider uppercase text-neutral-500 shrink-0">
        <div class="flex items-center gap-1.5">
          <ShieldCheck class="w-4 h-4 text-emerald-600" />
          <span>100% Original</span>
        </div>
        <span class="text-neutral-300">•</span>
        <div class="flex items-center gap-1.5">
          <Sparkles class="w-4 h-4 text-amber-500" />
          <span>Deadstock Only</span>
        </div>
      </div>
    </div>

    <!-- Editorial Bento Showcase Grid (No Product Price Grid, Pure Brand Authority) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5">
      <!-- Card 1 (7 Cols): 100% Authenticity Protocol -->
      <motion.article
        :initial="{ opacity: 0, y: 28 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }"
        class="lg:col-span-7 relative h-[380px] sm:h-[440px] rounded-2xl overflow-hidden bg-[#1f1d1b] p-7 sm:p-10 flex flex-col justify-between group shadow-sm"
      >
        <img
          src="https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=1200&q=85"
          alt="Sneaker Authentication Craft"
          loading="lazy"
          class="absolute inset-0 w-full h-full object-cover object-center opacity-45 group-hover:scale-105 group-hover:opacity-50 transition-all duration-700 ease-out select-none"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent pointer-events-none"></div>

        <div class="relative z-10 flex items-center justify-between">
          <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[10px] font-bold tracking-[0.16em] uppercase text-white">
            01 / Authenticity Protocol
          </span>
          <ShieldCheck class="w-6 h-6 text-white/90" />
        </div>

        <div class="relative z-10 space-y-2.5 max-w-md">
          <h3 class="font-serif text-2xl sm:text-3xl text-white leading-snug">
            Inspeksi Fisik 12-Titik Sebelum Sampai di Kakimu.
          </h3>
          <p class="text-xs text-white/75 leading-relaxed">
            Mulai dari pola jahitan, nomor seri SKU, cetakan sol, hingga aroma lem pabrik—setiap pasang diverifikasi manual oleh kurator ahli. Garansi uang kembali 100% jika terbukti tidak orisinal.
          </p>
        </div>
      </motion.article>

      <!-- Card 2 (5 Cols): Curated Vault Archive -->
      <motion.article
        :initial="{ opacity: 0, y: 28 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, delay: 0.1, ease: [0.22, 1, 0.36, 1] }"
        class="lg:col-span-5 relative h-[380px] sm:h-[440px] rounded-2xl overflow-hidden bg-white p-7 sm:p-10 flex flex-col justify-between border border-black/[0.04] shadow-xs group"
      >
        <div class="space-y-4">
          <div class="flex items-center justify-between">
            <span class="px-3 py-1 rounded-full bg-neutral-100 text-[10px] font-bold tracking-[0.16em] uppercase text-[#212121]">
              02 / The Vault Archive
            </span>
            <Layers class="w-5 h-5 text-neutral-400" />
          </div>

          <div class="space-y-2">
            <h3 class="font-serif text-2xl sm:text-3xl text-[#212121] leading-snug">
              Siluet Langka &amp; Kolaborasi Terpilih.
            </h3>
            <p class="text-xs text-neutral-500 leading-relaxed">
              Arsip koleksi eksklusif mulai dari Nike Dunks, Jordan Retro, New Balance Made in USA, hingga Salomon Gorpcore trail runners tersimpan rapi di vault beriklim steril.
            </p>
          </div>
        </div>

        <!-- Curated Brand Pill Badges -->
        <div class="pt-6 flex flex-wrap gap-2 text-[11px] font-bold tracking-wider uppercase">
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">NIKE</span>
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">JORDAN</span>
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">ADIDAS</span>
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">NEW BALANCE</span>
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">SALOMON</span>
          <span class="px-3 py-1.5 rounded-full bg-[#f5f4f0] text-[#212121]">ASICS</span>
        </div>
      </motion.article>

      <!-- Card 3 (5 Cols): True-To-Size Fit Guarantee -->
      <motion.article
        :initial="{ opacity: 0, y: 28 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, delay: 0.15, ease: [0.22, 1, 0.36, 1] }"
        class="lg:col-span-5 relative h-[360px] sm:h-[400px] rounded-2xl overflow-hidden bg-[#eceae4] p-7 sm:p-10 flex flex-col justify-between border border-black/[0.03] shadow-xs group"
      >
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full bg-white text-[10px] font-bold tracking-[0.16em] uppercase text-[#212121]">
            03 / Fit Guarantee
          </span>
          <RefreshCw class="w-5 h-5 text-neutral-500" />
        </div>

        <div class="space-y-3">
          <h3 class="font-serif text-2xl sm:text-3xl text-[#212121] leading-snug">
            14 Hari Garansi Tukar Ukuran.
          </h3>
          <p class="text-xs text-neutral-600 leading-relaxed">
            Beli sneakers tanpa rasa cemas salah ukuran. Jika terasa terlalu sempit atau longgar, tukar ukuran dengan cepat dan nyaman melalui layanan Customer Support Stepora.
          </p>
        </div>

        <div class="flex items-center gap-3 text-xs font-bold tracking-wider uppercase text-[#212121] pt-2">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>Zero Guesswork • Free Size Consultation</span>
        </div>
      </motion.article>

      <!-- Card 4 (7 Cols): The Member Access Hook (Directs to Catalog / Register) -->
      <motion.article
        :initial="{ opacity: 0, y: 28 }"
        :while-in-view="{ opacity: 1, y: 0 }"
        :in-view-options="{ once: true, amount: 0.15 }"
        :transition="{ duration: 0.6, delay: 0.2, ease: [0.22, 1, 0.36, 1] }"
        class="lg:col-span-7 relative h-[360px] sm:h-[400px] rounded-2xl overflow-hidden bg-[#212121] text-white p-7 sm:p-10 flex flex-col justify-between shadow-md group"
      >
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold tracking-[0.16em] uppercase text-white">
            04 / Member Access
          </span>
          <Lock class="w-5 h-5 text-white/80" />
        </div>

        <div class="space-y-3 max-w-lg">
          <h3 class="font-serif text-2xl sm:text-4xl text-white leading-tight">
            Masuk untuk Membuka Katalog Lengkap &amp; Harga Spesial.
          </h3>
          <p class="text-xs text-white/70 leading-relaxed">
            Seluruh rincian inventaris sepatu, stok ukuran real-time, dan fitur transaksi diamankan khusus untuk member terdaftar Stepora.
          </p>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
          <router-link
            to="/products"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white text-[#212121] text-xs font-bold tracking-[0.14em] uppercase hover:bg-neutral-200 transition-all cursor-pointer shadow-sm group-hover:scale-[1.02]"
          >
            <span>Jelajahi Katalog Lengkap</span>
            <ArrowUpRight class="w-4 h-4" />
          </router-link>

          <router-link
            to="/register"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white/10 border border-white/20 text-white text-xs font-bold tracking-[0.14em] uppercase hover:bg-white/20 transition-all cursor-pointer text-center"
          >
            Daftar Member Baru
          </router-link>
        </div>
      </motion.article>
    </div>

    <!-- Trust Stats Strip -->
    <div class="rounded-2xl bg-white border border-black/[0.04] p-6 sm:p-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center shadow-xs">
      <div class="space-y-1">
        <p class="font-serif text-3xl sm:text-4xl font-normal text-[#212121]">50K+</p>
        <p class="text-[11px] font-semibold tracking-wider uppercase text-neutral-400">Sneakers Terkurasi</p>
      </div>
      <div class="space-y-1 border-l border-neutral-100">
        <p class="font-serif text-3xl sm:text-4xl font-normal text-[#212121]">100%</p>
        <p class="text-[11px] font-semibold tracking-wider uppercase text-neutral-400">Verifikasi Original</p>
      </div>
      <div class="space-y-1 border-l border-neutral-100">
        <p class="font-serif text-3xl sm:text-4xl font-normal text-[#212121]">14 Hari</p>
        <p class="text-[11px] font-semibold tracking-wider uppercase text-neutral-400">Garansi Tukar Ukuran</p>
      </div>
      <div class="space-y-1 border-l border-neutral-100">
        <p class="font-serif text-3xl sm:text-4xl font-normal text-[#212121]">4.9 / 5.0</p>
        <p class="text-[11px] font-semibold tracking-wider uppercase text-neutral-400">Kepuasan Komunitas</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { motion } from 'motion-v';
import { ShieldCheck, Sparkles, Layers, RefreshCw, Lock, ArrowUpRight } from 'lucide-vue-next';
import WordReveal from '../animations/WordReveal.vue';
</script>
