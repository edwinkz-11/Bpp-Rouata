<?php

namespace Database\Seeders;

use App\Models\Commodity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Memasang foto komoditas pada data yang belum punya foto atau yang file fotonya hilang.
 * Foto unggahan petugas yang filenya masih ada tidak pernah ditimpa.
 *
 * Sumber: database/seeders/assets/komoditas/*.jpg. lada, jagung, dan cabai adalah
 * dokumentasi lapangan BPP Routa. padi.jpg adalah foto ilustrasi (lihat README di folder itu).
 */
class KomoditasFotoSeeder extends Seeder
{
    public function run(): void
    {
        $peta = [
            'lada' => ['lada', 'merica'],
            'jagung' => ['jagung'],
            'cabai' => ['cabai', 'lombok', 'cabe'],
            'padi' => ['padi', 'sawah', 'beras'],
        ];

        $disk = Storage::disk('public');

        foreach (Commodity::all() as $c) {
            if ($c->image && $disk->exists($c->image)) {
                continue;
            }

            $nama = strtolower($c->name);
            foreach ($peta as $berkas => $kata) {
                foreach ($kata as $k) {
                    if (! str_contains($nama, $k)) {
                        continue;
                    }

                    $tujuan = "komoditas/$berkas.jpg";
                    $sumber = database_path("seeders/assets/komoditas/$berkas.jpg");

                    if (! $disk->exists($tujuan) && is_file($sumber)) {
                        $disk->put($tujuan, file_get_contents($sumber));
                    }

                    if ($disk->exists($tujuan)) {
                        $c->update(['image' => $tujuan]);
                        $this->command?->info("Foto dipasang: {$c->name}");
                        continue 3;
                    }
                }
            }

            $this->command?->warn("Belum ada foto untuk: {$c->name}");
        }
    }
}
