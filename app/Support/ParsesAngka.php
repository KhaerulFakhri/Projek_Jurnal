<?php

namespace App\Support;

/**
 * Parsing input numerik yang diketik user dengan format Indonesia.
 *
 * Bank Shade: user sering mengetik "Rp 350.000.000" atau "1.250.000,50".
 * Nilai tersebut harus dinormalkan menjadi angka polos sebelum disimpan.
 */
trait ParsesAngka
{
    /**
     * Ubah input user menjadi string angka (tanpa pemisah ribuan).
     *
     * @param  bool  $desimal  true bila kolom berkoma (mis. penghasilan).
     */
    protected function parseAngka(mixed $value, bool $desimal = false): ?string
    {
        if ($value === null) {
            return null;
        }

        $s = trim((string) $value);

        if ($s === '') {
            return null;
        }

        $s = str_replace(['Rp', 'Rp.', 'rp', 'IDR', ' '], '', $s);

        $negatif = str_starts_with($s, '-');
        $s = ltrim($s, '-');

        // Format Indonesia: 1.234.567,89
        if (preg_match('/^\d{1,3}(\.\d{3})*(,\d+)?$/', $s)) {
            $s = str_replace(['.', ','], ['', '.'], $s);
        } elseif (preg_match('/^\d{1,3}(,\d{3})*(\.\d+)?$/', $s)) {
            // Format internasional: 1,234,567.89
            $s = str_replace([',', '.'], ['', ''], $s);
        } else {
            $s = preg_replace('/[^\d,.]/', '', $s) ?? '';
            $s = str_replace(',', '.', $s);
        }

        if ($s === '' || ! is_numeric($s)) {
            return null;
        }

        $result = $desimal ? number_format((float) $s, 2, '.', '') : number_format((float) $s, 0, '.', '');

        return $negatif ? '-'.$result : $result;
    }
}
