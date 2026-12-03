<?php

namespace App\Enums;

/**
 * Produk pembiayaan yang tersedia pada formulir.
 *
 * Portal Nasabah (formulir mandiri) membuka satu produk: BSI Griya.
 * Nilai ini harus sama persis dengan nilai enum pada kolom
 * `formulir.tujuan_pembiayaan`. Produk KPR FLPP dan KPR Sejahtera Syariah
 * telah dihapus, sehingga tidak ada lagi produk selain BSI Griya di mana pun
 * (formulir Nasabah maupun input staff Administrasi).
 *
 * Catatan: kolom `formulir.tujuan_pembiayaan` di database masih ENUM 3 nilai
 * dan masih menyimpan 1 baris legacy 'BSI KPR FLPP'. Nilai legacy itu tetap
 * bisa ditampilkan pada halaman detail, tapi tidak bisa dipilih lagi.
 */
enum ProdukPembiayaan: string
{
    case Griya = 'BSI Griya';

    public function label(): string
    {
        return __('produk.griya');
    }

    /**
     * Deskripsi singkat produk untuk ditampilkan di kop formulir.
     */
    public function keterangan(): string
    {
        return __('produk.griyaDesc');
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $p) => $p->value, self::cases());
    }

    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            fn (array $carry, self $p) => $carry + [$p->value => $p->label()],
            []
        );
    }
}
