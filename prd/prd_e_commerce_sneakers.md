# Product Requirements Document (PRD) — Web E-Commerce Sneakers

> **Document Purpose:** Dokumen ini dirancang sebagai *single source of truth* untuk pengembangan aplikasi Web E-Commerce Sneakers (Customer Storefront & Admin Dashboard). Setiap spesifikasi di bawah ini memuat kebutuhan fungsional, aturan bisnis, struktur data, *routing*, dan kriteria penerimaan (*acceptance criteria*) untuk eksekusi pengembangan secara sistematis.

---

## 1. Project Overview

### 1.1 Deskripsi Produk
Aplikasi web e-commerce khusus penjualan sepatu sneakers yang menyediakan katalog produk dari berbagai merek dan tipe. Pengguna dapat memilih sepatu berdasarkan kombinasi varian spesifik (**Tipe**, **Warna**, dan **Ukuran**), memasukkannya ke keranjang, hingga menyelesaikan transaksi. Admin memiliki dashboard khusus untuk mengelola produk, stok berbasis varian, pesanan, voucher, pengguna, dan laporan penjualan.

### 1.2 Tujuan Utama
1. Memberikan pengalaman belanja sneakers yang intuitif dengan manajemen varian (warna, ukuran, tipe) yang akurat secara *real-time*.
2. Mencegah kesalahan stok (*overselling*) melalui validasi stok tingkat varian (*SKU-level inventory*).
3. Menyediakan sistem administrasi operasional toko yang lengkap, aman, dan terstruktur.

---

## 2. User Roles & Access Control (RBAC)

| Role | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Guest** | Pengunjung yang belum login | Melihat landing page, katalog, detail produk, pencarian, filter, panduan ukuran, register, dan login. Tidak bisa masuk keranjang/checkout/wishlist. |
| **User (Customer)** | Pembeli terdaftar (`role: user`) | Semua akses Guest + manajemen profil & alamat, wishlist, keranjang belanja, checkout, terapkan voucher, upload bukti bayar, lacak pesanan, konfirmasi terima barang, dan tulis ulasan. |
| **Admin** | Pengelola toko (`role: admin`) | Akses eksklusif ke seluruh route `/admin/*`: dashboard analitik, CRUD produk & varian, CRUD brand & kategori, manajemen pesanan & resi, manajemen voucher & banner, manajemen user, moderasi ulasan, dan export laporan. |

### Aturan Keamanan Akses
* Route `/admin/*` **wajib** dilindungi middleware autentikasi dan otorisasi `role === 'admin'`. User biasa yang mengakses route ini harus diarahkan (*redirect*) ke `/` atau menerima HTTP `403 Forbidden`.
* Route transaksional (`/cart`, `/checkout`, `/orders/*`, `/profile`, `/wishlist`) **wajib** login; Guest akan diarahkan ke `/login` dengan menyimpan `redirectUrl`.
* **[CATATAN WAJIB — SKEMA KATALOG TERBUKA + POP-UP LOGIN]:**
  * Pengunjung (*Guest*) **bebas menjelajahi** halaman Homepage, Katalog (`/products`), Filter, Pencarian, dan Detail Produk (`/products/[slug]`) tanpa harus login.
  * Namun, ketika *Guest* menekan tombol **Add to Cart / Quick Add** atau tombol **Wishlist / Like (♡)** di halaman mana pun, sistem **wajib memunculkan Pop-up Modal Login** yang mengarahkan user ke `/login` atau `/register` (menyimpan halaman terakhir sebagai `redirectUrl`). *(Catatan: Selama tahap development UI frontend awal, aksi ini dibuka sementara untuk kemudahan testing, dan wajib diaktifkan saat integrasi Auth/Backend).*
  * Saat user **sudah login**, seluruh tombol `Login` / `Register` di Navbar (desktop & mobile) wajib disembunyikan dan digantikan menu akun user.

---

## 3. Functional Requirements — User (Storefront)

