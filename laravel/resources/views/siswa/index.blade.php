@extends('layouts.app')

@section('title', 'Manajemen Siswa')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold">Manajemen Siswa</h1>
        <a href="{{ route('admin.siswa.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Tambah Siswa</a>
    </div>
    <form method="GET" class="mb-6 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email siswa..." class="w-full rounded-lg border border-gray-300 px-4 py-2">
        <button class="rounded-lg bg-gray-800 px-5 py-2 text-white">Cari</button>
    </form>
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left">Nama</th><th class="px-6 py-3 text-left">Email</th><th class="px-6 py-3 text-center">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @foreach($siswa as $item)
                <tr>
                    <td class="px-6 py-4">{{ $item->name }}</td>
                    <td class="px-6 py-4">{{ $item->email }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.siswa.edit', $item) }}" class="text-yellow-600 mr-3">Edit</a>
                        <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('Hapus siswa ini?')">Hapus</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $siswa->links() }}</div>
</div>
@endsection
