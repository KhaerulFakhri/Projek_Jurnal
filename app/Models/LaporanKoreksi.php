<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKoreksi extends Model
{
    protected $table = 'laporan_koreksi';

    public const STATUSES = ['baru', 'diproses', 'selesai', 'ditolak'];

    protected $fillable = [
        'user_id',
        'sumber',
        'formulir_id',
        'bast_id',
        'catatan',
        'status',
        'read_at',
        'respon',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function scopeBelumDibaca($query)
    {
        return $query->where('status', 'baru')->whereNull('read_at');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formulir(): BelongsTo
    {
        return $this->belongsTo(PengajuanPembiayaan::class, 'formulir_id');
    }

    public function bast(): BelongsTo
    {
        return $this->belongsTo(BastDokumen::class, 'bast_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function sumberLabel(): string
    {
        return $this->sumber === 'bast' ? 'BAST' : 'Formulir';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'baru' => 'Baru',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'baru' => 'badge-danger',
            'diproses' => 'badge-warning',
            'selesai' => 'badge-success',
            'ditolak' => 'badge-secondary',
            default => 'badge-secondary',
        };
    }

    public function target(): ?string
    {
        if ($this->sumber === 'bast' && $this->bast) {
            return $this->bast->nama_berkas;
        }

        if ($this->formulir) {
            return $this->formulir->nama_berkas;
        }

        return null;
    }
}
