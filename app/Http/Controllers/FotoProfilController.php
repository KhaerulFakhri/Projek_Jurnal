<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FotoProfilService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyajikan foto profil pengguna yang tersimpan pada disk privat.
 *
 * Route berada di dalam group `auth`, sehingga hanya pengguna yang sudah
 * login yang dapat melihat foto (sidebar, navbar, data nasabah).
 */
class FotoProfilController extends Controller
{
    public function __invoke(Request $request, User $user, FotoProfilService $foto): Response
    {
        // Foto profil tersimpan pada disk privat: hanya pemiliknya dan
        // pengguna yang berwenang mengelola data nasabah yang boleh melihat.
        $peminta = $request->user();
        abort_unless(
            (int) $peminta->getKey() === (int) $user->getKey()
                || $peminta->isAdministrasi()
                || $peminta->isBranchManager(),
            403
        );

        $path = (string) $user->foto_profil;

        abort_unless($path !== '' && Storage::disk($foto->disk())->exists($path), 404);

        $fullPath = Storage::disk($foto->disk())->path($path);

        return response()->file($fullPath, [
            'Content-Type' => mime_content_type($fullPath) ?: 'image/jpeg',
        ]);
    }
}
