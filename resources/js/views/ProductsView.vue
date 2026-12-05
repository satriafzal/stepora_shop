<template>
  <div ref="catalogTopRef" class="max-w-[1600px] mx-auto px-2.5 sm:px-4 pt-4 pb-16 space-y-5">
    <!-- Editorial Catalog Header Banner (Clean: No Duplicate Navbar Tabs!) -->
    <section class="bg-white rounded-2xl border border-black/[0.04] p-6 sm:p-10 shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-3 max-w-2xl">
          <!-- Breadcrumb -->
          <nav class="flex items-center gap-2 text-[11px] font-semibold tracking-[0.14em] uppercase text-neutral-400">
            <span class="text-[#212121]">{{ pageHeading }}</span>
          </nav>

          <!-- GSAP Word-by-Word Title -->
          <WordReveal
            tag="h1"
            :text="pageHeading"
            :immediate="true"
            :stagger="0.07"
            wrapper-class="font-serif text-3xl sm:text-5xl text-[#212121] leading-[1.06] tracking-tight"
          />

          <WordReveal
            tag="p"
            :text="pageSubtitle"
            :immediate="true"
            :delay="0.15"
            :stagger="0.02"
            wrapper-class="text-xs sm:text-sm text-neutral-500 leading-relaxed max-w-xl"
          />
        </div>

        <!-- Inline Search Input -->
        <div class="relative w-full md:w-80">
          <input
            v-model.trim="searchQuery"
            type="text"
            placeholder="Search sneaker model or brand..."
            class="w-full pl-4 pr-9 py-3 rounded-full bg-[#f5f4f0] border border-transparent focus:border-[#212121] focus:bg-white text-xs text-[#212121] placeholder-neutral-400 focus:outline-none transition-all"
          />
          <button
            v-if="searchQuery"
            type="button"
            @click="searchQuery = ''"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-[#212121] cursor-pointer"
            aria-label="Clear search"
          >
            <X class="w-3.5 h-3.5" />
          </button>
        </div>
      </div>
    </section>

    <!-- Controls Bar: Filter Toggle, Results Count & Sort Dropdown -->
    <section class="flex flex-wrap items-center justify-between gap-3 px-1">
      <div class="flex items-center gap-3">
        <!-- Desktop Sidebar Toggle -->
        <motion.button
          type="button"
          :while-press="{ scale: 0.96 }"
          @click="desktopSidebarOpen = !desktopSidebarOpen"
          class="hidden lg:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-black/[0.07] text-[11px] font-bold tracking-[0.13em] uppercase text-[#212121] hover:border-[#212121] transition-colors cursor-pointer"
        >
          <SlidersHorizontal class="w-3.5 h-3.5" />
          <span>{{ desktopSidebarOpen ? 'Hide Filters' : 'Show Filters' }}</span>
          <span
            v-if="activeFilterCount > 0"
            class="w-4 h-4 rounded-full bg-[#212121] text-white text-[10px] flex items-center justify-center"
          >
            {{ activeFilterCount }}
          </span>
        </motion.button>

        <!-- Mobile Bottom-Sheet Filter Trigger -->
        <motion.button
          type="button"
          :while-press="{ scale: 0.96 }"
          @click="mobileFilterOpen = true"
          class="lg:hidden inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.13em] uppercase cursor-pointer"
        >
          <SlidersHorizontal class="w-3.5 h-3.5" />
          <span>Filters</span>
          <span
            v-if="activeFilterCount > 0"
            class="px-1.5 py-0.5 rounded-full bg-white text-[#212121] text-[10px] font-extrabold"
          >
            {{ activeFilterCount }}
          </span>
        </motion.button>

        <span class="text-xs font-medium text-neutral-500">
          Showing <strong class="text-[#212121]">{{ totalResults }}</strong>
          {{ totalResults === 1 ? 'pair' : 'pairs' }}
        </span>
      </div>

      <!-- Sort Selector -->
      <div class="flex items-center gap-2.5">
        <label for="catalog-sort" class="text-[11px] font-semibold tracking-[0.12em] uppercase text-neutral-500 hidden sm:inline">
          Sort By:
        </label>
        <div class="relative">
          <select
            id="catalog-sort"
            v-model="sortBy"
            class="appearance-none bg-white border border-black/[0.08] hover:border-[#212121] rounded-full pl-4 pr-9 py-2 text-xs font-semibold text-[#212121] focus:outline-none cursor-pointer transition-colors"
          >
            <option value="newest">Terbaru (Newest)</option>
            <option value="best_selling">Terlaris (Best Sellers)</option>
            <option value="price_asc">Harga Termurah</option>
            <option value="price_desc">Harga Termahal</option>
            <option value="rating_desc">Rating Tertinggi</option>
          </select>
          <ChevronDown class="w-3.5 h-3.5 text-neutral-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
        </div>
      </div>
    </section>

    <!-- Active Filter Pills Row -->
    <AnimatePresence>
      <motion.div
        v-if="activeFilterChips.length > 0"
        :initial="{ opacity: 0, y: -6 }"
        :animate="{ opacity: 1, y: 0 }"
        :exit="{ opacity: 0, y: -6 }"
        class="flex flex-wrap items-center gap-2 px-1"
      >
        <button
          v-for="chip in activeFilterChips"
          :key="chip.key"
          type="button"
          @click="chip.remove()"
          class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-black/10 text-[11px] font-medium text-[#212121] hover:bg-[#212121] hover:text-white transition-colors cursor-pointer"
        >
          <span>{{ chip.label }}</span>
          <X class="w-3 h-3" />
        </button>

        <button
          type="button"
          @click="resetAllFilters"
          class="text-[11px] font-bold tracking-[0.1em] uppercase text-neutral-500 hover:text-[#212121] underline underline-offset-4 ml-1 cursor-pointer"
        >
          Clear All
        </button>
      </motion.div>
    </AnimatePresence>

    <!-- Main Layout: Desktop Filter Sidebar + Product Cards Grid -->
    <div class="flex items-start gap-4">
      <!-- Desktop Filter Sidebar -->
      <AnimatePresence>
        <motion.aside
          v-if="desktopSidebarOpen"
          :initial="{ opacity: 0, x: -16 }"
          :animate="{ opacity: 1, x: 0 }"
          :exit="{ opacity: 0, x: -16 }"
          :transition="{ duration: 0.25, ease: 'easeOut' }"
          class="hidden lg:block w-72 shrink-0 bg-white rounded-2xl border border-black/[0.04] p-6 space-y-6 sticky top-20 shadow-[0_2px_12px_rgba(0,0,0,0.02)]"
        >
          <!-- Gender Filter (Lives exclusively inside Catalog Sidebar!) -->
          <div class="space-y-2.5">
            <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
              Gender
            </h3>
            <div class="grid grid-cols-3 gap-1.5 bg-[#f5f4f0] p-1 rounded-xl">
              <button
                v-for="g in genderOptions"
                :key="g.value"
                type="button"
                @click="setGenderFilter(g.value)"
                class="py-1.5 rounded-lg text-[11px] font-bold tracking-wider uppercase transition-all cursor-pointer"
                :class="
                  selectedGender === g.value
                    ? 'bg-[#212121] text-white shadow-xs'
                    : 'text-neutral-600 hover:text-[#212121]'
                "
              >
                {{ g.label }}
              </button>
            </div>
          </div>

          <hr class="border-neutral-100" />

          <!-- Brand Filter -->
          <div class="space-y-3">
            <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
              Brand
            </h3>
            <div class="space-y-2">
              <label
                v-for="brand in FILTER_BRANDS"
                :key="brand"
                class="flex items-center justify-between text-xs text-neutral-700 hover:text-[#212121] cursor-pointer select-none"
              >
                <span class="flex items-center gap-2.5">
                  <input
                    v-model="selectedBrands"
                    type="checkbox"
                    :value="brand"
                    class="w-4 h-4 rounded accent-[#212121] cursor-pointer"
                  />
                  <span>{{ brand }}</span>
                </span>
                <span class="text-[11px] text-neutral-400">{{ countByBrand(brand) }}</span>
              </label>
            </div>
          </div>

          <hr class="border-neutral-100" />

          <!-- Category / Shoe Type Filter -->
          <div class="space-y-3">
            <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
              Tipe / Kategori
            </h3>
            <div class="flex flex-wrap gap-1.5">
              <button
                v-for="cat in FILTER_CATEGORIES"
                :key="cat"
                type="button"
                @click="toggleArrayItem(selectedCategories, cat)"
                class="px-3 py-1.5 rounded-full text-[11px] font-semibold transition-colors cursor-pointer border"
                :class="
                  selectedCategories.includes(cat)
                    ? 'bg-[#212121] text-white border-[#212121]'
                    : 'bg-[#f5f4f0] text-neutral-700 border-transparent hover:border-neutral-300'
                "
              >
                {{ cat }}
              </button>
            </div>
          </div>

          <hr class="border-neutral-100" />

          <!-- Color Variant Filter -->
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
                Warna
              </h3>
              <span v-if="selectedColors.length" class="text-[11px] text-neutral-400">
                {{ selectedColors.join(', ') }}
              </span>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <button
                v-for="color in FILTER_COLORS"
                :key="color.name"
                type="button"
                @click="toggleColorFilter(color.name)"
                class="w-7 h-7 rounded-full p-[2.5px] flex items-center justify-center transition-all cursor-pointer"
                :class="
                  selectedColors.includes(color.name)
                    ? 'ring-1.5 ring-[#212121] scale-105'
                    : 'ring-1 ring-neutral-300 hover:ring-neutral-500'
                "
                :title="color.name"
                :aria-label="`Filter color ${color.name}`"
              >
                <span
                  class="w-full h-full rounded-full border border-black/10"
                  :style="{ backgroundColor: color.hex }"
                ></span>
              </button>
            </div>
          </div>

          <hr class="border-neutral-100" />

          <!-- EU Size Filter (Only Stock > 0) -->
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
                Ukuran (EU)
              </h3>
              <span class="text-[10px] text-neutral-400">Ready Stock</span>
            </div>
            <div class="grid grid-cols-5 gap-1.5">
              <button
                v-for="eu in FILTER_EU_SIZES"
                :key="eu"
                type="button"
                @click="toggleArrayItem(selectedSizes, eu)"
                class="py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer border"
                :class="
                  selectedSizes.includes(eu)
                    ? 'bg-[#212121] text-white border-[#212121]'
                    : 'bg-[#f8f7f4] text-[#212121] border-neutral-200/80 hover:border-[#212121]'
                "
              >
                {{ eu }}
              </button>
            </div>
          </div>

          <hr class="border-neutral-100" />

          <!-- Price Range Filter -->
          <div class="space-y-3">
            <h3 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">
              Rentang Harga
            </h3>
            <div class="space-y-1.5">
              <button
                v-for="preset in pricePresets"
                :key="preset.id"
                type="button"
                @click="applyPricePreset(preset)"
                class="w-full text-left px-3 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer"
                :class="
                  activePricePreset === preset.id
                    ? 'bg-[#212121] text-white font-semibold'
                    : 'bg-[#f8f7f4] text-neutral-700 hover:bg-[#efede7]'
                "
              >
                {{ preset.label }}
              </button>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-1">
              <input
                v-model.number="minPrice"
                type="number"
                min="0"
                step="100000"
                placeholder="Min (Rp)"
                @input="activePricePreset = 'custom'"
                class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
              />
              <input
                v-model.number="maxPrice"
                type="number"
                min="0"
                step="100000"
                placeholder="Max (Rp)"
                @input="activePricePreset = 'custom'"
                class="w-full px-3 py-2 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
              />
            </div>
          </div>
        </motion.aside>
      </AnimatePresence>

      <!-- Right Column: Sneakers Grid & Pagination -->
      <div class="flex-1 min-w-0">
        <!-- Loading Skeleton Grid -->
        <div
          v-if="isLoading && paginatedSneakers.length === 0"
          class="grid grid-cols-1 sm:grid-cols-2 gap-3.5"
          :class="desktopSidebarOpen ? 'xl:grid-cols-3' : 'lg:grid-cols-3 xl:grid-cols-4'"
        >
          <div
            v-for="n in 6"
            :key="n"
            class="bg-white rounded-2xl p-5 border border-black/[0.03] animate-pulse space-y-4"
          >
            <div class="flex justify-between">
              <div class="h-5 w-20 bg-[#f5f4f0] rounded-full"></div>
              <div class="h-5 w-5 bg-[#f5f4f0] rounded-full"></div>
            </div>
            <div class="h-56 bg-[#f5f4f0] rounded-xl"></div>
            <div class="space-y-2">
              <div class="h-3 w-16 bg-[#f5f4f0] rounded"></div>
              <div class="h-4 w-3/4 bg-[#f5f4f0] rounded"></div>
              <div class="h-4 w-28 bg-[#f5f4f0] rounded"></div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div
          v-else-if="paginatedSneakers.length === 0"
          class="bg-white rounded-2xl border border-black/[0.04] py-20 px-6 text-center space-y-4"
        >
          <p class="font-serif text-3xl text-[#212121]">No Matching Sneakers Found</p>
          <p class="text-xs sm:text-sm text-neutral-500 max-w-md mx-auto leading-relaxed">
            Tidak ada varian sepatu dengan stok aktif yang cocok dengan kombinasi filter kamu saat ini. Coba kurangi beberapa filter ukuran atau warna.
          </p>
          <button
            type="button"
            @click="resetAllFilters"
            class="mt-2 inline-block px-7 py-2.5 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-[0.14em] uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
          >
            Reset All Filters
          </button>
        </div>

        <!-- Product Grid -->
        <div
          v-else
          class="grid grid-cols-1 sm:grid-cols-2 gap-3.5"
          :class="desktopSidebarOpen ? 'xl:grid-cols-3' : 'lg:grid-cols-3 xl:grid-cols-4'"
        >
          <motion.article
            v-for="(product, idx) in paginatedSneakers"
            :key="product.id"
            :initial="{ opacity: 0, y: 20 }"
            :animate="{ opacity: 1, y: 0 }"
            :transition="{ duration: 0.4, delay: Math.min(idx * 0.05, 0.25), ease: [0.22, 1, 0.36, 1] }"
            class="bg-white rounded-2xl p-5 flex flex-col justify-between group relative border border-black/[0.03] hover:shadow-[0_14px_34px_rgba(0,0,0,0.06)] transition-shadow duration-300"
          >
            <!-- Top Row: Badge + Rating + Wishlist Like Button -->
            <div class="flex items-center justify-between z-10">
              <div class="flex items-center gap-2">
                <span class="bg-[#eceae3] text-[#212121] text-[10px] font-bold tracking-[0.1em] uppercase px-2.5 py-1 rounded-full">
                  {{ product.badge }}
                </span>
                <span class="text-[11px] font-semibold text-neutral-500">
                  &starf; {{ product.rating.toFixed(1) }}
                </span>
              </div>

              <!-- NOTE [AUTH-GUARD]: Activate login modal popup here when !authStore.isAuthenticated during Backend Phase -->
              <motion.button
                type="button"
                :while-press="{ scale: 0.8 }"
                @click="toggleWishlist(product)"
                class="p-1.5 rounded-full text-neutral-400 hover:text-[#212121] transition-colors cursor-pointer"
                :aria-label="`Like ${product.name}`"
              >
                <Heart
                  class="w-4 h-4 transition-colors"
                  :class="wishlistedIds.includes(product.id) ? 'fill-red-500 text-red-500' : ''"
                  :stroke-width="1.7"
                />
              </motion.button>
            </div>

            <!-- Studio Sneaker Image + Interactive Colorway Crossfade -->
            <div class="relative h-56 sm:h-60 my-3 rounded-xl overflow-hidden bg-[#f9f9f7] flex items-center justify-center">
              <router-link :to="`/products/${product.slug}`" class="w-full h-full flex items-center justify-center p-4">
                <AnimatePresence mode="wait">
                  <motion.img
                    :key="activeVariant(product).color"
                    :src="activeVariant(product).image"
                    :alt="`${product.name} - ${activeVariant(product).color}`"
                    loading="lazy"
                    :initial="{ opacity: 0, scale: 0.96 }"
                    :animate="{ opacity: 1, scale: 1 }"
                    :exit="{ opacity: 0, scale: 0.96 }"
                    :transition="{ duration: 0.22, ease: 'easeOut' }"
                    class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-500 select-none"
                  />
                </AnimatePresence>
              </router-link>

              <!-- Quick-Add EU Size Overlay (Respects SKU Stock > 0) -->
              <!-- NOTE [AUTH-GUARD]: Activate login modal popup here when !authStore.isAuthenticated during Backend Phase -->
              <div
                class="absolute inset-x-2.5 bottom-2.5 bg-white/95 backdrop-blur-md rounded-xl p-2.5 border border-black/[0.06] shadow-md translate-y-[120%] opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 z-20"
              >
                <div class="flex items-center justify-between mb-1.5 px-0.5">
                  <span class="text-[10px] font-bold tracking-[0.12em] uppercase text-neutral-500">
                    Quick Add &mdash; EU
                  </span>
                  <span class="text-[10px] text-neutral-400">{{ product.category }}</span>
                </div>
                <div class="flex flex-wrap gap-1">
                  <button
                    v-for="sizeObj in product.sizes"
                    :key="sizeObj.eu"
                    type="button"
                    :disabled="sizeObj.stock === 0"
                    @click="quickAddToCart(product, sizeObj)"
                    class="min-w-[34px] flex-1 py-1 rounded-md text-[11px] font-semibold transition-colors"
                    :class="
                      sizeObj.stock === 0
                        ? 'text-neutral-300 line-through cursor-not-allowed bg-neutral-50'
                        : 'text-[#212121] hover:bg-[#212121] hover:text-white bg-neutral-100/85 cursor-pointer'
                    "
                    :title="sizeObj.stock === 0 ? 'Out of stock' : `${sizeObj.stock} pairs left`"
                  >
                    {{ sizeObj.eu }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Product Details: Brand, Title, Selected Color, Swatches & Price -->
            <div class="pt-1">
              <div class="flex items-center justify-between text-[10px] font-bold tracking-[0.14em] uppercase text-neutral-400 mb-0.5">
                <span>{{ product.brand }}</span>
                <span>{{ product.category }}</span>
              </div>

              <router-link :to="`/products/${product.slug}`" class="block group-hover:opacity-75 transition-opacity">
                <h2 class="text-xs font-bold tracking-[0.04em] uppercase text-[#212121] line-clamp-1">
                  {{ product.name }}
                </h2>
              </router-link>
              <p class="text-xs text-neutral-500 mt-0.5">
                {{ activeVariant(product).color }}
              </p>

              <div class="flex items-center justify-between mt-3.5">
                <!-- Interactive Color Swatches -->
                <div class="flex items-center gap-2">
                  <button
                    v-for="(variant, vIdx) in product.variants"
                    :key="variant.color"
                    type="button"
                    @click="selectedVariantIndex[product.id] = vIdx"
                    class="w-5 h-5 rounded-full p-[2px] flex items-center justify-center transition-all cursor-pointer"
                    :class="
                      currentVariantIdx(product) === vIdx
                        ? 'ring-1 ring-[#212121]'
                        : 'ring-1 ring-neutral-300 hover:ring-neutral-500'
                    "
                    :title="variant.color"
                    :aria-label="`Select ${variant.color}`"
                  >
                    <span
                      class="w-full h-full rounded-full border border-black/10"
                      :style="{ backgroundColor: variant.hex }"
                    ></span>
                  </button>
                </div>

                <!-- Formatted Price -->
                <span class="text-xs font-bold text-[#212121]">
                  {{ formatRupiah(product.price) }}
                </span>
              </div>

              <!-- View Detail Product Button -->
              <router-link
                :to="`/products/${product.slug}`"
                class="mt-4 w-full py-2.5 px-4 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-[11px] font-bold tracking-[0.13em] uppercase text-center transition-colors block"
              >
                View Detail Product
              </router-link>
            </div>
          </motion.article>
        </div>

        <!-- Pagination Controls -->
        <div
          v-if="totalPages > 1"
          class="mt-10 flex items-center justify-center gap-2"
        >
          <button
            type="button"
            :disabled="currentPage === 1"
            @click="changePage(currentPage - 1)"
            class="w-9 h-9 rounded-full bg-white border border-black/10 flex items-center justify-center text-[#212121] disabled:opacity-35 hover:bg-[#212121] hover:text-white transition-colors cursor-pointer disabled:cursor-not-allowed"
            aria-label="Previous page"
          >
            <ChevronLeft class="w-4 h-4" />
          </button>

          <button
            v-for="page in totalPages"
            :key="page"
            type="button"
            @click="changePage(page)"
            class="w-9 h-9 rounded-full text-xs font-bold transition-colors cursor-pointer"
            :class="
              currentPage === page
                ? 'bg-[#212121] text-white'
                : 'bg-white border border-black/10 text-[#212121] hover:border-[#212121]'
            "
          >
            {{ page }}
          </button>

          <button
            type="button"
            :disabled="currentPage === totalPages"
            @click="changePage(currentPage + 1)"
            class="w-9 h-9 rounded-full bg-white border border-black/10 flex items-center justify-center text-[#212121] disabled:opacity-35 hover:bg-[#212121] hover:text-white transition-colors cursor-pointer disabled:cursor-not-allowed"
            aria-label="Next page"
          >
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Filter Bottom Sheet / Drawer -->
    <AnimatePresence>
      <motion.div
        v-if="mobileFilterOpen"
        :initial="{ opacity: 0 }"
        :animate="{ opacity: 1 }"
        :exit="{ opacity: 0 }"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs lg:hidden flex items-end justify-center"
        @click.self="mobileFilterOpen = false"
      >
        <motion.div
          data-lenis-prevent
          :initial="{ y: '100%' }"
          :animate="{ y: 0 }"
          :exit="{ y: '100%' }"
          :transition="{ type: 'spring', stiffness: 340, damping: 32 }"
          class="bg-[#f5f4f0] w-full max-h-[85vh] rounded-t-3xl flex flex-col overflow-hidden shadow-2xl"
        >
          <!-- Drawer Header -->
          <div class="bg-white px-6 py-4 border-b border-neutral-200 flex items-center justify-between shrink-0">
            <span class="text-xs font-bold tracking-[0.16em] uppercase text-[#212121]">
              Filter Sneakers
            </span>
            <button
              type="button"
              @click="mobileFilterOpen = false"
              class="p-1.5 rounded-full hover:bg-neutral-100 text-[#212121] cursor-pointer"
              aria-label="Close filters"
            >
              <X class="w-4 h-4" />
            </button>
          </div>

          <!-- Scrollable Filter Content -->
          <div class="p-6 overflow-y-auto space-y-6 flex-1 bg-white">
            <!-- Gender -->
            <div class="space-y-2.5">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Gender</h4>
              <div class="grid grid-cols-3 gap-2 bg-[#f5f4f0] p-1 rounded-xl">
                <button
                  v-for="g in genderOptions"
                  :key="g.value"
                  type="button"
                  @click="setGenderFilter(g.value)"
                  class="py-2 rounded-lg text-xs font-bold uppercase"
                  :class="
                    selectedGender === g.value
                      ? 'bg-[#212121] text-white'
                      : 'text-neutral-600'
                  "
                >
                  {{ g.label }}
                </button>
              </div>
            </div>

            <!-- Brand -->
            <div class="space-y-3">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Brand</h4>
              <div class="grid grid-cols-2 gap-2.5">
                <label
                  v-for="brand in FILTER_BRANDS"
                  :key="brand"
                  class="flex items-center gap-2 text-xs text-neutral-700"
                >
                  <input
                    v-model="selectedBrands"
                    type="checkbox"
                    :value="brand"
                    class="w-4 h-4 rounded accent-[#212121]"
                  />
                  <span>{{ brand }}</span>
                </label>
              </div>
            </div>

            <!-- Category -->
            <div class="space-y-3">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Tipe / Kategori</h4>
              <div class="flex flex-wrap gap-2">
                <button
                  v-for="cat in FILTER_CATEGORIES"
                  :key="cat"
                  type="button"
                  @click="toggleArrayItem(selectedCategories, cat)"
                  class="px-3.5 py-1.5 rounded-full text-xs font-semibold border"
                  :class="
                    selectedCategories.includes(cat)
                      ? 'bg-[#212121] text-white border-[#212121]'
                      : 'bg-[#f5f4f0] text-neutral-700 border-transparent'
                  "
                >
                  {{ cat }}
                </button>
              </div>
            </div>

            <!-- Color -->
            <div class="space-y-3">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Warna</h4>
              <div class="flex flex-wrap gap-3">
                <button
                  v-for="color in FILTER_COLORS"
                  :key="color.name"
                  type="button"
                  @click="toggleColorFilter(color.name)"
                  class="w-8 h-8 rounded-full p-[2.5px] flex items-center justify-center"
                  :class="
                    selectedColors.includes(color.name)
                      ? 'ring-2 ring-[#212121]'
                      : 'ring-1 ring-neutral-300'
                  "
                >
                  <span
                    class="w-full h-full rounded-full border border-black/10"
                    :style="{ backgroundColor: color.hex }"
                  ></span>
                </button>
              </div>
            </div>

            <!-- Size -->
            <div class="space-y-3">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Ukuran (EU)</h4>
              <div class="grid grid-cols-5 gap-2">
                <button
                  v-for="eu in FILTER_EU_SIZES"
                  :key="eu"
                  type="button"
                  @click="toggleArrayItem(selectedSizes, eu)"
                  class="py-2 rounded-lg text-xs font-semibold border"
                  :class="
                    selectedSizes.includes(eu)
                      ? 'bg-[#212121] text-white border-[#212121]'
                      : 'bg-[#f8f7f4] text-[#212121] border-neutral-200'
                  "
                >
                  {{ eu }}
                </button>
              </div>
            </div>

            <!-- Price -->
            <div class="space-y-3">
              <h4 class="text-[11px] font-bold tracking-[0.15em] uppercase text-[#212121]">Rentang Harga</h4>
              <div class="space-y-2">
                <button
                  v-for="preset in pricePresets"
                  :key="preset.id"
                  type="button"
                  @click="applyPricePreset(preset)"
                  class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-medium"
                  :class="
                    activePricePreset === preset.id
                      ? 'bg-[#212121] text-white font-semibold'
                      : 'bg-[#f8f7f4] text-neutral-700'
                  "
                >
                  {{ preset.label }}
                </button>
              </div>
            </div>
          </div>

          <!-- Sticky Drawer Footer -->
          <div class="bg-white p-4 border-t border-neutral-200 grid grid-cols-2 gap-3 shrink-0">
            <button
              type="button"
              @click="resetAllFilters"
              class="py-3 rounded-full border border-[#212121] text-[#212121] text-xs font-bold tracking-[0.12em] uppercase cursor-pointer"
            >
              Reset
            </button>
            <button
              type="button"
              @click="mobileFilterOpen = false"
              class="py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-[0.12em] uppercase cursor-pointer"
            >
              Show ({{ totalResults }})
            </button>
          </div>
        </motion.div>
      </motion.div>
    </AnimatePresence>

    <!-- Floating Feedback Toast (Top-Center) -->
    <Teleport to="body">
      <div class="fixed top-6 inset-x-0 z-[80] flex justify-center px-4 pointer-events-none">
        <Transition
          enter-active-class="transition-all duration-250 ease-out"
          enter-from-class="opacity-0 -translate-y-4 scale-95"
          enter-to-class="opacity-100 translate-y-0 scale-100"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 translate-y-0 scale-100"
          leave-to-class="opacity-0 -translate-y-3 scale-95"
        >
          <div
            v-if="toastText"
            class="pointer-events-auto w-full max-w-md bg-[#212121] text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-white/15 text-sm font-semibold tracking-wide flex items-center justify-between gap-3"
          >
            <div class="flex items-center gap-3 min-w-0">
              <CircleCheck class="w-5 h-5 text-emerald-400 shrink-0" :stroke-width="2" />
              <span class="leading-snug">{{ toastText }}</span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
              <router-link
                v-if="toastShowBagLink"
                to="/cart"
                class="px-3 py-1 rounded-full bg-white text-[#212121] text-xs font-bold hover:bg-neutral-200 transition-colors"
              >
                View Bag
              </router-link>
              <button
                type="button"
                @click="toastText = ''"
                class="p-1 rounded-full text-neutral-400 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                aria-label="Tutup notifikasi"
              >
                <X class="w-4 h-4" />
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { motion, AnimatePresence } from 'motion-v';
import { SlidersHorizontal, ChevronDown, ChevronLeft, ChevronRight, CircleCheck, Heart, X } from '../icons';
import { useCartStore } from '../stores/cart';
import { useWishlistStore } from '../stores/wishlist';
import WordReveal from '../components/animations/WordReveal.vue';
import api from '../services/api';
import {
  FILTER_BRANDS as DEFAULT_BRANDS,
  FILTER_CATEGORIES as DEFAULT_CATEGORIES,
  FILTER_COLORS,
  FILTER_EU_SIZES,
} from '../data/sneakers';
import { formatRupiah } from '../utils/formatters';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();

const ITEMS_PER_PAGE = 9;

const catalogTopRef = ref(null);
const desktopSidebarOpen = ref(true);
const mobileFilterOpen = ref(false);

// Dynamic API Data
const FILTER_BRANDS = ref([...DEFAULT_BRANDS]);
const FILTER_CATEGORIES = ref([...DEFAULT_CATEGORIES]);
const brandCountsMap = ref({});
const paginatedSneakers = ref([]);
const totalResults = ref(0);
const totalPages = ref(1);
const isLoading = ref(true);

// Filter & Sort States
const selectedGender = ref('all');
const onlyNewArrivals = ref(false);
const searchQuery = ref('');
const selectedBrands = ref([]);
const selectedCategories = ref([]);
const selectedColors = ref([]);
const selectedSizes = ref([]);
const minPrice = ref(null);
const maxPrice = ref(null);
const activePricePreset = ref('all');
const sortBy = ref('newest');
const currentPage = ref(1);

// Interactive Card States
const selectedVariantIndex = reactive({});
const wishlistedIds = computed(() => wishlistStore.ids);
const toastText = ref('');
const toastShowBagLink = ref(true);
let toastTimer = null;
let fetchTimer = null;

const genderOptions = [
  { label: 'All', value: 'all' },
  { label: 'Men', value: 'men' },
  { label: 'Women', value: 'women' },
];

const pricePresets = [
  { id: 'all', label: 'Semua Harga', min: null, max: null },
  { id: 'under_1500', label: 'Di bawah Rp 1.500.000', min: null, max: 1500000 },
  { id: '1500_2200', label: 'Rp 1.500.000 – Rp 2.200.000', min: 1500000, max: 2200000 },
  { id: 'above_2200', label: 'Di atas Rp 2.200.000', min: 2200000, max: null },
];

async function fetchFilterMeta() {
  try {
    const [brandsRes, catsRes] = await Promise.all([
      api.get('/brands'),
      api.get('/categories'),
    ]);
    const brandRows = brandsRes.data?.data || [];
    if (brandRows.length > 0) {
      FILTER_BRANDS.value = brandRows.map((b) => b.name);
      const counts = {};
      brandRows.forEach((b) => {
        counts[b.name] = b.products_count ?? 0;
      });
      brandCountsMap.value = counts;
    }
    const catRows = catsRes.data?.data || [];
    if (catRows.length > 0) {
      FILTER_CATEGORIES.value = catRows.map((c) => c.name);
    }
  } catch {
    // keep default filter lists on error
  }
}

async function fetchProducts() {
  isLoading.value = true;
  try {
    const params = {
      page: currentPage.value,
      limit: ITEMS_PER_PAGE,
      sort: sortBy.value,
    };

    if (route.query.collection === 'wishlist') {
      params.collection = 'wishlist';
    } else if (onlyNewArrivals.value) {
      params.collection = 'new';
    }

    if (selectedGender.value !== 'all') {
      params.gender = selectedGender.value;
    }
    if (searchQuery.value.trim()) {
      params.q = searchQuery.value.trim();
    }
    if (selectedBrands.value.length > 0) {
      params.brand = selectedBrands.value.join(',');
    }
    if (selectedCategories.value.length > 0) {
      params.category = selectedCategories.value.join(',');
    }
    if (selectedColors.value.length > 0) {
      params.color = selectedColors.value.join(',');
    }
    if (selectedSizes.value.length > 0) {
      params.size = selectedSizes.value.join(',');
    }
    if (typeof minPrice.value === 'number' && !Number.isNaN(minPrice.value) && minPrice.value > 0) {
      params.minPrice = minPrice.value;
    }
    if (typeof maxPrice.value === 'number' && !Number.isNaN(maxPrice.value) && maxPrice.value > 0) {
      params.maxPrice = maxPrice.value;
    }

    const response = await api.get('/products', { params });
    const rows = response.data?.data || [];
    const meta = response.data?.meta || {};

    paginatedSneakers.value = rows;
    totalResults.value = meta.total ?? rows.length;
    totalPages.value = meta.last_page ?? 1;

    // Align displayed colorway swatch when a color filter is active
    if (selectedColors.value.length > 0) {
      const targetColor = selectedColors.value[selectedColors.value.length - 1];
      rows.forEach((product) => {
        const matchIdx = product.variants.findIndex((v) => v.colorGroup === targetColor);
        if (matchIdx !== -1) {
          selectedVariantIndex[product.id] = matchIdx;
        }
      });
    }
  } catch {
    paginatedSneakers.value = [];
    totalResults.value = 0;
    totalPages.value = 1;
  } finally {
    isLoading.value = false;
  }
}

function scheduleFetch(delay = 180) {
  if (fetchTimer) {
    clearTimeout(fetchTimer);
  }
  fetchTimer = setTimeout(() => {
    fetchProducts();
  }, delay);
}

// Sync URL query parameters (from Navbar, Brands page, Search, or Homepage links)
watch(
  () => route.query,
  (query) => {
    if (query.gender === 'men' || query.gender === 'women') {
      selectedGender.value = query.gender;
    } else {
      selectedGender.value = 'all';
    }

    onlyNewArrivals.value = query.collection === 'new';

    if (query.sort && ['newest', 'best_selling', 'price_asc', 'price_desc', 'rating_desc'].includes(query.sort)) {
      sortBy.value = query.sort;
    }

    if (typeof query.q === 'string') {
      searchQuery.value = query.q;
    } else if (!query.q) {
      searchQuery.value = '';
    }

    if (typeof query.brand === 'string') {
      const matchedBrand = FILTER_BRANDS.value.find(
        (b) => b.toLowerCase() === query.brand.toLowerCase()
      );
      selectedBrands.value = [matchedBrand || query.brand];
    }

    if (typeof query.category === 'string') {
      const matchedCat = FILTER_CATEGORIES.value.find(
        (c) => c.toLowerCase() === query.category.toLowerCase()
      );
      selectedCategories.value = [matchedCat || query.category];
    }

    currentPage.value = 1;
    scheduleFetch(0);
  },
  { immediate: true }
);

watch(
  [selectedGender, onlyNewArrivals, searchQuery, selectedBrands, selectedCategories, selectedColors, selectedSizes, minPrice, maxPrice, sortBy],
  () => {
    currentPage.value = 1;
    scheduleFetch(180);
  },
  { deep: true }
);

watch(currentPage, () => {
  scheduleFetch(0);
});

onMounted(() => {
  fetchFilterMeta();

  const welcomeUsername = sessionStorage.getItem('stepora_login_welcome');
  if (welcomeUsername) {
    sessionStorage.removeItem('stepora_login_welcome');
    showToast(`Selamat datang kembali, ${welcomeUsername}!`, {
      showBagLink: false,
      duration: 4000,
    });
  }
});

const pageHeading = computed(() => {
  if (route.query.collection === 'wishlist') {
    return 'Saved Favorites';
  }
  if (onlyNewArrivals.value) {
    return 'New Arrivals';
  }
  if (selectedBrands.value.length === 1 && !selectedCategories.value.length) {
    return `${selectedBrands.value[0]} Sneakers`;
  }
  if (selectedGender.value === 'men') {
    return "Men's Sneakers";
  }
  if (selectedGender.value === 'women') {
    return "Women's Sneakers";
  }
  return 'Sneakers Catalog';
});

const pageSubtitle = computed(() => {
  if (route.query.collection === 'wishlist') {
    return 'Sepatu pilihan yang sudah kamu tandai ke daftar favorit.';
  }
  if (onlyNewArrivals.value) {
    return 'Rilisan terbaru musim ini dari berbagai brand kurasi dengan ketersediaan stok ukuran real-time.';
  }
  return 'Explore curated multi-brand sneakers with real-time variant colorways and verified EU size availability.';
});

function setGenderFilter(val) {
  selectedGender.value = val;
  const nextQuery = { ...route.query };
  if (val === 'all') {
    delete nextQuery.gender;
  } else {
    nextQuery.gender = val;
  }
  router.replace({ path: '/products', query: nextQuery });
}

function toggleArrayItem(targetRefArray, item) {
  const index = targetRefArray.indexOf(item);
  if (index > -1) {
    targetRefArray.splice(index, 1);
  } else {
    targetRefArray.push(item);
  }
}

function toggleColorFilter(colorName) {
  toggleArrayItem(selectedColors.value, colorName);

  if (selectedColors.value.includes(colorName)) {
    paginatedSneakers.value.forEach((product) => {
      const matchIdx = product.variants.findIndex((v) => v.colorGroup === colorName);
      if (matchIdx !== -1) {
        selectedVariantIndex[product.id] = matchIdx;
      }
    });
  }
}

function applyPricePreset(preset) {
  activePricePreset.value = preset.id;
  minPrice.value = preset.min;
  maxPrice.value = preset.max;
}

function countByBrand(brand) {
  return brandCountsMap.value[brand] ?? 0;
}

const activeFilterCount = computed(() => {
  let count =
    selectedBrands.value.length +
    selectedCategories.value.length +
    selectedColors.value.length +
    selectedSizes.value.length;
  if (selectedGender.value !== 'all') {
    count += 1;
  }
  if (minPrice.value || maxPrice.value) {
    count += 1;
  }
  if (searchQuery.value) {
    count += 1;
  }
  return count;
});

const activeFilterChips = computed(() => {
  const chips = [];

  if (selectedGender.value !== 'all') {
    chips.push({
      key: `gender-${selectedGender.value}`,
      label: selectedGender.value === 'men' ? 'Men' : 'Women',
      remove: () => setGenderFilter('all'),
    });
  }

  if (searchQuery.value) {
    chips.push({
      key: `q-${searchQuery.value}`,
      label: `"${searchQuery.value}"`,
      remove: () => {
        searchQuery.value = '';
      },
    });
  }

  selectedBrands.value.forEach((brand) => {
    chips.push({
      key: `brand-${brand}`,
      label: brand,
      remove: () => toggleArrayItem(selectedBrands.value, brand),
    });
  });

  selectedCategories.value.forEach((cat) => {
    chips.push({
      key: `cat-${cat}`,
      label: cat,
      remove: () => toggleArrayItem(selectedCategories.value, cat),
    });
  });

  selectedColors.value.forEach((col) => {
    chips.push({
      key: `col-${col}`,
      label: col,
      remove: () => toggleColorFilter(col),
    });
  });

  selectedSizes.value.forEach((eu) => {
    chips.push({
      key: `eu-${eu}`,
      label: `EU ${eu}`,
      remove: () => toggleArrayItem(selectedSizes.value, eu),
    });
  });

  if (minPrice.value || maxPrice.value) {
    chips.push({
      key: 'price-range',
      label: `${minPrice.value ? formatRupiah(minPrice.value) : 'Rp 0'} – ${maxPrice.value ? formatRupiah(maxPrice.value) : 'Max'}`,
      remove: () => {
        minPrice.value = null;
        maxPrice.value = null;
        activePricePreset.value = 'all';
      },
    });
  }

  return chips;
});

function resetAllFilters() {
  searchQuery.value = '';
  selectedBrands.value = [];
  selectedCategories.value = [];
  selectedColors.value = [];
  selectedSizes.value = [];
  minPrice.value = null;
  maxPrice.value = null;
  activePricePreset.value = 'all';
  selectedGender.value = 'all';
  onlyNewArrivals.value = false;
  currentPage.value = 1;
  router.replace({ path: '/products' });
}

function currentVariantIdx(product) {
  return selectedVariantIndex[product.id] ?? 0;
}

function activeVariant(product) {
  return product.variants[currentVariantIdx(product)] || product.variants[0];
}

async function toggleWishlist(product) {
  try {
    const added = await wishlistStore.toggle(product.id);
    showToast(
      added ? `Saved ${product.name} to favorites` : `Removed ${product.name} from favorites`
    );
    if (route.query.collection === 'wishlist' && !added) {
      fetchProducts();
    }
  } catch {
    showToast('Gagal memperbarui daftar favorit.');
  }
}

async function quickAddToCart(product, sizeObj) {
  if (sizeObj.stock <= 0) {
    return;
  }
  const variant = activeVariant(product);
  const matchedSku = (product.skuMatrix || []).find(
    (row) =>
      row.color === variant.color &&
      Number(row.size) === Number(sizeObj.eu) &&
      row.stock > 0
  ) || (product.skuMatrix || []).find(
    (row) => Number(row.size) === Number(sizeObj.eu) && row.stock > 0
  );

  const result = await cartStore.addItem(
    {
      id: product.id,
      slug: product.slug,
      name: product.name,
      brand: product.brand,
      price: product.price,
      image: variant.image,
      raw_color: variant.color,
    },
    sizeObj.eu,
    variant.color,
    1,
    matchedSku?.id || null
  );

  if (result.ok) {
    showToast(`Added ${product.name} (${variant.color}, EU ${sizeObj.eu})`);
  } else {
    showToast(result.message || 'Stok tidak mencukupi.');
  }
}

function showToast(msg, options = {}) {
  const { showBagLink = true, duration = 3000 } = options;
  toastText.value = msg;
  toastShowBagLink.value = showBagLink;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, duration);
}

function changePage(page) {
  currentPage.value = page;
  catalogTopRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
