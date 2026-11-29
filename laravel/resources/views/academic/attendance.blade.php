@extends('layouts.app')

@section('title', 'Presensi Siswa')

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mb-6">
        <a href="{{ route('staff.academic.schedules') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke jadwal</a>
        <h1 class="mt-2 text-2xl font-bold">Presensi {{ $schedule->subject }} — {{ $schedule->classroom->name }}</h1>
        <p class="mt-1 text-sm text-gray-600">{{ $schedule->teacher->name ?? 'Guru belum ditentukan' }}</p>
    </div>
    <form method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm">
        <label class="text-sm font-medium">Tanggal
            <input type="date" name="date" value="{{ $date }}" class="mt-1 block rounded-lg border-gray-300">
        </label>
        <button class="rounded-lg bg-gray-800 px-4 py-2 text-white">Tampilkan</button>
    </form>
    <form action="{{ route('academic.attendance.save', $schedule) }}" method="POST" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @csrf @method('PUT')
        <input type="hidden" name="date" value="{{ $date }}">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-sm text-gray-600"><tr><th class="px-5 py-3">Nama siswa</th><th class="px-5 py-3">NISN</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Catatan</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($students as $student)
                        @php($record = $records->get($student->id))
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $student->name }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $student->nisn ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <select name="attendance[{{ $student->id }}][status]" required class="rounded-lg border-gray-300">
                                    @foreach(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $value => $label)
                                        <option value="{{ $value }}" @selected(($record->status ?? 'hadir') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-5 py-4"><input name="attendance[{{ $student->id }}][note]" maxlength="255" value="{{ $record->note ?? '' }}" class="w-full rounded-lg border-gray-300" placeholder="Opsional"></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-gray-500">Belum ada siswa yang ditempatkan di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->isNotEmpty())
            <div class="flex justify-end border-t p-4"><button class="rounded-lg bg-blue-600 px-5 py-2 font-medium text-white">Simpan Presensi</button></div>
        @endif
    </form>
</div>
@endsection
