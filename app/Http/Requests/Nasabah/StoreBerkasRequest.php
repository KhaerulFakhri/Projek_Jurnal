<?php

namespace App\Http\Requests\Nasabah;

use App\Models\Berkas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Unggah berkas pribadi Nasabah (KK, KTP, slip gaji, dll) secara mandiri.
 */
class StoreBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isNasabah() === true;
    }

    public function rules(): array
    {
        $maxKb = (int) config('berkas.max_kb', Berkas::UKURAN_MAKS_KB);

        $extensi = array_values(array_unique([
            ...config('berkas.extensi_dokumen', Berkas::EXTENSI_DOKUMEN),
            ...config('berkas.extensi_foto', Berkas::EXTENSI_FOTO),
        ]));

        return [
            'jenis' => ['required', Rule::in(['ktp', 'kk', 'slip_gaji', 'lainnya'])],
            'nama_lainnya' => ['nullable', 'required_if:jenis,lainnya', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'berkas' => ['required', 'file', 'mimes:'.implode(',', $extensi), 'max:'.$maxKb],
        ];
    }

    public function messages(): array
    {
        $format = strtoupper(implode(', ', [
            ...config('berkas.extensi_dokumen', Berkas::EXTENSI_DOKUMEN),
            ...config('berkas.extensi_foto', Berkas::EXTENSI_FOTO),
        ]));

        return [
            'jenis.required' => __('berkas.jenisRequired'),
            'jenis.in' => __('berkas.jenisInvalid'),
            'nama_lainnya.required_if' => __('berkas.namaLainnyaRequired'),
            'berkas.required' => __('berkas.fileRequired', ['format' => $format]),
            'berkas.mimes' => __('berkas.fileHint'),
            'berkas.max' => __('berkas.fileTooBig', [
                'max' => (int) config('berkas.max_kb', Berkas::UKURAN_MAKS_KB),
            ]),
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis' => __('berkas.jenis'),
            'nama_lainnya' => __('berkas.namaLainnya'),
            'keterangan' => __('berkas.keterangan'),
            'berkas' => __('berkas.file'),
        ];
    }

    /**
     * Nama dokumen final yang dipakai untuk label berkas.
     */
    public function namaBerkasFinal(): string
    {
        $jenis = $this->validated()['jenis'];

        return match ($jenis) {
            'ktp' => __('berkas.jenisKtp'),
            'kk' => __('berkas.jenisKk'),
            'slip_gaji' => __('berkas.jenisSlipGaji'),
            'lainnya' => trim($this->input('nama_lainnya') ?? ''),
            default => $jenis,
        };
    }
}