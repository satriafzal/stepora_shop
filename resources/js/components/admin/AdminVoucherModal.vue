<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between gap-4 bg-white shrink-0">
          <div>
            <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
              {{ isEditMode ? 'EDIT VOUCHER PROMO' : 'VOUCHER PROMO BARU' }}
            </p>
            <h2 class="text-base sm:text-lg font-bold tracking-tight text-[#212121] uppercase mt-0.5">
              {{ isEditMode ? `Edit Kode: ${form.code || '-'}` : 'Buat Kode Voucher Baru' }}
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
        <form id="admin-voucher-form" @submit.prevent="handleSave" class="flex-1 overflow-y-auto p-6 space-y-5">
          <div
            v-if="errorMessage"
            class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-700"
          >
            {{ errorMessage }}
          </div>
          <!-- Voucher Code -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Kode Voucher <span class="text-red-500">*</span>
              </label>
              <button
                type="button"
                @click="generateCode"
                class="text-[11px] font-bold text-[#212121] underline underline-offset-4 cursor-pointer"
              >
                Generate Kode
              </button>
            </div>
            <input
              v-model="form.code"
              type="text"
              required
              @input="onCodeInput"
              placeholder="cth: STEPORA10"
              class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 font-mono font-bold text-xs uppercase tracking-wider text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
            />
            <p v-if="validationError" class="text-[11px] font-semibold text-red-600">
              {{ validationError }}
            </p>
          </div>

          <!-- Discount Type Segmented Toggle -->
          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Tipe Diskon
            </label>
            <div class="grid grid-cols-2 gap-2.5">
              <button
                type="button"
                @click="setDiscountType('percentage')"
                class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                :class="
                  form.discount_type === 'percentage'
                    ? 'bg-[#212121] text-white border-[#212121]'
                    : 'bg-[#f8f7f4] text-neutral-500 border-neutral-200 hover:border-neutral-300'
                "
              >
                Persentase (%)
              </button>
              <button
                type="button"
                @click="setDiscountType('fixed')"
                class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                :class="
                  form.discount_type === 'fixed'
                    ? 'bg-[#212121] text-white border-[#212121]'
                    : 'bg-[#f8f7f4] text-neutral-500 border-neutral-200 hover:border-neutral-300'
                "
              >
                Nominal Tetap (Rp)
              </button>
            </div>
          </div>

          <!-- Discount Value & Optional Max Discount -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                {{ form.discount_type === 'percentage' ? 'Persentase Diskon (%)' : 'Nominal Potongan (Rp)' }}
                <span class="text-red-500">*</span>
              </label>
              <input
                v-model.number="form.discount_value"
                type="number"
                :min="1"
                :max="form.discount_type === 'percentage' ? 90 : undefined"
                :step="form.discount_type === 'percentage' ? 1 : 5000"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-bold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div v-if="form.discount_type === 'percentage'" class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Maksimal Diskon (Rp)
              </label>
              <input
                v-model.number="form.max_discount"
                type="number"
                min="0"
                step="10000"
                placeholder="Kosongkan / 0 = tanpa batas"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-semibold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div v-else class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Maksimal Diskon
              </label>
              <div class="px-3.5 py-2.5 rounded-xl bg-[#f5f4f0] border border-neutral-200/70 text-xs text-neutral-500">
                Otomatis sesuai nominal tetap
              </div>
            </div>
          </div>

          <!-- Min Purchase & Quota -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Minimal Belanja (Rp)
              </label>
              <input
                v-model.number="form.min_purchase"
                type="number"
                min="0"
                step="50000"
                placeholder="0 = Tanpa minimal belanja"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-semibold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Kuota Penggunaan <span class="text-red-500">*</span>
              </label>
              <input
                v-model.number="form.quota"
                type="number"
                :min="Math.max(1, form.used_count)"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-bold text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
              <p v-if="isEditMode" class="text-[10px] text-neutral-400">
                Sudah dipakai <strong class="text-[#212121]">{{ form.used_count }}</strong> kali
              </p>
            </div>
          </div>

          <!-- Date Validity Range -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Tanggal Mulai <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.start_date"
                type="date"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>

            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                Tanggal Berakhir <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.expired_at"
                type="date"
                required
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121] focus:bg-white"
              />
            </div>
          </div>

          <!-- Status Toggle -->
          <div class="space-y-1.5">
            <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Status Voucher
            </label>
            <div class="grid grid-cols-2 gap-2.5">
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
                Aktif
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
                Nonaktif
              </button>
            </div>
          </div>

          <!-- Live Rule Preview Banner -->
          <div class="p-4 rounded-2xl bg-[#f5f4f0] border border-neutral-200/80 flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-[#212121] text-white flex items-center justify-center shrink-0">
              <TicketPercent class="w-4 h-4" />
            </div>
            <div class="text-xs space-y-0.5">
              <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">
                Ringkasan Aturan Promo
              </p>
              <p class="text-[#212121] leading-relaxed">
                {{ summaryRuleText }}
              </p>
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
            form="admin-voucher-form"
            :disabled="saving"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 disabled:opacity-50 transition-colors cursor-pointer"
          >
            {{ saving ? 'Menyimpan...' : isEditMode ? 'Simpan Perubahan' : 'Simpan Voucher' }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { reactive, ref, computed, watch } from 'vue';
import { TicketPercent, X } from '../../icons';
import { formatRupiah } from '../../utils/formatters';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  voucher: {
    type: Object,
    default: null,
  },
  existingCodes: {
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

const validationError = ref('');

const form = reactive({
  id: null,
  code: '',
  discount_type: 'percentage',
  discount_value: 10,
  max_discount: 200000,
  min_purchase: 0,
  quota: 100,
  used_count: 0,
  start_date: '',
  expired_at: '',
  is_active: true,
});

const isEditMode = computed(() => Boolean(props.voucher?.id));

const summaryRuleText = computed(() => {
  const codeLabel = form.code || 'KODE';
  const discountDesc =
    form.discount_type === 'percentage'
      ? `diskon ${Number(form.discount_value) || 0}%${
          Number(form.max_discount) > 0 ? ` (maks. ${formatRupiah(form.max_discount)})` : ''
        }`
      : `potongan ${formatRupiah(Number(form.discount_value) || 0)}`;
  const minDesc =
    Number(form.min_purchase) > 0
      ? `minimal belanja ${formatRupiah(form.min_purchase)}`
      : 'tanpa minimal belanja';
  return `Kode ${codeLabel} memberi ${discountDesc} dengan ${minDesc}, kuota ${form.quota || 0} kali pakai.`;
});

function todayIso(offsetDays = 0) {
  const dt = new Date(Date.now() + offsetDays * 86400000);
  return dt.toISOString().slice(0, 10);
}

watch(
  () => [props.modelValue, props.voucher],
  ([open]) => {
    if (!open) {
      return;
    }

    validationError.value = '';
    if (props.voucher) {
      form.id = props.voucher.id;
      form.code = String(props.voucher.code || '').toUpperCase();
      form.discount_type = props.voucher.discount_type === 'fixed' ? 'fixed' : 'percentage';
      form.discount_value = Number(props.voucher.discount_value) || 0;
      form.max_discount = props.voucher.max_discount ? Number(props.voucher.max_discount) : 0;
      form.min_purchase = Number(props.voucher.min_purchase) || 0;
      form.quota = Number(props.voucher.quota) || 1;
      form.used_count = Number(props.voucher.used_count) || 0;
      form.start_date = props.voucher.start_date || todayIso(0);
      form.expired_at = props.voucher.expired_at || todayIso(30);
      form.is_active = props.voucher.is_active !== false;
    } else {
      form.id = null;
      form.code = '';
      form.discount_type = 'percentage';
      form.discount_value = 10;
      form.max_discount = 200000;
      form.min_purchase = 500000;
      form.quota = 100;
      form.used_count = 0;
      form.start_date = todayIso(0);
      form.expired_at = todayIso(30);
      form.is_active = true;
    }
  },
  { immediate: true }
);

function onCodeInput() {
  form.code = String(form.code || '')
    .toUpperCase()
    .replace(/[^A-Z0-9_-]/g, '');
  validationError.value = '';
}

function generateCode() {
  const suffix = Math.floor(10 + Math.random() * 90);
  const tag = form.discount_type === 'percentage' ? `${form.discount_value || 15}` : 'OFF';
  form.code = `STEPORA${tag}${suffix}`;
  validationError.value = '';
}

function setDiscountType(type) {
  if (form.discount_type === type) {
    return;
  }
  form.discount_type = type;
  if (type === 'percentage') {
    form.discount_value = Math.min(Number(form.discount_value) || 10, 90);
    if (!form.max_discount) {
      form.max_discount = 200000;
    }
  } else {
    form.discount_value = Number(form.discount_value) >= 1000 ? form.discount_value : 50000;
    form.max_discount = 0;
  }
}

function closeModal() {
  emit('update:modelValue', false);
}

function handleSave() {
  const cleanCode = String(form.code || '').trim().toUpperCase();
  if (!cleanCode) {
    validationError.value = 'Kode voucher wajib diisi.';
    return;
  }

  const normalizedExisting = (props.existingCodes || []).map((c) => String(c).toUpperCase());
  const originalCode = String(props.voucher?.code || '').toUpperCase();
  if (normalizedExisting.includes(cleanCode) && cleanCode !== originalCode) {
    validationError.value = `Kode "${cleanCode}" sudah terdaftar. Gunakan kode lain.`;
    return;
  }

  if (form.start_date && form.expired_at && form.expired_at < form.start_date) {
    validationError.value = 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.';
    return;
  }

  emit('save', {
    id: form.id,
    code: cleanCode,
    discount_type: form.discount_type,
    discount_value: Math.max(1, Number(form.discount_value) || 1),
    max_discount:
      form.discount_type === 'percentage' && Number(form.max_discount) > 0
        ? Number(form.max_discount)
        : null,
    min_purchase: Math.max(0, Number(form.min_purchase) || 0),
    quota: Math.max(Math.max(1, form.used_count), Number(form.quota) || 1),
    used_count: Number(form.used_count) || 0,
    start_date: form.start_date,
    expired_at: form.expired_at,
    is_active: Boolean(form.is_active),
  });
}
</script>
