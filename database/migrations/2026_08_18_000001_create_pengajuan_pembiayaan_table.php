<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_pembiayaan', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('no_pengajuan')->nullable()->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('diajukan');
            $table->timestamp('submitted_at')->nullable();

            // Keep critical and short fields as fixed-length columns, but convert long free-form fields to TEXT
            // to stay within MySQL's row-size limit while preserving the same application data model.
            $table->date('tgl_form_permohonan')->nullable();
            $table->string('cabang_pembukuan', 255)->nullable();
            $table->string('kode_marketing_int', 255)->nullable();
            $table->string('kode_marketing_ref', 255)->nullable();
            $table->string('petugas_bank_mengetahui', 255)->nullable();

            $table->string('no_ktp_pemohon', 16)->nullable();
            $table->text('nama_pemohon')->nullable();
            $table->enum('jenis_kelamin_pemohon', ['Laki-laki', 'Perempuan'])->nullable();
            $table->enum('status_pernikahan', ['Lajang', 'Menikah', 'Cerai Hidup', 'Cerai Mati'])->nullable();
            $table->string('email_pemohon', 255)->nullable();
            $table->string('no_hp_pemohon', 255)->nullable();
            $table->text('alamat_ktp_pemohon')->nullable();
            $table->string('rt_ktp', 50)->nullable();
            $table->string('rw_ktp', 50)->nullable();
            $table->text('kelurahan_ktp')->nullable();
            $table->text('kecamatan_ktp')->nullable();
            $table->text('kota_kab_ktp')->nullable();
            $table->text('provinsi_ktp')->nullable();

            $table->string('no_ktp_pasangan', 16)->nullable();
            $table->text('nama_pasangan')->nullable();
            $table->string('email_pasangan', 255)->nullable();
            $table->string('no_hp_pasangan', 255)->nullable();

            $table->enum('tujuan_pembiayaan', ['BSI Griya', 'BSI KPR FLPP', 'BSI KPR Sejahtera Syariah'])->nullable();

            $table->enum('pendidikan_pemohon', ['S3', 'S2', 'S1', 'D3', 'D2', 'D1', 'SMA', 'SMP', 'SD', 'Tidak Sekolah'])->nullable();
            $table->enum('pendidikan_pasangan', ['S3', 'S2', 'S1', 'D3', 'D2', 'D1', 'SMA', 'SMP', 'SD', 'Tidak Sekolah'])->nullable();
            $table->integer('jumlah_tanggungan')->nullable();
            $table->decimal('penghasilan_bulanan_pemohon', 15, 2)->nullable();
            $table->boolean('is_join_income')->default(false);
            $table->boolean('alamat_domisili_pemohon_mode')->default(false);
            $table->text('alamat_domisili_pemohon')->nullable();
            $table->string('alamat_domisili_pemohon_rt', 50)->nullable();
            $table->string('alamat_domisili_pemohon_rw', 50)->nullable();
            $table->text('alamat_domisili_pemohon_kel')->nullable();
            $table->text('alamat_domisili_pemohon_kec')->nullable();
            $table->text('alamat_domisili_pemohon_kota_kab')->nullable();
            $table->text('alamat_domisili_pemohon_prov')->nullable();
            $table->enum('status_rumah_tinggal', ['Milik Sendiri', 'Milik Keluarga', 'Rumah Dinas', 'Kost', 'Angsuran KPR', 'Sewa/Kontrak'])->nullable();
            $table->integer('lama_tinggal_tahun')->nullable();
            $table->enum('rumah_tinggal_dijaminkan', ['Ya', 'Tidak'])->nullable();
            $table->enum('alamat_domisili_pasangan_mode', ['sama dengan KTP', 'sama dengan Pemohon', 'Lainnya'])->nullable();
            $table->text('alamat_domisili_pasangan')->nullable();
            $table->string('alamat_domisili_pasangan_rt', 50)->nullable();
            $table->string('alamat_domisili_pasangan_rw', 50)->nullable();
            $table->text('alamat_domisili_pasangan_kel')->nullable();
            $table->text('alamat_domisili_pasangan_kec')->nullable();
            $table->text('alamat_domisili_pasangan_kota_kab')->nullable();
            $table->text('alamat_domisili_pasangan_prov')->nullable();

            $table->text('nama_keluarga_darurat')->nullable();
            $table->enum('hubungan_dgn_nasabah', ['Orang Tua', 'Saudara Orang Tua', 'Kakak / Adik', 'Sepupu', 'Anak'])->nullable();
            $table->string('no_hp_keluarga_darurat', 255)->nullable();
            $table->string('email_keluarga_darurat', 255)->nullable();
            $table->string('alamat_keluarga_darurat_rt', 50)->nullable();
            $table->string('alamat_keluarga_darurat_rw', 50)->nullable();
            $table->text('alamat_keluarga_darurat_kel')->nullable();
            $table->text('alamat_keluarga_darurat_kec')->nullable();
            $table->text('alamat_keluarga_darurat_kota_kab')->nullable();
            $table->text('alamat_keluarga_darurat_prov')->nullable();

            $table->decimal('nilai_pembiayaan', 15, 2)->nullable();
            $table->decimal('nilai_pembiayaan_topup', 15, 2)->nullable();
            $table->integer('jangka_waktu_tahun')->nullable();
            $table->integer('jangka_waktu_bulan')->nullable();
            $table->enum('join_income', ['Ya', 'Tidak'])->nullable();

            $table->enum('objek_pembiayaan', ['Rumah', 'Apartement', 'Ruko', 'Rukan'])->nullable();
            $table->text('nama_proyek_developer')->nullable();
            $table->text('alamat_agunan')->nullable();
            $table->string('alamat_agunan_rt', 50)->nullable();
            $table->string('alamat_agunan_rw', 50)->nullable();
            $table->text('alamat_agunan_kel')->nullable();
            $table->text('alamat_agunan_kec')->nullable();
            $table->text('alamat_agunan_kota_kab')->nullable();
            $table->text('alamat_agunan_prov')->nullable();
            $table->text('no_hp_dev_pemasok')->nullable();
            $table->enum('kondisi_sertifikat', ['Dikuasai Penjual', 'Diagunkan di bank lain'])->nullable();
            $table->enum('hub_pemilik_sertifikat_dgn_nasabah', ['Milik Sendiri', 'Pasangan', 'Orangtua', 'Mertua'])->nullable();
            $table->text('npwp_developer')->nullable();
            $table->enum('alamat_penagihan', ['Rumah', 'Kantor', 'Agunan'])->nullable();
            $table->json('notifikasi_proses')->nullable();
            $table->boolean('notif_whatsapp')->default(false);
            $table->boolean('notif_sms')->default(false);
            $table->boolean('notif_email')->default(false);
            $table->boolean('consent_proses_data_pribadi')->default(false);
            $table->enum('alamat_korespondensi', ['Kantor', 'Tempat Tinggal/Domisili', 'Sesuai KTP', 'Agunan'])->nullable();

            $table->enum('jenis_pekerjaan_pemohon', ['ASN - PNS/CPNS', 'ASN - PPPK', 'ASN - Non PNS', 'Peg. BUMN/BUMD', 'Peg. Lembaga Negara', 'Peg. Swasta', 'Tenaga Kesehatan', 'Tenaga Pendidik', 'Dokter', 'Bidan', 'Peg. BSI', 'Peg. Yayasan', 'TNI/Polri', 'Wiraswasta', 'Notaris', 'Akuntan'])->nullable();
            $table->text('nama_perusahaan_pemohon')->nullable();
            $table->text('perusahaan_induk_pemohon')->nullable();
            $table->text('sektor_ekonomi_industri_pemohon')->nullable();
            $table->integer('usia_pensiun_pemohon')->nullable();
            $table->text('status_pekerjaan_pemohon')->nullable();
            $table->text('jabatan_pemohon')->nullable();
            $table->text('level_jabatan_pemohon')->nullable();
            $table->text('bidang_usaha_pemohon')->nullable();
            $table->text('alamat_perusahaan_pemohon')->nullable();
            $table->text('alamat_perusahaan_kel_pemohon')->nullable();
            $table->text('alamat_perusahaan_kec_pemohon')->nullable();
            $table->text('alamat_perusahaan_kota_kab_pemohon')->nullable();
            $table->text('alamat_perusahaan_prov_pemohon')->nullable();
            $table->text('no_telp_perusahaan_pemohon')->nullable();
            $table->string('email_perusahaan_pemohon', 255)->nullable();
            $table->text('nama_atasan_langsung_pemohon')->nullable();
            $table->text('no_hp_atasan_langsung_pemohon')->nullable();
            $table->date('tgl_mulai_bekerja_pemohon')->nullable();
            $table->integer('tahun_berdiri_perusahaan_pemohon')->nullable();
            $table->integer('jumlah_pegawai_pemohon')->nullable();
            $table->decimal('penghasilan_per_bulan_pemohon', 15, 2)->nullable();
            $table->decimal('penghasilan_lainnya_pemohon', 15, 2)->nullable();
            $table->text('pengalaman_kerja_tempat_lain_pemohon')->nullable();

            $table->enum('jenis_pekerjaan_pasangan', ['ASN - PNS/CPNS', 'ASN - PPPK', 'ASN - Non PNS', 'Peg. BUMN/BUMD', 'Peg. Lembaga Negara', 'Peg. Swasta', 'Tenaga Kesehatan', 'Tenaga Pendidik', 'Dokter', 'Bidan', 'Peg. BSI', 'Peg. Yayasan', 'TNI/Polri', 'Wiraswasta', 'Notaris', 'Akuntan'])->nullable();
            $table->text('nama_perusahaan_pasangan')->nullable();
            $table->text('perusahaan_induk_pasangan')->nullable();
            $table->text('sektor_ekonomi_industri_pasangan')->nullable();
            $table->integer('usia_pensiun_pasangan')->nullable();
            $table->text('status_pekerjaan_pasangan')->nullable();
            $table->text('jabatan_pasangan')->nullable();
            $table->text('level_jabatan_pasangan')->nullable();
            $table->text('bidang_usaha_pasangan')->nullable();
            $table->text('alamat_perusahaan_pasangan')->nullable();
            $table->text('alamat_perusahaan_kel_pasangan')->nullable();
            $table->text('alamat_perusahaan_kec_pasangan')->nullable();
            $table->text('alamat_perusahaan_kota_kab_pasangan')->nullable();
            $table->text('alamat_perusahaan_prov_pasangan')->nullable();
            $table->text('no_telp_perusahaan_pasangan')->nullable();
            $table->string('email_perusahaan_pasangan', 255)->nullable();
            $table->text('nama_atasan_langsung_pasangan')->nullable();
            $table->text('no_hp_atasan_langsung_pasangan')->nullable();
            $table->date('tgl_mulai_bekerja_pasangan')->nullable();
            $table->integer('tahun_berdiri_perusahaan_pasangan')->nullable();
            $table->integer('jumlah_pegawai_pasangan')->nullable();
            $table->decimal('penghasilan_per_bulan_pasangan', 15, 2)->nullable();
            $table->decimal('penghasilan_lainnya_pasangan', 15, 2)->nullable();
            $table->text('pengalaman_kerja_tempat_lain_pasangan')->nullable();

            $table->boolean('status_hubungan_pihak_terkait')->default(false);
            $table->text('nama_pihak_terkait_bsi')->nullable();
            $table->text('jabatan_pihak_terkait_bsi')->nullable();
            $table->text('hubungan_keluarga_pihak_terkait')->nullable();

            $table->enum('consent_poin_1_akses_layanan', ['Setuju', 'Tidak setuju'])->nullable();
            $table->enum('consent_poin_2_info_rutin', ['Setuju', 'Tidak setuju'])->nullable();
            $table->enum('consent_poin_3_personalisasi', ['Setuju', 'Tidak setuju'])->nullable();
            $table->enum('consent_poin_4_bagikan_pihak_ketiga', ['Setuju', 'Tidak setuju'])->nullable();
            $table->enum('consent_poin_5_data_biometrik', ['Setuju', 'Tidak setuju'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pembiayaan');
    }
};
