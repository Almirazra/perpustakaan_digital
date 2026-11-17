<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Longgarkan dulu jadi VARCHAR supaya nilai lama tidak hilang
        DB::statement("ALTER TABLE dendas MODIFY status_bayar VARCHAR(20) NOT NULL DEFAULT 'belum_bayar'");

        // 2. Rapikan nilai lama ke dua nilai baku
        DB::table('dendas')
            ->whereIn('status_bayar', ['sudah_bayar', 'sudah bayar', 'Lunas', 'dibayar'])
            ->update(['status_bayar' => 'lunas']);

        DB::table('dendas')
            ->where('status_bayar', '!=', 'lunas')
            ->update(['status_bayar' => 'belum_bayar']);

        // 3. Kunci kembali jadi ENUM dengan nilai yang dipakai controller
        DB::statement("ALTER TABLE dendas MODIFY status_bayar ENUM('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE dendas MODIFY status_bayar VARCHAR(20) NOT NULL DEFAULT 'belum_bayar'");
    }
};
