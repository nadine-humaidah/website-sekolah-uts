@extends('layouts.app')

@section('title', 'Jadwal dan Presensi Saya')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <header>
        <h1 class="text-2xl font-bold">Jadwal dan Presensi Saya</h1>
        <p class="mt-1 text-sm text-gray-600">Kelas: {{ $classroom->name ?? 'Belum ditempatkan di kelas' }}</p>
    </header>
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $status => $label)
            <div class="rounded-xl border border-gray-200 bg-white p-4"><div class="text-sm text-gray-500">{{ $label }}</div><div class="text-2xl font-bold">{{ $attendance[$status] ?? 0 }}</div></div>
        @endforeach
    </section>
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-sm text-gray-600"><tr><th class="px-5 py-3">Hari / Waktu</th><th class="px-5 py-3">Mata Pelajaran</th><th class="px-5 py-3">Guru</th><th class="px-5 py-3">Ruang</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $schedule)
                        <tr><td class="px-5 py-4">{{ $weekdays[$schedule->weekday] }} · {{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</td><td class="px-5 py-4 font-medium">{{ $schedule->subject }}</td><td class="px-5 py-4">{{ $schedule->teacher->name ?? '—' }}</td><td class="px-5 py-4">{{ $schedule->room ?? '—' }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-gray-500">Jadwal kelas belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <a href="{{ route('siswa.report-card') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 font-medium text-white">Lihat rapor nilai</a>
</div>
@endsection
