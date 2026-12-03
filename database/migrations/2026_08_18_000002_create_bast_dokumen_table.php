<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bast_dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_pembiayaan')->cascadeOnDelete();
            $table->string('nama_dokumen', 255);
            $table->enum('status', ['Ada', 'Tidak Ada'])->default('Tidak Ada');
            $table->date('tanggal_penerimaan')->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            $table->unique(['pengajuan_id', 'nama_dokumen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bast_dokumen');
    }
};
