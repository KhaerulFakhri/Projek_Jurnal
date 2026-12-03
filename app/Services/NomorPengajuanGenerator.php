<?php

namespace App\Services;

use App\Enums\ProdukPembiayaan;
use App\Models\PengajuanPembiayaan;
use Illuminate\Support\Facades\DB;

/**
 * Membuat nomor pengajuan unik, mis. BSI-GRIYA-2026-0007.
 *
 * Nomor urut diambil dari seluruh data (bukan hanya baris terakhir) agar
 * tetap aman ketika ada baris terhapus atau nomor lama berformat berbeda.
 */
class NomorPengajuanGenerator
{
    public function generate(ProdukPembiayaan $produk = ProdukPembiayaan::Griya): string
    {
        $tahun = now()->year;
        $prefix = $this->prefix($produk, $tahun);

        $urutan = DB::transaction(function () use ($prefix): int {
            $tertinggi = PengajuanPembiayaan::query()
                ->where('no_pengajuan', 'like', $prefix.'%')
                ->pluck('no_pengajuan')
                ->map(function (string $no) use ($prefix): int {
                    $suffix = (string) substr($no, strlen($prefix));

                    return ctype_digit($suffix) ? (int) $suffix : 0;
                })
                ->max() ?? 0;

            return $tertinggi + 1;
        });

        return $prefix.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }

    private function prefix(ProdukPembiayaan $produk, int $tahun): string
    {
        // Diturunkan dari `value` produk ("BSI Griya"), bukan dari nama enum
        // case, sehingga penamaan case tidak mengubah format nomor.
        // Brand "BSI" dibuang di sini karena sudah ditulis sebagai prefix.
        $tanpaBrand = preg_replace('/^BSI\s+/i', '', $produk->value) ?? $produk->value;
        $slug = strtoupper(str_replace(' ', '-', trim($tanpaBrand)));

        return 'BSI-'.$slug.'-'.$tahun.'-';
    }
}
