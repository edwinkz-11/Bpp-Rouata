<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

/**
 * Draf teks umum untuk halaman Tentang BPP (bukan dokumen resmi).
 * Hanya mengisi kolom yang MASIH KOSONG, jadi isian petugas tidak tertimpa.
 * Ganti dengan teks resmi lewat Admin > Profil BPP.
 */
class ProfilBppSeeder extends Seeder
{
    public function run(): void
    {
        $profil = Profile::where('type', 'bpp')->first()
            ?? new Profile(['type' => 'bpp', 'name' => 'BPP Routa', 'institution_name' => 'Balai Penyuluhan Pertanian Kecamatan Routa']);

        $draf = [
            'description' => "BPP Routa adalah Balai Penyuluhan Pertanian yang melayani petani di Kecamatan Routa, Kabupaten Konawe, Sulawesi Tenggara. Di sinilah petani, kelompok tani, pelaku usaha, dan penyuluh bertemu untuk belajar dan mencari jalan keluar bersama.\n\nTujuh penyuluh BPP Routa membina enam desa dan satu kelurahan. Mereka turun ke lahan untuk memberi penyuluhan, mendampingi Sekolah Lapang, memverifikasi lahan, dan mengawal penyaluran pupuk serta bibit.\n\nPendampingan saat ini banyak diarahkan pada lada, padi sawah, jagung, dan cabai. Karena akses jalan sulit saat hujan, kunjungan langsung ke kebun petani menjadi bagian penting dari pelayanan kami.",
            'vision' => 'Terwujudnya petani Routa yang mandiri, produktif, dan sejahtera melalui penyuluhan pertanian yang dekat dengan petani, sesuai potensi wilayah, dan berkelanjutan.',
            'mission' => "1. Meningkatkan pengetahuan dan keterampilan petani lewat kunjungan lapangan, Sekolah Lapang, dan lahan percontohan.\n2. Mendorong budidaya lada, kakao, padi, jagung, dan cabai yang sesuai dengan kondisi lahan Routa.\n3. Memperkuat kelompok tani agar mampu merencanakan usaha, mengelola bantuan, dan memasarkan hasil bersama.\n4. Membuka akses petani pada informasi teknologi, pupuk, benih, pembiayaan, dan pasar.\n5. Mendorong cara bertani yang menjaga tanah, air, dan hutan.\n6. Menyediakan data dan dokumentasi pertanian Routa yang terbuka dan mudah dipakai masyarakat.",
            'tasks_functions' => "Tugas BPP mengacu pada Pasal 15 Undang-Undang Nomor 16 Tahun 2006 tentang Sistem Penyuluhan Pertanian, Perikanan, dan Kehutanan.\n\nTugas:\n1. Menyusun programa penyuluhan tingkat kecamatan yang sejalan dengan programa kabupaten.\n2. Melaksanakan penyuluhan berdasarkan programa tersebut.\n3. Menyediakan dan menyebarkan informasi teknologi, sarana produksi, pembiayaan, dan pasar.\n4. Memfasilitasi pengembangan kelembagaan serta kemitraan petani dan pelaku usaha.\n5. Memfasilitasi peningkatan kemampuan penyuluh melalui pembelajaran berkelanjutan.\n6. Melaksanakan pembelajaran melalui percontohan dan pengembangan model usaha tani.\n\nFungsi:\nBPP menjadi tempat pertemuan penyuluh, petani, dan pelaku usaha. BPP juga berperan sebagai pusat data dan informasi, pusat gerakan pembangunan pertanian, pusat pembelajaran, pusat konsultasi agribisnis, dan pusat pengembangan jejaring kemitraan di tingkat kecamatan.",
        ];

        foreach ($draf as $kolom => $isi) {
            if (blank($profil->{$kolom})) {
                $profil->{$kolom} = $isi;
            }
        }

        $profil->save();
    }
}
