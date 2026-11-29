<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbPendaftaran extends Model
{
    protected $fillable = [
        'nomor_pendaftaran',
        'nama_lengkap',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah',
        'nama_orang_tua',
        'nomor_hp',
        'email',
        'alamat',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }
}
