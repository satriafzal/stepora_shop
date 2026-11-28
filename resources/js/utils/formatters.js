/**
 * Utility formatters for Stepora sneakers e-commerce.
 * Pure functions, single responsibility, no side effects.
 */

/**
 * Format numeric value to Indonesian Rupiah (IDR).
 * @param {number|string} value
 * @returns {string} e.g. "Rp 1.850.000"
 */
export function formatRupiah(value) {
  const num = Number(value) || 0;
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(num);
}

/**
 * Format an ISO date string into Indonesian readable format.
 * @param {string|Date} dateVal
 * @returns {string} e.g. "28 Nov 2026"
 */
export function formatDate(dateVal) {
  if (!dateVal) return '-';
  const d = new Date(dateVal);
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  }).format(d);
}

/**
 * Format an ISO date string into Indonesian readable date + time format.
 * @param {string|Date} dateVal
 * @returns {string} e.g. "28 Nov 2026, 16:30"
 */
export function formatDateTime(dateVal) {
  if (!dateVal) return '-';
  const d = new Date(dateVal);
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(d);
}
