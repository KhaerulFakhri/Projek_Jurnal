<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\SlipGaji;
use App\Services\Admin\PdfDaftarLaporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Sisi Admin: melihat slip gaji yang diunggah para Nasabah.
 *
 * Ini murni halaman pantau (read-only). Admin tidak membuat permintaan
 * dan tidak melakukan verifikasi di sini — cukup melihat data slip gaji
 * beserta berkas atau fotonya, lengkap dengan pencarian & filter.
 *
 * Unduhan berkas tetap melewati route bersandi `berkas.download`, yang
 * sudah mengizinkan role administrasi.
 */
class SlipGajiController extends Controller
{
    public function exportPdf(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $query = SlipGaji::query()
            ->with(['user', 'berkas'])
            ->latest('periode')
            ->latest('id');
        $this->terapkanFilter($query, $request);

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
        )->download('laporan-slip-gaji-nasabah-'.now()->format('Ymd').'.pdf');
    }

    /**
     * Daftar seluruh slip gaji nasabah, dengan pencarian & filter.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $query = SlipGaji::query()
            ->with(['user', 'berkas'])
            ->latest('periode')
            ->latest('id');

        $this->terapkanFilter($query, $request);

        $slipGaji = $query->paginate(15)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($slipGaji->currentPage() > $slipGaji->lastPage()) {
            return redirect()->to($slipGaji->url(1));
        }

        return view('admin.slip-gaji.index', [
            'slipGaji' => $slipGaji,
            'totalSlipGaji' => SlipGaji::query()->count(),
            'totalFoto' => SlipGaji::query()->whereHas('berkas', $this->filterFoto(true))->count(),
            'totalBulanIni' => SlipGaji::query()
                ->where('periode', '>=', now()->startOfMonth()->toDateString())
                ->count(),
            'nasabahPengirim' => SlipGaji::query()->distinct()->count('user_id'),
        ]);
    }

    /**
     * Detail satu slip gaji + berkas yang diunggah + riwayat slip gaji
     * milik nasabah yang sama.
     */
    public function show(SlipGaji $slipGaji): View
    {
        $slipGaji->load(['user', 'berkas']);

        $riwayatNasabah = SlipGaji::query()
            ->where('user_id', $slipGaji->user_id)
            ->whereKeyNot($slipGaji->getKey())
            ->with('berkas')
            ->latest('periode')
            ->latest('id')
            ->get();

        return view('admin.slip-gaji.show', [
            'slipGaji' => $slipGaji,
            'riwayatNasabah' => $riwayatNasabah,
        ]);
    }

    private function terapkanFilter(Builder $query, Request $request): void
    {
        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn (Builder $u) => $u->where('email', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn (Builder $u) => $u->where('no_rekening', 'like', "%{$search}%"));
            });
        }

        if ($jenis = $request->input('jenis')) {
            $query->whereHas('berkas', $this->filterFoto($jenis === 'foto'));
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

    /**
     * Batasi relasi berkas ke foto (atau bukan foto).
     */
    private function filterFoto(bool $foto): \Closure
    {
        return fn (Builder $q) => $foto
            ? $q->whereIn('extension', Berkas::EXTENSI_FOTO)
            : $q->whereNotIn('extension', Berkas::EXTENSI_FOTO);
    }
}
