<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\LaporanKoreksi;
use App\Models\PengajuanPembiayaan;
use App\Models\SlipGaji;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $formulirs = PengajuanPembiayaan::with(['bastDokumen', 'user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $koreksiList = LaporanKoreksi::with(['formulir', 'bast'])
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(8)
            ->get();

        // Ringkasan slip gaji yang sudah diunggah Nasabah.
        $slipGaji = SlipGaji::query()
            ->where('user_id', auth()->id())
            ->latest('periode')
            ->latest('id')
            ->get();

        return view('nasabah.dashboard', [
            'formulirs' => $formulirs,
            'koreksiList' => $koreksiList,
            'totalSlipGaji' => $slipGaji->count(),
            'slipGajiTerbaru' => $slipGaji->first()?->periodeLabel() ?? '-',
        ]);
    }
}
