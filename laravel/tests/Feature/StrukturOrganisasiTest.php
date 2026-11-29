<?php

namespace Tests\Feature;

use App\Models\StrukturOrganisasi;
use App\Models\User;
use Database\Seeders\StrukturOrganisasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrukturOrganisasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_displays_seeded_organization_structure(): void
    {
        $this->seed(StrukturOrganisasiSeeder::class);

        $this->get(route('profil.index'))
            ->assertOk()
            ->assertSee('Dr. H. Hendra Wijaya, M.Pd.')
            ->assertSee('Muhammad Rafi Akbar')
            ->assertSee('organization-chart-level', escape: false);

        $this->assertDatabaseCount('struktur_organisasi', 19);
        $this->assertDatabaseHas('struktur_organisasi', [
            'jabatan' => 'Kepala Sekolah',
            'tingkat' => 1,
        ]);
        $this->assertDatabaseHas('struktur_organisasi', [
            'jabatan' => 'Ketua OSIS',
            'tingkat' => 7,
        ]);
    }

    public function test_admin_can_update_organization_structure(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $item = StrukturOrganisasi::create([
            'jabatan' => 'Kepala Sekolah',
            'nama' => 'Nama Lama',
            'urutan' => 1,
            'tingkat' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.struktur-organisasi.edit', $item))
            ->assertOk()
            ->assertSee('Nama Lama');

        $this->actingAs($admin)
            ->put(route('admin.struktur-organisasi.update', $item), [
                'jabatan' => 'Kepala Sekolah',
                'nama' => 'Nama Baru',
                'urutan' => 1,
                'tingkat' => 1,
            ])
            ->assertRedirect(route('admin.struktur-organisasi.index'));

        $this->assertDatabaseHas('struktur_organisasi', [
            'id' => $item->id,
            'nama' => 'Nama Baru',
        ]);
    }

    public function test_non_admin_cannot_manage_organization_structure(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guru)
            ->get(route('admin.struktur-organisasi.index'))
            ->assertForbidden();
    }

    public function test_dashboard_links_to_school_profile_and_news(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('profil.index'))
            ->assertSee(route('berita.index'));
    }
}
