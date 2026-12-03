<?php

if (! function_exists('formatRupiah')) {
    /**
     * Format nilai mata uang ke gaya Indonesia.
     *
     * 250000000.0 => "Rp 250.000.000"
     *
     * @param  float|int|string|null  $nilai
     * @param  bool  $denganPrefix  Tampilkan prefix "Rp ".
     */
    function formatRupiah($nilai, bool $denganPrefix = true): string
    {
        $angka = number_format((float) ($nilai ?? 0), 0, ',', '.');

        return $denganPrefix ? 'Rp '.$angka : $angka;
    }
}

if (! function_exists('formatRingkasRupiah')) {
    /**
     * Versi ringkas untuk kartu statistik, mis. "Rp 1,2 M" atau "Rp 850 jt".
     *
     * @param  float|int|string|null  $nilai
     */
    function formatRingkasRupiah($nilai): string
    {
        $nilai = (float) ($nilai ?? 0);
        $abs = abs($nilai);

        return match (true) {
            $abs >= 1_000_000_000 => 'Rp '.number_format($nilai / 1_000_000_000, 1, ',', '.').' M',
            $abs >= 1_000_000 => 'Rp '.number_format($nilai / 1_000_000, 1, ',', '.').' jt',
            $abs >= 1_000 => 'Rp '.number_format($nilai / 1_000, 0, ',', '.').' rb',
            default => 'Rp '.number_format($nilai, 0, ',', '.'),
        };
    }
}

if (! function_exists('inisialNama')) {
    /**
     * Inisial untuk avatar, mis. "Budi Santoso" => "BS".
     */
    function inisialNama(?string $nama): string
    {
        $kata = preg_split('/\s+/', trim((string) $nama)) ?: [];
        $kata = array_values(array_filter($kata));

        if ($kata === []) {
            return '?';
        }

        $awal = mb_substr($kata[0], 0, 1);

        if (count($kata) > 1) {
            $awal .= mb_substr(end($kata), 0, 1);
        }

        return mb_strtoupper($awal);
    }
}

if (! function_exists('potongTeks')) {
    /**
     * Potong teks panjang dengan elipsis.
     */
    function potongTeks(?string $teks, int $panjang = 60, string $akhir = '...'): string
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return '-';
        }

        return mb_strlen($teks) <= $panjang
            ? $teks
            : rtrim(mb_substr($teks, 0, $panjang)).$akhir;
    }
}
