/**
 * NOTE [PAYMENT-GATEWAY]: Seluruh logika di file ini adalah simulasi frontend.
 * Saat tahap backend, pembuatan order, nomor VA, QRIS, status lunas (webhook),
 * dan pembatalan otomatis wajib dipindahkan ke server (Laravel + payment gateway).
 */

export const PAYMENT_TIMEOUT_SECONDS = 5 * 60;

export const VA_BANKS = [
    { code: 'bca', name: 'BCA', prefix: '39012' },
    { code: 'bni', name: 'BNI', prefix: '8810' },
    { code: 'bri', name: 'BRI', prefix: '26215' },
    { code: 'mandiri', name: 'Mandiri', prefix: '89508' },
];

export const INITIAL_SAMPLE_ORDERS = [
    {
        id: 9001,
        order_code: 'SNK-20261128-8421',
        address_snapshot: {
            label: 'Rumah',
            recipient_name: 'Raka Pratama',
            phone: '0812-3456-7890',
            address_line: 'Jl. Senopati Raya No. 45, Kebayoran Baru',
            city: 'Jakarta Selatan',
            province: 'DKI Jakarta',
            postal_code: '12190',
        },
        items: [
            {
                product_id: 101,
                product_name_snapshot: "WOMEN'S CANVAS CRUISER SLIP ON",
                variant_snapshot: { color: 'Warm White (Standard Fit)', size: 38, sku: 'SNK-STE-101-STD-WAR-38' },
                image: 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80',
                unit_price: 1199000,
                quantity: 1,
                line_total: 1199000,
                review: null,
            },
        ],
        subtotal: 1199000,
        shipping_cost: 25000,
        discount_amount: 119900,
        total_price: 1104100,
        voucher_code: 'STEPORA10',
        courier_name: 'Reguler (JNE / SiCepat)',
        tracking_number: null,
        payment_type: 'qris',
        payment_method: 'QRIS',
        payment_expires_at: '2026-11-28T08:35:00.000Z',
        payment_due_label: 'Kedaluwarsa',
        status: 'cancelled',
        cancel_reason: 'Batas waktu pembayaran habis. Pesanan gagal dibuat.',
        created_at: '2026-11-28T08:30:00.000Z',
        created_label: '28 Nov 2026',
    },
    {
        id: 9002,
        order_code: 'SNK-20261125-5109',
        address_snapshot: {
            label: 'Kantor',
            recipient_name: 'Raka Pratama',
            phone: '0812-3456-7890',
            address_line: 'Menara Sudirman Lt. 12, Jl. Jend. Sudirman Kav. 60',
            city: 'Jakarta Selatan',
            province: 'DKI Jakarta',
            postal_code: '12190',
        },
        items: [
            {
                product_id: 104,
                product_name_snapshot: 'AIR ZOOM PEGASUS 41 ROAD RUNNER',
                variant_snapshot: { color: 'Crimson Pulse (Regular Road)', size: 42, sku: 'SNK-NIK-104-STD-CRI-42' },
                image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80',
                unit_price: 2099000,
                quantity: 1,
                line_total: 2099000,
                review: null,
            },
        ],
        subtotal: 2099000,
        shipping_cost: 0,
        discount_amount: 150000,
        total_price: 1949000,
        voucher_code: 'SNEAKER150',
        courier_name: 'Express Next Day',
        tracking_number: 'JNE-88291044721ID',
        payment_type: 'qris',
        payment_method: 'QRIS',
        payment_due_label: 'Lunas',
        status: 'shipped',
        created_at: '2026-11-25T10:15:00.000Z',
        created_label: '25 Nov 2026',
    },
    {
        id: 9003,
        order_code: 'SNK-20261118-3392',
        address_snapshot: {
            label: 'Rumah',
            recipient_name: 'Raka Pratama',
            phone: '0812-3456-7890',
            address_line: 'Jl. Senopati Raya No. 45, Kebayoran Baru',
            city: 'Jakarta Selatan',
            province: 'DKI Jakarta',
            postal_code: '12190',
        },
        items: [
            {
                product_id: 102,
                product_name_snapshot: "MEN'S AERO CRUISER SLIP ON",
                variant_snapshot: { color: 'Blizzard (Standard Fit)', size: 42, sku: 'SNK-STE-102-STD-BLI-42' },
                image: 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=700&q=80',
                unit_price: 1499000,
                quantity: 1,
                line_total: 1499000,
                review: null,
            },
        ],
        subtotal: 1499000,
        shipping_cost: 25000,
        discount_amount: 0,
        total_price: 1524000,
        voucher_code: null,
        courier_name: 'Reguler (JNE / SiCepat)',
        tracking_number: 'SCP-00192837465',
        payment_type: 'va',
        payment_method: 'Virtual Account BCA',
        payment_due_label: 'Lunas',
        status: 'completed',
        created_at: '2026-11-18T14:20:00.000Z',
        created_label: '18 Nov 2026',
    },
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

/**
 * Cancels every pending order whose payment deadline has passed.
 */
function expireOverdueOrders(orders) {
    const now = Date.now();
    let changed = false;

    orders.forEach((order) => {
        if (order.status !== 'pending_payment') {
            return;
        }
        const deadline = order.payment_expires_at ? new Date(order.payment_expires_at).getTime() : 0;
        if (deadline <= now) {
            order.status = 'cancelled';
            order.payment_due_label = 'Kedaluwarsa';
            order.cancel_reason = 'Batas waktu pembayaran habis. Pesanan gagal dibuat.';
            changed = true;
        }
    });

    return changed;
}

export function saveOrders(orders) {
    localStorage.setItem('stepora_orders', JSON.stringify(orders));
}

export function loadOrders() {
    let orders = [];

    try {
        const raw = JSON.parse(localStorage.getItem('stepora_orders') || 'null');
        if (Array.isArray(raw)) {
            orders = raw;
        }
    } catch {
        orders = [];
    }

    const existingCodes = new Set(orders.map((o) => o.order_code));
    INITIAL_SAMPLE_ORDERS.forEach((sample) => {
        if (!existingCodes.has(sample.order_code)) {
            orders.push(structuredClone(sample));
        }
    });

    expireOverdueOrders(orders);
    saveOrders(orders);

    return orders;
}

export function findOrder(code) {
    return loadOrders().find((o) => o.order_code === code) || null;
}

function updateOrder(code, updater) {
    const orders = loadOrders();
    const order = orders.find((o) => o.order_code === code);
    if (!order) {
        return null;
    }
    updater(order);
    saveOrders(orders);
    return order;
}

function generateVaNumber(prefix) {
    let digits = prefix;
    while (digits.length < 16) {
        digits += Math.floor(Math.random() * 10);
    }
    return digits;
}

/**
 * Creates an order that waits for payment for PAYMENT_TIMEOUT_SECONDS.
 */
export function createPendingOrder(payload) {
    const now = new Date();
    const expiresAt = new Date(now.getTime() + PAYMENT_TIMEOUT_SECONDS * 1000);
    const datePart = now.toISOString().slice(0, 10).replace(/-/g, '');
    const isVirtualAccount = payload.paymentType === 'va';
    const bank = VA_BANKS.find((b) => b.code === payload.bankCode) || VA_BANKS[0];

    const order = {
        id: now.getTime(),
        order_code: `SNK-${datePart}-${Math.floor(1000 + Math.random() * 9000)}`,
        address_snapshot: { ...payload.address },
        items: payload.items,
        subtotal: payload.subtotal,
        shipping_cost: payload.shippingCost,
        discount_amount: payload.discountAmount,
        total_price: payload.totalPrice,
        voucher_code: payload.voucherCode,
        courier_name: payload.courierName,
        tracking_number: null,
        payment_type: payload.paymentType,
        payment_method: isVirtualAccount ? `Virtual Account ${bank.name}` : 'QRIS',
        va_bank: isVirtualAccount ? bank.name : null,
        va_number: isVirtualAccount ? generateVaNumber(bank.prefix) : null,
        payment_expires_at: expiresAt.toISOString(),
        payment_due_label: expiresAt.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }),
        status: 'pending_payment',
        cancel_reason: null,
        paid_at: null,
        created_at: now.toISOString(),
        created_label: now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
    };

    const orders = loadOrders();
    orders.unshift(order);
    saveOrders(orders);

    return order;
}