### 3.1 Autentikasi & Manajemen Akun
* **Register:** Input `name`, `email` (unik), `password` (min. 8 karakter), `phone`.
* **Login & Logout:** Autentikasi berbasis session/JWT.
* **Profil & Buku Alamat:**
  * User dapat mengubah nama, nomor telepon, dan password.
  * User dapat menambah, mengubah, menghapus, dan menandai satu alamat sebagai **Alamat Utama (`is_default`)**.

### 3.2 Katalog, Pencarian & Filter
* **Pencarian:** Pencarian berbasis teks berdasarkan nama sepatu atau brand.
* **Multi-Filter:**
  * **Brand** (misal: Nike, Adidas, New Balance, Converse, Compass, dll.)
  * **Tipe / Kategori** (misal: Running, Lifestyle, High-Top, Low-Top, Basketball, Slip-On)
  * **Warna** (berdasarkan warna varian yang tersedia)
  * **Ukuran** (misal: EU 36 – 46; hanya menampilkan produk yang stok ukuran tersebut `> 0`)
  * **Rentang Harga** (Min – Max)
* **Sorting:** Terbaru, Terlaris, Harga Termurah, Harga Termahal, Rating Tertinggi.
* **Pagination:** Mendukung *pagination* atau *infinite scroll* agar performa tetap ringan.

### 3.3 Halaman Detail Produk (Product Detail Page / PDP)
* **Galeri Multi-Foto:** Menampilkan foto produk dari berbagai sudut. Saat user memilih **Warna**, galeri otomatis menyorot/memfilter foto yang sesuai dengan warna tersebut.
* **Pemilih Varian (Variant Selector):**
  * User wajib memilih kombinasi **Tipe** (jika ada sub-tipe), **Warna**, dan **Ukuran**.
  * Harga otomatis menyesuaikan jika varian tertentu memiliki `price_adjustment`.
  * Ukuran dengan `stock === 0` harus tampil dalam kondisi *disabled* / dicoret dan tidak bisa diklik.
  * Menampilkan indikator sisa stok (misal: *"Tersisa 3 pasang"* jika stok $\le 5$).
* **Panduan Ukuran (Size Chart):** Tombol modal yang menampilkan tabel konversi ukuran EU, US, UK, dan panjang kaki (CM).
* **Informasi Produk:** Deskripsi, material, panduan perawatan, ulasan pembeli terverifikasi, dan daftar produk terkait (*Related Products*).

### 3.4 Keranjang Belanja (Cart) & Wishlist
* **Wishlist:** Toggle tombol simpan/hapus sepatu ke daftar favorit user.
* **Keranjang Belanja:**
  * Tambah varian produk ke keranjang (jika `product_variant_id` sama sudah ada di keranjang, tambahkan `quantity`-nya).
  * Ubah jumlah (`+` / `-`) dengan validasi ketat tidak boleh melebihi stok varian saat ini.
  * Hapus item dari keranjang.
  * Pilih (*checkbox*) item tertentu untuk dilanjutkan ke halaman checkout.
  * Tampilkan subtotal dinamis.

### 3.5 Checkout & Pembayaran
* **Ringkasan Alamat:** Pilih dari buku alamat tersimpan atau tambah alamat baru.
* **Pengiriman:** Pilih layanan kurir (misal: Reguler, Express, Next Day) beserta estimasi ongkos kirim.
* **Voucher / Promo:** Input kode voucher (misal: `STEPORA10`, `WELCOME50`, `SNEAKER150`) dan klik *Terapkan*. Sistem memvalidasi status aktif, masa berlaku, minimal belanja, dan sisa kuota.
* **Metode Pembayaran (Sederhana & Cepat):**
  * **QRIS:** Menampilkan modal QR code dinamis instan dengan batas waktu bayar **5 menit**. Begitu dibayar atau disimulasikan sukses, langsung dialihkan ke halaman Pembayaran Berhasil (`/payment/success/:code`). Jika lewat batas waktu 5 menit, pesanan otomatis berstatus gagal/batal (`cancelled`).
  * **Bank Virtual Account (BCA, BNI, BRI, Mandiri):** User diarahkan ke halaman Virtual Account (`/payment/va/:code`) yang menampilkan nomor VA, total tagihan, petunjuk transfer ATM/m-Banking, dan hitung mundur **5 menit**. Jika lewat 5 menit, pesanan otomatis gagal/batal (`cancelled`).
  * *Catatan:* Alur upload bukti transfer manual ditiadakan agar checkout seamless dan tidak merepotkan pembeli.
