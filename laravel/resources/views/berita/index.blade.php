@extends('layouts.app')

@section('title', 'Manajemen Berita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Berita</h1>
        @auth
            @if(in_array(auth()->user()->role, ['admin', 'guru', 'staff']))
                <a href="{{ route(auth()->user()->role === 'staff' ? 'staff.berita.create' : 'admin.berita.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Berita
                </a>
            @endif
        @endauth
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-6 rounded-xl shadow border border-gray-200 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Judul</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Masukkan judul berita..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="flex items-end">
                <button class="w-full bg-blue-600 text-white font-medium py-2 rounded-lg hover:bg-blue-700 transition">Cari</button>
            </div>
        </form>
    </div>

    <!-- Tabel Berita -->
    @if($berita->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-500"><i class="fas fa-newspaper text-xl"></i></div>
            <h2 class="font-bold text-gray-800">Berita tidak ditemukan</h2>
            <p class="mt-1 text-sm text-gray-500">Coba kata kunci atau filter yang berbeda.</p>
            <a href="{{ route('berita.index') }}" class="mt-4 inline-block text-sm font-semibold text-blue-600">Tampilkan semua berita</a>
        </div>
    @else
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-sm text-gray-600">
                        <th class="px-6 py-3 w-10">No</th>
                        <th class="px-6 py-3">Thumbnail</th>
                        <th class="px-6 py-3">Judul & Slug</th>
                        <th class="px-6 py-3">Penulis</th>
                        <th class="px-6 py-3">Tgl Publish</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <th class="px-6 py-3 text-center">Aksi</th>
                            @endif
                        @endauth
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($berita as $index => $b)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <img src="{{ $b->gambar ? asset('storage/'.$b->gambar) : 'https://via.placeholder.com/50x50' }}" class="w-12 h-12 rounded object-cover border border-gray-200">
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('berita.show', $b) }}" class="font-medium text-blue-700 hover:underline">{{ $b->judul }}</a>
                            <div class="text-xs text-gray-400 break-all">{{ $b->slug }}</div>
                        </td>
                        <td class="px-6 py-4">{{ optional($b->user)->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $b->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                {{ $b->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.berita.edit', $b->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-2"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.berita.destroy', $b->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Hapus berita ini?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        @endauth
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="mt-4">{{ $berita->links() }}</div>
</div>
@endsection