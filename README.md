# Eventix

Eventix adalah platform **E-Ticket** berbasis web untuk menemukan event, memesan tiket secara online, dan menampilkan tiket digital yang siap dipindai di lokasi event. Dibangun dengan Laravel, Tailwind CSS, dan Alpine.js.

## Tentang Project

Eventix bertujuan menyederhanakan alur pembelian tiket event: pengguna dapat memilih event, melakukan pembayaran, lalu langsung mendapatkan **e-ticket** dengan kode QR yang bisa ditunjukkan dari perangkat apa pun. Di sisi lain, admin dapat mengelola data crew event melalui dashboard khusus.

Repo ini saat ini berada pada tahap pengembangan awal: landing page, autentikasi admin, verifikasi email, dan manajemen crew sudah berjalan, sedangkan modul tiket, transaksi, dan promo masih disiapkan.

## Fitur

### Sudah Tersedia

- **Landing page Eventix** dengan daftar event, keunggulan E-Ticket, alur pemesanan, dan bagian bantuan.
- **Autentikasi Admin** dengan login berbasis username dan password, serta pembatasan akses berdasarkan role.
- **Verifikasi Email** untuk akun pengguna (link verifikasi, kirim ulang verifikasi, dan notifikasi).
- **Role-based Access Control** (`user` dan `admin`) melalui middleware `user` dan `admin`.
- **Dashboard Admin** yang menampilkan ringkasan jumlah crew dan admin.
- **Manajemen Crew** (CRUD): tambah, lihat, perbarui, dan hapus data crew event, termasuk unggah file identitas (JPG, JPEG, PNG, PDF maks. 2 MB) ke storage `public`.
- **Dashboard User** sebagai halaman awal pengguna setelah login dan verifikasi email.

### Rencana Pengembangan (E-Ticket)

Model `Tickets`, `Transactions`, dan `Promos` sudah disiapkan sebagai kerangka dan akan dikembangkan menjadi:

- Katalog event dan jenis tiket.
- Pemesanan tiket dan integrasi pembayaran.
- Penerbitan **e-ticket** digital dengan kode QR setelah pembayaran berhasil.
- Penerapan kode promo pada transaksi.
- Halaman daftar tiket milik pengguna dan validasi tiket di venue.

## Teknologi

| Komponen | Versi |
| --- | --- |
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Tailwind CSS | ^4.0 |
| Alpine.js | ^3.17 |
| Vite | ^8.0 |
| Database | SQLite (default), kompatibel MySQL/PostgreSQL |

## Kebutuhan Sistem

- PHP >= 8.3 beserta ekstensi standar Laravel (`pdo_sqlite` atau driver database lain, `mbstring`, `openssl`, `fileinfo`, `gd`/`imagick` bila diperlukan).
- Composer 2.x.
- Node.js dan npm.
- Database: SQLite (default, tanpa konfigurasi tambahan) atau MySQL/PostgreSQL.

## Instalasi

1. Clone repositori:

   ```bash
   git clone <url-repositori> Eventix
   cd Eventix
   ```

2. Jalankan instalasi otomatis:

   ```bash
   composer setup
   ```

   Perintah ini akan menginstal dependensi, menyalin `.env.example` menjadi `.env`, membuat application key, menjalankan migrasi, menginstal dependensi frontend, dan membangun aset dengan Vite.

3. (Opsional) Isi data awal untuk akun demo:

   ```bash
   php artisan db:seed
   ```

4. Buat symbolic link storage agar file identitas crew dapat diakses:

   ```bash
   php artisan storage:link
   ```

5. Jalankan aplikasi:

   ```bash
   composer dev
   ```

   Atau jalankan server dan Vite secara terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

Aplikasi tersedia di `http://localhost:8000`.

## Konfigurasi Database

Secara default project menggunakan SQLite (`database/database.sqlite`) dengan `DB_CONNECTION=sqlite`. Untuk menggunakan MySQL atau PostgreSQL, sesuaikan variabel berikut di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventix
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang migrasi:

```bash
php artisan migrate:fresh --seed
```

## Akun Demo

Setelah menjalankan `php artisan db:seed`, tersedia akun berikut (password: `password`):

| Role | Username | Email |
| --- | --- | --- |
| User | `testuser` | test@example.com |
| Admin | `testadmin` | admin@example.com |

Login admin melalui `/admin/login`.

## Daftar Route Utama

| Method | URI | Keterangan |
| --- | --- | --- |
| GET | `/` | Landing page Eventix |
| GET | `/admin/login` | Halaman login admin |
| POST | `/admin/login` | Proses login admin |
| GET | `/dashboard` | Dashboard pengguna (perlu login + verifikasi email) |
| GET | `/admin/dashboard` | Dashboard admin |
| GET | `/admin/crews` | Daftar crew |
| POST | `/admin/crews` | Tambah crew |
| PUT | `/admin/crews/{crew_id}` | Perbarui data crew |
| DELETE | `/admin/crews/{crew_id}` | Hapus data crew |
| GET | `/email/verify` | Halaman pemberitahuan verifikasi email |
| GET | `/email/verify/{id}/{hash}` | Tautan verifikasi email |
| POST | `/email/verification-notification` | Kirim ulang email verifikasi |
| POST | `/logout` | Logout |

## Struktur Project

```text
app/
├── Http/
│   ├── Controllers/     # AdminAuthController, AdminController, AuthController, CrewController, UserController
│   └── Middleware/      # AdminMiddleware, UserMiddleware
└── Models/              # User, Crews, Tickets, Transactions, Promos
database/
├── migrations/          # users, crews, cache, jobs
└── seeders/             # DatabaseSeeder (akun demo)
resources/
└── views/
    ├── index.blade.php          # Landing page E-Ticket
    ├── admin/                   # Login admin, dashboard, kelola crew
    ├── auth/                    # Verifikasi email
    └── layouts/                 # Layout aplikasi dan admin
routes/
└── web.php              # Definisi route web
```

## Pengujian

Jalankan test suite dengan PHPUnit:

```bash
composer test
```

Atau:

```bash
php artisan test
```

## Kontribusi

1. Buat branch baru untuk fitur atau perbaikan:

   ```bash
   git checkout -b feat/nama-fitur
   ```

2. Lakukan perubahan dan pastikan kode mengikuti format dengan Laravel Pint:

   ```bash
   vendor/bin/pint
   ```

3. Jalankan test sebelum membuat pull request:

   ```bash
   composer test
   ```

4. Buat pull request dengan deskripsi perubahan yang jelas.

## Lisensi

Project ini dikembangkan untuk keperluan pembelajaran dan pengembangan platform E-Ticket Eventix. Laravel bersifat open-source dengan lisensi [MIT](https://opensource.org/licenses/MIT).