* **Snapshot Data:** Saat pesanan dibuat, data alamat pengiriman, nama produk, detail varian, dan harga **wajib disimpan sebagai snapshot** di tabel pesanan agar tidak berubah jika produk/alamat diedit di kemudian hari.

### 3.6 Pelacakan Pesanan & Ulasan
* **Daftar & Detail Pesanan:** Menampilkan daftar transaksi dengan filter tab status (`pending_payment`, `processing`, `shipped`, `completed`, `cancelled`), detail item, rincian biaya, nomor resi, dan *timeline* status.
* **Lanjutkan Pembayaran:** Jika status masih `pending_payment` dan belum kadaluarsa, user dapat membuka kembali modal QRIS atau membuka halaman Virtual Account untuk melunasi.
* **Konfirmasi Pesanan Diterima:** Khusus status `shipped`, user dapat menekan tombol *"Pesanan Diterima"* untuk mengubah status menjadi `completed`.
* **Ulasan & Rating (Verified Buyer):**
  * Hanya bisa dilakukan untuk item pada pesanan berstatus `completed` (1 ulasan per item pesanan).
  * Input: Rating bintang (1–5), indikator *Fit* (`too_small`, `true_to_size`, `too_large`), komentar teks, dan opsional upload foto.

---

## 4. Functional Requirements — Admin Dashboard

### 4.1 Dashboard & Analitik
* **KPI Cards:** Total omzet (hari ini / bulan ini), total pesanan masuk, jumlah pesanan perlu diproses, total user terdaftar.
* **Grafik Penjualan:** Tren pendapatan berdasarkan rentang tanggal (7 hari, 30 hari, 12 bulan).
* **Top Products:** Daftar 5–10 sneakers terlaris.
* **Low-Stock Alert:** Daftar varian produk yang stoknya menipis (misal: `stock <= 5`) lengkap dengan tombol pintas untuk update stok.

### 4.2 Manajemen Produk & Varian
* **CRUD Produk:** Tambah, edit, arsipkan/nonaktifkan, dan hapus produk.
* **Manajemen Galeri Foto:** Upload banyak gambar, tandai gambar utama (`is_primary`), dan kaitkan gambar dengan warna tertentu (`color_tag`).
* **Matrix Varian (SKU Builder):**
  * Admin dapat membuat dan mengelola daftar kombinasi `Tipe + Warna + Ukuran`.
  * Setiap varian memiliki `sku` unik, `stock`, dan `price_adjustment` (opsional) yang bisa diedit secara satuan atau massal (*bulk stock update*).

### 4.3 Manajemen Master Data (Brand & Kategori/Tipe)
* CRUD daftar **Brand** (nama, slug, logo).
* CRUD daftar **Kategori/Tipe** (nama, slug, deskripsi).
* Proteksi: Brand/Kategori yang masih dipakai produk aktif tidak boleh dihapus paksa tanpa penanganan relasi.

### 4.4 Manajemen Pesanan
* **Daftar Pesanan:** Filter berdasarkan status, rentang tanggal, atau pencarian berdasarkan `order_code` / nama pembeli.
* **Verifikasi Pembayaran:** Lihat gambar bukti transfer, lalu klik **Setujui** (`processing`) atau **Tolak** (kembali ke `pending_payment` atau `cancelled` beserta alasan).
* **Update Pengiriman:** Input `courier_name` dan `tracking_number` untuk mengubah status ke `shipped`.
* **Pembatalan Pesanan:** Admin dapat membatalkan pesanan (sebelum `shipped`), yang secara otomatis mengembalikan stok varian.
* **Cetak Dokumen:** Generate tampilan siap cetak (*print-friendly*) untuk **Invoice** dan **Label Pengiriman**.

