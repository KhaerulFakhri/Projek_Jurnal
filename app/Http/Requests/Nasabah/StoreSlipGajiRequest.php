<?php

namespace App\Http\Requests\Nasabah;

use App\Models\Berkas;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Unggah slip gaji yang bisa berupa dokumen (PDF) atau foto (JPG/PNG).
 */
class StoreSlipGajiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isNasabah() === true;
    }

    public function rules(): array
    {
        $maxKb = (int) config('berkas.max_kb', Berkas::UKURAN_MAKS_KB);

        // Dokumen dan foto sama-sama boleh, jadi mimes memakai gabungan.
        $extensi = array_values(array_unique([
            ...config('berkas.extensi_dokumen', Berkas::EXTENSI_DOKUMEN),
            ...config('berkas.extensi_foto', Berkas::EXTENSI_FOTO),
        ]));

        return [
            'periode' => ['nullable', 'date_format:Y-m'],
            'penghasilan' => ['nullable', 'numeric', 'min:0', 'max:99999999999999.99'],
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
            'berkas.required' => __('slipGaji.fileRequired', ['format' => $format]),
            'berkas.mimes' => __('slipGaji.fileHint'),
            'berkas.max' => __('slipGaji.fileTooBig', [
                'max' => (int) config('berkas.max_kb', Berkas::UKURAN_MAKS_KB),
            ]),
            'periode.date_format' => __('slipGaji.periodeInvalid'),
            'penghasilan.numeric' => __('slipGaji.penghasilanInvalid'),
            'penghasilan.min' => __('slipGaji.penghasilanInvalid'),
        ];
    }

    public function attributes(): array
    {
        return [
            'periode' => __('slipGaji.periode'),
            'penghasilan' => __('slipGaji.penghasilan'),
            'keterangan' => __('slipGaji.keterangan'),
            'berkas' => __('slipGaji.file'),
        ];
    }
}
