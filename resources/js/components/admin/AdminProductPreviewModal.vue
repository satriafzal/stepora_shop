<template>
  <Teleport to="body">
    <div
      v-if="modelValue && product"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
                QUICK PREVIEW STOREFRONT
              </p>
              <span
                class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider"
                :class="product.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-700'"
              >
                {{ product.is_active ? 'Aktif' : 'Arsip' }}
              </span>
            </div>
            <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] uppercase truncate mt-0.5">
              {{ product.name }}
            </h2>
          </div>

          <button
            type="button"
            @click="closeModal"
            class="p-2 rounded-full hover:bg-neutral-100 text-neutral-500 transition-colors cursor-pointer shrink-0"
            aria-label="Tutup preview"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <!-- Left: Gallery Preview -->
            <div class="md:col-span-5 space-y-3">
              <div class="aspect-square rounded-2xl overflow-hidden bg-[#f5f4f0] border border-neutral-200/70 relative">
                <img
                  :src="activeImageUrl"
                  :alt="product.name"
                  class="w-full h-full object-cover"
                />
                <span
                  v-if="product.badge"
                  class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#212121] text-white text-[9px] font-bold uppercase tracking-widest"
                >
                  {{ product.badge }}
                </span>
              </div>

              <div v-if="(product.gallery?.length || 0) > 1" class="flex items-center gap-2 overflow-x-auto pb-1">
                <button
                  v-for="(img, idx) in product.gallery"
                  :key="img.id || idx"
                  type="button"
                  @click="activeImageIndex = idx"
                  class="w-14 h-14 rounded-xl overflow-hidden border shrink-0 transition-all cursor-pointer bg-[#f5f4f0]"
                  :class="activeImageIndex === idx ? 'border-[#212121] ring-1 ring-[#212121]' : 'border-neutral-200 opacity-75 hover:opacity-100'"
                >
                  <img :src="img.image_url" :alt="img.color_tag || product.name" class="w-full h-full object-cover" />
                </button>
              </div>
            </div>

            <!-- Right: Product Info -->
            <div class="md:col-span-7 space-y-4">
              <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-neutral-500">
                <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0] text-[#212121]">{{ product.brand }}</span>
                <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0]">{{ product.category }}</span>
                <span class="px-2.5 py-1 rounded-full bg-[#f5f4f0]">{{ product.gender }}</span>
              </div>

              <div>
                <p class="text-2xl font-bold tracking-tight text-[#212121]">
                  {{ formatRupiah(product.price) }}
                </p>
                <p class="text-[11px] font-mono text-neutral-400 mt-0.5">
                  /products/{{ product.slug }}
                </p>
              </div>

              <p class="text-xs text-neutral-600 leading-relaxed">
                {{ product.description || 'Belum ada deskripsi produk.' }}
              </p>

              <div v-if="product.materialInfo" class="p-3.5 rounded-xl bg-[#faf9f6] border border-neutral-100 space-y-1">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  Informasi Material
                </p>
                <p class="text-xs text-neutral-600 leading-relaxed">
                  {{ product.materialInfo }}
                </p>
              </div>

              <!-- Colors Summary -->
              <div v-if="uniqueColors.length > 0" class="space-y-1.5">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  Pilihan Warna ({{ uniqueColors.length }})
                </p>
                <div class="flex flex-wrap gap-2">
                  <span
                    v-for="clr in uniqueColors"
                    :key="clr.color"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#f5f4f0] text-[11px] font-semibold text-[#212121]"
                  >
                    <span
                      class="w-3 h-3 rounded-full border border-black/15"
                      :style="{ backgroundColor: clr.hex }"
                    ></span>
                    <span>{{ clr.color }}</span>
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Compact SKU Stock Table -->
          <div class="space-y-2.5">
            <div class="flex items-center justify-between">
              <h3 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
                Daftar Varian SKU ({{ product.variantMatrix?.length || 0 }})
              </h3>
              <span class="text-[11px] text-neutral-500">
                Total Stok: <strong class="text-[#212121]">{{ totalStock }} pasang</strong>
              </span>
            </div>

            <div class="overflow-x-auto border border-neutral-200/80 rounded-xl max-h-52">
              <table class="w-full text-left text-xs">
                <thead class="bg-[#faf9f6] border-b border-neutral-200/80 text-[10px] font-bold uppercase tracking-widest text-neutral-400 sticky top-0">
                  <tr>
                    <th class="py-2.5 px-3">SKU</th>
                    <th class="py-2.5 px-3">Tipe</th>
                    <th class="py-2.5 px-3">Warna</th>
                    <th class="py-2.5 px-3">EU</th>
                    <th class="py-2.5 px-3 text-right">Harga Final</th>
                    <th class="py-2.5 px-3 text-right">Stok</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                  <tr v-for="v in product.variantMatrix || []" :key="v.id || v.sku">
                    <td class="py-2 px-3 font-mono text-[11px] text-neutral-600 whitespace-nowrap">{{ v.sku }}</td>
                    <td class="py-2 px-3 whitespace-nowrap">{{ v.type_variant }}</td>
                    <td class="py-2 px-3 whitespace-nowrap">{{ v.color }}</td>
                    <td class="py-2 px-3 font-bold">{{ v.size }}</td>
                    <td class="py-2 px-3 text-right font-semibold whitespace-nowrap">
                      {{ formatRupiah((Number(product.price) || 0) + (Number(v.price_adjustment) || 0)) }}
                    </td>
                    <td class="py-2 px-3 text-right whitespace-nowrap">
                      <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                        :class="
                          v.stock === 0
                            ? 'bg-red-100 text-red-700'
                            : v.stock <= 5
                              ? 'bg-amber-100 text-amber-900'
                              : 'bg-emerald-100 text-emerald-800'
                        "
                      >
                        {{ v.stock === 0 ? 'Habis' : `${v.stock} psg` }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-white flex items-center justify-end gap-2.5 shrink-0">
          <button
            type="button"
            @click="emitEdit"
            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold tracking-wider uppercase text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
          >
            <Pencil class="w-3.5 h-3.5" />
            <span>Edit Produk</span>
          </button>
          <button
            type="button"
            @click="closeModal"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Pencil, X } from '../../icons';
import { formatRupiah } from '../../utils/formatters';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  product: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['update:modelValue', 'edit']);

const activeImageIndex = ref(0);

watch(
  () => [props.modelValue, props.product?.id],
  ([open]) => {
    if (!open || !props.product) return;
    const primaryIdx = (props.product.gallery || []).findIndex((g) => g.is_primary);
    activeImageIndex.value = primaryIdx >= 0 ? primaryIdx : 0;
  }
);

const activeImageUrl = computed(() => {
  const gallery = props.product?.gallery || [];
  return (
    gallery[activeImageIndex.value]?.image_url ||
    gallery[0]?.image_url ||
    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=600&q=80'
  );
});

const uniqueColors = computed(() => {
  const seen = new Map();
  (props.product?.variantMatrix || []).forEach((v) => {
    if (!seen.has(v.color)) {
      seen.set(v.color, { color: v.color, hex: v.color_hex || '#EAE5DC' });
    }
  });
  return Array.from(seen.values());
});

const totalStock = computed(() =>
  (props.product?.variantMatrix || []).reduce((sum, v) => sum + (Number(v.stock) || 0), 0)
);

function closeModal() {
  emit('update:modelValue', false);
}

function emitEdit() {
  const target = props.product;
  closeModal();
  if (target) {
    emit('edit', target);
  }
}
</script>
