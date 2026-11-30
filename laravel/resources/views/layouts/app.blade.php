<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMAN Nusantara')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-item { transition: all 0.2s; }
        .sidebar-item:hover { background-color: #f3f4f6; }
        .sidebar-item.active { background-color: #eff6ff; border-left: 4px solid #2563eb; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <!-- Navbar -->
    <nav x-data="{ open: false }" class="bg-white shadow border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-full bg-white shadow-sm sm:h-16 sm:w-16">
                        <img src="{{ asset('images/logo-sman-nusantara.png') }}" alt="Logo SMAN Nusantara" class="h-full w-full object-contain">
                    </div>
                    <div class="leading-tight">
                        <span class="text-xl font-extrabold tracking-tight sm:text-2xl">SMAN Nusantara</span>
                        <span class="mt-1 hidden text-xs font-medium text-gray-500 sm:block">Unggul, Berkarakter, Berprestasi</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-6 font-medium text-gray-700">
                    <a href="{{ route('welcome') }}" class="hover:text-blue-600">Home</a>
                    <a href="{{ route('profil.index') }}" class="hover:text-blue-600">Profil Sekolah</a>
                    <a href="{{ route('berita.index') }}" class="hover:text-blue-600">Berita</a>
                    <a href="{{ route('ppdb.index') }}" class="hover:text-blue-600">PPDB</a>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-red-600 flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    @endauth
                </div>
                <button @click="open = !open" class="md:hidden p-2 text-gray-600" aria-label="Menu">
                    <i class="fas" :class="open ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
            <div x-show="open" x-cloak class="md:hidden pb-4 space-y-2">
                <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Home</a>
                <a href="{{ route('profil.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Profil Sekolah</a>
                <a href="{{ route('berita.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Berita</a>
                <a href="{{ route('ppdb.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">PPDB</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar (hanya untuk role terautentikasi) -->
        @auth
            <aside class="w-64 bg-white border-r border-gray-200 min-h-screen hidden md:block">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-8">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                    <nav class="space-y-1">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700 {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard</a>
                            <a href="{{ route('admin.siswa.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-users mr-3"></i> Manajemen Siswa</a>
                            <a href="{{ route('admin.berita.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-newspaper mr-3"></i> Manajemen Berita</a>
                            <a href="{{ route('admin.ppdb.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-user-graduate mr-3"></i> Pendaftar PPDB</a>
                            <a href="{{ route('admin.guru.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-chalkboard-teacher mr-3"></i> Manajemen Guru</a>
                            <a href="{{ route('admin.staff.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-id-badge mr-3"></i> Manajemen Staf</a>
                            <a href="{{ route('profil.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-building mr-3"></i> Profil Sekolah</a>
                            <a href="{{ route('admin.struktur-organisasi.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-sitemap mr-3"></i> Struktur Organisasi</a>
                            <a href="{{ route('staff.academic.schedules') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-calendar-days mr-3"></i> Jadwal Pelajaran</a>
                            <a href="{{ route('academic.grades') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-pen-to-square mr-3"></i> Input Nilai</a>
                        @elseif(auth()->user()->role === 'guru')
                            <a href="{{ route('guru.dashboard') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700 active"><i class="fas fa-tachometer-alt mr-3 text-indigo-600"></i> Dashboard Guru</a>
                            <a href="{{ route('admin.berita.create') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-edit mr-3"></i> Tulis Berita</a>
                            <a href="{{ route('admin.berita.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-newspaper mr-3"></i> Berita Saya</a>
                            <a href="{{ route('academic.grades') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-pen-to-square mr-3"></i> Input Nilai</a>
                            <a href="{{ route('guru.academic.schedules') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-calendar-days mr-3"></i> Jadwal & Presensi</a>
                        @elseif(auth()->user()->role === 'siswa')
                            <a href="{{ route('siswa.dashboard') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700 active"><i class="fas fa-tachometer-alt mr-3 text-green-600"></i> Dashboard Siswa</a>
                            <a href="{{ route('siswa.academic.schedule') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-calendar-days mr-3"></i> Jadwal & Presensi</a>
                            <a href="{{ route('siswa.report-card') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-file-lines mr-3"></i> Rapor Saya</a>
                            <a href="{{ route('berita.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-newspaper mr-3"></i> Baca Berita</a>
                            <a href="{{ route('profil.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-building mr-3"></i> Profil Sekolah</a>
                        @elseif(auth()->user()->role === 'staff')
                            <a href="{{ route('staff.dashboard') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-tachometer-alt mr-3"></i> Dashboard Staf</a>
                            <a href="{{ route('staff.ppdb.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-user-graduate mr-3"></i> Verifikasi PPDB</a>
                            <a href="{{ route('staff.siswa.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-users mr-3"></i> Data Siswa</a>
                            <a href="{{ route('staff.academic.schedules') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-calendar-days mr-3"></i> Jadwal & Presensi</a>
                            <a href="{{ route('academic.grades') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-pen-to-square mr-3"></i> Input Nilai</a>
                            <a href="{{ route('staff.berita.create') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-bullhorn mr-3"></i> Buat Pengumuman</a>
                            <a href="{{ route('staff.struktur-organisasi.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-sitemap mr-3"></i> Struktur Organisasi</a>
                            <a href="{{ route('profil.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-building mr-3"></i> Profil Sekolah</a>
                            <a href="{{ route('berita.index') }}" class="sidebar-item block px-4 py-3 rounded-lg text-gray-700"><i class="fas fa-newspaper mr-3"></i> Berita</a>
                        @endif
                    </nav>
                </div>
            </aside>
        @endauth

        <!-- Main Content -->
        @if(session('success'))
            <main class="fixed top-20 right-6 z-[60] max-w-sm">
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="rounded-lg bg-green-600 text-white px-5 py-3 shadow-lg">
                    <i class="fas fa-circle-check mr-2"></i>{{ session('success') }}
                </div>
            </main>
        @endif
        <main class="flex-1 p-6 md:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            &copy; {{ now()->year }} SMAN Nusantara. Dibangun untuk UTS Pemrograman Web II.
        </div>
    </footer>

    <button id="backToTop" type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="fixed bottom-5 right-5 z-40 hidden h-11 w-11 rounded-full bg-blue-600 text-white shadow-lg hover:bg-blue-700" aria-label="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>
    <script>
        window.addEventListener('scroll', () => {
            document.getElementById('backToTop')?.classList.toggle('hidden', window.scrollY < 400);
        });
    </script>
</body>
</html>