<?php

namespace App\Enums;

/**
 * Siklus hidup sebuah permintaan kekurangan berkas.
 *
 * Alur: Menunggu -> (Nasabah unggah) -> Menunggu Verifikasi
 *       -> (Admin verifikasi) -> Diterima / Ditolak
 */
enum StatusKekurangan: string
{
    case Menunggu = 'menunggu';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Diterima = 'diterima';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return __('kekurangan.status'.$this->name);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Menunggu => 'badge-danger',
            self::MenungguVerifikasi => 'badge-warning',
            self::Diterima => 'badge-success',
            self::Ditolak => 'badge-secondary',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Menunggu => 'bi-hourglass-split',
            self::MenungguVerifikasi => 'bi-cloud-arrow-up',
            self::Diterima => 'bi-check-circle',
            self::Ditolak => 'bi-x-circle',
        };
    }

    /**
     * Apakah masih menjadi tugas terbuka bagi Nasabah.
     */
    public function masihTerbuka(): bool
    {
        return in_array($this, [self::Menunggu, self::Ditolak], true);
    }

    /**
     * Status yang boleh dipilih Admin saat memverifikasi berkas.
     *
     * @return array<int, string>
     */
    public function transisiVerifikasi(): array
    {
        return match ($this) {
            self::MenungguVerifikasi => [self::Diterima->value, self::Ditolak->value],
            default => [],
        };
    }

    /**
     * @return array<string, array{label: string, class: string}>
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            fn (array $carry, self $s) => $carry + [$s->value => [
                'label' => $s->label(),
                'class' => $s->badgeClass(),
            ]],
            []
        );
    }
}
