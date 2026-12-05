<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-lg w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
          <div>
            <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
              {{ modeLabel }}
            </p>
            <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] uppercase mt-0.5">
              {{ modalTitle }}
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

        <!-- Modal Body -->
        <form id="admin-master-form" @submit.prevent="handleSave" class="flex-1 overflow-y-auto p-6 space-y-4">
          <div
            v-if="errorMessage"
            class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-700"
          >
            {{ errorMessage }}
          </div>
          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              {{ mode === 'brand' ? 'Nama Brand' : 'Nama Kategori / Tipe' }} <span class="text-red-500">*</span>
            </label>
            <input
              v-model.trim="form.name"
              type="text"
              required
              @input="onNameInput"
              :placeholder="mode === 'brand' ? 'cth: Compass' : 'cth: Trail Running'"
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
              placeholder="otomatis-dari-nama"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-mono text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
          </div>

          <!-- Brand Specific Fields -->
          <template v-if="mode === 'brand'">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Asal / Origin (Opsional)
              </label>
              <input
                v-model.trim="form.origin"
                type="text"
                placeholder="cth: Bandung, Indonesia"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Logo / Visual Brand
                </label>
                <label class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-[10px] font-bold uppercase tracking-wider text-[#212121] cursor-pointer transition-colors">
                  <Upload class="w-3 h-3" />
                  <span>Upload Gambar</span>
                  <input
                    type="file"
                    accept="image/*"
                    class="hidden"
                    @change="handleLogoUpload"
                  />
                </label>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-14 h-14 rounded-xl bg-[#f5f4f0] border border-neutral-200 overflow-hidden flex items-center justify-center shrink-0">
                  <img
                    v-if="form.logo_url"
                    :src="form.logo_url"
                    :alt="form.name || 'Brand Logo'"
                    class="w-full h-full object-cover"
                  />
                  <span v-else class="text-xs font-bold uppercase text-neutral-400">
                    {{ (form.name || 'BR').slice(0, 2) }}
                  </span>
                </div>

                <input
                  v-model.trim="form.logo_url"
                  type="text"
                  placeholder="https://images.unsplash.com/..."
                  class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
                />
              </div>
            </div>
          </template>

          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Deskripsi Singkat
            </label>
            <textarea
              v-model.trim="form.description"
              rows="3"
              :placeholder="
                mode === 'brand'
                  ? 'Ceritakan identitas, ciri khas siluet, atau asal brand ini...'
                  : 'Jelaskan karakteristik dan kegunaan kategori sepatu ini...'
              "
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            ></textarea>
          </div>
        </form>

        <!-- Modal Footer -->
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
            form="admin-master-form"
            :disabled="saving"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 disabled:opacity-50 transition-colors cursor-pointer"
          >
            {{ saving ? 'Menyimpan...' : isEditMode ? 'Simpan Perubahan' : 'Simpan Data' }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { reactive, ref, computed, watch } from 'vue';
import { Upload, X } from '../../icons';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  mode: {
    type: String,
    default: 'brand',
  },
  item: {
    type: Object,
    default: null,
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

const slugTouched = ref(false);
const form = reactive({
  id: null,
  name: '',
  slug: '',
  origin: '',
  logo_url: '',
  description: '',
});

const isEditMode = computed(() => Boolean(props.item?.id));
const modeLabel = computed(() =>
  props.mode === 'brand' ? 'MASTER DATA BRAND' : 'MASTER DATA KATEGORI'
);
const modalTitle = computed(() => {
  if (isEditMode.value) {
    return props.mode === 'brand' ? `Edit Brand: ${form.name}` : `Edit Kategori: ${form.name}`;
  }
  return props.mode === 'brand' ? 'Tambah Brand Baru' : 'Tambah Kategori Baru';
});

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
  () => [props.modelValue, props.item, props.mode],
  ([open]) => {
    if (!open) {
      return;
    }

    if (props.item) {
      slugTouched.value = true;
      form.id = props.item.id;
      form.name = props.item.name || '';
      form.slug = props.item.slug || slugify(props.item.name);
      form.origin = props.item.origin || '';
      form.logo_url = props.item.logo_url || '';
      form.description = props.item.description || '';
    } else {
      slugTouched.value = false;
      form.id = null;
      form.name = '';
      form.slug = '';
      form.origin = '';
      form.logo_url = '';
      form.description = '';
    }
  },
  { immediate: true }
);

function handleLogoUpload(event) {
  const file = event.target.files?.[0];
  if (!file) {
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    if (typeof reader.result === 'string') {
      form.logo_url = reader.result;
    }
  };
  reader.readAsDataURL(file);
  event.target.value = '';
}

function closeModal() {
  emit('update:modelValue', false);
}

function handleSave() {
  if (!form.name) {
    return;
  }

  const finalSlug = form.slug || slugify(form.name) || `item-${Date.now()}`;
  const payload = {
    id: form.id,
    name: form.name,
    slug: finalSlug,
    description: form.description,
  };

  if (props.mode === 'brand') {
    payload.origin = form.origin;
    payload.logo_url = form.logo_url;
  }

  emit('save', payload);
}
</script>
