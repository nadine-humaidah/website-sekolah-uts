<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_a_teacher_nip(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.guru.create'))
            ->assertOk()
            ->assertSee('NIP');

        $this->post(route('admin.guru.store'), [
            'name' => 'Guru Contoh',
            'email' => 'guru@example.test',
            'password' => 'password123',
            'nip' => '198012345678901234',
        ])->assertRedirect(route('admin.guru.index'));

        $guru = User::where('email', 'guru@example.test')->firstOrFail();
        $this->assertSame('198012345678901234', $guru->nip);

        $this->get(route('admin.guru.index'))
            ->assertOk()
            ->assertSee('NIP')
            ->assertSee('198012345678901234');

        $this->put(route('admin.guru.update', $guru), [
            'name' => 'Guru Contoh',
            'email' => 'guru@example.test',
            'password' => '',
            'nip' => '198012345678901235',
        ])->assertRedirect(route('admin.guru.index'));

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'nip' => '198012345678901235',
        ]);
    }
}
