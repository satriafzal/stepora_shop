<template>
  <div class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-5 shadow-sm">
    <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
      <div>
        <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
          Buku Alamat Pengiriman
        </h2>
        <p class="text-xs text-neutral-500 mt-0.5">
          Tandai satu alamat sebagai Alamat Utama untuk proses checkout otomatis.
        </p>
      </div>

      <button
        type="button"
        @click="openForm()"
        class="px-4 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-wider uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
      >
        + Tambah Alamat
      </button>
    </div>

    <!-- Inline Add / Edit Address Form -->
    <form
      v-if="formOpen"
      @submit.prevent="handleSubmit"
      class="p-4 rounded-2xl bg-[#f5f4f0] space-y-3"
    >
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">
          {{ editingId ? 'Edit Alamat' : 'Tambah Alamat Baru' }}
        </span>
        <button
          type="button"
          @click="formOpen = false"
          class="text-xs text-neutral-500 hover:text-[#212121] cursor-pointer"
        >
          Batal
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input
          v-model.trim="form.label"
          type="text"
          required
          placeholder="Label alamat (cth: Rumah / Kantor / Kos)"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
        <input
          v-model.trim="form.recipient_name"
          type="text"
          required
          placeholder="Nama lengkap penerima"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input
          v-model.trim="form.phone"
          type="text"
          required
          placeholder="Nomor telepon penerima"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
        <input
          v-model.trim="form.city"
          type="text"
          required
          placeholder="Kota / Kabupaten"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input
          v-model.trim="form.province"
          type="text"
          required
          placeholder="Provinsi"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
        <input
          v-model.trim="form.postal_code"
          type="text"
          required
          placeholder="Kode Pos"
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
        />
      </div>

      <input
        v-model.trim="form.address_line"
        type="text"
        required
        placeholder="Detail nama jalan, nomor rumah, RT/RW, patokan"
        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
      />

      <div class="flex justify-end pt-1">
        <button
          type="submit"
          class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 cursor-pointer"
        >
          Simpan Alamat
        </button>
      </div>
    </form>

    <!-- Saved Addresses Cards -->
    <div class="space-y-3">
      <div
        v-for="addr in addresses"
        :key="addr.id"
        class="p-4 sm:p-5 rounded-2xl border text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all"
        :class="addr.is_default ? 'border-[#212121] bg-[#f8f7f4]' : 'border-neutral-200'"
      >
        <div class="space-y-1">
          <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-white border border-neutral-200 text-[10px] font-bold uppercase text-[#212121]">
              {{ addr.label }}
            </span>
            <span
              v-if="addr.is_default"
              class="px-2.5 py-0.5 rounded-full bg-[#212121] text-white text-[10px] font-bold uppercase"
            >
              Alamat Utama
            </span>
          </div>

          <p class="font-bold text-[#212121] pt-1">
            {{ addr.recipient_name }} &bull; <span class="font-normal text-neutral-500">{{ addr.phone }}</span>
          </p>
          <p class="text-neutral-600 leading-relaxed">
            {{ addr.address_line }}, {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}
          </p>
        </div>

        <!-- Address Actions -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            v-if="!addr.is_default"
            type="button"
            @click="$emit('set-default', addr.id)"
            class="px-3 py-1.5 rounded-full border border-neutral-300 hover:border-[#212121] text-[11px] font-semibold text-[#212121] transition-colors cursor-pointer"
          >
            Set Utama
          </button>
          <button
            type="button"
            @click="openForm(addr)"
            class="px-3 py-1.5 rounded-full bg-[#f5f4f0] hover:bg-neutral-200 text-[11px] font-semibold text-[#212121] transition-colors cursor-pointer"
          >
            Edit
          </button>
          <button
            v-if="addresses.length > 1"
            type="button"
            @click="$emit('delete', addr.id)"
            class="p-1.5 rounded-full text-neutral-400 hover:text-red-600 transition-colors cursor-pointer"
            title="Hapus alamat"
          >
            <Trash2 class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Trash2 } from 'lucide-vue-next';

defineProps({
  addresses: {
    type: Array,
    required: true,
  },
});

const emit = defineEmits(['save-address', 'set-default', 'delete']);

const formOpen = ref(false);
const editingId = ref(null);
const form = reactive({
  label: '',
  recipient_name: '',
  phone: '',
  address_line: '',
  city: '',
  province: '',
  postal_code: '',
});

function openForm(addr = null) {
  if (addr) {
    editingId.value = addr.id;
    form.label = addr.label;
    form.recipient_name = addr.recipient_name;
    form.phone = addr.phone;
    form.address_line = addr.address_line;
    form.city = addr.city;
    form.province = addr.province;
    form.postal_code = addr.postal_code;
  } else {
    editingId.value = null;
    form.label = '';
    form.recipient_name = '';
    form.phone = '';
    form.address_line = '';
    form.city = '';
    form.province = '';
    form.postal_code = '';
  }
  formOpen.value = true;
}

function handleSubmit() {
  emit('save-address', { ...form, id: editingId.value });
  formOpen.value = false;
}
</script>
