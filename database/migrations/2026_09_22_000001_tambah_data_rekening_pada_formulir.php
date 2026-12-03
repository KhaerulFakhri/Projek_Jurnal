<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan data rekening yang dikelola mandiri oleh Nasabah.
 *
 * Kolom ini tidak ada pada tabel `formulir` sebelumnya, padahal data
 * rekening wajib diisi/diedit sendiri oleh pemohon (lihat user story
 * "Pembaruan Data Diri": Alamat, Nomor Rekening, dll).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formulir', function (Blueprint $table) {
            $table->string('no_rekening', 50)->nullable()->after('nilai_pembiayaan');
            $table->string('atas_nama_rekening', 255)->nullable()->after('no_rekening');
            $table->string('bank_pemb_cair', 255)->nullable()->after('atas_nama_rekening');
        });
    }

    public function down(): void
    {
        Schema::table('formulir', function (Blueprint $table) {
            $table->dropColumn(['no_rekening', 'atas_nama_rekening', 'bank_pemb_cair']);
        });
    }
};
