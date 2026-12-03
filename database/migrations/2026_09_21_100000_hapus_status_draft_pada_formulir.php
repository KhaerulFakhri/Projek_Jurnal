<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Mode draf pada Formulir dihapus. Seluruh formulir yang masih berstatus
        // 'draft' dikonversi menjadi 'diajukan' agar tercatat di data master/utama.
        DB::table('formulir')
            ->where('status', 'draft')
            ->update([
                'status' => 'diajukan',
                'submitted_at' => DB::raw('COALESCE(submitted_at, CURRENT_TIMESTAMP)'),
            ]);
    }

    public function down(): void
    {
        // Tidak ada pembalikan yang aman; data draft lama sudah dianggap final.
    }
};
