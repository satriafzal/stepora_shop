<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
      <!-- Sticky Modal Header -->
      <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
        <div>
          <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
            {{ isEditMode ? 'EDIT PRODUK & VARIAN' : 'PRODUK BARU' }}
          </p>
          <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] uppercase mt-0.5">
            {{ form.name || 'Tambah Sneakers Baru' }}
          </h2>
        </div>

        <button
          type="button"
          @click="closeModal"
          class="p-2 rounded-full hover:bg-neutral-100 text-neutral-500 transition-colors cursor-pointer"
          aria-label="Tutup modal"
        >
          <X class="w-4 h-4" />
        </button>
      </div>

      <!-- Modal Tabs -->
      <div class="px-6 pt-3 border-b border-neutral-100 flex items-center gap-2 overflow-x-auto bg-[#faf9f6] shrink-0">
        <button
          v-for="tab in tabs"
          :key="tab.key"
          type="button"
          @click="activeTab = tab.key"
          class="px-4 py-2.5 text-xs font-bold tracking-wider uppercase border-b-2 transition-colors whitespace-nowrap cursor-pointer"
          :class="
            activeTab === tab.key
              ? 'border-[#212121] text-[#212121]'
              : 'border-transparent text-neutral-400 hover:text-[#212121]'
          "
        >
          {{ tab.label }}
          <span
            v-if="tab.count !== undefined"
            class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px]"
            :class="activeTab === tab.key ? 'bg-[#212121] text-white' : 'bg-neutral-200/80 text-neutral-600'"
          >
            {{ tab.count }}
          </span>
        </button>
      </div>

      <!-- Modal Body -->
      <form id="admin-product-form" @submit.prevent="handleSave" class="flex-1 overflow-y-auto p-6 space-y-6">
        <div
          v-if="errorMessage"
          class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-700"
        >
          {{ errorMessage }}
        </div>
        <!-- TAB 1: INFORMASI PRODUK -->
        <div v-show="activeTab === 'info'" class="space-y-5">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Nama Sneakers <span class="text-red-500">*</span>
              </label>
              <input
                v-model.trim="form.name"
                type="text"
                required
                @input="onNameInput"
                placeholder="cth: MEN'S AERO CRUISER SLIP ON"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Slug URL
              </label>
              <input
                v-model.trim="form.slug"
                type="text"
                @input="slugTouched = true"
                placeholder="otomatis-dari-nama-produk"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-mono text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Brand
              </label>
              <select
                v-model="form.brand"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              >
                <option v-for="brand in brandOptions" :key="brand" :value="brand">
                  {{ brand }}
                </option>
              </select>
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Kategori / Tipe
              </label>
              <select
                v-model="form.category"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              >
                <option v-for="cat in categoryOptions" :key="cat" :value="cat">
                  {{ cat }}
                </option>
              </select>
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Gender
              </label>
              <select
                v-model="form.gender"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              >
                <option value="men">Men</option>
                <option value="women">Women</option>
                <option value="unisex">Unisex</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Harga Dasar (Rp) <span class="text-red-500">*</span>
              </label>
              <input
                v-model.number="form.price"
                type="number"
                min="0"
                step="1000"
                required
                placeholder="1499000"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-semibold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Status Visibilitas
              </label>
              <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                <button
                  type="button"
                  @click="form.is_active = true"
                  class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                  :class="
                    form.is_active
                      ? 'bg-[#212121] text-white border-[#212121]'
                      : 'bg-[#f8f7f4] text-neutral-500 border-neutral-200 hover:border-neutral-300'
                  "
                >
                  Aktif (Tampil)
                </button>
                <button
                  type="button"
                  @click="form.is_active = false"
                  class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                  :class="
                    !form.is_active
                      ? 'bg-neutral-700 text-white border-neutral-700'
                      : 'bg-[#f8f7f4] text-neutral-500 border-neutral-200 hover:border-neutral-300'
                  "
                >
                  Arsip (Disembunyikan)
                </button>
              </div>
            </div>
          </div>

          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Deskripsi Produk
            </label>
            <textarea
              v-model.trim="form.description"
              rows="3"
              placeholder="Jelaskan kenyamanan, siluet desain, dan keunggulan sepatu ini..."
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            ></textarea>
          </div>

          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Informasi Material
            </label>
            <textarea
              v-model.trim="form.materialInfo"
              rows="2"
              placeholder="cth: Upper: Organic Cotton Canvas • Midsole: SweetFoam® • Outsole: Natural Rubber"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            ></textarea>
          </div>
        </div>

        <!-- TAB 2: GALERI FOTO -->
        <div v-show="activeTab === 'gallery'" class="space-y-5">
          <!-- Add Image Controls -->
          <div class="p-4 rounded-2xl bg-[#f5f4f0] space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#212121]">
                  Tambah Foto Produk
                </p>
                <p class="text-[11px] text-neutral-500">
                  Masukkan URL foto atau upload gambar dari perangkat, lalu kaitkan dengan warna varian.
                </p>
              </div>

              <label class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white border border-neutral-300 hover:border-[#212121] text-[11px] font-bold uppercase tracking-wider text-[#212121] cursor-pointer self-start sm:self-auto transition-colors">
                <Upload class="w-3.5 h-3.5" />
                <span>Upload File</span>
                <input
                  type="file"
                  accept="image/*"
                  multiple
                  class="hidden"
                  @change="handleFileUpload"
                />
              </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
              <input
                v-model.trim="newImageUrl"
                type="text"
                placeholder="https://images.unsplash.com/..."
                class="sm:col-span-6 px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
              />
              <input
                v-model.trim="newImageColorTag"
                type="text"
                placeholder="Tag warna (cth: Warm White)"
                class="sm:col-span-4 px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
              />
              <button
                type="button"
                @click="addImageByUrl"
                class="sm:col-span-2 py-2.5 px-4 rounded-xl bg-[#212121] text-white text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                + Tambah
              </button>
            </div>
          </div>

          <!-- Gallery Grid -->
          <div v-if="form.gallery.length === 0" class="py-12 text-center rounded-2xl border border-dashed border-neutral-300 space-y-1">
            <p class="text-xs font-bold text-[#212121] uppercase">Belum Ada Foto Produk</p>
            <p class="text-xs text-neutral-500">Tambahkan minimal satu foto melalui URL atau tombol Upload File di atas.</p>
          </div>

          <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
            <div
              v-for="(img, idx) in form.gallery"
              :key="img.id"
              class="rounded-2xl border overflow-hidden bg-white flex flex-col transition-all"
              :class="img.is_primary ? 'border-[#212121] ring-1 ring-[#212121]' : 'border-neutral-200'"
            >
              <div class="relative aspect-square bg-[#f5f4f0]">
                <img
                  :src="img.image_url"
                  :alt="img.color_tag || 'Preview produk'"
                  class="w-full h-full object-cover"
                />

                <span
                  v-if="img.is_primary"
                  class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-[#212121] text-white text-[9px] font-bold uppercase tracking-wider"
                >
                  Utama
                </span>

                <button
                  type="button"
                  @click="removeImage(idx)"
                  class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 hover:bg-red-600 text-neutral-600 hover:text-white flex items-center justify-center shadow-xs transition-colors cursor-pointer"
                  title="Hapus foto"
                >
                  <Trash2 class="w-3.5 h-3.5" />
                </button>
              </div>

              <div class="p-2.5 space-y-2">
                <input
                  v-model.trim="img.color_tag"
                  type="text"
                  placeholder="Tag warna"
                  class="w-full px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 text-[11px] text-[#212121] focus:outline-none focus:border-[#212121]"
                />
                <button
                  type="button"
                  @click="setPrimaryImage(idx)"
                  class="w-full py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider flex items-center justify-center gap-1 transition-colors cursor-pointer"
                  :class="
                    img.is_primary
                      ? 'bg-[#212121] text-white'
                      : 'bg-[#f5f4f0] text-neutral-600 hover:bg-neutral-200'
                  "
                >
                  <Star class="w-3 h-3" :class="img.is_primary ? 'fill-white' : ''" />
                  <span>{{ img.is_primary ? 'Foto Utama' : 'Jadikan Utama' }}</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 3: MATRIX VARIAN SKU -->
        <div v-show="activeTab === 'variants'" class="space-y-5">
          <!-- Quick SKU Matrix Builder -->
          <div class="p-4 sm:p-5 rounded-2xl bg-[#f5f4f0] space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#212121]">
                  SKU Matrix Builder
                </p>
                <p class="text-[11px] text-neutral-500">
                  Pilih kombinasi Tipe + Warna + beberapa Ukuran EU sekaligus untuk men-generate baris SKU otomatis.
                </p>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-white text-[#212121] self-start sm:self-auto">
                {{ builder.sizes.length }} Ukuran Dipilih
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
              <div class="sm:col-span-4 space-y-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-500">Tipe Varian</label>
                <select
                  v-model="builder.typeVariant"
                  class="w-full px-3 py-2 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                >
                  <option value="Standard Fit">Standard Fit</option>
                  <option value="Wide Fit">Wide Fit</option>
                  <option value="Water-Repellent">Water-Repellent</option>
                </select>
              </div>

              <div class="sm:col-span-4 space-y-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-500">Nama Warna</label>
                <input
                  v-model.trim="builder.color"
                  type="text"
                  placeholder="cth: Warm White"
                  class="w-full px-3 py-2 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                />
              </div>

              <div class="sm:col-span-2 space-y-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-500">Hex Warna</label>
                <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-white border border-neutral-200">
                  <input v-model="builder.colorHex" type="color" class="w-5 h-5 rounded cursor-pointer border-0 p-0 bg-transparent" />
                  <span class="text-[11px] font-mono text-neutral-600 uppercase">{{ builder.colorHex }}</span>
                </div>
              </div>

              <div class="sm:col-span-2 space-y-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-500">Stok Awal</label>
                <input
                  v-model.number="builder.initialStock"
                  type="number"
                  min="0"
                  class="w-full px-3 py-2 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                />
              </div>
            </div>

            <!-- Multi-Select EU Size Chips -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-[10px] font-bold uppercase tracking-wider text-neutral-500">
                  Pilih Ukuran EU
                </label>
                <button
                  type="button"
                  @click="toggleAllBuilderSizes"
                  class="text-[11px] font-semibold text-[#212121] underline underline-offset-4 cursor-pointer"
                >
                  {{ builder.sizes.length === FILTER_EU_SIZES.length ? 'Hapus Semua' : 'Pilih Semua (36–45)' }}
                </button>
              </div>
              <div class="flex flex-wrap gap-1.5">
                <button
                  v-for="sz in FILTER_EU_SIZES"
                  :key="sz"
                  type="button"
                  @click="toggleBuilderSize(sz)"
                  class="px-3 py-1.5 rounded-full text-xs font-bold border transition-colors cursor-pointer"
                  :class="
                    builder.sizes.includes(sz)
                      ? 'bg-[#212121] text-white border-[#212121]'
                      : 'bg-white text-neutral-600 border-neutral-200 hover:border-[#212121]'
                  "
                >
                  EU {{ sz }}
                </button>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
              <p v-if="builderFeedback" class="text-xs font-medium text-emerald-700">
                {{ builderFeedback }}
              </p>
              <span v-else class="text-[11px] text-neutral-500">
                Kombinasi yang sudah ada di tabel tidak akan diduplikasi.
              </span>

              <button
                type="button"
                @click="generateMatrixVariants"
                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                <Plus class="w-3.5 h-3.5" />
                <span>Generate Varian</span>
              </button>
            </div>
          </div>

          <!-- Bulk Stock Update Bar -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3 rounded-xl border border-neutral-200 bg-white">
            <div>
              <p class="text-xs font-bold text-[#212121] uppercase">Bulk Stock Update</p>
              <p class="text-[11px] text-neutral-500">Terapkan jumlah stok seragam ke seluruh baris varian di bawah.</p>
            </div>

            <div class="flex items-center gap-2">
              <input
                v-model.number="bulkStockValue"
                type="number"
                min="0"
                class="w-24 px-3 py-1.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-bold text-[#212121] focus:outline-none focus:border-[#212121]"
              />
              <button
                type="button"
                @click="applyBulkStock"
                class="px-4 py-1.5 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-[11px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
              >
                Terapkan ke Semua
              </button>
            </div>
          </div>

          <!-- Editable Matrix Table -->
          <div v-if="form.variantMatrix.length === 0" class="py-10 text-center rounded-2xl border border-dashed border-neutral-300 space-y-1">
            <p class="text-xs font-bold text-[#212121] uppercase">Belum Ada Varian SKU</p>
            <p class="text-xs text-neutral-500">Gunakan SKU Matrix Builder di atas untuk membuat kombinasi varian.</p>
          </div>

          <div v-else class="overflow-x-auto border border-neutral-200/80 rounded-2xl">
            <table class="w-full text-left text-xs">
              <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                <tr>
                  <th class="py-3 px-3">SKU</th>
                  <th class="py-3 px-3">Tipe</th>
                  <th class="py-3 px-3">Warna</th>
                  <th class="py-3 px-3 w-20">EU</th>
                  <th class="py-3 px-3 w-32">+ Harga (Rp)</th>
                  <th class="py-3 px-3 w-24">Stok</th>
                  <th class="py-3 px-3 text-right w-14">Hapus</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-neutral-100 bg-white">
                <tr v-for="(variant, idx) in form.variantMatrix" :key="variant.id">
                  <td class="py-2.5 px-3">
                    <input
                      v-model.trim="variant.sku"
                      type="text"
                      class="w-full min-w-[165px] px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 font-mono text-[11px] text-[#212121] focus:outline-none focus:border-[#212121]"
                    />
                  </td>
                  <td class="py-2.5 px-3">
                    <input
                      v-model.trim="variant.type_variant"
                      type="text"
                      class="w-full min-w-[110px] px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                    />
                  </td>
                  <td class="py-2.5 px-3">
                    <div class="flex items-center gap-2 min-w-[125px]">
                      <span
                        class="w-4 h-4 rounded-full border border-black/15 shrink-0"
                        :style="{ backgroundColor: variant.color_hex || '#EAE5DC' }"
                      ></span>
                      <input
                        v-model.trim="variant.color"
                        type="text"
                        class="w-full px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                      />
                    </div>
                  </td>
                  <td class="py-2.5 px-3">
                    <input
                      v-model.number="variant.size"
                      type="number"
                      min="35"
                      max="47"
                      class="w-16 px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 text-xs font-bold text-[#212121] focus:outline-none focus:border-[#212121]"
                    />
                  </td>
                  <td class="py-2.5 px-3">
                    <input
                      v-model.number="variant.price_adjustment"
                      type="number"
                      step="10000"
                      class="w-28 px-2.5 py-1.5 rounded-lg bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
                    />
                  </td>
                  <td class="py-2.5 px-3">
                    <input
                      v-model.number="variant.stock"
                      type="number"
                      min="0"
                      class="w-20 px-2.5 py-1.5 rounded-lg border text-xs font-bold focus:outline-none focus:border-[#212121]"
                      :class="
                        variant.stock === 0
                          ? 'bg-red-50 border-red-200 text-red-700'
                          : variant.stock <= 5
                            ? 'bg-amber-50 border-amber-200 text-amber-800'
                            : 'bg-[#f8f7f4] border-neutral-200 text-[#212121]'
                      "
                    />
                  </td>
                  <td class="py-2.5 px-3 text-right">
                    <button
                      type="button"
                      @click="removeVariantRow(idx)"
                      class="p-1.5 rounded-lg text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                      title="Hapus baris varian"
                    >
                      <Trash2 class="w-3.5 h-3.5" />
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </form>

      <!-- Sticky Modal Footer -->
      <div class="px-6 py-4 border-t border-neutral-100 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
        <p class="text-[11px] text-neutral-500">
          Total <strong class="text-[#212121]">{{ form.variantMatrix.length }} SKU</strong> &bull;
          <strong class="text-[#212121]">{{ totalFormStock }}</strong> pasang stok tersedia
        </p>

        <div class="flex items-center gap-2.5">
          <button
            type="button"
            @click="closeModal"
            class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold tracking-wider uppercase text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
          >
            Batal
          </button>
          <button
            type="submit"
            form="admin-product-form"
            :disabled="saving"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 disabled:opacity-50 transition-colors cursor-pointer"
          >
            {{ saving ? 'Menyimpan...' : isEditMode ? 'Simpan Perubahan' : 'Simpan Produk' }}
          </button>
        </div>
      </div>
    </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue';
import { Plus, Star, Trash2, Upload, X } from '../../icons';
import { FILTER_BRANDS, FILTER_CATEGORIES, FILTER_EU_SIZES } from '../../data/sneakers';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  product: {
    type: Object,
    default: null,
  },
  initialTab: {
    type: String,
    default: 'info',
  },
  brands: {
    type: Array,
    default: () => [],
  },
  categories: {
    type: Array,
    default: () => [],
  },
  saving: {
    type: Boolean,
    default: false,
  },
  errorMessage: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['update:modelValue', 'save']);

const brandOptions = computed(() =>
  props.brands.length > 0 ? props.brands : FILTER_BRANDS
);
const categoryOptions = computed(() =>
  props.categories.length > 0 ? props.categories : FILTER_CATEGORIES
);

const activeTab = ref('info');
const slugTouched = ref(false);
const newImageUrl = ref('');
const newImageColorTag = ref('');
const bulkStockValue = ref(10);
const builderFeedback = ref('');

const form = reactive({
  id: null,
  name: '',
  slug: '',
  brand: FILTER_BRANDS[0],
  category: FILTER_CATEGORIES[0],
  gender: 'men',
  price: 1499000,
  is_active: true,
  description: '',
  materialInfo: '',
  gallery: [],
  variantMatrix: [],
});

const builder = reactive({
  typeVariant: 'Standard Fit',
  color: 'Warm White',
  colorHex: '#EAE5DC',
  initialStock: 8,
  sizes: [39, 40, 41, 42, 43],
});

const isEditMode = computed(() => Boolean(props.product?.id));

const tabs = computed(() => [
  { key: 'info', label: 'Informasi Produk' },
  { key: 'gallery', label: 'Galeri Foto', count: form.gallery.length },
  { key: 'variants', label: 'Matrix Varian SKU', count: form.variantMatrix.length },
]);

const totalFormStock = computed(() =>
  form.variantMatrix.reduce((sum, item) => sum + Math.max(0, Number(item.stock) || 0), 0)
);

function slugify(text) {
  return String(text || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function onNameInput() {
  if (!isEditMode.value && !slugTouched.value) {
    form.slug = slugify(form.name);
  }
}

watch(
  () => [props.modelValue, props.product, props.initialTab],
  ([open]) => {
    if (!open) {
      return;
    }

    activeTab.value = ['info', 'gallery', 'variants'].includes(props.initialTab)
      ? props.initialTab
      : 'info';
    builderFeedback.value = '';
    newImageUrl.value = '';
    newImageColorTag.value = '';

    if (props.product) {
      slugTouched.value = true;
      form.id = props.product.id;
      form.name = props.product.name || '';
      form.slug = props.product.slug || slugify(props.product.name);
      form.brand = props.product.brand || brandOptions.value[0];
      form.category = props.product.category || categoryOptions.value[0];
      form.gender = props.product.gender || 'men';
      form.price = Number(props.product.price) || 0;
      form.is_active = props.product.is_active !== false;
      form.description = props.product.description || '';
      form.materialInfo = props.product.materialInfo || '';
      form.gallery = (props.product.gallery || []).map((g) => ({ ...g }));
      form.variantMatrix = (props.product.variantMatrix || []).map((v) => ({ ...v }));

      const firstColor = form.variantMatrix[0];
      if (firstColor) {
        builder.color = firstColor.color;
        builder.colorHex = firstColor.color_hex || '#EAE5DC';
      }
    } else {
      slugTouched.value = false;
      form.id = null;
      form.name = '';
      form.slug = '';
      form.brand = brandOptions.value[0];
      form.category = categoryOptions.value[0];
      form.gender = 'men';
      form.price = 1499000;
      form.is_active = true;
      form.description = '';
      form.materialInfo = '';
      form.gallery = [];
      form.variantMatrix = [];
    }
  },
  { immediate: true }
);

function closeModal() {
  emit('update:modelValue', false);
}

function addImageByUrl() {
  if (!newImageUrl.value) {
    return;
  }
  form.gallery.push({
    id: `img-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
    image_url: newImageUrl.value,
    color_tag: newImageColorTag.value || builder.color || 'Default',
    is_primary: form.gallery.length === 0,
  });
  newImageUrl.value = '';
  newImageColorTag.value = '';
}

function handleFileUpload(event) {
  const files = Array.from(event.target.files || []);
  files.forEach((file) => {
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result !== 'string') {
        return;
      }
      form.gallery.push({
        id: `img-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
        image_url: reader.result,
        color_tag: newImageColorTag.value || builder.color || 'Studio',
        is_primary: form.gallery.length === 0,
      });
    };
    reader.readAsDataURL(file);
  });
  event.target.value = '';
}

function setPrimaryImage(idx) {
  form.gallery.forEach((item, index) => {
    item.is_primary = index === idx;
  });
}

function removeImage(idx) {
  const removed = form.gallery.splice(idx, 1)[0];
  if (removed?.is_primary && form.gallery.length > 0) {
    form.gallery[0].is_primary = true;
  }
}

function toggleBuilderSize(size) {
  const idx = builder.sizes.indexOf(size);
  if (idx > -1) {
    builder.sizes.splice(idx, 1);
  } else {
    builder.sizes.push(size);
    builder.sizes.sort((a, b) => a - b);
  }
}

function toggleAllBuilderSizes() {
  if (builder.sizes.length === FILTER_EU_SIZES.length) {
    builder.sizes = [];
  } else {
    builder.sizes = [...FILTER_EU_SIZES];
  }
}

function buildSkuCode(brand, productId, typeVariant, color, size) {
  const brandCode = (brand || 'SNK').replace(/[^A-Za-z]/g, '').slice(0, 3).toUpperCase();
  const typeCode = (typeVariant || 'STD').replace(/[^A-Za-z]/g, '').slice(0, 3).toUpperCase();
  const colorCode = (color || 'CLR').replace(/[^A-Za-z]/g, '').slice(0, 3).toUpperCase();
  const idPart = productId ? String(productId).slice(-3) : 'NEW';
  return `SNK-${brandCode}-${idPart}-${typeCode}-${colorCode}-${size}`;
}

function generateMatrixVariants() {
  if (!builder.color || builder.sizes.length === 0) {
    return;
  }

  let added = 0;
  const priceAdj =
    builder.typeVariant === 'Wide Fit'
      ? 50000
      : builder.typeVariant === 'Water-Repellent'
        ? 150000
        : 0;

  builder.sizes.forEach((sz) => {
    const exists = form.variantMatrix.some(
      (v) =>
        v.type_variant.toLowerCase() === builder.typeVariant.toLowerCase() &&
        v.color.toLowerCase() === builder.color.toLowerCase() &&
        Number(v.size) === Number(sz)
    );
    if (exists) {
      return;
    }

    form.variantMatrix.push({
      id: `var-${Date.now()}-${sz}-${Math.random().toString(36).slice(2, 6)}`,
      sku: buildSkuCode(form.brand, form.id, builder.typeVariant, builder.color, sz),
      type_variant: builder.typeVariant,
      color: builder.color,
      color_hex: builder.colorHex || '#EAE5DC',
      size: sz,
      price_adjustment: priceAdj,
      stock: Math.max(0, Number(builder.initialStock) || 0),
    });
    added += 1;
  });

  builderFeedback.value =
    added > 0
      ? `${added} varian SKU baru berhasil ditambahkan.`
      : 'Semua kombinasi yang dipilih sudah ada di tabel.';
}

function applyBulkStock() {
  const nextStock = Math.max(0, Number(bulkStockValue.value) || 0);
  form.variantMatrix.forEach((v) => {
    v.stock = nextStock;
  });
}

function removeVariantRow(idx) {
  form.variantMatrix.splice(idx, 1);
}

function handleSave() {
  if (!form.name) {
    activeTab.value = 'info';
    return;
  }

  const finalSlug = form.slug || slugify(form.name) || `sneaker-${Date.now()}`;
  const fallbackImg =
    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80';

  const gallery =
    form.gallery.length > 0
      ? form.gallery.map((g, idx) => ({ ...g, is_primary: idx === 0 ? g.is_primary || !form.gallery.some((x) => x.is_primary) : g.is_primary }))
      : [{ id: `img-${Date.now()}`, image_url: fallbackImg, color_tag: builder.color || 'Default', is_primary: true }];

  emit('save', {
    id: form.id,
    name: form.name,
    slug: finalSlug,
    brand: form.brand,
    category: form.category,
    gender: form.gender,
    price: Math.max(0, Number(form.price) || 0),
    is_active: form.is_active,
    description: form.description,
    materialInfo: form.materialInfo,
    gallery,
    variantMatrix: form.variantMatrix.map((v) => ({
      ...v,
      size: Number(v.size) || 40,
      price_adjustment: Number(v.price_adjustment) || 0,
      stock: Math.max(0, Number(v.stock) || 0),
    })),
  });
}
</script>
