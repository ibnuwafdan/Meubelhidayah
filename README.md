# 🪑 Meubel Hidayah — E-Commerce & Katalog Furnitur

Aplikasi web e-commerce dan katalog furnitur modern berbasis **Laravel** untuk **Meubel Hidayah**, dilengkapi dengan manajemen produk, kategori, keranjang belanja, pemesanan, autentikasi Google OAuth, serta panel admin yang responsif untuk desktop maupun mobile (Android & iOS).

🌐 **Live Demo:** [meubelhidayah.vercel.app](https://meubelhidayah.vercel.app)

---

## ✨ Fitur Utama

### 👤 Pelanggan (Storefront)
- **Beranda & Katalog Produk**: Penjelajahan produk berdasarkan kategori dengan tampilan responsif.
- **Detail Produk**: Informasi harga, stok, deskripsi, dan gambar produk.
- **Keranjang Belanja & Checkout**: Tambah/ubah jumlah item di keranjang hingga konfirmasi pesanan.
- **Riwayat Pesanan**: Pelanggan dapat memantau status pesanan mereka.
- **Autentikasi Lengkap**: Registrasi, login, reset password, serta **Login dengan Google (OAuth 2.0)** via Laravel Socialite.
- **Halaman Informasi**: Halaman *Tentang Kami* dan formulir *Kontak / Pesan Masuk*.

### 🛠️ Panel Admin
- **Dashboard Ringkasan**: Statistik ringkas produk, pesanan, dan pesan masuk.
- **Manajemen Produk & Kategori**: Tambah, edit, dan hapus data produk serta kategori.
- **Manajemen Pesanan**: Pantau dan kelola status pesanan pelanggan dengan badge notifikasi pesanan baru.
- **Manajemen Pengguna & Pesan Masuk**: Kelola data pengguna dan baca pesan dari pelanggan.
- **Pengaturan Toko**: Konfigurasi informasi aplikasi/toko.
- **Responsive Drawer Sidebar**: Tampilan panel admin otomatis menyesuaikan ukuran layar desktop, tablet, dan mobile.

---

## 🧰 Teknologi yang Digunakan

- **Backend**: PHP ^8.3, Laravel ^13.17, Laravel Socialite
- **Frontend**: Blade Templates, Bootstrap 5.3, Bootstrap Icons, Tailwind CSS v4, Vite
- **Database**: SQLite (pengembangan lokal) / PostgreSQL via Neon (produksi)
- **Deployment**: Vercel (`vercel-php@0.7.3`)

---

## 🚀 Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/ibnuwafdan/Meubelhidayah.git
   cd Meubelhidayah
   ```

2. **Install dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & generate key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database & jalankan migrasi**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

---

## ☁️ Deployment (Vercel + Neon PostgreSQL)

Proyek ini sudah dikonfigurasi untuk berjalan di Vercel menggunakan [vercel.json](vercel.json) dan [api/index.php](api/index.php).

Environment Variables yang perlu diatur di Vercel:
- `APP_KEY` & `APP_URL`
- `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT=5432`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
- `GOOGLE_CLIENT_ID` & `GOOGLE_CLIENT_SECRET` *(opsional, untuk Login Google)*

---

## 📄 Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
