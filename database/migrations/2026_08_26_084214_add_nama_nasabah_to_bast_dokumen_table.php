<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bast_dokumen', function (Blueprint $table) {
            $table->string('nama_nasabah', 255)->nullable()->after('pengajuan_id');
            $table->dropForeign(['pengajuan_id']);
            $table->foreignId('pengajuan_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('bast_dokumen', function (Blueprint $table) {
            $table->dropColumn('nama_nasabah');
            $table->foreign('pengajuan_id')->references('id')->on('pengajuan_pembiayaan')->cascadeOnDelete();
        });
    }
};
