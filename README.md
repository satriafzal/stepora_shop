# Stepora — Full-Stack Sneakers E-Commerce

**Stepora** adalah aplikasi e-commerce sneakers full-stack bergaya editorial modern yang dibangun dengan **Laravel 13 + Sanctum + SQLite** di sisi backend dan **Vue 3 + Vite + Tailwind CSS + Pinia** di sisi frontend.

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.x, Laravel Sanctum 4 (Bearer Token Auth), SQLite (14 tabel relasional), Eloquent ORM
- **Frontend:** Vue 3 (Composition API), Vue Router 4 (RBAC Guards), Pinia, Axios, Tailwind CSS, Motion-V, GSAP
- **Testing:** PHPUnit Feature Tests (34 test cases, 407 assertions)

---

## Fitur Utama

### 1. Autentikasi, Keamanan & RBAC
- Registrasi customer baru, Login, Logout (dengan modal konfirmasi & pembersihan sesi), serta **Lupa Password & Reset Password** menggunakan kode OTP 6 digit (berlaku 15 menit via `password_reset_tokens`).
- **Strict Role-Based Access Control (RBAC):**
  - **Guest:** hanya mengakses landing page `/`, `/login`, `/register`, `/forgot-password`.
  - **Customer (`role: user`):** akses penuh ke katalog, keranjang, checkout, pesanan, dan profil.
  - **Admin (`role: admin`):** akses eksklusif ke seluruh panel `/admin/*`.
- **Middleware `active`:** akun customer yang disuspend langsung di-revoke seluruh tokennya dan diblokir saat login/API call.

### 2. Storefront Customer
- **Landing Page Editorial (`/`):** Hero Split Banner dinamis dari SQLite, Category Showcase, Brand Vault, dan Editorial Promo.
- **Katalog & Pencarian (`/products`, `/brands`):** Filter multi-kriteria (brand, kategori, warna, ukuran EU yang hanya menampilkan stok > 0, rentang harga), sorting, search bar, pagination, dan koleksi New Arrivals / Wishlist.
- **Detail Produk (`/products/:slug`):** Pemilihan tipe fit, warna (dengan sinkronisasi galeri foto), ukuran EU + indikator stok real-time, panduan ukuran (`Size Chart`), serta ulasan & foto dari pembeli terverifikasi.
- **Wishlist, Keranjang & Checkout (`/cart`, `/checkout`):** Validasi voucher diskon (`percentage` / `fixed`) di server, pilih alamat pengiriman & kurir, serta pemotongan stok SKU secara **atomic**.
- **Pembayaran QRIS & Virtual Account (`/payment/va/:code`, `/payment/success/:code`):** Countdown 5 menit otomatis; jika melewati batas waktu, pesanan otomatis batal dan stok + kuota voucher dikembalikan ke SQLite.
- **Pesanan, Badge Notifikasi & Ulasan (`/orders`, `/orders/:code`):** Badge angka notifikasi real-time (`1 order = 1 notif`, auto-refresh saat tab fokus & polling 30 detik) ketika status pesanan diperbarui admin, serta form ulasan + upload foto asli setelah pesanan selesai.
- **Profil & Buku Alamat (`/profile`):** Edit data profil, ganti password, dan CRUD multi-alamat pengiriman (termasuk alamat utama).

### 3. Admin Panel (10 Halaman Full-Stack)
- **Dashboard Analitik (`/admin`):** KPI live dari SQLite, grafik tren penjualan (`7 Hari`, `30 Hari`, `12 Bulan`), Top 5 produk terlaris, pesanan terbaru, dan **Low-Stock Alert (≤ 5)** dengan tombol cepat `+5 Stok`.
- **Manajemen Produk & SKU Builder (`/admin/products`):** CRUD produk, upload foto galeri ke `/storage/products/`, **SKU Matrix Builder** (kombinasi tipe, warna, ukuran EU + bulk stock), Quick Preview Modal, arsip/aktifkan, dan hapus.
- **Brands & Categories (`/admin/brands`):** CRUD master brand (termasuk upload logo ke `/storage/brands/`) & kategori dengan proteksi hapus relasional (`422`) jika masih digunakan produk.
- **Manajemen Pesanan (`/admin/orders`):** Input nomor resi & kirim pesanan, selesaikan, batalkan (otomatis kembalikan stok & voucher), serta cetak Invoice / Label Resi.
- **Voucher Promo (`/admin/vouchers`):** CRUD voucher diskon, batas maks diskon, min belanja, kuota, masa berlaku, dan toggle aktif/nonaktif (langsung sinkron ke checkout customer).
- **Hero Banners (`/admin/banners`):** CRUD slide split-hero, upload gambar kiri/kanan ke `/storage/banners/`, ubah urutan slide (`reorder`), dan toggle aktif/nonaktif (langsung sinkron ke landing page `/`).
- **Manajemen User (`/admin/users`):** Daftar user SQLite, statistik & riwayat transaksi per user, serta fitur **Suspend / Aktifkan Akun**.
- **Moderasi Ulasan (`/admin/reviews`):** Tinjau ulasan & foto pembeli terverifikasi, sembunyikan/tampilkan (`is_visible`), atau hapus permanen (langsung sinkron ke detail produk).
- **Laporan Penjualan (`/admin/reports`):** Rekap transaksi selesai berdasarkan rentang tanggal & metode pembayaran, breakdown omzet per brand, cetak laporan, dan **Export CSV** (UTF-8 BOM) langsung dari backend.
- **Profil Admin & Pengaturan Toko (`/admin/profile`):** Edit profil admin, ganti password, dan pengaturan informasi toko/gudang.

---

## Cara Menjalankan di Lokal

### Prasyarat
- PHP 8.2+ & Composer
- Node.js 18+ & npm
- Ekstensi PHP `pdo_sqlite` & `fileinfo`

### Instalasi
```bash
# 1. Install dependensi backend & frontend
composer install
npm install

# 2. Salin environment & generate app key
cp .env.example .env
php artisan key:generate

# 3. Buat file database SQLite & jalankan migrasi + seeder awal
touch database/database.sqlite
php artisan migrate --seed

# 4. Hubungkan storage publik untuk upload gambar
php artisan storage:link
```

### Menjalankan Server Development
Jalankan dua terminal terpisah:

```bash
# Terminal 1 — Laravel API & Web Server (http://127.0.0.1:8000)
php artisan serve

# Terminal 2 — Vite Dev Server (http://127.0.0.1:5173)
npm run dev
```

Akses aplikasi melalui `http://127.0.0.1:8000`.

### Akun Admin Default (Hasil Seeder)
- **Email:** `admin@stepora.id`
- **Password:** `password123`

*(Untuk customer, silakan daftar akun baru langsung melalui halaman `/register`.)*

---

## Menjalankan Automated Tests

Seluruh suite pengujian menggunakan SQLite `:memory:` sehingga aman dan tidak mengubah database lokal:

```bash
php artisan test
```

Suite mencakup:
- `tests/Feature/AuthAndProfileApiTest.php`
- `tests/Feature/CatalogWishlistCartApiTest.php`
- `tests/Feature/CheckoutOrdersReviewsApiTest.php`
- `tests/Feature/AdminCatalogAndDashboardApiTest.php`
- `tests/Feature/AdminVouchersAndBannersApiTest.php`
- `tests/Feature/AdminUsersReviewsReportsApiTest.php`
