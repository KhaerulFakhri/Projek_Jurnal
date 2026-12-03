<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengajuan_pembiayaan') && ! Schema::hasTable('formulir')) {
            Schema::rename('pengajuan_pembiayaan', 'formulir');
        }

        if (Schema::hasTable('bast_dokumen') && ! Schema::hasTable('bast')) {
            Schema::rename('bast_dokumen', 'bast');
        }

        Schema::dropIfExists('nasabah');

        if (Schema::hasTable('peran')) {
            DB::table('peran')->where('nama_role', 'nasabah')->delete();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bast') && ! Schema::hasTable('bast_dokumen')) {
            Schema::rename('bast', 'bast_dokumen');
        }

        if (Schema::hasTable('formulir') && ! Schema::hasTable('pengajuan_pembiayaan')) {
            Schema::rename('formulir', 'pengajuan_pembiayaan');
        }
    }
};