export function markOrderPaid(code) {
    return updateOrder(code, (order) => {
        if (order.status !== 'pending_payment') {
            return;
        }
        order.status = 'processing';
        order.paid_at = new Date().toISOString();
        order.payment_due_label = 'Lunas';
    });
}

export function markOrderExpired(code) {
    return updateOrder(code, (order) => {
        if (order.status !== 'pending_payment') {
            return;
        }
        order.status = 'cancelled';
        order.payment_due_label = 'Kedaluwarsa';
        order.cancel_reason = 'Batas waktu pembayaran habis. Pesanan gagal dibuat.';
    });
}

export function cancelOrderByUser(code) {
    return updateOrder(code, (order) => {
        if (order.status !== 'pending_payment') {
            return;
        }
        order.status = 'cancelled';
        order.payment_due_label = 'Dibatalkan';
        order.cancel_reason = 'Pesanan dibatalkan oleh pembeli.';
    });
}

export function saveOrderReview(code, itemIndex, review) {
    return updateOrder(code, (order) => {
        if (order.items[itemIndex]) {
            order.items[itemIndex].review = review;
        }
    });
}

export function markOrderCompleted(code) {
    return updateOrder(code, (order) => {
        if (order.status === 'shipped') {
            order.status = 'completed';
        }
    });
}
