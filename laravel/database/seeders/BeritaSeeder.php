<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@sekolah.sch.id')->firstOrFail();

        $berita = [
            [
                'judul' => 'Selamat Datang di Tahun Ajaran Baru',
                'excerpt' => 'Keluarga besar SMAN Nusantara menyambut seluruh siswa untuk memulai tahun ajaran baru dengan semangat.',
                'isi' => 'Keluarga besar SMAN Nusantara menyambut seluruh siswa untuk memulai tahun ajaran baru. Mari belajar dengan semangat, menjaga kebersamaan, dan meraih prestasi bersama.',
                'tanggal' => now()->toDateString(),
            ],
            [
                'judul' => 'Jadwal Kegiatan Class Meeting',
                'excerpt' => 'Class meeting akan diisi dengan berbagai kegiatan olahraga, seni, dan kreativitas antarkelas.',
                'isi' => 'Kegiatan class meeting akan dilaksanakan di lingkungan sekolah setelah penilaian akhir semester. Setiap kelas dapat mengikuti kegiatan olahraga, seni, dan kreativitas. Informasi jadwal lengkap akan disampaikan oleh wali kelas.',
                'tanggal' => now()->subDays(2)->toDateString(),
            ],
            [
                'judul' => 'Perpustakaan Sekolah Kini Lebih Nyaman',
                'excerpt' => 'Perpustakaan telah menambah koleksi buku dan menyediakan ruang baca yang lebih nyaman.',
                'isi' => 'Perpustakaan SMAN Nusantara menambah koleksi buku pelajaran dan bacaan umum. Siswa dan guru dipersilakan memanfaatkan ruang baca pada jam operasional sekolah.',
                'tanggal' => now()->subDays(5)->toDateString(),
            ],
        ];

        foreach ($berita as $item) {
            Berita::updateOrCreate(
                ['slug' => Str::slug($item['judul'])],
                [
                    ...$item,
                    'user_id' => $admin->id,
                    'status' => 'published',
                ],
            );
        }
    }
}
