<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKoreksi;
use App\Services\Admin\PdfDaftarLaporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKoreksiController extends Controller
{
    public function exportPdf(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $query = LaporanKoreksi::with(['user', 'formulir', 'bast'])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('formulir', fn (Builder $f) => $f->where('no_pengajuan', 'like', "%{$search}%"));
            });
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
        )->download('laporan-koreksi-'.now()->format('Ymd').'.pdf');
    }

    public function index(Request $request): View|RedirectResponse
    {
        $query = LaporanKoreksi::with(['user', 'formulir', 'bast'])
            ->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('formulir', fn ($f) => $f->where('no_pengajuan', 'like', "%{$search}%"));
            });
        }

        $laporans = $query->paginate(15)->withQueryString();
        $totalBaru = LaporanKoreksi::where('status', 'baru')->count();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($laporans->currentPage() > $laporans->lastPage()) {
            return redirect()->to($laporans->url(1));
        }

        return view('admin.laporan-koreksi.index', compact('laporans', 'totalBaru'));
    }

    public function show($id): View
    {
        $laporan = LaporanKoreksi::with(['user', 'formulir', 'bast', 'processedBy'])
            ->findOrFail($id);

        if ($laporan->status === 'baru' && $laporan->read_at === null) {
            $laporan->update(['read_at' => now()]);
        }

        return view('admin.laporan-koreksi.show', compact('laporan'));
    }

    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $laporan = LaporanKoreksi::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai,ditolak',
            'respon' => 'nullable|string|max:2000',
        ]);

        $laporan->update([
            'status' => $validated['status'],
            'respon' => $validated['respon'] ?? null,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        if (! $request->input('from_show')) {
            return back()->with('success', 'Status laporan koreksi berhasil diperbarui.');
        }

        return redirect()->route('admin.laporan-koreksi.show', $laporan)
            ->with('success', 'Status laporan koreksi berhasil diperbarui.');
    }
}
