<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Mengisi alamat kantor BPP hanya jika masih kosong, agar isian admin tidak tertimpa.
    public function up(): void
    {
        DB::table('profiles')
            ->where('type', 'bpp')
            ->where(fn ($q) => $q->whereNull('address')->orWhere('address', ''))
            ->update(['address' => 'Jl. Poros Trans Sulawesi', 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Sengaja kosong: alamat bisa saja sudah disunting admin.
    }
};
