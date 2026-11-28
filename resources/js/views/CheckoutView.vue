<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/" class="hover:text-[#212121] transition-colors">Home</router-link>
        <span>/</span>
        <router-link to="/cart" class="hover:text-[#212121] transition-colors">Shopping Bag</router-link>
        <span>/</span>
        <span class="text-[#212121] font-medium">Checkout</span>
      </div>

      <router-link
        to="/cart"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        <span>Back to Bag</span>
      </router-link>
    </div>

    <!-- Empty Selection Fallback -->
    <section
      v-if="checkoutItems.length === 0"
      class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-4 shadow-sm"
    >
      <h2 class="text-lg font-bold text-[#212121] uppercase">Belum Ada Item untuk Checkout</h2>
      <p class="text-xs sm:text-sm text-neutral-500 max-w-md mx-auto">
        Silakan pilih minimal 1 sepatu di halaman keranjang belanja terlebih dahulu.
      </p>
      <router-link
        to="/cart"
        class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
      >
        Kembali ke Keranjang
      </router-link>
    </section>

    <template v-else>
      <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#212121] uppercase">Checkout</h1>
        <p class="text-xs sm:text-sm text-neutral-500 mt-0.5">
          Pilih alamat, kurir, dan metode pembayaran. Pembayaran wajib diselesaikan dalam 5 menit.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column -->
        <div class="lg:col-span-7 space-y-5">
          <!-- 1. Alamat Pengiriman -->
          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">1. Alamat Pengiriman</h2>
              <button
                type="button"
                @click="showNewAddressForm = !showNewAddressForm"
                class="text-xs font-semibold text-[#212121] underline underline-offset-4 hover:opacity-70 cursor-pointer"
              >
                {{ showNewAddressForm ? 'Batal' : '+ Tambah Alamat Baru' }}
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div
                v-for="addr in addresses"
                :key="addr.id"
                @click="selectedAddressId = addr.id"
                class="p-4 rounded-xl border text-xs space-y-1.5 cursor-pointer transition-all"
                :class="
                  selectedAddressId === addr.id
                    ? 'border-[#212121] bg-[#f8f7f4] ring-1 ring-[#212121]'
                    : 'border-neutral-200 hover:border-neutral-400'
                "
              >
                <div class="flex items-center justify-between">
                  <span class="font-bold uppercase tracking-wider text-[10px] px-2 py-0.5 rounded-full bg-white border border-neutral-200 text-[#212121]">
                    {{ addr.label }}
                  </span>
                  <span v-if="addr.is_default" class="text-[10px] font-bold uppercase text-emerald-700">Utama</span>
                </div>
                <p class="font-bold text-[#212121] pt-1">{{ addr.recipient_name }}</p>
                <p class="text-neutral-500">{{ addr.phone }}</p>
                <p class="text-neutral-600 leading-relaxed line-clamp-2">
                  {{ addr.address_line }}, {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}
                </p>
              </div>
            </div>

            <form
              v-if="showNewAddressForm"
              @submit.prevent="saveNewAddress"
              class="pt-4 border-t border-neutral-100 space-y-3"
            >
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input v-model.trim="newAddress.label" type="text" required placeholder="Label alamat (cth: Rumah / Kantor)" class="checkout-input" />
                <input v-model.trim="newAddress.recipient_name" type="text" required placeholder="Nama lengkap penerima" class="checkout-input" />
                <input v-model.trim="newAddress.phone" type="text" required placeholder="Nomor telepon / WhatsApp" class="checkout-input" />
                <input v-model.trim="newAddress.city" type="text" required placeholder="Kota / Kabupaten" class="checkout-input" />
                <input v-model.trim="newAddress.province" type="text" required placeholder="Provinsi" class="checkout-input" />
                <input v-model.trim="newAddress.postal_code" type="text" required placeholder="Kode Pos" class="checkout-input" />
              </div>
              <input v-model.trim="newAddress.address_line" type="text" required placeholder="Nama jalan, gedung, no. rumah, RT/RW" class="checkout-input" />
              <div class="flex justify-end">
                <button
                  type="submit"
                  class="px-5 py-2 rounded-full bg-[#212121] text-white text-[11px] font-bold tracking-widest uppercase hover:bg-neutral-800 cursor-pointer"
                >
                  Simpan &amp; Gunakan Alamat
                </button>
              </div>
            </form>
          </section>

          <!-- 2. Metode Pengiriman -->
          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">2. Metode Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div
                v-for="courier in courierOptions"
                :key="courier.id"
                @click="selectedCourierId = courier.id"
                class="p-4 rounded-xl border text-xs space-y-1 cursor-pointer transition-all"
                :class="
                  selectedCourierId === courier.id
                    ? 'border-[#212121] bg-[#f8f7f4] ring-1 ring-[#212121]'
                    : 'border-neutral-200 hover:border-neutral-400'
                "
              >
                <span class="font-bold text-[#212121]">{{ courier.name }}</span>
                <p class="text-[11px] text-neutral-500">{{ courier.eta }}</p>
                <p class="font-bold text-[#212121] pt-1">
                  <template v-if="courier.id === 'reguler' && subtotal >= FREE_SHIPPING_THRESHOLD">
                    <span class="text-emerald-700">Gratis</span>
                    <span class="line-through text-neutral-400 font-normal ml-1 text-[11px]">{{ formatRupiah(courier.cost) }}</span>
                  </template>
                  <template v-else>{{ formatRupiah(courier.cost) }}</template>
                </p>
              </div>
            </div>
          </section>

          <!-- 3. Metode Pembayaran: QRIS & Virtual Account -->
          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">3. Metode Pembayaran</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div
                v-for="method in paymentMethods"
                :key="method.id"
                @click="selectedPaymentType = method.id"
                class="p-4 rounded-xl border space-y-1 cursor-pointer transition-all"
                :class="
                  selectedPaymentType === method.id
                    ? 'border-[#212121] bg-[#f8f7f4] ring-1 ring-[#212121]'
                    : 'border-neutral-200 hover:border-neutral-400'
                "
              >
                <p class="text-xs font-bold text-[#212121]">{{ method.name }}</p>
                <p class="text-[11px] text-neutral-500">{{ method.description }}</p>
              </div>
            </div>

            <!-- Bank selector (only for Virtual Account) -->
            <div v-if="selectedPaymentType === 'va'" class="pt-3 border-t border-neutral-100 space-y-2">
              <p class="text-[11px] font-bold tracking-wider uppercase text-neutral-500">Pilih Bank</p>
              <div class="grid grid-cols-4 gap-2">
                <button
                  v-for="bank in VA_BANKS"
                  :key="bank.code"
                  type="button"
                  @click="selectedBankCode = bank.code"
                  class="py-2.5 rounded-xl text-xs font-bold border transition-colors cursor-pointer"
                  :class="
                    selectedBankCode === bank.code
                      ? 'bg-[#212121] text-white border-[#212121]'
                      : 'bg-[#f5f4f0] text-[#212121] border-transparent hover:border-neutral-300'
                  "
                >
                  {{ bank.name }}
                </button>
              </div>
            </div>

            <p class="text-[11px] text-amber-700 bg-amber-50 rounded-xl px-3.5 py-2.5">
              Batas waktu pembayaran 5 menit. Jika lewat, pesanan otomatis gagal dibuat.
            </p>
          </section>
        </div>

        <!-- Right Column: Summary -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-5 lg:sticky lg:top-20 shadow-sm">
          <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">
            Ringkasan Pesanan ({{ cartStore.selectedCount }} Pasang)
          </h2>

          <div class="max-h-64 overflow-y-auto divide-y divide-neutral-100 pr-1" data-lenis-prevent>
            <div
              v-for="item in checkoutItems"
              :key="`${item.id}-${item.size}-${item.color}`"
              class="py-3 first:pt-0 last:pb-0 flex items-center gap-3.5"
            >
              <img :src="item.image" :alt="item.name" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-neutral-100" />
              <div class="flex-1 min-w-0">
                <p class="text-xs font-bold uppercase text-[#212121] truncate">{{ item.name }}</p>
                <p class="text-[11px] text-neutral-500">{{ item.color }} &bull; EU {{ item.size }} &bull; Qty {{ item.quantity }}</p>
                <p class="text-xs font-bold text-[#212121] mt-0.5">{{ formatRupiah(item.price * item.quantity) }}</p>
              </div>
            </div>
          </div>

          <!-- Voucher -->
          <div class="pt-4 border-t border-neutral-100 space-y-2.5">
            <label for="voucher-input" class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
              Kode Voucher / Promo
            </label>
            <form @submit.prevent="applyVoucherCode" class="flex items-center gap-2">
              <input
                id="voucher-input"
                v-model.trim="voucherInput"
                type="text"
                placeholder="Masukkan kode voucher"
                class="checkout-input flex-1 uppercase placeholder:normal-case"
              />
              <button
                type="submit"
                class="px-4 py-2.5 rounded-xl bg-[#212121] text-white text-[11px] font-bold tracking-wider uppercase hover:bg-neutral-800 shrink-0 cursor-pointer"
              >
                Terapkan
              </button>
            </form>
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="text-[10px] text-neutral-400">Tersedia:</span>
              <button
                v-for="v in availableVouchers"
                :key="v.code"
                type="button"
                @click="voucherInput = v.code; applyVoucherCode()"
                class="px-2 py-0.5 rounded-md bg-[#f5f4f0] hover:bg-neutral-200/80 text-[10px] font-mono font-bold text-[#212121] cursor-pointer"
              >
                {{ v.code }}
              </button>
            </div>
            <p v-if="voucherMessage" class="text-xs font-medium" :class="appliedVoucher ? 'text-emerald-700' : 'text-red-600'">
              {{ voucherMessage }}
            </p>
          </div>

          <!-- Cost Breakdown -->
          <div class="pt-4 border-t border-neutral-100 space-y-2 text-xs text-neutral-600">
            <div class="flex justify-between">
              <span>Subtotal Produk</span>
              <span class="font-semibold text-[#212121]">{{ formatRupiah(subtotal) }}</span>
            </div>
            <div class="flex justify-between">
              <span>Ongkos Kirim</span>
              <span v-if="shippingCost === 0" class="font-semibold text-emerald-700">Gratis</span>
              <span v-else class="font-semibold text-[#212121]">{{ formatRupiah(shippingCost) }}</span>
            </div>
            <div v-if="discountAmount > 0" class="flex justify-between text-emerald-700">
              <span class="flex items-center gap-1.5">
                <span>Diskon ({{ appliedVoucher.code }})</span>
                <button type="button" @click="removeVoucher" class="text-[10px] underline text-neutral-400 hover:text-red-600 cursor-pointer">Hapus</button>
              </span>
              <span class="font-bold">-{{ formatRupiah(discountAmount) }}</span>
            </div>
          </div>

          <div class="pt-4 border-t border-neutral-100 flex items-baseline justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">Total Tagihan</span>
            <span class="text-xl font-bold text-[#212121]">{{ formatRupiah(grandTotal) }}</span>
          </div>

          <button
            type="button"
            :disabled="!activeAddress"
            @click="handlePayNow"
            class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-40 transition-colors cursor-pointer"
          >
            Bayar Sekarang &mdash; {{ formatRupiah(grandTotal) }}
          </button>
        </div>
      </div>
    </template>

    <!-- QRIS Payment Modal -->
    <QrisPaymentModal
      v-if="activeQrisOrder"
      :order="activeQrisOrder"
      @paid="handleQrisPaid"
      @close="activeQrisOrder = null"
    />
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { useRouter } from 'vue-router';
import { ArrowLeft } from 'lucide-vue-next';
import { useCartStore } from '../stores/cart';
import { VA_BANKS, createPendingOrder } from '../data/orders';
import QrisPaymentModal from '../components/payment/QrisPaymentModal.vue';

const router = useRouter();
const cartStore = useCartStore();
const FREE_SHIPPING_THRESHOLD = 1500000;

const checkoutItems = computed(() => cartStore.selectedItems);
const subtotal = computed(() => cartStore.subtotal);

// 1. Address Book
const addresses = ref(
  JSON.parse(localStorage.getItem('stepora_addresses') || 'null') || [
    {
      id: 1,
      label: 'Rumah',
      recipient_name: 'Raka Pratama',
      phone: '0812-3456-7890',
      address_line: 'Jl. Senopati Raya No. 45, Kebayoran Baru',
      city: 'Jakarta Selatan',
      province: 'DKI Jakarta',
      postal_code: '12190',
      is_default: true,
    },
  ]
);

const selectedAddressId = ref((addresses.value.find((a) => a.is_default) || addresses.value[0])?.id);
const showNewAddressForm = ref(false);
const newAddress = reactive({
  label: '',
  recipient_name: '',
  phone: '',
  address_line: '',
  city: '',
  province: '',
  postal_code: '',
});

const activeAddress = computed(
  () => addresses.value.find((a) => a.id === selectedAddressId.value) || addresses.value[0]
);

function saveNewAddress() {
  const created = { id: Date.now(), ...newAddress, is_default: addresses.value.length === 0 };
  addresses.value.push(created);
  localStorage.setItem('stepora_addresses', JSON.stringify(addresses.value));
  selectedAddressId.value = created.id;
  showNewAddressForm.value = false;
  Object.keys(newAddress).forEach((key) => {
    newAddress[key] = '';
  });
}

// 2. Courier
const courierOptions = [
  { id: 'reguler', name: 'Reguler (JNE / SiCepat)', eta: 'Estimasi 2–4 hari kerja', cost: 25000 },
  { id: 'express', name: 'Express Next Day', eta: 'Estimasi 1–2 hari kerja', cost: 45000 },
  { id: 'sameday', name: 'Instant / Same Day', eta: 'Tiba di hari yang sama', cost: 65000 },
];
const selectedCourierId = ref('reguler');
const activeCourier = computed(
  () => courierOptions.find((c) => c.id === selectedCourierId.value) || courierOptions[0]
);
const shippingCost = computed(() => {
  if (activeCourier.value.id === 'reguler' && subtotal.value >= FREE_SHIPPING_THRESHOLD) {
    return 0;
  }
  return activeCourier.value.cost;
});

// 3. Payment (QRIS & Virtual Account only)
const paymentMethods = [
  { id: 'qris', name: 'QRIS', description: 'Scan QR via GoPay, OVO, DANA, ShopeePay, atau m-banking.' },
  { id: 'va', name: 'Bank Virtual Account', description: 'Transfer ke nomor VA BCA, BNI, BRI, atau Mandiri.' },
];
const selectedPaymentType = ref('qris');
const selectedBankCode = ref('bca');
const activeQrisOrder = ref(null);

// 4. Vouchers
const availableVouchers = [
  { code: 'STEPORA10', discount_type: 'percentage', discount_value: 10, max_discount: 250000, min_purchase: 0 },
  { code: 'WELCOME50', discount_type: 'fixed', discount_value: 50000, max_discount: null, min_purchase: 1000000 },
  { code: 'SNEAKER150', discount_type: 'fixed', discount_value: 150000, max_discount: null, min_purchase: 2000000 },
];
const voucherInput = ref('');
const appliedVoucher = ref(null);
const voucherMessage = ref('');

function applyVoucherCode() {
  const code = voucherInput.value.trim().toUpperCase();
  if (!code) {
    return;
  }
  const found = availableVouchers.find((v) => v.code === code);
  if (!found) {
    appliedVoucher.value = null;
    voucherMessage.value = 'Kode voucher tidak ditemukan atau sudah tidak aktif.';
    return;
  }
  if (subtotal.value < found.min_purchase) {
    appliedVoucher.value = null;
    voucherMessage.value = `Minimal belanja untuk kode ${found.code} adalah ${formatRupiah(found.min_purchase)}.`;
    return;
  }
  appliedVoucher.value = found;
  voucherInput.value = found.code;
  voucherMessage.value = `Voucher ${found.code} berhasil diterapkan!`;
}

function removeVoucher() {
  appliedVoucher.value = null;
  voucherInput.value = '';
  voucherMessage.value = '';
}

const discountAmount = computed(() => {
  const voucher = appliedVoucher.value;
  if (!voucher || subtotal.value < voucher.min_purchase) {
    return 0;
  }
  if (voucher.discount_type === 'percentage') {
    const raw = Math.round((subtotal.value * voucher.discount_value) / 100);
    return voucher.max_discount ? Math.min(raw, voucher.max_discount) : raw;
  }
  return Math.min(subtotal.value, voucher.discount_value);
});

const grandTotal = computed(() => Math.max(0, subtotal.value + shippingCost.value - discountAmount.value));

// 5. Pay Now: create pending order, then open QRIS modal or go to VA page
function handlePayNow() {
  if (!activeAddress.value || checkoutItems.value.length === 0) {
    return;
  }

  const order = createPendingOrder({
    address: activeAddress.value,
    items: checkoutItems.value.map((item) => ({
      product_id: item.id,
      slug: item.slug,
      cart_key: `${item.id}-${item.size}-${item.color}`,
      product_name_snapshot: item.name,
      variant_snapshot: { color: item.color, size: item.size, sku: item.sku || `SNK-${item.id}-${item.size}` },
      image: item.image,
      unit_price: item.price,
      quantity: item.quantity,
      line_total: item.price * item.quantity,
      review: null,
    })),
    subtotal: subtotal.value,
    shippingCost: shippingCost.value,
    discountAmount: discountAmount.value,
    totalPrice: grandTotal.value,
    voucherCode: appliedVoucher.value?.code || null,
    courierName: activeCourier.value.name,
    paymentType: selectedPaymentType.value,
    bankCode: selectedBankCode.value,
  });

  if (selectedPaymentType.value === 'qris') {
    activeQrisOrder.value = order;
    return;
  }

  router.push(`/payment/va/${order.order_code}`);
}

function handleQrisPaid(order) {
  cartStore.removeByKeys(order.items.map((item) => item.cart_key));
  activeQrisOrder.value = null;
  router.push(`/payment/success/${order.order_code}`);
}

function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(number);
}
</script>

<style scoped>
@reference '../../css/app.css';

.checkout-input {
  @apply w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white;
}
</style>
