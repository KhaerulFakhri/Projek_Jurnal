<?php

namespace App\Http\Controllers\BranchManager;

use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\PengajuanPembiayaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BastController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->selectRaw('MIN(id) as first_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) as complete")
            ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->orderByDesc(DB::raw('MAX(created_at)'));

        if ($search = $request->input('search')) {
            $query->where('nama_nasabah', 'like', "%{$search}%");
        }

        if ($bastStatus = $request->input('bast_status')) {
            if ($bastStatus === 'complete') {
                $query->havingRaw("SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) = COUNT(*) AND COUNT(*) > 0");
            } elseif ($bastStatus === 'empty') {
                $query->havingRaw("SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) = 0");
            } elseif ($bastStatus === 'partial') {
                $query->havingRaw("SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) > 0 AND SUM(CASE WHEN status = 'Ada' THEN 1 ELSE 0 END) < COUNT(*)");
            }
        }

        $bastGroups = $query->paginate(15)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($bastGroups->currentPage() > $bastGroups->lastPage()) {
            return redirect()->to($bastGroups->url(1));
        }

        $noFormulir = PengajuanPembiayaan::whereIn('id', $bastGroups->pluck('pengajuan_id')->filter()->unique())
            ->pluck('no_pengajuan', 'id');

        return view('branch-manager.bast.index', compact('bastGroups', 'noFormulir'));
    }

    public function show($id): View
    {
        $sample = BastDokumen::with('pengajuan')->where('id', $id)->firstOrFail();

        $allBast = BastDokumen::with('pengajuan')
            ->where('nama_nasabah', $sample->nama_nasabah)
            ->where('pengajuan_id', $sample->pengajuan_id)
            ->whereIn('nama_dokumen', BastDokumen::BAST_ITEMS)
            ->get();

        return view('branch-manager.bast.show', [
            'bastGroup' => $sample,
            'allBast' => $allBast,
        ]);
    }
}
