@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
        <a href="{{ route($staffRoutes ? 'staff.struktur-organisasi.index' : 'admin.struktur-organisasi.index') }}" class="mt-2 inline-block text-sm text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Struktur Organisasi
        </a>
    </div>

    <form action="{{ $action }}" method="POST" class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow">
        @csrf
        @if($strukturOrganisasi)
            @method('PUT')
        @endif

        <div>
            <label for="jabatan" class="mb-1 block text-sm font-medium text-gray-700">Jabatan</label>
            <input id="jabatan" name="jabatan" value="{{ old('jabatan', optional($strukturOrganisasi)->jabatan) }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            @error('jabatan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="nama" class="mb-1 block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input id="nama" name="nama" value="{{ old('nama', optional($strukturOrganisasi)->nama) }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="tingkat" class="mb-1 block text-sm font-medium text-gray-700">Tingkat Struktur</label>
            <select id="tingkat" name="tingkat" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @for($level = 1; $level <= 7; $level++)
                    <option value="{{ $level }}" {{ (int) old('tingkat', optional($strukturOrganisasi)->tingkat ?? 1) === $level ? 'selected' : '' }}>
                        Tingkat {{ $level }}{{ $level === 1 ? ' (paling atas)' : '' }}
                    </option>
                @endfor
            </select>
            @error('tingkat')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <p class="mt-1 text-xs text-gray-500">Jabatan dengan tingkat yang sama akan ditampilkan sejajar.</p>
        </div>

        <div>
            <label for="urutan" class="mb-1 block text-sm font-medium text-gray-700">Urutan Tampilan</label>
            <input id="urutan" type="number" name="urutan" min="1" value="{{ old('urutan', optional($strukturOrganisasi)->urutan) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            @error('urutan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <p class="mt-1 text-xs text-gray-500">Nomor lebih kecil ditampilkan lebih dahulu. Boleh dikosongkan saat menambahkan data.</p>
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            <a href="{{ route($staffRoutes ? 'staff.struktur-organisasi.index' : 'admin.struktur-organisasi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
