@extends('layouts.app')

@section('title', $berita->judul)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <a href="{{ route('berita.index') }}" class="text-blue-600 hover:underline text-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Berita
    </a>

    @if($berita->gambar)
        <img src="{{ asset('storage/'.$berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full max-h-96 object-cover rounded-xl mt-6">
    @endif

    <h1 class="text-3xl font-bold text-gray-900 mt-6">{{ $berita->judul }}</h1>
    <p class="text-sm text-gray-500 mt-2">
        {{ optional($berita->user)->name }} - {{ $berita->tanggal ? \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') : $berita->created_at->format('d M Y') }}
    </p>
    <div class="prose max-w-none mt-8 text-gray-700 leading-8">{!! nl2br(e($berita->isi)) !!}</div>

    <div class="mt-10 flex flex-wrap items-center gap-3 border-y border-gray-200 py-4">
        <span class="text-sm font-semibold text-gray-700">Bagikan:</span>
        <button type="button" onclick="navigator.clipboard?.writeText(window.location.href); this.innerHTML='<i class=\'fas fa-check mr-1\'></i>Tersalin';" class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-link mr-1"></i> Salin tautan
        </button>
        <button type="button" onclick="window.print()" class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-print mr-1"></i> Cetak
        </button>
    </div>

    @if($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="mb-5 text-xl font-bold">Berita Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($related as $item)
                    <a href="{{ route('berita.show', $item) }}" class="school-card overflow-hidden">
                        <img src="{{ $item->gambar ? asset('storage/'.$item->gambar) : 'https://via.placeholder.com/400x220' }}" alt="{{ $item->judul }}" class="h-36 w-full object-cover">
                        <div class="p-4">
                            <div class="text-xs text-blue-600">{{ $item->created_at->format('d M Y') }}</div>
                            <h3 class="mt-1 line-clamp-2 font-bold">{{ $item->judul }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
