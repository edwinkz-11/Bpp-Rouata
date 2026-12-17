# Website BPP Routa

Sistem informasi untuk **Balai Penyuluhan Pertanian (BPP) Kecamatan Routa**. Proyek ini terdiri dari dua bagian: website publik untuk masyarakat dan petani, serta dashboard admin untuk petugas yang mengelola isinya. Dibangun dengan Laravel, Blade, dan Bootstrap, tanpa framework JavaScript tambahan.

![Beranda website publik](docs/screenshots/beranda.jpg)

## Isi proyek

### Website publik

| Halaman | Fungsi |
|---|---|
| Beranda | Ringkasan BPP, layanan utama, kegiatan terbaru, ikhtisar kecamatan, potensi, peta mini, berita, galeri |
| Profil Kecamatan | Gambaran umum, sejarah, geografis, lingkungan, masyarakat, potensi pertanian, daftar desa |
| Kegiatan Pertanian | Dokumentasi kegiatan dengan filter kategori, pencarian, dan foto yang bisa diperbesar |
| Potensi Pertanian | Daftar komoditas per kategori |
| Peta Wilayah | Lokasi Routa di Google Maps, peta rute satelit, dan perkiraan waktu tempuh |
| Berita | Berita yang ditulis BPP dan kabar terbaru dari situs Kementerian Pertanian |
| Tentang BPP | Profil, visi, misi, tugas dan fungsi, struktur organisasi, video tim |
| Informasi Publik | Dokumen unduhan, PPID, serta formulir kontak dan pengaduan |
| Lainnya | Pencarian situs, galeri dokumentasi, kebijakan privasi, sitemap dan robots |

### Dashboard admin

Alamat: `/admin`. Menu di sisi kiri dikelompokkan menjadi Utama, Konten, Data Wilayah, dan Sistem, dengan lencana jumlah pesan yang belum dibaca. Beranda dashboard menyapa petugas, menampilkan ringkasan data, kegiatan terbaru, statistik kunjungan, dan status pemetaan. Petugas dapat mengelola profil BPP dan kecamatan, data desa, kegiatan dan kategori, berita, dokumen, galeri, komoditas, titik peta dan jalur, data penyuluh, pesan masuk, pengaturan website, pengguna, serta melihat log aktivitas dan statistik kunjungan. Panduan pemakaian lengkap ada di [`docs/PANDUAN_ADMIN.md`](docs/PANDUAN_ADMIN.md).

![Dashboard admin](docs/screenshots/admin-dashboard.jpg)

## Tampilan

| | |
|---|---|
| ![Kegiatan](docs/screenshots/kegiatan.jpg) | ![Profil kecamatan](docs/screenshots/profil-kecamatan.jpg) |
| Kegiatan Pertanian | Profil Kecamatan |
| ![Tentang BPP](docs/screenshots/tentang-bpp.jpg) | ![Kontak](docs/screenshots/kontak.jpg) |
| Tentang BPP | Kontak dan Pengaduan |
| ![Daftar kegiatan admin](docs/screenshots/admin-kegiatan.jpg) | ![Form kegiatan admin](docs/screenshots/admin-form-kegiatan.jpg) |
| Admin: daftar kegiatan | Admin: form kegiatan |

Tampilan responsif untuk ponsel. Di dashboard admin, tabel otomatis berubah menjadi kartu agar mudah dibaca di layar kecil.

<img src="docs/screenshots/beranda-mobile.jpg" alt="Beranda di ponsel" width="240"> <img src="docs/screenshots/admin-mobile.jpg" alt="Daftar kegiatan admin di ponsel" width="240">

Halaman login admin:

<img src="docs/screenshots/admin-login.jpg" alt="Login admin" width="520">

## Teknologi

- Laravel 12 dan PHP 8.2 atau lebih baru
- Blade, Bootstrap 5.3, JavaScript murni (aset dihosting lokal, tanpa CDN)
- MySQL 8 atau MariaDB 10.6 (SQLite dipakai untuk tes otomatis)
- Leaflet, citra Esri, dan Google Maps untuk peta rute, serta OpenStreetMap untuk peta di dashboard
- Docker dan GitHub Actions untuk pengembangan dan pengujian

## Menjalankan di komputer sendiri

Kebutuhan: PHP 8.2+ dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `gd`; Composer 2; MySQL atau MariaDB.

```bash
git clone https://github.com/edwinkz-11/Bpp-Rouata.git
cd Bpp-Rouata
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong, lalu isi pengaturan database di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Untuk akun admin pertama, tambahkan `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`. Bila `ADMIN_PASSWORD` dikosongkan, seeder membuat kata sandi acak dan menampilkannya sekali di terminal.

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

`--seed` mengisi akun admin, profil kecamatan, desa, komoditas, profil BPP, penyuluh, dan album kegiatan. Untuk situs yang sudah berjalan, isi konten yang masih kosong tanpa menyentuh isian petugas dengan `php artisan db:seed --class=KontenRoutaSeeder`.

Website publik ada di `http://127.0.0.1:8000` dan login admin di `http://127.0.0.1:8000/admin/login`. Jalankan `migrate --seed` sebelum `config:cache`, karena seeder membaca `.env`.

