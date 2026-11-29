@extends('layouts.app')

@section('title', auth()->user()->role === 'guru' ? 'Dashboard Guru' : (auth()->user()->role === 'siswa' ? 'Dashboard Siswa' : (auth()->user()->role === 'staff' ? 'Dashboard Staf' : 'Dashboard Admin')))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="mb-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <a href="{{ route('admin.siswa.create') }}" class="school-card p-5 flex items-center gap-4">
                <span class="rounded-xl bg-green-100 p-3 text-green-600"><i class="fas fa-user-plus"></i></span>
                <div><div class="font-bold">Tambah Siswa</div><div class="text-sm text-gray-500">Daftarkan akun siswa baru</div></div>
            </a>
            <a href="{{ route('admin.guru.create') }}" class="school-card p-5 flex items-center gap-4">
                <span class="rounded-xl bg-indigo-100 p-3 text-indigo-600"><i class="fas fa-chalkboard-teacher"></i></span>
                <div><div class="font-bold">Tambah Guru</div><div class="text-sm text-gray-500">Kelola data pendidik</div></div>
            </a>
            <a href="{{ route('admin.berita.create') }}" class="school-card p-5 flex items-center gap-4">
                <span class="rounded-xl bg-blue-100 p-3 text-blue-600"><i class="fas fa-pen"></i></span>
                <div><div class="font-bold">Tulis Pengumuman</div><div class="text-sm text-gray-500">Publikasikan informasi terbaru</div></div>
            </a>
            <a href="{{ route('admin.ppdb.index') }}" class="school-card p-5 flex items-center gap-4">
                <span class="rounded-xl bg-amber-100 p-3 text-amber-600"><i class="fas fa-user-graduate"></i></span>
                <div><div class="font-bold">Pendaftar PPDB</div><div class="text-sm text-gray-500">Tinjau dan perbarui status</div></div>
            </a>
            <a href="{{ route('admin.staff.create') }}" class="school-card p-5 flex items-center gap-4">
                <span class="rounded-xl bg-purple-100 p-3 text-purple-600"><i class="fas fa-id-badge"></i></span>
                <div><div class="font-bold">Tambah Staf</div><div class="text-sm text-gray-500">Buat akun staf sekolah</div></div>
            </a>
        </div>
    @endif

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('profil.index') }}" class="school-card flex items-center gap-4 p-5">
            <span class="rounded-xl bg-purple-100 p-3 text-purple-600"><i class="fas fa-school"></i></span>
            <div>
                <div class="font-bold">Profil Sekolah</div>
                <div class="text-sm text-gray-500">Lihat visi, misi, dan struktur organisasi</div>
            </div>
            <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
        </a>
        <a href="{{ route('berita.index') }}" class="school-card flex items-center gap-4 p-5">
            <span class="rounded-xl bg-blue-100 p-3 text-blue-600"><i class="fas fa-newspaper"></i></span>
            <div>
                <div class="font-bold">Baca Berita Terbaru</div>
                <div class="text-sm text-gray-500">Buka berita dan pengumuman sekolah</div>
            </div>
            <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
        </a>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total User</p>
                    <h3 class="text-2xl font-bold">{{ $stats['total_user'] ?? 0 }}</h3>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Guru</p>
                    <h3 class="text-2xl font-bold">{{ $stats['total_guru'] ?? 0 }}</h3>
                </div>
                <div class="bg-indigo-100 text-indigo-600 p-3 rounded-lg">
                    <i class="fas fa-chalkboard-teacher text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Berita Terbit</p>
                    <h3 class="text-2xl font-bold">{{ $stats['total_berita'] ?? 0 }}</h3>
                </div>
                <div class="bg-green-100 text-green-600 p-3 rounded-lg">
                    <i class="fas fa-newspaper text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Berita Terbaru -->
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Aktivitas Berita Terbaru</h2>
            <a href="{{ route('admin.berita.create') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-1"></i> Tambah Berita
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-sm text-gray-600">
                        <th class="px-6 py-3">Judul Berita</th>
                        <th class="px-6 py-3">Penulis</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="px-6 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recentBerita as $b)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $b->judul }}</td>
                        <td class="px-6 py-4">{{ optional($b->user)->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $b->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                {{ $b->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        @if(auth()->user()->role === 'admin')
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.berita.edit', $b->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-2"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.berita.destroy', $b->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection