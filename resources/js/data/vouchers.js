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
