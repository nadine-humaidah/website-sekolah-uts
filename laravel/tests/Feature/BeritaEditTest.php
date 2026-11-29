<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_and_update_a_news_article(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $berita = Berita::create([
            'judul' => 'Berita Lama',
            'isi' => 'Isi berita lama',
            'tanggal' => now()->toDateString(),
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.berita.edit', $berita))
            ->assertOk()
            ->assertSee('Berita Lama');

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Berita Diperbarui',
                'isi' => 'Isi berita baru',
                'tanggal' => now()->toDateString(),
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('beritas', [
            'id' => $berita->id,
            'judul' => 'Berita Diperbarui',
        ]);
    }

    public function test_guru_cannot_edit_or_delete_a_news_article(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guru = User::factory()->create(['role' => 'guru']);
        $berita = Berita::create([
            'judul' => 'Berita Sekolah',
            'isi' => 'Isi berita sekolah',
            'tanggal' => now()->toDateString(),
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        $this->actingAs($guru)
            ->get(route('admin.berita.edit', $berita))
            ->assertForbidden();

        $this->actingAs($guru)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Perubahan Tidak Diizinkan',
                'isi' => 'Isi berita',
                'tanggal' => now()->toDateString(),
                'status' => 'published',
            ])
            ->assertForbidden();

        $this->actingAs($guru)
            ->delete(route('admin.berita.destroy', $berita))
            ->assertForbidden();

        $this->assertDatabaseHas('beritas', [
            'id' => $berita->id,
            'judul' => 'Berita Sekolah',
        ]);
    }
}
