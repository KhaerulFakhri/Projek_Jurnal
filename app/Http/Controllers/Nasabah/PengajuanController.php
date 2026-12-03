<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = Pengajuan::with(['bastDokumen'])
            ->where('user_id', auth()->id())
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('no_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%");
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

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        return view('nasabah.pengajuan.index', compact('pengajuans'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        abort_unless((int) $pengajuan->user_id === (int) auth()->id(), 403);

        return view('nasabah.pengajuan.show', compact('pengajuan'));
    }
}
