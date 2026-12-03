<?php

namespace App\Models;

use App\Enums\KategoriKekurangan;
use App\Enums\StatusBast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu baris dokumen pada Berita Acara Serah Terima (BAST).
 *
 * BAST kini berisi dokumen pribadi Nasabah (formulir pembiayaan, KTP, KK,
 * slip gaji, dll). Berkas fisik disimpan pada disk privat lewat tabel
 * `berkas`; kolom `berkas_id` menunjuk ke sana.
 */
class BastDokumen extends Model
{
    protected $table = 'bast';

    /**
     * Daftar dokumen pribadi Nasabah yang menjadi checklist BAST.
     */
    public const BAST_ITEMS = [
        'Formulir Pembiayaan',
        'Kartu Tanda Penduduk (KTP)',
        'Kartu Keluarga (KK)',
        'Slip Gaji',
    ];

    protected $fillable = [
        'pengajuan_id',
        'berkas_id',
        'is_draft',
        'nama_nasabah',
        'nama_dokumen',
        'status',
        'status_verifikasi',
        'uploaded_at',
        'tanggal_penerimaan',
        'keterangan',
        'catatan_admin',
    ];

    public static function getDocKey(string $name): string
    {
        $key = strtolower($name);
        $key = preg_replace('/[^a-z0-9]/', '_', $key);

        return preg_replace('/_+/', '_', $key);
    }

    /**
     * Kategori permintaan kelengkapan default untuk sebuah dokumen.
     */
    public static function kategoriUntuk(string $namaDokumen): KategoriKekurangan
    {
        return match (strtolower($namaDokumen)) {
            'slip gaji' => KategoriKekurangan::SlipGaji,
            default => KategoriKekurangan::Dokumen,
        };
    }

    protected function casts(): array
    {
        return [
            'tanggal_penerimaan' => 'date',
            'uploaded_at' => 'datetime',
            'is_draft' => 'boolean',
            'status_verifikasi' => StatusBast::class,
        ];
    }

    /* -----------------------------------------------------------------
     | Relasi
     |----------------------------------------------------------------*/

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPembiayaan::class, 'pengajuan_id');
    }

    public function berkas(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'berkas_id');
    }

    public function laporanKoreksi(): HasMany
    {
        return $this->hasMany(LaporanKoreksi::class, 'bast_id');
    }

    /**
     * Permintaan kelengkapan yang dibuat Admin untuk dokumen ini.
     */
    public function kekuranganBerkas(): HasMany
    {
        return $this->hasMany(KekuranganBerkas::class, 'bast_id');
    }

    /* -----------------------------------------------------------------
     | Helper status
     |----------------------------------------------------------------*/

    /**
     * Status verifikasi dokumen. Data lama ('Ada'/'Tidak Ada') tetap
     * ditafsirkan dengan benar.
     */
    public function statusBast(): StatusBast
    {
        $status = $this->status_verifikasi;

        if ($status instanceof StatusBast && $status !== StatusBast::Belum) {
            return $status;
        }

        if ($this->status === 'Ada') {
            return StatusBast::Diterima;
        }

        return $status instanceof StatusBast ? $status : StatusBast::Belum;
    }

    public function statusLabel(): string
    {
        return $this->statusBast()->label();
    }

    public function statusBadgeClass(): string
    {
        return $this->statusBast()->badgeClass();
    }

    public function punyaBerkas(): bool
    {
        return $this->berkas_id !== null;
    }

    public function sudahDiterima(): bool
    {
        return $this->statusBast()->sudahLengkap();
    }

    public function perluDilengkapi(): bool
    {
        return $this->statusBast()->perluDilengkapi();
    }

    public function getNamaBerkasAttribute(): string
    {
        $nama = trim($this->nama_nasabah ?? '');
        $slug = preg_replace('/[^a-zA-Z0-9]+/', '_', strtolower($nama));
        $slug = trim($slug, '_');

        $noPengajuan = $this->pengajuan?->no_pengajuan;

        if ($noPengajuan) {
            return sprintf('BAST_%s_%s', $slug ?: 'nasabah', $noPengajuan);
        }

        return sprintf('BAST_%s', $slug ?: 'nasabah');
    }
}
