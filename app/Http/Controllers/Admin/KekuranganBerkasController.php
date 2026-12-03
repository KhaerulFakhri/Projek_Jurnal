<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KategoriKekurangan;
use App\Enums\StatusBast;
use App\Enums\StatusKekurangan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKekuranganBerkasRequest;
use App\Http\Requests\Admin\VerifikasiKekuranganBerkasRequest;
use App\Models\BastDokumen;
use App\Models\KekuranganBerkas;
use App\Models\Pengajuan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Administrasi melaporkan dokumen Nasabah yang kurang dan memverifikasi
 * berkas pelengkap yang diunggah Nasabah.
 */
class KekuranganBerkasController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = KekuranganBerkas::with(['user', 'formulir', 'bast'])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('nama_berkas', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")
                        ->orWhere('no_rekening', 'like', "%{$search}%"))
                    ->orWhereHas('formulir', fn (Builder $f) => $f->where('no_pengajuan', 'like', "%{$search}%"));
            });
        }

        $kekurangans = $query->paginate(15)->withQueryString();

        if ($kekurangans->currentPage() > $kekurangans->lastPage()) {
            return redirect()->to($kekurangans->url(1));
        }

        $ringkasan = [
            'menunggu' => KekuranganBerkas::where('status', StatusKekurangan::Menunggu->value)->count(),
            'menunggu_verifikasi' => KekuranganBerkas::where('status', StatusKekurangan::MenungguVerifikasi->value)->count(),
            'diterima' => KekuranganBerkas::where('status', StatusKekurangan::Diterima->value)->count(),
        ];

        return view('admin.kekurangan.index', compact('kekurangans', 'ringkasan'));
    }

    public function create(Request $request): View
    {
        $pengajuans = Pengajuan::whereNotNull('user_id')
            ->with('user')
            ->latest()
            ->get();

        $pengajuan = null;
        $bastRows = collect();

        if ($request->filled('formulir')) {
            $pengajuan = Pengajuan::with('user')->find($request->integer('formulir'));

            if ($pengajuan !== null) {
                $bastRows = BastDokumen::where('pengajuan_id', $pengajuan->id)
                    ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
                    ->get()
                    ->keyBy('nama_dokumen');
            }
        }

        $preselect = $request->integer('bast');

        return view('admin.kekurangan.create', [
            'pengajuans' => $pengajuans,
            'pengajuan' => $pengajuan,
            'bastRows' => $bastRows,
            'bastItems' => BastDokumen::BAST_ITEMS,
            'kategoris' => KategoriKekurangan::options(),
            'preselect' => $preselect,
        ]);
    }

    public function store(StoreKekuranganBerkasRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pengajuan = Pengajuan::find($validated['formulir_id']);

        if ($pengajuan === null || $pengajuan->user_id === null) {
            return back()
                ->withErrors(['formulir_id' => 'Formulir belum tertaut ke akun Nasabah.'])
                ->withInput();
        }

        $items = array_values(array_filter($validated['bast_items'] ?? []));
        $namaBerkas = trim($validated['nama_berkas'] ?? '');

        if ($items === [] && $namaBerkas === '') {
            return back()
                ->withErrors(['bast_items' => 'Pilih minimal satu dokumen BAST atau tulis nama dokumen.'])
                ->withInput();
        }

        $dibuat = 0;

        DB::transaction(function () use ($validated, $pengajuan, $items, $namaBerkas, $request, &$dibuat) {
            foreach ($items as $nama) {
                $bast = BastDokumen::firstOrCreate(
                    ['pengajuan_id' => $pengajuan->id, 'nama_dokumen' => $nama],
                    [
                        'nama_nasabah' => $pengajuan->nama_pemohon,
                        'status' => 'Tidak Ada',
                        'status_verifikasi' => StatusBast::Belum,
                    ]
                );

                // Hindari permintaan ganda yang masih terbuka.
                $sudahAda = KekuranganBerkas::where('bast_id', $bast->id)->terbuka()->exists();

                if ($sudahAda) {
                    continue;
                }

                KekuranganBerkas::create([
                    'formulir_id' => $pengajuan->id,
                    'bast_id' => $bast->id,
                    'user_id' => $pengajuan->user_id,
                    'nama_berkas' => $nama,
                    'kategori' => BastDokumen::kategoriUntuk($nama),
                    'instruksi' => $validated['instruksi'],
                    'tenggat' => $validated['tenggat'] ?? null,
                    'status' => StatusKekurangan::Menunggu,
                    'created_by' => $request->user()->getKey(),
                ]);

                $dibuat++;
            }

            if ($namaBerkas !== '') {
                KekuranganBerkas::create([
                    'formulir_id' => $pengajuan->id,
                    'user_id' => $pengajuan->user_id,
                    'nama_berkas' => $namaBerkas,
                    'kategori' => $validated['kategori'] ?? KategoriKekurangan::Dokumen->value,
                    'instruksi' => $validated['instruksi'],
                    'tenggat' => $validated['tenggat'] ?? null,
                    'status' => StatusKekurangan::Menunggu,
                    'created_by' => $request->user()->getKey(),
                ]);

                $dibuat++;
            }
        });

        if ($dibuat === 0) {
            return back()->with('success', 'Permintaan untuk dokumen tersebut sudah pernah dibuat.');
        }

        return redirect()->route('admin.kekurangan.index')
            ->with('success', $dibuat.' permintaan kelengkapan berhasil dikirim ke Nasabah.');
    }

    public function show(KekuranganBerkas $kekurangan): View
    {
        $kekurangan->load(['user', 'formulir', 'bast', 'berkas', 'createdBy', 'verifiedBy']);

        return view('admin.kekurangan.show', compact('kekurangan'));
    }

    public function verifikasi(VerifikasiKekuranganBerkasRequest $request, KekuranganBerkas $kekurangan): RedirectResponse
    {
        $validated = $request->validated();

        // Verifikasi hanya sah dari status "menunggu_verifikasi": mencegah
        // penolakan/penerimaan dokumen sebelum Nasabah mengunggah berkasnya.
        abort_unless(
            $kekurangan->status instanceof StatusKekurangan
                && in_array($validated['status'], $kekurangan->status->transisiVerifikasi(), true),
            422,
            'Permintaan kelengkapan ini belum siap diverifikasi.'
        );

        $kekurangan->update([
            'status' => $validated['status'],
            'verifikasi_catatan' => $validated['verifikasi_catatan'] ?? null,
            'verified_by' => $request->user()->getKey(),
            'verified_at' => now(),
        ]);

        // Samakan status dokumen BAST yang terkait.
        if ($kekurangan->bast !== null) {
            $statusBast = $validated['status'] === StatusKekurangan::Diterima->value
                ? StatusBast::Diterima
                : StatusBast::Ditolak;

            $kekurangan->bast->update([
                'status_verifikasi' => $statusBast,
                'status' => $statusBast === StatusBast::Diterima ? 'Ada' : $kekurangan->bast->status,
                'catatan_admin' => $validated['verifikasi_catatan'] ?? $kekurangan->bast->catatan_admin,
                'tanggal_penerimaan' => $statusBast === StatusBast::Diterima
                    ? ($kekurangan->bast->tanggal_penerimaan ?? now()->toDateString())
                    : $kekurangan->bast->tanggal_penerimaan,
            ]);
        }

        return back()->with('success', 'Status permintaan kelengkapan berhasil diperbarui.');
    }

    public function destroy(KekuranganBerkas $kekurangan): RedirectResponse
    {
        $kekurangan->delete();

        return redirect()->route('admin.kekurangan.index')
            ->with('success', 'Permintaan kelengkapan berhasil dihapus.');
    }
}
