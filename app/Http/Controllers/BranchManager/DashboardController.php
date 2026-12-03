<?php

namespace App\Http\Controllers\BranchManager;

use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\PengajuanPembiayaan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPengajuan = PengajuanPembiayaan::count();
        $totalNilai = PengajuanPembiayaan::sum('nilai_pembiayaan');
        $totalPemohon = PengajuanPembiayaan::distinct('no_ktp_pemohon')->count('no_ktp_pemohon');

        $statusCounts = DB::table('formulir')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $monthExpr = DB::connection()->getDriverName() === 'mysql'
            ? "DATE_FORMAT(created_at, '%Y-%m')"
            : "strftime('%Y-%m', created_at)";

        $monthlyCounts = DB::table('formulir')
            ->selectRaw("{$monthExpr} as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $totalBastComplete = BastDokumen::where('status', 'Ada')->count();
        $totalBastItems = BastDokumen::count();
        $totalBast = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->get()
            ->count();
        $pengajuanWithBastComplete = BastDokumen::where('status', 'Ada')
            ->selectRaw('DISTINCT nama_nasabah')
            ->distinct()
            ->count('nama_nasabah');

        $recentPengajuans = PengajuanPembiayaan::with('creator')
            ->latest()
            ->limit(6)
            ->get();

        return view('branch-manager.dashboard', compact(
            'totalPengajuan', 'totalNilai', 'totalPemohon', 'statusCounts', 'monthlyCounts',
            'recentPengajuans',
            'totalBastComplete', 'totalBastItems', 'totalBast', 'pengajuanWithBastComplete'
        ));
    }
}
