<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BAST kini menjadi daftar dokumen pribadi nasabah (KTP, KK, slip gaji, dll)
 * yang diunggah Nasabah dan diverifikasi Administrasi.
 *
 * 1. Tabel `bast` menyimpan berkas yang diunggah, status verifikasinya, dan
 *    catatan admin per dokumen.
 * 2. Tabel `kekurangan_berkas` boleh merujuk ke satu baris BAST (`bast_id`)
 *    supaya permintaan kelengkapan jelas menunjuk dokumen mana yang kurang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bast', function (Blueprint $table) {
            $table->foreignId('berkas_id')->nullable()->after('pengajuan_id')
                ->constrained('berkas')->nullOnDelete();

            // belum | menunggu | diterima | ditolak
            $table->string('status_verifikasi', 20)->default('belum')->after('status');
            $table->timestamp('uploaded_at')->nullable()->after('status_verifikasi');
            $table->text('catatan_admin')->nullable()->after('keterangan');
        });

        Schema::table('kekurangan_berkas', function (Blueprint $table) {
            $table->foreignId('bast_id')->nullable()->after('formulir_id')
                ->constrained('bast')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kekurangan_berkas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bast_id');
        });

        Schema::table('bast', function (Blueprint $table) {
            $table->dropConstrainedForeignId('berkas_id');
            $table->dropColumn(['status_verifikasi', 'uploaded_at', 'catatan_admin']);
        });
    }
};
