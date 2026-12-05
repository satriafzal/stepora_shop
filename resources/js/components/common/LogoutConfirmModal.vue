<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-[70] bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div
        class="bg-white rounded-2xl max-w-sm w-full p-6 space-y-5 shadow-2xl border border-neutral-200"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logout-confirm-title"
      >
        <div class="flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
            <LogOut class="w-5 h-5" :stroke-width="2" />
          </div>

          <div class="space-y-1">
            <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-red-600">
              Konfirmasi Keluar
            </p>
            <h3 id="logout-confirm-title" class="text-base font-bold text-[#212121]">
              Yakin ingin keluar?
            </h3>
            <p class="text-xs text-neutral-500 leading-relaxed">
              Sesi login kamu akan diakhiri dan seluruh data sesi lokal akan dibersihkan.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-1">
          <button
            type="button"
            :disabled="loading"
            @click="closeModal"
            class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold uppercase tracking-wider text-[#212121] hover:bg-neutral-50 disabled:opacity-50 transition-colors cursor-pointer"
          >
            Batal
          </button>
          <button
            type="button"
            :disabled="loading"
            @click="$emit('confirm')"
            class="px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 disabled:opacity-60 transition-colors cursor-pointer"
          >
            {{ loading ? 'Keluar...' : 'Ya, Keluar' }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { LogOut } from '../../icons';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['update:modelValue', 'confirm']);

function closeModal() {
  if (props.loading) {
    return;
  }
  emit('update:modelValue', false);
}
</script>
