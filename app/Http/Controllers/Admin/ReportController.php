<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Models\PengajuanPembiayaan;
use App\Services\Admin\DaftarFormulirReport;
use App\Services\Admin\PdfDaftarLaporan;
use App\Services\Admin\PdfFooter;
use App\Services\BsiLogo;
use App\Services\FormulirPembiayaanPdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Report & Tracking Status Pengajuan.
 *
 * SPECIFIKASI: rekapitulasi/list data nasabah beserta status pengajuannya
 * secara transparan, dikelompokkan menjadi dua kategori:
 *   - On Progress : masih berjalan / sedang diverifikasi
 *   - Selesai     : sudah beres (disetujui atau ditolak)
 *
 * Pengelompokan TIDAK disimpan sebagai kolom terpisah (single source of
 * truth = kolom `status`), tetapi diturunkan lewat enum
 * {@see StatusPengajuan::kategori()} sehingga mustahil tidak sinkron.
 */
class ReportController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $kategori = $this->kategoriValid($request->input('kategori'));

        $query = $this->queryDasar($request, $kategori);

        $pengajuans = $query
            ->with(['user' => fn ($q) => $q->withCount('slipGaji')])
            ->paginate(20)
            ->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        return view('admin.report.index', [
            'pengajuans' => $pengajuans,
            'kategori' => $kategori,
            'ringkasan' => $this->ringkasan(),
            'perStatus' => $this->rekapPerStatus(),
        ]);
    }

    /**
     * Unduh rekap sebagai CSV (dibuka di Excel).
     */
    public function export(Request $request): StreamedResponse
    {
        $kategori = $this->kategoriValid($request->input('kategori'));

        $rows = $this->queryDasar($request, $kategori)
            ->with(['user' => fn ($q) => $q->withCount('slipGaji')])
            ->get();

        $header = [
            'No. Formulir',
            'Nasabah',
            'No. KTP',
            'No. HP',
            'Email',
            'Alamat',
            'No. Rekening',
            'Produk',
            'Nilai Pembiayaan',
            'Status',
            'Kategori',
            'Slip Gaji',
            'Tanggal Pengajuan',
        ];

        $baris = $rows->map(fn ($p) => [
            $p->no_pengajuan,
            $p->user?->name ?? $p->nama_pemohon,
            $p->no_ktp_pemohon,
            $p->no_hp_pemohon,
            $p->email_pemohon,
            $p->alamat_ktp_pemohon,
            $p->no_rekening,
            $p->tujuan_pembiayaan,
            $p->nilai_pembiayaan,
            $p->statusLabel(),
            $p->kategoriStatusLabel(),
            $p->user?->slip_gaji_count ?? 0,
            ($p->submitted_at ?? $p->created_at)?->format('d-m-Y H:i'),
        ])->all();

        $namaFile = sprintf(
            'rekap-pengajuan-%s-%s.csv',
            $kategori ?? 'semua',
            now()->format('Ymd-His')
        );

        return response()->streamDownload(
            function () use ($header, $baris): void {
                $keluaran = fopen('php://output', 'wb');

                // BOM agar Excel membaca UTF-8 dengan benar.
                fwrite($keluaran, "\xEF\xBB\xBF");
                fputcsv($keluaran, $header, ';');

                foreach ($baris as $baris) {
                    fputcsv($keluaran, $baris, ';');
                }

                fclose($keluaran);
            },
            $namaFile,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }

    /**
     * Unduh daftar formulir sebagai PDF dengan filter yang sama seperti report.
     */
    public function exportPdf(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $kategori = $this->kategoriValid($request->input('kategori'));
        $rows = $this->queryDasar($request, $kategori)
            ->with(['user' => fn ($q) => $q->withCount('slipGaji')])
            ->get()
            ->values()
            ->map(fn (PengajuanPembiayaan $pengajuan): array => [
                'form' => $pengajuan->no_pengajuan ?: '-',
                'customer' => $pengajuan->user?->name ?? $pengajuan->nama_pemohon ?? '-',
                'product' => $pengajuan->tujuan_pembiayaan ?: '-',
                'amount' => formatRupiah($pengajuan->nilai_pembiayaan),
                'account' => $pengajuan->no_rekening
                    ? '•••• '.substr($pengajuan->no_rekening, -4)
                    : '-',
                'status' => $pengajuan->statusLabel(),
                'slips' => (string) ($pengajuan->user?->slip_gaji_count ?? 0),
                'date' => ($pengajuan->submitted_at ?? $pengajuan->created_at)?->format('d/m/Y') ?? '-',
            ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiFormulirNasabah'),
            __('report.subtitle'),
            [
                ['key' => 'form', 'label' => __('table.noFormulir')],
                ['key' => 'customer', 'label' => __('common.nasabah')],
                ['key' => 'product', 'label' => __('produk.griya')],
                ['key' => 'amount', 'label' => __('report.nilaiPembiayaan'), 'align' => 'right'],
                ['key' => 'account', 'label' => __('report.noRekening')],
                ['key' => 'status', 'label' => __('table.status')],
                ['key' => 'slips', 'label' => __('slipGaji.title'), 'align' => 'center'],
                ['key' => 'date', 'label' => __('table.tanggal'), 'align' => 'center'],
            ],
            $rows,
        )->download('laporan-data-pengajuan-'.now()->format('Ymd').'.pdf');
    }

    /**
     * Unduh daftar formulir dari halaman Data Formulir dengan filter aktif.
     */
    public function pdfDaftarFormulir(
        Request $request,
        DaftarFormulirReport $report,
        BsiLogo $logo,
        PdfFooter $footer,
    ) {
        $pengajuans = $report->rowsForPdf($request);
        $waktuCetak = now('Asia/Jakarta');
        $noLaporan = 'BSI/FM/'.$waktuCetak->format('Ymd').'/'.Str::upper(Str::random(6));

        $pdf = Pdf::loadView('admin.pengajuan.pdf-daftar', [
            'pengajuans' => $pengajuans,
            'noLaporan' => $noLaporan,
            'logoDataUri' => $report->logoDataUri($logo),
        ])
            ->setPaper('a4', 'portrait');
        $footer->apply($pdf);

        Log::info('Admin mencetak PDF daftar formulir.', [
            'jumlah_formulir' => $pengajuans->count(),
            'filter' => $request->only(['status', 'date_from', 'date_to']),
            'no_laporan' => $noLaporan,
            'user_id' => auth()->id(),
            'dicetak_pada' => $waktuCetak->toIso8601String(),
        ]);

        return $pdf->download('Daftar_Formulir_BSI_'.$waktuCetak->format('Ymd').'.pdf');
    }

    /**
     * Unduh satu formulir lengkap untuk Administrasi.
     */
    public function pdfFormulirItem(PengajuanPembiayaan $pengajuan, FormulirPembiayaanPdf $formulirPdf)
    {
        $pdf = $formulirPdf->buat($pengajuan);
        Log::info('Admin mencetak PDF formulir pembiayaan.', [
            'pengajuan_id' => $pengajuan->getKey(),
            'no_pengajuan' => $pengajuan->no_pengajuan,
            'user_id' => auth()->id(),
            'dicetak_pada' => now('Asia/Jakarta')->toIso8601String(),
        ]);

        $nomorFormulir = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $pengajuan->no_pengajuan);

        return $pdf->download("Formulir_Pembiayaan_Griya_{$nomorFormulir}.pdf");
    }

    /**
     * Query dasar yang dipakai bersama oleh halaman report & export,
     * sehingga hasil layar dan hasil file CSV selalu konsisten.
     */
    private function queryDasar(Request $request, ?string $kategori): Builder
    {
        $query = PengajuanPembiayaan::query()
            ->kategori($kategori)
            ->latest('submitted_at')
            ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('no_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('no_ktp_pemohon', 'like', "%{$search}%")
                    ->orWhere('no_rekening', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }

    /**
     * Angka-angka utama untuk kartu ringkasan.
     *
     * @return array<string, int|float>
     */
    private function ringkasan(): array
    {
        $base = fn () => PengajuanPembiayaan::query();

        $onProgress = (clone $base())->onProgress();
        $selesai = (clone $base())->selesai();

        return [
            'total' => (int) $base()->count(),
            'on_progress' => (int) $onProgress->count(),
            'selesai' => (int) $selesai->count(),
            'disetujui' => (int) $base()->where('status', StatusPengajuan::Disetujui->value)->count(),
            'ditolak' => (int) $base()->where('status', StatusPengajuan::Ditolak->value)->count(),
            'nilai_on_progress' => (float) ((clone $onProgress)->sum('nilai_pembiayaan') ?? 0),
            'nilai_selesai' => (float) ((clone $selesai)->sum('nilai_pembiayaan') ?? 0),
            'total_nilai' => (float) ($base()->sum('nilai_pembiayaan') ?? 0),
        ];
    }

    /**
     * Rekap jumlah pengajuan per status (untuk tabel mini di atas report).
     *
     * @return array<int, array{status: string, label: string, class: string, jumlah: int}>
     */
    private function rekapPerStatus(): array
    {
        $jumlah = PengajuanPembiayaan::query()
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $baris = [];

        foreach (StatusPengajuan::cases() as $status) {
            $baris[] = [
                'status' => $status->value,
                'label' => $status->label(),
                'class' => $status->badgeClass(),
                'jumlah' => (int) ($jumlah[$status->value] ?? 0),
            ];
        }

        return $baris;
    }

    private function kategoriValid(?string $kategori): ?string
    {
        return in_array($kategori, [
            StatusPengajuan::KATEGORI_ON_PROGRESS,
            StatusPengajuan::KATEGORI_SELESAI,
        ], true) ? $kategori : null;
    }
}
