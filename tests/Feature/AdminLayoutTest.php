<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_admin_berkelompok_dan_memuat_menu_sistem(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Konten')
            ->assertSee('Data Wilayah')
            ->assertSee('Sistem')
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Selamat');
    }

    public function test_editor_tidak_melihat_menu_sistem(): void
    {
        $this->actingAs($this->editor())->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Log Aktivitas');
    }

    public function test_halaman_admin_tanpa_ikon_dekoratif(): void
    {
        $this->seed();
        $html = $this->actingAs($this->admin())->get(route('admin.activities.index'))->getContent();

        $this->assertStringNotContainsString('class="bi ', $html);
        $this->assertStringContainsString('Ubah', $html);
    }

    public function test_setiap_kolom_filter_dan_aksi_admin_punya_nama_yang_terbaca(): void
    {
        $this->seed();
        $html = $this->actingAs($this->admin())->get(route('admin.gallery.index'))->getContent();

        $this->assertStringNotContainsString('title="Simpan keterangan"></button>', $html);
        $this->assertStringContainsString('aria-label="Keterangan foto"', $html);
    }
}
