<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPermintaanFormulir;
use App\Http\Controllers\Controller;
use App\Models\PermintaanFormulir;
use App\Support\AngketFormulirTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Antrean permintaan formulir pembiayaan dari para Nasabah.
 *
 * Administrasi memproses permintaan dengan dua pilihan:
 *  1. Meminta data tambahan lebih dulu (Nasabah lalu menjawab), atau
 *  2. Langsung membuat formulir dari data yang sudah dimiliki nasabah.
 */
class PermintaanFormulirController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = PermintaanFormulir::with(['user', 'formulir'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('no_permintaan', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_rekening', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $permintaans = $query->paginate(15)->withQueryString();

        if ($permintaans->currentPage() > $permintaans->lastPage()) {
            return redirect()->to($permintaans->url(1));
        }

        $ringkasan = [
            'menunggu' => (clone $query)->where('status', StatusPermintaanFormulir::Menunggu->value)->count(),
            'data_dikirim' => (clone $query)->where('status', StatusPermintaanFormulir::DataDikirim->value)->count(),
            'selesai' => (clone $query)->where('status', StatusPermintaanFormulir::Selesai->value)->count(),
        ];

        return view('admin.permintaan-formulir.index', compact('permintaans', 'ringkasan'));
    }

    public function show(PermintaanFormulir $permintaan): View
    {
        $permintaan->load(['user', 'formulir', 'diprosesor']);

        $template = AngketFormulirTemplate::groups();

        return view('admin.permintaan-formulir.show', compact('permintaan', 'template'));
    }

    /**
     * Hapus tiket permintaan dari antrean Administrasi tanpa menghapus
     * formulir pembiayaan yang mungkin sudah dibuat dari tiket tersebut.
     */
    public function destroy(PermintaanFormulir $permintaan): RedirectResponse
    {
        $permintaan->delete();

        return redirect()->route('admin.permintaan.index')
            ->with('success', 'Permintaan formulir berhasil dihapus.');
    }

    /**
     * Administrasi meminta data tambahan sebelum formulir dibuat.
     *
     * Data diminta dapat berupa daftar field terstruktur (seperti Google Form)
     * dan/atau catatan penjelas bebas.
     */
    public function mintaData(Request $request, PermintaanFormulir $permintaan): RedirectResponse
    {
        $status = $permintaan->statusEnum();
        abort_unless($status !== null && $status->menungguAdmin(), 403);
        $allowedKeys = collect(AngketFormulirTemplate::semua())
            ->pluck('key')
            ->filter(fn (string $key): bool => $key !== '')
            ->flip();

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'permintaan_data' => ['nullable', 'array'],
            'permintaan_data.*.key' => ['nullable', 'string', 'max:100'],
            'permintaan_data.*.grup' => ['nullable', 'string', 'max:120'],
            'permintaan_data.*.label' => ['nullable', 'string', 'max:255'],
            'permintaan_data.*.tipe' => ['nullable', Rule::in(AngketFormulirTemplate::TIPE)],
            'permintaan_data.*.opsi_json' => ['nullable', 'string', 'max:4000'],
            'permintaan_data.*.opsi' => ['nullable', 'array'],
            'permintaan_data.*.opsi.*' => ['nullable', 'string', 'max:255'],
            'permintaan_data.*.label_opsi' => ['nullable', 'array'],
            'permintaan_data.*.label_opsi.*' => ['nullable', 'string', 'max:255'],
            'permintaan_data.*.wajib' => ['nullable'],
        ], [
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
            'permintaan_data.*.label.max' => 'Nama data maksimal 255 karakter.',
        ]);

        $fields = collect($validated['permintaan_data'] ?? [])
            ->map(function ($field) use ($allowedKeys): array {
                $pasangan = $this->pasanganOpsi($field);

                return [
                    'key' => trim((string) ($field['key'] ?? '')),
                    'grup' => trim((string) ($field['grup'] ?? '')),
                    'label' => trim((string) ($field['label'] ?? '')),
                    'tipe' => (string) ($field['tipe'] ?? 'text'),
                    'opsi' => array_column($pasangan, 'value'),
                    'label_opsi' => array_column($pasangan, 'label'),
                    'wajib' => filter_var($field['wajib'] ?? false, FILTER_VALIDATE_BOOL),
                ];
            })
            ->filter(fn (array $field): bool => $field['label'] !== '' && ($field['key'] === '' || $allowedKeys->has($field['key'])))
            ->unique(fn (array $field, int $index): string => $field['key'] !== '' ? 'field:'.$field['key'] : 'custom:'.$index)
            ->values()
            ->all();

        $catatan = trim((string) ($validated['catatan_admin'] ?? ''));

        if ($fields === [] && $catatan === '') {
            return back()->withErrors([
                'permintaan_data' => 'Tentukan minimal satu data yang diminta atau tuliskan catatan untuk nasabah.',
            ])->withInput();
        }

        $permintaan->update([
            'catatan_admin' => $catatan !== '' ? $catatan : null,
            'permintaan_data' => $fields !== [] ? $fields : null,
            // Jawaban lama dikosongkan supaya nasabah mengisi ulang data terbaru.
            'jawaban_nasabah' => null,
            'jawaban_data' => null,
            'status' => StatusPermintaanFormulir::DataDiminta->value,
            'diproses_oleh' => $request->user()->id,
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Permintaan data tambahan dikirim ke nasabah.');
    }

    /**
     * Normalisasi opsi field menjadi pasangan [value => label].
     *
     * Mendukung dua bentuk masukan: JSON `opsi_json` (dipakai form builder)
     * dan array mentah `opsi` + `label_opsi` (kompatibilitas & pengujian).
     *
     * @param  array<string, mixed>  $field
     * @return array<int, array{value: string, label: string}>
     */
    private function pasanganOpsi(array $field): array
    {
        $pasangan = [];

        $decoded = json_decode((string) ($field['opsi_json'] ?? ''), true);

        if (is_array($decoded)) {
            foreach ($decoded as $opt) {
                $value = is_array($opt) ? trim((string) ($opt['value'] ?? '')) : trim((string) $opt);
                $label = is_array($opt) ? trim((string) ($opt['label'] ?? '')) : $value;

                if ($value !== '') {
                    $pasangan[] = ['value' => $value, 'label' => $label !== '' ? $label : $value];
                }
            }
        }

        if ($pasangan !== []) {
            return $pasangan;
        }

        $opsi = array_values(array_filter(array_map(
            fn ($o): string => trim((string) $o),
            (array) ($field['opsi'] ?? [])
        ), fn (string $o): bool => $o !== ''));

        $labelOpsi = array_values(array_map(fn ($o): string => (string) $o, (array) ($field['label_opsi'] ?? [])));

        foreach ($opsi as $i => $value) {
            $label = trim((string) ($labelOpsi[$i] ?? ''));

            $pasangan[] = ['value' => $value, 'label' => $label !== '' ? $label : $value];
        }

        return $pasangan;
    }

    /**
     * Administrasi menolak permintaan (mis. data tidak memenuhi syarat).
     */
    public function tolak(Request $request, PermintaanFormulir $permintaan): RedirectResponse
    {
        $status = $permintaan->statusEnum();
        abort_unless($status !== null && $status->terbuka(), 403);

        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Tuliskan alasan penolakan permintaan.',
        ]);

        $permintaan->update([
            'catatan_admin' => $validated['catatan_admin'],
            'status' => StatusPermintaanFormulir::Ditolak->value,
            'diproses_oleh' => $request->user()->id,
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Permintaan berhasil ditolak.');
    }
}
