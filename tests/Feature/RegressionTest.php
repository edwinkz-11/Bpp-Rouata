<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Commodity;
use App\Models\Post;
use App\Models\User;
use App\Services\KementanNewsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RegressionTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_parameter_array_tidak_membuat_error_500(): void
    {
        foreach (['/kegiatan?q[]=a', '/cari?q[]=a', '/dokumen?q[]=a', '/potensi-pertanian?kategori[]=a'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_gps_hanya_diizinkan_di_panel_admin(): void
    {
        $this->actingAs($this->user('admin'))->get('/admin/lokasi/create')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self), payment=()');
        $this->get('/')->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
    }

    public function test_peta_data_petugas_tidak_lagi_tampil_di_situs_publik(): void
    {
        foreach (['/', '/peta-wilayah'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('id="map"', false)->assertDontSee('public-map.js', false);
        }
        $this->get('/peta-wilayah/data')->assertNotFound();
    }

    public function test_halaman_tentang_menampilkan_video_tim(): void
    {
        $this->get('/tentang-bpp')->assertOk()->assertSee('id="video-tim"', false);
    }

    public function test_editor_tidak_bisa_menghapus_komoditas_orang_lain(): void
    {
        $commodity = Commodity::create(['name' => 'Lada', 'category' => 'Perkebunan', 'status' => 'active']);

        $this->actingAs($this->user('editor'))->delete("/admin/komoditas/{$commodity->id}")->assertForbidden();
        $this->assertModelExists($commodity);
    }

    public function test_editor_tidak_bisa_menghapus_foto_orang_lain(): void
    {
        $activity = Activity::create(['title' => 'Panen', 'slug' => 'panen', 'status' => 'published']);
        $photo = $activity->photos()->create(['image_path' => 'galeri/x.webp']);
        $editor = $this->user('editor');

        $this->actingAs($editor)->delete("/admin/galeri/{$photo->id}")->assertForbidden();
        $this->actingAs($editor)->put("/admin/kegiatan/{$activity->id}", [
            'title' => 'Panen', 'status' => 'published', 'remove_photos' => [$photo->id],
        ])->assertForbidden();
        $this->assertModelExists($photo);
    }

    public function test_slug_kegiatan_terbit_tidak_berubah(): void
    {
        $activity = Activity::create(['title' => 'Judul Lama', 'slug' => 'judul-lama', 'status' => 'published']);

        $this->actingAs($this->user('admin'))->put("/admin/kegiatan/{$activity->id}", ['title' => 'Judul Baru', 'status' => 'published']);

        $this->assertSame('judul-lama', $activity->fresh()->slug);
    }

    public function test_jadwal_terbit_memakai_waktu_wita(): void
    {
        $this->travelTo(now('Asia/Makassar')->setTime(12, 0));
        Post::create(['title' => 'A', 'slug' => 'a', 'body' => 'b', 'status' => 'published', 'published_at' => '' . now('Asia/Makassar')->format('Y-m-d') . ' 11:00:00']);

        $this->assertSame(1, Post::published()->count());
    }

    public function test_sumber_berita_yang_gagal_tidak_dipanggil_terus(): void
    {
        config(['kementan.news_enabled' => true]);
        Http::fake(['*' => Http::response('', 500)]);
        $news = app(KementanNewsService::class);

        $news->latest();
        $news->latest();

        Http::assertSentCount(count(config('kementan.news_sources')));
    }

    public function test_tanggal_berita_kementan_diambil_dari_halaman_detail(): void
    {
        config(['kementan.news_enabled' => true]);
        $daftar = '';
        foreach ([8407, 8406, 8405] as $id) {
            $daftar .= '<div><h5><a href="https://pertanian.go.id/news/view/'.$id.'">Judul berita pertanian nomor '.$id.'</a></h5>'
                .'Ringkasan yang menyebut tanggal lain, 3 Januari 2020.</div>';
        }
        Http::fake([
            '*/news/all/2' => Http::response($daftar),
            '*/news/view/8407' => Http::response('<div>2026-12-14 15:38:28 M. Digi</div>'),
            '*/news/view/8406' => Http::response('<div>2026-12-13 09:00:00</div>'),
            '*/news/view/8405' => Http::response('', 500),
        ]);

        $items = app(KementanNewsService::class)->latest();

        $this->assertSame([8407, 8406, 8405], array_column($items, 'id'));
        $this->assertSame('2026-12-14', $items[0]['date']?->toDateString());
        $this->assertSame('2026-12-13', $items[1]['date']?->toDateString());
        $this->assertNull($items[2]['date']);
    }

    public function test_halaman_peta_menampilkan_rute_satelit_dan_waktu_tempuh(): void
    {
        $res = $this->get('/peta-wilayah')->assertOk()->assertSee('id="rute-map"', false);
        $rute = json_decode(file_get_contents(public_path('data/rute-routa.json')), true);

        foreach (config('routa.origins') as $o) {
            $res->assertSee($o['name'])->assertSee($o['motor'])->assertSee($o['mobil']);
            $this->assertNotEmpty($rute[$o['key']] ?? []);
        }
    }

    public function test_pengolahan_foto_menaikkan_batas_memori_yang_terlalu_kecil(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $awal = ini_get('memory_limit');
        ini_set('memory_limit', '256M');

        try {
            app(\App\Services\ImageService::class)->store(\Illuminate\Http\UploadedFile::fake()->image('a.jpg', 100, 100), 'uji');

            $this->assertSame('512M', ini_get('memory_limit'));
        } finally {
            ini_set('memory_limit', $awal);
        }
    }

    public function test_foto_beresolusi_berlebihan_ditolak(): void
    {
        $aturan = ['foto' => \App\Services\ImageService::RULES];
        $file = \Illuminate\Http\UploadedFile::fake()->image('lebar.png', 8501, 10);

        $this->assertTrue(validator(['foto' => $file], $aturan)->fails());
    }

    public function test_seeder_foto_komoditas_memulihkan_file_yang_hilang_tanpa_menimpa_unggahan(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('komoditas/unggahan.webp', 'x');
        $hilang = \App\Models\Commodity::create(['name' => 'Lada', 'category' => 'Perkebunan', 'status' => 'active', 'image' => 'komoditas/hilang.jpg']);
        $unggahan = \App\Models\Commodity::create(['name' => 'Jagung', 'category' => 'Tanaman Pangan', 'status' => 'active', 'image' => 'komoditas/unggahan.webp']);

        $this->seed(\Database\Seeders\KomoditasFotoSeeder::class);

        $this->assertSame('komoditas/lada.jpg', $hilang->fresh()->image);
        $this->assertSame('komoditas/unggahan.webp', $unggahan->fresh()->image);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists('komoditas/lada.jpg');
    }

    public function test_kartu_komoditas_menampilkan_foto_kegiatan_terbit_yang_sesuai(): void
    {
        \App\Models\Commodity::create(['name' => 'Lada', 'category' => 'Perkebunan', 'status' => 'active']);

        foreach ([['Verifikasi Tanaman Lada', 'published', 'a'], ['Pembukaan Ladang Baru', 'published', 'b'], ['Draf Lada', 'draft', 'c']] as [$judul, $status, $f]) {
            \App\Models\Activity::create(['title' => $judul, 'slug' => $f, 'status' => $status])
                ->photos()->create(['image_path' => "galeri/$f.jpg"]);
        }

        $this->get('/potensi-pertanian')->assertOk()
            ->assertSee('galeri/a.jpg')->assertDontSee('galeri/b.jpg')->assertDontSee('galeri/c.jpg');
    }

    private function pengelola(): \App\Models\User
    {
        return \App\Models\User::forceCreate(['name' => 'Q', 'email' => 'q@x.test', 'password' => bcrypt('Rahasia12345'), 'role' => 'admin']);
    }

    public function test_tanggal_di_luar_jangkauan_database_ditolak(): void
    {
        $this->actingAs($this->pengelola());

        foreach (['2040-01-01 10:00', '1969-01-01 00:00', '0001-01-01'] as $tanggal) {
            $this->post('/admin/berita', ['title' => 'U', 'body' => 'isi', 'status' => 'published', 'published_at' => $tanggal])
                ->assertSessionHasErrors('published_at');
        }
        foreach (['0001-01-01', '12000-01-01'] as $tanggal) {
            $this->post('/admin/kegiatan', ['title' => 'K', 'status' => 'draft', 'activity_date' => $tanggal])
                ->assertSessionHasErrors('activity_date');
        }
    }

    public function test_geojson_jalur_yang_rusak_ditolak_tanpa_error_500(): void
    {
        $this->actingAs($this->pengelola());

        foreach (['{"type":"FeatureCollection","features":[]}', '{"type":"Feature","geometry":null}', '{"type":"FeatureCollection","features":"x"}', '{"type":"LineString","coordinates":"abc"}'] as $c) {
            $this->post('/admin/jalur', ['name' => 'J', 'verification_status' => 'draft', 'coordinates' => $c])
                ->assertSessionHasErrors('coordinates');
        }
    }

    public function test_isian_array_tidak_membuat_formulir_error_500(): void
    {
        $this->from('/kontak')->followingRedirects()->post('/kontak', ['name' => ['x']])->assertOk();
        $this->actingAs($this->pengelola());
        $this->from('/admin/komoditas/create')->followingRedirects()->post('/admin/komoditas', ['name' => ['x']])->assertOk();
    }

    public function test_unduhan_oleh_pengelola_tidak_masuk_log_aktivitas(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::disk('local')->put('dokumen/a.pdf', 'x');
        $this->actingAs($this->pengelola());
        $doc = \App\Models\Document::create(['title' => 'D', 'category' => 'Lainnya', 'file_path' => 'dokumen/a.pdf', 'file_ext' => 'pdf', 'file_size' => 1, 'is_published' => true]);
        $awal = \App\Models\ActivityLog::count();

        $this->get("/dokumen/{$doc->id}/unduh")->assertOk();

        $this->assertSame($awal, \App\Models\ActivityLog::count());
        $this->assertSame(1, $doc->fresh()->downloads);
    }
}
