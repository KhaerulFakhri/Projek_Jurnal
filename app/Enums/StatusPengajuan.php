<?php

namespace App\Enums;

/**
 * Status siklus hidup pengajuan pembiayaan.
 *
 * SPECIFIKASI: pengajuan dikelompokkan menjadi dua kategori utama yang
 * dipakai pada report & tracking:
 *   - "On Progress"  => masih berjalan / sedang diverifikasi
 *   - "Selesai"      => sudah beres (disetujui atau ditolak)
 *
 * Enums ini menjadi SATU-SATUNYA sumber kebenaran (single source of truth)
 * untuk seluruh label, warna badge, dan pengelompokan status.
 */
enum StatusPengajuan: string
{
    case Diajukan = 'diajukan';
    case VerifikasiData = 'verifikasi_data';
    case VerifikasiDokumen = 'verifikasi_dokumen';
    case Diproses = 'diproses';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';

    /* -----------------------------------------------------------------
     | Kategori laporan
     |----------------------------------------------------------------*/

    public const KATEGORI_ON_PROGRESS = 'on_progress';

    public const KATEGORI_SELESAI = 'selesai';

    /**
     * Status yang masih berjalan (dalam proses verifikasi).
     *
     * @return array<int, string>
     */
    public static function onProgress(): array
    {
        return [
            self::Diajukan->value,
            self::VerifikasiData->value,
            self::VerifikasiDokumen->value,
            self::Diproses->value,
        ];
    }

    /**
     * Status yang sudah selesai diproses.
     *
     * @return array<int, string>
     */
    public static function selesai(): array
    {
        return [
            self::Disetujui->value,
            self::Ditolak->value,
        ];
    }

    /**
     * Status yang diperbolehkan saat admin mengubah status.
     *
     * @return array<int, string>
     */
    public static function transitionsFrom(self $current): array
    {
        return match ($current) {
            self::Diajukan => [self::VerifikasiData, self::VerifikasiDokumen, self::Ditolak],
            self::VerifikasiData => [self::VerifikasiDokumen, self::Diproses, self::Ditolak],
            self::VerifikasiDokumen => [self::Diproses, self::VerifikasiData, self::Ditolak],
            self::Diproses => [self::Disetujui, self::Ditolak],
            self::Disetujui, self::Ditolak => [],
        };
    }

    public function isOnProgress(): bool
    {
        return in_array($this->value, self::onProgress(), true);
    }

    public function isSelesai(): bool
    {
        return ! $this->isOnProgress();
    }

    /**
     * Kategori laporan untuk status ini.
     */
    public function kategori(): string
    {
        return $this->isOnProgress() ? self::KATEGORI_ON_PROGRESS : self::KATEGORI_SELESAI;
    }

    public function label(): string
    {
        return __('status.'.$this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Diajukan => 'badge-info',
            self::VerifikasiData => 'badge-warning',
            self::VerifikasiDokumen => 'badge-warning',
            self::Diproses => 'badge-primary',
            self::Disetujui => 'badge-success',
            self::Ditolak => 'badge-danger',
        };
    }

    /**
     * CSS badge untuk pengelompokan laporan (On Progress / Selesai).
     */
    public function kategoriBadgeClass(): string
    {
        return $this->isOnProgress() ? 'badge-info' : 'badge-success';
    }

    /**
     * Daftar lengkap untuk dropdown filter.
     *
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

    /**
     * Opsi filter kategori laporan (On Progress / Selesai).
     *
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_ON_PROGRESS => __('report.kategoriOnProgress'),
            self::KATEGORI_SELESAI => __('report.kategoriSelesai'),
        ];
    }

    public static function nilaiDariKategori(?string $kategori): ?array
    {
        return match ($kategori) {
            self::KATEGORI_ON_PROGRESS => self::onProgress(),
            self::KATEGORI_SELESAI => self::selesai(),
            default => null,
        };
    }
}
