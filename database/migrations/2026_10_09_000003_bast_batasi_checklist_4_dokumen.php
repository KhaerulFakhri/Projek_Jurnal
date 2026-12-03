<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Checklist BAST disederhanakan menjadi 4 dokumen pribadi:
 * Formulir Pembiayaan, KTP, KK, dan Slip Gaji.
 *
 * Hapus baris BAST lama yang bukan bagian dari daftar baru supaya
 * halaman Nasabah & Administrasi tidak lagi menampilkan dokumen yang
 * sudah tidak digunakan.
 */
return new class extends Migration
{
    public function up(): void
    {
        $barisTerhapus = DB::table('bast')
            ->whereNotIn('nama_dokumen', App\Models\BastDokumen::BAST_ITEMS)
            ->delete();

        logger()->info('BAST: hapus dokumen lama di luar checklist baru.', [
            'baris' => $barisTerhapus,
        ]);
    }

    public function down(): void
    {
        // Tidak bisa memulihkan baris yang sudah dihapus.
    }
};