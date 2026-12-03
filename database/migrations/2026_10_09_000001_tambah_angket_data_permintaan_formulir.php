<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Angket data terstruktur pada permintaan formulir.
 *
 * Administrasi tidak lagi hanya mengirim catatan bebas, tetapi dapat menyusun
 * daftar field kebutuhan data (seperti Google Form). Nasabah mengisi tiap
 * field, dan jawabannya disimpan sebagai snapshot berpasangan label -> jawaban.
 *
 * 1. `permintaan_data`: daftar field yang diminta Admin
 *    ([{ label: string, wajib: bool }, ...]).
 * 2. `jawaban_data`: jawaban Nasabah per field
 *    ([{ label: string, jawaban: string }, ...]).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaan_formulir', function (Blueprint $table) {
            $table->json('permintaan_data')->nullable()->after('catatan_admin');
            $table->json('jawaban_data')->nullable()->after('jawaban_nasabah');
        });
    }

    public function down(): void
    {
        Schema::table('permintaan_formulir', function (Blueprint $table) {
            $table->dropColumn(['permintaan_data', 'jawaban_data']);
        });
    }
};
