<?php

namespace App\Http\Controllers;

use App\Services\FotoProfilService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Profil akun untuk peran non-nasabah (Administrasi & Branch Manager).
 *
 * Nasabah memakai halaman profilnya sendiri (`Nasabah\ProfileController`)
 * karena datanya jauh lebih lengkap; halaman ini hanya untuk data akun
 * dasar plus foto profil.
 */
class ProfileController extends Controller
{
    public function __construct(private readonly FotoProfilService $foto) {}

    public function show(): View
    {
        return view('profile.show');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'bail', 'required', 'string', 'email:filter', 'max:255',
                Rule::unique('pengguna', 'email')->ignore($user->id),
            ],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'email.unique' => 'Email sudah digunakan akun lain.',
            'foto.image' => 'Foto profil berupa gambar (jpg, jpeg, png, atau webp).',
            'foto.max' => 'Ukuran foto profil maksimal 4096 KB.',
        ]);

        if ($request->boolean('hapus_foto')) {
            $this->foto->hapus($user);
        }

        unset($validated['foto'], $validated['hapus_foto']);

        $user->update($validated);

        if ($request->hasFile('foto')) {
            $this->foto->simpan($request->file('foto'), $user);
        }

        return back()->with('success', __('profile.saved'));
    }
}