### 4.5 Manajemen Promo, Banner, User & Ulasan
* **Voucher Promo:** CRUD kode voucher (`code`, `discount_type`: `percentage` / `fixed`, `discount_value`, `max_discount`, `min_purchase`, `quota`, `start_date`, `expired_at`, `is_active`).
* **Hero Banner:** CRUD banner promosi untuk slider halaman utama (gambar, judul, link tujuan, urutan tampil, status aktif).
* **Manajemen User:** Melihat daftar pembeli, melihat total transaksi per user, dan mengubah status akun (`active` / `suspended`).
* **Moderasi Ulasan:** Melihat daftar ulasan masuk dan toggle visibilitas (`is_visible`) untuk menyembunyikan spam/konten tidak pantas.

### 4.6 Laporan Penjualan
* Filter laporan transaksi selesai (`completed`) berdasarkan rentang tanggal.
* Ringkasan total transaksi, total item terjual, total diskon, dan pendapatan bersih.
* Export data ke format **CSV** (dan opsional PDF).

---

## 5. Order Lifecycle & Core Business Logic

### 5.1 State Machine Status Pesanan

```text
[pending_payment] 
        │
        ├─(QRIS / Virtual Account Bayar Berhasil)──> [processing]
        │                                                    │
        │                                         (Admin Input Resi)
        │                                                    ▼
        │                                              [shipped]
        │                                                    │
        │                                       (User Konfirmasi Terima)
        │                                                    ▼
        │                                             [completed]
        │
        └─(Timeout 5 Menit / Dibatalkan)──────────> [cancelled]
```

### 5.2 Aturan Bisnis Kritis (Edge Cases)
1. **Atomic Stock Deduction (Anti-Overselling):**
   * Pengurangan stok varian **harus** dijalankan di dalam *database transaction* saat proses pembuatan pesanan (checkout).
   * Sistem wajib memeriksa `stock >= requested_quantity` dengan *row-level locking* (atau *atomic conditional update*: `WHERE stock >= qty`). Jika salah satu item stoknya tidak cukup, seluruh transaksi checkout gagal (*rollback*) dan mengembalikan pesan error yang jelas ke user.
2. **Restorasi Stok Otomatis:**
   * Jika status pesanan berubah menjadi `cancelled` (karena batas waktu 5 menit habis atau dibatalkan sebelum diproses), sistem **wajib** mengembalikan seluruh `quantity` item ke tabel `product_variants.stock` dan mengembalikan kuota voucher jika memakai voucher.
3. **Batas Waktu Pembayaran (5 Menit):**
   * Pesanan berstatus `pending_payment` memiliki `payment_due_at` (5 menit / 300 detik). Jika melewati batas waktu tanpa konfirmasi pembayaran berhasil, status pesanan otomatis berubah menjadi `cancelled`.
4. **Kalkulasi Harga di Backend:**
   * Backend **tidak boleh** mempercayai total harga, harga item, atau nominal diskon yang dikirim dari frontend. Seluruh kalkulasi (`subtotal`, `discount_amount`, `shipping_cost`, `total_price`) wajib dihitung ulang di sisi server berdasarkan data database terkini.
5. **Validasi Voucher:**
   * Kode voucher tidak peka huruf besar/kecil (*case-insensitive*, simpan uppercase).
   * Cek: `is_active === true`, tanggal sekarang berada di antara `start_date` dan `expired_at`, `used_count < quota`, dan `subtotal >= min_purchase`.

---

## 6. Database Schema Specification

Berikut entitas utama dan relasinya (dapat diimplementasikan pada PostgreSQL / MySQL / Prisma / ORM serupa):

### 6.1 Users & Addresses
* **`users`**
  * `id` (PK, UUID/BigInt), `name` (string), `email` (string, unique), `password_hash` (string), `phone` (string), `role` (enum: `user`, `admin`), `status` (enum: `active`, `suspended`), `created_at`, `updated_at`
