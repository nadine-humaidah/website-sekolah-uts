<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_staff_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.staff.store'), [
                'name' => 'Staf Sekolah',
                'email' => 'staff@example.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Staf Sekolah',
            'email' => 'staff@example.test',
            'role' => 'staff',
        ]);
    }

    public function test_non_admin_cannot_create_staff_accounts(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guru)
            ->get(route('admin.staff.create'))
            ->assertForbidden();

        $this->actingAs($guru)
            ->post(route('admin.staff.store'), [
                'name' => 'Akun Tidak Diizinkan',
                'email' => 'blocked@example.test',
                'password' => 'password123',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'blocked@example.test']);
    }
}
