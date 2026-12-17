<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Mengisi semua konten awal yang masih kosong: profil kecamatan, desa, komoditas, dan profil BPP.
 * Aman untuk situs yang sudah berjalan karena isian petugas tidak ditimpa dan album kegiatan tidak disentuh.
 *
 * Jalankan:  php artisan db:seed --class=KontenRoutaSeeder
 */
class KontenRoutaSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoutaContentSeeder::class,
            KomoditasSeeder::class,
            KomoditasFotoSeeder::class,
            ProfilBppSeeder::class,
        ]);
    }
}
