<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ExtensionWorker;
use App\Models\Profile;
use App\Models\Village;
use Illuminate\Database\Seeder;

/**
 * Isi awal Profil Kecamatan Routa dan Data Desa dari sumber yang bisa ditelusuri.
 * Hanya mengisi kolom yang MASIH KOSONG, jadi aman dijalankan ulang dan tidak menimpa isian admin.
 *
 * Catatan pembandingan sumber (Desember 2026):
 * - Pembentukan 2005: BPS "Kecamatan Routa Dalam Angka 2011", Perda Konawe No. 6/2005 (Wikidata), National Archaeology 2023.
 * - Desa: daftar BPS 2010 dan berita 2021-2026 menyebut 6 desa + 1 kelurahan. BPS 2019-2021 dan daftar kode
 *   Kemendagri mencatat 8 wilayah karena Desa Wiau dibentuk lewat Perda Konawe No. 1/2014. Wiau ikut dimasukkan,
 *   tetapi statusnya perlu dipastikan ke kantor kecamatan karena tidak muncul di berita penyaluran bantuan 2026.
 * - Ejaan "Puuwiwirano" dipakai BPS, daftar wilayah, dan berita. Bagan struktur BPP menulis "Puwiwirano".
 * - Luas: 2.469,81 km2 (BPS 2022), 2.188,58 km2 (BPS 2019), 2.090,04 km2 (tabel Konawe di Wikipedia bahasa Inggris,
 *   merujuk BPS). Dipakai 2.090 km2 karena angka BPS 2022 membuat total kabupaten melebihi 5.352,92 km2 versi BIG.
 * - Penduduk: 1.892 (SP2010), 2.211 (2018), 3.523 (Konawe Dalam Angka 2022), 4.197 (perkiraan pertengahan 2023).
 */
class RoutaContentSeeder extends Seeder
{
    private const DESA = [
        'Kelurahan Routa' => 'Satu-satunya kelurahan dan pusat pemerintahan Kecamatan Routa. Menurut BPS, inilah wilayah terluas di kecamatan, sekitar 544,64 km² atau 24,89 persen dari luas Routa.',
        'Lalomerui' => 'Desa yang dilalui Sungai Lalomerui. Penelitian tahun 2025 mencatat lahan ladang berpindah terluas di Routa ada di sini, sekitar 3.928 hektare.',
        'Parudongka' => 'Desa yang juga menjadi lokasi permukiman transmigrasi (UPT Parudongka). Lada adalah salah satu tanaman yang didampingi BPP di desa ini.',
        'Puuwiwirano' => 'Desa yang sebagian besar warganya hidup dari pertanian dan perkebunan. Sejak 2026 jalan sepanjang 2,87 km menghubungkannya dengan Desa Tanggola.',
        'Tanggola' => 'Desa tetangga Puuwiwirano. Penduduk kedua desa ini berjumlah lebih dari 800 jiwa dan umumnya bekerja di sektor pertanian dan perkebunan.',
        'Tirawonua' => 'Desa penghasil lada yang kebunnya didampingi BPP. Di desa ini juga ada sawah kelompok tani Mesa Penawa yang memakai air Kali Wuaki, dengan luas tambah tanam 25 hektare pada 2024.',
        'Walandawe' => 'Desa tua yang dikenal sebagai Wiwirano Motuo, pusat budaya masyarakat Tolaki di Routa. Di sekitarnya terdapat gua dan ceruk batu kapur peninggalan masa lalu.',
        'Wiau' => 'Desa yang dibentuk lewat Peraturan Daerah Kabupaten Konawe Nomor 1 Tahun 2014.',
    ];