* **`addresses`**
  * `id` (PK), `user_id` (FK -> `users.id`), `label` (string, e.g., Rumah/Kantor), `recipient_name` (string), `phone` (string), `address_line` (text), `city` (string), `province` (string), `postal_code` (string), `is_default` (boolean), `created_at`, `updated_at`

### 6.2 Catalog & Inventory
* **`brands`**
  * `id` (PK), `name` (string, unique), `slug` (string, unique), `logo_url` (string, nullable), `created_at`
* **`categories`** *(Tipe Sepatu)*
  * `id` (PK), `name` (string, unique), `slug` (string, unique), `description` (text, nullable), `created_at`
* **`products`**
  * `id` (PK), `brand_id` (FK -> `brands.id`), `category_id` (FK -> `categories.id`), `name` (string), `slug` (string, unique), `description` (text), `material_info` (text, nullable), `base_price` (decimal/integer), `is_active` (boolean), `created_at`, `updated_at`
* **`product_variants`**
  * `id` (PK), `product_id` (FK -> `products.id`), `sku` (string, unique), `type_variant` (string, nullable, e.g., Standard/Wide/High/Low), `color` (string), `color_hex` (string, nullable), `size` (string, e.g., "42"), `price_adjustment` (decimal/integer, default 0), `stock` (integer, check `>= 0`), `is_active` (boolean), `created_at`, `updated_at`
* **`product_images`**
  * `id` (PK), `product_id` (FK -> `products.id`), `color_tag` (string, nullable), `image_url` (string), `sort_order` (integer), `is_primary` (boolean)

### 6.3 Cart & Wishlist
* **`wishlists`**
  * `id` (PK), `user_id` (FK -> `users.id`), `product_id` (FK -> `products.id`), `created_at` *(Unique constraint pada `user_id + product_id`)*
* **`cart_items`**
  * `id` (PK), `user_id` (FK -> `users.id`), `product_variant_id` (FK -> `product_variants.id`), `quantity` (integer, check `> 0`), `created_at`, `updated_at` *(Unique constraint pada `user_id + product_variant_id`)*

### 6.4 Orders, Vouchers & Reviews
* **`vouchers`**
  * `id` (PK), `code` (string, unique), `discount_type` (enum: `percentage`, `fixed`), `discount_value` (decimal/integer), `max_discount` (decimal/integer, nullable), `min_purchase` (decimal/integer, default 0), `quota` (integer), `used_count` (integer, default 0), `start_date` (timestamp), `expired_at` (timestamp), `is_active` (boolean)
* **`orders`**
  * `id` (PK), `order_code` (string, unique, e.g., `SNK-20261126-0001`), `user_id` (FK -> `users.id`), `voucher_id` (FK -> `vouchers.id`, nullable), `address_snapshot` (JSON), `subtotal` (decimal/integer), `shipping_cost` (decimal/integer), `discount_amount` (decimal/integer), `total_price` (decimal/integer), `courier_name` (string), `tracking_number` (string, nullable), `payment_method` (string), `payment_proof_url` (string, nullable), `payment_due_at` (timestamp), `status` (enum: `pending_payment`, `waiting_verification`, `processing`, `shipped`, `completed`, `cancelled`), `cancel_reason` (text, nullable), `created_at`, `updated_at`
* **`order_items`**
  * `id` (PK), `order_id` (FK -> `orders.id`), `product_id` (FK -> `products.id`), `product_variant_id` (FK -> `product_variants.id`), `product_name_snapshot` (string), `variant_snapshot` (JSON: sku, color, size, type), `unit_price` (decimal/integer), `quantity` (integer), `line_total` (decimal/integer)
* **`reviews`**
  * `id` (PK), `user_id` (FK -> `users.id`), `product_id` (FK -> `products.id`), `order_item_id` (FK -> `order_items.id`, unique), `rating` (integer, 1–5), `fit_feedback` (enum: `too_small`, `true_to_size`, `too_large`), `comment` (text), `photo_url` (string, nullable), `is_visible` (boolean, default true), `created_at`
