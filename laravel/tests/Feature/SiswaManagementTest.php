<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_student_with_nisn_and_classroom(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $classroom = Classroom::create(['name' => 'X IPA 1']);

        $this->actingAs($admin)
            ->get(route('admin.siswa.create'))
            ->assertOk()
            ->assertSee('NISN')
            ->assertSee('Kelas')
            ->assertSee('X IPA 1');

        $this->post(route('admin.siswa.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa@example.test',
            'password' => 'password123',
            'nisn' => '0012345678',
            'classroom_id' => $classroom->id,
        ])->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Siswa Baru',
            'email' => 'siswa@example.test',
            'role' => 'siswa',
            'nisn' => '0012345678',
            'classroom_id' => $classroom->id,
        ]);
    }
}
