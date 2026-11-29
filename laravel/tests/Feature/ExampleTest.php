<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_school_profile_is_available_to_guests(): void
    {
        $response = $this->get('/profil');

        $response->assertOk()
            ->assertSee('Profil Sekolah')
            ->assertSee('Visi')
            ->assertSee('Misi');
    }

    public function test_news_list_is_available_to_guests(): void
    {
        $this->get('/berita')->assertOk();
    }

    public function test_homepage_profile_and_news_shortcuts_open_public_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(asset('images/logo-sman-nusantara.png'))
            ->assertSee(route('profil.index'))
            ->assertSee(route('berita.index'))
            ->assertSee(route('ppdb.index'));

        $this->get(route('profil.index'))->assertOk();
        $this->get(route('berita.index'))->assertOk();
        $this->get(route('ppdb.index'))->assertOk();
    }
}
