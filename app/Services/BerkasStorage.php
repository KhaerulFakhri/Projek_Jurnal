<?php

namespace App\Services;

use App\Models\Berkas;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan berkas sensitif Nasabah (slip gaji, KTP, foto) ke disk PRIVAT.
 *
 * Keamanan:
 *  1. Berkas TIDAK disimpan di disk `public`, sehingga tidak dapat diakses
 *     tanpa melewati route bersandi (App\Http\Controllers\BerkasController).
 *  2. Nama file asli dari user tidak pernah dipakai sebagai path; digunakan
 *     nama acak (UUID) untuk mencegah path traversal dan tebak-tebakan URL.
 *  3. Direktori dipisahkan per pengguna agar mudah diaudit.
 */
class BerkasStorage
{
    /**
     * Prefix direktori untuk berkas jawaban kekurangan.
     */
    public const PREFIX_KEKURANGAN = 'kekurangan-ujian';

    /**
     * Prefix direktori untuk slip gaji yang diunggah sukarela.
     */
    public const PREFIX_SLIP_GAJI = 'slip-gaji';

    /**
     * Prefix direktori untuk dokumen kelengkapan BAST.
     */
    public const PREFIX_BAST = 'bast';

    /**
     * Prefix direktori untuk berkas pribadi yang diunggah langsung Nasabah.
     */
    public const PREFIX_BERKAS = 'berkas';

    /**
     * Disk privat. Override lewat config('berkas.disk') bila perlu.
     */
    public function disk(): string
    {
        return (string) config('berkas.disk', 'local');
    }

    /**
     * Simpan file dan buat record metadata-nya.
     */
    public function store(
        UploadedFile $file,
        User $owner,
        string $namaBerkas,
        ?int $formulirId = null,
        ?int $kekuranganBerkasId = null,
        string $prefix = self::PREFIX_KEKURANGAN
    ): Berkas {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $basename = (string) Str::uuid();

        // Direktori per pengguna, lalu per bulan, agar folder tidak menumpuk.
        $directory = sprintf(
            '%s/nasabah-%d/%s',
            $prefix,
            $owner->getKey(),
            now()->format('Y/m')
        );

        $path = $file->storeAs($directory, "{$basename}.{$extension}", ['disk' => $this->disk()]);

        return Berkas::create([
            'user_id' => $owner->getKey(),
            'formulir_id' => $formulirId,
            'kekurangan_berkas_id' => $kekuranganBerkasId,
            'nama_berkas' => $namaBerkas,
            'path' => $path,
            // Nama asli tetap disimpan untuk ditampilkan, tetapi dibersihkan
            // dari karakter kontrol/needle yang bisa dipakai untuk XSS.
            'original_name' => $this->namaAsliBersih($file),
            'extension' => $extension,
            'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'ukuran_kb' => max(1, (int) ceil($file->getSize() / 1024)),
            'checksum' => hash_file('sha256', $file->getRealPath()) ?: null,
            'uploaded_by' => $owner->getKey(),
        ]);
    }

    /**
     * Hapus record + file fisik.
     */
    public function delete(Berkas $berkas): void
    {
        $path = $berkas->path;

        $berkas->delete();

        if ($path && Storage::disk($this->disk())->exists($path)) {
            Storage::disk($this->disk())->delete($path);
        }
    }

    /**
     * Bersihkan nama file asli dari karakter berbahaya / control character.
     */
    private function namaAsliBersih(UploadedFile $file): string
    {
        $name = basename($file->getClientOriginalName());

        $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? $name;
        $name = preg_replace('/[^\p{L}\p{N}\.\-_ ]/u', '_', $name) ?? $name;

        return Str::limit(trim($name) ?: 'berkas', 200, '');
    }
}
