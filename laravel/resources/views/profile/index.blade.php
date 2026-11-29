@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <section class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 px-6 py-10 text-white text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 text-2xl"><i class="fas fa-school"></i></div>
        <h1 class="text-3xl font-bold">Profil SMAN Nusantara</h1>
        <p class="mx-auto mt-3 max-w-2xl text-blue-100">Sekolah unggul yang berkomitmen pada pembelajaran berkualitas, karakter kuat, dan inovasi teknologi.</p>
    </section>

    <div class="mb-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-center"><div class="text-2xl font-bold text-blue-700">2000</div><div class="text-xs text-gray-600">Tahun Berdiri</div></div>
        <div class="rounded-xl border border-green-100 bg-green-50 p-4 text-center"><div class="text-2xl font-bold text-green-700">A</div><div class="text-xs text-gray-600">Akreditasi</div></div>
        <div class="rounded-xl border border-purple-100 bg-purple-50 p-4 text-center"><div class="text-2xl font-bold text-purple-700">45+</div><div class="text-xs text-gray-600">Guru & Staf</div></div>
        <div class="rounded-xl border border-orange-100 bg-orange-50 p-4 text-center"><div class="text-2xl font-bold text-orange-700">850+</div><div class="text-xs text-gray-600">Siswa Aktif</div></div>
    </div>

    <div class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <section class="rounded-xl border border-blue-100 bg-white p-6 text-center shadow">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-700"><i class="fas fa-bullseye"></i></div>
                <h2 class="mb-3 text-lg font-bold text-blue-900">Visi</h2>
                <p class="text-gray-600">"Menjadi lembaga pendidikan unggulan yang menghasilkan lulusan kompeten, berakhlak mulia, dan melek teknologi."</p>
            </section>
            <section class="rounded-xl border border-green-100 bg-white p-6 text-center shadow">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-700"><i class="fas fa-list-check"></i></div>
                <h2 class="mb-3 text-lg font-bold text-green-900">Misi</h2>
                <ul class="space-y-2 text-gray-600">
                    <li>Menyelenggarakan pembelajaran berbasis teknologi informasi.</li>
                    <li>Membentuk karakter siswa yang disiplin dan berintegritas.</li>
                    <li>Meningkatkan prestasi akademik dan non-akademik.</li>
                </ul>
            </section>
        </div>

        <!-- Sejarah Singkat -->
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg font-bold text-blue-900 mb-4 flex items-center justify-center gap-2">
                <i class="fas fa-history"></i> Sejarah Singkat
            </h2>
            <p class="text-gray-600 text-center">SMAN Nusantara berdiri pada tahun 2000 dengan visi untuk memberikan pendidikan berkualitas kepada generasi muda di wilayah Nusantara. Seiring waktu, sekolah ini tumbuh menjadi salah satu sekolah favorit dengan akreditasi A.</p>
        </div>

        <!-- Struktur Organisasi -->
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <div class="mb-6 flex flex-col gap-3 text-center sm:flex-row sm:items-center sm:justify-between sm:text-left">
                <div>
                    <h2 class="text-lg font-bold text-blue-900"><i class="fas fa-sitemap mr-2"></i>Struktur Organisasi</h2>
                    <p class="mt-1 text-sm text-gray-500">Pimpinan, tenaga pendidik, dan staf SMAN Nusantara.</p>
                </div>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.struktur-organisasi.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            <i class="fas fa-pen"></i> Kelola Struktur
                        </a>
                    @endif
                @endauth
            </div>
            @if($strukturOrganisasi->isNotEmpty())
                <div class="overflow-x-auto rounded-xl border border-blue-100 bg-slate-50">
                    <div class="organization-chart">
                        <div class="mb-5 text-center">
                            <p class="text-xs font-bold tracking-[0.3em] text-blue-900">STRUKTUR ORGANISASI</p>
                            <h3 class="mt-1 text-2xl font-extrabold tracking-wide text-amber-600">SMAN NUSANTARA</h3>
                            <div class="mx-auto mt-3 h-1 w-40 rounded-full bg-gradient-to-r from-blue-900 via-amber-500 to-blue-900"></div>
                        </div>
                        @foreach($strukturOrganisasi->groupBy('tingkat') as $tingkat => $items)
                            <div class="organization-chart-level {{ (int) $tingkat === 1 ? 'is-root' : '' }}" aria-label="Tingkat {{ $tingkat }}">
                                @foreach($items as $item)
                                    <article class="organization-chart-node {{ (int) $tingkat === 1 ? 'is-root' : '' }}">
                                        <div class="organization-chart-role">
                                            <span class="organization-chart-avatar"><i class="fas fa-user-tie"></i></span>
                                            <h4>{{ $item->jabatan }}</h4>
                                        </div>
                                        <div class="organization-chart-name">{{ $item->nama }}</div>
                                    </article>
                                @endforeach
                            </div>
                        @endforeach
                        <p class="mt-8 text-center text-xs font-medium tracking-wide text-blue-900">SMAN Nusantara &middot; Unggul, Berkarakter, dan Berprestasi</p>
                    </div>
                </div>
            @else
                <p class="rounded-lg bg-gray-50 p-5 text-center text-sm text-gray-500">Data struktur organisasi belum tersedia.</p>
            @endif
        </div>

        <!-- Kontak & Lokasi -->
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg font-bold text-blue-900 mb-4 flex items-center justify-center gap-2">
                <i class="fas fa-contact-card"></i> Kontak & Lokasi
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-center gap-3">
                    <div class="bg-gray-100 text-gray-600 p-2 rounded">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Alamat</div>
                        <div class="text-gray-600 text-sm">Jl. Pendidikan No. 123, Kota Nusantara</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-gray-100 text-gray-600 p-2 rounded">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Email</div>
                        <div class="text-gray-600 text-sm">info@sekolah.sch.id</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-gray-100 text-gray-600 p-2 rounded">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Telepon</div>
                        <div class="text-gray-600 text-sm">(022) 1234567</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection