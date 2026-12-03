<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Services\FormulirPembiayaanPdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Formulir Saya: daftar formulir pembiayaan milik nasabah yang sedang
 * login, lengkap dengan pratinjau dan unduhan PDF.
 *
 * Nasabah hanya dapat membaca formulir miliknya sendiri; perubahan data
 * tetap melalui permintaan formulir ke Administrasi.
 */
class FormulirController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = Pengajuan::query()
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

        $pengajuans = $query->paginate(15)->withQueryString();

        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        return view('nasabah.formulir.index', compact('pengajuans'));
    }

    /**
     * Buka PDF formulir. `?download=1` mengunduh, selain itu ditampilkan
     * langsung di tab baru (inline).
     */
    public function pdf(Request $request, Pengajuan $pengajuan, FormulirPembiayaanPdf $formulirPdf)
    {
        abort_unless((int) $pengajuan->user_id === (int) $request->user()->getKey(), 403);

        $pdf = $formulirPdf->buat($pengajuan);

        $namaFile = ($pengajuan->nama_berkas ?: 'Formulir').'.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($namaFile);
        }

        return $pdf->stream($namaFile);
    }
}
