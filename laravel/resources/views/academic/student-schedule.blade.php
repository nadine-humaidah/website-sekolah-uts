@extends('layouts.app')

@section('title', 'Jadwal dan Presensi Saya')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <header class="overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 to-indigo-600 p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-100">Jadwal belajar mingguan</p>
                <h1 class="mt-1 text-2xl font-bold sm:text-3xl">Jadwal Pelajaran</h1>
                <p class="mt-2 text-sm text-blue-100">Kelas: {{ $classroom->name ?? 'Belum ditempatkan di kelas' }}</p>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-2xl">
                <i class="fas fa-calendar-days"></i>
            </div>
        </div>
    </header>
    <section>
        <h2 class="mb-3 text-lg font-bold text-gray-800">Rekap Presensi</h2>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $status => $label)
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $attendance[$status] ?? 0 }} <span class="text-sm font-normal text-gray-500">kali</span></div>
            </div>
        @endforeach
        </div>
    </section>
    @if($schedules->isNotEmpty())
        @php($schedulesByDay = $schedules->groupBy('weekday'))
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-bold text-gray-800">Jadwal Mingguan</h2>
                <p class="mt-1 text-sm text-gray-500">Mata pelajaran diurutkan berdasarkan jam mulai.</p>
            </div>
            <div class="grid items-start gap-4 sm:grid-cols-2 xl:grid-cols-5">
                @foreach($weekdays as $day => $label)
                    @php($daySchedules = $schedulesByDay->get($day, collect()))
                    @if($daySchedules->isNotEmpty())
                        <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50 px-5 py-4">
                                <h3 class="font-bold text-gray-900">{{ $label }}</h3>
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ $daySchedules->count() }} pelajaran</span>
                            </div>
                            <div class="space-y-3 p-4">
                                @foreach($daySchedules as $schedule)
                                    <div class="rounded-xl border border-gray-100 p-4">
                                        <div class="flex items-start gap-3">
                                            <div class="shrink-0 rounded-lg bg-blue-50 px-3 py-2 text-center text-sm font-bold text-blue-700">
                                                {{ substr($schedule->starts_at, 0, 5) }}
                                                <span class="block text-xs font-medium text-blue-500">{{ substr($schedule->ends_at, 0, 5) }}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="font-semibold text-gray-900">{{ $schedule->subject }}</h4>
                                                <p class="mt-1 text-sm text-gray-500"><i class="fas fa-user-tie mr-1.5 w-4 text-center"></i>{{ $schedule->teacher->name ?? 'Guru belum ditentukan' }}</p>
                                                <p class="mt-1 text-sm text-gray-500"><i class="fas fa-location-dot mr-1.5 w-4 text-center"></i>{{ $schedule->room ?? 'Ruang belum ditentukan' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        </section>
    @else
        <section class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-xl text-blue-600"><i class="fas fa-calendar-xmark"></i></div>
            <h2 class="mt-4 font-bold text-gray-900">{{ $classroom ? 'Jadwal belum tersedia' : 'Kelas belum ditentukan' }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ $classroom ? 'Jadwal pelajaran untuk kelas ini belum dibuat.' : 'Silakan hubungi sekolah untuk penempatan kelas.' }}</p>
        </section>
    @endif
    <a href="{{ route('siswa.report-card') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">
        <i class="fas fa-file-lines"></i> Lihat rapor nilai
    </a>
</div>
@endsection
