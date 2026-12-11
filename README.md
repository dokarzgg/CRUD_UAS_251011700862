# Aplikasi CRUD Data Produk Toko (`crud_uas_251011700862`)

Aplikasi web manajemen katalog dan inventaris **Data Produk Toko** berbasis **Laravel** dan **Bootstrap 5** untuk UAS Rekayasa Web, Program Studi Sistem Informasi S-1, Universitas Pamulang (NIM: `251011700862`).

## Fitur Utama

- **Frontend Publik (tanpa login)** di `/`, `/produk`, dan `/produk-publik/{produk}`:
  - Halaman **Beranda** (`/`) berisi pengenalan toko, produk terbaru di etalase, ringkasan kategori, dan pratinjau produk terbaru.
  - Halaman **Produk** (`/produk`) khusus menampilkan katalog produk responsif dalam grid kartu dengan pencarian (`?q=`), filter kategori (`?kategori=`), dan pagination.
  - Halaman **Detail Produk** (`/produk-publik/{produk}`) menampilkan detail lengkap barang dan produk terkait.
- **Autentikasi Manual** di `/login` dan `/logout`:
  - Login memakai `username` dan `password` (tanpa paket scaffolding eksternal).
  - Proteksi route admin menggunakan middleware `auth` dan `guest`.
- **Panel Admin CRUD** di `/dashboard` dan `/admin/produk`:
  - Ringkasan statistik stok dan daftar produk terbaru.
  - Tabel produk menggunakan **DataTables** (pencarian, pengurutan, pagination, jumlah entri).
  - Tambah, detail, ubah, dan hapus data produk beserta unggah dan hapus otomatis berkas gambar (`storage/app/public/produk`).
  - Validasi input berbahasa Indonesia dengan Bootstrap `is-invalid` dan `old()`.
- **Export PDF** di `/admin/produk/export-pdf`:
  - Laporan PDF seluruh data produk (`laporan-data-produk.pdf`) menggunakan `barryvdh/laravel-dompdf`.

## Instalasi & Menjalankan Secara Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
# Buat database db_uas_251011700862 di MySQL lalu sesuaikan .env jika diperlukan
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Setelah server berjalan, buka `http://127.0.0.1:8000` di browser.

## Kredensial Login Admin Default

- **Username**: `admin`
- **Password**: `admin123`
