<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kaitkan akun portal nasabah (pengguna) dengan data formulir pemohon.
        Schema::table('formulir', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('created_by');
            $table->index('user_id');
        });

        // Kolom identitas akun nasabah di tabel pengguna (untuk pencocokan otomatis)
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('status');
            $table->string('no_hp', 255)->nullable()->after('nik');
        });

        // Draf BAST: tandai sekelompok BAST yang belum lengkap.
        Schema::table('bast', function (Blueprint $table) {
            $table->boolean('is_draft')->default(true)->after('pengajuan_id');
        });

        // Laporan koreksi / permintaan perubahan data dari nasabah
        Schema::create('laporan_koreksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('sumber', ['formulir', 'bast'])->default('formulir');
            $table->unsignedBigInteger('formulir_id')->nullable();
            $table->unsignedBigInteger('bast_id')->nullable();
            $table->text('catatan');
            $table->enum('status', ['baru', 'diproses', 'selesai', 'ditolak'])->default('baru');
            $table->text('respon')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_koreksi');

        Schema::table('bast', function (Blueprint $table) {
            $table->dropColumn('is_draft');
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn(['nik', 'no_hp']);
        });

        Schema::table('formulir', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
