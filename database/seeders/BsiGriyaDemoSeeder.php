<?php

namespace Database\Seeders;

use App\Enums\KategoriKekurangan;
use App\Enums\ProdukPembiayaan;
use App\Enums\StatusKekurangan;
use App\Enums\StatusPengajuan;
use App\Models\KekuranganBerkas;
use App\Models\PengajuanPembiayaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Data demo alur BSI Griya.
 *
 * SENGAJA TIDAK dipanggil dari DatabaseSeeder supaya test suite (yang memakai
 * `$this->seed()`) tetap bebas dari data contoh. Jalankan secara eksplisit:
 *
 *     php artisan db:seed --class=BsiGriyaDemoSeeder
 *
 * Seeder ini idempotent: aman dijalankan berulang kali.
 */
class BsiGriyaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();
        $siti = User::where('email', 'siti@bsi.local')->first();
        $budi = User::where('email', 'budi@bsi.local')->first();

        if (! $admin || ! $nasabah || ! $siti || ! $budi) {
            $this->command?->warn('Akun demo belum ada. Jalankan DatabaseSeeder terlebih dahulu.');

            return;
        }

        // Satu pengajuan untuk SETIAP status pada enum, supaya report
        // On Progress / Selesai selalu punya isi dan seeder tidak pernah
        // tertinggal bila ada status baru yang ditambahkan.
        $pemohon = [$nasabah, $siti, $budi];
        $nilai = [250000000, 180000000, 320000000, 275000000, 150000000, 210000000];

        $pengajuans = collect();

        foreach (array_values(StatusPengajuan::cases()) as $i => $status) {
            $user = $pemohon[$i % count($pemohon)];

            $pengajuans->push(PengajuanPembiayaan::updateOrCreate(
                ['no_pengajuan' => sprintf('BSI-GRIYA-%d-9%03d', now()->year, $i + 1)],
                $this->isiFormulir([
                    'user_id' => $user->id,
                    'nama_pemohon' => $user->name,
                    'no_ktp_pemohon' => $user->nik,
                    'no_hp_pemohon' => $user->no_hp,
                    'email_pemohon' => $user->email,
                    'status' => $status->value,
                    'nilai_pembiayaan' => $nilai[$i % count($nilai)],
                    'submitted_at' => now()->subDays(40 - ($i * 6)),
                ])
            ));
        }

        $this->seedKekurangan($pengajuans, $admin);

        $this->command?->info(sprintf(
            'Data demo BSI Griya siap: %d pengajuan (1 per status), 3 kekurangan berkas.',
            $pengajuans->count()
        ));
    }

    /**
     * Lengkapi pengajuan dengan data rekening & pembiayaan agar report
     * (yang menampilkan nilai dan rekening) terisi penuh.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function isiFormulir(array $data): array
    {
        return array_merge([
            'tujuan_pembiayaan' => ProdukPembiayaan::Griya->value,
            'jenis_kelamin_pemohon' => 'Laki-laki',
            'status_pernikahan' => 'Menikah',
            'pendidikan_pemohon' => 'S1',
            'jumlah_tanggungan' => 2,
            'penghasilan_bulanan_pemohon' => 12000000,
            'alamat_ktp_pemohon' => 'Jl. Merdeka No. 10',
            'rt_ktp' => '001',
            'rw_ktp' => '002',
            'kelurahan_ktp' => 'Sukamaju',
            'kecamatan_ktp' => 'Cibeunying',
            'kota_kab_ktp' => 'Bandung',
            'provinsi_ktp' => 'Jawa Barat',
            'alamat_domisili_pemohon_mode' => true,
            'alamat_domisili_pemohon' => 'Jl. Merdeka No. 10',
            'alamat_domisili_pemohon_kel' => 'Sukamaju',
            'alamat_domisili_pemohon_kec' => 'Cibeunying',
            'alamat_domisili_pemohon_kota_kab' => 'Bandung',
            'alamat_domisili_pemohon_prov' => 'Jawa Barat',
            'no_rekening' => '1122334455',
            'atas_nama_rekening' => $data['nama_pemohon'],
            'bank_pemb_cair' => 'BSI',
            'jenis_pekerjaan_pemohon' => 'Wiraswasta',
            'nama_perusahaan_pemohon' => 'CV Maju Jaya',
            'jabatan_pemohon' => 'Pemilik',
            'penghasilan_per_bulan_pemohon' => 12000000,
            'jangka_waktu_bulan' => 240,
            'objek_pembiayaan' => 'Rumah',
            'nama_proyek_developer' => 'Perumnas',
            'consent_proses_data_pribadi' => true,
            'tgl_form_permohonan' => Carbon::parse($data['submitted_at'])->toDateString(),
        ], $data);
    }

    /**
     * Tambahkan contoh permintaan kekurangan pada tiap status yang berbeda,
     * supaya alur Admin -> Nasabah -> Admin bisa langsung dicoba.
     *
     * @param  Collection<int, PengajuanPembiayaan>  $pengajuans
     */
    private function seedKekurangan($pengajuans, User $admin): void
    {
        $contoh = [
            [
                'formulir_id' => $pengajuans[0]->id,
                'user_id' => $pengajuans[0]->user_id,
                'nama_berkas' => 'Slip gaji 3 bulan terakhir',
                'kategori' => KategoriKekurangan::Dokumen,
                'instruksi' => 'Mohon unggah slip gaji 3 bulan terakhir (semua halaman).',
                'tenggat' => now()->addDays(7)->toDateString(),
                'status' => StatusKekurangan::Menunggu,
            ],
            [
                'formulir_id' => $pengajuans[1]->id,
                'user_id' => $pengajuans[1]->user_id,
                'nama_berkas' => 'Foto tampak depan rumah',
                'kategori' => KategoriKekurangan::Foto,
                'instruksi' => 'Foto tampak depan rumah Unit 12, resize bila perlu.',
                'tenggat' => now()->addDays(5)->toDateString(),
                'status' => StatusKekurangan::MenungguVerifikasi,
                'responded_at' => now()->subHours(6),
            ],
            [
                'formulir_id' => $pengajuans[2]->id,
                'user_id' => $pengajuans[2]->user_id,
                'nama_berkas' => 'KTP pasangan',
                'kategori' => KategoriKekurangan::Dokumen,
                'instruksi' => 'Mohon unggah foto KTP pasangan yang masih berlaku.',
                'tenggat' => now()->subDays(2)->toDateString(),
                'status' => StatusKekurangan::Ditolak,
                'responded_at' => now()->subDays(3),
                'verified_by' => $admin->id,
                'verified_at' => now()->subDays(1),
                'verifikasi_catatan' => 'Foto KTP terpotong, mohon unggah ulang.',
            ],
        ];

        foreach ($contoh as $data) {
            KekuranganBerkas::updateOrCreate(
                [
                    'formulir_id' => $data['formulir_id'],
                    'nama_berkas' => $data['nama_berkas'],
                ],
                array_merge($data, ['created_by' => $admin->id])
            );
        }
    }
}
