@extends('layouts.app')

@section('title', 'Manajemen Staf')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Staf</h1>
            <p class="mt-1 text-sm text-gray-500">Akun staf sekolah hanya dapat dibuat dan dikelola oleh Admin.</p>
        </div>
        <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
            <i class="fas fa-user-plus"></i> Tambah Staf
        </a>
    </div>

    <form method="GET" class="mb-6 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email staf..." class="w-full rounded-lg border border-gray-300 px-4 py-2">
        <button class="rounded-lg bg-gray-800 px-5 py-2 text-white">Cari</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-sm text-gray-600">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($staff as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $item->name }}</td>
                            <td class="px-6 py-4">{{ $item->email }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.staff.edit', $item) }}" class="mr-3 font-medium text-blue-600">Edit</a>
                                <form action="{{ route('admin.staff.destroy', $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-medium text-red-600" onclick="return confirm('Hapus akun staf ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-10 text-center text-gray-500">Belum ada akun staf.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $staff->links() }}</div>
</div>
@endsection
