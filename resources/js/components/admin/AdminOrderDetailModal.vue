<template>
  <Teleport to="body">
    <div
      v-if="modelValue && order"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Sticky Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex flex-wrap items-center justify-between gap-3 bg-white shrink-0">
          <div>
            <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-neutral-400">
              DETAIL PESANAN CUSTOMER
            </p>
            <div class="flex flex-wrap items-center gap-2.5 mt-0.5">
              <h2 class="text-base sm:text-lg font-mono font-bold text-[#212121]">
                {{ order.order_code }}
              </h2>
              <span
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                :class="currentStatusMeta.badgeClass"
              >
                {{ currentStatusMeta.label }}
              </span>
              <span class="text-xs text-neutral-400">
                &bull; {{ order.created_label || 'Baru saja' }}
              </span>
            </div>
          </div>

          <button
            type="button"
            @click="closeModal"
            class="p-2 rounded-full hover:bg-neutral-100 text-neutral-500 transition-colors cursor-pointer"
            aria-label="Tutup detail pesanan"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
          <!-- 4-Step Timeline or Cancelled Alert -->
          <div v-if="order.status !== 'cancelled'" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
            <div
              v-for="(step, idx) in timelineSteps"
              :key="step.key"
              class="p-3 rounded-xl border text-xs space-y-1 transition-all"
              :class="
                idx <= currentStepIndex
                  ? 'bg-[#212121] text-white border-[#212121]'
                  : 'bg-[#f5f4f0] text-neutral-400 border-transparent'
              "
            >
              <p class="text-[10px] font-bold uppercase tracking-wider opacity-75">Step 0{{ idx + 1 }}</p>
              <p class="font-bold">{{ step.label }}</p>
            </div>
          </div>

          <div v-else class="p-4 rounded-xl bg-red-50 border border-red-100 text-xs text-red-700 flex items-start gap-2.5">
            <Ban class="w-4 h-4 shrink-0 mt-0.5" />
            <div>
              <p class="font-bold uppercase">Pesanan Dibatalkan</p>
              <p class="mt-0.5">{{ order.cancel_reason || 'Pesanan ini telah dibatalkan.' }}</p>
            </div>
          </div>

          <!-- Action Panel A: Input Resi & Kirim (processing) -->
          <section
            v-if="order.status === 'processing'"
            class="p-5 rounded-2xl bg-[#f5f4f0] border border-neutral-200/80 space-y-4"
          >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#212121] text-white flex items-center justify-center shrink-0">
                  <Truck class="w-4 h-4" />
                </div>
                <div>
                  <h3 class="text-xs font-bold tracking-wider uppercase text-[#212121]">
                    Update Pengiriman &amp; Input Resi
                  </h3>
                  <p class="text-[11px] text-neutral-500">
                    Pembayaran sudah lunas via {{ order.payment_method }}. Masukkan kurir &amp; nomor resi untuk mengirim pesanan.
                  </p>
                </div>
              </div>
            </div>

            <form @submit.prevent="submitShipping" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
              <div class="sm:col-span-4 space-y-1">
                <label class="block text-[10px] font-bold tracking-wider uppercase text-neutral-500">
                  Kurir Pengiriman
                </label>
                <select
                  v-model="shipForm.courierName"
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 text-xs font-medium text-[#212121] focus:outline-none focus:border-[#212121]"
                >
                  <option v-for="courier in courierOptions" :key="courier" :value="courier">
                    {{ courier }}
                  </option>
                </select>
              </div>

              <div class="sm:col-span-5 space-y-1">
                <div class="flex items-center justify-between">
                  <label class="block text-[10px] font-bold tracking-wider uppercase text-neutral-500">
                    Nomor Resi
                  </label>
                  <button
                    type="button"
                    @click="generateTrackingNumber"
                    class="text-[10px] font-bold text-[#212121] underline underline-offset-4 cursor-pointer"
                  >
                    Generate Resi
                  </button>
                </div>
                <input
                  v-model.trim="shipForm.trackingNumber"
                  type="text"
                  required
                  placeholder="cth: JNE-88291044721ID"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-neutral-200 font-mono text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121]"
                />
              </div>

              <div class="sm:col-span-3">
                <button
                  type="submit"
                  class="w-full py-2.5 px-4 rounded-full bg-[#212121] text-white text-xs font-bold tracking-wider uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
                >
                  Simpan Resi &amp; Kirim
                </button>
              </div>
            </form>
          </section>

          <!-- Action Panel B: Info Pengiriman (shipped / completed) -->
          <section
            v-if="order.status === 'shipped' || order.status === 'completed'"
            class="p-4 sm:p-5 rounded-2xl bg-[#faf9f6] border border-neutral-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
          >
            <div class="space-y-1">
              <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                INFORMASI PENGIRIMAN
              </p>
              <p class="text-xs text-neutral-600">
                Kurir: <strong class="text-[#212121]">{{ order.courier_name }}</strong>
              </p>
              <div class="flex items-center gap-2">
                <span class="text-xs text-neutral-600">No. Resi:</span>
                <span class="font-mono text-xs font-bold text-[#212121]">
                  {{ order.tracking_number || '-' }}
                </span>
                <button
                  v-if="order.tracking_number"
                  type="button"
                  @click="copyTrackingNumber"
                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white border border-neutral-200 text-[10px] font-semibold text-[#212121] hover:border-[#212121] cursor-pointer"
                >
                  <Copy class="w-3 h-3" />
                  <span>{{ copiedResi ? 'Tersalin' : 'Salin' }}</span>
                </button>
              </div>
            </div>

            <button
              v-if="order.status === 'shipped'"
              type="button"
              @click="$emit('complete', order.order_code)"
              class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-emerald-700 text-white text-xs font-bold uppercase tracking-wider hover:bg-emerald-800 transition-colors cursor-pointer shrink-0"
            >
              <CircleCheck class="w-4 h-4" />
              <span>Tandai Selesai</span>
            </button>
          </section>

          <!-- Main 2-Column Details -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Left: Items -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-neutral-200/80 p-5 space-y-4">
              <h3 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
                Item Pesanan ({{ order.items?.length || 0 }})
              </h3>

              <div class="divide-y divide-neutral-100">
                <div
                  v-for="(item, idx) in order.items"
                  :key="idx"
                  class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3"
                >
                  <div class="flex items-center gap-3 min-w-0">
                    <img
                      :src="item.image"
                      :alt="item.product_name_snapshot"
                      class="w-14 h-14 rounded-xl object-cover shrink-0 bg-[#f5f4f0]"
                    />
                    <div class="min-w-0">
                      <p class="text-xs font-bold uppercase text-[#212121] truncate">
                        {{ item.product_name_snapshot }}
                      </p>
                      <p class="text-[11px] text-neutral-500">
                        {{ item.variant_snapshot?.color }} &bull; EU {{ item.variant_snapshot?.size }}
                      </p>
                      <p class="text-[10px] font-mono text-neutral-400">
                        {{ item.variant_snapshot?.sku || '-' }}
                      </p>
                    </div>
                  </div>

                  <div class="text-right shrink-0 text-xs">
                    <p class="text-neutral-500">{{ item.quantity }} &times; {{ formatRupiah(item.unit_price) }}</p>
                    <p class="font-bold text-[#212121] mt-0.5">{{ formatRupiah(item.line_total) }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right: Address & Payment -->
            <div class="lg:col-span-5 space-y-4">
              <div class="bg-white rounded-2xl border border-neutral-200/80 p-5 space-y-2">
                <h3 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
                  Alamat Pengiriman
                </h3>
                <div class="text-xs text-neutral-600 space-y-1">
                  <p class="font-bold text-[#212121]">
                    {{ order.address_snapshot?.recipient_name }}
                    <span class="font-normal text-neutral-500">({{ order.address_snapshot?.phone }})</span>
                  </p>
                  <p class="leading-relaxed">
                    {{ order.address_snapshot?.address_line }}, {{ order.address_snapshot?.city }},
                    {{ order.address_snapshot?.province }} {{ order.address_snapshot?.postal_code }}
                  </p>
                </div>
              </div>

              <div class="bg-white rounded-2xl border border-neutral-200/80 p-5 space-y-3">
                <h3 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
                  Rincian Pembayaran
                </h3>
                <div class="space-y-1.5 text-xs text-neutral-600">
                  <div class="flex justify-between">
                    <span>Metode</span>
                    <span class="font-semibold text-[#212121]">{{ order.payment_method }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="font-semibold text-[#212121]">{{ formatRupiah(order.subtotal) }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span>Ongkos Kirim</span>
                    <span class="font-semibold text-[#212121]">
                      {{ order.shipping_cost === 0 ? 'Gratis' : formatRupiah(order.shipping_cost) }}
                    </span>
                  </div>
                  <div v-if="order.discount_amount > 0" class="flex justify-between text-emerald-700">
                    <span>Diskon ({{ order.voucher_code || 'PROMO' }})</span>
                    <span class="font-bold">-{{ formatRupiah(order.discount_amount) }}</span>
                  </div>
                </div>
                <div class="pt-2.5 border-t border-neutral-100 flex items-baseline justify-between">
                  <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">Total</span>
                  <span class="text-base font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Panel C: Cancel Order with Stock Restoration -->
          <section
            v-if="order.status === 'pending_payment' || order.status === 'processing'"
            class="p-4 rounded-2xl border border-red-200/80 bg-red-50/40 space-y-3"
          >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div>
                <p class="text-xs font-bold uppercase text-red-700">Batalkan Pesanan</p>
                <p class="text-[11px] text-neutral-600">
                  Pembatalan sebelum dikirim akan mengembalikan seluruh stok varian secara otomatis.
                </p>
              </div>
              <button
                v-if="!cancelFormOpen"
                type="button"
                @click="cancelFormOpen = true"
                class="px-4 py-2 rounded-full border border-red-300 text-red-600 hover:bg-red-600 hover:text-white text-[11px] font-bold uppercase tracking-wider transition-colors cursor-pointer self-start sm:self-auto"
              >
                Batalkan Pesanan
              </button>
            </div>

            <form v-if="cancelFormOpen" @submit.prevent="submitCancel" class="space-y-2.5 pt-1">
              <input
                v-model.trim="cancelReason"
                type="text"
                required
                placeholder="Alasan pembatalan (cth: Stok fisik rusak / Permintaan pembeli)..."
                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-red-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-red-500"
              />
              <div class="flex items-center justify-end gap-2">
                <button
                  type="button"
                  @click="cancelFormOpen = false"
                  class="px-4 py-2 rounded-full border border-neutral-300 bg-white text-[11px] font-bold uppercase tracking-wider text-[#212121] cursor-pointer"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  class="px-5 py-2 rounded-full bg-red-600 text-white text-[11px] font-bold uppercase tracking-wider hover:bg-red-700 cursor-pointer"
                >
                  Konfirmasi Batalkan &amp; Pulihkan Stok
                </button>
              </div>
            </form>
          </section>
        </div>

        <!-- Sticky Footer -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
          <div class="flex flex-wrap items-center gap-2">
            <button
              type="button"
              @click="$emit('print', { order, docType: 'invoice' })"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-xs font-bold uppercase tracking-wider text-[#212121] transition-colors cursor-pointer"
            >
              <FileText class="w-3.5 h-3.5" />
              <span>Cetak Invoice</span>
            </button>
            <button
              type="button"
              @click="$emit('print', { order, docType: 'label' })"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#f5f4f0] hover:bg-[#eceae4] text-xs font-bold uppercase tracking-wider text-[#212121] transition-colors cursor-pointer"
            >
              <Printer class="w-3.5 h-3.5" />
              <span>Cetak Label</span>
            </button>
          </div>

          <button
            type="button"
            @click="closeModal"
            class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer ml-auto"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { reactive, ref, computed, watch } from 'vue';
import { Ban, CircleCheck, Copy, FileText, Printer, Truck, X } from 'lucide-vue-next';
import { ORDER_STATUS_META } from '../../data/orders';
import { formatRupiah } from '../../utils/formatters';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  order: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['update:modelValue', 'ship', 'cancel', 'complete', 'print']);

const courierOptions = [
  'JNE Reguler',
  'JNE YES',
  'SiCepat REG',
  'SiCepat BEST',
  'J&T Express',
  'AnterAja',
  'GoSend Instant',
];

const timelineSteps = [
  { key: 'pending_payment', label: 'Menunggu Bayar' },
  { key: 'processing', label: 'Dibayar / Dikemas' },
  { key: 'shipped', label: 'Dikirim' },
  { key: 'completed', label: 'Selesai' },
];

const shipForm = reactive({
  courierName: 'JNE Reguler',
  trackingNumber: '',
});

const cancelFormOpen = ref(false);
const cancelReason = ref('');
const copiedResi = ref(false);

const currentStatusMeta = computed(
  () => ORDER_STATUS_META[props.order?.status] || ORDER_STATUS_META.pending_payment
);

const currentStepIndex = computed(() =>
  timelineSteps.findIndex((s) => s.key === props.order?.status)
);

watch(
  () => [props.modelValue, props.order],
  ([open, ord]) => {
    if (!open || !ord) {
      return;
    }
    const matchedCourier = courierOptions.find((c) =>
      String(ord.courier_name || '').toLowerCase().includes(c.split(' ')[0].toLowerCase())
    );
    shipForm.courierName = matchedCourier || courierOptions[0];
    shipForm.trackingNumber = ord.tracking_number || '';
    cancelFormOpen.value = false;
    cancelReason.value = '';
    copiedResi.value = false;
  },
  { immediate: true }
);

function generateTrackingNumber() {
  const prefix = shipForm.courierName.split(' ')[0].replace(/[^A-Za-z]/g, '').toUpperCase() || 'SNK';
  const digits = Math.floor(10000000000 + Math.random() * 89999999999);
  shipForm.trackingNumber = `${prefix}-${digits}ID`;
}

function submitShipping() {
  if (!props.order || !shipForm.trackingNumber) {
    return;
  }
  emit('ship', {
    orderCode: props.order.order_code,
    courierName: shipForm.courierName,
    trackingNumber: shipForm.trackingNumber,
  });
}

function submitCancel() {
  if (!props.order || !cancelReason.value) {
    return;
  }
  emit('cancel', {
    orderCode: props.order.order_code,
    reason: cancelReason.value,
  });
  cancelFormOpen.value = false;
}

async function copyTrackingNumber() {
  if (!props.order?.tracking_number) {
    return;
  }
  try {
    await navigator.clipboard.writeText(props.order.tracking_number);
  } catch {
    // ignore clipboard restrictions
  }
  copiedResi.value = true;
  setTimeout(() => {
    copiedResi.value = false;
  }, 2000);
}

function closeModal() {
  emit('update:modelValue', false);
}
</script>
