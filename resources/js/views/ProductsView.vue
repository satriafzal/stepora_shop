<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-neutral-200 pb-6">
      <div>
        <h1 class="text-3xl font-black uppercase text-neutral-900 tracking-tight">Sneakers Collection</h1>
        <p class="text-sm text-neutral-500 mt-1">Jelajahi seluruh rilisan sneakers eksklusif dari Stepora.</p>
      </div>
      <div class="flex items-center gap-3">
        <select class="bg-white border border-neutral-300 text-sm rounded-xl px-4 py-2.5 font-medium text-neutral-700 focus:outline-none focus:border-black">
          <option>Sort: Newest Drops</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
        </select>
      </div>
    </div>

    <!-- Products grid placeholder ready for API response -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div
        v-for="n in 8"
        :key="n"
        class="bg-white rounded-2xl border border-neutral-200/80 p-4 space-y-4 hover:shadow-md transition-shadow"
      >
        <div class="h-48 rounded-xl bg-neutral-100 flex items-center justify-center text-neutral-400">
          <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24">
            <path d="M21.5 15.5c-.83 0-1.5.67-1.5 1.5v.5H4v-1c0-.55-.45-1-1-1s-1 .45-1 1v2c0 .55.45 1 1 1h18c.55 0 1-.45 1-1v-2c0-.83-.67-1.5-1.5-1.5zM20 7.5c-1.38 0-2.5 1.12-2.5 2.5v1.2L14.7 9.8c-.38-.25-.86-.25-1.24 0L10.5 11.7V9c0-.55-.45-1-1-1s-1 .45-1 1v4.3L4.9 12c-.54-.36-1.28-.21-1.64.33-.36.54-.21 1.28.33 1.64l4 2.67c.38.25.86.25 1.24 0L12 14.5l3.17 2.14c.38.25.86.25 1.24 0l4.5-3.03c.67-.45 1.09-1.21 1.09-2.02V10c0-1.38-1.12-2.5-2.5-2.5z"/>
          </svg>
        </div>
        <div>
          <span class="text-xs uppercase font-semibold text-neutral-400">Stepora Edition</span>
          <h3 class="font-bold text-neutral-900 text-sm">Stepora Stealth Core #0{{ n }}</h3>
          <p class="text-sm font-black text-neutral-900 mt-2">Rp 1.499.000</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>
