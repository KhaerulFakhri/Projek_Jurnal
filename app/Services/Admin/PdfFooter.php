<?php

namespace App\Services\Admin;

use Barryvdh\DomPDF\PDF as DomPdfInstance;
use Dompdf\Canvas;
use Dompdf\FontMetrics;

class PdfFooter
{
    public function apply(DomPdfInstance $pdf): DomPdfInstance
    {
        $pdf->getDomPDF()->setCallbacks([[
            'event' => 'end_document',
            'f' => static function (int $pageNumber, int $pageCount, Canvas $canvas, FontMetrics $fontMetrics): void {
                $font = $fontMetrics->getFont('helvetica');
                $fontSize = 7;
                $left = 36;
                $right = $canvas->get_width() - 36;
                $y = $canvas->get_height() - 24;
                $pageText = "Halaman {$pageNumber} dari {$pageCount}";

                $canvas->line($left, $y - 6, $right, $y - 6, [0.0, 0.41, 0.24], 0.8);
                $canvas->line($left, $y - 3, $right, $y - 3, [0.79, 0.59, 0.17], 0.35);
                $canvas->text(
                    $left,
                    $y,
                    'PT. Bank Syariah Indonesia, Tbk - Sistem Pendataan Pembiayaan Griya',
                    $font,
                    $fontSize,
                    [0.42, 0.47, 0.44]
                );
                $canvas->text(
                    $right - $fontMetrics->getTextWidth($pageText, $font, $fontSize),
                    $y,
                    $pageText,
                    $font,
                    $fontSize,
                    [0.42, 0.47, 0.44]
                );
            },
        ]]);

        return $pdf;
    }
}
