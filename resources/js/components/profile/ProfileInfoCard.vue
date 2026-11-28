<template>
  <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
    <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
      Informasi Profil
    </h2>

    <form @submit.prevent="handleSubmit" class="space-y-3.5">
      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Username / Nama Lengkap
        </label>
        <input
          v-model.trim="form.username"
          type="text"
          required
          placeholder="Masukkan nama atau username"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Email
        </label>
        <input
          v-model.trim="form.email"
          type="email"
          required
          placeholder="Masukkan alamat email"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <div class="space-y-1">
        <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
          Nomor Telepon
        </label>
        <input
          v-model.trim="form.phone"
          type="text"
          required
          placeholder="Masukkan nomor telepon aktif"
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
        />
      </div>

      <button
        type="submit"
        class="w-full py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
      >
        Simpan Perubahan Profil
      </button>
    </form>
  </section>
</template>

<script setup>
import { reactive, watch } from 'vue';

const props = defineProps({
  user: {
    type: Object,
    default: () => ({}),
  },
});

const emit = defineEmits(['save']);

const form = reactive({
  username: props.user?.username || 'Raka Pratama',
  email: props.user?.email || 'raka.pratama@stepora.id',
  phone: props.user?.phone || '0812-3456-7890',
});

watch(
  () => props.user,
  (newUser) => {
    if (newUser) {
      form.username = newUser.username || form.username;
      form.email = newUser.email || form.email;
      form.phone = newUser.phone || form.phone;
    }
  },
  { deep: true }
);

function handleSubmit() {
  emit('save', { ...form });
}
</script>
