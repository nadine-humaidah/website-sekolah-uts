<?php

namespace Tests\Feature;

use App\Models\ClassSchedule;
use App\Models\Classroom;
use App\Models\Berita;
use App\Models\Grade;
use App\Models\PpdbPendaftaran;
use App\Models\StrukturOrganisasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffAcademicTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_dashboard_and_operational_permissions_are_available(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $student = User::factory()->create(['role' => 'siswa']);
        $structure = StrukturOrganisasi::create([
            'jabatan' => 'Wakil Kepala Sekolah',
            'nama' => 'Nama Lama',
            'tingkat' => 2,
            'urutan' => 1,
        ]);
        $this->actingAs($staff);

        $this->get(route('staff.dashboard'))
            ->assertOk()
            ->assertSee('Pendaftar Menunggu')
            ->assertSee('Total Siswa Aktif');
        $this->get(route('staff.ppdb.index'))->assertOk();
        $this->get(route('staff.siswa.edit', $student))->assertOk();
        $this->get(route('staff.struktur-organisasi.edit', $structure))->assertOk();
        $this->get(route('admin.staff.index'))->assertForbidden();

        $this->put(route('staff.siswa.update', $student), [
            'name' => 'Nama Diperbarui',
            'email' => $student->email,
            'nisn' => '0012345678',
            'classroom_id' => null,
        ])->assertRedirect(route('staff.siswa.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Nama Diperbarui',
            'nisn' => '0012345678',
        ]);

        $this->put(route('staff.struktur-organisasi.update', $structure), [
            'jabatan' => 'Wakil Kepala Sekolah',
            'nama' => 'Nama Baru',
            'tingkat' => 2,
            'urutan' => 1,
        ])->assertRedirect(route('staff.struktur-organisasi.index'));
        $this->assertDatabaseHas('struktur_organisasi', ['id' => $structure->id, 'nama' => 'Nama Baru']);
        $this->delete(route('admin.struktur-organisasi.destroy', $structure))->assertForbidden();
    }

    public function test_staff_can_update_ppdb_status_and_publish_announcements(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $application = PpdbPendaftaran::create([
            'nomor_pendaftaran' => 'PPDB-2026-001',
            'nama_lengkap' => 'Calon Siswa',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2010-01-01',
            'asal_sekolah' => 'SMP Negeri',
            'nama_orang_tua' => 'Orang Tua',
            'nomor_hp' => '08123456789',
            'alamat' => 'Bandung',
            'status' => 'menunggu',
        ]);

        $this->actingAs($staff)
            ->patch(route('staff.ppdb.status', $application), ['status' => 'diproses'])
            ->assertRedirect(route('staff.ppdb.index'));
        $this->assertDatabaseHas('ppdb_pendaftarans', ['id' => $application->id, 'status' => 'diproses']);

        $this->post(route('staff.berita.store'), [
            'judul' => 'Jadwal Daftar Ulang',
            'isi' => 'Daftar ulang dilaksanakan minggu depan.',
            'status' => 'published',
        ])->assertRedirect(route('staff.berita.index'));
        $this->assertDatabaseHas('beritas', [
            'judul' => 'Jadwal Daftar Ulang',
            'status' => 'published',
            'user_id' => $staff->id,
        ]);
    }

    public function test_staff_login_redirects_to_staff_dashboard(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'password' => 'password']);

        $this->post(route('login'), [
            'email' => $staff->email,
            'password' => 'password',
        ])->assertRedirect(route('staff.dashboard'));
    }

    public function test_staff_can_manage_class_schedule_attendance_and_report_grades(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $student = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($staff);

        $this->post(route('staff.academic.classrooms.store'), ['name' => 'X IPA 1'])
            ->assertRedirect(route('staff.academic.schedules'));
        $classroom = Classroom::where('name', 'X IPA 1')->firstOrFail();
        $student->update(['classroom_id' => $classroom->id]);

        $this->post(route('staff.academic.schedules.store'), [
            'classroom_id' => $classroom->id,
            'subject' => 'Matematika',
            'weekday' => 1,
            'starts_at' => '08:00',
            'ends_at' => '09:30',
            'room' => 'Ruang 1',
        ])->assertRedirect(route('staff.academic.schedules'));
        $schedule = ClassSchedule::firstOrFail();
        $this->get(route('staff.academic.schedules'))->assertOk()->assertSee('Matematika');
        $this->get(route('academic.attendance', ['schedule' => $schedule, 'date' => '2026-11-29']))
            ->assertOk()
            ->assertSee($student->name);
        $this->from(route('staff.academic.schedules'))->post(route('staff.academic.schedules.store'), [
            'classroom_id' => $classroom->id,
            'subject' => 'Bahasa Indonesia',
            'weekday' => 1,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
        ])->assertSessionHasErrors('starts_at');
        $this->assertDatabaseCount('class_schedules', 1);

        $this->put(route('academic.attendance.save', $schedule), [
            'date' => '2026-11-29',
            'attendance' => [$student->id => ['status' => 'hadir', 'note' => '']],
        ])->assertRedirect(route('academic.attendance', ['schedule' => $schedule, 'date' => '2026-11-29']));
        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $student->id,
            'class_schedule_id' => $schedule->id,
            'status' => 'hadir',
        ]);

        $this->get(route('academic.grades'))
            ->assertOk()
            ->assertSee('Pilih kelas')
            ->assertSee('X IPA 1');
        $this->post(route('academic.grades.store'), [
            'classroom_id' => $classroom->id,
            'student_id' => $student->id,
            'subject' => 'Matematika',
            'semester' => 1,
            'academic_year' => '2026-2027',
            'score' => 92.5,
        ])->assertRedirect(route('academic.grades'));

        $this->actingAs($student)
            ->get(route('siswa.academic.schedule'))
            ->assertOk()
            ->assertSee('Matematika')
            ->assertSee('Hadir');

        $this->actingAs($student)
            ->get(route('siswa.report-card'))
            ->assertOk()
            ->assertSee('SMAN Nusantara')
            ->assertSee('Laporan Hasil Belajar Peserta Didik')
            ->assertSee('Identitas Peserta Didik')
            ->assertSee('Matematika')
            ->assertSee('92.50');
    }

    public function test_teacher_can_only_take_attendance_for_assigned_schedule(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'XI IPA 1']);
        $schedule = ClassSchedule::create([
            'classroom_id' => $classroom->id,
            'teacher_id' => $otherTeacher->id,
            'subject' => 'Fisika',
            'weekday' => 2,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
        ]);

        $this->actingAs($teacher)
            ->get(route('academic.attendance', $schedule))
            ->assertForbidden();
    }

    public function test_student_sees_their_class_schedule_on_schedule_page_and_dashboard(): void
    {
        $studentClass = Classroom::create(['name' => 'X IPA 1']);
        $otherClass = Classroom::create(['name' => 'X IPA 2']);
        $student = User::factory()->create(['role' => 'siswa', 'classroom_id' => $studentClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        ClassSchedule::create([
            'classroom_id' => $studentClass->id,
            'teacher_id' => $teacher->id,
            'subject' => 'Matematika',
            'weekday' => 1,
            'starts_at' => '08:00',
            'ends_at' => '09:30',
            'room' => 'Ruang 1',
        ]);
        ClassSchedule::create([
            'classroom_id' => $otherClass->id,
            'subject' => 'Pelajaran kelas lain',
            'weekday' => 1,
            'starts_at' => '09:30',
            'ends_at' => '10:30',
        ]);

        $this->actingAs($student)
            ->get(route('siswa.academic.schedule'))
            ->assertOk()
            ->assertSee('Jadwal Mingguan')
            ->assertSee('Senin')
            ->assertSee('Matematika')
            ->assertSee('Ruang 1')
            ->assertDontSee('Pelajaran kelas lain');

        $this->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal Pelajaran')
            ->assertSee('Matematika')
            ->assertSee('Lihat jadwal lengkap')
            ->assertDontSee('Pelajaran kelas lain');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Matematika');
    }

    public function test_teacher_grade_list_and_input_are_limited_to_assigned_classes_and_subjects(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'X IPA 2']);
        $otherClassroom = Classroom::create(['name' => 'XI IPA 2']);
        $student = User::factory()->create(['role' => 'siswa', 'classroom_id' => $classroom->id]);
        $otherStudent = User::factory()->create(['role' => 'siswa', 'classroom_id' => $otherClassroom->id]);
        ClassSchedule::create([
            'classroom_id' => $classroom->id,
            'teacher_id' => $teacher->id,
            'subject' => 'Kimia',
            'weekday' => 3,
            'starts_at' => '10:00',
            'ends_at' => '11:00',
        ]);
        Grade::create([
            'student_id' => $otherStudent->id,
            'teacher_id' => $otherTeacher->id,
            'subject' => 'Fisika',
            'semester' => 1,
            'academic_year' => '2026-2027',
            'score' => 88,
        ]);

        $this->actingAs($teacher)
            ->get(route('academic.grades'))
            ->assertOk()
            ->assertDontSee($otherStudent->name)
            ->assertDontSee('88.00');

        $this->actingAs($teacher)
            ->post(route('academic.grades.store'), [
                'classroom_id' => $classroom->id,
                'student_id' => $student->id,
                'subject' => 'Fisika',
                'semester' => 1,
                'academic_year' => '2026-2027',
                'score' => 80,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('grades', ['student_id' => $student->id, 'subject' => 'Fisika']);
    }

    public function test_grade_input_requires_student_to_belong_to_selected_class(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $classroom = Classroom::create(['name' => 'X IPA 4']);
        $otherClassroom = Classroom::create(['name' => 'XI IPA 4']);
        $student = User::factory()->create(['role' => 'siswa', 'classroom_id' => $classroom->id]);

        $this->actingAs($staff)
            ->from(route('academic.grades'))
            ->post(route('academic.grades.store'), [
                'classroom_id' => $otherClassroom->id,
                'student_id' => $student->id,
                'subject' => 'Biologi',
                'semester' => 1,
                'academic_year' => '2026-2027',
                'score' => 77,
            ])
            ->assertSessionHasErrors('student_id');

        $this->assertDatabaseMissing('grades', ['student_id' => $student->id]);
    }

    public function test_teacher_without_assignments_cannot_view_any_grade_records(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $classroom = Classroom::create(['name' => 'X IPA 3']);
        $student = User::factory()->create(['role' => 'siswa', 'classroom_id' => $classroom->id]);
        Grade::create([
            'student_id' => $student->id,
            'teacher_id' => $otherTeacher->id,
            'subject' => 'Biologi',
            'semester' => 1,
            'academic_year' => '2026-2027',
            'score' => 77,
        ]);

        $this->actingAs($teacher)
            ->get(route('academic.grades'))
            ->assertOk()
            ->assertDontSee($student->name)
            ->assertDontSee('77.00');
    }
}
