<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Metadata berkas (dokumen / foto) yang diunggah Nasabah.
 *
 * Isi file fisik disimpan pada disk privat (bukan `public`), sehingga
 * hanya dapat diunduh melalui route bersandi yang memeriksa kepemilikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas', function (Blueprint $table) {
            $table->id();

            // Pemilik berkas (nasabah).
            $table->foreignId('user_id')->constrained('pengguna')->cascadeOnDelete();

            // Berkas boleh dilampirkan ke pengajuan (opsional).
            $table->foreignId('formulir_id')->nullable()->constrained('formulir')->cascadeOnDelete();

            // Bila berkas ini merupakan jawaban atas sebuah permintaan
            // kekurangan. nullOnDelete agar berkas tetap ter-audit bila
            // permintaan dihapus admin.
            $table->foreignId('kekurangan_berkas_id')
                ->nullable()
                ->constrained('kekurangan_berkas')
                ->nullOnDelete();

            $table->string('nama_berkas', 255);
            $table->string('path', 255);
            $table->string('original_name', 255);
            $table->string('extension', 10);
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran_kb');
            $table->char('checksum', 64)->nullable();

            $table->foreignId('uploaded_by')->nullable()->constrained('pengguna')->nullOnDelete();

            $table->timestamps();

            $table->index('formulir_id');
            $table->index('kekurangan_berkas_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
