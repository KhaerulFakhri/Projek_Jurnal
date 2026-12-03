<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Nasabah\StoreSlipGajiRequest;
use App\Models\SlipGaji;
use App\Services\BerkasStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Slip gaji yang diunggah Nasabah secara mandiri.
 *
 * Berkas disimpan pada disk privat lewat `BerkasStorage`, sehingga
 * unduhannya tetap harus melewati route bersandi `berkas.download`.
 */
class SlipGajiController extends Controller
{
    public function __construct(private readonly BerkasStorage $storage) {}

    public function index(Request $request): View
    {
        $slipGaji = SlipGaji::query()
            ->where('user_id', $request->user()->getKey())
            ->with('berkas')
            ->latest('periode')
            ->latest('id')
            ->get();

        return view('nasabah.slip-gaji.index', [
            'slipGaji' => $slipGaji,
        ]);
    }

    public function store(StoreSlipGajiRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        // Slip gaji tidak menempel pada pengajuan tertentu, jadi
        // formulir_id dan kekurangan_berkas_id dibiarkan null.
        $berkas = $this->storage->store(
            file: $request->file('berkas'),
            owner: $user,
            namaBerkas: __('slipGaji.file'),
            prefix: BerkasStorage::PREFIX_SLIP_GAJI,
        );

        SlipGaji::create([
            'user_id' => $user->getKey(),
            'berkas_id' => $berkas->getKey(),
            // Kolom `periode` bertipe date, sedangkan input berupa YYYY-MM.
            'periode' => ! empty($data['periode']) ? $data['periode'].'-01' : null,
            'penghasilan' => $data['penghasilan'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return back()->with('success', __('slipGaji.uploaded'));
    }

    public function destroy(Request $request, SlipGaji $slipGaji): RedirectResponse
    {
        $milikSendiri = (int) $slipGaji->user_id === (int) $request->user()->getKey();

        abort_unless($milikSendiri, 403);

        // Berkas ikut terhapus karena `slip_gaji.berkas_id` cascadeOnDelete,
        // tetapi file fisik tetap harus dihapus manual.
        $berkas = $slipGaji->berkas;

        $slipGaji->delete();

        if ($berkas !== null) {
            $this->storage->delete($berkas);
        }

        return back()->with('success', __('slipGaji.deleted'));
    }
}
