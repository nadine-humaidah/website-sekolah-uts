@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="mx-auto max-w-7xl space-y-8">
    <header>
        <h1 class="text-2xl font-bold text-gray-900">Jadwal Pelajaran</h1>
        <p class="mt-1 text-sm text-gray-600">Atur kelas, mata pelajaran, guru, dan waktu belajar.</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-3">
        <form action="{{ route('staff.academic.classrooms.store') }}" method="POST" class="school-card space-y-4 p-5">
            @csrf
            <h2 class="font-bold">Tambah Kelas</h2>
            <label class="block text-sm font-medium">Nama kelas
                <input name="name" required maxlength="100" class="mt-1 w-full rounded-lg border-gray-300" placeholder="Contoh: X IPA 1">
            </label>
            @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            <button class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white">Simpan Kelas</button>
        </form>

        <form action="{{ route('staff.academic.schedules.store') }}" method="POST" class="school-card space-y-4 p-5 lg:col-span-2">
            @csrf
            <h2 class="font-bold">Tambah Jadwal</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <label class="text-sm font-medium">Kelas
                    <select name="classroom_id" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">Pilih kelas</option>
                        @foreach($classrooms as $classroom)<option value="{{ $classroom->id }}">{{ $classroom->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium">Mata pelajaran
                    <input name="subject" required maxlength="100" class="mt-1 w-full rounded-lg border-gray-300">
                </label>
                <label class="text-sm font-medium">Guru
                    <select name="teacher_id" class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">Belum ditentukan</option>
                        @foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium">Hari
                    <select name="weekday" required class="mt-1 w-full rounded-lg border-gray-300">
                        @foreach($weekdays as $day => $label)<option value="{{ $day }}">{{ $label }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium">Mulai
                    <input type="time" name="starts_at" required class="mt-1 w-full rounded-lg border-gray-300">
                </label>
                <label class="text-sm font-medium">Selesai
                    <input type="time" name="ends_at" required class="mt-1 w-full rounded-lg border-gray-300">
                </label>
                <label class="text-sm font-medium sm:col-span-2 lg:col-span-3">Ruangan
                    <input name="room" maxlength="100" class="mt-1 w-full rounded-lg border-gray-300">
                </label>
            </div>
            @if($errors->any())<div class="text-sm text-red-600">{{ $errors->first() }}</div>@endif
            <button class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white">Simpan Jadwal</button>
        </form>
    </div>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600"><tr><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Hari / Waktu</th><th class="px-4 py-3">Pelajaran</th><th class="px-4 py-3">Guru / Ruang</th><th class="px-4 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $schedule)
                        <tr>
                            <td class="px-4 py-4 font-medium">{{ $schedule->classroom->name }}</td>
                            <td class="px-4 py-4">{{ $weekdays[$schedule->weekday] }}<br>{{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</td>
                            <td class="px-4 py-4">{{ $schedule->subject }}</td>
                            <td class="px-4 py-4">{{ $schedule->teacher->name ?? 'Belum ditentukan' }}<br><span class="text-gray-500">{{ $schedule->room ?? 'Ruang belum ditentukan' }}</span></td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <a class="mr-3 text-blue-600 hover:underline" href="{{ route('academic.attendance', ['schedule' => $schedule, 'date' => now()->toDateString()]) }}">Presensi</a>
                                <form action="{{ route('staff.academic.schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                                <details class="mt-2">
                                    <summary class="cursor-pointer text-gray-600">Edit</summary>
                                    <form action="{{ route('staff.academic.schedules.update', $schedule) }}" method="POST" class="mt-3 grid gap-2 sm:grid-cols-2">
                                        @csrf @method('PUT')
                                        <select name="classroom_id" required class="rounded border-gray-300">@foreach($classrooms as $classroom)<option value="{{ $classroom->id }}" @selected($schedule->classroom_id === $classroom->id)>{{ $classroom->name }}</option>@endforeach</select>
                                        <input name="subject" required value="{{ $schedule->subject }}" class="rounded border-gray-300">
                                        <select name="teacher_id" class="rounded border-gray-300"><option value="">Belum ditentukan</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}" @selected($schedule->teacher_id === $teacher->id)>{{ $teacher->name }}</option>@endforeach</select>
                                        <select name="weekday" required class="rounded border-gray-300">@foreach($weekdays as $day => $label)<option value="{{ $day }}" @selected($schedule->weekday === $day)>{{ $label }}</option>@endforeach</select>
                                        <input type="time" name="starts_at" required value="{{ substr($schedule->starts_at, 0, 5) }}" class="rounded border-gray-300">
                                        <input type="time" name="ends_at" required value="{{ substr($schedule->ends_at, 0, 5) }}" class="rounded border-gray-300">
                                        <input name="room" value="{{ $schedule->room }}" class="rounded border-gray-300" placeholder="Ruangan">
                                        <button class="rounded bg-gray-800 px-3 py-2 text-white">Simpan perubahan</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">Belum ada jadwal pelajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $schedules->links() }}</div>
    </section>
</div>
@endsection
