# Sistem Peminjaman Ruang UISI

Aplikasi web untuk mengelola peminjaman ruangan kampus Universitas Internasional Semen Indonesia (UISI). Sistem ini menyediakan dashboard terpisah untuk administrator dan mahasiswa, serta alur autentikasi berdasarkan peran.

## Fitur

### Mahasiswa
- Melihat daftar dan jadwal peminjaman ruangan.
- Mengakses formulir pengajuan peminjaman.
- Melihat riwayat pengajuan beserta status.
- Melihat notifikasi perubahan status pengajuan.
- Melihat ringkasan peminjaman yang dimiliki.

### Administrator
- Melihat seluruh pengajuan peminjaman.
- Meninjau pengajuan yang menunggu persetujuan.
- Melihat jadwal pemakaian ruangan.
- Melihat riwayat status dan aktivitas pengajuan.

## Teknologi

- Laravel 13
- PHP 8.3 atau lebih baru
- Vite 8
- Tailwind CSS 4
- PostgreSQL untuk penyimpanan data
- Pest untuk pengujian
- Laravel Boost

## Persyaratan

Pastikan aplikasi berikut sudah terpasang:

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- PostgreSQL
- Ekstensi PHP yang dibutuhkan Laravel
  - `pdo_pgsql` untuk koneksi ke PostgreSQL

Pada Windows, project ini dapat dijalankan melalui Laragon atau terminal dengan PHP dan Composer yang sudah tersedia pada `PATH`.

## Instalasi

1. Masuk ke direktori project:

```bash
cd if13pp13-sistem-peminjaman-ruang-kelompok-06
```

2. Instal dependensi PHP dan JavaScript:

```bash
composer install
npm install
```

3. Buat file environment:

```bash
copy .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

4. Buat application key:

```bash
php artisan key:generate
```

5. Buat database PostgreSQL, misalnya `sistem-peminjaman-ruang`, lalu sesuaikan konfigurasi berikut pada file `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sistem-peminjaman-ruang
DB_USERNAME=postgres
DB_PASSWORD=password_database
```

Pastikan PostgreSQL sudah berjalan dan database tersebut sudah tersedia. Jalankan migration beserta data awal:

```bash
php artisan migrate --seed
```

6. Jalankan server pengembangan Laravel dan Vite:

```bash
composer run dev
```

Aplikasi dapat dibuka melalui URL yang ditampilkan oleh Laravel, biasanya `http://127.0.0.1:8000`.

Alternatif menjalankan server secara terpisah:

```bash
php artisan serve
npm run dev
```

## Akun Demo

Seeder menyediakan dua akun berikut:

| Peran | Email | Password |
|---|---|---|
| Administrator | `admin@uisi.ac.id` | `password` |
| Mahasiswa | `mahasiswa@student.uisi.ac.id` | `password` |

Gunakan halaman `/login` untuk masuk.

## Perintah Pengujian

Menjalankan seluruh pengujian:

```bash
php artisan test
```

Menjalankan pengujian melalui Pest:

```bash
vendor/bin/pest
```

Menjalankan satu file pengujian:

```bash
php artisan test --compact tests/Feature/AuthTest.php
```

## Struktur Utama

```text
app/
  Http/
    Controllers/      # Autentikasi dan pengendali HTTP
    Middleware/       # Pembatasan akses berdasarkan peran
    Requests/         # Validasi permintaan login
  Models/             # Model Eloquent
database/
  migrations/         # Struktur tabel users, rooms, dan bookings
  seeders/            # Data akun admin dan mahasiswa
resources/
  views/              # Tampilan dashboard dan autentikasi
  js/                 # JavaScript aplikasi
routes/
  web.php             # Rute login, dashboard, dan peminjaman
tests/
  Feature/            # Pengujian fitur autentikasi dan dashboard
```

## Rute Utama

| Rute | Deskripsi | Akses |
|---|---|---|
| `/login` | Halaman autentikasi | Tamu |
| `/admin/dashboard` | Dashboard administrator | Admin |
| `/mahasiswa/dashboard` | Dashboard mahasiswa | Mahasiswa |
| `/mahasiswa/peminjaman/create` | Form pengajuan peminjaman | Mahasiswa |
| `/logout` | Keluar dari aplikasi | Pengguna login |

## Pengembangan

Build aset untuk produksi:

```bash
npm run build
```

Format file PHP yang telah diubah:

```bash
vendor/bin/pint --dirty --format agent
```

## Lisensi

Project ini dikembangkan untuk keperluan akademik pada mata kuliah PPPL.
