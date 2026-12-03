<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE pengajuan_pembiayaan MODIFY tujuan_pembiayaan ENUM('BSI Griya', 'BSI KPR FLPP', 'BSI KPR Sejahtera Syariah') NULL");
        DB::statement("ALTER TABLE pengajuan_pembiayaan MODIFY pendidikan_pemohon ENUM('S3', 'S2', 'S1', 'D3', 'D2', 'D1', 'SMA', 'SMP', 'SD', 'Tidak Sekolah') NULL");
        DB::statement("ALTER TABLE pengajuan_pembiayaan MODIFY pendidikan_pasangan ENUM('S3', 'S2', 'S1', 'D3', 'D2', 'D1', 'SMA', 'SMP', 'SD', 'Tidak Sekolah') NULL");
    }

    public function down(): void
    {
        // The previous enum values were incompatible with the application forms.
    }
};
