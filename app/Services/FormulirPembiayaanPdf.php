<?php

namespace App\Services;

use App\Models\PengajuanPembiayaan;
use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use Dompdf\Canvas;
use Dompdf\FontMetrics;

class FormulirPembiayaanPdf
{
    public function __construct(private readonly BsiLogo $logo) {}

    public function buat(PengajuanPembiayaan $pengajuan): DomPdfInstance
    {
        $pengajuan->loadMissing('user');

        // Metadata cetak memakai zona waktu WIB dan nama pengguna yang sedang
        // mencetak. Karakter non-ASCII dibuang karena font Helvetica DomPDF
        // hanya mendukung WinAnsi.
        $namaPencetak = preg_replace('/[^\x20-\x7E]/', '', (string) (auth()->user()?->name ?? 'Sistem')) ?: 'Sistem';
        $metadataCetak = 'DICETAK OLEH: '.$namaPencetak.' | '.now('Asia/Jakarta')->format('d/m/Y H:i').' WIB';

        $pdf = PdfFacade::loadView('branch-manager.reports.pdf-formulir-item', [
            'pengajuan' => $pengajuan,
            'logoDataUri' => $this->logo->dataUri(),
        ])->setPaper('a4', 'portrait');

        $pdf->getDomPDF()->setCallbacks([[
            'event' => 'end_document',
            'f' => static function (int $pageNumber, int $pageCount, Canvas $canvas, FontMetrics $fontMetrics) use ($metadataCetak): void {
                $font = $fontMetrics->getFont('helvetica');
                $fontSize = 6;
                $left = 45;
                $right = $canvas->get_width() - 45;
                $y = $canvas->get_height() - 30;
                $color = [0.49, 0.54, 0.51];
                $pageText = "Halaman {$pageNumber} dari {$pageCount}";

                $canvas->line($left, $y - 6, $right, $y - 6, [0.84, 0.88, 0.85], 0.5);
                $canvas->text($left, $y, 'PT. Bank Syariah Indonesia, Tbk - Formulir Pembiayaan Griya', $font, $fontSize, $color);
                $canvas->text(
                    $right - $fontMetrics->getTextWidth($pageText, $font, $fontSize),
                    $y,
                    $pageText,
                    $font,
                    $fontSize,
                    $color
                );

                if ($pageNumber === $pageCount) {
                    $canvas->text($left, $y + 9, $metadataCetak, $font, $fontSize - 0.5, $color);
                }
            },
        ]]);

        return $pdf;
    }
}
