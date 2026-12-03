<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Slip gaji yang diunggah nasabah, bisa berupa dokumen (PDF) atau foto.
 *
 * Berkas fisiknya tidak disimpan di tabel ini, melainkan di `berkas` pada
 * disk privat. Kolom `berkas_id` menunjuk ke sana, sehingga unduhan tetap
 * melewati route bersandi yang memeriksa kepemilikan.
 *
 * @property int $id
 * @property int $user_id
 * @property int $berkas_id
 * @property Carbon|null $periode
 * @property float|null $penghasilan
 * @property string|null $keterangan
 * @property-read Berkas $berkas
 * @property-read User $user
 */
class SlipGaji extends Model
{
    use HasFactory;

    /**
     * Tabel tunggal (tidak jamak), jadi harus disebut eksplisit.
     * Tanpa baris ini Eloquent akan menebak `slip_gajis`.
     */
    protected $table = 'slip_gaji';

    protected $fillable = [
        'user_id',
        'berkas_id',
        'periode',
        'penghasilan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'penghasilan' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function berkas(): BelongsTo
    {
        return $this->belongsTo(Berkas::class);
    }

    /**
     * Slip gaji ini juga berfungsi sebagai lampiran pada sebuah pengajuan.
     */
    public function pengajuan(): ?PengajuanPembiayaan
    {
        return $this->berkas?->formulir;
    }

    /**
     * Label periode untuk ditampilkan, mis. "Agustus 2026".
     */
    public function periodeLabel(): string
    {
        return $this->periode?->translatedFormat('F Y') ?? '-';
    }

    /**
     * Apakah file slip gaji ini berupa foto (bukan dokumen arsip).
     */
    public function isFoto(): bool
    {
        return $this->berkas?->isFoto() ?? false;
    }
}
