<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use RuntimeException;

/**
 * Unduh berkas Nasabah (slip gaji, KTP, foto, dll).
 *
 * Berkas disimpan di disk PRIVAT sehingga URL-nya tidak dapat ditebak dan
 * tidak bisa diakses tanpa melewati route ini. Otorisasi di sini:
 *  - Pemilik berkas (nasabah) boleh mengunduh.
 *  - Admin / Branch Manager boleh mengunduh berkas yang terkait pengajuan
 *    yang menjadi tanggung jawabnya.
 *  - Selain itu: 403.
 */
class BerkasController extends Controller
{
    public function __invoke(Request $request, Berkas $berkas): StreamedResponse
    {
        abort_unless($this->bolehAkses($request, $berkas), 403);

        $disk = Storage::disk((string) config('berkas.disk', 'local'));

        abort_unless($disk->exists($berkas->path), 404);

        $stream = $disk->readStream($berkas->path);

        if (! is_resource($stream)) {
            throw new RuntimeException('Unable to open the requested file for download.');
        }

        return response()->streamDownload(
            static function () use ($stream): void {
                try {
                    fpassthru($stream);
                } finally {
                    fclose($stream);
                }
            },
            $berkas->original_name,
            ['Content-Type' => $berkas->mime_type]
        );
    }

    /**
     * Pratinjau inline di popup. Hanya untuk berkas foto (JPG/PNG/WebP)
     * agar aman disajikan lewat <img>; dokumen lain mengunduh seperti biasa.
     */
    public function preview(Request $request, Berkas $berkas): StreamedResponse
    {
        abort_unless($this->bolehAkses($request, $berkas), 403);

        abort_unless(str_starts_with((string) $berkas->mime_type, 'image/'), 404);

        $disk = Storage::disk((string) config('berkas.disk', 'local'));

        abort_unless($disk->exists($berkas->path), 404);

        $stream = $disk->readStream($berkas->path);

        if (! is_resource($stream)) {
            throw new RuntimeException('Unable to open the requested image for preview.');
        }

        return response()->stream(
            static function () use ($stream): void {
                try {
                    fpassthru($stream);
                } finally {
                    fclose($stream);
                }
            },
            200,
            [
                'Content-Type' => $berkas->mime_type,
                'Cache-Control' => 'private, max-age=3600',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    private function bolehAkses(Request $request, Berkas $berkas): bool
    {
        $user = $request->user();

        if ($user === null) {
            return false;
        }

        // Pemilik berkas.
        if ((int) $berkas->user_id === (int) $user->getKey()) {
            return true;
        }

        // Admin & Branch Manager dapat melihat seluruh dokumen nasabah
        // sebagai bagian dari tugas pemeriksaan berkas.
        return $user->isAdministrasi() || $user->isBranchManager();
    }
}
