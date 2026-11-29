<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SMAN Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <!-- Navbar Publik -->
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
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                </div>
                <button @click="open = !open" class="md:hidden p-2 text-gray-600" aria-label="Menu"><i class="fas" :class="open ? 'fa-xmark' : 'fa-bars'"></i></button>
            </div>
            <div x-show="open" x-cloak class="md:hidden pb-4 space-y-2">
                <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Home</a>
                <a href="{{ route('profil.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Profil Sekolah</a>
                <a href="{{ route('berita.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Berita</a>
                <a href="{{ route('ppdb.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">PPDB</a>
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center">Login</a>
            </div>
        </div>
    </nav>

    <div class="bg-blue-50 border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-4 py-3 text-center text-blue-900">
            <div>
                <span class="inline-flex rounded-full bg-blue-600 px-3 py-1 text-xs font-bold text-white">PENGUMUMAN</span>
            </div>
            <p class="mt-1 text-xs sm:text-sm">Pendaftaran peserta didik baru akan dibuka pada periode mendatang. Informasi resmi akan diperbarui di halaman berita.</p>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="bg-blue-900 text-white py-20 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1541339907198-e08852caf2b2?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10 text-center">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
                    Mewujudkan Generasi <span class="text-blue-400">Unggul</span>, Berkarakter, dan Melek Teknologi
                </h1>
                <p class="text-lg md:text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
                    Sekolah yang mengedepankan pembelajaran modern dengan prasarana lengkap dan kurikulum yang relevan dengan kebutuhan abad 21.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('profil.index') }}" class="bg-blue-400 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-300 transition flex items-center justify-center gap-2">
                        <i class="fas fa-info-circle"></i> Profil Sekolah
                    </a>
                    <a href="{{ route('berita.index') }}" class="bg-white text-blue-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition flex items-center justify-center gap-2">
                        <i class="fas fa-newspaper"></i> Baca Berita Terbaru
                    </a>
                    <a href="{{ route('ppdb.index') }}" class="bg-amber-400 text-blue-950 px-8 py-3 rounded-lg font-semibold hover:bg-amber-300 transition flex items-center justify-center gap-2">
                        <i class="fas fa-user-plus"></i> Daftar PPDB
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Unggulan -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 text-center">
                <p class="text-sm font-bold uppercase tracking-widest text-blue-600">Pengembangan siswa</p>
                <h2 class="mt-2 text-3xl font-bold">Program Unggulan Sekolah</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="school-card p-6">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600"><i class="fas fa-laptop-code text-xl"></i></div>
                    <h3 class="text-lg font-bold">Kelas Digital</h3>
                    <p class="mt-2 text-sm leading-6 text-gray-600">Pembelajaran berbasis teknologi, literasi digital, dan pemanfaatan platform pendidikan modern.</p>
                </div>
                <div class="school-card p-6">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600"><i class="fas fa-hand-holding-heart text-xl"></i></div>
                    <h3 class="text-lg font-bold">Pembinaan Karakter</h3>
                    <p class="mt-2 text-sm leading-6 text-gray-600">Penguatan disiplin, kepemimpinan, gotong royong, dan nilai-nilai kehidupan berakhlak mulia.</p>
                </div>
                <div class="school-card p-6">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600"><i class="fas fa-trophy text-xl"></i></div>
                    <h3 class="text-lg font-bold">Prestasi Akademik</h3>
                    <p class="mt-2 text-sm leading-6 text-gray-600">Pendampingan intensif untuk olimpiade, lomba pengetahuan, seni, olahraga, dan kreativitas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-center mb-12">Sekilas Tentang Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">45+</div>
                    <div class="text-gray-700 font-medium">Guru & Staf</div>
                </div>
                <div class="bg-green-50 p-6 rounded-xl border border-green-100 text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">850+</div>
                    <div class="text-gray-700 font-medium">Siswa Aktif</div>
                </div>
                <div class="bg-purple-50 p-6 rounded-xl border border-purple-100 text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">A</div>
                    <div class="text-gray-700 font-medium">Akreditasi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section id="berita" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-bold">Berita & Pengumuman Terbaru</h2>
                <a href="{{ route('berita.index') }}" class="text-blue-600 font-semibold hover:underline">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($berita as $item)
                <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                    <img src="{{ $item->gambar ? asset('storage/'.$item->gambar) : 'https://via.placeholder.com/400x250' }}" alt="{{ $item->judul }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="text-xs text-blue-600 font-semibold mb-1">{{ $item->created_at->format('d M Y') }}</div>
                        <h3 class="text-lg font-bold mb-2 line-clamp-2">{{ $item->judul }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $item->excerpt ?: \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
                        <a href="{{ route('berita.show', $item) }}" class="text-blue-600 font-medium hover:underline flex items-center gap-1">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center gap-5 text-center">
                <div class="flex items-center justify-center gap-2">
                    <div class="bg-blue-600 text-white p-1 rounded">
                        <i class="fas fa-school"></i>
                    </div>
                    <span class="font-bold text-lg">SMAN Nusantara</span>
                </div>
                <div class="text-sm text-gray-600 space-y-1">
                    <div>Jl. Pendidikan No. 123, Kota Nusantara</div>
                    <div>Email: info@sekolah.sch.id</div>
                    <div>Telp: (022) 1234567</div>
                </div>
                <div class="text-sm text-gray-600">
                    &copy; {{ now()->year }} SMAN Nusantara. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

</body>
</html>