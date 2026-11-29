<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('struktur_organisasi', function (Blueprint $table) {
            $table->unsignedTinyInteger('tingkat')->default(1)->after('urutan');
        });

        $levels = [
            'Kepala Sekolah' => 1,
            'Komite Sekolah' => 2,
            'Kepala Tata Usaha (KTU)' => 2,
            'Wakasek Kurikulum' => 3,
            'Wakasek Kesiswaan' => 3,
            'Wakasek Sarana & Prasarana' => 3,
            'Wakasek Hubungan Masyarakat' => 3,
            'Koordinator Bimbingan Konseling (BK)' => 4,
            'Kepala Perpustakaan' => 4,
            'Kepala Laboratorium (IPA & Komputer)' => 4,
            'Wali Kelas X' => 5,
            'Wali Kelas XI' => 5,
            'Wali Kelas XII' => 5,
            'Dewan Guru' => 5,
            'Staf Administrasi & Operator Sekolah' => 6,
            'Bendahara Sekolah' => 6,
            'Petugas Keamanan (Satpam)' => 6,
            'Petugas Kebersihan & Teknisi' => 6,
            'Ketua OSIS' => 7,
        ];

        foreach ($levels as $jabatan => $tingkat) {
            DB::table('struktur_organisasi')
                ->where('jabatan', $jabatan)
                ->update(['tingkat' => $tingkat]);
        }
    }

    public function down(): void
    {
        Schema::table('struktur_organisasi', function (Blueprint $table) {
            $table->dropColumn('tingkat');
        });
    }
};
