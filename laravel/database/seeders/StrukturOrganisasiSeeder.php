<?php

namespace Database\Seeders;

use App\Models\StrukturOrganisasi;
use Illuminate\Database\Seeder;

class StrukturOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['jabatan' => 'Kepala Sekolah', 'nama' => 'Dr. H. Hendra Wijaya, M.Pd.', 'tingkat' => 1],
            ['jabatan' => 'Komite Sekolah', 'nama' => 'Ir. Bambang Sutrisno', 'tingkat' => 2],
            ['jabatan' => 'Kepala Tata Usaha (KTU)', 'nama' => 'Siti Aminah, S.E.', 'tingkat' => 2],
            ['jabatan' => 'Wakasek Kurikulum', 'nama' => 'Dra. Ratna Sari Dewi, M.Pd.', 'tingkat' => 3],
            ['jabatan' => 'Wakasek Kesiswaan', 'nama' => 'Ahmad Fauzi, S.Pd., M.M.', 'tingkat' => 3],
            ['jabatan' => 'Wakasek Sarana & Prasarana', 'nama' => 'Drs. Agus Salim', 'tingkat' => 3],
            ['jabatan' => 'Wakasek Hubungan Masyarakat', 'nama' => 'Rina Marlina, S.Sos., M.I.Kom.', 'tingkat' => 3],
            ['jabatan' => 'Koordinator Bimbingan Konseling (BK)', 'nama' => 'Nisa Rahmawati, S.Psi., M.Pd.', 'tingkat' => 4],
            ['jabatan' => 'Kepala Perpustakaan', 'nama' => 'Dedi Kurniawan, S.I.Pust.', 'tingkat' => 4],
            ['jabatan' => 'Kepala Laboratorium (IPA & Komputer)', 'nama' => 'Fajar Nugraha, S.Kom., M.T.', 'tingkat' => 4],
            ['jabatan' => 'Wali Kelas X', 'nama' => 'Lestari Putri, S.Pd.', 'tingkat' => 5],
            ['jabatan' => 'Wali Kelas XI', 'nama' => 'Reza Pahlevi, S.Pd.', 'tingkat' => 5],
            ['jabatan' => 'Wali Kelas XII', 'nama' => 'Yuni Astuti, S.Pd., Gr.', 'tingkat' => 5],
            ['jabatan' => 'Dewan Guru', 'nama' => 'Budi Santoso, S.Pd.', 'tingkat' => 5],
            ['jabatan' => 'Staf Administrasi & Operator Sekolah', 'nama' => 'Dimas Pratama, A.Md.Kom.', 'tingkat' => 6],
            ['jabatan' => 'Bendahara Sekolah', 'nama' => 'Maya Anggraini, S.Ak.', 'tingkat' => 6],
            ['jabatan' => 'Petugas Keamanan (Satpam)', 'nama' => 'Ujang Sudrajat', 'tingkat' => 6],
            ['jabatan' => 'Petugas Kebersihan & Teknisi', 'nama' => 'Asep Saepudin', 'tingkat' => 6],
            ['jabatan' => 'Ketua OSIS', 'nama' => 'Muhammad Rafi Akbar', 'tingkat' => 7],
        ];

        foreach ($data as $index => $item) {
            StrukturOrganisasi::firstOrCreate(
                ['jabatan' => $item['jabatan']],
                ['nama' => $item['nama'], 'urutan' => $index + 1, 'tingkat' => $item['tingkat']]
            );
        }
    }
}
