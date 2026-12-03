<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusBast;
use App\Http\Controllers\Controller;
use App\Models\BastDokumen;
use App\Models\Berkas;
use App\Models\User;
use App\Services\Admin\PdfDaftarLaporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Sisi Administrasi: memantau SEMUA berkas yang diunggah Nasabah (KK, KTP,
 * slip gaji, dll) dalam satu tempat.
 *
 * Halaman ini menggantikan menu "Kekurangan Berkas" — jadi salah satu
 * referensi yang nyaman saat mengisi / memverifikasi BAST.
 */
class BerkasNasabahController extends Controller
{
    public function exportPdf(Request $request, PdfDaftarLaporan $pdfDaftar)
    {
        $search = $request->input('search');
        $groups = Berkas::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('MAX(created_at) as last_uploaded')
            ->whereNotNull('user_id')
            ->when($search, function (Builder $query, string $term) {
                $query->whereHas('user', function (Builder $user) use ($term) {
                    $user->where('name', 'like', "%{$term}%")
                        ->orWhere('no_rekening', 'like', "%{$term}%");
                });
            })
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('last_uploaded')
            ->get();

        $rows = $groups->values()->map(fn ($group, int $index): array => [
            'number' => $index + 1,
            'customer' => $group->user?->name ?? '-',
            'account' => $group->user?->no_rekening ?? '-',
            'files' => (int) $group->total,
            'date' => $group->last_uploaded
                ? Carbon::parse($group->last_uploaded)->format('d/m/Y H:i')
                : '-',
        ]);

        return $pdfDaftar->buat(
            __('pdf.rekapitulasiBerkas'),
            __('berkasNasabah.manageDesc'),
            [
                ['key' => 'number', 'label' => __('common.no'), 'align' => 'center'],
                ['key' => 'customer', 'label' => __('common.nasabah')],
                ['key' => 'account', 'label' => __('report.noRekening')],
                ['key' => 'files', 'label' => __('berkasNasabah.fileCount'), 'align' => 'center'],
                ['key' => 'date', 'label' => __('berkasNasabah.lastUpload'), 'align' => 'center'],
            ],
            $rows,
        )->download('laporan-berkas-nasabah-'.now()->format('Ymd').'.pdf');
    }

    public function index(Request $request): View|RedirectResponse
    {
        $search = $request->input('search');

        $grup = Berkas::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('MAX(created_at) as last_uploaded')
            ->whereNotNull('user_id')
            ->when($search, function (Builder $q, $s) {
                $q->whereHas('user', function (Builder $u) use ($s) {
                    $u->where('name', 'like', "%{$s}%")
                        ->orWhere('no_rekening', 'like', "%{$s}%");
                });
            })
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('last_uploaded')
            ->paginate(15)
            ->withQueryString();

        if ($grup->currentPage() > $grup->lastPage()) {
            return redirect()->to($grup->url(1));
        }

        $ringkasan = [
            'total' => Berkas::count(),
            'menunggu' => BastDokumen::where('status_verifikasi', StatusBast::Menunggu->value)
                ->whereNotNull('berkas_id')
                ->count(),
        ];

        return view('admin.berkas-nasabah.index', compact('grup', 'ringkasan', 'search'));
    }

    public function show(User $nasabah): View
    {
        $berkas = $nasabah->berkas()
            ->with(['kekuranganBerkas'])
            ->latest('id')
            ->get();

        // Petakan berkas -> baris BAST yang memakainya (untuk status).
        $bastMap = BastDokumen::whereIn('berkas_id', $berkas->pluck('id'))
            ->with('pengajuan')
            ->get()
            ->keyBy('berkas_id');

        return view('admin.berkas-nasabah.show', [
            'nasabah' => $nasabah,
            'berkas' => $berkas,
            'bastMap' => $bastMap,
        ]);
    }
}
