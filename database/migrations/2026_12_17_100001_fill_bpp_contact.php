<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Mengisi telepon dan email kantor BPP hanya jika masih kosong, agar isian admin tidak tertimpa.
    public function up(): void
    {
        foreach (['phone' => '+62 822-4838-6064', 'email' => 'bpprouta@gmail.com'] as $column => $value) {
            DB::table('profiles')
                ->where('type', 'bpp')
                ->where(fn ($q) => $q->whereNull($column)->orWhere($column, ''))
                ->update([$column => $value, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Sengaja kosong: kontak bisa saja sudah disunting admin.
    }
};
