<?php

namespace App\Support;

/**
 * Template angket "seluruh data formulir pembiayaan".
 *
 * Menjadi sumber tunggal daftar field yang dapat diminta Administrasi kepada
 * Nasabah. Setiap field memiliki `key` yang SAMA dengan nama input pada
 * formulir (`admin/pengajuan/_form.blade.php`), sehingga jawaban Nasabah dapat
 * dipakai langsung sebagai isi awal formulir saat Administrasi membuatnya.
 *
 * `tipe` menentukan cara render di sisi Nasabah:
 * text | textarea | number | date | email | select | radio | checkbox.
 */
class AngketFormulirTemplate
{
    public const TIPE = ['text', 'textarea', 'number', 'date', 'email', 'select', 'radio', 'checkbox'];

    /**
     * Daftar field per kelompok/section.
     *
     * @return array<string, array<int, array{key: string, label: string, tipe: string, opsi?: array<int, string>}>>
     */
    public static function groups(): array
    {
        $groups = [
            __('form.applicantData') => [
                self::f('no_rekening', 'form.fieldNoRekening'),
                self::f('no_ktp_pemohon', 'form.fieldNoEKtp'),
                self::f('nama_pemohon', 'form.fieldNameKtp'),
                self::f('email_pemohon', 'form.emailLabel', 'email'),
                self::f('no_hp_pemohon', 'form.fieldPhone'),
                self::f('jenis_kelamin_pemohon', 'form.fieldGender', 'radio', ['Laki-laki', 'Perempuan']),
                self::f('status_pernikahan', 'form.fieldMaritalStatus', 'radio', ['Lajang', 'Menikah', 'Cerai Hidup', 'Cerai Mati']),
                self::f('pendidikan_pemohon', 'form.fieldEducation', 'select', ['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3']),
                self::f('jumlah_tanggungan', 'form.fieldDependents', 'number'),
                self::f('penghasilan_bulanan_pemohon', 'form.fieldMonthlyIncome'),
                self::f('alamat_ktp_pemohon', 'form.fieldAddressKtp', 'textarea'),
                self::f('rt_ktp', 'form.rt', 'text'),
                self::f('rw_ktp', 'form.rw', 'text'),
                self::f('kelurahan_ktp', 'form.fieldVillage'),
                self::f('kecamatan_ktp', 'form.fieldDistrict'),
                self::f('kota_kab_ktp', 'form.fieldCity'),
                self::f('provinsi_ktp', 'form.fieldProvince'),
            ],
            __('form.spouseData') => [
                self::f('no_ktp_pasangan', 'form.fieldNoEKtpSpouse'),
                self::f('nama_pasangan', 'form.fieldName'),
                self::f('email_pasangan', 'form.emailLabel', 'email'),
                self::f('no_hp_pasangan', 'form.fieldPhoneSpouse'),
            ],
            __('form.financingData') => [
                self::f('nilai_pembiayaan', 'form.fieldFinancingValue'),
                self::f('jangka_waktu_bulan', 'form.fieldTenor', 'number'),
                self::f('objek_pembiayaan', 'form.fieldFinancingObject', 'radio', ['Rumah', 'Apartement', 'Ruko', 'Rukan']),
                self::f('is_join_income', 'form.fieldJoinIncome', 'radio', ['1', '0'], [__('form.yes'), __('form.no')]),
            ],
            __('form.collateralData') => [
                self::f('nama_proyek_developer', 'form.fieldProjectName'),
                self::f('no_hp_dev_pemasok', 'form.fieldDevPhone'),
                self::f('npwp_developer', 'form.fieldDeveloperNpwp'),
                self::f('alamat_agunan', 'form.fieldCollateralAddress', 'textarea'),
                self::f('alamat_agunan_rt', 'form.rt', 'text'),
                self::f('alamat_agunan_rw', 'form.rw', 'text'),
                self::f('alamat_agunan_kel', 'form.fieldVillage'),
                self::f('alamat_agunan_kec', 'form.fieldDistrict'),
                self::f('alamat_agunan_kota_kab', 'form.fieldCity'),
                self::f('alamat_agunan_prov', 'form.fieldProvince'),
                self::f('kondisi_sertifikat', 'form.fieldCertCondition', 'radio', ['Dikuasai Penjual', 'Diagunkan di bank lain']),
                self::f('hub_pemilik_sertifikat_dgn_nasabah', 'form.fieldCertOwnerRelation', 'radio', ['Milik Sendiri', 'Pasangan', 'Orangtua', 'Mertua']),
            ],
            __('form.domicileData') => [
                self::f('pendidikan_pasangan', 'form.fieldSpouseEducation', 'select', ['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3']),
                self::f('alamat_domisili_pemohon_mode', 'form.fieldAddressDomicile', 'radio', ['0', '1'], ['Sesuai KTP', 'Lainnya']),
                self::f('alamat_domisili_pemohon', 'form.fieldAddressDomicile', 'textarea'),
                self::f('alamat_domisili_pemohon_rt', 'form.rt', 'text'),
                self::f('alamat_domisili_pemohon_rw', 'form.rw', 'text'),
                self::f('alamat_domisili_pemohon_kel', 'form.fieldVillage'),
                self::f('alamat_domisili_pemohon_kec', 'form.fieldDistrict'),
                self::f('alamat_domisili_pemohon_kota_kab', 'form.fieldCity'),
                self::f('alamat_domisili_pemohon_prov', 'form.fieldProvince'),
                self::f('alamat_domisili_pasangan_mode', 'form.fieldAddressDomicileSpouse', 'select', ['sama dengan KTP', 'sama dengan Pemohon', 'Lainnya']),
                self::f('alamat_domisili_pasangan', 'form.fieldAddressDomicileSpouse', 'textarea'),
                self::f('alamat_domisili_pasangan_rt', 'form.rt', 'text'),
                self::f('alamat_domisili_pasangan_rw', 'form.rw', 'text'),
                self::f('alamat_domisili_pasangan_kel', 'form.fieldVillage'),
                self::f('alamat_domisili_pasangan_kec', 'form.fieldDistrict'),
                self::f('alamat_domisili_pasangan_kota_kab', 'form.fieldCity'),
                self::f('alamat_domisili_pasangan_prov', 'form.fieldProvince'),
                self::f('alamat_penagihan', 'form.fieldBillingAddress', 'radio', ['Rumah', 'Kantor', 'Agunan']),
                self::f('alamat_korespondensi', 'form.fieldCorrespondenceAddress', 'radio', ['Kantor', 'Tempat Tinggal/Domisili', 'Sesuai KTP', 'Agunan']),
                self::f('status_rumah_tinggal', 'form.fieldHouseStatus', 'radio', ['Milik Sendiri', 'Milik Keluarga', 'Rumah Dinas', 'Kost', 'Angsuran KPR', 'Sewa/Kontrak']),
                self::f('lama_tinggal_tahun', 'form.fieldStayDuration', 'number'),
                self::f('rumah_tinggal_dijaminkan', 'form.fieldHouseMortgaged', 'radio', ['Ya', 'Tidak']),
            ],
            __('form.nonHouseholdFamily') => [
                self::f('nama_keluarga_darurat', 'form.fieldName'),
                self::f('email_keluarga_darurat', 'form.emailLabel', 'email'),
                self::f('hubungan_dgn_nasabah', 'form.fieldRelation', 'radio', ['Orang Tua', 'Saudara Orang Tua', 'Kakak / Adik', 'Sepupu', 'Anak']),
                self::f('alamat_keluarga_darurat', 'form.fieldFullAddress', 'textarea'),
                self::f('alamat_keluarga_darurat_rt', 'form.rt', 'text'),
                self::f('alamat_keluarga_darurat_rw', 'form.rw', 'text'),
                self::f('alamat_keluarga_darurat_kel', 'form.fieldVillage'),
                self::f('alamat_keluarga_darurat_kec', 'form.fieldDistrict'),
                self::f('alamat_keluarga_darurat_kota_kab', 'form.fieldCity'),
                self::f('alamat_keluarga_darurat_prov', 'form.fieldProvince'),
                self::f('no_hp_keluarga_darurat', 'form.fieldPhoneTelp'),
            ],
            __('form.applicantEmployment') => self::pekerjaan('pemohon'),
            __('form.spouseEmployment') => self::pekerjaan('pasangan'),
        ];

        foreach ($groups as $label => $fields) {
            $groups[$label] = array_map(function (array $field) use ($label): array {
                $field['grup'] = $label;

                return $field;
            }, $fields);
        }

        return $groups;
    }

