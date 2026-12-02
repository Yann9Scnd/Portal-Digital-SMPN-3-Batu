<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_portal_render_dengan_data_seed_dan_tanpa_link_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        $base = 'http://'.config('estiba.portal_domain');

        foreach (['/', '/jadwal', '/ebook', '/sarpras', '/labipa'] as $path) {
            $this->get($base.$path)
                ->assertOk()
                ->assertDontSee('Login Guru')
                ->assertDontSee('/login');
        }

        $this->get($base.'/jadwal')->assertSee('Asesmen Sumatif')->assertSee('Mode tampilan');
        $this->get($base.'/ebook')->assertSee('Ilmu Pengetahuan Alam');
        $this->get($base.'/sarpras')->assertSee('Ruang Kelas Multimedia');
        $this->get($base.'/labipa')->assertSee('Mikroskop Binokuler');
        $this->get($base.'/tidak-ada')->assertNotFound()->assertSee('Halaman Tidak Ditemukan');
    }
}
