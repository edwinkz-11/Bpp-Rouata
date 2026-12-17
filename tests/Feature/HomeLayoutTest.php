<?php

namespace Tests\Feature;

use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_memuat_hero_tiga_panel_dan_ikhtisar(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="hero"', false)
            ->assertSee('Tentang BPP')
            ->assertSee('Layanan Utama')
            ->assertSee('Kegiatan Terbaru')
            ->assertSee('id="ikhtisar"', false)
            ->assertSee('Desa dan kelurahan');
    }

    public function test_beranda_tanpa_ikon_dekoratif_bootstrap_icons(): void
    {
        $html = $this->get(route('home'))->getContent();

        $this->assertStringNotContainsString('class="bi ', $html);
    }

    public function test_statistik_kegiatan_hanya_menghitung_yang_terbit(): void
    {
        Activity::create(['title' => 'Satu', 'slug' => 'satu', 'status' => 'published']);
        Activity::create(['title' => 'Dua', 'slug' => 'dua', 'status' => 'published']);
        Activity::create(['title' => 'Konsep', 'slug' => 'konsep', 'status' => 'draft']);

        $this->get(route('home'))->assertOk()->assertViewHas('stats', fn ($s) => $s['kegiatan'] === 2);
    }

    public function test_halaman_admin_login_tanpa_ikon_dan_memakai_tema(): void
    {
        $html = $this->get(route('admin.login'))->getContent();

        $this->assertStringContainsString('login-body', $html);
        $this->assertStringNotContainsString('class="bi ', $html);
    }
}
