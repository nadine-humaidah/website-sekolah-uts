@extends('layouts.app')

@section('title', 'Manajemen Guru')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Guru</h1>
        <a href="{{ route('admin.guru.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Guru
        </a>
    </div>

    <form method="GET" class="mb-6 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau NIP guru..." class="w-full rounded-lg border border-gray-300 px-4 py-2">
        <button class="rounded-lg bg-gray-800 px-5 py-2 text-white">Cari</button>
    </form>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead><tr class="bg-gray-50 text-sm text-gray-600"><th class="px-6 py-3">Nama</th><th class="px-6 py-3">NIP</th><th class="px-6 py-3">Email</th><th class="px-6 py-3 text-center">Aksi</th></tr></thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($guru as $g)
                <tr>
                    <td class="px-6 py-4">{{ $g->name }}</td>
                    <td class="px-6 py-4">{{ $g->nip ?? '—' }}</td>
                    <td class="px-6 py-4">{{ $g->email }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.guru.edit', $g) }}" class="text-yellow-600 mr-3">Edit</a>
                        <form action="{{ route('admin.guru.destroy', $g) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('Hapus guru ini?')">Hapus</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $guru->links() }}</div>
</div>
@endsection