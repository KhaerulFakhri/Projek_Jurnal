<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Permintaan formulir pembiayaan (Nasabah -> Administrasi) + foto profil.
 *
 * 1. Tabel `pengguna` bertambah kolom `foto_profil` (path pada disk publik).
 * 2. Tabel `permintaan_formulir` menjadi antrean permintaan Nasabah:
 *    Nasabah mengajukan permintaan, Administrasi dapat meminta data
 *    tambahan (lalu Nasabah menjawab) sebelum formulir benar-benar dibuat.
 *    Setelah formulir jadi, permintaan ditautkan ke record `formulir`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('foto_profil', 255)->nullable()->after('no_hp');
        });

        Schema::create('permintaan_formulir', function (Blueprint $table) {
            $table->id();
            $table->string('no_permintaan', 30)->unique();
            $table->foreignId('user_id')->constrained('pengguna')->cascadeOnDelete();

            $table->enum('status', [
                'menunggu', 'data_diminta', 'data_dikirim', 'selesai', 'ditolak',
            ])->default('menunggu');

            // Keperluan Nasabah saat mengajukan permintaan.
            $table->text('keperluan')->nullable();
            // Permintaan data tambahan dari Administrasi (juga dipakai saat menolak).
            $table->text('catatan_admin')->nullable();
            // Jawaban Nasabah atas permintaan data tambahan.
            $table->text('jawaban_nasabah')->nullable();

            // Hasil akhir: formulir yang dibuat Administrasi dari permintaan ini.
            $table->foreignId('formulir_id')->nullable()->constrained('formulir')->nullOnDelete();
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_formulir');

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
