<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Nasabah\StoreBerkasRequest;
use App\Models\BastDokumen;
use App\Models\Berkas;
use App\Models\SlipGaji;
use App\Services\BerkasStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Berkas pribadi Nasabah: halaman untuk mengunggah SEMUA dokumen (KK, KTP,
 * slip gaji, dll) dalam satu tempat. Semua unggahan tampil juga di menu
 * "Berkas Nasabah" sisi Administrasi.
 */
class BerkasController extends Controller
{
    public function __construct(private readonly BerkasStorage $storage) {}

    public function index(Request $request): View
    {
        $berkas = $request->user()->berkas()
            ->with('kekuranganBerkas')
            ->latest('id')
            ->get();

        $ids = $berkas->pluck('id');

        // Petakan sumber tiap berkas: dokumen BAST atau slip gaji.
        $bastByBerkas = BastDokumen::whereIn('berkas_id', $ids)
            ->with('pengajuan')
            ->get()
            ->keyBy('berkas_id');

        $slipGajiById = SlipGaji::whereIn('berkas_id', $ids)
            ->get()
            ->keyBy('berkas_id');

        return view('nasabah.berkas.index', [
            'berkas' => $berkas,
            'bastByBerkas' => $bastByBerkas,
            'slipGajiById' => $slipGajiById,
        ]);
    }

    public function store(StoreBerkasRequest $request): RedirectResponse
    {
        $user = $request->user();

        $this->storage->store(
            file: $request->file('berkas'),
            owner: $user,
            namaBerkas: $request->namaBerkasFinal(),
            prefix: BerkasStorage::PREFIX_BERKAS,
        );

        return back()->with('success', __('berkas.uploaded'));
    }

    public function destroy(Request $request, Berkas $berkas): RedirectResponse
    {
        $milikSendiri = (int) $berkas->user_id === (int) $request->user()->getKey();

        abort_unless($milikSendiri, 403);

        // Hanya berkas mandiri (tidak dipakai BAST / slip gaji / jawaban
        // kekurangan) yang boleh dihapus, agar relasi tidak patah.
        $dipakai = $berkas->kekurangan_berkas_id !== null
            || BastDokumen::where('berkas_id', $berkas->getKey())->exists()
            || SlipGaji::where('berkas_id', $berkas->getKey())->exists();

        abort_if($dipakai, 403);

        $this->storage->delete($berkas);

        return back()->with('success', __('berkas.deleted'));
    }
}