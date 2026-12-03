<?php

namespace App\Enums;

use App\Models\Berkas;

/**
 * Jenis kekurangan yang diminta Admin dari Nasabah.
 */
enum KategoriKekurangan: string
{
    case Data = 'data';
    case Dokumen = 'dokumen';
    case Foto = 'foto';
    case SlipGaji = 'slip_gaji';

    public function label(): string
    {
        return __('kekurangan.kategori'.$this->name);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Data => 'badge-info',
            self::Dokumen => 'badge-primary',
            self::Foto => 'badge-warning',
            self::SlipGaji => 'badge-success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Data => 'bi-pencil-square',
            self::Dokumen => 'bi-file-earmark-text',
            self::Foto => 'bi-camera',
            self::SlipGaji => 'bi-cash-coin',
        };
    }

    /**
     * Apakah kategori ini menuntut Nasabah mengunggah berkas.
     */
    public function perluBerkas(): bool
    {
        return $this !== self::Data;
    }

    /**
     * Apakah kategori ini WAJIB berupa foto (bukan dokumen arsip).
     */
    public function isFoto(): bool
    {
        return $this === self::Foto;
    }

    /**
     * Apakah kategori ini menerima foto.
     *
     * `Foto` mewajibkan gambar, sedangkan `SlipGaji` menerima gambar ATAU
     * berkas PDF, jadi bedanya ada di {@see self::wajibGambar()}.
     */
    public function bolehFoto(): bool
    {
        return $this === self::Foto || $this === self::SlipGaji;
    }

    /**
     * Apakah file yang diunggah harus benar-benar gambar asli.
     */
    public function wajibGambar(): bool
    {
        return $this === self::Foto;
    }

    /**
     * Daftar ekstensi yang boleh diunggah untuk kategori ini.
     *
     * @return array<int, string>
     */
    public function extensi(): array
    {
        $foto = config('berkas.extensi_foto', Berkas::EXTENSI_FOTO);
        $dokumen = config('berkas.extensi_dokumen', Berkas::EXTENSI_DOKUMEN);

        return match ($this) {
            self::Foto => $foto,
            self::Dokumen => $dokumen,
            self::SlipGaji => array_values(array_unique([...$dokumen, ...$foto])),
            self::Data => [],
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            fn (array $carry, self $k) => $carry + [$k->value => $k->label()],
            []
        );
    }
}
