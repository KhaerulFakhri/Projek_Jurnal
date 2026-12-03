<?php

namespace App\Models;

use App\Enums\RoleName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
        'nik',
        'no_hp',
        'foto_profil',
        'no_rekening',
        'atas_nama_rekening',
        'bank_pemb_cair',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kota_kab',
        'provinsi',
        'nama_pasangan',
        'no_ktp_pasangan',
        'pekerjaan',
        'penghasilan_bulanan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'penghasilan_bulanan' => 'decimal:2',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Formulir pembiayaan yang dimiliki nasabah ini.
     */
    public function formulir(): HasMany
    {
        return $this->hasMany(PengajuanPembiayaan::class, 'user_id');
    }

    /**
     * Permintaan kekurangan berkas yang harus dilengkapi nasabah ini.
     */
    public function kekuranganBerkas(): HasMany
    {
        return $this->hasMany(KekuranganBerkas::class, 'user_id');
    }

    /**
     * Berkas (dokumen/foto) yang diunggah nasabah ini.
     */
    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class, 'user_id');
    }

    /**
     * Slip gaji yang diunggah nasabah ini (dokumen atau foto).
     */
    public function slipGaji(): HasMany
    {
        return $this->hasMany(SlipGaji::class);
    }

    /**
     * Permintaan formulir pembiayaan yang diajukan nasabah ini.
     */
    public function permintaanFormulir(): HasMany
    {
        return $this->hasMany(PermintaanFormulir::class, 'user_id');
    }

    /**
     * URL foto profil bila sudah diunggah, selain itu null.
     */
    public function urlFotoProfil(): ?string
    {
        $path = trim((string) $this->foto_profil);

        return $path === '' ? null : asset('storage/'.$path);
    }

    /**
     * Apakah nasabah ini punya data pribadi yang wajib untuk formulir.
     */
    public function dataFormulirLengkap(): bool
    {
        return trim((string) $this->nik) !== ''
            && trim((string) $this->name) !== ''
            && trim((string) $this->alamat) !== '';
    }

    /**
     * Data milik nasabah yang dipakai sebagai isi awal formulir pembiayaan.
     *
     * Dipakai oleh Administrasi: pencarian nomor rekening dan pembukaan
     * formulir dari sebuah permintaan, sehingga keduanya selalu menghasilkan
     * isian yang sama.
     *
     * @return array<string, mixed>
     */
    public function dataUntukFormulir(): array
    {
        $data = array_filter(
            [
                'no_ktp_pemohon' => $this->nik,
                'nama_pemohon' => $this->name,
                'email_pemohon' => $this->email,
                'no_hp_pemohon' => $this->no_hp,
                'jenis_kelamin_pemohon' => $this->jenis_kelamin,
                'alamat_ktp_pemohon' => $this->alamat,
                'rt_ktp' => $this->rt,
                'rw_ktp' => $this->rw,
                'kelurahan_ktp' => $this->kelurahan,
                'kecamatan_ktp' => $this->kecamatan,
                'kota_kab_ktp' => $this->kota_kab,
                'provinsi_ktp' => $this->provinsi,
                'nama_pasangan' => $this->nama_pasangan,
                'no_ktp_pasangan' => $this->no_ktp_pasangan,
                'pekerjaan_pemohon' => $this->pekerjaan,
                'penghasilan_bulanan_pemohon' => $this->penghasilan_bulanan !== null
                    ? number_format((float) $this->penghasilan_bulanan, 0, ',', '.')
                    : null,
                'atas_nama_rekening' => $this->atas_nama_rekening,
                'bank_pemb_cair' => $this->bank_pemb_cair,
            ],
            fn ($nilai): bool => $nilai !== null && trim((string) $nilai) !== ''
        );

        $data['no_rekening'] = (string) $this->no_rekening;
        $data['user_id'] = (string) $this->id;

        return $data;
    }

    /**
     * Permintaan kekurangan berkas yang belum selesai diperbaiki.
     */
    public function kekuranganBerkasTerbuka(): HasMany
    {
        return $this->kekuranganBerkas()->terbuka();
    }

    /**
     * Data pribadi yang sudah terisi pada profil nasabah.
     *
     * Dipakai untuk mengisi data awal formulir permintaan dan auto-fill
     * formulir berdasarkan nomor rekening.
     *
     * @return array<string, string>
     */
    public function dataPribadiOtomatis(): array
    {
        return [
            'no_ktp_pemohon' => (string) $this->nik,
            'nama_pemohon' => (string) $this->name,
            'email_pemohon' => (string) $this->email,
            'no_hp_pemohon' => (string) $this->no_hp,
            'jenis_kelamin_pemohon' => (string) $this->jenis_kelamin,
            'alamat_ktp_pemohon' => (string) $this->alamat,
            'rt_ktp' => (string) $this->rt,
            'rw_ktp' => (string) $this->rw,
            'kelurahan_ktp' => (string) $this->kelurahan,
            'kecamatan_ktp' => (string) $this->kecamatan,
            'kota_kab_ktp' => (string) $this->kota_kab,
            'provinsi_ktp' => (string) $this->provinsi,
            'atas_nama_rekening' => (string) $this->atas_nama_rekening,
            'bank_pemb_cair' => (string) $this->bank_pemb_cair,
            'nama_pasangan' => (string) $this->nama_pasangan,
            'no_ktp_pasangan' => (string) $this->no_ktp_pasangan,
            'pekerjaan_pemohon' => (string) $this->pekerjaan,
            'penghasilan_bulanan_pemohon' => $this->penghasilan_bulanan !== null
                ? number_format((float) $this->penghasilan_bulanan, 0, ',', '.')
                : '',
        ];
    }

    /**
     * Apakah nomor rekening sudah tercatat pada profil nasabah ini.
     *
     * Perbandingan mengabaikan spasi dan tanda hubung supaya "1234-5678"
     * tetap cocok dengan "12345678".
     */
    public function cocokkanNoRekening(string $noRekening): bool
    {
        $tersimpan = $this->no_rekening;

        if ($tersimpan === null || trim($tersimpan) === '') {
            return false;
        }

        $normalisasi = fn (?string $nilai): string => (string) preg_replace('/[^0-9A-Za-z]/', '', (string) $nilai);

        return $normalisasi($tersimpan) !== '' && hash_equals(
            mb_strtolower($normalisasi($tersimpan)),
            mb_strtolower($normalisasi($noRekening))
        );
    }

    public function isAdministrasi(): bool
    {
        return $this->role?->nama_role === RoleName::Administrasi->value;
    }

    public function isBranchManager(): bool
    {
        return $this->role?->nama_role === RoleName::BranchManager->value;
    }

    public function isNasabah(): bool
    {
        return $this->role?->nama_role === RoleName::Nasabah->value;
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    public function roleName(): ?RoleName
    {
        return $this->role ? RoleName::from($this->role->nama_role) : null;
    }
}
