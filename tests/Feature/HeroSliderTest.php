<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroSliderTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_memuat_semua_foto_di_folder_hero(): void
    {
        $files = glob(public_path('images/hero/*.{jpg,jpeg,png,webp}'), GLOB_BRACE);
        $res = $this->get('http://'.config('estiba.portal_domain').'/')->assertOk();

        foreach ($files as $f) {
            $res->assertSee('images/hero/'.basename($f), false);
        }
        $res->assertSee('aria-roledescription="carousel"', false);
    }
}
