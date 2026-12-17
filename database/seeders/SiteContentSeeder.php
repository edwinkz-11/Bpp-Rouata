<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // Identitas dan kontak resmi BPP Routa.
        Profile::firstOrCreate(['type' => 'bpp'], [
            'name' => 'BPP Routa',
            'institution_name' => 'Balai Penyuluhan Pertanian Kecamatan Routa',
            'address' => 'Jl. Poros Trans Sulawesi',
            'phone' => '+62 822-4838-6064', // telepon sekaligus WhatsApp
            'email' => 'bpprouta@gmail.com',
        ]);

        Profile::firstOrCreate(['type' => 'kecamatan'], [
            'name' => 'Kecamatan Routa',
        ]);

        $defaults = [
            'slogan' => 'Membangun Pertanian Routa yang Maju, Mandiri, dan Berkelanjutan.',
            'instagram_url' => 'https://www.instagram.com/bpp.routa/',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::where('key', $key)->doesntExist()) {
                Setting::put($key, $value);
            }
        }
    }
}
