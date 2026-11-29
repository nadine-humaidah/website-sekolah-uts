<?php

namespace App\Http\Controllers;

use App\Models\PpdbPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    public function index()
    {
        return view('ppdb.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nisn' => ['required', 'digits:10', 'unique:ppdb_pendaftarans,nisn'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'nama_orang_tua' => ['required', 'string', 'max:255'],
            'nomor_hp' => ['required', 'string', 'max:25', 'regex:/^[0-9+()\\s-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
            'persetujuan' => ['accepted'],
        ], [
            'nisn.digits' => 'NISN harus terdiri dari 10 angka.',
            'nisn.unique' => 'NISN ini sudah terdaftar.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        do {
            $nomorPendaftaran = 'PPDB-' . now()->format('Y') . '-' . Str::upper(Str::random(8));
        } while (PpdbPendaftaran::where('nomor_pendaftaran', $nomorPendaftaran)->exists());

        unset($data['persetujuan']);
        $data['nomor_pendaftaran'] = $nomorPendaftaran;
        PpdbPendaftaran::create($data);

        return redirect()->route('ppdb.index')
            ->with('registration_number', $nomorPendaftaran);
    }
}
