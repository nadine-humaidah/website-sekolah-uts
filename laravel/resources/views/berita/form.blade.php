@extends('layouts.app')

@section('title', $title ?? 'Form Berita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
        <a href="{{ route($indexRoute ?? 'admin.berita.index') }}" class="text-blue-600 hover:underline text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($berita) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', optional($berita)->judul) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan Singkat (Excerpt)</label>
                <textarea name="excerpt" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none transition">{{ old('excerpt', optional($berita)->excerpt ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Isi Berita <span class="text-red-500">*</span></label>
                <textarea name="isi" rows="10" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none transition">{{ old('isi', optional($berita)->isi ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Utama</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    @if(optional($berita)->gambar)
                        <img src="{{ asset('storage/'.$berita->gambar) }}" class="mt-2 w-32 h-24 rounded object-cover border border-gray-200">
                    @endif
                </div>
                <div class="flex items-end">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Publish</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', optional($berita)->tanggal ?? now()->toDateString()) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <div class="flex items-center gap-3">
                    <input type="radio" name="status" id="published" value="published" {{ (old('status', optional($berita)->status ?? 'published')) == 'published' ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                    <label for="published" class="text-sm text-gray-700">Published</label>
                    <input type="radio" name="status" id="draft" value="draft" {{ (old('status', optional($berita)->status ?? 'publish')) == 'draft' ? 'checked' : '' }} class="rounded text-yellow-600 focus:ring-yellow-500">
                    <label for="draft" class="text-sm text-gray-700">Draft</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route($indexRoute ?? 'admin.berita.index') }}" class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                    {{ $berita ? 'Update Berita' : 'Simpan Berita' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection