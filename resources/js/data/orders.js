export const PAYMENT_TIMEOUT_SECONDS = 5 * 60;

export const VA_BANKS = [
    { code: 'bca', name: 'BCA', prefix: '39012' },
    { code: 'bni', name: 'BNI', prefix: '8810' },
    { code: 'bri', name: 'BRI', prefix: '26215' },
    { code: 'mandiri', name: 'Mandiri', prefix: '89508' },
];

export const ORDER_STATUS_META = {
    pending_payment: {
        label: 'Menunggu Pembayaran',
        badgeClass: 'bg-amber-100 text-amber-900',
        description: 'Selesaikan pembayaran sebelum batas waktu habis.',
    },
    processing: {
        label: 'Dibayar',
        badgeClass: 'bg-indigo-100 text-indigo-900',
        description: 'Pembayaran berhasil. Pesanan sedang dikemas di gudang.',
    },
    shipped: {
        label: 'Dikirim',
        badgeClass: 'bg-purple-100 text-purple-900',
        description: 'Pesanan sedang dalam perjalanan bersama kurir.',
    },
    completed: {
        label: 'Selesai',
        badgeClass: 'bg-emerald-100 text-emerald-900',
        description: 'Pesanan telah diterima oleh pembeli.',
    },
    cancelled: {
        label: 'Gagal / Dibatalkan',
        badgeClass: 'bg-red-100 text-red-800',
        description: 'Pesanan ini gagal dibuat atau telah dibatalkan.',
    },
};
