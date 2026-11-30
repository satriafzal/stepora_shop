<template>
  <Teleport to="body">
    <div
      v-if="modelValue && order"
      class="fixed inset-0 z-50 bg-black/55 backdrop-blur-[1px] flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-neutral-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex flex-wrap items-center justify-between gap-3 bg-white shrink-0">
          <div class="flex items-center gap-3">
            <div class="inline-flex items-center p-1 rounded-full bg-[#f5f4f0]">
              <button
                type="button"
                @click="docType = 'invoice'"
                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                :class="docType === 'invoice' ? 'bg-[#212121] text-white' : 'text-neutral-500 hover:text-[#212121]'"
              >
                <FileText class="w-3.5 h-3.5" />
                <span>Invoice</span>
              </button>
              <button
                type="button"
                @click="docType = 'label'"
                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                :class="docType === 'label' ? 'bg-[#212121] text-white' : 'text-neutral-500 hover:text-[#212121]'"
              >
                <Printer class="w-3.5 h-3.5" />
                <span>Label Pengiriman</span>
              </button>
            </div>
          </div>

          <button
            type="button"
            @click="closeModal"
            class="p-2 rounded-full hover:bg-neutral-100 text-neutral-500 transition-colors cursor-pointer"
            aria-label="Tutup preview cetak"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <!-- Preview Body -->
        <div class="flex-1 overflow-y-auto p-6 bg-[#f5f4f0]">
          <!-- DOCUMENT A: PRINT-FRIENDLY INVOICE -->
          <div
            v-if="docType === 'invoice'"
            ref="printAreaRef"
            class="bg-white rounded-2xl border border-neutral-200 p-6 sm:p-8 space-y-6 shadow-xs text-xs text-[#212121]"
          >
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-neutral-200 pb-5">
              <div>
                <p class="font-serif italic text-3xl leading-none text-[#212121]">stepora</p>
                <p class="text-[11px] text-neutral-500 mt-1.5">
                  Stepora Sneakers Flagship Store &bull; Jakarta, Indonesia
                </p>
                <p class="text-[11px] text-neutral-500">support@stepora.id</p>
              </div>

              <div class="sm:text-right space-y-1">
                <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-neutral-400">
                  INVOICE RESMI
                </p>
                <p class="text-base font-mono font-bold text-[#212121]">
                  {{ order.order_code }}
                </p>
                <p class="text-[11px] text-neutral-500">
                  Tanggal: <strong class="text-[#212121]">{{ order.created_label || '-' }}</strong>
                </p>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#f5f4f0] text-[10px] font-bold uppercase">
                  {{ statusLabel }}
                </span>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="p-4 rounded-xl bg-[#faf9f6] border border-neutral-100 space-y-1">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  Ditagihkan &amp; Dikirim Kepada
                </p>
                <p class="font-bold text-sm text-[#212121]">
                  {{ order.address_snapshot?.recipient_name }}
                </p>
                <p class="text-neutral-600">{{ order.address_snapshot?.phone }}</p>
                <p class="text-neutral-600 leading-relaxed">
                  {{ order.address_snapshot?.address_line }}, {{ order.address_snapshot?.city }},
                  {{ order.address_snapshot?.province }} {{ order.address_snapshot?.postal_code }}
                </p>
              </div>

              <div class="p-4 rounded-xl bg-[#faf9f6] border border-neutral-100 space-y-1">
                <p class="text-[10px] font-bold tracking-widest uppercase text-neutral-400">
                  Info Pembayaran &amp; Pengiriman
                </p>
                <p class="text-neutral-600">
                  Metode: <strong class="text-[#212121]">{{ order.payment_method }}</strong>
                </p>
                <p class="text-neutral-600">
                  Status Bayar: <strong class="text-[#212121]">{{ order.payment_due_label || '-' }}</strong>
                </p>
                <p class="text-neutral-600">
                  Kurir: <strong class="text-[#212121]">{{ order.courier_name || '-' }}</strong>
                </p>
                <p v-if="order.tracking_number" class="text-neutral-600">
                  No. Resi: <strong class="font-mono text-[#212121]">{{ order.tracking_number }}</strong>
                </p>
              </div>
            </div>

            <div class="overflow-x-auto border border-neutral-200 rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-[#faf9f6] border-b border-neutral-200 text-[10px] font-bold tracking-widest uppercase text-neutral-500">
                  <tr>
                    <th class="py-3 px-4">Produk &amp; SKU</th>
                    <th class="py-3 px-3">Varian</th>
                    <th class="py-3 px-3 text-center">Qty</th>
                    <th class="py-3 px-3 text-right">Harga Satuan</th>
                    <th class="py-3 px-4 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                  <tr v-for="(item, idx) in order.items" :key="idx">
                    <td class="py-3 px-4">
                      <p class="font-bold uppercase text-[#212121]">{{ item.product_name_snapshot }}</p>
                      <p class="text-[10px] font-mono text-neutral-400">{{ item.variant_snapshot?.sku || '-' }}</p>
                    </td>
                    <td class="py-3 px-3 text-neutral-600">
                      {{ item.variant_snapshot?.color }} &bull; EU {{ item.variant_snapshot?.size }}
                    </td>
                    <td class="py-3 px-3 text-center font-bold">{{ item.quantity }}</td>
                    <td class="py-3 px-3 text-right">{{ formatRupiah(item.unit_price) }}</td>
                    <td class="py-3 px-4 text-right font-bold">{{ formatRupiah(item.line_total) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="flex justify-end">
              <div class="w-full sm:w-72 space-y-2 text-xs">
                <div class="flex justify-between text-neutral-600">
                  <span>Subtotal Produk</span>
                  <span class="font-semibold text-[#212121]">{{ formatRupiah(order.subtotal) }}</span>
                </div>
                <div class="flex justify-between text-neutral-600">
                  <span>Ongkos Kirim</span>
                  <span class="font-semibold text-[#212121]">
                    {{ order.shipping_cost === 0 ? 'Gratis' : formatRupiah(order.shipping_cost) }}
                  </span>
                </div>
                <div v-if="order.discount_amount > 0" class="flex justify-between text-emerald-700">
                  <span>Diskon ({{ order.voucher_code || 'PROMO' }})</span>
                  <span class="font-bold">-{{ formatRupiah(order.discount_amount) }}</span>
                </div>
                <div class="pt-2.5 border-t border-neutral-200 flex justify-between items-baseline">
                  <span class="font-bold uppercase tracking-wider">Total Pembayaran</span>
                  <span class="text-base font-bold">{{ formatRupiah(order.total_price) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- DOCUMENT B: PRINT-FRIENDLY SHIPPING LABEL -->
          <div
            v-else
            ref="printAreaRef"
            class="bg-white rounded-2xl border-2 border-[#212121] p-6 sm:p-8 max-w-xl mx-auto space-y-5 shadow-xs text-xs text-[#212121]"
          >
            <div class="flex items-center justify-between border-b-2 border-[#212121] pb-4">
              <div>
                <p class="font-serif italic text-3xl leading-none text-[#212121]">stepora</p>
                <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-neutral-500 mt-1">
                  SHIPPING LABEL / RESI PENGIRIMAN
                </p>
              </div>
              <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-full bg-[#212121] text-white text-[11px] font-bold uppercase tracking-wider">
                  {{ order.courier_name || 'Reguler' }}
                </span>
              </div>
            </div>

            <div class="p-4 rounded-xl bg-[#f5f4f0] border border-neutral-300 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-500">Nomor Order</p>
                <p class="font-mono font-bold text-sm text-[#212121]">{{ order.order_code }}</p>
              </div>
              <div class="sm:text-right">
                <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-500">Nomor Resi</p>
                <p class="font-mono font-bold text-base text-[#212121]">
                  {{ order.tracking_number || 'MENUNGGU INPUT RESI' }}
                </p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-b border-dashed border-neutral-300 pb-4">
              <div class="space-y-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">Pengirim</p>
                <p class="font-bold text-[#212121]">STEPORA WAREHOUSE</p>
                <p class="text-neutral-600">Jl. Kemang Raya No. 88, Jakarta Selatan 12730</p>
                <p class="text-neutral-600">Telp: (021) 555-0192</p>
              </div>

              <div class="space-y-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">Penerima</p>
                <p class="font-bold text-sm text-[#212121]">{{ order.address_snapshot?.recipient_name }}</p>
                <p class="font-semibold text-[#212121]">{{ order.address_snapshot?.phone }}</p>
                <p class="text-neutral-600 leading-relaxed">
                  {{ order.address_snapshot?.address_line }}, {{ order.address_snapshot?.city }},
                  {{ order.address_snapshot?.province }} {{ order.address_snapshot?.postal_code }}
                </p>
              </div>
            </div>

            <div class="space-y-2">
              <p class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">
                Isi Paket ({{ totalQty }} pasang)
              </p>
              <div class="divide-y divide-neutral-100 border border-neutral-200 rounded-xl px-3">
                <div
                  v-for="(item, idx) in order.items"
                  :key="idx"
                  class="py-2 flex items-center justify-between gap-3"
                >
                  <div class="min-w-0">
                    <p class="font-bold uppercase truncate">{{ item.product_name_snapshot }}</p>
                    <p class="text-[11px] text-neutral-500">
                      {{ item.variant_snapshot?.color }} &bull; EU {{ item.variant_snapshot?.size }}
                      <span v-if="item.variant_snapshot?.sku" class="font-mono">({{ item.variant_snapshot.sku }})</span>
                    </p>
                  </div>
                  <span class="font-bold shrink-0">&times; {{ item.quantity }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-white flex items-center justify-between gap-3 shrink-0">
          <p class="text-[11px] text-neutral-500 hidden sm:block">
            Klik <strong>Cetak Sekarang</strong> untuk membuka jendela cetak bersih (Print / Save as PDF).
          </p>

          <div class="flex items-center gap-2.5 ml-auto">
            <button
              type="button"
              @click="closeModal"
              class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-bold uppercase tracking-wider text-[#212121] hover:bg-neutral-50 cursor-pointer"
            >
              Tutup
            </button>
            <button
              type="button"
              @click="printDocument"
              class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 transition-colors cursor-pointer"
            >
              <Printer class="w-4 h-4" />
              <span>Cetak Sekarang</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { FileText, Printer, X } from 'lucide-vue-next';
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
  initialDocType: {
    type: String,
    default: 'invoice',
  },
});

const emit = defineEmits(['update:modelValue']);

const docType = ref('invoice');
const printAreaRef = ref(null);

watch(
  () => [props.modelValue, props.initialDocType],
  ([open, initial]) => {
    if (open) {
      docType.value = initial === 'label' ? 'label' : 'invoice';
    }
  },
  { immediate: true }
);

const statusLabel = computed(
  () => ORDER_STATUS_META[props.order?.status]?.label || props.order?.status || '-'
);

const totalQty = computed(() =>
  (props.order?.items || []).reduce((sum, item) => sum + (Number(item.quantity) || 1), 0)
);

function closeModal() {
  emit('update:modelValue', false);
}

function escapeHtml(val) {
  return String(val ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function printDocument() {
  if (!props.order) {
    return;
  }

  const order = props.order;
  const addr = order.address_snapshot || {};
  const win = window.open('', '_blank', 'width=880,height=720');
  if (!win) {
    window.print();
    return;
  }

  const isLabel = docType.value === 'label';
  const titleText = isLabel
    ? `Label Pengiriman - ${escapeHtml(order.order_code)}`
    : `Invoice - ${escapeHtml(order.order_code)}`;

  const itemsRows = (order.items || [])
    .map(
      (item) => `
      <tr>
        <td style="padding:10px 8px;border-bottom:1px solid #eee;">
          <strong>${escapeHtml(item.product_name_snapshot)}</strong><br/>
          <small style="color:#666;font-family:monospace;">${escapeHtml(item.variant_snapshot?.sku || '-')}</small>
        </td>
        <td style="padding:10px 8px;border-bottom:1px solid #eee;">
          ${escapeHtml(item.variant_snapshot?.color || '-')} &bull; EU ${escapeHtml(item.variant_snapshot?.size || '-')}
        </td>
        <td style="padding:10px 8px;border-bottom:1px solid #eee;text-align:center;">${escapeHtml(item.quantity)}</td>
        <td style="padding:10px 8px;border-bottom:1px solid #eee;text-align:right;">${escapeHtml(formatRupiah(item.unit_price))}</td>
        <td style="padding:10px 8px;border-bottom:1px solid #eee;text-align:right;"><strong>${escapeHtml(formatRupiah(item.line_total))}</strong></td>
      </tr>`
    )
    .join('');

  const labelItems = (order.items || [])
    .map(
      (item) => `
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #eee;">
        <div>
          <strong>${escapeHtml(item.product_name_snapshot)}</strong><br/>
          <small style="color:#555;">${escapeHtml(item.variant_snapshot?.color || '-')} &bull; EU ${escapeHtml(item.variant_snapshot?.size || '-')}</small>
        </div>
        <strong>&times; ${escapeHtml(item.quantity)}</strong>
      </div>`
    )
    .join('');

  const bodyHtml = isLabel
    ? `
      <div style="max-width:560px;margin:0 auto;border:2px solid #212121;border-radius:12px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #212121;padding-bottom:14px;margin-bottom:16px;">
          <div>
            <div style="font-family:Georgia,serif;font-style:italic;font-size:28px;font-weight:bold;">stepora</div>
            <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#666;">SHIPPING LABEL</div>
          </div>
          <div style="background:#212121;color:#fff;padding:6px 12px;border-radius:999px;font-size:11px;font-weight:bold;">
            ${escapeHtml(order.courier_name || 'Reguler')}
          </div>
        </div>
        <div style="background:#f5f4f0;padding:12px 14px;border-radius:8px;display:flex;justify-content:space-between;margin-bottom:16px;">
          <div><small style="color:#666;display:block;">NOMOR ORDER</small><strong style="font-family:monospace;">${escapeHtml(order.order_code)}</strong></div>
          <div style="text-align:right;"><small style="color:#666;display:block;">NOMOR RESI</small><strong style="font-family:monospace;font-size:15px;">${escapeHtml(order.tracking_number || 'MENUNGGU RESI')}</strong></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;border-bottom:1px dashed #ccc;padding-bottom:14px;margin-bottom:14px;">
          <div><small style="color:#888;text-transform:uppercase;font-weight:bold;">Pengirim</small><p style="margin:4px 0 0;"><strong>STEPORA WAREHOUSE</strong><br/>Jl. Kemang Raya No. 88, Jakarta Selatan 12730<br/>(021) 555-0192</p></div>
          <div><small style="color:#888;text-transform:uppercase;font-weight:bold;">Penerima</small><p style="margin:4px 0 0;"><strong>${escapeHtml(addr.recipient_name)}</strong><br/>${escapeHtml(addr.phone)}<br/>${escapeHtml(addr.address_line)}, ${escapeHtml(addr.city)}, ${escapeHtml(addr.province)} ${escapeHtml(addr.postal_code)}</p></div>
        </div>
        <div><small style="color:#888;text-transform:uppercase;font-weight:bold;">Isi Paket (${escapeHtml(totalQty.value)} pasang)</small>${labelItems}</div>
      </div>`
    : `
      <div style="max-width:740px;margin:0 auto;">
        <div style="display:flex;justify-content:space-between;border-bottom:1px solid #ddd;padding-bottom:16px;margin-bottom:20px;">
          <div>
            <div style="font-family:Georgia,serif;font-style:italic;font-size:30px;font-weight:bold;">stepora</div>
            <p style="margin:6px 0 0;color:#666;">Stepora Sneakers Flagship Store &bull; Jakarta, Indonesia<br/>support@stepora.id</p>
          </div>
          <div style="text-align:right;">
            <small style="letter-spacing:2px;color:#888;text-transform:uppercase;font-weight:bold;">INVOICE RESMI</small>
            <div style="font-family:monospace;font-size:16px;font-weight:bold;margin:4px 0;">${escapeHtml(order.order_code)}</div>
            <div style="color:#666;">Tanggal: ${escapeHtml(order.created_label || '-')} &bull; Status: <strong>${escapeHtml(statusLabel.value)}</strong></div>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
          <div style="background:#faf9f6;padding:12px 14px;border-radius:8px;">
            <small style="color:#888;text-transform:uppercase;font-weight:bold;">Penerima</small>
            <p style="margin:6px 0 0;"><strong>${escapeHtml(addr.recipient_name)}</strong> (${escapeHtml(addr.phone)})<br/>${escapeHtml(addr.address_line)}, ${escapeHtml(addr.city)}, ${escapeHtml(addr.province)} ${escapeHtml(addr.postal_code)}</p>
          </div>
          <div style="background:#faf9f6;padding:12px 14px;border-radius:8px;">
            <small style="color:#888;text-transform:uppercase;font-weight:bold;">Pembayaran &amp; Pengiriman</small>
            <p style="margin:6px 0 0;">Metode: <strong>${escapeHtml(order.payment_method)}</strong><br/>Kurir: <strong>${escapeHtml(order.courier_name || '-')}</strong><br/>Resi: <strong style="font-family:monospace;">${escapeHtml(order.tracking_number || '-')}</strong></p>
          </div>
        </div>
        <table style="width:100%;border-collapse:collapse;margin-bottom:20px;">
          <thead>
            <tr style="background:#faf9f6;text-align:left;font-size:11px;text-transform:uppercase;color:#666;">
              <th style="padding:10px 8px;border-bottom:1px solid #ddd;">Produk &amp; SKU</th>
              <th style="padding:10px 8px;border-bottom:1px solid #ddd;">Varian</th>
              <th style="padding:10px 8px;border-bottom:1px solid #ddd;text-align:center;">Qty</th>
              <th style="padding:10px 8px;border-bottom:1px solid #ddd;text-align:right;">Harga</th>
              <th style="padding:10px 8px;border-bottom:1px solid #ddd;text-align:right;">Subtotal</th>
            </tr>
          </thead>
          <tbody>${itemsRows}</tbody>
        </table>
        <div style="width:280px;margin-left:auto;font-size:13px;">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Subtotal</span><strong>${escapeHtml(formatRupiah(order.subtotal))}</strong></div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Ongkos Kirim</span><strong>${order.shipping_cost === 0 ? 'Gratis' : escapeHtml(formatRupiah(order.shipping_cost))}</strong></div>
          ${order.discount_amount > 0 ? `<div style="display:flex;justify-content:space-between;margin-bottom:6px;color:#047857;"><span>Diskon</span><strong>-${escapeHtml(formatRupiah(order.discount_amount))}</strong></div>` : ''}
          <div style="display:flex;justify-content:space-between;border-top:2px solid #212121;padding-top:10px;font-size:15px;"><strong>Total Tagihan</strong><strong>${escapeHtml(formatRupiah(order.total_price))}</strong></div>
        </div>
      </div>`;

  win.document.write(
    `<!DOCTYPE html><html><head><title>${titleText}</title><style>body{font-family:system-ui,-apple-system,sans-serif;padding:28px;color:#212121;font-size:12px;}@media print{body{padding:0;}}</style></head><body>${bodyHtml}</body></html>`
  );
  win.document.close();
  win.focus();
  setTimeout(() => {
    win.print();
  }, 200);
}
</script>
