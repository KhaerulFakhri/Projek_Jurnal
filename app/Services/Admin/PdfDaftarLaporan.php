<?php

namespace App\Services\Admin;

use App\Services\BsiLogo;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use Illuminate\Support\Str;

class PdfDaftarLaporan
{
    public function __construct(private readonly BsiLogo $logo) {}

    /**
     * @param  array<int, array{key: string, label: string, align?: string}>  $columns
     * @param  iterable<int, array<string, mixed>>  $rows
     */
    public function buat(
        string $judul,
        string $deskripsi,
        array $columns,
        iterable $rows,
    ): DomPdfInstance {
        $waktuCetak = now('Asia/Jakarta');
        $noLaporan = 'BSI/RPT/'.$waktuCetak->format('Ymd').'/'.Str::upper(Str::random(6));
        $rows = collect($rows)->values();

        $pdf = Pdf::loadView('admin.reports.pdf-daftar', [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'columns' => $columns,
            'rows' => $rows,
            'noLaporan' => $noLaporan,
            'logoDataUri' => $this->logo->dataUri(),
        ])->setPaper('a4', 'portrait');

        return app(PdfFooter::class)->apply($pdf);
    }
}
