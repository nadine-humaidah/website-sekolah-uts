@extends('layouts.app')

@section('title', 'Rapor Saya')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between print:hidden">
        <div><h1 class="text-2xl font-bold">Rapor Nilai</h1><p class="mt-1 text-sm text-gray-600">{{ auth()->user()->name }} @if(auth()->user()->classroom) · {{ auth()->user()->classroom->name }} @endif</p></div>
        <button type="button" onclick="window.print()" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white"><i class="fas fa-print mr-2"></i>Cetak Rapor</button>
    </div>
    <div class="space-y-6">
        @forelse($grades as $term => $items)
            @php([$academicYear, $semester] = explode('|', $term))
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm print:break-inside-avoid print:shadow-none">
                <div class="mb-4 border-b pb-3 text-center">
                    <h2 class="text-xl font-bold">Laporan Hasil Belajar</h2>
                    <p class="text-sm text-gray-600">Tahun Ajaran {{ $academicYear }} · Semester {{ $semester }}</p>
                    <p class="mt-1 text-sm">Nama: {{ auth()->user()->name }} · Kelas: {{ auth()->user()->classroom->name ?? 'Belum ditentukan' }}</p>
                </div>
                <table class="w-full text-left">
                    <thead><tr class="border-b text-sm text-gray-600"><th class="py-2">Mata Pelajaran</th><th class="py-2 text-right">Nilai</th></tr></thead>
                    <tbody>@foreach($items as $grade)<tr class="border-b border-gray-100"><td class="py-3">{{ $grade->subject }}</td><td class="py-3 text-right font-semibold">{{ number_format($grade->score, 2) }}</td></tr>@endforeach</tbody>
                    <tfoot><tr><th class="pt-3">Rata-rata</th><td class="pt-3 text-right font-bold">{{ number_format($items->avg('score'), 2) }}</td></tr></tfoot>
                </table>
            </section>
        @empty
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-gray-600">Nilai rapor belum tersedia.</div>
        @endforelse
    </div>
</div>
<style>@media print { body { background: white !important; } aside, nav, footer, #backToTop { display: none !important; } main { padding: 0 !important; } }</style>
@endsection
