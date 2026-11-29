@extends('layouts.app')

@section('title', 'PPDB')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
    <section class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-700 px-6 py-10 text-center text-white shadow-lg sm:px-10">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-2xl"><i class="fas fa-user-graduate"></i></div>
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Penerimaan Peserta Didik Baru</p>
        <h1 class="mt-2 text-4xl font-extrabold sm:text-5xl">PPDB SMAN Nusantara</h1>
        <p class="mx-auto mt-4 max-w-2xl text-blue-100">Daftarkan calon peserta didik secara online. Pastikan data yang diisi benar agar tim sekolah dapat menghubungi orang tua atau wali.</p>
    </section>

    @if(session('registration_number'))
        <div class="mb-8 rounded-xl border border-green-200 bg-green-50 p-5 text-green-900">
            <div class="flex items-start gap-3">
                <i class="fas fa-circle-check mt-1 text-xl text-green-600"></i>
                <div>
                    <h2 class="font-bold">Pendaftaran berhasil dikirim</h2>
                    <p class="mt-1 text-sm">Simpan nomor pendaftaran ini untuk keperluan konfirmasi:</p>
                    <p class="mt-2 inline-block rounded-lg bg-white px-4 py-2 font-mono text-lg font-bold tracking-wider">{{ session('registration_number') }}</p>
                    <p class="mt-2 text-sm">Tim sekolah akan meninjau data dan menghubungi nomor wali yang dicantumkan.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="school-card p-5">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 font-bold text-blue-700">1</div>
            <h2 class="font-bold">Isi formulir</h2>
            <p class="mt-1 text-sm text-gray-600">Lengkapi identitas calon siswa dan data orang tua/wali.</p>
        </div>
        <div class="school-card p-5">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 font-bold text-amber-700">2</div>
            <h2 class="font-bold">Simpan nomor pendaftaran</h2>
            <p class="mt-1 text-sm text-gray-600">Nomor pendaftaran akan muncul setelah formulir berhasil dikirim.</p>
        </div>
        <div class="school-card p-5">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 font-bold text-green-700">3</div>
            <h2 class="font-bold">Tunggu konfirmasi</h2>
            <p class="mt-1 text-sm text-gray-600">Sekolah akan menghubungi orang tua/wali terkait proses selanjutnya.</p>
        </div>
    </div>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-xl font-bold text-gray-900">Formulir Pendaftaran</h2>
            <p class="mt-1 text-sm text-gray-500">Kolom bertanda * wajib diisi.</p>
        </div>

        <form action="{{ route('ppdb.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="nama_lengkap" class="mb-1 block text-sm font-medium text-gray-700">Nama lengkap calon siswa *</label>
                    <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('nama_lengkap')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nisn" class="mb-1 block text-sm font-medium text-gray-700">NISN (10 angka) *</label>
                    <input id="nisn" name="nisn" value="{{ old('nisn') }}" required maxlength="10" inputmode="numeric" pattern="[0-9]{10}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('nisn')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="jenis_kelamin" class="mb-1 block text-sm font-medium text-gray-700">Jenis kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="asal_sekolah" class="mb-1 block text-sm font-medium text-gray-700">Asal sekolah *</label>
                    <input id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('asal_sekolah')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tempat_lahir" class="mb-1 block text-sm font-medium text-gray-700">Tempat lahir *</label>
                    <input id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required maxlength="100" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('tempat_lahir')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tanggal_lahir" class="mb-1 block text-sm font-medium text-gray-700">Tanggal lahir *</label>
                    <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" max="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('tanggal_lahir')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama_orang_tua" class="mb-1 block text-sm font-medium text-gray-700">Nama orang tua/wali *</label>
                    <input id="nama_orang_tua" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('nama_orang_tua')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nomor_hp" class="mb-1 block text-sm font-medium text-gray-700">Nomor HP orang tua/wali *</label>
                    <input id="nomor_hp" type="tel" name="nomor_hp" value="{{ old('nomor_hp') }}" required maxlength="25" autocomplete="tel" placeholder="Contoh: 081234567890" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('nomor_hp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email (opsional)</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="alamat" class="mb-1 block text-sm font-medium text-gray-700">Alamat lengkap *</label>
                    <textarea id="alamat" name="alamat" rows="3" required maxlength="2000" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('alamat') }}</textarea>
                    @error('alamat')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="flex items-start gap-3 text-sm text-gray-600">
                    <input type="checkbox" name="persetujuan" value="1" required {{ old('persetujuan') ? 'checked' : '' }} class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span>Saya menyatakan data yang diisi benar dan menyetujui penggunaannya untuk proses PPDB SMAN Nusantara.</span>
                </label>
                @error('persetujuan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                <a href="{{ route('welcome') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-50">Kembali</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pendaftaran
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
