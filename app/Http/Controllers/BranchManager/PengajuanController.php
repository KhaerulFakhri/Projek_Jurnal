<?php

namespace App\Http\Controllers\BranchManager;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPembiayaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = PengajuanPembiayaan::with('creator')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('no_ktp_pemohon', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $pengajuans = $query->paginate(15)->withQueryString();

        // Cegah tabel kosong saat halaman (page) yang diminta melebihi jumlah
        // halaman tersedia (mis. ?page=2 padahal data tinggal di halaman 1).
        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        return view('branch-manager.pengajuan.index', compact('pengajuans'));
    }

    public function show(PengajuanPembiayaan $pengajuan): View
    {
        $pengajuan->load('bastDokumen', 'creator');

        return view('branch-manager.pengajuan.show', compact('pengajuan'));
    }
}
