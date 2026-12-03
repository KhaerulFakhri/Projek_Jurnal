<?php

namespace App\Http\Requests\Nasabah;

use App\Models\Berkas;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Nasabah mengunggah berkas untuk melengkapi satu dokumen BAST.
 */
class UploadBastRequest extends FormRequest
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
            'berkas' => ['required', 'file', 'mimes:'.implode(',', $extensi), 'max:'.$maxKb],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.required' => __('kekurangan.fileRequired'),
            'berkas.mimes' => __('kekurangan.fileHint'),
            'berkas.max' => __('kekurangan.fileTooBig', ['max' => (int) config('berkas.max_kb', Berkas::UKURAN_MAKS_KB)]),
        ];
    }
}
