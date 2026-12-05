<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
          <div>
            <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
              {{ isEditMode ? 'EDIT SLIDE HERO BANNER' : 'SLIDE HERO BANNER BARU' }}
            </p>
            <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] uppercase mt-0.5">
              {{ form.headline || 'Tambah Slide Banner Homepage' }}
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

        <!-- Body -->
        <form id="admin-banner-form" @submit.prevent="handleSave" class="flex-1 overflow-y-auto p-6 space-y-5">
          <div
            v-if="errorMessage"
            class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-700"
          >
            {{ errorMessage }}
          </div>
          <!-- Live Mini Split-Hero Preview -->
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-neutral-400">
                Live Preview Split-Hero Homepage
              </p>
              <span
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"
                :class="form.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-600'"
              >
                {{ form.is_active ? 'Aktif di Home' : 'Draft / Nonaktif' }}
              </span>
            </div>

            <div class="relative rounded-2xl overflow-hidden bg-[#2b2927] h-48 sm:h-56 grid grid-cols-12 shadow-sm border border-neutral-200">
              <!-- Left Panel Preview (5 cols) -->
              <div class="col-span-5 relative bg-[#3d3834] overflow-hidden">
                <img
                  v-if="form.leftImage"
                  :src="form.leftImage"
                  alt="Left Hero Preview"
                  class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-black/20"></div>
                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-full bg-black/50 text-white text-[9px] font-bold uppercase tracking-wider">
                  Panel Kiri (Lookbook)
                </span>
              </div>

              <!-- Right Panel Preview (7 cols) -->
              <div class="col-span-7 relative bg-[#4a4640] overflow-hidden flex flex-col justify-between p-4 sm:p-5">
                <img
                  v-if="form.rightImage"
                  :src="form.rightImage"
                  alt="Right Hero Preview"
                  class="absolute inset-0 w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/15"></div>

                <div class="relative z-10 max-w-[170px]">
                  <p class="text-[10px] font-extrabold uppercase text-white leading-tight whitespace-pre-line drop-shadow-xs">
                    {{ form.callout || 'CALLOUT TEKS' }}
                  </p>
                </div>

                <div class="relative z-10 space-y-1">
                  <p class="text-[9px] font-semibold tracking-[0.2em] uppercase text-white/85 truncate">
                    {{ form.tag || 'COLLECTION TAG' }}
                  </p>
                  <p class="text-sm sm:text-lg font-medium text-white leading-tight line-clamp-2">
                    {{ form.headline || 'Headline Hero Banner' }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Tag & Headline -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Headline Banner <span class="text-red-500">*</span>
              </label>
              <input
                v-model.trim="form.headline"
                type="text"
                required
                placeholder="cth: Wildly Comfortable. Super Natural."
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Tag / Eyebrow Banner <span class="text-red-500">*</span>
              </label>
              <input
                v-model.trim="form.tag"
                type="text"
                required
                placeholder="cth: ALL NEW DASHER NZ COLLECTION"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium uppercase text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>
          </div>

          <!-- Callout & Target URL -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Callout Teks (Pojok Kiri Tengah)
              </label>
              <textarea
                v-model="form.callout"
                rows="3"
                placeholder="Gunakan Enter untuk baris baru..."
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs uppercase text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              ></textarea>
            </div>

            <div class="space-y-4">
              <div class="space-y-1.5">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Link Tujuan (Target URL)
                </label>
                <input
                  v-model.trim="form.targetUrl"
                  type="text"
                  placeholder="/products?collection=new"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 font-mono text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                  <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                    Urutan Slide
                  </label>
                  <input
                    v-model.number="form.sort_order"
                    type="number"
                    min="1"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-bold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
                  />
                </div>

                <div class="space-y-1.5">
                  <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                    Status Tampil
                  </label>
                  <button
                    type="button"
                    @click="form.is_active = !form.is_active"
                    class="w-full py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                    :class="
                      form.is_active
                        ? 'bg-[#212121] text-white border-[#212121]'
                        : 'bg-[#f8f7f4] text-neutral-500 border-neutral-200'
                    "
                  >
                    {{ form.is_active ? 'Aktif' : 'Nonaktif' }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Left & Right Split Images -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Left Image -->
            <div class="p-3.5 rounded-2xl bg-[#f5f4f0] space-y-2.5">
              <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#212121]">
                  Gambar Panel Kiri (Lookbook)
                </span>
                <label class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-neutral-200 hover:border-[#212121] text-[10px] font-bold uppercase cursor-pointer">
                  <Upload class="w-3 h-3" />
                  <span>Upload</span>
                  <input type="file" accept="image/*" class="hidden" @change="handleImageUpload($event, 'leftImage')" />
                </label>
              </div>
              <input
                v-model.trim="form.leftImage"
                type="text"
                required
                placeholder="https://images.unsplash.com/..."
                class="w-full px-3 py-2 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
              />
            </div>

            <!-- Right Image -->
            <div class="p-3.5 rounded-2xl bg-[#f5f4f0] space-y-2.5">
              <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#212121]">
                  Gambar Panel Kanan (Sneaker)
                </span>
                <label class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-neutral-200 hover:border-[#212121] text-[10px] font-bold uppercase cursor-pointer">
                  <Upload class="w-3 h-3" />
                  <span>Upload</span>
                  <input type="file" accept="image/*" class="hidden" @change="handleImageUpload($event, 'rightImage')" />
                </label>
              </div>
              <input
                v-model.trim="form.rightImage"
                type="text"
                required
                placeholder="https://images.unsplash.com/..."
                class="w-full px-3 py-2 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] focus:outline-none focus:border-[#212121]"
              />
            </div>
          </div>
        </form>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-white flex items-center justify-end gap-2.5 shrink-0">
          <button
            type="button"
            @click="closeModal"
            class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold tracking-wider uppercase text-[#212121] hover:bg-neutral-50 transition-colors cursor-pointer"
          >
            Batal
          </button>
          <button
            type="submit"
            form="admin-banner-form"
            :disabled="saving"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 disabled:opacity-50 transition-colors cursor-pointer"
          >
            {{ saving ? 'Menyimpan...' : isEditMode ? 'Simpan Perubahan' : 'Simpan Banner' }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { reactive, computed, watch } from 'vue';
import { Upload, X } from '../../icons';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  banner: {
    type: Object,
    default: null,
  },
  nextSortOrder: {
    type: Number,
    default: 1,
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

const form = reactive({
  id: null,
  tag: '',
  headline: '',
  callout: '',
  leftImage: '',
  rightImage: '',
  targetUrl: '/products',
  sort_order: 1,
  is_active: true,
});

const isEditMode = computed(() => Boolean(props.banner?.id));

watch(
  () => [props.modelValue, props.banner, props.nextSortOrder],
  ([open]) => {
    if (!open) {
      return;
    }

    if (props.banner) {
      form.id = props.banner.id;
      form.tag = props.banner.tag || '';
      form.headline = props.banner.headline || '';
      form.callout = props.banner.callout || '';
      form.leftImage = props.banner.leftImage || '';
      form.rightImage = props.banner.rightImage || '';
      form.targetUrl = props.banner.targetUrl || '/products';
      form.sort_order = Number(props.banner.sort_order) || 1;
      form.is_active = props.banner.is_active !== false;
    } else {
      form.id = null;
      form.tag = 'NEW SEASON SNEAKER DROP';
      form.headline = '';
      form.callout = 'BUILT FOR\nEVERYDAY\nCOMFORT.';
      form.leftImage = 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=75';
      form.rightImage = 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1000&q=75';
      form.targetUrl = '/products?collection=new';
      form.sort_order = Number(props.nextSortOrder) || 1;
      form.is_active = true;
    }
  },
  { immediate: true }
);

function handleImageUpload(event, field) {
  const file = event.target.files?.[0];
  if (!file) {
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    if (typeof reader.result === 'string') {
      form[field] = reader.result;
    }
  };
  reader.readAsDataURL(file);
  event.target.value = '';
}

function closeModal() {
  emit('update:modelValue', false);
}

function handleSave() {
  if (!form.headline || !form.tag) {
    return;
  }

  emit('save', {
    id: form.id,
    tag: form.tag.toUpperCase(),
    headline: form.headline,
    callout: form.callout,
    leftImage: form.leftImage,
    rightImage: form.rightImage,
    targetUrl: form.targetUrl || '/products',
    sort_order: Math.max(1, Number(form.sort_order) || 1),
    is_active: Boolean(form.is_active),
  });
}
</script>
