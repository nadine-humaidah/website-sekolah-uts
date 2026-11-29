@extends('layouts.app')

@section('title', 'Pendaftar PPDB')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Pendaftar PPDB</h1>
        <p class="mt-1 text-sm text-gray-500">Periksa kelengkapan data dan perbarui status seleksi calon siswa.</p>
    </div>

    <form method="GET" class="mb-6 grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 md:grid-cols-3">
        <div>
            <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Cari nama, NISN, atau nomor pendaftaran</label>
            <input id="search" name="search" value="{{ request('search') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2" placeholder="Masukkan kata kunci">
        </div>
        <div>
            <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status pendaftaran</label>
            <select id="status" name="status" class="w-full rounded-lg border border-gray-300 px-4 py-2">
                <option value="">Semua status</option>
                @foreach(['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $value => $label)
                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Terapkan Filter</button>
        </div>
    </form>

    <div class="space-y-5">
        @forelse($pendaftar as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="font-mono text-sm font-bold text-blue-700">{{ $item->nomor_pendaftaran }}</p>
                        <h2 class="mt-1 text-lg font-bold text-gray-900">{{ $item->nama_lengkap }}</h2>
                        <p class="text-sm text-gray-500">Dikirim {{ $item->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <form action="{{ route($staffRoutes ? 'staff.ppdb.status' : 'admin.ppdb.status', $item) }}" method="POST" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="status-{{ $item->id }}" class="sr-only">Status {{ $item->nama_lengkap }}</label>
                        <select id="status-{{ $item->id }}" name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            @foreach(['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $value => $label)
                                <option value="{{ $value }}" {{ $item->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700">Simpan Status</button>
                    </form>
                </div>

                <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-gray-500">NISN</dt><dd class="font-medium text-gray-800">{{ $item->nisn }}</dd></div>
                    <div><dt class="text-gray-500">Jenis kelamin</dt><dd class="font-medium text-gray-800">{{ $item->jenis_kelamin }}</dd></div>
                    <div><dt class="text-gray-500">Tempat, tanggal lahir</dt><dd class="font-medium text-gray-800">{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir->format('d M Y') }}</dd></div>
                    <div><dt class="text-gray-500">Asal sekolah</dt><dd class="font-medium text-gray-800">{{ $item->asal_sekolah }}</dd></div>
                    <div><dt class="text-gray-500">Orang tua/wali</dt><dd class="font-medium text-gray-800">{{ $item->nama_orang_tua }}</dd></div>
                    <div><dt class="text-gray-500">Nomor HP</dt><dd class="font-medium text-gray-800">{{ $item->nomor_hp }}</dd></div>
                    @if($item->email)
                        <div><dt class="text-gray-500">Email</dt><dd class="font-medium text-gray-800">{{ $item->email }}</dd></div>
                    @endif
                    <div class="sm:col-span-2 lg:col-span-3"><dt class="text-gray-500">Alamat</dt><dd class="font-medium text-gray-800">{{ $item->alamat }}</dd></div>
                </dl>
            </article>
        @empty
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center">
                <div class="text-3xl text-gray-300"><i class="fas fa-user-graduate"></i></div>
                <h2 class="mt-3 font-bold text-gray-800">Belum ada pendaftar</h2>
                <p class="mt-1 text-sm text-gray-500">Pendaftar baru akan tampil di halaman ini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $pendaftar->links() }}</div>
</div>
@endsection
