# Website Sekolah SMAN Nusantara

<div align="center">

<img src="public/images/logo-sman-nusantara.png" width="180" alt="Logo SMAN Nusantara">

**Portal informasi dan manajemen sekolah berbasis Laravel**

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](#lisensi)

</div>

## Tentang Aplikasi

Website Sekolah SMAN Nusantara adalah aplikasi portal sekolah yang menyediakan informasi publik serta sistem manajemen akademik dan operasional berbasis peran. Aplikasi ini memudahkan publik mencari berita dan profil sekolah, sementara admin, staff, guru, dan siswa mendapatkan fitur sesuai hak akses masing-masing.

## Fitur Utama

### Untuk Publik

- Beranda dan informasi profil sekolah
- Daftar berita beserta detail artikel
- Formulir Penerimaan Peserta Didik Baru (PPDB)
- Struktur organisasi sekolah
- Desain responsif untuk desktop dan perangkat mobile

### Untuk Pengguna Sistem

| Peran | Fitur |
| --- | --- |
| **Admin** | Mengelola guru (termasuk NIP), siswa (termasuk NISN dan kelas), staff, berita, struktur organisasi, dan data PPDB |
| **Staff** | Mengelola PPDB, data NISN dan kelas siswa, struktur organisasi, kelas, jadwal akademik, berita, dan presensi |
| **Guru** | Melihat jadwal mengajar, mengisi presensi, dan memasukkan nilai |
| **Siswa** | Melihat jadwal mingguan di dashboard dan halaman jadwal, data nilai, serta rapor siap cetak |

Fitur akademik mencakup pengelolaan kelas dan jadwal per kelas, presensi siswa, serta nilai mata pelajaran per semester. NIP guru bersifat opsional dan unik. Data siswa mendukung NISN 10 digit dan penempatan kelas. Rapor disusun per tahun ajaran dan semester, menampilkan identitas sekolah dan siswa, rincian nilai serta rata-rata, dan dapat dicetak dengan format A4.

## Teknologi

| Kategori | Teknologi |
| --- | --- |
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite |
| Database | SQLite untuk pengembangan; mendukung database konfigurasi Laravel |
| Pengujian | PHPUnit |
| Autentikasi | Laravel Auth dengan pembatasan akses berbasis peran |

## Persyaratan

Pastikan perangkat telah menyediakan:

- PHP **8.2 atau lebih baru**
- Composer
- Node.js **20 atau lebih baru** dengan npm
- Ekstensi PHP umum Laravel: `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, dan `fileinfo`
- Git

Untuk Windows, pengembangan dapat dijalankan melalui PowerShell.

## Instalasi

### 1. Masuk ke direktori proyek

```powershell
cd laravel
```

### 2. Instal dependency

```powershell
composer install
npm install
```

### 3. Buat file konfigurasi

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Siapkan database SQLite

```powershell
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}

php artisan migrate --seed
php artisan storage:link
```

Perintah `--seed` akan membuat akun demo dan data awal berita serta struktur organisasi.

### 5. Build aset frontend

Untuk build satu kali:

```powershell
npm run build
```

Untuk pengembangan dengan hot reload:

```powershell
npm run dev
```

### 6. Jalankan aplikasi

Buka terminal lain dari folder `laravel`, lalu jalankan:

```powershell
php artisan serve
```

Akses aplikasi melalui <http://127.0.0.1:8000>.

### Menjalankan dalam satu alur pengembangan

Alternatif, jalankan server Laravel dan Vite melalui dua terminal seperti langkah 5 dan 6 agar tampilan selalu terbarui saat development.

## Akun Demo

Akun berikut dibuat otomatis oleh `DatabaseSeeder`.

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@sekolah.sch.id` | `password` |
| Guru | `guru@sekolah.sch.id` | `password` |
| Siswa | `siswa@sekolah.sch.id` | `password` |

> [!WARNING]
> Akun demo hanya untuk pengembangan lokal. Ganti password atau hapus akun demo sebelum aplikasi dipublikasikan.

Sampai saat ini akun Staff dibuat dan dikelola oleh Admin melalui menu **Manajemen Staff**.

## Konfigurasi Database

Secara bawaan, proyek menggunakan SQLite. Pastikan `.env` memiliki konfigurasi berikut:

