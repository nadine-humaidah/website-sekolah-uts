<?php

namespace Tests\Feature;

use App\Models\PpdbPendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PpdbTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_submit_a_ppdb_application_and_receives_a_registration_number(): void
    {
        $this->get(route('ppdb.index'))
            ->assertOk()
            ->assertSee('Formulir Pendaftaran');

        $this->post(route('ppdb.store'), [
            'nama_lengkap' => 'Calon Siswa Contoh',
            'nisn' => '0012345678',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-04-15',
            'asal_sekolah' => 'SD Nusantara',
            'nama_orang_tua' => 'Orang Tua Contoh',
            'nomor_hp' => '081234567890',
            'email' => 'wali@example.test',
            'alamat' => 'Jl. Pendidikan No. 1',
            'persetujuan' => '1',
        ])
            ->assertRedirect(route('ppdb.index'))
            ->assertSessionHas('registration_number');

        $this->assertDatabaseHas('ppdb_pendaftarans', [
            'nama_lengkap' => 'Calon Siswa Contoh',
            'nisn' => '0012345678',
            'status' => 'menunggu',
        ]);
    }

    public function test_public_cannot_view_saved_applicant_details(): void
    {
        PpdbPendaftaran::create([
            'nomor_pendaftaran' => 'PPDB-2026-ABCD1234',
            'nama_lengkap' => 'Nama Rahasia Pendaftar',
            'nisn' => '0012345678',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-04-15',
            'asal_sekolah' => 'SD Nusantara',
            'nama_orang_tua' => 'Orang Tua Contoh',
            'nomor_hp' => '081234567890',
            'alamat' => 'Alamat Pendaftar',
        ]);

        $this->get(route('ppdb.index'))
            ->assertOk()
            ->assertDontSee('Nama Rahasia Pendaftar')
            ->assertDontSee('0012345678');
    }

    public function test_admin_can_review_applications_and_update_their_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pendaftaran = PpdbPendaftaran::create([
            'nomor_pendaftaran' => 'PPDB-2026-ABCD1234',
            'nama_lengkap' => 'Calon Siswa Contoh',
            'nisn' => '0012345678',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-04-15',
            'asal_sekolah' => 'SD Nusantara',
            'nama_orang_tua' => 'Orang Tua Contoh',
            'nomor_hp' => '081234567890',
            'alamat' => 'Jl. Pendidikan No. 1',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.ppdb.index'))
            ->assertOk()
            ->assertSee('Calon Siswa Contoh')
            ->assertSee('0012345678');

        $this->actingAs($admin)
            ->patch(route('admin.ppdb.status', $pendaftaran), ['status' => 'diproses'])
            ->assertRedirect(route('admin.ppdb.index'));

        $this->assertDatabaseHas('ppdb_pendaftarans', [
            'id' => $pendaftaran->id,
            'status' => 'diproses',
        ]);
    }

    public function test_non_admin_cannot_access_applicant_management(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guru)
            ->get(route('admin.ppdb.index'))
            ->assertForbidden();
    }
}
