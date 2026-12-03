<?php

namespace App\Enums;

/**
 * Siklus hidup permintaan formulir pembiayaan dari Nasabah.
 *
 * Alur: Menunggu -> (Admin minta data tambahan) -> Data Diminta
 *       -> (Nasabah menjawab) -> Data Dikirim -> (Admin buat formulir) -> Selesai
 * Admin juga boleh menolak permintaan kapan pun selama belum selesai.
 */
enum StatusPermintaanFormulir: string
{
    case Menunggu = 'menunggu';
    case DataDiminta = 'data_diminta';
    case DataDikirim = 'data_dikirim';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return __('permintaan.status'.$this->name);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Menunggu => 'badge-warning',
            self::DataDiminta => 'badge-info',
            self::DataDikirim => 'badge-primary',
            self::Selesai => 'badge-success',
            self::Ditolak => 'badge-danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Menunggu => 'bi-hourglass-split',
            self::DataDiminta => 'bi-chat-left-text',
            self::DataDikirim => 'bi-reply',
            self::Selesai => 'bi-check-circle',
            self::Ditolak => 'bi-x-circle',
        };
    }

    /**
     * Masih terbuka: dapat diproses lebih lanjut oleh Admin / Nasabah.
     */
    public function terbuka(): bool
    {
        return in_array($this, [self::Menunggu, self::DataDiminta, self::DataDikirim], true);
    }

    /**
     * Status yang menunggu tindak lanjut Administrasi.
     */
    public function menungguAdmin(): bool
    {
        return in_array($this, [self::Menunggu, self::DataDikirim], true);
    }

    /**
     * Status yang menunggu jawaban Nasabah.
     */
    public function menungguNasabah(): bool
    {
        return $this === self::DataDiminta;
    }

    /**
     * Apakah Nasabah masih boleh membatalkan permintaannya.
     */
    public function bisaDibatalkan(): bool
    {
        return in_array($this, [self::Menunggu, self::DataDiminta, self::DataDikirim], true);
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
