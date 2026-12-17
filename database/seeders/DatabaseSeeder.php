<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Mengisi akun admin dan konten awal. Data wilayah berasal dari sumber yang dicatat di
 * RoutaContentSeeder. Visi, misi, dan profil BPP adalah draf yang perlu disahkan instansi.
 * Semua seeder hanya mengisi yang masih kosong.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ActivityCategorySeeder::class,
            SiteContentSeeder::class,
            WorkerSeeder::class,
            KontenRoutaSeeder::class, // sebelum kegiatan, karena album kegiatan merujuk ke data desa
            KegiatanFotoSeeder::class,
        ]);
    }
}
