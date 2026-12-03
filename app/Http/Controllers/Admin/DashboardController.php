<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\LaporanKoreksi;
use App\Models\PengajuanPembiayaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPengajuan = PengajuanPembiayaan::count();
        $totalNilai = PengajuanPembiayaan::sum('nilai_pembiayaan');
        $totalPemohon = User::whereHas('role', fn ($q) => $q->where('nama_role', 'nasabah'))
            ->where('status', 'aktif')
            ->count();

        $totalBastComplete = DB::table('bast')
            ->where('status', 'Ada')
            ->count();
        $totalBastItems = DB::table('bast')->count();
        $pengajuanWithBastComplete = DB::table('bast')
            ->select('pengajuan_id')
            ->where('status', 'Ada')
            ->groupBy('pengajuan_id')
            ->havingRaw('COUNT(*) = (SELECT COUNT(*) FROM bast b2 WHERE b2.pengajuan_id = bast.pengajuan_id)')->count();

        $totalBast = BastDokumen::query()
            ->select('nama_nasabah', 'pengajuan_id')
            ->groupBy('nama_nasabah', 'pengajuan_id')
            ->get()
            ->count();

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

        $recentPengajuans = PengajuanPembiayaan::with('creator')
            ->latest()
            ->limit(6)
            ->get();

        $totalKoreksiBaru = LaporanKoreksi::belumDibaca()->count();
        $recentKoreksi = LaporanKoreksi::with(['user', 'formulir'])
            ->where('status', 'baru')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengajuan', 'totalNilai', 'totalPemohon', 'statusCounts', 'monthlyCounts',
            'recentPengajuans',
            'totalBastComplete', 'totalBastItems', 'pengajuanWithBastComplete', 'totalBast',
            'totalKoreksiBaru', 'recentKoreksi'
        ));
    }
}
