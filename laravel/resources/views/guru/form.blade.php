@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">{{ $title }}</h1>
    <form action="{{ $action }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
        @csrf
        @if($guru) @method('PUT') @endif
        <div><label class="block mb-1">Nama</label><input type="text" name="name" value="{{ old('name', optional($guru)->name) }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block mb-1">Email</label><input type="email" name="email" value="{{ old('email', optional($guru)->email) }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block mb-1">NIP</label><input type="text" name="nip" value="{{ old('nip', optional($guru)->nip) }}" maxlength="30" class="w-full border rounded px-3 py-2"></div>
        <div><label class="block mb-1">Password {{ $guru ? '(kosongkan jika tidak diubah)' : '' }}</label><input type="password" name="password" class="w-full border rounded px-3 py-2" {{ $guru ? '' : 'required' }}></div>
        @if($errors->any())
            <ul class="list-inside list-disc text-sm text-red-600" role="alert">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <div class="flex justify-end gap-3"><a href="{{ route('admin.guru.index') }}" class="px-4 py-2 border rounded">Batal</a><button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button></div>
    </form>
</div>
@endsection
