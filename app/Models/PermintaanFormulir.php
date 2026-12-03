<?php

namespace App\Models;

use App\Enums\StatusPermintaanFormulir;
use App\Support\AngketFormulirTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Permintaan pembuatan formulir pembiayaan dari Nasabah ke Administrasi.
 *
 * Permintaan adalah "tiket" kerja: Nasabah mengajukan, Administrasi boleh
 * meminta data tambahan lebih dulu, lalu membuat formulir. Begitu formulir
 * jadi, tiket ditautkan ke record formulir dan berstatus selesai.
 */
class PermintaanFormulir extends Model
{
    protected $table = 'permintaan_formulir';

    protected $fillable = [
        'no_permintaan',
        'user_id',
        'status',
        'keperluan',
        'catatan_admin',
        'permintaan_data',
        'jawaban_nasabah',
        'jawaban_data',
        'formulir_id',
        'diproses_oleh',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'permintaan_data' => 'array',
        'jawaban_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formulir(): BelongsTo
    {
        return $this->belongsTo(PengajuanPembiayaan::class, 'formulir_id');
    }

    public function diprosesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function statusEnum(): ?StatusPermintaanFormulir
    {
        return StatusPermintaanFormulir::tryFrom((string) $this->status);
    }

    public function statusLabel(): string
    {
        return $this->statusEnum()?->label() ?? ucfirst((string) $this->status);
    }

    public function statusBadgeClass(): string
    {
        return $this->statusEnum()?->badgeClass() ?? 'badge-secondary';
    }

    public function statusIcon(): string
    {
        return $this->statusEnum()?->icon() ?? 'bi-circle';
    }

    /**
     * Apakah Administrasi mengirim angket data terstruktur (bukan sekadar
     * catatan bebas).
     */
    public function punyaAngket(): bool
    {
        return $this->fieldDiminta() !== [];
    }

    /**
     * Daftar field yang diminta Administrasi.
     *
     * Bentuk normal: [{key, label, wajib, tipe, opsi?, label_opsi?}, ...].
     * Data lama atau rusak disaring supaya view tidak pernah menerima label
     * kosong. `key` bersifat opsional (field buatan Admin bebas tidak punya
     * key yang terhubung ke formulir).
     *
     * @return array<int, array{key: string, grup: string, label: string, wajib: bool, tipe: string, opsi: array<int, string>, label_opsi: array<int, string>}>
     */
    public function fieldDiminta(): array
    {
        $fields = [];
        $allowedKeys = collect(AngketFormulirTemplate::semua())
            ->pluck('key')
            ->filter(fn (string $key): bool => $key !== '')
            ->flip();
        $seenKeys = [];

        foreach ((array) $this->permintaan_data as $field) {
            if (! is_array($field)) {
                continue;
            }

            $label = trim((string) ($field['label'] ?? ''));

            if ($label === '') {
                continue;
            }

            $tipe = (string) ($field['tipe'] ?? 'text');
            $opsi = array_values(array_filter(array_map(
                fn ($o): string => trim((string) $o),
                (array) ($field['opsi'] ?? [])
            ), fn (string $o): bool => $o !== ''));

            $labelOpsi = array_values(array_map(fn ($o): string => (string) $o, (array) ($field['label_opsi'] ?? $opsi)));

            $key = trim((string) ($field['key'] ?? ''));

            // Template hanya boleh merujuk input formulir yang dikenal.
            // Key kosong tetap valid untuk field tambahan yang dibuat Admin.
            if ($key !== '') {
                if (! $allowedKeys->has($key) || isset($seenKeys[$key])) {
                    continue;
                }

                $seenKeys[$key] = true;
            }

            $fields[] = [
                'key' => $key,
                'grup' => trim((string) ($field['grup'] ?? '')) ?: (AngketFormulirTemplate::grupUntukKey($key) ?? ''),
                'label' => $label,
                'wajib' => filter_var($field['wajib'] ?? false, FILTER_VALIDATE_BOOL),
                'tipe' => $tipe,
                'opsi' => $opsi,
                'label_opsi' => $labelOpsi,
            ];
        }

        return $fields;
    }

    /**
     * Jawaban angket yang dapat memetakan langsung ke field formulir.
     *
     * Hanya menyertakan jawaban yang memiliki `key` (berasal dari template
     * formulir) dan tidak kosong, sehingga aman dipakai sebagai isi awal
     * formulir di sisi Administrasi.
     *
     * @return array<string, string>
     */
    public function jawabanUntukFormulir(): array
    {
        $data = [];

        foreach ((array) $this->jawaban_data as $jawaban) {
            if (! is_array($jawaban)) {
                continue;
            }

            $key = trim((string) ($jawaban['key'] ?? ''));
            $nilai = trim((string) ($jawaban['jawaban'] ?? ''));

            if ($key !== '' && $nilai !== '') {
                $data[$key] = $nilai;
            }
        }

        return $data;
    }

    public function scopeMilikNasabah(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Nomor permintaan, mis. RQ-FORMULIR-2026-0001.
     *
     * Diambil dari nomor tertinggi supaya aman walau ada data yang dihapus.
     */
    public static function nomorBaru(): string
    {
        $prefix = 'RQ-FORMULIR-'.now()->year.'-';

        $urutan = self::query()
            ->where('no_permintaan', 'like', $prefix.'%')
            ->pluck('no_permintaan')
            ->map(function (string $no) use ($prefix): int {
                $suffix = (string) substr($no, strlen($prefix));

                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        return $prefix.str_pad((string) ($urutan + 1), 4, '0', STR_PAD_LEFT);
    }
}
