<?php

namespace Database\Seeders;

use App\Models\Commodity;
use Illuminate\Database\Seeder;

/**
 * Komoditas awal dari dokumentasi kegiatan BPP Routa, BSIP Sulawesi Tenggara, dan pemberitaan.
 * Angka luas hanya ditulis bila ada sumbernya. Aman dijalankan berulang (dicocokkan berdasarkan nama).
 */
class KomoditasSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Lada', 'Perkebunan',
                'Tanaman perkebunan utama di Routa. BPP mendampingi rehabilitasi kebun lada, mulai dari pembuatan lubang tanam, penyaluran pupuk organik, sampai pembagian bibit.',
                'Sekitar 500 hektare berproduksi dan 200 hektare dalam pemeliharaan menurut pemberitaan Sultra Headline, 18 Februari 2021.', 'Tirawonua, Parudongka, dan Walandawe'],
            ['Kakao', 'Perkebunan',
                'Bersama lada, kakao menjadi tanaman perkebunan andalan warga Routa. Hasilnya banyak dijual ke Sulawesi Tengah dan Sulawesi Selatan.',
                'Sumber: Sultra Headline, 18 Februari 2021.', null],
            ['Padi Sawah', 'Tanaman Pangan',
                'Padi sawah diusahakan antara lain oleh kelompok tani Mesa Penawa di Desa Tirawonua dengan air dari Kali Wuaki.',
                'Luas tambah tanam 25 hektare. Routa menerima 3 unit pompa air ukuran 6 inci. Sumber: BSIP Sulawesi Tenggara, 23 September 2024.', 'Tirawonua'],
            ['Jagung', 'Tanaman Pangan',
                'Dikembangkan lewat Sekolah Lapang Tematik Jagung. Petani belajar langsung di lahan, lalu hasilnya dibahas bersama dalam Farm Field Day.', null, null],
            ['Cabai', 'Hortikultura',
                'Ditanam petani di wilayah binaan BPP Routa dan dipantau penyuluh lewat kunjungan lahan.', null, null],
        ];

        foreach ($rows as [$name, $cat, $desc, $extra, $place]) {
            Commodity::firstOrCreate(['name' => $name], [
                'category' => $cat,
                'description' => $desc,
                'extra_info' => $extra,
                'location_note' => $place,
                'status' => 'active',
            ]);
        }
    }
}
