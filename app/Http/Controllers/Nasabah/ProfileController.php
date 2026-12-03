<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Services\FotoProfilService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Profil Nasabah: data akun, data pribadi, alamat, rekening, dan pekerjaan.
 *
 * Data di sini juga menjadi sumber auto-fill formulir: ketika Nasabah
 * mengetik nomor rekening yang sama dengan profilnya, field formulir
 * diisi otomatis dari data yang sudah pernah disimpan di profil.
 */
class ProfileController extends Controller
{
    public function show(): View
    {
        return view('nasabah.profile');
    }

    public function update(Request $request, FotoProfilService $foto): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => 'nullable|string|max:255',
            'email' => [
                'bail',
                'required',
                'string',
                'email:filter',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($user->id),
            ],

            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],

            'alamat' => ['nullable', 'string', 'max:1000'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'kelurahan' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'kota_kab' => ['nullable', 'string', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:255'],

            'no_rekening' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\-\s]+$/'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:255'],
            'bank_pemb_cair' => ['nullable', 'string', 'max:255'],

            'nama_pasangan' => ['nullable', 'string', 'max:255'],
            'no_ktp_pasangan' => ['nullable', 'string', 'max:16', 'regex:/^[0-9]{16}$/'],
            'pekerjaan' => ['nullable', 'string', 'max:255'],
            'penghasilan_bulanan' => ['nullable', 'numeric', 'min:0', 'max:99999999999999.99'],

            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'no_rekening.regex' => __('profile.rekeningFormat'),
            'no_ktp_pasangan.regex' => __('profile.noKtpPasanganFormat'),
            'penghasilan_bulanan.numeric' => __('profile.penghasilanNumeric'),
            'foto.image' => 'Foto profil berupa gambar (jpg, jpeg, png, atau webp).',
            'foto.max' => 'Ukuran foto profil maksimal 4096 KB.',
        ]);

        // NIK sengaja tidak bisa diubah dari sini (sudah disabled di view).
        unset($validated['nik']);

        if ($request->boolean('hapus_foto')) {
            $foto->hapus($user);
        }

        unset($validated['foto'], $validated['hapus_foto']);

        $user->update($validated);

        if ($request->hasFile('foto')) {
            $foto->simpan($request->file('foto'), $user);
        }

        return back()->with('success', __('profile.saved'));
    }

    /**
     * Auto-fill formulir: cek nomor rekening yang diketik Nasabah.
     *
     * PENTING untuk keamanan: endpoint ini hanya mengembalikan data bila
     * nomor rekening yang diketik SAMA dengan nomor rekening pada profil
     * nasabah yang sedang login. Dengan begitu tidak ada data pribadi
     * nasabah lain yang bisa dibaca hanya dengan menebak nomor rekening.
     */
    public function cariRekening(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'no_rekening' => ['required', 'string', 'max:50'],
        ]);

        $user = $request->user();

        // Bedakan "profil belum punya nomor rekening" dari "tidak cocok",
        // supaya frontend bisa memberi petunjuk yang tepat.
        if ($user->no_rekening === null || trim($user->no_rekening) === '') {
            return response()->json([
                'cocok' => false,
                'alasan' => 'profil_kosong',
            ]);
        }

        $cocok = $user->cocokkanNoRekening($validated['no_rekening']);

        if (! $cocok) {
            return response()->json([
                'cocok' => false,
                'alasan' => 'tidak_cocok',
            ]);
        }

        $data = array_filter(
            $user->dataPribadiOtomatis(),
            fn (?string $nilai): bool => $nilai !== null && trim($nilai) !== ''
        );

        return response()->json([
            'cocok' => true,
            'lengkap' => $data !== [],
            'data' => $data,
        ]);
    }
}
