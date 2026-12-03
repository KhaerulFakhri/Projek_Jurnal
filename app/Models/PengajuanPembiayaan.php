<?php

namespace App\Models;

use App\Enums\ProdukPembiayaan;
use App\Enums\StatusPengajuan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanPembiayaan extends Model
{
    protected $table = 'formulir';

    protected $fillable = [
        'no_pengajuan',
        'created_by',
        'user_id',
        'status',
        'submitted_at',
        'tgl_form_permohonan',
        'cabang_pembukuan',
        'kode_marketing_int',
        'kode_marketing_ref',
        'petugas_bank_mengetahui',
        'no_ktp_pemohon',
        'nama_pemohon',
        'jenis_kelamin_pemohon',
        'status_pernikahan',
        'email_pemohon',
        'no_hp_pemohon',
        'alamat_ktp_pemohon',
        'rt_ktp',
        'rw_ktp',
        'kelurahan_ktp',
        'kecamatan_ktp',
        'kota_kab_ktp',
        'provinsi_ktp',
        'no_ktp_pasangan',
        'nama_pasangan',
        'email_pasangan',
        'no_hp_pasangan',
        'tujuan_pembiayaan',
        'pendidikan_pemohon',
        'pendidikan_pasangan',
        'jumlah_tanggungan',
        'penghasilan_bulanan_pemohon',
        'is_join_income',
        'alamat_domisili_pemohon_mode',
        'alamat_domisili_pemohon',
        'alamat_domisili_pemohon_rt',
        'alamat_domisili_pemohon_rw',
        'alamat_domisili_pemohon_kel',
        'alamat_domisili_pemohon_kec',
        'alamat_domisili_pemohon_kota_kab',
        'alamat_domisili_pemohon_prov',
        'status_rumah_tinggal',
        'lama_tinggal_tahun',
        'rumah_tinggal_dijaminkan',
        'alamat_domisili_pasangan_mode',
        'alamat_domisili_pasangan',
        'alamat_domisili_pasangan_rt',
        'alamat_domisili_pasangan_rw',
        'alamat_domisili_pasangan_kel',
        'alamat_domisili_pasangan_kec',
        'alamat_domisili_pasangan_kota_kab',
        'alamat_domisili_pasangan_prov',
        'nama_keluarga_darurat',
        'hubungan_dgn_nasabah',
        'no_hp_keluarga_darurat',
        'email_keluarga_darurat',
        'alamat_keluarga_darurat',
        'alamat_keluarga_darurat_rt',
        'alamat_keluarga_darurat_rw',
        'alamat_keluarga_darurat_kel',
        'alamat_keluarga_darurat_kec',
        'alamat_keluarga_darurat_kota_kab',
        'alamat_keluarga_darurat_prov',
        'nilai_pembiayaan',
        'nilai_pembiayaan_topup',
        'jangka_waktu_tahun',
        'jangka_waktu_bulan',
        'join_income',
        'no_rekening',
        'atas_nama_rekening',
        'bank_pemb_cair',
        'objek_pembiayaan',
        'nama_proyek_developer',
        'alamat_agunan',
        'alamat_agunan_rt',
        'alamat_agunan_rw',
        'alamat_agunan_kel',
        'alamat_agunan_kec',
        'alamat_agunan_kota_kab',
        'alamat_agunan_prov',
        'no_hp_dev_pemasok',
        'kondisi_sertifikat',
        'hub_pemilik_sertifikat_dgn_nasabah',
        'npwp_developer',
        'alamat_penagihan',
        'notifikasi_proses',
        'notif_whatsapp',
        'notif_sms',
        'notif_email',
        'consent_proses_data_pribadi',
        'alamat_korespondensi',
        'jenis_pekerjaan_pemohon',
        'nama_perusahaan_pemohon',
        'perusahaan_induk_pemohon',
        'sektor_ekonomi_industri_pemohon',
        'usia_pensiun_pemohon',
        'status_pekerjaan_pemohon',
        'jabatan_pemohon',
        'level_jabatan_pemohon',
        'bidang_usaha_pemohon',
        'alamat_perusahaan_pemohon',
        'alamat_perusahaan_kel_pemohon',
        'alamat_perusahaan_kec_pemohon',
        'alamat_perusahaan_kota_kab_pemohon',
        'alamat_perusahaan_prov_pemohon',
        'no_telp_perusahaan_pemohon',
        'email_perusahaan_pemohon',
        'nama_atasan_langsung_pemohon',
        'no_hp_atasan_langsung_pemohon',
        'tgl_mulai_bekerja_pemohon',
        'tahun_berdiri_perusahaan_pemohon',
        'jumlah_pegawai_pemohon',
        'penghasilan_per_bulan_pemohon',
        'penghasilan_lainnya_pemohon',
        'pengalaman_kerja_tempat_lain_pemohon',
        'jenis_pekerjaan_pasangan',
        'nama_perusahaan_pasangan',
        'perusahaan_induk_pasangan',
        'sektor_ekonomi_industri_pasangan',
        'usia_pensiun_pasangan',
        'status_pekerjaan_pasangan',
        'jabatan_pasangan',
        'level_jabatan_pasangan',
        'bidang_usaha_pasangan',
        'alamat_perusahaan_pasangan',
        'alamat_perusahaan_kel_pasangan',
        'alamat_perusahaan_kec_pasangan',
        'alamat_perusahaan_kota_kab_pasangan',
        'alamat_perusahaan_prov_pasangan',
        'no_telp_perusahaan_pasangan',
        'email_perusahaan_pasangan',
        'nama_atasan_langsung_pasangan',
        'no_hp_atasan_langsung_pasangan',
        'tgl_mulai_bekerja_pasangan',
        'tahun_berdiri_perusahaan_pasangan',
        'jumlah_pegawai_pasangan',
        'penghasilan_per_bulan_pasangan',
        'penghasilan_lainnya_pasangan',
        'pengalaman_kerja_tempat_lain_pasangan',
        'status_hubungan_pihak_terkait',
        'nama_pihak_terkait_bsi',
        'jabatan_pihak_terkait_bsi',
        'hubungan_keluarga_pihak_terkait',
        'consent_poin_1_akses_layanan',
        'consent_poin_2_info_rutin',
        'consent_poin_3_personalisasi',
        'consent_poin_4_bagikan_pihak_ketiga',
        'consent_poin_5_data_biometrik',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'tgl_form_permohonan' => 'date',
        'penghasilan_bulanan_pemohon' => 'decimal:2',
        'is_join_income' => 'boolean',
        'alamat_domisili_pemohon_mode' => 'boolean',
        'notif_whatsapp' => 'boolean',
        'notif_sms' => 'boolean',
        'notif_email' => 'boolean',
        'consent_proses_data_pribadi' => 'boolean',
        'nilai_pembiayaan' => 'decimal:2',
        'nilai_pembiayaan_topup' => 'decimal:2',
        'penghasilan_per_bulan_pemohon' => 'decimal:2',
        'penghasilan_lainnya_pemohon' => 'decimal:2',
        'penghasilan_per_bulan_pasangan' => 'decimal:2',
        'penghasilan_lainnya_pasangan' => 'decimal:2',
        'tgl_mulai_bekerja_pemohon' => 'date',
        'tgl_mulai_bekerja_pasangan' => 'date',
        'status_hubungan_pihak_terkait' => 'boolean',
        'notifikasi_proses' => 'array',
    ];

    public function bastDokumen(): HasMany
    {
        return $this->hasMany(BastDokumen::class, 'pengajuan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function laporanKoreksi(): HasMany
    {
        return $this->hasMany(LaporanKoreksi::class, 'formulir_id');
    }

    /**
     * Berkas (dokumen/foto) yang diunggah Nasabah untuk pengajuan ini.
     */
    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class, 'formulir_id');
    }

    /**
     * Permintaan kekurangan berkas yang dibuat Admin untuk pengajuan ini.
     */
    public function kekuranganBerkas(): HasMany
    {
        return $this->hasMany(KekuranganBerkas::class, 'formulir_id');
    }

    /**
     * Permintaan kekurangan yang belum selesai diperbaiki Nasabah.
     */
    public function kekuranganBerkasTerbuka(): HasMany
    {
        return $this->kekuranganBerkas()->terbuka();
    }

    /* -----------------------------------------------------------------
     | Scope status (On Progress / Selesai)
     |----------------------------------------------------------------*/

    /**
     * Pengajuan yang masih berjalan / sedang diverifikasi.
     */
    public function scopeOnProgress(Builder $query): Builder
    {
        return $query->whereIn('status', StatusPengajuan::onProgress());
    }

    /**
     * Pengajuan yang sudah selesai diproses.
     */
    public function scopeSelesai(Builder $query): Builder
    {
        return $query->whereIn('status', StatusPengajuan::selesai());
    }

    /**
     * Filter berdasarkan kategori laporan: on_progress | selesai.
     */
    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        $nilai = StatusPengajuan::nilaiDariKategori($kategori);

        return $nilai === null ? $query : $query->whereIn('status', $nilai);
    }

    public function scopeMilikNasabah(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function getNamaBerkasAttribute(): string
    {
        // Nama record otomatis diambil dari input "Nama Sesuai E-KTP".
        // Bila kosong, gunakan nama default.
        $nama = trim($this->nama_pemohon ?? '');

        if (! $nama) {
            if ($this->no_pengajuan) {
                return sprintf('Formulir Tanpa Nama_%s', $this->no_pengajuan);
            }

            return 'Formulir Tanpa Nama';
        }

        $slug = preg_replace('/[^a-zA-Z0-9]+/', '_', strtolower($nama));
        $slug = trim($slug, '_');

        if ($this->no_pengajuan) {
            return sprintf('Formulir_%s_%s', $slug ?: 'pemohon', $this->no_pengajuan);
        }

        return sprintf('Formulir_%s', $slug ?: 'pemohon');
    }

    /**
     * Status pengajuan sebagai enum. Null bila database berisi nilai
     * di luar daftar yang dikenal (mis. data lama).
     */
    public function statusEnum(): ?StatusPengajuan
    {
        return StatusPengajuan::tryFrom((string) $this->status);
    }

    /**
     * Kategori laporan: on_progress atau selesai.
     */
    public function kategoriStatus(): string
    {
        return $this->statusEnum()?->kategori() ?? StatusPengajuan::KATEGORI_ON_PROGRESS;
    }

    public function kategoriStatusLabel(): string
    {
        return __('report.'.$this->kategoriStatus());
    }

    /**
     * Nasabah boleh mengisi/mengedit formulir selama masih On Progress.
     */
    public function bisaDiubahNasabah(): bool
    {
        $status = $this->statusEnum();

        return $status === null || $status->isOnProgress();
    }

    public function terkunci(): bool
    {
        return ! $this->bisaDiubahNasabah();
    }

    /**
     * Apakah produk yang dipilih adalah BSI Griya (satu-satunya produk
     * yang dibuka pada Portal Nasabah).
     */
    public function adalahGriya(): bool
    {
        return $this->tujuan_pembiayaan === ProdukPembiayaan::Griya->value;
    }

    public function statusLabel(): string
    {
        return $this->statusEnum()?->label() ?? ucfirst((string) $this->status);
    }

    public function statusBadgeClass(): string
    {
        return $this->statusEnum()?->badgeClass() ?? 'badge-secondary';
    }
}
