# Website Sekolah SMAN Nusantara

Aplikasi website sekolah berbasis Laravel untuk menampilkan informasi dan berita sekolah, serta menyediakan portal dengan akses berdasarkan peran pengguna.

## Fitur

- Halaman beranda dan profil sekolah yang dapat diakses tanpa login.
- Daftar berita publik dan halaman detail berita.
- Login, registrasi, dan pengelolaan profil akun.
- Dashboard untuk admin, guru, dan siswa.
- Admin dapat mengelola akun guru dan siswa.
- Admin dan guru dapat membuat, melihat, mengubah, dan menghapus berita.
- Data contoh akun dan berita untuk pengembangan lokal.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- SQLite (database bawaan untuk pengembangan lokal)
- Node.js dan npm
- Vite dan Tailwind CSS

## Persiapan

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang. Jalankan perintah berikut dari folder `laravel`.

### Instalasi lokal di Windows PowerShell

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}

composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

npm install
npm run build
```

Konfigurasi `.env.example` menggunakan SQLite. Jika menggunakan database lain, sesuaikan konfigurasi `DB_*` di file `.env` sebelum menjalankan migrasi.

### Menjalankan aplikasi

Buka dua terminal dari folder `laravel`.

Terminal pertama:

```powershell
php artisan serve
```

Terminal kedua:

```powershell
npm run dev
```

Buka alamat yang ditampilkan oleh Artisan, biasanya <http://127.0.0.1:8000>.

## Akun demo

Akun berikut dibuat oleh seeder untuk keperluan pengembangan lokal:

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@sekolah.sch.id` | `password` |
| Guru | `guru@sekolah.sch.id` | `password` |
| Siswa | `siswa@sekolah.sch.id` | `password` |

Jalankan `php artisan db:seed` untuk membuat atau memperbarui akun demo dan berita contoh. Seeder berita dapat dijalankan sendiri dengan `php artisan db:seed --class=BeritaSeeder`.

> Jangan gunakan akun dan password demo di lingkungan produksi. Ganti atau hapus akun tersebut sebelum aplikasi dipublikasikan.

## Halaman utama

| Halaman | URL |
|---|---|
| Beranda | `/` |
| Profil sekolah | `/profil` |
| Daftar berita | `/berita` |
| Login | `/login` |
| Dashboard admin | `/dashboard` |
| Dashboard guru | `/guru/dashboard` |
| Dashboard siswa | `/siswa/dashboard` |
| Manajemen berita | `/admin/berita` |
| Manajemen guru | `/admin/guru` |
| Manajemen siswa | `/admin/siswa` |

Halaman dashboard dan manajemen memerlukan login. Hak akses manajemen berita diberikan kepada admin dan guru; manajemen akun guru/siswa hanya untuk admin.

## Pengujian

Jalankan seluruh pengujian dengan:

```powershell
php artisan test
```

## Struktur penting

- `app/Http/Controllers/` — controller halaman, autentikasi, dashboard, dan data.
- `app/Models/` — model pengguna dan berita.
- `database/migrations/` — struktur tabel.
- `database/seeders/` — akun demo dan berita contoh.
- `resources/views/` — template Blade.
- `routes/web.php` — rute halaman website.
- `routes/auth.php` — rute autentikasi.
