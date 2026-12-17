<?php

return [
    // Kata kunci pencarian Google Maps. Ganti di .env dengan alamat/nama kantor BPP
    // (atau koordinat "lat,lng") setelah dipastikan, mis. ROUTA_MAPS_QUERY="BPP Routa, Konawe".
    'maps_query' => env('ROUTA_MAPS_QUERY', 'Kecamatan Routa, Kabupaten Konawe, Sulawesi Tenggara'),

    // Penerima notifikasi pesan masuk. Kosong = memakai email di Profil BPP.
    'notify_email' => env('CONTACT_NOTIFY_EMAIL'),

    // Folder kedua untuk salinan cadangan, sebaiknya di disk atau penyimpanan lain.
    'backup_copy_path' => env('BACKUP_COPY_PATH'),

    // Titik asal menuju Routa. Dipakai peta satelit, tabel waktu tempuh, dan Google Maps.
    // "key" harus sama dengan kunci di public/data/rute-routa.json.
    // "km" adalah perkiraan jarak jalan dari OSRM (data OpenStreetMap). Waktu tempuh dari BPP Routa.
    'origins' => [
        ['key' => 'unaaha', 'name' => 'Unaaha', 'note' => 'Ibu kota Kabupaten Konawe', 'query' => 'Unaaha, Konawe, Sulawesi Tenggara',
            'km' => 193, 'motor' => '7-8 jam', 'mobil' => '6-7 jam'],
        ['key' => 'kendari', 'name' => 'Kendari', 'note' => 'Ibu kota Provinsi Sulawesi Tenggara', 'query' => 'Kendari, Sulawesi Tenggara',
            'km' => 234, 'motor' => '8,5-9,5 jam', 'mobil' => '7,5-8,5 jam'],
        ['key' => 'kolaka', 'name' => 'Kolaka', 'note' => 'Kota pesisir barat Sulawesi Tenggara', 'query' => 'Kolaka, Sulawesi Tenggara',
            'km' => 293, 'motor' => '9-10 jam', 'mobil' => '8-9 jam'],
        ['key' => 'asera', 'name' => 'Asera', 'note' => 'Kabupaten Konawe Utara', 'query' => 'Asera, Konawe Utara, Sulawesi Tenggara',
            'km' => 119, 'motor' => '4 jam', 'mobil' => '4 jam'],
    ],
];
