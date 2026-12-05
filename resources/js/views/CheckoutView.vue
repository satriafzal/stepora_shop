<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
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
            <div v-if="availableVouchers.length > 0" class="flex flex-wrap items-center gap-1.5">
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

          <div v-if="checkoutError" class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
            {{ checkoutError }}
          </div>

          <button
            type="button"
            :disabled="!activeAddress || submittingOrder"
            @click="handlePayNow"
            class="w-full py-3.5 px-6 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-40 transition-colors cursor-pointer"
          >
            {{ submittingOrder ? 'Memproses Pesanan...' : `Bayar Sekarang — ${formatRupiah(grandTotal)}` }}
          </button>
        </div>
      </div>
    </template>

    <!-- QRIS Payment Modal -->
    <QrisPaymentModal
      v-if="activeQrisOrder"
      :order="activeQrisOrder"
      @paid="handleQrisPaid"
      @close="handleQrisClosed"
    />
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { ArrowLeft } from '../icons';
import { useCartStore } from '../stores/cart';
import { VA_BANKS } from '../data/orders';
import api from '../services/api';
import { formatRupiah } from '../utils/formatters';
import QrisPaymentModal from '../components/payment/QrisPaymentModal.vue';

const router = useRouter();
const cartStore = useCartStore();
const FREE_SHIPPING_THRESHOLD = 1500000;

const checkoutItems = computed(() => cartStore.selectedItems);
const subtotal = computed(() => cartStore.subtotal);

// 1. Address Book (from SQLite API)
const addresses = ref([]);
const selectedAddressId = ref(null);
const showNewAddressForm = ref(false);
const savingAddress = ref(false);
const checkoutError = ref('');
const submittingOrder = ref(false);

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
  () => addresses.value.find((a) => a.id === selectedAddressId.value) || addresses.value[0] || null
);

async function fetchAddresses() {
  try {
    const response = await api.get('/addresses');
    addresses.value = response.data?.addresses || [];
    if (addresses.value.length > 0) {
      const def = addresses.value.find((a) => a.is_default) || addresses.value[0];
      selectedAddressId.value = def.id;
    } else {
      showNewAddressForm.value = true;
    }
  } catch {
    addresses.value = [];
  }
}

async function saveNewAddress() {
  savingAddress.value = true;
  checkoutError.value = '';
  try {
    const response = await api.post('/addresses', {
      ...newAddress,
      is_default: addresses.value.length === 0,
    });
    const created = response.data?.address;
    await fetchAddresses();
    if (created?.id) {
      selectedAddressId.value = created.id;
    }
    showNewAddressForm.value = false;
    Object.keys(newAddress).forEach((key) => {
      newAddress[key] = '';
    });
  } catch (err) {
    checkoutError.value =
      err.response?.data?.message || 'Gagal menyimpan alamat pengiriman.';
  } finally {
    savingAddress.value = false;
  }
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

// 4. Vouchers (validated live against SQLite API)
const availableVouchers = ref([]);
const voucherInput = ref('');
const appliedVoucher = ref(null);
const serverDiscountAmount = ref(0);
const voucherMessage = ref('');

async function fetchActiveVouchers() {
  try {
    const response = await api.get('/vouchers/active');
    availableVouchers.value = response.data?.data || [];
  } catch {
    availableVouchers.value = [];
  }
}

async function applyVoucherCode() {
  const code = voucherInput.value.trim().toUpperCase();
  if (!code) {
    return;
  }
  try {
    const response = await api.post('/vouchers/validate', {
      code,
      subtotal: subtotal.value,
    });
    appliedVoucher.value = response.data?.voucher || null;
    serverDiscountAmount.value = response.data?.discount_amount || 0;
    voucherInput.value = appliedVoucher.value?.code || code;
    voucherMessage.value = response.data?.message || `Voucher ${code} berhasil diterapkan!`;
  } catch (err) {
    appliedVoucher.value = null;
    serverDiscountAmount.value = 0;
    voucherMessage.value =
      err.response?.data?.message || 'Kode voucher tidak valid atau tidak memenuhi syarat.';
  }
}

function removeVoucher() {
  appliedVoucher.value = null;
  serverDiscountAmount.value = 0;
  voucherInput.value = '';
  voucherMessage.value = '';
}

const discountAmount = computed(() => (appliedVoucher.value ? serverDiscountAmount.value : 0));

const grandTotal = computed(() => Math.max(0, subtotal.value + shippingCost.value - discountAmount.value));

onMounted(async () => {
  if (cartStore.items.length === 0) {
    await cartStore.fetchCart();
  }
  await Promise.all([fetchAddresses(), fetchActiveVouchers()]);
});

// 5. Pay Now: create pending order in SQLite with atomic stock deduction
async function handlePayNow() {
  if (!activeAddress.value || checkoutItems.value.length === 0 || submittingOrder.value) {
    return;
  }

  submittingOrder.value = true;
  checkoutError.value = '';

  try {
    const response = await api.post('/orders', {
      address_id: activeAddress.value.id,
      cart_item_ids: checkoutItems.value.map((item) => item.cart_item_id),
      courier_id: selectedCourierId.value,
      payment_type: selectedPaymentType.value,
      bank_code: selectedPaymentType.value === 'va' ? selectedBankCode.value : null,
      voucher_code: appliedVoucher.value?.code || null,
    });

    const order = response.data?.order;
    await cartStore.fetchCart();

    if (selectedPaymentType.value === 'qris') {
      activeQrisOrder.value = order;
      return;
    }

    router.push(`/payment/va/${order.order_code}`);
  } catch (err) {
    const firstFieldError = err.response?.data?.errors
      ? Object.values(err.response.data.errors).flat()[0]
      : null;
    checkoutError.value =
      firstFieldError ||
      err.response?.data?.message ||
      'Gagal membuat pesanan. Silakan periksa stok dan coba lagi.';
  } finally {
    submittingOrder.value = false;
  }
}

function handleQrisPaid(order) {
  activeQrisOrder.value = null;
  router.push(`/payment/success/${order.order_code}`);
}

function handleQrisClosed() {
  const code = activeQrisOrder.value?.order_code;
  activeQrisOrder.value = null;
  if (code) {
    router.push(`/orders/${code}`);
  }
}
</script>

<style scoped>
@reference '../../css/app.css';

.checkout-input {
  @apply w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white;
}
</style>
