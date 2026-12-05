<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    <!-- Top Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-neutral-500">
      <div class="flex items-center gap-2">
        <router-link to="/products" class="hover:text-[#212121] transition-colors">Catalog</router-link>
        <span>/</span>
        <router-link to="/orders" class="hover:text-[#212121] transition-colors">My Orders</router-link>
        <span>/</span>
        <span class="text-[#212121] font-mono font-semibold">{{ order?.order_code }}</span>
      </div>

      <router-link
        to="/orders"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#212121] hover:opacity-70 transition-opacity"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        <span>Back to Orders</span>
      </router-link>
    </div>

    <!-- Loading State -->
    <div
      v-if="isLoading"
      class="bg-white rounded-2xl border border-neutral-200/80 p-8 space-y-4 shadow-sm animate-pulse"
    >
      <div class="h-6 w-48 bg-[#f5f4f0] rounded"></div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div v-for="n in 4" :key="n" class="h-14 bg-[#f5f4f0] rounded-xl"></div>
      </div>
    </div>

    <!-- Order Not Found -->
    <div
      v-else-if="!order"
      class="bg-white rounded-2xl border border-neutral-200/80 py-16 px-6 text-center space-y-4 shadow-sm"
    >
      <h2 class="text-lg font-bold text-[#212121] uppercase">Pesanan Tidak Ditemukan</h2>
      <router-link
        to="/orders"
        class="inline-block px-7 py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase"
      >
        Lihat Semua Pesanan
      </router-link>
    </div>

    <template v-else>
      <!-- Status Header & Timeline -->
      <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-7 space-y-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-neutral-100 pb-4">
          <div>
            <p class="text-[11px] font-bold tracking-widest uppercase text-neutral-400">DETAIL TRANSAKSI</p>
            <h1 class="text-xl sm:text-2xl font-bold font-mono text-[#212121] mt-0.5">{{ order.order_code }}</h1>
            <p class="text-xs text-neutral-500 mt-0.5">{{ currentStatusMeta.description }}</p>
          </div>
          <span
            class="self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase"
            :class="currentStatusMeta.badgeClass"
          >
            {{ currentStatusMeta.label }}
          </span>
        </div>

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

        <div v-else class="p-4 rounded-xl bg-red-50 text-xs text-red-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <span>{{ order.cancel_reason || 'Pesanan ini telah dibatalkan.' }}</span>
          <router-link to="/products" class="font-bold underline underline-offset-4 shrink-0">Belanja Lagi</router-link>
        </div>
      </section>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column -->
        <div class="lg:col-span-7 space-y-5">
          <!-- A. Selesaikan Pembayaran (pending_payment) -->
          <section
            v-if="order.status === 'pending_payment'"
            class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm"
          >
            <div class="flex items-center justify-between">
              <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">Selesaikan Pembayaran</h2>
              <span
                class="px-3 py-1 rounded-full font-mono text-sm font-bold"
                :class="remainingSeconds <= 60 ? 'bg-red-50 text-red-600' : 'bg-[#f5f4f0] text-[#212121]'"
              >
                {{ formatted }}
              </span>
            </div>
            <p class="text-xs text-neutral-500">
              Metode: <strong class="text-[#212121]">{{ order.payment_method }}</strong>. Jika waktu habis, pesanan otomatis gagal dibuat.
            </p>
            <div class="flex flex-wrap items-center gap-3">
              <router-link
                v-if="order.payment_type === 'va'"
                :to="`/payment/va/${order.order_code}`"
                class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors"
              >
                Lihat Nomor Virtual Account
              </router-link>
              <button
                v-else
                type="button"
                @click="qrisModalOpen = true"
                class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                Tampilkan QRIS
              </button>
              <button
                type="button"
                @click="handleCancelOrder"
                class="px-5 py-2.5 rounded-full border border-red-200 text-red-600 text-xs font-bold tracking-widest uppercase hover:bg-red-50 transition-colors cursor-pointer"
              >
                Batalkan Pesanan
              </button>
            </div>
          </section>

          <!-- B. Pengiriman & Konfirmasi Terima (shipped) -->
          <section
            v-if="order.status === 'shipped'"
            class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 shadow-sm"
          >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">Informasi Pengiriman</h2>
                <p class="text-xs text-neutral-500 mt-0.5">
                  Kurir: <strong class="text-[#212121]">{{ order.courier_name }}</strong> &bull;
                  No. Resi: <strong class="font-mono text-[#212121]">{{ order.tracking_number }}</strong>
                </p>
              </div>
              <button
                type="button"
                @click="handleConfirmReceived"
                class="px-6 py-2.5 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 transition-colors cursor-pointer"
              >
                Pesanan Diterima
              </button>
            </div>
          </section>

          <!-- C. Items + Review -->
          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">Item Pesanan ({{ order.items.length }})</h2>
            <div class="divide-y divide-neutral-100">
              <div v-for="(item, idx) in order.items" :key="idx" class="py-4 first:pt-0 last:pb-0 space-y-3">
                <div class="flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <img :src="item.image" :alt="item.product_name_snapshot" class="w-20 h-20 rounded-xl object-cover shrink-0 bg-neutral-100" />
                    <div class="min-w-0">
                      <h3 class="text-xs sm:text-sm font-bold uppercase text-[#212121] truncate">{{ item.product_name_snapshot }}</h3>
                      <p class="text-xs text-neutral-500 mt-0.5">{{ item.variant_snapshot?.color }} &bull; EU {{ item.variant_snapshot?.size }}</p>
                      <p class="text-xs font-bold text-[#212121] mt-1">{{ item.quantity }} &times; {{ formatRupiah(item.unit_price) }}</p>
                    </div>
                  </div>
                  <div v-if="order.status === 'completed'" class="shrink-0">
                    <button
                      v-if="!item.review"
                      type="button"
                      @click="openReviewModal(idx)"
                      class="px-4 py-2 rounded-full border border-[#212121] text-[#212121] hover:bg-[#212121] hover:text-white text-[11px] font-bold tracking-wider uppercase transition-colors cursor-pointer"
                    >
                      Tulis Ulasan
                    </button>
                    <span v-else class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold uppercase">✓ Sudah Diulas</span>
                  </div>
                </div>
                <div v-if="item.review" class="p-3.5 rounded-xl bg-[#f5f4f0] text-xs space-y-2">
                  <div class="flex items-center justify-between">
                    <span class="font-bold text-[#212121]">★ {{ item.review.rating }}.0 / 5.0</span>
                    <span class="px-2 py-0.5 rounded-full bg-white text-[10px] font-bold uppercase text-[#212121]">Fit: {{ fitLabelMap[item.review.fit_feedback] }}</span>
                  </div>
                  <p class="text-neutral-700">"{{ item.review.comment }}"</p>
                  <div v-if="item.review.photo_url" class="pt-1">
                    <img
                      :src="item.review.photo_url"
                      alt="Foto Ulasan Pembeli"
                      class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-neutral-200/80 bg-white shadow-xs"
                    />
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>

        <!-- Right Column -->
        <div class="lg:col-span-5 space-y-5">
          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-3 shadow-sm">
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">Alamat Pengiriman</h2>
            <div class="text-xs space-y-1 text-neutral-600">
              <p class="font-bold text-[#212121]">{{ order.address_snapshot?.recipient_name }} ({{ order.address_snapshot?.phone }})</p>
              <p class="leading-relaxed">
                {{ order.address_snapshot?.address_line }}, {{ order.address_snapshot?.city }},
                {{ order.address_snapshot?.province }} {{ order.address_snapshot?.postal_code }}
              </p>
            </div>
          </section>

          <section class="bg-white rounded-2xl border border-neutral-200/80 p-5 sm:p-6 space-y-4 shadow-sm">
            <h2 class="text-xs font-bold tracking-widest uppercase text-[#212121]">Rincian Pembayaran</h2>
            <div class="space-y-2 text-xs text-neutral-600">
              <div class="flex justify-between">
                <span>Metode Pembayaran</span>
                <span class="font-semibold text-[#212121] text-right">{{ order.payment_method }}</span>
              </div>
              <div class="flex justify-between">
                <span>Subtotal Produk</span>
                <span class="font-semibold text-[#212121]">{{ formatRupiah(order.subtotal) }}</span>
              </div>
              <div class="flex justify-between">
                <span>Ongkos Kirim</span>
                <span v-if="order.shipping_cost === 0" class="font-semibold text-emerald-700">Gratis</span>
                <span v-else class="font-semibold text-[#212121]">{{ formatRupiah(order.shipping_cost) }}</span>
              </div>
              <div v-if="order.discount_amount > 0" class="flex justify-between text-emerald-700">
                <span>Diskon ({{ order.voucher_code || 'PROMO' }})</span>
                <span class="font-bold">-{{ formatRupiah(order.discount_amount) }}</span>
              </div>
            </div>
            <div class="pt-3 border-t border-neutral-100 flex items-baseline justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-[#212121]">Total Tagihan</span>
              <span class="text-lg font-bold text-[#212121]">{{ formatRupiah(order.total_price) }}</span>
            </div>
          </section>
        </div>
      </div>
    </template>

    <!-- QRIS Modal (resume payment) -->
    <QrisPaymentModal
      v-if="qrisModalOpen && order"
      :order="order"
      @paid="handleQrisPaid"
      @close="handleQrisClosed"
    />

    <!-- Review Modal -->
    <Teleport to="body">
      <div
        v-if="reviewModalOpen"
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        @click.self="reviewModalOpen = false"
      >
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 shadow-xl border border-neutral-200">
          <div class="flex items-center justify-between border-b border-neutral-100 pb-3">
            <div>
              <h3 class="text-sm font-bold uppercase tracking-wider text-[#212121]">Tulis Ulasan Produk</h3>
              <p v-if="activeReviewItem" class="text-[11px] text-neutral-500 truncate max-w-[280px]">
                {{ activeReviewItem.product_name_snapshot }} ({{ activeReviewItem.variant_snapshot?.color }})
              </p>
            </div>
            <button type="button" @click="reviewModalOpen = false" class="p-1 rounded-full hover:bg-neutral-100 text-neutral-500 cursor-pointer">
              <X class="w-4 h-4" />
            </button>
          </div>
          <form @submit.prevent="submitReview" class="space-y-4">
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">Rating (1–5)</label>
              <div class="flex items-center gap-2">
                <button
                  v-for="star in 5"
                  :key="star"
                  type="button"
                  @click="reviewForm.rating = star"
                  class="w-9 h-9 rounded-xl border text-sm font-bold transition-colors cursor-pointer"
                  :class="star <= reviewForm.rating ? 'bg-[#212121] text-white border-[#212121]' : 'bg-[#f5f4f0] text-neutral-400 border-transparent'"
                >
                  ★
                </button>
              </div>
            </div>
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">Kecocokan Ukuran (Fit)</label>
              <div class="grid grid-cols-3 gap-2">
                <button
                  v-for="fit in fitOptions"
                  :key="fit.value"
                  type="button"
                  @click="reviewForm.fit_feedback = fit.value"
                  class="py-2 px-2 rounded-xl text-xs font-semibold border transition-colors cursor-pointer"
                  :class="reviewForm.fit_feedback === fit.value ? 'bg-[#212121] text-white border-[#212121]' : 'bg-[#f5f4f0] text-[#212121] border-transparent'"
                >
                  {{ fit.label }}
                </button>
              </div>
            </div>
            <div class="space-y-1.5">
              <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">Ulasan Kamu</label>
              <textarea
                v-model.trim="reviewForm.comment"
                rows="3"
                required
                placeholder="Ceritakan kenyamanan, kualitas material, dan kecocokan ukuran sepatu ini..."
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200 text-xs text-[#212121] placeholder-neutral-400 focus:outline-none focus:border-[#212121] focus:bg-white"
              ></textarea>
            </div>

            <!-- Foto Produk (Opsional) -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-[11px] font-bold tracking-wider uppercase text-neutral-500">
                  Foto Produk <span class="text-neutral-400 font-normal lowercase">(opsional)</span>
                </label>
                <span v-if="reviewForm.photo_url" class="text-[10px] text-emerald-600 font-bold uppercase">Foto Terlampir</span>
              </div>

              <div v-if="!reviewForm.photo_url">
                <label
                  class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl border border-dashed border-neutral-300 hover:border-[#212121] bg-[#f8f7f4] hover:bg-neutral-50 transition-colors cursor-pointer text-center"
                >
                  <div class="w-8 h-8 rounded-full bg-white shadow-xs flex items-center justify-center text-neutral-600">
                    <Upload class="w-4 h-4" />
                  </div>
                  <div>
                    <p class="text-xs font-semibold text-[#212121]">Pilih foto dari perangkat</p>
                    <p class="text-[10px] text-neutral-400 mt-0.5">JPG, PNG atau WebP (maks. 5MB)</p>
                  </div>
                  <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/jpg"
                    class="sr-only"
                    @change="handlePhotoUpload"
                  />
                </label>
              </div>

              <div v-else class="flex items-center gap-3 p-2.5 rounded-xl bg-[#f8f7f4] border border-neutral-200">
                <img
                  :src="reviewForm.photo_url"
                  alt="Preview Ulasan"
                  class="w-14 h-14 rounded-lg object-cover bg-white border border-neutral-200 shrink-0"
                />
                <div class="flex-1 min-w-0 text-left">
                  <p class="text-xs font-semibold text-[#212121] truncate">
                    {{ reviewPhotoName || 'Foto Pembeli' }}
                  </p>
                  <p class="text-[10px] text-neutral-500">Foto siap dikirim bersama ulasan</p>
                </div>
                <button
                  type="button"
                  @click="removePhoto"
                  class="p-1.5 rounded-lg text-neutral-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                  title="Hapus foto"
                >
                  <Trash2 class="w-4 h-4" />
                </button>
              </div>

              <p v-if="photoError" class="text-[11px] text-red-500 font-medium">{{ photoError }}</p>
            </div>

            <button
              type="submit"
              :disabled="submittingReview"
              class="w-full py-3 rounded-full bg-[#212121] text-white text-xs font-bold tracking-widest uppercase hover:bg-neutral-800 disabled:opacity-60 transition-colors cursor-pointer"
            >
              {{ submittingReview ? 'Mengirim Ulasan...' : 'Kirim Ulasan' }}
            </button>
          </form>
        </div>
      </div>
    </Teleport>

    <div v-if="toastText" class="fixed bottom-6 right-6 z-50 bg-[#212121] text-white px-5 py-3 rounded-full shadow-lg text-xs font-medium">
      {{ toastText }}
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ArrowLeft, X, Upload, Trash2 } from '../icons';
import { useCountdown } from '../composables/useCountdown';
import { formatRupiah } from '../utils/formatters';
import QrisPaymentModal from '../components/payment/QrisPaymentModal.vue';
import { ORDER_STATUS_META } from '../data/orders';
import { useOrderNotificationsStore } from '../stores/orderNotifications';
import api from '../services/api';

const route = useRoute();
const router = useRouter();
const orderNotificationsStore = useOrderNotificationsStore();

const order = ref(null);
const isLoading = ref(true);
const actionLoading = ref(false);
const qrisModalOpen = ref(false);
const toastText = ref('');
let toastTimer = null;

const timelineSteps = [
  { key: 'pending_payment', label: 'Menunggu Bayar' },
  { key: 'processing', label: 'Dibayar & Dikemas' },
  { key: 'shipped', label: 'Dikirim' },
  { key: 'completed', label: 'Selesai' },
];

const currentStatusMeta = computed(
  () => ORDER_STATUS_META[order.value?.status] || ORDER_STATUS_META.pending_payment
);
const currentStepIndex = computed(() => timelineSteps.findIndex((s) => s.key === order.value?.status));

const { formatted, remainingSeconds, isExpired } = useCountdown(() =>
  order.value?.status === 'pending_payment' ? order.value.payment_expires_at : null
);

async function refreshOrder() {
  try {
    const response = await api.get(`/orders/${route.params.code}`);
    order.value = response.data?.order || null;
    if (typeof response.data?.unread_count === 'number') {
      orderNotificationsStore.setUnreadCount(response.data.unread_count);
    }
  } catch {
    order.value = null;
  } finally {
    isLoading.value = false;
  }
}

onMounted(() => {
  refreshOrder();
});

watch(
  isExpired,
  async (expired) => {
    if (expired && order.value?.status === 'pending_payment' && !qrisModalOpen.value) {
      await refreshOrder();
    }
  }
);

async function handleCancelOrder() {
  if (!order.value || actionLoading.value) return;
  actionLoading.value = true;
  try {
    const response = await api.patch(`/orders/${order.value.order_code}/cancel`);
    order.value = response.data?.order || order.value;
    showToast(response.data?.message || 'Pesanan telah dibatalkan.');
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal membatalkan pesanan.');
  } finally {
    actionLoading.value = false;
  }
}

async function handleConfirmReceived() {
  if (!order.value || actionLoading.value) return;
  actionLoading.value = true;
  try {
    const response = await api.patch(`/orders/${order.value.order_code}/complete`);
    order.value = response.data?.order || order.value;
    showToast(response.data?.message || 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
  } catch (err) {
    showToast(err.response?.data?.message || 'Gagal mengonfirmasi pesanan diterima.');
  } finally {
    actionLoading.value = false;
  }
}

function handleQrisPaid(paidOrder) {
  qrisModalOpen.value = false;
  router.push(`/payment/success/${paidOrder.order_code}`);
}

function handleQrisClosed() {
  qrisModalOpen.value = false;
  refreshOrder();
}

// Review
const reviewModalOpen = ref(false);
const activeReviewItemIdx = ref(0);
const submittingReview = ref(false);
const reviewForm = reactive({
  rating: 5,
  fit_feedback: 'true_to_size',
  comment: '',
  photo_url: '',
});
const reviewPhotoFile = ref(null);
const reviewPhotoName = ref('');
const photoError = ref('');

const fitOptions = [
  { label: 'Too Small', value: 'too_small' },
  { label: 'True to Size', value: 'true_to_size' },
  { label: 'Too Large', value: 'too_large' },
];
const fitLabelMap = { too_small: 'Too Small', true_to_size: 'True to Size', too_large: 'Too Large' };

const activeReviewItem = computed(() => {
  return order.value?.items?.[activeReviewItemIdx.value] || null;
});

function openReviewModal(itemIdx) {
  activeReviewItemIdx.value = itemIdx;
  reviewForm.rating = 5;
  reviewForm.fit_feedback = 'true_to_size';
  reviewForm.comment = '';
  reviewForm.photo_url = '';
  reviewPhotoFile.value = null;
  reviewPhotoName.value = '';
  photoError.value = '';
  reviewModalOpen.value = true;
}

function handlePhotoUpload(event) {
  const file = event.target.files?.[0];
  if (!file) return;

  photoError.value = '';
  if (!file.type.startsWith('image/')) {
    photoError.value = 'Harap pilih file gambar (JPG, PNG, WebP).';
    return;
  }
  if (file.size > 5 * 1024 * 1024) {
    photoError.value = 'Ukuran gambar maksimal 5MB.';
    return;
  }

  reviewPhotoFile.value = file;
  reviewPhotoName.value = file.name;
  const reader = new FileReader();
  reader.onload = (e) => {
    reviewForm.photo_url = e.target.result;
  };
  reader.readAsDataURL(file);
}

function removePhoto() {
  reviewForm.photo_url = '';
  reviewPhotoFile.value = null;
  reviewPhotoName.value = '';
  photoError.value = '';
}

async function submitReview() {
  if (!reviewForm.comment || !activeReviewItem.value || submittingReview.value) {
    return;
  }

  submittingReview.value = true;
  try {
    const formData = new FormData();
    formData.append('order_item_id', String(activeReviewItem.value.id));
    formData.append('rating', String(reviewForm.rating));
    formData.append('fit_feedback', reviewForm.fit_feedback);
    formData.append('comment', reviewForm.comment);
    if (reviewPhotoFile.value) {
      formData.append('photo', reviewPhotoFile.value);
    }

    const response = await api.post('/reviews', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });

    reviewModalOpen.value = false;
    await refreshOrder();
    showToast(response.data?.message || 'Ulasan kamu berhasil disimpan!');
  } catch (err) {
    const firstErr = err.response?.data?.errors
      ? Object.values(err.response.data.errors).flat()[0]
      : null;
    showToast(firstErr || err.response?.data?.message || 'Gagal mengirim ulasan.');
  } finally {
    submittingReview.value = false;
  }
}

function showToast(msg) {
  toastText.value = msg;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastText.value = '';
  }, 3000);
}
</script>
