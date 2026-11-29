@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold">Jadwal Mengajar</h1>
    <p class="mb-6 text-sm text-gray-600">Pilih jadwal untuk mengisi presensi kelas.</p>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-sm text-gray-600"><tr><th class="px-5 py-3">Hari / Waktu</th><th class="px-5 py-3">Kelas</th><th class="px-5 py-3">Mata Pelajaran</th><th class="px-5 py-3">Ruang</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $schedule)
                        <tr><td class="px-5 py-4">{{ $weekdays[$schedule->weekday] }} · {{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</td><td class="px-5 py-4">{{ $schedule->classroom->name }}</td><td class="px-5 py-4 font-medium">{{ $schedule->subject }}</td><td class="px-5 py-4">{{ $schedule->room ?? '—' }}</td><td class="px-5 py-4"><a href="{{ route('academic.attendance', ['schedule' => $schedule, 'date' => now()->toDateString()]) }}" class="text-blue-600 hover:underline">Isi presensi</a></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada jadwal yang ditugaskan kepada Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