    public function run(): void
    {
        $profile = Profile::firstOrCreate(['type' => 'kecamatan'], ['name' => 'Kecamatan Routa']);

        $text = [
            'description' => "Routa adalah kecamatan di bagian utara Kabupaten Konawe, Sulawesi Tenggara. Pusat pemerintahannya berada di Kelurahan Routa. Letaknya jauh dari ibu kota kabupaten di Unaaha, dekat perbatasan dengan Sulawesi Tengah dan Sulawesi Selatan.\n\n"
                ."Wilayahnya termasuk yang terluas di Konawe, tetapi penduduknya jarang. Warga hidup antara lain dari kebun, sawah, dan hasil hutan.\n\n"
                .'Sumber: BPS, Konawe Dalam Angka 2022. Adijaya dkk. (2025).',
            'history' => "Cerita yang hidup di masyarakat menghubungkan asal-usul warga Routa dengan Kerajaan Wiwirano, yang penduduk awalnya orang Tolaki. Orang Bugis kemudian datang untuk berdagang, sedangkan orang Toraja datang mencari getah damar. Walandawe dikenal sebagai pusat permukiman lama.\n\n"
                ."Secara pemerintahan, Routa resmi menjadi kecamatan pada tahun 2005 setelah dimekarkan dari Kecamatan Wiwirano. Desa Wiau menyusul dibentuk lewat Peraturan Daerah Kabupaten Konawe Nomor 1 Tahun 2014.\n\n"
                .'Sumber: Marzuki (2011) dalam Jurnal Academica FISIP Untad. BPS, Kecamatan Routa Dalam Angka 2011.',
            'geography' => "Luas Routa sekitar 2.090 km². Angka ini berbeda antarpublikasi dan bisa mencapai 2.470 km². Ketinggiannya sekitar 369 meter di atas permukaan laut.\n\n"
                ."Di sebelah selatan, Routa berbatasan dengan Kecamatan Abuki. Di bagian utara wilayahnya mendekati Danau Towuti serta perbatasan Sulawesi Tengah dan Sulawesi Selatan.\n\n"
                ."Routa terdiri dari 7 desa dan 1 kelurahan, dengan kode wilayah 74.02.23.\n\n"
                .'Sumber: BPS, Konawe Dalam Angka 2022. Tabel kecamatan Kabupaten Konawe di Wikipedia. Perda Kabupaten Konawe Nomor 7 Tahun 2012.',
            'environment' => "Bentang alam Routa banyak berupa perbukitan batu kapur dengan gua dan ceruk. Sungai utamanya adalah Wuaki (Lalindu), Lalomerui, dan Waworano. Ada pula Rawa Hiuhiuka seluas sekitar 3.800 hektare, tempat warga mencari ikan gabus.\n\n"
                ."Hutan masih penting bagi warga. Pohon damar tumbuh di sisi utara, terutama di sekitar Danau Towuti. Jalan menuju Routa sulit dilalui saat musim hujan, sehingga pengiriman pupuk, benih, dan hasil panen perlu direncanakan lebih awal.\n\n"
                .'Sumber: Adijaya dkk. (2025), Traditional Spatial Organization of the Tolaki Community in Routa District, DOI 10.37394/232032.2025.3.38.',
            'society' => "BPS mencatat penduduk Routa 3.523 jiwa dalam publikasi 2022, naik dari 1.892 jiwa pada Sensus Penduduk 2010. Kepadatannya hanya sekitar 3 jiwa per km².\n\n"
                ."Masyarakatnya beragam. Orang Tolaki hidup berdampingan dengan warga Bugis, Makassar, Toraja, Duri, dan Jawa. Kebiasaan bergotong royong masih terlihat, misalnya saat membuka lahan atau memperbaiki rumah.\n\n"
                .'Sumber: BPS, Sensus Penduduk 2010 dan Konawe Dalam Angka 2022. Marzuki (2011).',
            'agriculture_potential' => "Lada dan kakao adalah tanaman perkebunan utama di Routa. Pemberitaan tahun 2021 menyebut sekitar 500 hektare kebun lada sudah berproduksi dan 200 hektare lagi masih dalam pemeliharaan. BPP Routa saat ini mendampingi rehabilitasi tanaman lada, mulai dari lubang tanam, pupuk organik, sampai penyaluran bibit.\n\n"
                ."Padi sawah diusahakan antara lain di Desa Tirawonua. Pada September 2024, Routa menerima 3 unit pompa air ukuran 6 inci lewat program pompanisasi. Jagung dan cabai juga dikembangkan petani bersama penyuluh.\n\n"
                ."Tantangan utamanya adalah jarak, kondisi jalan, pasokan pupuk, dan pemasaran hasil panen.\n\n"
                .'Sumber: BSIP Sulawesi Tenggara (23 September 2024). Sultra Headline (18 Februari 2021). Dokumentasi BPP Routa.',
        ];

        foreach ($text as $field => $value) {
            if (blank($profile->{$field})) {
                $profile->{$field} = $value;
            }
        }
        $profile->save();

        $this->seedVillages();
        $this->linkActivities();

        // Ejaan bawaan versi lama. Nilai yang sudah diubah petugas tidak ikut terganti.
        ExtensionWorker::where('position', 'Progremer')->update(['position' => 'Programer']);
        ExtensionWorker::where('working_area', 'Penyuluh Desa Puwiwirano')->update(['working_area' => 'Penyuluh Desa Puuwiwirano']);
    }

    private function seedVillages(): void
    {
        if (Village::where('name', 'Puuwiwirano')->doesntExist()) {
            Village::where('name', 'Puwiwirano')->update(['name' => 'Puuwiwirano']);
        }

        foreach (self::DESA as $name => $description) {
            $village = Village::firstOrCreate(['name' => $name], ['description' => $description]);

            // Ganti teks sementara dari versi lama, biarkan tulisan petugas.
            if (blank($village->description) || preg_match('/Profil (?:desa )?belum diisi\.$/', $village->description)) {
                $village->update(['description' => $description]);
            }
        }
    }

    /** Album awal yang dibuat sebelum data desa ada belum punya desa. Pasangkan sekarang. */
    private function linkActivities(): void
    {
        foreach (KegiatanFotoSeeder::DESA_KEGIATAN as $title => $name) {
            Activity::where('title', $title)->whereNull('village_id')
                ->update(['village_id' => Village::where('name', $name)->value('id')]);
        }
    }
}
