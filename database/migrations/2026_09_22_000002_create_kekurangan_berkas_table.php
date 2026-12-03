<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Permintaan kekurangan data/berkas yang dibuat ADMIN untuk NASABAH.
 *
 * Arah data: Admin (created_by) -> Nasabah (user_id).
 * Berbeda dengan tabel `laporan_koreksi` yang arahnya Nasabah -> Admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kekurangan_berkas', function (Blueprint $table) {
            $table->id();

            // Konteks pengajuan yang bermasalah.
            $table->foreignId('formulir_id')->constrained('formulir')->cascadeOnDelete();

            // Pemilik duties: nasabah yang harus melengkapi.
            $table->foreignId('user_id')->constrained('pengguna')->cascadeOnDelete();

            $table->string('nama_berkas', 255);
            $table->enum('kategori', ['data', 'dokumen', 'foto'])->default('dokumen');
            $table->text('instruksi');

            // Tenggat pelunasan (opsional).
            $table->date('tenggat')->nullable();

            $table->enum('status', ['menunggu', 'menunggu_verifikasi', 'diterima', 'ditolak'])
                ->default('menunggu');

            // Jejak audit.
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verifikasi_catatan')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['formulir_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kekurangan_berkas');
    }
};
