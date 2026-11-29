@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="mx-auto max-w-xl">
    <h1 class="mb-6 text-2xl font-bold">{{ $title }}</h1>
    <form action="{{ $action }}" method="POST" class="space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        @if($staff)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="mb-1 block">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', optional($staff)->name) }}" class="w-full rounded border px-3 py-2" required>
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="mb-1 block">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', optional($staff)->email) }}" class="w-full rounded border px-3 py-2" required>
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-1 block">Password {{ $staff ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input id="password" type="password" name="password" class="w-full rounded border px-3 py-2" {{ $staff ? '' : 'required' }}>
            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            <a href="{{ route('admin.staff.index') }}" class="rounded border px-4 py-2">Batal</a>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Simpan Akun Staf</button>
        </div>
    </form>
</div>
@endsection
