export const VOUCHER_STORAGE_KEY = 'stepora_admin_vouchers';

function relativeDate(offsetDays) {
    return new Date(Date.now() + offsetDays * 86400000).toISOString().slice(0, 10);
}

export function buildDefaultVouchers() {
    return [
        {
            id: 1,
            code: 'STEPORA10',
            discount_type: 'percentage',
            discount_value: 10,
            max_discount: 250000,
            min_purchase: 0,
            quota: 200,
            used_count: 68,
            start_date: relativeDate(-20),
            expired_at: relativeDate(30),
            is_active: true,
        },
        {
            id: 2,
            code: 'WELCOME50',
            discount_type: 'fixed',
            discount_value: 50000,
            max_discount: null,
            min_purchase: 1000000,
            quota: 150,
            used_count: 42,
            start_date: relativeDate(-15),
            expired_at: relativeDate(45),
            is_active: true,
        },
        {
            id: 3,
            code: 'SNEAKER150',
            discount_type: 'fixed',
            discount_value: 150000,
            max_discount: null,
            min_purchase: 2000000,
            quota: 50,
            used_count: 37,
            start_date: relativeDate(-10),
            expired_at: relativeDate(15),
            is_active: true,
        },
        {
            id: 4,
            code: 'YEAREND20',
            discount_type: 'percentage',
            discount_value: 20,
            max_discount: 400000,
            min_purchase: 1500000,
            quota: 100,
            used_count: 0,
            start_date: relativeDate(10),
            expired_at: relativeDate(40),
            is_active: true,
        },
        {
            id: 5,
            code: 'OKTOBER100',
            discount_type: 'fixed',
            discount_value: 100000,
            max_discount: null,
            min_purchase: 1200000,
            quota: 80,
            used_count: 61,
            start_date: relativeDate(-60),
            expired_at: relativeDate(-5),
            is_active: true,
        },
    ];
}

export function loadVouchers() {
    try {
        const raw = JSON.parse(localStorage.getItem(VOUCHER_STORAGE_KEY) || 'null');
        if (Array.isArray(raw) && raw.length > 0) {
            return raw;
        }
    } catch {
        // fallback to defaults
    }
    const seeded = buildDefaultVouchers();
    localStorage.setItem(VOUCHER_STORAGE_KEY, JSON.stringify(seeded));
    return seeded;
}

export function saveVouchers(vouchers) {
    localStorage.setItem(VOUCHER_STORAGE_KEY, JSON.stringify(vouchers));
}

export function getVoucherStatus(voucher) {
    const today = new Date().toISOString().slice(0, 10);
    if (!voucher.is_active) {
        return 'inactive';
    }
    if (voucher.expired_at && voucher.expired_at < today) {
        return 'expired';
    }
    if (Number(voucher.used_count) >= Number(voucher.quota)) {
        return 'exhausted';
    }
    if (voucher.start_date && voucher.start_date > today) {
        return 'scheduled';
    }
    return 'active';
}

export function loadActiveVouchers() {
    return loadVouchers().filter((voucher) => getVoucherStatus(voucher) === 'active');
}

export function calculateVoucherDiscount(voucher, subtotal) {
    if (!voucher || subtotal < (Number(voucher.min_purchase) || 0)) {
        return 0;
    }
    if (voucher.discount_type === 'percentage') {
        const raw = Math.round((subtotal * Number(voucher.discount_value || 0)) / 100);
        return voucher.max_discount ? Math.min(raw, Number(voucher.max_discount)) : raw;
    }
    return Math.min(subtotal, Number(voucher.discount_value || 0));
}

export function validateVoucherCode(rawCode, subtotal, formatCurrency) {
    const code = String(rawCode || '').trim().toUpperCase();
    if (!code) {
        return { valid: false, message: 'Masukkan kode voucher terlebih dahulu.' };
    }

    const vouchers = loadVouchers();
    const found = vouchers.find((v) => String(v.code || '').toUpperCase() === code);
    if (!found) {
        return { valid: false, message: 'Kode voucher tidak ditemukan.' };
    }

    const status = getVoucherStatus(found);
    if (status === 'inactive') {
        return { valid: false, message: `Voucher ${found.code} sedang tidak aktif.` };
    }
    if (status === 'scheduled') {
        return {
            valid: false,
            message: `Voucher ${found.code} baru mulai berlaku pada ${found.start_date}.`,
        };
    }
    if (status === 'expired') {
        return { valid: false, message: `Masa berlaku voucher ${found.code} sudah habis.` };
    }
    if (status === 'exhausted') {
        return { valid: false, message: `Kuota pemakaian voucher ${found.code} sudah habis.` };
    }

    const minPurchase = Number(found.min_purchase) || 0;
    if (subtotal < minPurchase) {
        const formattedMin = formatCurrency ? formatCurrency(minPurchase) : `Rp ${minPurchase.toLocaleString('id-ID')}`;
        return {
            valid: false,
            message: `Minimal belanja untuk kode ${found.code} adalah ${formattedMin}.`,
        };
    }

    const discountAmount = calculateVoucherDiscount(found, subtotal);
    return {
        valid: true,
        voucher: found,
        discountAmount,
        message: `Voucher ${found.code} berhasil diterapkan!`,
    };
}

export function incrementVoucherUsage(code) {
    if (!code) {
        return;
    }
    const normalized = String(code).trim().toUpperCase();
    const vouchers = loadVouchers();
    const target = vouchers.find((v) => String(v.code || '').toUpperCase() === normalized);
    if (target) {
        target.used_count = Math.min(Number(target.quota) || 999999, (Number(target.used_count) || 0) + 1);
        saveVouchers(vouchers);
    }
}

export function restoreVoucherUsage(code) {
    if (!code) {
        return;
    }
    const normalized = String(code).trim().toUpperCase();
    const vouchers = loadVouchers();
    const target = vouchers.find((v) => String(v.code || '').toUpperCase() === normalized);
    if (target) {
        target.used_count = Math.max(0, (Number(target.used_count) || 0) - 1);
        saveVouchers(vouchers);
    }
}
