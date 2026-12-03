<?php

namespace App\Http\Requests\Admin;

use App\Enums\KategoriKekurangan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Admin membuat permintaan kelengkapan berkas untuk seorang Nasabah.
 *
 * Bisa memilih satu/beberapa dokumen BAST sekaligus, atau menuliskan
 * dokumen bebas (di luar checklist BAST).
 */
class StoreKekuranganBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrasi() === true;
    }

    public function rules(): array
    {
        return [
            'formulir_id' => ['required', 'integer', 'exists:formulir,id'],
            'bast_items' => ['nullable', 'array'],
            'bast_items.*' => ['string', 'max:255', Rule::in(\App\Models\BastDokumen::BAST_ITEMS)],
            'nama_berkas' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', Rule::in(array_keys(KategoriKekurangan::options()))],
            'instruksi' => ['required', 'string', 'max:2000'],
            'tenggat' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'formulir_id' => 'Formulir',
            'bast_items' => 'Dokumen BAST',
            'nama_berkas' => 'Nama dokumen',
            'instruksi' => 'Instruksi',
        ];
    }
}
