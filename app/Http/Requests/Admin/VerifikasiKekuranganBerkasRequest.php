<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusKekurangan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Admin memverifikasi berkas yang diunggah Nasabah untuk sebuah
 * permintaan kelengkapan.
 */
class VerifikasiKekuranganBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrasi() === true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                StatusKekurangan::Diterima->value,
                StatusKekurangan::Ditolak->value,
            ])],
            'verifikasi_catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
