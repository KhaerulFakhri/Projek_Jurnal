<?php

namespace App\Http\Controllers\BranchManager;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\Berkas;
use App\Models\LaporanKoreksi;
use App\Models\PengajuanPembiayaan;
use App\Models\SlipGaji;
use App\Services\Admin\PdfDaftarLaporan;
use App\Services\Admin\PdfFooter;
use App\Services\BsiLogo;
use App\Services\FormulirPembiayaanPdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = $this->queryPengajuan($request);
        $pengajuans = (clone $query)->latest()->paginate(20)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        $summary = [
            'total' => $pengajuans->total(),
            'disetujui' => (clone $query)->where('status', 'disetujui')->count(),
            'ditolak' => (clone $query)->where('status', 'ditolak')->count(),
            'diproses' => (clone $query)->where('status', 'diproses')->count(),
            'total_nilai' => (clone $query)->sum('nilai_pembiayaan'),
        ];

        return view('branch-manager.reports.index', compact('pengajuans', 'summary'));
    }

    public function bastIndex(Request $request): View
    {
        $bastQuery = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->selectRaw('MIN(id) as first_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) as complete")
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->orderByDesc(DB::raw('MAX(created_at)'));

        if ($search = $request->input('search')) {
            $bastQuery->where('nama_nasabah', 'like', "%{$search}%");
        }

        $bastGroups = $bastQuery->get();

        $noFormulirMap = PengajuanPembiayaan::whereIn(
            'id',
            $bastGroups->pluck('pengajuan_id')->filter()->unique()
        )->pluck('no_pengajuan', 'id');

        $bastSummary = [
            'total' => $bastGroups->count(),
            'complete' => $bastGroups->filter(fn ($g) => $g->total > 0 && (int) $g->complete >= (int) $g->total)->count(),
            'partial' => $bastGroups->filter(fn ($g) => (int) $g->complete > 0 && (int) $g->complete < (int) $g->total)->count(),
            'empty' => $bastGroups->filter(fn ($g) => (int) $g->complete <= 0)->count(),
            'total_dokumen' => (int) $bastGroups->sum('total'),
            'dokumen_ada' => (int) $bastGroups->sum('complete'),
        ];

        return view('branch-manager.reports.bast', compact('bastGroups', 'noFormulirMap', 'bastSummary'));
    }

    public function koreksiIndex(Request $request): View|RedirectResponse
    {
        $query = LaporanKoreksi::with(['user', 'formulir', 'bast'])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('formulir', fn (Builder $formulir) => $formulir->where('no_pengajuan', 'like', "%{$search}%"));
            });
        }

        $laporans = $query->paginate(15)->withQueryString();
        if ($laporans->currentPage() > $laporans->lastPage()) {
            return redirect()->to($laporans->url(1));
        }

        return view('branch-manager.reports.koreksi', [
            'laporans' => $laporans,
            'totalBaru' => LaporanKoreksi::where('status', 'baru')->count(),
        ]);
    }

    public function berkasIndex(Request $request): View|RedirectResponse
    {
        $search = $request->input('search');
        $groups = Berkas::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('MAX(created_at) as last_uploaded')
            ->whereNotNull('user_id')
            ->when($search, function (Builder $query, string $term): void {
                $query->whereHas('user', fn (Builder $user) => $user
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('no_rekening', 'like', "%{$term}%"));
            })
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('last_uploaded')
            ->paginate(15)
            ->withQueryString();

        if ($groups->currentPage() > $groups->lastPage()) {
            return redirect()->to($groups->url(1));
        }

        return view('branch-manager.reports.berkas', [
            'groups' => $groups,
            'ringkasan' => [
                'total' => Berkas::count(),
                'nasabah' => Berkas::whereNotNull('user_id')->distinct()->count('user_id'),
            ],
        ]);
    }

    public function slipGajiIndex(Request $request): View|RedirectResponse
    {
        $query = SlipGaji::query()
            ->with(['user', 'berkas'])
            ->latest('periode')
            ->latest('id');
        $this->filterSlipGaji($query, $request);

        $slipGaji = $query->paginate(15)->withQueryString();
        if ($slipGaji->currentPage() > $slipGaji->lastPage()) {
            return redirect()->to($slipGaji->url(1));
        }

        return view('branch-manager.reports.slip-gaji', [
            'slipGaji' => $slipGaji,
            'totalSlipGaji' => SlipGaji::count(),
            'totalFoto' => SlipGaji::whereHas('berkas', fn (Builder $berkas) => $berkas
                ->whereIn('extension', Berkas::EXTENSI_FOTO))->count(),
            'totalBulanIni' => SlipGaji::where('periode', '>=', now()->startOfMonth()->toDateString())->count(),
            'nasabahPengirim' => SlipGaji::distinct()->count('user_id'),
        ]);
    }

    public function reportPengajuanIndex(Request $request): View|RedirectResponse
    {
        $kategori = StatusPengajuan::nilaiDariKategori($request->input('kategori')) ? $request->input('kategori') : null;
        $query = $this->queryPengajuan($request);
        if ($kategori) {
            $query->whereIn('status', StatusPengajuan::nilaiDariKategori($kategori));
        }

        $pengajuans = $query->with(['user' => fn ($user) => $user->withCount('slipGaji')])
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        $base = PengajuanPembiayaan::query();
        $onProgress = (clone $base)->whereIn('status', StatusPengajuan::onProgress());
        $selesai = (clone $base)->whereIn('status', StatusPengajuan::selesai());
        $ringkasan = [
            'total' => (int) $base->count(),
            'on_progress' => (int) $onProgress->count(),
            'selesai' => (int) $selesai->count(),
            'nilai_on_progress' => (float) ((clone $onProgress)->sum('nilai_pembiayaan') ?? 0),
            'nilai_selesai' => (float) ((clone $selesai)->sum('nilai_pembiayaan') ?? 0),
            'total_nilai' => (float) ($base->sum('nilai_pembiayaan') ?? 0),
        ];

        $jumlahPerStatus = $base->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $perStatus = collect(StatusPengajuan::cases())->map(fn (StatusPengajuan $status): array => [
            'label' => $status->label(),
            'class' => $status->badgeClass(),
            'jumlah' => (int) ($jumlahPerStatus[$status->value] ?? 0),
        ]);

        return view('branch-manager.reports.report-pengajuan', compact('pengajuans', 'kategori', 'ringkasan', 'perStatus'));
    }

    public function cetakPdfFormulir(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $rows = $this->queryPengajuan($request)
            ->with(['user' => fn ($query) => $query->withCount('slipGaji')])
            ->latest()
            ->get()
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
        )->download('laporan-rekapitulasi-formulir-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfStatusPengajuan(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $rows = $this->queryPengajuan($request)
            ->with(['user' => fn ($query) => $query->withCount('slipGaji')])
            ->get()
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
            __('report.title'),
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
        )->download('report-pengajuan-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfDaftarFormulir(
        Request $request,
        BsiLogo $logo,
        PdfFooter $footer,
    ) {
        $pengajuans = $this->queryPengajuan($request)
            ->with('user')
            ->latest()
            ->get();
        $waktuCetak = now('Asia/Jakarta');
        $noLaporan = 'BSI/FM/'.$waktuCetak->format('Ymd').'/'.Str::upper(Str::random(6));

        $pdf = Pdf::loadView('admin.pengajuan.pdf-daftar', [
            'pengajuans' => $pengajuans,
            'noLaporan' => $noLaporan,
            'logoDataUri' => $logo->dataUri(),
        ])->setPaper('a4', 'portrait');
        $footer->apply($pdf);

        Log::info('Branch Manager mencetak PDF daftar formulir.', [
            'jumlah_formulir' => $pengajuans->count(),
            'filter' => $request->only(['status', 'date_from', 'date_to']),
            'no_laporan' => $noLaporan,
            'user_id' => auth()->id(),
            'dicetak_pada' => $waktuCetak->toIso8601String(),
        ]);

        return $pdf->download('Daftar_Formulir_BSI_'.$waktuCetak->format('Ymd').'.pdf');
    }

    public function cetakPdfBast(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $query = BastDokumen::with('pengajuan');

        if ($search = $request->input('search')) {
            $query->where('nama_nasabah', 'like', "%{$search}%");
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $bastItems = $query->latest()->get();
        $rows = $bastItems->values()->map(fn (BastDokumen $bast, int $index): array => [
            'number' => $index + 1,
            'customer' => $bast->nama_nasabah ?: '-',
            'form' => $bast->pengajuan?->no_pengajuan ?? '-',
            'document' => $bast->nama_dokumen ?: '-',
            'status' => $bast->statusLabel(),
            'date' => $bast->tanggal_penerimaan?->format('d/m/Y') ?? '-',
            'note' => $bast->keterangan ?: '-',
        ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiBast'),
            __('reports.bastDesc'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'customer', 'label' => __('bast.customerName')],
                ['key' => 'form', 'label' => __('table.noFormulir')],
                ['key' => 'document', 'label' => __('koreksi.berkas')],
                ['key' => 'status', 'label' => __('table.status')],
                ['key' => 'date', 'label' => __('table.tanggal'), 'align' => 'center'],
                ['key' => 'note', 'label' => __('berkas.keterangan')],
            ],
            $rows,
        )->download('laporan-rekapitulasi-bast-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfKoreksi(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $query = LaporanKoreksi::with(['user', 'formulir', 'bast'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('formulir', fn (Builder $formulir) => $formulir->where('no_pengajuan', 'like', "%{$search}%"));
            });
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $rows = $query->get()->values()->map(fn (LaporanKoreksi $laporan, int $index): array => [
            'number' => $index + 1,
            'source' => $laporan->sumberLabel(),
            'file' => $laporan->target() ?? '-',
            'customer' => $laporan->user?->name ?? '-',
            'date' => $laporan->created_at?->format('d/m/Y') ?? '-',
            'note' => $laporan->catatan ?: '-',
            'status' => $laporan->statusLabel(),
        ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiKoreksi'),
            __('admin.koreksiDesc'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'source', 'label' => __('koreksi.source')],
                ['key' => 'file', 'label' => __('koreksi.berkas')],
                ['key' => 'customer', 'label' => __('common.nasabah')],
                ['key' => 'date', 'label' => __('table.tanggal'), 'align' => 'center'],
                ['key' => 'note', 'label' => __('koreksi.catatan')],
                ['key' => 'status', 'label' => __('table.status')],
            ],
            $rows,
        )->download('laporan-rekapitulasi-koreksi-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfBerkas(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $groups = Berkas::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('MAX(created_at) as last_uploaded')
            ->whereNotNull('user_id')
            ->when($request->input('search'), function (Builder $query, string $term): void {
                $query->whereHas('user', fn (Builder $user) => $user
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('no_rekening', 'like', "%{$term}%"));
            })
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('last_uploaded')
            ->get();

        $rows = $groups->values()->map(fn ($group, int $index): array => [
            'number' => $index + 1,
            'customer' => $group->user?->name ?? '-',
            'account' => $group->user?->no_rekening ?? '-',
            'files' => (int) $group->total,
            'date' => $group->last_uploaded
                ? Carbon::parse($group->last_uploaded)->format('d/m/Y H:i')
                : '-',
        ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiBerkas'),
            __('berkasNasabah.manageDesc'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'customer', 'label' => __('common.nasabah')],
                ['key' => 'account', 'label' => __('report.noRekening')],
                ['key' => 'files', 'label' => __('berkasNasabah.fileCount'), 'align' => 'center'],
                ['key' => 'date', 'label' => __('berkasNasabah.lastUpload'), 'align' => 'center'],
            ],
            $rows,
        )->download('laporan-rekapitulasi-berkas-nasabah-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfSlipGaji(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $query = SlipGaji::query()
            ->with(['user', 'berkas'])
            ->latest('periode')
            ->latest('id');
        $this->filterSlipGaji($query, $request);

        $rows = $query->get()->values()->map(fn (SlipGaji $slip, int $index): array => [
            'number' => $index + 1,
            'customer' => $slip->user?->name ?? '-',
            'account' => $slip->user?->no_rekening
                ? '•••• '.substr($slip->user->no_rekening, -4)
                : '-',
            'period' => $slip->periodeLabel(),
            'income' => $slip->penghasilan !== null ? formatRupiah($slip->penghasilan) : '-',
            'type' => $slip->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen'),
            'file' => $slip->berkas?->original_name ?? '-',
            'date' => $slip->created_at?->format('d/m/Y') ?? '-',
        ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiSlipGaji'),
            __('slipGaji.adminSubtitle'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'customer', 'label' => __('common.nasabah')],
                ['key' => 'account', 'label' => __('report.noRekening')],
                ['key' => 'period', 'label' => __('slipGaji.periode')],
                ['key' => 'income', 'label' => __('slipGaji.penghasilan'), 'align' => 'right'],
                ['key' => 'type', 'label' => __('slipGaji.jenisBerkas')],
                ['key' => 'file', 'label' => __('slipGaji.file')],
                ['key' => 'date', 'label' => __('table.tanggal'), 'align' => 'center'],
            ],
            $rows,
        )->download('laporan-rekapitulasi-slip-gaji-'.now()->format('Ymd').'.pdf');
    }

    public function cetakPdfFormulirItem(PengajuanPembiayaan $pengajuan, FormulirPembiayaanPdf $formulirPdf)
    {
        $pdf = $formulirPdf->buat($pengajuan);

        $slug = preg_replace('/[^a-zA-Z0-9]+/', '_', strtolower(trim($pengajuan->nama_pemohon ?? 'formulir')));
        $slug = trim($slug, '_') ?: 'formulir';

        return $pdf->download("Formulir_{$slug}_{$pengajuan->no_pengajuan}.pdf");
    }

    public function cetakPdfBastItem(int $id)
    {
        $sample = BastDokumen::with('pengajuan')->where('id', $id)->firstOrFail();

        $allBast = BastDokumen::with('pengajuan')
            ->where('nama_nasabah', $sample->nama_nasabah)
            ->where('pengajuan_id', $sample->pengajuan_id)
            ->get();

        $pdf = Pdf::loadView('branch-manager.reports.pdf-bast-item', compact('sample', 'allBast'))
            ->setPaper('a4', 'portrait');

        $slug = preg_replace('/[^a-zA-Z0-9]+/', '_', strtolower(trim($sample->nama_nasabah ?? 'nasabah')));
        $slug = trim($slug, '_') ?: 'nasabah';
        $noPengajuan = $sample->pengajuan?->no_pengajuan ?? 'tanpa-formulir';

        return $pdf->download("BAST_{$slug}_{$noPengajuan}.pdf");
    }

    private function queryPengajuan(Request $request): Builder
    {
        $kategoriStatuses = StatusPengajuan::nilaiDariKategori($request->input('kategori'));

        return PengajuanPembiayaan::query()
            ->when($request->input('search'), function (Builder $query, string $search): void {
                $query->where(function (Builder $builder) use ($search): void {
                    $builder->where('no_pengajuan', 'like', "%{$search}%")
                        ->orWhere('nama_pemohon', 'like', "%{$search}%")
                        ->orWhere('no_ktp_pemohon', 'like', "%{$search}%")
                        ->orWhere('no_rekening', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->input('status'), fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($kategoriStatuses, fn (Builder $query, array $statuses) => $query->whereIn('status', $statuses))
            ->when($request->input('date_from'), fn (Builder $query, string $from) => $query->whereDate('created_at', '>=', $from))
            ->when($request->input('date_to'), fn (Builder $query, string $to) => $query->whereDate('created_at', '<=', $to));
    }

    private function filterSlipGaji(Builder $query, Request $request): void
    {
        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_rekening', 'like', "%{$search}%"));
            });
        }

        if ($jenis = $request->input('jenis')) {
            $query->whereHas('berkas', fn (Builder $berkas) => $jenis === 'foto'
                ? $berkas->whereIn('extension', Berkas::EXTENSI_FOTO)
                : $berkas->whereNotIn('extension', Berkas::EXTENSI_FOTO));
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('periode', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('periode', '<=', $to);
        }
    }
}
