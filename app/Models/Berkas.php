<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Metadata berkas (dokumen / foto) yang diunggah Nasabah.
 *
 * Berkas disimpan pada disk privat. Akses unduh hanya melalui
 * App\Http\Controllers\BerkasController yang memeriksa hak akses.
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama_berkas
 * @property string $path
 * @property string $original_name
 * @property string $extension
 * @property string $mime_type
 * @property int $ukuran_kb
 */
class Berkas extends Model
{
    protected $table = 'berkas';

    /**
     * Ekstensi yang diizinkan untuk unggahan nasabah.
     *
     * @var array<int, string>
     */
    public const EXTENSI_DOKUMEN = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

    /**
     * @var array<int, string>
     */
    public const EXTENSI_FOTO = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * @var array<int, string>
     */
    public const UKURAN_MAKS_KB = 4096;

    protected $fillable = [
        'user_id',
        'formulir_id',
        'kekurangan_berkas_id',
        'nama_berkas',
        'path',
        'original_name',
        'extension',
        'mime_type',
        'ukuran_kb',
        'checksum',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_kb' => 'integer',
        ];
    }

    /* -----------------------------------------------------------------
     | Relasi
     |----------------------------------------------------------------*/

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formulir(): BelongsTo
    {
        return $this->belongsTo(PengajuanPembiayaan::class, 'formulir_id');
    }

    public function kekuranganBerkas(): BelongsTo
    {
        return $this->belongsTo(KekuranganBerkas::class, 'kekurangan_berkas_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Slip gaji yang memakai berkas ini, bila ada.
     */
    public function slipGaji(): HasOne
    {
        return $this->hasOne(SlipGaji::class);
    }

    /* -----------------------------------------------------------------
     | Helper tampilan
     |----------------------------------------------------------------*/

    public function isFoto(): bool
    {
        return in_array($this->extension, self::EXTENSI_FOTO, true);
    }

    public function ukuranTerbaca(): string
    {
        if ($this->ukuran_kb < 1024) {
            return "{$this->ukuran_kb} KB";
        }

        return number_format($this->ukuran_kb / 1024, 1, ',', '.').' MB';
    }

    public function ekstensiLabel(): string
    {
        return strtoupper($this->extension);
    }

    public function icon(): string
    {
        return $this->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf';
    }
}
