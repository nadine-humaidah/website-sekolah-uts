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
            <a href="{{ route('admin.siswa.create') }}" class="school-card flex min-h-44 flex-col items-center justify-between p-5 text-center">
                <div><div class="font-bold">Tambah Siswa</div><div class="mt-1 text-sm text-gray-500">Daftarkan akun siswa baru</div></div>
                <span class="mt-4 rounded-xl bg-green-100 p-3 text-green-600"><i class="fas fa-user-plus"></i></span>
            </a>
            <a href="{{ route('admin.guru.create') }}" class="school-card flex min-h-44 flex-col items-center justify-between p-5 text-center">
                <div><div class="font-bold">Tambah Guru</div><div class="mt-1 text-sm text-gray-500">Kelola data pendidik</div></div>
                <span class="mt-4 rounded-xl bg-indigo-100 p-3 text-indigo-600"><i class="fas fa-chalkboard-teacher"></i></span>
            </a>
            <a href="{{ route('admin.berita.create') }}" class="school-card flex min-h-44 flex-col items-center justify-between p-5 text-center">
                <div><div class="font-bold">Tulis Pengumuman</div><div class="mt-1 text-sm text-gray-500">Publikasikan informasi terbaru</div></div>
                <span class="mt-4 rounded-xl bg-blue-100 p-3 text-blue-600"><i class="fas fa-pen"></i></span>
            </a>
            <a href="{{ route('admin.ppdb.index') }}" class="school-card flex min-h-44 flex-col items-center justify-between p-5 text-center">
                <div><div class="font-bold">Pendaftar PPDB</div><div class="mt-1 text-sm text-gray-500">Tinjau dan perbarui status</div></div>
                <span class="mt-4 rounded-xl bg-amber-100 p-3 text-amber-600"><i class="fas fa-user-graduate"></i></span>
            </a>
            <a href="{{ route('admin.staff.create') }}" class="school-card flex min-h-44 flex-col items-center justify-between p-5 text-center">
                <div><div class="font-bold">Tambah Staf</div><div class="mt-1 text-sm text-gray-500">Buat akun staf sekolah</div></div>
                <span class="mt-4 rounded-xl bg-purple-100 p-3 text-purple-600"><i class="fas fa-id-badge"></i></span>
            </a>
        </div>
    @endif
    @if(auth()->user()->role === 'staff')
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('staff.ppdb.index') }}" class="school-card p-5"><div class="font-bold">Verifikasi PPDB</div><div class="mt-1 text-sm text-gray-500">Tinjau data pendaftar baru</div></a>
            <a href="{{ route('staff.siswa.index') }}" class="school-card p-5"><div class="font-bold">Data Siswa</div><div class="mt-1 text-sm text-gray-500">Perbarui biodata dan kelas</div></a>
            <a href="{{ route('staff.academic.schedules') }}" class="school-card p-5"><div class="font-bold">Jadwal Pelajaran</div><div class="mt-1 text-sm text-gray-500">Atur jadwal per kelas</div></a>
            <a href="{{ route('academic.grades') }}" class="school-card p-5"><div class="font-bold">Input Nilai</div><div class="mt-1 text-sm text-gray-500">Kelola nilai rapor siswa</div></a>
            <a href="{{ route('staff.berita.create') }}" class="school-card p-5"><div class="font-bold">Buat Pengumuman</div><div class="mt-1 text-sm text-gray-500">Terbitkan info administrasi</div></a>
        </div>
    @endif

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        @if(auth()->user()->role !== 'staff')
        <a href="{{ route('profil.index') }}" class="school-card flex items-center gap-4 p-5">
            <span class="rounded-xl bg-purple-100 p-3 text-purple-600"><i class="fas fa-school"></i></span>
            <div>
                <div class="font-bold">Profil Sekolah</div>
                <div class="text-sm text-gray-500">Lihat visi, misi, dan struktur organisasi</div>
            </div>
            <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
        </a>
        @endif
        <a href="{{ route('berita.index') }}" class="school-card flex items-center gap-4 p-5">
            <span class="rounded-xl bg-blue-100 p-3 text-blue-600"><i class="fas fa-newspaper"></i></span>
            <div>
                <div class="font-bold">Baca Berita Terbaru</div>
                <div class="text-sm text-gray-500">Buka berita dan pengumuman sekolah</div>
            </div>
            <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
        </a>
    </div>

    @if(auth()->user()->role === 'siswa')
        <section class="school-card mb-8 overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Jadwal Pelajaran</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $classroom ? 'Kelas '.$classroom->name.' · '.$studentSchedules->count().' jadwal' : 'Kelas belum ditentukan' }}
                    </p>
                </div>
                <a href="{{ route('siswa.academic.schedule') }}" class="inline-flex items-center gap-2 self-start rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 sm:self-auto">
                    Lihat jadwal lengkap <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @if($studentSchedules->isNotEmpty())
                <div class="divide-y divide-gray-100 px-5 sm:px-6">
                    @foreach($studentSchedules->take(5) as $schedule)
                        <div class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:gap-5">
                            <div class="flex shrink-0 items-center gap-2 sm:w-36">
                                <span class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-semibold text-indigo-700">{{ $weekdays[$schedule->weekday] ?? 'Hari' }}</span>
                                <span class="text-sm text-gray-600">{{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-gray-900">{{ $schedule->subject }}</p>
                                <p class="mt-0.5 text-sm text-gray-500">{{ $schedule->teacher->name ?? 'Guru belum ditentukan' }} · {{ $schedule->room ?? 'Ruang belum ditentukan' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($studentSchedules->count() > 5)
                    <div class="px-5 pb-4 text-sm text-gray-500 sm:px-6">Menampilkan 5 dari {{ $studentSchedules->count() }} jadwal.</div>
                @endif
            @else
                <div class="p-6 text-sm text-gray-500">
                    {{ $classroom ? 'Jadwal pelajaran kelas ini belum tersedia.' : 'Silakan hubungi sekolah untuk penempatan kelas.' }}
                </div>
            @endif
        </section>
    @endif

    <!-- Statistik Cards -->
    @if(auth()->user()->role === 'staff')
        <div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach([
                ['Pendaftar Menunggu', $stats['pending_ppdb'], 'fa-user-clock', 'bg-amber-100 text-amber-600'],
                ['Total Siswa Aktif', $stats['total_siswa'], 'fa-users', 'bg-blue-100 text-blue-600'],
                ['Total Guru', $stats['total_guru'], 'fa-chalkboard-teacher', 'bg-indigo-100 text-indigo-600'],
                ['Pengumuman Terbit', $stats['published_announcements'], 'fa-bullhorn', 'bg-green-100 text-green-600'],
            ] as [$label, $value, $icon, $colors])
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div><p class="text-sm text-gray-500">{{ $label }}</p><h3 class="text-2xl font-bold">{{ $value }}</h3></div>
                        <div class="rounded-lg p-3 {{ $colors }}"><i class="fas {{ $icon }} text-xl"></i></div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Total User</p><h3 class="text-2xl font-bold">{{ $stats['total_user'] ?? 0 }}</h3>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Total Guru</p><h3 class="text-2xl font-bold">{{ $stats['total_guru'] ?? 0 }}</h3>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Berita Terbit</p><h3 class="text-2xl font-bold">{{ $stats['total_berita'] ?? 0 }}</h3>
            </div>
        </div>
    @endif

    <!-- Aktivitas Berita Terbaru -->
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Aktivitas Berita Terbaru</h2>
            @if(in_array(auth()->user()->role, ['admin', 'guru', 'staff']))
            <a href="{{ route(auth()->user()->role === 'staff' ? 'staff.berita.create' : 'admin.berita.create') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-1"></i> Tambah Berita
            </a>
            @endif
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