* **`banners`**
  * `id` (PK), `title` (string), `subtitle` (string, nullable), `image_url` (string), `target_url` (string, nullable), `sort_order` (integer), `is_active` (boolean)

---

## 7. Frontend Sitemap / Route Architecture

### 7.1 Public & Customer Routes
* `/` — Homepage (Hero Banner, Featured Brands, New Arrivals, Best Sellers)
* `/products` — Katalog produk dengan sidebar filter, search bar, dan sorting
* `/products/[slug]` — Halaman detail sneakers (galeri, pilih warna/tipe/ukuran, size chart, ulasan)
* `/login` & `/register` — Autentikasi pengguna
* `/wishlist` — Daftar produk favorit *(Auth Required)*
* `/cart` — Keranjang belanja *(Auth Required)*
* `/checkout` — Pemilihan alamat, kurir, voucher, dan metode bayar *(Auth Required)*
* `/orders` — Riwayat pesanan user *(Auth Required)*
* `/orders/[order_code]` — Detail pesanan, upload bukti bayar, pelacakan resi, form ulasan *(Auth Required)*
* `/profile` — Pengaturan profil dan manajemen buku alamat *(Auth Required)*

### 7.2 Admin Routes *(Protected: Admin Role Only)*
* `/admin` — Dashboard analitik, grafik omzet, low-stock alert
* `/admin/products` — Tabel daftar produk & filter stok
* `/admin/products/new` & `/admin/products/[id]/edit` — Form produk, galeri foto, dan matrix varian SKU
* `/admin/brands` — Manajemen Brand
* `/admin/categories` — Manajemen Tipe/Kategori Sepatu
* `/admin/orders` — Daftar pesanan masuk & filter status
* `/admin/orders/[id]` — Detail pesanan, verifikasi bayar, input resi, cetak invoice/label
* `/admin/vouchers` — Manajemen kode promo
* `/admin/banners` — Manajemen Hero Banner
* `/admin/users` — Daftar user & kontrol status akun
* `/admin/reviews` — Moderasi ulasan pembeli
* `/admin/reports` — Rekap & export laporan penjualan

---

## 8. API Endpoint Blueprint (REST Convention)

> *Catatan untuk Agent: Jika menggunakan framework full-stack dengan Server Actions / RPC (seperti Next.js Server Actions atau tRPC), endpoint di bawah ini dapat dipetakan langsung menjadi operasi/controller yang setara.*

### Auth & User
* `POST /api/auth/register` | `POST /api/auth/login` | `POST /api/auth/logout` | `GET /api/auth/me`
* `GET/PUT /api/profile`
* `GET/POST /api/addresses` | `PUT/DELETE /api/addresses/:id`

### Storefront Catalog
* `GET /api/banners`
* `GET /api/brands` | `GET /api/categories`
* `GET /api/products` *(query: `q`, `brand`, `category`, `color`, `size`, `minPrice`, `maxPrice`, `sort`, `page`, `limit`)*
* `GET /api/products/:slug`

### Cart, Wishlist & Checkout
* `GET/POST /api/wishlist` | `DELETE /api/wishlist/:productId`
* `GET/POST /api/cart` | `PATCH/DELETE /api/cart/:cartItemId`
* `POST /api/vouchers/validate` *(cek validitas voucher & hitung estimasi diskon)*
* `POST /api/orders` *(checkout dengan atomic stock check)*
* `GET /api/orders` | `GET /api/orders/:orderCode`
* `POST /api/orders/:orderCode/payment-proof`
* `PATCH /api/orders/:orderCode/complete` | `PATCH /api/orders/:orderCode/cancel`
* `POST /api/reviews`

### Admin APIs (`/api/admin/*`)
* `GET /api/admin/dashboard`
* `GET/POST /api/admin/products` | `PUT/DELETE /api/admin/products/:id`
* `POST/PUT/DELETE /api/admin/products/:id/variants`
* `CRUD /api/admin/brands` | `CRUD /api/admin/categories`
* `GET /api/admin/orders` | `PATCH /api/admin/orders/:id/verify` | `PATCH /api/admin/orders/:id/ship` | `PATCH /api/admin/orders/:id/cancel`
* `CRUD /api/admin/vouchers` | `CRUD /api/admin/banners`
* `GET /api/admin/users` | `PATCH /api/admin/users/:id/status`
* `GET /api/admin/reviews` | `PATCH /api/admin/reviews/:id/visibility`
* `GET /api/admin/reports/sales` *(mendukung query `format=csv`)*

---

## 9. Non-Functional Requirements & UI/UX Guidelines

1. **Desain & Responsivitas:**
   * **Mobile-First:** Navigasi filter katalog menggunakan *drawer/bottom sheet* di layar mobile; tombol *Add to Cart* dibuat *sticky* di bagian bawah layar mobile pada halaman detail produk.
   * **Estetika Modern Sneakers Store:** Bersih, visual dominan pada foto sepatu beresolusi tinggi, kontras warna jelas untuk status stok dan status pesanan.
2. **Keamanan:**
   * Password di-hash menggunakan `bcrypt` atau `argon2`.
   * Validasi input ketat di sisi server (skema validasi seperti Zod/Joi) untuk mencegah SQL Injection, XSS, dan payload invalid.
   * Validasi file upload: hanya izinkan tipe gambar (`jpg`, `jpeg`, `png`, `webp`) dengan batas ukuran maksimal (misal `2MB`–`5MB`).
3. **Performa:**
   * Gunakan *database indexing* pada kolom yang sering dicari/difilter: `products.slug`, `products.brand_id`, `products.category_id`, `product_variants.product_id`, `product_variants.sku`, `orders.order_code`, dan `orders.status`.
   * Optimasi gambar menggunakan lazy-loading dan kompresi WebP.

---

## 10. Phased Implementation Plan (Roadmap untuk Agent)

Agar pengembangan berjalan rapi dan mudah diuji, eksekusi dibagi menjadi 3 fase:

### Phase 1 — Core Foundation & MVP (Prioritas Utama)
- [ ] Setup project, database schema, migrasi, dan seeder data awal (1 akun Admin, 1 akun User, beberapa Brand, Kategori, dan Sneakers beserta variannya).
- [ ] Sistem Autentikasi & RBAC (Guest, User, Admin).
- [ ] Admin: CRUD Brand, Kategori, Produk + Matrix Varian (Tipe, Warna, Ukuran, Stok) & Upload Gambar.
- [ ] User: Homepage, Katalog dengan Filter (Brand, Tipe, Warna, Ukuran, Harga) & Search, Halaman Detail Produk dengan Variant Selector & Size Chart.
- [ ] User: Keranjang Belanja (Cart), Manajemen Alamat, dan Checkout dengan *atomic stock deduction*.
- [ ] Order Lifecycle dasar: Upload bukti bayar, Verifikasi Admin, Input Resi, Konfirmasi Diterima, dan Pembatalan + Restorasi Stok.

### Phase 2 — Growth & Operational Features
- [ ] Sistem Voucher / Kode Promo (Admin CRUD + User Apply di Checkout).
- [ ] Wishlist (Simpan favorit).
- [ ] Ulasan & Rating Pembeli Terverifikasi + Indikator *Fit* + Moderasi Admin.
- [ ] Dashboard Analitik Admin (KPI, Grafik Penjualan, Low-Stock Alert) & Manajemen Banner.

### Phase 3 — Reporting & Polish
- [ ] Cetak Invoice & Label Pengiriman (Print-friendly view).
- [ ] Export Laporan Penjualan ke CSV.
- [ ] Manajemen User (suspend/activate akun).
- [ ] Optimasi UI/UX, *empty states*, *loading skeletons*, dan *end-to-end testing* alur transaksi.