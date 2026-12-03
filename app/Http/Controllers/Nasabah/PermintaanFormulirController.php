<?php

namespace App\Http\Controllers\Nasabah;

use App\Enums\StatusPermintaanFormulir;
use App\Http\Controllers\Controller;
use App\Models\PermintaanFormulir;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Permintaan formulir pembiayaan dari sisi Nasabah.
 *
 * Nasabah hanya mengajukan permintaan, menjawab permintaan data tambahan
 * dari Administrasi, dan membatalkan permintaan yang masih berjalan.
 * Pembuatan formulirnya sendiri tetap di tangan Administrasi.
 */
class PermintaanFormulirController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = PermintaanFormulir::with(['formulir', 'diprosesor', 'user'])
            ->milikNasabah((int) auth()->id())
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('no_permintaan', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $permintaans = $query->paginate(15)->withQueryString();

        if ($permintaans->currentPage() > $permintaans->lastPage()) {
            return redirect()->to($permintaans->url(1));
        }

        $adaTerbuka = PermintaanFormulir::milikNasabah((int) auth()->id())
            ->whereIn('status', [
                StatusPermintaanFormulir::Menunggu->value,
                StatusPermintaanFormulir::DataDiminta->value,
                StatusPermintaanFormulir::DataDikirim->value,
            ])
            ->exists();

        $perluDiisi = $permintaans->getCollection()
            ->first(fn (PermintaanFormulir $p): bool => $p->statusEnum()?->menungguNasabah() ?? false);

        $bisaDiisi = $permintaans->getCollection()
            ->first(fn (PermintaanFormulir $p): bool => in_array($p->statusEnum(), [
                StatusPermintaanFormulir::DataDiminta,
                StatusPermintaanFormulir::DataDikirim,
            ], true));

        return view('nasabah.permintaan-formulir.index', compact('permintaans', 'adaTerbuka', 'perluDiisi', 'bisaDiisi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keperluan' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // Satu permintaan terbuka per nasabah supaya antrean tetap jelas.
        $adaTerbuka = PermintaanFormulir::milikNasabah((int) $user->id)
            ->whereIn('status', [
                StatusPermintaanFormulir::Menunggu->value,
                StatusPermintaanFormulir::DataDiminta->value,
                StatusPermintaanFormulir::DataDikirim->value,
            ])
            ->exists();

        if ($adaTerbuka) {
            return back()->with('error', 'Anda masih memiliki permintaan yang belum selesai. Selesaikan dulu permintaan tersebut.');
        }

        DB::transaction(function () use ($validated, $user) {
            PermintaanFormulir::create([
                'no_permintaan' => PermintaanFormulir::nomorBaru(),
                'user_id' => $user->id,
                'status' => StatusPermintaanFormulir::Menunggu->value,
                'keperluan' => $validated['keperluan'] ?? null,
            ]);
        });

        return redirect()->route('nasabah.permintaan.index')
            ->with('success', 'Permintaan formulir terkirim. Administrasi akan memproses permintaan Anda.');
    }

    public function jawab(Request $request, PermintaanFormulir $permintaan): RedirectResponse
    {
        abort_unless((int) $permintaan->user_id === (int) $request->user()->getKey(), 403);

        $status = $permintaan->statusEnum();

        // Nasabah boleh mengisi selama menunggu, dan masih boleh memperbarui
        // setelah sempat dikirim (belum dibuatkan formulir oleh Admin).
        $bolehIsi = ($status?->menungguNasabah() ?? false)
            || $status === StatusPermintaanFormulir::DataDikirim;

        abort_unless($bolehIsi, 403);

        $aksi = $request->input('aksi') === 'kirim' ? 'kirim' : 'simpan';

        $fields = $permintaan->fieldDiminta();

        // Angket terstruktur (seperti Google Form): satu jawaban per field.
        if ($fields !== []) {
            return $this->jawabAngket($request, $permintaan, $fields, $aksi);
        }

        // Alur lama: Nasabah membalas catatan bebas Administrasi.
        $validated = $request->validate([
            'jawaban_nasabah' => ['nullable', 'string', 'max:2000'],
        ]);

        $catatan = trim((string) ($validated['jawaban_nasabah'] ?? ''));

        $permintaan->update([
            'jawaban_nasabah' => $catatan !== '' ? $catatan : null,
            'jawaban_data' => null,
            'status' => $aksi === 'kirim'
                ? StatusPermintaanFormulir::DataDikirim->value
                : $permintaan->status,
        ]);

        return back()->with('success', $aksi === 'kirim'
            ? 'Jawaban Anda terkirim ke Administrasi.'
            : 'Data berhasil disimpan. Anda dapat melanjutkan pengisian nanti.');
    }

    /**
     * Validasi & simpan jawaban angket sesuai field yang diminta Admin.
     *
     * Mode "simpan" mengizinkan jawaban sebagian, sedangkan mode "kirim"
     * mewajibkan field yang ditandai wajib.
     *
     * @param  array<int, array{key: string, grup: string, label: string, wajib: bool}>  $fields
     */
    private function jawabAngket(Request $request, PermintaanFormulir $permintaan, array $fields, string $aksi = 'kirim'): RedirectResponse
    {
        $rules = ['jawaban_data' => ['nullable', 'array']];
        $attributes = [];

        foreach ($fields as $i => $field) {
            $rules["jawaban_data.{$i}.jawaban"] = $aksi === 'kirim' && $field['wajib']
                ? ['required', 'string', 'max:2000']
                : ['nullable', 'string', 'max:2000'];
            $attributes["jawaban_data.{$i}.jawaban"] = $field['label'];
        }

        $validated = $request->validate($rules, [
            'jawaban_data.array' => 'Data jawaban tidak valid.',
        ], $attributes);

        $jawabanData = [];

        foreach ($fields as $i => $field) {
            $jawabanData[] = [
                'key' => $field['key'] ?? '',
                'label' => $field['label'],
                'jawaban' => trim((string) ($validated['jawaban_data'][$i]['jawaban'] ?? '')),
            ];
        }

        $catatan = trim((string) $request->input('jawaban_nasabah', ''));

        $permintaan->update([
            'jawaban_nasabah' => $catatan !== '' ? $catatan : null,
            'jawaban_data' => $jawabanData,
            'status' => $aksi === 'kirim'
                ? StatusPermintaanFormulir::DataDikirim->value
                : $permintaan->status,
        ]);

        return back()->with('success', $aksi === 'kirim'
            ? 'Jawaban Anda terkirim ke Administrasi.'
            : 'Data berhasil disimpan. Anda dapat melanjutkan pengisian nanti.');
    }

    public function batal(Request $request, PermintaanFormulir $permintaan): RedirectResponse
    {
        abort_unless((int) $permintaan->user_id === (int) $request->user()->getKey(), 403);

        $status = $permintaan->statusEnum();

        abort_unless($status?->bisaDibatalkan(), 403);

        $permintaan->delete();

        return back()->with('success', 'Permintaan formulir dibatalkan.');
    }
}
