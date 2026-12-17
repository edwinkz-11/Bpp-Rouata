<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupCommandTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = storage_path('app/backups');
        File::deleteDirectory($this->dir);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    public function test_backup_sqlite_membuat_file(): void
    {
        $this->artisan('backup:database')->assertSuccessful();

        $this->assertCount(1, File::files($this->dir));
    }

    public function test_backup_lama_dipangkas_sesuai_opsi_keep(): void
    {
        File::ensureDirectoryExists($this->dir);
        foreach (['20260101-000000', '20260102-000000', '20260103-000000'] as $stamp) {
            File::put("{$this->dir}/db-{$stamp}.sqlite", 'lama');
        }

        $this->artisan('backup:database', ['--keep' => 2])->assertSuccessful();

        $names = collect(File::files($this->dir))->map->getFilename()->sort()->values();
        $this->assertCount(2, $names);
        $this->assertNotContains('db-20260101-000000.sqlite', $names->all());
        $this->assertNotContains('db-20260102-000000.sqlite', $names->all());
    }

    public function test_cadangan_unggahan_masuk_zip_dan_disalin_ke_folder_kedua(): void
    {
        if (! class_exists(\ZipArchive::class)) {
            $this->markTestSkipped('Ekstensi zip tidak aktif.');
        }

        $salinan = sys_get_temp_dir().'/bpp-salinan-'.uniqid();
        File::ensureDirectoryExists($salinan);
        $contoh = storage_path('app/private/uji-cadangan.txt');
        File::put($contoh, 'isi');
        config(['routa.backup_copy_path' => $salinan]);

        try {
            $this->artisan('backup:database', ['--files' => true])->assertSuccessful();

            $zip = new \ZipArchive;
            $this->assertTrue($zip->open(File::glob("{$salinan}/files-*.zip")[0]));
            $this->assertSame('isi', $zip->getFromName('private/uji-cadangan.txt'));
            $zip->close();
            $this->assertCount(1, File::glob("{$salinan}/db-*"));
        } finally {
            File::delete($contoh);
            File::deleteDirectory($salinan);
        }
    }

    public function test_backup_terjadwal_harian(): void
    {
        $events = collect(app(\Illuminate\Console\Scheduling\Schedule::class)->events())
            ->filter(fn ($e) => str_contains($e->command, 'backup:database'));

        $this->assertSame(['0 2 * * *', '0 3 * * 0'], $events->pluck('expression')->values()->all());
    }
}
