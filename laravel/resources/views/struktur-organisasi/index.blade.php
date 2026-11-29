@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Struktur Organisasi</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola jabatan dan nama yang ditampilkan pada halaman profil sekolah.</p>
        </div>
        @unless($staffRoutes)<a href="{{ route('admin.struktur-organisasi.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
            <i class="fas fa-plus"></i> Tambah Data
        </a>@endunless
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-sm text-gray-600">
                    <tr>
                        <th class="px-5 py-3">Tingkat</th>
                        <th class="px-5 py-3">Urutan</th>
                        <th class="px-5 py-3">Jabatan</th>
                        <th class="px-5 py-3">Nama Lengkap</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($strukturOrganisasi as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-sm text-gray-500">{{ $item->tingkat }}</td>
                            <td class="px-5 py-4 text-sm text-gray-500">{{ $item->urutan }}</td>
                            <td class="px-5 py-4 font-medium text-gray-800">{{ $item->jabatan }}</td>
                            <td class="px-5 py-4 text-gray-700">{{ $item->nama }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route($staffRoutes ? 'staff.struktur-organisasi.edit' : 'admin.struktur-organisasi.edit', $item) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                @unless($staffRoutes)<form action="{{ route('admin.struktur-organisasi.destroy', $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800" onclick="return confirm('Hapus data jabatan ini?')">Hapus</button>
                                </form>@endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada data struktur organisasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $strukturOrganisasi->links() }}</div>
</div>
@endsection
