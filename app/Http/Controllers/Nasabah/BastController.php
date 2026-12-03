<?php

namespace App\Http\Controllers\Nasabah;

use App\Enums\StatusBast;
use App\Enums\StatusKekurangan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Nasabah\UploadBastRequest;
use App\Models\BastDokumen;
use App\Models\KekuranganBerkas;
use App\Models\PengajuanPembiayaan;
use App\Services\BerkasStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Sisi Nasabah: melihat checklist dokumen BAST dan mengunggah dokumennya.
 *
 * Setiap dokumen BAST dapat diunggah langsung oleh Nasabah. Bila ada
 * permintaan kelengkapan dari Admin untuk dokumen tersebut, unggahan ini
 * sekaligus menjawab permintaannya.
 */
class BastController extends Controller
{
    public function __construct(private readonly BerkasStorage $storage) {}

    private function myPengajuanIds(): array
    {
        return PengajuanPembiayaan::where('user_id', auth()->id())
            ->pluck('id')
            ->all();
    }

    /**
     * Apakah BAST ini milik Nasabah yang sedang login.
     */
    private function ownsBast(BastDokumen $bast): bool
    {
        $user = auth()->user();

        if ($bast->pengajuan_id !== null
            && in_array((int) $bast->pengajuan_id, array_map('intval', $this->myPengajuanIds()), true)) {
            return true;
        }

        return $bast->pengajuan_id === null && $bast->nama_nasabah === $user->name;
    }

    public function index(Request $request): View|RedirectResponse
    {
        $myIds = $this->myPengajuanIds();

        $groups = BastDokumen::query()
            ->where(function ($q) use ($myIds) {
                $q->whereIn('pengajuan_id', $myIds)
                    ->orWhere('nama_nasabah', auth()->user()->name);
            })
            ->select('nama_nasabah', 'pengajuan_id')
            ->selectRaw('MIN(id) as first_id')
            ->selectRaw('MAX(is_draft) as is_draft')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'diterima' OR (status_verifikasi = 'belum' AND status = 'Ada') THEN 1 ELSE 0 END) as complete")
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu")
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->orderByDesc('first_id')
            ->paginate(15)
            ->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($groups->currentPage() > $groups->lastPage()) {
            return redirect()->to($groups->url(1));
        }

        return view('nasabah.bast.index', compact('groups'));
    }

    public function show($id): View
    {
        $bastGroup = BastDokumen::with('pengajuan')
            ->where('id', $id)
            ->firstOrFail();

        abort_unless($this->ownsBast($bastGroup), 403);

        $items = BastDokumen::with(['berkas', 'kekuranganBerkas'])
            ->where('nama_nasabah', $bastGroup->nama_nasabah)
            ->where('pengajuan_id', $bastGroup->pengajuan_id)
            ->orderBy('id')
            ->get();

        return view('nasabah.bast.show', [
            'group' => $bastGroup,
            'items' => $items,
        ]);
    }

    /**
     * Nasabah mengunggah berkas untuk satu dokumen BAST.
     */
    public function upload(UploadBastRequest $request, BastDokumen $bast): RedirectResponse
    {
        abort_unless($this->ownsBast($bast), 403);

        $user = $request->user();

        // Permintaan kelengkapan yang masih terbuka untuk dokumen ini.
        $permintaan = KekuranganBerkas::where('bast_id', $bast->getKey())
            ->terbuka()
            ->latest()
            ->first();

        $berkasLama = $bast->berkas;

        $berkas = $this->storage->store(
            file: $request->file('berkas'),
            owner: $user,
            namaBerkas: $bast->nama_dokumen,
            formulirId: $bast->pengajuan_id,
            kekuranganBerkasId: $permintaan?->id,
            prefix: BerkasStorage::PREFIX_BAST,
        );

        $bast->update([
            'berkas_id' => $berkas->getKey(),
            'status' => 'Ada',
            'status_verifikasi' => StatusBast::Menunggu,
            'uploaded_at' => now(),
            'keterangan' => $request->input('keterangan') ?: $bast->keterangan,
        ]);

        if ($berkasLama !== null) {
            $this->storage->delete($berkasLama);
        }

        if ($permintaan !== null) {
            $permintaan->update([
                'status' => StatusKekurangan::MenungguVerifikasi,
                'responded_at' => now(),
                'read_at' => $permintaan->read_at ?? now(),
            ]);
        }

        return back()->with('success', __('kekurangan.uploaded'));
    }
}
