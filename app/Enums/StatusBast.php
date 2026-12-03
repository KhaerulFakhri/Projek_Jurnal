<?php

namespace App\Enums;

/**
 * Status verifikasi satu dokumen BAST milik Nasabah.
 *
 * Alur: Belum -> (Nasabah unggah) -> Menunggu -> (Admin verifikasi)
 *       -> Diterima / Ditolak. Ditolak boleh diunggah ulang Nasabah.
 */
enum StatusBast: string
{
    case Belum = 'belum';
    case Menunggu = 'menunggu';
    case Diterima = 'diterima';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return __('bast.status'.$this->name);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Belum => 'badge-danger',
            self::Menunggu => 'badge-warning',
            self::Diterima => 'badge-success',
            self::Ditolak => 'badge-secondary',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Belum => 'bi-dash-circle',
            self::Menunggu => 'bi-hourglass-split',
            self::Diterima => 'bi-check-circle',
            self::Ditolak => 'bi-x-circle',
        };
    }

    /**
     * Sudah lengkap / disetujui admin.
     */
    public function sudahLengkap(): bool
    {
        return $this === self::Diterima;
    }

    /**
     * Masih menunggu Nasabah melengkapi / mengunggah ulang.
     */
    public function perluDilengkapi(): bool
    {
        return in_array($this, [self::Belum, self::Ditolak], true);
    }

    /**
     * Menunggu Admin memeriksa berkas.
     */
    public function menungguVerifikasi(): bool
    {
        return $this === self::Menunggu;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            fn (array $carry, self $s) => $carry + [$s->value => $s->label()],
            []
        );
    }
}
