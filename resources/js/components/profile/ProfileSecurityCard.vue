<template>
  <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
    <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
      Ubah Password
    </h2>

    <form @submit.prevent="handleSubmit" class="space-y-3.5">
      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Password Saat Ini
        </label>
        <input
          v-model="passwordForm.current"
          type="password"
          required
          placeholder="Masukkan password saat ini"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Password Baru
        </label>
        <input
          v-model="passwordForm.newPassword"
          type="password"
          required
          placeholder="Minimal 8 karakter"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Konfirmasi Password Baru
        </label>
        <input
          v-model="passwordForm.confirmPassword"
          type="password"
          required
          placeholder="Ulangi password baru"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <button
        type="submit"
        class="w-full py-2.5 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-xs font-bold tracking-widest uppercase transition-colors cursor-pointer"
      >
        Perbarui Password
      </button>
    </form>
  </section>
</template>

<script setup>
import { reactive } from 'vue';

const emit = defineEmits(['save-password']);

const passwordForm = reactive({
  current: '',
  newPassword: '',
  confirmPassword: '',
});

function handleSubmit() {
  emit('save-password', { ...passwordForm }, () => {
    passwordForm.current = '';
    passwordForm.newPassword = '';
    passwordForm.confirmPassword = '';
  });
}
</script>
