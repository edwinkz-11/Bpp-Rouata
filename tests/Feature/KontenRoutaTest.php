<?php

namespace Tests\Feature;

use App\Mail\PesanMasuk;
use App\Models\Activity;
use App\Models\Commodity;
use App\Models\Profile;
use App\Models\Village;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\KontenRoutaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class KontenRoutaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_instalasi_baru_langsung_berisi_konten_dan_kegiatan_terhubung_ke_desa(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(8, Village::count());
        $this->assertSame(5, Commodity::count());
        $this->assertSame(4, Activity::whereNotNull('village_id')->count());
        $this->get('/profil-kecamatan')->assertOk()->assertSee('Puuwiwirano')->assertDontSee('belum diisi');
        $this->get('/tentang-bpp')->assertOk()->assertDontSee('elum diisi')
            ->assertSee('https://wa.me/6282248386064', false)->assertSee('mailto:bpprouta@gmail.com', false);
    }

    public function test_seeder_konten_tidak_menimpa_isian_petugas_dan_aman_diulang(): void
    {
        Profile::create(['type' => 'bpp', 'name' => 'BPP Routa', 'vision' => 'Visi resmi']);
        Village::create(['name' => 'Walandawe', 'description' => 'Tulisan petugas']);
        Village::create(['name' => 'Puwiwirano', 'description' => 'Wilayah binaan penyuluh BPP Routa. Profil desa belum diisi.']);
        Activity::create(['title' => 'Verifikasi Tanaman Lada, Desa Parudongka', 'slug' => 'v', 'status' => 'published']);

        $this->seed(KontenRoutaSeeder::class);
        $this->seed(KontenRoutaSeeder::class);

        $this->assertSame('Visi resmi', Profile::bpp()->vision);
        $this->assertSame('Tulisan petugas', Village::firstWhere('name', 'Walandawe')->description);
        $this->assertStringNotContainsString('belum diisi', Village::firstWhere('name', 'Puuwiwirano')->description);
        $this->assertSame(8, Village::count());
        $this->assertSame('Parudongka', Activity::first()->village->name);
    }

    public function test_tautan_whatsapp_hanya_untuk_nomor_seluler(): void
    {
        $this->assertSame('https://wa.me/6282248386064', (new Profile(['phone' => '0822-4838-6064']))->whatsapp_url);
        $this->assertNull((new Profile(['phone' => '(0408) 242101']))->whatsapp_url);
        $this->assertNull((new Profile)->whatsapp_url);
    }

    public function test_migrasi_kontak_hanya_mengisi_yang_kosong(): void
    {
        $profile = Profile::create(['type' => 'bpp', 'name' => 'BPP Routa', 'phone' => '0811', 'email' => null]);

        (require database_path('migrations/2026_12_17_100001_fill_bpp_contact.php'))->up();

        $this->assertSame('0811', $profile->fresh()->phone);
        $this->assertSame('bpprouta@gmail.com', $profile->fresh()->email);
    }

    public function test_waktu_tempuh_dari_asera_empat_jam(): void
    {
        $asera = collect(config('routa.origins'))->firstWhere('key', 'asera');

        $this->assertSame(['4 jam', '4 jam'], [$asera['motor'], $asera['mobil']]);
    }

    public function test_pesan_masuk_memberi_tahu_petugas_tanpa_data_pribadi(): void
    {
        Mail::fake();
        Profile::create(['type' => 'bpp', 'name' => 'BPP Routa', 'email' => 'bpprouta@gmail.com']);

        $this->kirimPesan()->assertSessionHas('sent');

        Mail::assertSent(PesanMasuk::class, function (PesanMasuk $mail) {
            $mail->assertSeeInText('/admin/pesan/');
            $mail->assertDontSeeInText('Budi');
            $mail->assertDontSeeInText('budi@example.com');

            return $mail->hasTo('bpprouta@gmail.com');
        });
    }

    public function test_server_email_yang_mati_tidak_menggagalkan_pesan(): void
    {
        Profile::create(['type' => 'bpp', 'name' => 'BPP Routa', 'email' => 'bpprouta@gmail.com']);
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);

        $this->kirimPesan()->assertSessionHas('sent');
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_editor_tidak_bisa_mengubah_data_orang_lain(): void
    {
        $editor = $this->editor();
        $lain = Activity::create(['title' => 'Milik admin', 'slug' => 'a', 'status' => 'draft', 'created_by' => $this->admin()->id]);
        $sendiri = Activity::create(['title' => 'Milik editor', 'slug' => 'b', 'status' => 'draft', 'created_by' => $editor->id]);
        $awal = Activity::create(['title' => 'Data awal', 'slug' => 'c', 'status' => 'draft']);

        $this->actingAs($editor)->get("/admin/kegiatan/{$lain->id}/edit")->assertForbidden();
        $this->actingAs($editor)->put("/admin/kegiatan/{$lain->id}", ['title' => 'X', 'status' => 'draft'])->assertForbidden();
        $this->actingAs($editor)->get("/admin/kegiatan/{$sendiri->id}/edit")->assertOk();
        $this->actingAs($editor)->get("/admin/kegiatan/{$awal->id}/edit")->assertOk();
        $this->actingAs($editor)->get('/admin/kegiatan')->assertOk()
            ->assertDontSee("/admin/kegiatan/{$lain->id}/edit", false)->assertSee("/admin/kegiatan/{$sendiri->id}/edit", false);
    }

    private function kirimPesan(): TestResponse
    {
        return $this->post(route('contact.store'), [
            'name' => 'Budi Santoso', 'email' => 'budi@example.com', 'type' => 'pertanyaan',
            'subject' => 'Jadwal', 'message' => 'Kapan jadwal penyuluhan padi di desa kami?', 'website' => '',
        ]);
    }
}
