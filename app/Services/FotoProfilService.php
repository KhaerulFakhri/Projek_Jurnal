<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan foto profil pengguna.
 *
 * Foto profil memakai disk PRIVATE (sama seperti berkas nasabah) dan hanya
 * dapat diambil lewat route bersandi `foto.profil`, sehingga tidak bergantung
 * pada symlink `public/storage` dan tidak membuka data pengguna ke publik.
 */
class FotoProfilService
{
    public const DIR = 'foto-profil';

    public function disk(): string
    {
        return (string) config('berkas.disk', 'local');
    }

    /**
     * Simpan foto baru (foto lama ikut dihapus) dan perbarui kolom pengguna.
     */
    public function simpan(UploadedFile $file, User $user): string
    {
        $this->hapusFileLama($user);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $path = $file->storeAs(
            self::DIR,
            $user->id.'-'.bin2hex(random_bytes(8)).'.'.$ext,
            ['disk' => $this->disk()]
        );

        $user->forceFill(['foto_profil' => $path])->save();

        return (string) $path;
    }

    /**
     * Hapus foto profil pengguna (bila ada).
     */
    public function hapus(User $user): void
    {
        $this->hapusFileLama($user);

        $user->forceFill(['foto_profil' => null])->save();
    }

    public function ada(User $user): bool
    {
        $path = (string) $user->foto_profil;

        return $path !== '' && Storage::disk($this->disk())->exists($path);
    }

    private function hapusFileLama(User $user): void
    {
        $path = (string) $user->foto_profil;

        if ($path !== '' && Storage::disk($this->disk())->exists($path)) {
            Storage::disk($this->disk())->delete($path);
        }
    }
}
