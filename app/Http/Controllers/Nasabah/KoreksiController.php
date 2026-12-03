<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\LaporanKoreksi;
use App\Models\PengajuanPembiayaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoreksiController extends Controller
{
    private function ownFormulirIds(): array
    {
        return PengajuanPembiayaan::where('user_id', auth()->id())->pluck('id')->all();
    }

    public function index(): View|RedirectResponse
    {
        $laporans = LaporanKoreksi::with(['formulir', 'bast'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($laporans->currentPage() > $laporans->lastPage()) {
            return redirect()->to($laporans->url(1));
        }

        return view('nasabah.koreksi.index', compact('laporans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $sumber = $request->input('sumber', 'formulir');

        $validated = $request->validate([
            'sumber' => 'required|in:formulir,bast',
            'formulir_id' => 'required|integer',
            'bast_id' => 'nullable|integer',
            'catatan' => 'required|string|max:2000',
        ]);

        $ownedIds = $this->ownFormulirIds();

        abort_unless(in_array((int) $validated['formulir_id'], array_map('intval', $ownedIds), true), 403);

        $bastId = null;
        if ($sumber === 'bast' && ! empty($validated['bast_id'])) {
            $bastExists = BastDokumen::where('id', $validated['bast_id'])
                ->where('pengajuan_id', $validated['formulir_id'])
                ->exists();
            abort_unless($bastExists, 403);

            $bastId = (int) $validated['bast_id'];
        }

        LaporanKoreksi::create([
            'user_id' => auth()->id(),
            'sumber' => $sumber,
            'formulir_id' => (int) $validated['formulir_id'],
            'bast_id' => $bastId,
            'catatan' => $validated['catatan'],
            'status' => 'baru',
        ]);

        return back()->with('success', 'Laporan koreksi berhasil dikirim dan akan ditinjau oleh Administrasi.');
    }
}
