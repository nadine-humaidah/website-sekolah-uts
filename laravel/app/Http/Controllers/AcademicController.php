<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ClassSchedule;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AcademicController extends Controller
{
    private const WEEKDAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function schedules()
    {
        $schedules = ClassSchedule::with(['classroom', 'teacher'])
            ->orderBy('weekday')
            ->orderBy('starts_at')
            ->paginate(20);
        $classrooms = Classroom::orderBy('name')->get();
        $teachers = User::where('role', 'guru')->orderBy('name')->get();

        return view('academic.schedules', compact('schedules', 'classrooms', 'teachers'))
            ->with('weekdays', self::WEEKDAYS);
    }

    public function teacherSchedules()
    {
        $schedules = ClassSchedule::with('classroom')
            ->where('teacher_id', auth()->id())
            ->orderBy('weekday')
            ->orderBy('starts_at')
            ->get();

        return view('academic.teacher-schedules', compact('schedules'))
            ->with('weekdays', self::WEEKDAYS);
    }

    public function storeClassroom(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:classrooms,name'],
        ]);
        Classroom::create($data);

        return redirect()->route('staff.academic.schedules')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function storeSchedule(Request $request)
    {
        $data = $this->validatedSchedule($request);
        $this->ensureScheduleAvailable($data);
        ClassSchedule::create($data);

        return redirect()->route('staff.academic.schedules')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function updateSchedule(Request $request, ClassSchedule $schedule)
    {
        $data = $this->validatedSchedule($request);
        $this->ensureScheduleAvailable($data, $schedule);
        $schedule->update($data);

        return redirect()->route('staff.academic.schedules')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroySchedule(ClassSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('staff.academic.schedules')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function attendance(ClassSchedule $schedule, Request $request)
    {
        $this->authorizeSchedule($schedule);
        $date = $request->validate(['date' => ['nullable', 'date']])['date'] ?? now()->toDateString();
        $students = User::where('role', 'siswa')
            ->where('classroom_id', $schedule->classroom_id)
            ->with(['classroom'])
            ->orderBy('name')
            ->get();
        $records = AttendanceRecord::where('class_schedule_id', $schedule->id)
            ->whereDate('attendance_date', $date)
            ->get()
            ->keyBy('student_id');

        return view('academic.attendance', compact('schedule', 'students', 'records', 'date'));
    }

    public function saveAttendance(Request $request, ClassSchedule $schedule)
    {
        $this->authorizeSchedule($schedule);
        $data = $request->validate([
            'date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', Rule::in(['hadir', 'sakit', 'izin', 'alpa'])],
            'attendance.*.note' => ['nullable', 'string', 'max:255'],
        ]);
        $studentIds = User::where('role', 'siswa')
            ->where('classroom_id', $schedule->classroom_id)
            ->pluck('id')
            ->all();
        $submittedStudentIds = array_map('intval', array_keys($data['attendance']));
        if (array_diff($studentIds, $submittedStudentIds) || array_diff($submittedStudentIds, $studentIds)) {
            throw ValidationException::withMessages([
                'attendance' => 'Daftar presensi tidak sesuai dengan siswa aktif di kelas ini. Muat ulang halaman dan coba lagi.',
            ]);
        }

        DB::transaction(function () use ($data, $schedule, $studentIds) {
            foreach ($studentIds as $studentId) {
                $entry = $data['attendance'][$studentId];
                AttendanceRecord::updateOrCreate(
                    [
                        'class_schedule_id' => $schedule->id,
                        'student_id' => $studentId,
                        'attendance_date' => $data['date'],
                    ],
                    [
                        'recorded_by' => auth()->id(),
                        'status' => $entry['status'],
                        'note' => $entry['note'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('academic.attendance', ['schedule' => $schedule, 'date' => $data['date']])
            ->with('success', 'Presensi berhasil disimpan.');
    }

    public function grades()
    {
        $studentQuery = User::where('role', 'siswa')->with('classroom');
        $gradeQuery = Grade::with('student.classroom');
        $classroomQuery = Classroom::query();
        if (auth()->user()->role === 'guru') {
            $assignments = ClassSchedule::where('teacher_id', auth()->id())
                ->get(['classroom_id', 'subject']);
            $classroomIds = $assignments->pluck('classroom_id')->unique();
            $studentQuery->whereIn('classroom_id', $classroomIds);
            $classroomQuery->whereIn('id', $classroomIds);
            if ($assignments->isEmpty()) {
                $gradeQuery->whereRaw('1 = 0');
            } else {
                $gradeQuery->where(function ($query) use ($assignments) {
                    foreach ($assignments as $assignment) {
                        $query->orWhere(function ($assignmentQuery) use ($assignment) {
                            $assignmentQuery->where('subject', $assignment->subject)
                                ->whereHas('student', fn ($studentQuery) => $studentQuery
                                    ->where('classroom_id', $assignment->classroom_id));
                        });
                    }
                });
            }
        }
        $students = $studentQuery->orderBy('name')->get();
        $classrooms = $classroomQuery->orderBy('name')->get();
        $grades = $gradeQuery->latest()->paginate(20);

        return view('academic.grades', compact('students', 'classrooms', 'grades'));
    }

    public function storeGrade(Request $request)
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'student_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) use ($request) {
                    $query->where('role', 'siswa');
                    $query->where('classroom_id', $request->input('classroom_id'));
                    if (auth()->user()->role === 'guru') {
                        $query->whereIn('classroom_id', ClassSchedule::where('teacher_id', auth()->id())->select('classroom_id'));
                    }
                }),
            ],
            'subject' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'score' => ['required', 'numeric', 'between:0,100'],
        ]);
        $data['teacher_id'] = auth()->id();
        if (auth()->user()->role === 'guru' && !ClassSchedule::where('teacher_id', auth()->id())
            ->where('classroom_id', $data['classroom_id'])
            ->where('subject', $data['subject'])
            ->exists()) {
            abort(403, 'Anda hanya dapat menginput nilai untuk mata pelajaran dan kelas yang ditugaskan.');
        }

        Grade::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'subject' => $data['subject'],
                'semester' => $data['semester'],
                'academic_year' => $data['academic_year'],
            ],
            ['teacher_id' => $data['teacher_id'], 'score' => $data['score']]
        );

        return redirect()->route('academic.grades')->with('success', 'Nilai berhasil disimpan.');
    }

    public function reportCard()
    {
        $student = auth()->user()->loadMissing('classroom');
        $grades = Grade::where('student_id', $student->id)
            ->orderByDesc('academic_year')
            ->orderBy('semester')
            ->orderBy('subject')
            ->get()
            ->groupBy(fn (Grade $grade) => $grade->academic_year.'|'.$grade->semester);

        return view('academic.report-card', compact('student', 'grades'));
    }

    public function studentSchedule()
    {
        $classroom = auth()->user()->classroom;
        $schedules = $classroom
            ? $classroom->schedules()->with('teacher')->orderBy('weekday')->orderBy('starts_at')->get()
            : collect();
        $attendance = AttendanceRecord::where('student_id', auth()->id())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('academic.student-schedule', compact('classroom', 'schedules', 'attendance'))
            ->with('weekdays', self::WEEKDAYS);
    }

    private function authorizeSchedule(ClassSchedule $schedule): void
    {
        if (auth()->user()->role === 'guru' && $schedule->teacher_id !== auth()->id()) {
            abort(403, 'Jadwal ini bukan tanggung jawab Anda.');
        }
    }

    private function validatedSchedule(Request $request): array
    {
        return $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'guru')],
            'subject' => ['required', 'string', 'max:100'],
            'weekday' => ['required', 'integer', 'between:1,7'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function ensureScheduleAvailable(array $data, ?ClassSchedule $schedule = null): void
    {
        $overlap = ClassSchedule::where('weekday', $data['weekday'])
            ->where(function ($query) use ($data) {
                $query->where('classroom_id', $data['classroom_id']);
                if (!empty($data['teacher_id'])) {
                    $query->orWhere('teacher_id', $data['teacher_id']);
                }
            })
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at']);

        if ($schedule) {
            $overlap->whereKeyNot($schedule->id);
        }

        if ($overlap->exists()) {
            throw ValidationException::withMessages([
                'starts_at' => 'Jadwal bentrok dengan jadwal lain untuk kelas atau guru tersebut.',
            ]);
        }
    }
}