```dotenv
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Untuk menggunakan MySQL atau database lain, ubah nilai `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`, kemudian jalankan:

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

> [!CAUTION]
> `migrate:fresh` menghapus seluruh data pada database tujuan. Gunakan hanya pada database development.

Untuk menerapkan migrasi baru setelah memperbarui aplikasi tanpa menghapus data yang sudah ada, jalankan:

```powershell
php artisan migrate
```

## Alur Penggunaan

1. Buka halaman utama untuk melihat profil, berita, dan PPDB.
2. Isi formulir PPDB sebagai calon peserta didik.
3. Admin atau staff memeriksa dan memperbarui status pendaftaran.
4. Admin mengelola akun guru dan NIP, serta membuat atau memperbarui data siswa termasuk NISN dan kelas.
5. Staff membuat kelas, menyusun jadwal akademik, dan mengelola data siswa yang menjadi kewenangannya.
6. Guru mengisi presensi dan nilai.
7. Siswa melihat jadwal mingguan melalui dashboard atau halaman jadwal, melihat nilai, lalu mencetak rapor A4 dari browser.

## Rute Utama

| Halaman | URL |
| --- | --- |
| Beranda | `/` |
| Profil Sekolah | `/profil` |
| PPDB | `/ppdb` |
| Berita | `/berita` |
| Login | `/login` |
| Dashboard Utama | `/dashboard` |
| Dashboard Guru | `/guru/dashboard` |
| Jadwal Guru | `/guru/jadwal` |
| Manajemen Guru | `/admin/guru` |
| Manajemen Siswa | `/admin/siswa` |
| Dashboard Siswa | `/siswa/dashboard` |
| Jadwal Siswa | `/siswa/jadwal` |
| Rapor Siswa | `/siswa/rapor` |
| Dashboard Staff | `/staff/dashboard` |
| Kelola PPDB | `/staff/ppdb` |
| Jadwal Akademik | `/staff/akademik/jadwal` |
| Input Nilai | `/akademik/nilai` |
| Presensi Kelas | `/akademik/jadwal/{schedule}/presensi` |

## Pengujian

Jalankan seluruh pengujian Laravel:

```powershell
php artisan test
```

Atau jalankan PHPUnit secara langsung:

```powershell
php artisan test --compact
```

Pengujian mencakup autentikasi, profil, berita, PPDB, manajemen staff, akademik, dan struktur organisasi.

## Perintah Berguna

```powershell
# Jalankan migrasi
php artisan migrate

# Reset dan isi ulang database development
php artisan migrate:fresh --seed

# Jalankan hanya seeder tertentu
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=BeritaSeeder
php artisan db:seed --class=StrukturOrganisasiSeeder

# Bersihkan cache konfigurasi
php artisan optimize:clear

# Format kode dengan Laravel Pint
vendor\bin\pint

# Build aset production
npm run build
```

## Struktur Direktori

```text
laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controller halaman dan fitur
│   │   ├── Middleware/        # Pembatasan akses berdasarkan peran
│   │   └── Requests/          # Validasi form
│   └── Models/                # Model data aplikasi
├── database/
│   ├── migrations/            # Struktur tabel database
│   └── seeders/               # Data awal aplikasi
├── public/
│   └── images/                # Aset gambar publik
├── resources/
│   ├── views/                 # Template Blade
│   ├── css/                   # Style Tailwind
│   └── js/                    # Alpine.js dan JavaScript aplikasi
├── routes/
│   ├── web.php                # Rute aplikasi
│   └── auth.php               # Rute autentikasi
└── tests/                     # Pengujian Laravel
```

## Deployment Singkat

Untuk deployment production:

1. Gunakan database yang didukung dan tidak sekadar SQLite bila trafik tinggi.
2. Atur `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain.
3. Jalankan `composer install --optimize-autoloader --no-dev`.
4. Jalankan `npm ci` lalu `npm run build`.
5. Jalankan `php artisan migrate --force`.
6. Jalankan `php artisan optimize`.
7. Buat symbolic link storage melalui `php artisan storage:link`.
8. Hapus atau ubah semua akun dan kredensial demo.
9. Pastikan direktori `storage` dan `bootstrap/cache` dapat ditulis oleh web server.

## Pemecahan Masalah

### `Vite manifest not found`

Jalankan `npm install` lalu `npm run build`. Untuk development aktifkan `npm run dev` secara bersamaan dengan `php artisan serve`.

### Koneksi database gagal

Pastikan file `database/database.sqlite` sudah ada dan konfigurasi `.env` menggunakan `DB_CONNECTION=sqlite`.

### Halaman menampilkan error permission

Pada Linux atau lingkungan server, pastikan direktori `storage` dan `bootstrap/cache` dapat ditulis oleh web server.

## Lisensi

Proyek ini menggunakan lisensi MIT sebagaimana ditetapkan pada kerangka Laravel, kecuali lisensi khusus ditambahkan oleh pemilik repository.
