@extends('layouts.app')

@section('title', 'Rapor Saya')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapor Akademik</h1>
            <p class="mt-1 text-sm text-gray-600">Laporan hasil belajar {{ $student->name }}</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">
            <i class="fas fa-print"></i> Cetak Rapor
        </button>
    </div>

    <div class="space-y-6 print:space-y-0">
        @forelse($grades as $term => $items)
            @php([$academicYear, $semester] = explode('|', $term))
            <section class="report-sheet rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <header class="flex items-center justify-center gap-4 border-b-2 border-gray-900 pb-4 text-center">
                    <img src="{{ asset('images/logo-sman-nusantara.png') }}" alt="Logo SMAN Nusantara" class="h-16 w-16 shrink-0 object-contain sm:h-20 sm:w-20">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-gray-700">Laporan Hasil Belajar Peserta Didik</p>
                        <h2 class="mt-1 text-2xl font-extrabold uppercase tracking-wide text-gray-900 sm:text-3xl">SMAN Nusantara</h2>
                        <p class="mt-1 text-sm text-gray-600">Unggul, Berkarakter, Berprestasi</p>
                    </div>
                </header>

                <div class="py-5 text-center">
                    <h3 class="text-lg font-bold uppercase tracking-wide text-gray-900">Rapor Akademik</h3>
                    <p class="mt-1 text-sm text-gray-600">Tahun Ajaran {{ $academicYear }} <span class="mx-1">|</span> Semester {{ $semester }}</p>
                </div>

                <section class="mb-6 rounded-lg border border-gray-300 p-4">
                    <h4 class="mb-3 text-sm font-bold uppercase tracking-wide text-gray-700">Identitas Peserta Didik</h4>
                    <dl class="grid grid-cols-1 gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                        <div class="flex gap-2"><dt class="w-24 shrink-0 text-gray-600">Nama</dt><dd class="font-semibold text-gray-900">: {{ $student->name }}</dd></div>
                        <div class="flex gap-2"><dt class="w-24 shrink-0 text-gray-600">NISN</dt><dd class="font-semibold text-gray-900">: {{ $student->nisn ?? '—' }}</dd></div>
                        <div class="flex gap-2"><dt class="w-24 shrink-0 text-gray-600">Kelas</dt><dd class="font-semibold text-gray-900">: {{ $student->classroom->name ?? 'Belum ditentukan' }}</dd></div>
                        <div class="flex gap-2"><dt class="w-24 shrink-0 text-gray-600">Semester</dt><dd class="font-semibold text-gray-900">: {{ $semester }}</dd></div>
                    </dl>
                </section>

                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-800">
                            <th class="w-12 border border-gray-400 px-3 py-2 text-center">No.</th>
                            <th class="border border-gray-400 px-3 py-2">Mata Pelajaran</th>
                            <th class="w-28 border border-gray-400 px-3 py-2 text-center">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $grade)
                            <tr>
                                <td class="border border-gray-400 px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border border-gray-400 px-3 py-2">{{ $grade->subject }}</td>
                                <td class="border border-gray-400 px-3 py-2 text-center font-semibold">{{ number_format($grade->score, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <th colspan="2" class="border border-gray-400 px-3 py-2 text-right">Rata-rata</th>
                            <td class="border border-gray-400 px-3 py-2 text-center font-bold">{{ number_format($items->avg('score'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <section class="mt-5">
                    <h4 class="mb-3 text-sm font-bold uppercase tracking-wide text-gray-700">Catatan</h4>
                    <div class="h-16 rounded border border-gray-300"></div>
                </section>

                <div class="mt-8 grid grid-cols-2 gap-6 text-center text-sm sm:grid-cols-3">
                    <div>
                        <p>Orang Tua/Wali</p>
                        <div class="h-16"></div>
                        <p class="font-semibold">(....................................)</p>
                    </div>
                    <div>
                        <p>Wali Kelas</p>
                        <div class="h-16"></div>
                        <p class="font-semibold">(....................................)</p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <p>Kepala Sekolah</p>
                        <div class="h-16"></div>
                        <p class="font-semibold">(....................................)</p>
                    </div>
                </div>
                <p class="mt-6 text-center text-xs text-gray-500">SMAN Nusantara · Unggul, Berkarakter, Berprestasi</p>
            </section>
        @empty
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-gray-600 print:hidden">Nilai rapor belum tersedia.</div>
        @endforelse
    </div>
</div>
<style>
    @page { size: A4 portrait; margin: 14mm; }
    @media print {
        body { background: white !important; }
        aside, nav, footer, #backToTop, .print\:hidden { display: none !important; }
        main { padding: 0 !important; }
        .report-sheet {
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0 !important;
            break-after: page;
        }
        .report-sheet:last-child { break-after: auto; }
    }
</style>
@endsection
