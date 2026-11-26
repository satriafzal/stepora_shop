<template>
  <div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
    <h1 class="text-7xl font-black text-neutral-900 tracking-tighter">404</h1>
    <h2 class="text-xl font-bold uppercase tracking-wide text-neutral-700 mt-2">Halaman Tidak Ditemukan</h2>
    <p class="text-sm text-neutral-500 max-w-sm mt-2 mb-6">Sneakers atau halaman yang kamu cari tidak tersedia atau telah dipindahkan.</p>
    <router-link
      to="/"
      class="px-6 py-3 bg-neutral-900 text-white font-bold text-sm uppercase rounded-xl hover:bg-neutral-800 transition-colors"
    >
      Kembali ke Beranda
    </router-link>
  </div>
</template>
