<?php

namespace App\Models;

use App\Enums\KategoriKekurangan;
use App\Enums\StatusKekurangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Permintaan kekurangan data/berkas dari Admin yang harus dilengkapi Nasabah.
 *
 * @property int $id
 * @property int $formulir_id
 * @property int $user_id
 * @property string $nama_berkas
 * @property KategoriKekurangan $kategori
 * @property string $instruksi
 * @property Carbon|null $tenggat
 * @property StatusKekurangan $status
 */
class KekuranganBerkas extends Model
{
    protected $table = 'kekurangan_berkas';

    protected $fillable = [
        'formulir_id',
        'bast_id',
        'user_id',
        'nama_berkas',
        'kategori',
        'instruksi',
        'tenggat',
        'status',
        'created_by',
        'read_at',
        'responded_at',
        'verified_by',
        'verified_at',
        'verifikasi_catatan',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriKekurangan::class,
            'status' => StatusKekurangan::class,
            'tenggat' => 'date',
            'read_at' => 'datetime',
            'responded_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /* -----------------------------------------------------------------
     | Relasi
     |----------------------------------------------------------------*/

    public function formulir(): BelongsTo
    {
        return $this->belongsTo(PengajuanPembiayaan::class, 'formulir_id');
    }

    public function bast(): BelongsTo
    {
        return $this->belongsTo(BastDokumen::class, 'bast_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class, 'kekurangan_berkas_id');
    }

    /**
     * Berkas terakhir yang diunggah untuk permintaan ini.
     */
    public function berkasTerakhir(): HasMany
    {
        return $this->berkas()->latest();
    }

    /* -----------------------------------------------------------------
     | Scope
     |----------------------------------------------------------------*/

    public function scopeUntukNasabah(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Permintaan yang masih menjadi tugas terbuka bagi Nasabah.
     */
    public function scopeTerbuka(Builder $query): Builder
    {
        return $query->whereIn('status', [
            StatusKekurangan::Menunggu->value,
            StatusKekurangan::Ditolak->value,
        ]);
    }

    /**
     * Permintaan yang jasanya sudah diunggah Nasabah dan menunggu admin.
     */
    public function scopeMenungguVerifikasi(Builder $query): Builder
    {
        return $query->where('status', StatusKekurangan::MenungguVerifikasi->value);
    }

    /* -----------------------------------------------------------------
     | Helper tampilan
     |----------------------------------------------------------------*/

    public function statusLabel(): string
    {
        return $this->status->label();
    }

    public function statusBadgeClass(): string
    {
        return $this->status->badgeClass();
    }

    public function kategoriLabel(): string
    {
        return $this->kategori->label();
    }

    /**
     * Nasabah masih harus mengunggah berkas untuk permintaan ini?
     */
    public function perluUpload(): bool
    {
        return $this->kategori->perluBerkas() && $this->status->masihTerbuka();
    }

    public function sudahTerbaca(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Tandai permintaan sudah dibaca saat Nasabah membuka detailnya.
     */
    public function tandaiDibaca(): bool
    {
        if ($this->read_at !== null) {
            return false;
        }

        $this->forceFill(['read_at' => now()])->save();

        return true;
    }

    /**
     * Tenggat yang sudah lewat dan belum terpenuhi.
     */
    public function sudahLewatTenggat(): bool
    {
        return $this->tenggat !== null
            && $this->tenggat->isPast()
            && $this->status->masihTerbuka();
    }
}