    /**
     * Seluruh field (tanpa pengelompokan), siap dikirim sebagai satu angket.
     *
     * @return array<int, array{key: string, label: string, tipe: string, opsi?: array<int, string>}>
     */
    public static function semua(): array
    {
        $hasil = [];

        foreach (self::groups() as $fields) {
            foreach ($fields as $field) {
                $hasil[] = $field;
            }
        }

        return $hasil;
    }

    /**
     * Nama kelompok untuk sebuah `key` field formulir (bila ada).
     */
    public static function grupUntukKey(string $key): ?string
    {
        if ($key === '') {
            return null;
        }

        foreach (self::groups() as $label => $fields) {
            foreach ($fields as $field) {
                if (($field['key'] ?? '') === $key) {
                    return $label;
                }
            }
        }

        return null;
    }

    /**
     * Field pekerjaan (dipakai untuk pemohon & pasangan).
     *
     * @return array<int, array{key: string, label: string, tipe: string, opsi?: array<int, string>}>
     */
    private static function pekerjaan(string $sufiks): array
    {
        $jenisKerja = [
            'ASN - PNS/CPNS', 'ASN - PPPK', 'ASN - Non PNS', 'Peg. BUMN/BUMD', 'Peg. Lembaga Negara',
            'Peg. Swasta', 'Tenaga Kesehatan', 'Tenaga Pendidik', 'Dokter', 'Bidan', 'Peg. BSI',
            'Peg. Yayasan', 'TNI/Polri', 'Wiraswasta', 'Notaris', 'Akuntan',
        ];

        return [
            self::f("jenis_pekerjaan_{$sufiks}", 'form.fieldJobType', 'select', $jenisKerja),
            self::f("nama_perusahaan_{$sufiks}", 'form.fieldCompanyName'),
            self::f("perusahaan_induk_{$sufiks}", 'form.fieldParentCompany'),
            self::f("sektor_ekonomi_industri_{$sufiks}", 'form.fieldEconomicSector'),
            self::f("usia_pensiun_{$sufiks}", 'form.fieldRetirementAge', 'number'),
            self::f("status_pekerjaan_{$sufiks}", 'form.fieldJobStatus'),
            self::f("jabatan_{$sufiks}", 'form.fieldPosition'),
            self::f("level_jabatan_{$sufiks}", 'form.fieldPositionLevel'),
            self::f("bidang_usaha_{$sufiks}", 'form.fieldBusinessField'),
            self::f("alamat_perusahaan_{$sufiks}", 'form.fieldCompanyAddress', 'textarea'),
            self::f("alamat_perusahaan_kel_{$sufiks}", 'form.fieldVillage'),
            self::f("alamat_perusahaan_kec_{$sufiks}", 'form.fieldDistrict'),
            self::f("alamat_perusahaan_kota_kab_{$sufiks}", 'form.fieldCity'),
            self::f("alamat_perusahaan_prov_{$sufiks}", 'form.fieldProvince'),
            self::f("no_telp_perusahaan_{$sufiks}", 'form.fieldCompanyPhone'),
            self::f("email_perusahaan_{$sufiks}", 'form.fieldCompanyEmail', 'email'),
            self::f("nama_atasan_langsung_{$sufiks}", 'form.fieldDirectSupervisor'),
            self::f("no_hp_atasan_langsung_{$sufiks}", 'form.fieldSupervisorPhone'),
            self::f("tgl_mulai_bekerja_{$sufiks}", 'form.fieldWorkStartDate', 'date'),
            self::f("jumlah_pegawai_{$sufiks}", 'form.fieldEmployeeCount', 'number'),
            self::f("tahun_berdiri_perusahaan_{$sufiks}", 'form.fieldYearEstablished', 'number'),
            self::f("penghasilan_per_bulan_{$sufiks}", 'form.fieldMonthlyIncome'),
            self::f("penghasilan_lainnya_{$sufiks}", 'form.fieldOtherIncome'),
            self::f("pengalaman_kerja_tempat_lain_{$sufiks}", 'form.fieldWorkExperience'),
        ];
    }

    /**
     * @param  array<int, string>  $opsi
     * @param  array<int, string>|null  $labelOpsi
     * @return array{key: string, label: string, tipe: string, opsi?: array<int, string>, label_opsi?: array<int, string>}
     */
    private static function f(string $key, string $labelKey, string $tipe = 'text', array $opsi = [], ?array $labelOpsi = null): array
    {
        $field = [
            'key' => $key,
            'label' => __($labelKey),
            'tipe' => $tipe,
        ];

        if ($opsi !== []) {
            $field['opsi'] = array_values($opsi);
            $field['label_opsi'] = array_values($labelOpsi ?? $opsi);
        }

        return $field;
    }
}
