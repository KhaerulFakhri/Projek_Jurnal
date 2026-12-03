<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusBast;
use App\Enums\StatusKekurangan;
use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\KekuranganBerkas;
use App\Models\Pengajuan;
use App\Services\Admin\PdfDaftarLaporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Sisi Administrasi: mengelola checklist dokumen BAST Nasabah, memverifikasi
 * berkas yang diunggah, dan membuat laporan kekurangan berkas.
 */
class BastController extends Controller
{
    public function exportPdf(PdfDaftarLaporan $pdfDaftar)
    {
        $bastGroups = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->selectRaw('MIN(id) as first_id')
            ->selectRaw('MAX(is_draft) as is_draft')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'diterima' OR (status_verifikasi = 'belum' AND status = 'Ada') THEN 1 ELSE 0 END) as complete")
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu")
            ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->orderByDesc(DB::raw('MAX(created_at)'))
            ->get();

        $noFormulir = Pengajuan::whereIn('id', $bastGroups->pluck('pengajuan_id')->filter()->unique())
            ->pluck('no_pengajuan', 'id');
        $rows = $bastGroups->values()->map(function ($group, $index) use ($noFormulir): array {
            $total = (int) $group->total;
            $complete = (int) $group->complete;
            $status = (int) $group->is_draft === 1
                ? __('bast.statusDraft')
                : ($complete === $total && $total > 0
                    ? __('bast.statusComplete')
                    : ($complete > 0 ? __('bast.statusPartial') : __('bast.statusEmpty')));

            return [
                'number' => $index + 1,
                'customer' => $group->nama_nasabah ?: '-',
                'form' => $noFormulir[$group->pengajuan_id] ?? '-',
                'progress' => "{$complete}/{$total}",
                'status' => $status,
            ];
        });

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiBast'),
            __('bast.manageDesc'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'customer', 'label' => __('bast.customerName')],
                ['key' => 'form', 'label' => __('table.noFormulir')],
                ['key' => 'progress', 'label' => __('bast.progress'), 'align' => 'center'],
                ['key' => 'status', 'label' => __('table.status')],
            ],
            $rows,
        )->download('laporan-kelola-bast-'.now()->format('Ymd').'.pdf');
    }

    public function index(): View|RedirectResponse
    {
        $bastQuery = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->selectRaw('MIN(id) as first_id')
            ->selectRaw('MAX(is_draft) as is_draft')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'diterima' OR (status_verifikasi = 'belum' AND status = 'Ada') THEN 1 ELSE 0 END) as complete")
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu")
            ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->orderByDesc(DB::raw('MAX(created_at)'));

        $bastGroups = $bastQuery->paginate(15)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($bastGroups->currentPage() > $bastGroups->lastPage()) {
            return redirect()->to($bastGroups->url(1));
        }

        $noFormulir = Pengajuan::whereIn('id', $bastGroups->pluck('pengajuan_id')->filter()->unique())
            ->pluck('no_pengajuan', 'id');

        return view('admin.bast.index', compact('bastGroups', 'noFormulir'));
    }

    public function create(Request $request): View
    {
        $pengajuan = null;
        if ($request->filled('pengajuan')) {
            $pengajuan = Pengajuan::find($request->integer('pengajuan'));
        }

        return view('admin.bast.create', [
            'bastItems' => BastDokumen::BAST_ITEMS,
            'pengajuan' => $pengajuan,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pengajuan_id' => 'nullable|exists:formulir,id',
            'nama_nasabah' => 'nullable|string|max:255',
            'is_draft' => 'nullable|boolean',
            'bast_status' => 'nullable|array',
            'bast_status.*' => 'nullable|in:Ada,Tidak Ada',
            'bast_tanggal' => 'nullable|array',
            'bast_tanggal.*' => 'nullable|date',
            'bast_keterangan' => 'nullable|array',
            'bast_keterangan.*' => 'nullable|string|max:2000',
            'bast_catatan' => 'nullable|array',
            'bast_catatan.*' => 'nullable|string|max:2000',
        ]);

        $pengajuan = ! empty($validated['pengajuan_id'])
            ? Pengajuan::find($validated['pengajuan_id'])
            : null;

        $namaNasabah = $pengajuan
            ? ($pengajuan->nama_pemohon ?: 'Tanpa Nama')
            : trim($validated['nama_nasabah'] ?? '');

        if (! $pengajuan && ! $namaNasabah) {
            return back()
                ->withErrors(['nama_nasabah' => 'Nama nasabah wajib diisi.'])
                ->withInput();
        }

        $isDraft = $request->boolean('is_draft');

        DB::transaction(function () use ($validated, $pengajuan, $namaNasabah, $isDraft) {
            foreach (BastDokumen::BAST_ITEMS as $item) {
                $key = BastDokumen::getDocKey($item);
                $status = $validated['bast_status'][$key] ?? 'Tidak Ada';

                BastDokumen::updateOrCreate(
                    ($pengajuan ? ['nama_dokumen' => $item, 'pengajuan_id' => $pengajuan->id]
                        : ['nama_dokumen' => $item, 'pengajuan_id' => null, 'nama_nasabah' => $namaNasabah]),
                    [
                        'nama_nasabah' => $namaNasabah,
                        'pengajuan_id' => $pengajuan?->id,
                        'is_draft' => $isDraft,
                        'nama_dokumen' => $item,
                        'status' => $status,
                        'status_verifikasi' => $status === 'Ada' ? StatusBast::Diterima : StatusBast::Belum,
                        'tanggal_penerimaan' => $validated['bast_tanggal'][$key] ?? null,
                        'keterangan' => $validated['bast_keterangan'][$key] ?? null,
                        'catatan_admin' => $validated['bast_catatan'][$key] ?? null,
                    ]
                );
            }

            BastDokumen::where('nama_nasabah', $namaNasabah)
                ->where('pengajuan_id', $pengajuan?->id)
                ->whereNotIn('nama_dokumen', BastDokumen::BAST_ITEMS)
                ->delete();
        });

        $flash = $isDraft
            ? 'BAST disimpan sebagai draf. Lengkapi dokumen lalu ajukan.'
            : 'BAST dokumen berhasil disimpan.';

        return redirect()->route('admin.bast.index')->with('success', $flash);
    }

    public function edit($id): View
    {
        $bastItems = BastDokumen::with('berkas')->where('id', $id)->firstOrFail();

        $allBast = BastDokumen::with(['berkas', 'kekuranganBerkas'])
            ->where('nama_nasabah', $bastItems->nama_nasabah)
            ->where('pengajuan_id', $bastItems->pengajuan_id)
            ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->get()
            ->keyBy(fn ($b) => BastDokumen::getDocKey($b->nama_dokumen));

        $pengajuan = $bastItems->pengajuan;

        return view('admin.bast.edit', [
            'bastGroup' => $bastItems,
            'allBast' => $allBast,
            'bastItems' => BastDokumen::BAST_ITEMS,
            'pengajuan' => $pengajuan,
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $sample = BastDokumen::where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'is_draft' => 'nullable|boolean',
            'bast_status' => 'nullable|array',
            'bast_status.*' => 'nullable|in:Ada,Tidak Ada',
            'bast_tanggal' => 'nullable|array',
            'bast_tanggal.*' => 'nullable|date',
            'bast_keterangan' => 'nullable|array',
            'bast_keterangan.*' => 'nullable|string|max:2000',
            'bast_catatan' => 'nullable|array',
            'bast_catatan.*' => 'nullable|string|max:2000',
        ]);

        $isDraft = $request->boolean('is_draft');

        foreach (BastDokumen::BAST_ITEMS as $item) {
            $key = BastDokumen::getDocKey($item);
            $status = $validated['bast_status'][$key] ?? 'Tidak Ada';

            BastDokumen::updateOrCreate(
                [
                    'nama_nasabah' => $sample->nama_nasabah,
                    'pengajuan_id' => $sample->pengajuan_id,
                    'nama_dokumen' => $item,
                ],
                [
                    'is_draft' => $isDraft,
                    'status' => $status,
                    'status_verifikasi' => $status === 'Ada' ? StatusBast::Diterima : StatusBast::Belum,
                    'tanggal_penerimaan' => $validated['bast_tanggal'][$key] ?? null,
                    'keterangan' => $validated['bast_keterangan'][$key] ?? null,
                    'catatan_admin' => $validated['bast_catatan'][$key] ?? null,
                ]
            );
        }

        BastDokumen::where('nama_nasabah', $sample->nama_nasabah)
            ->where('pengajuan_id', $sample->pengajuan_id)
            ->whereNotIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->delete();

        return redirect()->route('admin.bast.index')->with('success', 'BAST dokumen berhasil diperbarui.');
    }

    /**
     * Admin menerima / menolak satu berkas BAST yang diunggah Nasabah.
     */
    public function verify(Request $request, BastDokumen $bast): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'catatan_admin' => 'nullable|string|max:2000',
        ]);

        $status = StatusBast::from($validated['status']);

        $bast->update([
            'status_verifikasi' => $status,
            'catatan_admin' => $validated['catatan_admin'] ?? $bast->catatan_admin,
            'tanggal_penerimaan' => $status === StatusBast::Diterima
                ? ($bast->tanggal_penerimaan ?? now()->toDateString())
                : $bast->tanggal_penerimaan,
            'status' => $status === StatusBast::Diterima ? 'Ada' : $bast->status,
        ]);

        // Sinkronkan permintaan kelengkapan yang terkait dokumen ini.
        KekuranganBerkas::where('bast_id', $bast->getKey())
            ->where('status', StatusKekurangan::MenungguVerifikasi->value)
            ->update([
                'status' => $status->value === 'diterima'
                    ? StatusKekurangan::Diterima->value
                    : StatusKekurangan::Ditolak->value,
                'verified_by' => $request->user()->getKey(),
                'verified_at' => now(),
                'verifikasi_catatan' => $validated['catatan_admin'] ?? null,
            ]);

        $pesan = $status === StatusBast::Diterima
            ? 'Dokumen BAST diterima.'
            : 'Dokumen BAST ditolak, Nasabah diminta mengunggah ulang.';

        return back()->with('success', $pesan);
    }

    /**
     * Admin melaporkan satu dokumen BAST yang kurang ke Nasabah.
     */
    public function mintaLengkapi(Request $request, BastDokumen $bast): RedirectResponse
    {
        $validated = $request->validate([
            'instruksi' => 'nullable|string|max:2000',
            'tenggat' => 'nullable|date',
        ]);

        $pengajuan = $bast->pengajuan;

        if ($pengajuan === null || $pengajuan->user_id === null) {
            return back()->withErrors([
                'instruksi' => 'BAST belum tertaut ke akun Nasabah, tidak bisa mengirim permintaan.',
            ]);
        }

        KekuranganBerkas::create([
            'formulir_id' => $pengajuan->id,
            'bast_id' => $bast->getKey(),
            'user_id' => $pengajuan->user_id,
            'nama_berkas' => $bast->nama_dokumen,
            'kategori' => BastDokumen::kategoriUntuk($bast->nama_dokumen),
            'instruksi' => $validated['instruksi']
                ?: 'Mohon lengkapi dokumen '.$bast->nama_dokumen.'.',
            'tenggat' => $validated['tenggat'] ?? null,
            'status' => StatusKekurangan::Menunggu,
            'created_by' => $request->user()->getKey(),
        ]);

        return back()->with('success', 'Laporan kekurangan dikirim ke Nasabah.');
    }

    public function destroy($id): RedirectResponse
    {
        $sample = BastDokumen::where('id', $id)->firstOrFail();

        BastDokumen::where('nama_nasabah', $sample->nama_nasabah)
            ->where('pengajuan_id', $sample->pengajuan_id)
            ->delete();

        return redirect()->route('admin.bast.index')->with('success', 'BAST dokumen berhasil dihapus.');
    }
}