### Dengan Docker

```bash
docker compose up --build
```

Sebelum dipakai, ubah kredensial contoh di `docker-compose.yml`. Pengaturan itu hanya untuk pengembangan lokal.

## Peran dan hak akses

| Kemampuan | Admin | Editor |
|---|---|---|
| Kelola profil, kegiatan, berita, galeri, komoditas, peta | Ya | Ya |
| Ubah dan hapus data milik orang lain | Ya | Tidak |
| Ubah data awal yang belum punya pemilik | Ya | Ya |
| Pengaturan website dan manajemen pengguna | Ya | Tidak |
| Log aktivitas | Ya | Tidak |

Tidak ada pendaftaran publik. Akun baru dibuat oleh Admin lewat menu Manajemen Pengguna.

## Keamanan

- Login dibatasi jumlah percobaannya per alamat IP, kata sandi di-hash, dan semua formulir dilindungi CSRF
- Header keamanan (CSP, X-Frame-Options, nosniff, Referrer-Policy, HSTS saat HTTPS)
- Halaman admin tidak disimpan di cache dan tidak diindeks mesin pencari
- Unggahan foto divalidasi dari isi file, diganti nama acak, dan dikonversi ke WebP
- Formulir kontak memakai honeypot dan pembatasan laju
- Statistik kunjungan tidak menyimpan alamat IP maupun cookie pelacak

## Pengujian

```bash
php artisan test
```

Suite berisi 131 tes yang mencakup halaman publik, autentikasi, keamanan admin, unggahan gambar, pencarian, SEO, serta struktur tampilan beranda dan dashboard admin. Tes yang sama berjalan otomatis di GitHub Actions.

## Struktur folder

```
app/Http/Controllers/Web      halaman publik
app/Http/Controllers/Admin    dashboard dan CRUD
app/Http/Middleware           peran, header keamanan, pencatat kunjungan
app/Models                    model Eloquent
app/Services                  pengolah gambar, pengambil berita Kementan
config/                       routa.php, security.php, kementan.php
database/                     migrasi, seeder, SQL
resources/views               layouts, partials, web, admin
public/css, public/js         gaya (site.css untuk publik, admin.css untuk dashboard) dan skrip, termasuk skrip peta
docs/                         panduan admin dan screenshot
tests/                        tes fitur dan unit
```

## Berita dari situs Kementan

Beranda dan halaman Berita menampilkan judul, tanggal, gambar sampul, dan tautan berita dari pertanian.go.id. Isi berita dibaca di situs sumbernya. Hasil disimpan sementara selama 3 jam. Fitur ini dapat dimatikan dengan `KEMENTAN_NEWS_ENABLED=false`, dan server perlu akses internet keluar untuk memakainya.

## Penerapan di server

- Atur `APP_ENV=production`, `APP_DEBUG=false`, dan aktifkan HTTPS
- Jalankan `php artisan config:cache route:cache view:cache`
- Arahkan document root ke folder `public/`
- Aktifkan cron `php artisan schedule:run` setiap menit untuk cadangan database harian serta foto dan dokumen mingguan (butuh ekstensi PHP `zip`)
- Isi `BACKUP_COPY_PATH` dengan folder di disk lain agar cadangan tidak hanya ada di satu server
- Isi pengaturan `MAIL_*` agar petugas menerima email saat ada pesan masuk
- Contoh konfigurasi produksi ada di `.env.production.example`
- Cadangkan database dan folder `storage/app/public/` secara berkala

## Tampilan dan aksesibilitas

- Warna identitas: hijau tua `#14532D` dan `#15803D` dengan aksen kuning `#FACC15`, dipakai sama di website dan dashboard
- Halaman memakai teks sebagai penanda (nomor, label, tombol bertulisan) dan tidak memakai ikon dekoratif. Penanda pada peta publik tetap memakai ikon karena fungsinya sebagai simbol kategori lokasi
- Semua kolom pencarian dan filter di dashboard memiliki label untuk pembaca layar
- Gerak animasi dimatikan otomatis bagi pengguna yang mengaktifkan pengurangan gerak di perangkatnya

## Catatan konten

Foto dokumentasi dan data kegiatan diunggah dan dikelola petugas lewat dashboard. Sumber data wilayah dicatat di `database/seeders/RoutaContentSeeder.php`. Visi, misi, dan profil BPP masih berupa draf yang perlu disetujui instansi sebelum dipublikasikan. Foto komoditas dari Wikimedia Commons bersifat ilustrasi sementara sampai diganti foto lapangan.
