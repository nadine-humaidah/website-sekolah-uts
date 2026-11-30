@extends('layouts.app')

@section('title', 'Input Nilai')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <header><h1 class="text-2xl font-bold">Input Nilai Siswa</h1><p class="mt-1 text-sm text-gray-600">Nilai disimpan per mata pelajaran, semester, dan tahun ajaran.</p></header>
    <form action="{{ route('academic.grades.store') }}" method="POST" class="school-card grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3" id="gradeForm">
        @csrf
        <label class="text-sm font-medium">Kelas
            <select name="classroom_id" id="classroomSelect" required class="mt-1 w-full rounded-lg border-gray-300">
                <option value="">Pilih kelas</option>
                @foreach($classrooms as $classroom)
                    <option value="{{ $classroom->id }}" @selected(old('classroom_id') == $classroom->id)>{{ $classroom->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-medium">Siswa
            <select name="student_id" id="studentSelect" required class="mt-1 w-full rounded-lg border-gray-300">
                <option value="">Pilih siswa</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" data-classroom-id="{{ $student->classroom_id }}" @selected(old('student_id') == $student->id)>{{ $student->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-medium">Mata pelajaran<input name="subject" value="{{ old('subject') }}" required maxlength="100" class="mt-1 w-full rounded-lg border-gray-300"></label>
        <label class="text-sm font-medium">Semester<select name="semester" required class="mt-1 w-full rounded-lg border-gray-300"><option value="1">Semester 1</option><option value="2">Semester 2</option></select></label>
        <label class="text-sm font-medium">Tahun ajaran<input name="academic_year" value="{{ old('academic_year', now()->year.'-'.(now()->year + 1)) }}" pattern="\d{4}-\d{4}" placeholder="2026-2027" required class="mt-1 w-full rounded-lg border-gray-300"></label>
        <label class="text-sm font-medium">Nilai (0–100)<input type="number" name="score" value="{{ old('score') }}" min="0" max="100" step="0.01" required class="mt-1 w-full rounded-lg border-gray-300"></label>
        <div class="flex items-end"><button class="rounded-lg bg-blue-600 px-5 py-2 font-medium text-white">Simpan Nilai</button></div>
        @if($errors->any())<p class="text-sm text-red-600 sm:col-span-2 lg:col-span-3">{{ $errors->first() }}</p>@endif
    </form>
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600"><tr><th class="px-5 py-3">Siswa</th><th class="px-5 py-3">Kelas</th><th class="px-5 py-3">Mata pelajaran</th><th class="px-5 py-3">Tahun / Semester</th><th class="px-5 py-3">Nilai</th></tr></thead>
                <tbody class="divide-y divide-gray-100">@forelse($grades as $grade)<tr><td class="px-5 py-4">{{ $grade->student->name }}</td><td class="px-5 py-4">{{ $grade->student->classroom->name ?? '—' }}</td><td class="px-5 py-4">{{ $grade->subject }}</td><td class="px-5 py-4">{{ $grade->academic_year }} / {{ $grade->semester }}</td><td class="px-5 py-4 font-semibold">{{ number_format($grade->score, 2) }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada nilai.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="p-4">{{ $grades->links() }}</div>
    </section>
</div>
<script>
    const classroomSelect = document.getElementById('classroomSelect');
    const studentSelect = document.getElementById('studentSelect');

    function filterStudentsByClassroom() {
        const classroomId = classroomSelect.value;
        const selectedOption = studentSelect.options[studentSelect.selectedIndex];

        Array.from(studentSelect.options).forEach((option) => {
            if (option.value) {
                option.hidden = !classroomId || option.dataset.classroomId !== classroomId;
            }
        });

        if (selectedOption.value && selectedOption.dataset.classroomId !== classroomId) {
            studentSelect.value = '';
        }
    }

    classroomSelect.addEventListener('change', filterStudentsByClassroom);
    filterStudentsByClassroom();
</script>
@endsection
