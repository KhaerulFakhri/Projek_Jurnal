<?php

namespace Tests\Feature;

use App\Enums\StatusPermintaanFormulir;
use App\Models\PengajuanPembiayaan;
use App\Models\PermintaanFormulir;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Fitur baru: permintaan formulir pembiayaan (Nasabah -> Administrasi),
 * data nasabah sisi Administrasi, formulir saya + PDF, dan foto profil.
 */
class PermintaanFormulirTest extends TestCase
{
    use RefreshDatabase;

    /** 1x1 PNG transparan: data PNG asli tanpa bergantung ekstensi GD. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    private User $admin;

    private User $bm;

    private User $nasabah;

    private User $nasabahLain;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@bsi.local')->firstOrFail();
        $this->bm = User::where('email', 'bm@bsi.local')->firstOrFail();
        $this->nasabah = User::where('email', 'nasabah@bsi.local')->firstOrFail();
        $this->nasabahLain = User::where('email', 'siti@bsi.local')->firstOrFail();

        Storage::fake('local');
    }

    /* =================================================================
     | Helpers
     *==================================================================*/

    private function pngUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'foto.png',
            base64_decode(self::PNG)
        );
    }

    private function buatPermintaan(?User $nasabah = null, array $ubah = []): PermintaanFormulir
    {
        $nasabah ??= $this->nasabah;

        return PermintaanFormulir::create(array_merge([
            'no_permintaan' => PermintaanFormulir::nomorBaru(),
            'user_id' => $nasabah->id,
            'status' => StatusPermintaanFormulir::Menunggu->value,
            'keperluan' => 'Pembiayaan rumah KPR syariah.',
        ], $ubah));
    }

    private function teksPdf(string $pdf): string
    {
        preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf, $streams);

        return collect($streams[1] ?? [])
            ->map(function (string $stream): string {
                $isi = @gzuncompress($stream) ?: '';

                // DomPDF menyandikan sebagian teks (font DejaVu Sans) sebagai
                // UTF-16BE tanpa BOM: setiap karakter ASCII didahului byte NUL.
                // Buang NUL tersebut agar assertion string tetap dapat membaca
                // nilai seperti "Rp 750.000.000" dari stream PDF.
                return preg_replace('/\x00(?=[\x20-\x7E])/', '', $isi) ?? $isi;
            })
            ->implode("\n");
    }

    /* =================================================================
     | 1. Nasabah mengajukan & membatalkan permintaan
     *==================================================================*/

    public function test_nasabah_dapat_mengajukan_permintaan_formulir(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee(__('permintaan.dataPribadiOtomatis'));

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.store'), [
                'keperluan' => 'Membeli rumah tipe 36.',
            ])
            ->assertRedirect(route('nasabah.permintaan.index'))
            ->assertSessionHas('success');

        $permintaan = PermintaanFormulir::firstOrFail();

        $this->assertSame($this->nasabah->id, $permintaan->user_id);
        $this->assertSame(StatusPermintaanFormulir::Menunggu->value, $permintaan->status);
        $this->assertSame('Membeli rumah tipe 36.', $permintaan->keperluan);
        $this->assertStringStartsWith('RQ-FORMULIR-', $permintaan->no_permintaan);
    }

    public function test_nasabah_tidak_boleh_membuat_permintaan_kedua_selama_masih_terbuka(): void
    {
        $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.store'), [
                'keperluan' => 'Permintaan kedua.',
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, PermintaanFormulir::count());
    }

    public function test_nasabah_dapat_membuat_permintaan_baru_setelah_membatalkan(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.batal', $permintaan))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permintaan_formulir', ['id' => $permintaan->id]);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.store'), ['keperluan' => 'Permintaan baru.'])
            ->assertSessionHas('success');

        $this->assertSame(1, PermintaanFormulir::count());
    }

    public function test_nasabah_bisa_menghapus_permintaan_setelah_mengirim_data(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDikirim->value,
        ]);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.batal', $permintaan))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permintaan_formulir', ['id' => $permintaan->id]);
    }

    public function test_nasabah_tidak_bisa_menghapus_permintaan_yang_sudah_selesai(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::Selesai->value,
        ]);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.batal', $permintaan))
            ->assertForbidden();

        $this->assertDatabaseHas('permintaan_formulir', ['id' => $permintaan->id]);
    }

    public function test_nasabah_tidak_bisa_bertindak_atas_permintaan_orang_lain(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabahLain, [
            'status' => StatusPermintaanFormulir::DataDiminta->value,
        ]);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), ['jawaban_nasabah' => 'Bukan milikku.'])
            ->assertForbidden();

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.batal', $permintaan))
            ->assertForbidden();
    }

    public function test_admin_bisa_minta_data_tanpa_menandai_semua_field_wajib(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'permintaan_data' => [[
                    'key' => 'jumlah_tanggungan',
                    'grup' => 'Data Pemohon',
                    'label' => 'Jumlah tanggungan',
                    'tipe' => 'number',
                ]],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame('Jumlah tanggungan', $permintaan->fieldDiminta()[0]['label']);
        $this->assertFalse($permintaan->fieldDiminta()[0]['wajib']);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_nasabah' => 'Saya akan kirim nanti jika ada data yang dibutuhkan.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDikirim->value, $permintaan->status);
    }

    public function test_formulir_permintaan_mengisi_data_dari_profil_dan_mempertahankan_jawaban_tersimpan(): void
    {
        $this->nasabah->update([
            'nik' => '3201010101010001',
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
            'penghasilan_bulanan' => '8500000',
        ]);

        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDiminta->value,
            'permintaan_data' => [
                ['key' => 'no_ktp_pemohon', 'grup' => 'Data Pemohon', 'label' => 'Nomor E-KTP'],
                ['key' => 'nama_pemohon', 'grup' => 'Data Pemohon', 'label' => 'Nama Sesuai E-KTP'],
                ['key' => 'email_pemohon', 'grup' => 'Data Pemohon', 'label' => 'Email'],
                ['key' => 'no_hp_pemohon', 'grup' => 'Data Pemohon', 'label' => 'No. HP'],
                ['key' => 'jenis_kelamin_pemohon', 'grup' => 'Data Pemohon', 'label' => 'Jenis Kelamin', 'tipe' => 'radio', 'opsi' => ['Laki-laki', 'Perempuan']],
                ['key' => 'penghasilan_bulanan_pemohon', 'grup' => 'Data Pemohon', 'label' => 'Penghasilan/Bulan'],
            ],
            'jawaban_data' => [
                ['key' => 'no_ktp_pemohon', 'label' => 'Nomor E-KTP', 'jawaban' => ''],
                ['key' => 'nama_pemohon', 'label' => 'Nama Sesuai E-KTP', 'jawaban' => 'Nama yang sudah disimpan'],
            ],
        ]);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee('value="3201010101010001"', false)
            ->assertSee('value="Nama yang sudah disimpan"', false)
            ->assertDontSee('value="Ahmad Fauzi"', false)
            ->assertSee('value="ahmad@example.com"', false)
            ->assertSee('value="081234567890"', false)
            ->assertSee('value="Laki-laki" checked', false)
            ->assertSee('value="8.500.000"', false);
    }

    /* =================================================================
     | 2. Alur pemrosesan oleh Administrasi
     *==================================================================*/

    public function test_admin_melihat_daftar_dan_detail_permintaan(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, ['keperluan' => 'Butuh KPR BSI Griya.']);

        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.index'))
            ->assertOk()
            ->assertSee($permintaan->no_permintaan);

        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.show', $permintaan))
            ->assertOk()
            ->assertSee('Butuh KPR BSI Griya.');
    }

    public function test_admin_bisa_menghapus_permintaan_selesai_tanpa_menghapus_formulirnya(): void
    {
        $formulir = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-2026-TEST-HAPUS',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => $this->nasabah->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::Selesai->value,
            'formulir_id' => $formulir->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.permintaan.destroy', $permintaan))
            ->assertRedirect(route('admin.permintaan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permintaan_formulir', ['id' => $permintaan->id]);
        $this->assertDatabaseHas('formulir', ['id' => $formulir->id]);
    }

    public function test_detail_formulir_admin_menampilkan_semua_field_formulir_meski_kosong(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-2026-TEST-DETAIL',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => $this->nasabah->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.show', $pengajuan))
            ->assertOk()
            ->assertSee('Penghasilan/Bulan')
            ->assertSee('Alamat Sesuai KTP')
            ->assertSee('Alamat Domisili Pemohon')
            ->assertSee('Alamat Domisili Pasangan')
            ->assertSee('Alamat Korespondensi')
            ->assertSee('Email')
            ->assertDontSee('Rp 0');
    }

    public function test_admin_meminta_data_tambahan_lalu_nasabah_menjawab(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'catatan_admin' => 'Mohon lampirkan slip gaji 3 bulan terakhir.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame('Mohon lampirkan slip gaji 3 bulan terakhir.', $permintaan->catatan_admin);
        $this->assertSame($this->admin->id, $permintaan->diproses_oleh);
        $this->assertNotNull($permintaan->processed_at);

        // Halaman nasabah menampilkan pertanyaan dan form jawaban.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee('Mohon lampirkan slip gaji 3 bulan terakhir.');

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_nasabah' => 'Slip gaji sudah dilampirkan.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDikirim->value, $permintaan->status);
        $this->assertSame('Slip gaji sudah dilampirkan.', $permintaan->jawaban_nasabah);
    }

    public function test_admin_menolak_permintaan(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.tolak', $permintaan), [
                'catatan_admin' => 'Keperluan tidak sesuai ketentuan.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::Ditolak->value, $permintaan->status);
        $this->assertSame('Keperluan tidak sesuai ketentuan.', $permintaan->catatan_admin);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee('Keperluan tidak sesuai ketentuan.');
    }

    public function test_admin_tidak_bisa_memproses_permintaan_yang_sudah_selesai(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::Selesai->value,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), ['catatan_admin' => 'Data.'])
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.tolak', $permintaan), ['catatan_admin' => 'Tolak.'])
            ->assertForbidden();
    }

    public function test_permintaan_ditolak_tidak_bisa_diberi_data_lagi(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::Ditolak->value,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), ['catatan_admin' => 'Data.'])
            ->assertForbidden();
    }

    public function test_permintaan_yang_sudah_dijawab_boleh_diminta_data_tambahan_lagi(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDikirim->value,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'catatan_admin' => 'Mohon tambahkan KTP pasangan.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame('Mohon tambahkan KTP pasangan.', $permintaan->catatan_admin);
    }

    public function test_nasabah_tidak_bisa_membuka_halaman_permintaan_admin(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->nasabah)
            ->get(route('admin.permintaan.index'))
            ->assertForbidden();

        $this->actingAs($this->nasabah)
            ->get(route('admin.permintaan.show', $permintaan))
            ->assertForbidden();
    }

    /* =================================================================
     | 3. Formulir dibuat Administrasi dari sebuah permintaan
     *==================================================================*/

    public function test_admin_membuat_formulir_dari_permintaan_dan_menandainya_selesai(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDikirim->value,
        ]);

        // Halaman buat formulir dibuka dari tautan permintaan.
        $formCreate = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create', ['permintaan' => $permintaan->id]))
            ->assertOk()
            ->assertSee($permintaan->no_permintaan)
            ->assertSee('name="permintaan_id"', false);
        $this->assertMatchesRegularExpression(
            '/<option value="'.preg_quote($this->nasabah->nik, '/').'".*?selected>/s',
            $formCreate->getContent()
        );
        $this->assertMatchesRegularExpression(
            '/name="no_rekening"[^>]*value="'.preg_quote((string) $this->nasabah->no_rekening, '/').'"/',
            $formCreate->getContent()
        );

        $this->actingAs($this->admin)
            ->post(route('admin.pengajuan.store'), [
                'permintaan_id' => $permintaan->id,
                'no_ktp_pemohon' => $this->nasabah->nik,
                'nama_pemohon' => $this->nasabah->name,
                'tujuan_pembiayaan' => 'BSI Griya',
                'nilai_pembiayaan' => '350000000',
            ])
            ->assertSessionHas('success');

        $pengajuanBaru = PengajuanPembiayaan::firstOrFail();
        $this->assertSame($this->nasabah->id, $pengajuanBaru->user_id);

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::Selesai->value, $permintaan->status);
        $this->assertSame($pengajuanBaru->id, $permintaan->formulir_id);

        // Nasabah melihat permintaannya selesai dan tertaut formulir.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee($pengajuanBaru->no_pengajuan);
    }

    public function test_permintaan_data_diminta_belum_boleh_dibuatkan_formulir(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDiminta->value,
        ]);

        // Halaman create tidak memuat hidden permintaan_id karena menunggu jawaban.
        $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create', ['permintaan' => $permintaan->id]))
            ->assertOk()
            ->assertDontSee('name="permintaan_id"', false);

        // Store mengabaikan permintaan yang belum boleh diproses.
        $this->actingAs($this->admin)
            ->post(route('admin.pengajuan.store'), [
                'permintaan_id' => $permintaan->id,
                'no_ktp_pemohon' => $this->nasabah->nik,
                'nama_pemohon' => $this->nasabah->name,
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertNull($permintaan->formulir_id);
    }

    /* =================================================================
     | 4. Formulir Saya & PDF
     *==================================================================*/

    public function test_nasabah_melihat_daftar_formulir_sendiri(): void
    {
        $milikSendiri = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-MILIK-SENDIRI',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => $this->nasabah->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);
        $milikOrangLain = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-MILIK-ORANG-LAIN',
            'user_id' => $this->nasabahLain->id,
            'nama_pemohon' => $this->nasabahLain->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.formulir.index'))
            ->assertOk()
            ->assertSee('BSI-GRIYA-MILIK-SENDIRI')
            ->assertDontSee('BSI-GRIYA-MILIK-ORANG-LAIN');

        // Halaman pengajuan (lama) tetap ada sebagai detail/pratinjau.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.show', $milikSendiri))
            ->assertOk();
    }

    public function test_nasabah_dapat_mengunduh_pdf_formulir_sendiri(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-PDF-1',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => $this->nasabah->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->nasabah)
            ->get(route('nasabah.formulir.pdf', $pengajuan));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_admin_dapat_mengunduh_pdf_daftar_dan_formulir_per_nasabah(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-ADMIN-PDF',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => $this->nasabah->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $daftar = $this->actingAs($this->admin)
            ->get(route('admin.report.pdf'));

        $daftar->assertOk();
        $this->assertStringContainsString('application/pdf', $daftar->headers->get('Content-Type'));

        $daftarDataFormulir = $this->get(route('admin.pengajuan.pdf.daftar', [
            'search' => $this->nasabah->name,
        ]));

        $daftarDataFormulir->assertOk();
        $this->assertStringContainsString('application/pdf', $daftarDataFormulir->headers->get('Content-Type'));

        $this->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSee(route('admin.pengajuan.pdf.daftar'), false)
            ->assertSee(route('admin.pengajuan.pdf', $pengajuan), false);

        $formulir = $this->get(route('admin.pengajuan.pdf', $pengajuan));

        $formulir->assertOk();
        $this->assertStringContainsString('application/pdf', $formulir->headers->get('Content-Type'));
        $isiPdfFormulir = $formulir->getContent();
        $jumlahHalamanFormulir = preg_match_all('~/Type\s*/Page\b~', $isiPdfFormulir);
        $this->assertGreaterThanOrEqual(4, $jumlahHalamanFormulir);
        $this->assertStringContainsString('(Halaman 1 dari '.$jumlahHalamanFormulir.')', $this->teksPdf($isiPdfFormulir));
    }

    public function test_formulir_per_nasabah_kosong_tetap_tepat_empat_halaman_dan_menggunakan_metadata_cetak_wib(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-EMPTY-PDF',
            'user_id' => $this->nasabah->id,
            'status' => 'diajukan',
        ]);

        Log::spy();
        $response = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.pdf', $pengajuan));

        $response->assertOk();
        $this->assertStringContainsString(
            'Formulir_Pembiayaan_Griya_BSI-GRIYA-EMPTY-PDF.pdf',
            $response->headers->get('Content-Disposition')
        );
        $pdf = $response->getContent();
        $this->assertSame(4, preg_match_all('~/Type\s*/Page\b~', $pdf));
        $text = $this->teksPdf($pdf);
        $this->assertStringContainsString('DICETAK OLEH', $text);
        $this->assertStringNotContainsString('Rp 0', $text);
        Log::shouldHaveReceived('info')->once();
    }

    public function test_formulir_per_nasabah_terisi_dan_nilai_panjang_tetap_tepat_empat_halaman(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-FULL-PDF',
            'user_id' => $this->nasabah->id,
            'status' => 'diajukan',
            'nama_pemohon' => str_repeat('Nasabah Nama Panjang ', 5),
            'no_ktp_pemohon' => '3201010101010001',
            'alamat_ktp_pemohon' => str_repeat('Alamat jalan utama dengan keterangan wilayah ', 3),
            'tujuan_pembiayaan' => 'BSI Griya',
            'nilai_pembiayaan' => 750000000,
            'jangka_waktu_bulan' => 180,
            'is_join_income' => true,
            'nama_pasangan' => 'Nama Pasangan Uji',
            'nama_perusahaan_pemohon' => str_repeat('Perusahaan Contoh ', 4),
            'alamat_perusahaan_pemohon' => str_repeat('Alamat kantor pusat dan cabang ', 4),
            'alamat_perusahaan_kel_pemohon' => 'Kelurahan Contoh',
            'alamat_perusahaan_kec_pemohon' => 'Kecamatan Contoh',
            'alamat_perusahaan_kota_kab_pemohon' => 'Kota Contoh',
            'alamat_perusahaan_prov_pemohon' => 'Jawa Barat',
            'jenis_pekerjaan_pemohon' => 'Peg. Swasta',
            'penghasilan_per_bulan_pemohon' => 25000000,
            'jenis_pekerjaan_pasangan' => 'Peg. Swasta',
            'penghasilan_per_bulan_pasangan' => 15000000,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.pdf', $pengajuan));

        $response->assertOk();
        $pdf = $response->getContent();
        $this->assertSame(4, preg_match_all('~/Type\s*/Page\b~', $pdf));
        $this->assertStringContainsString('Rp 750.000.000', $this->teksPdf($pdf));
    }

    public function test_daftar_formulir_pdf_satu_data_menghasilkan_satu_halaman_portrait(): void
    {
        PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-PDF-SINGLE',
            'user_id' => $this->nasabah->id,
            'nama_pemohon' => 'Nasabah Uji Satu',
            'no_ktp_pemohon' => '3201010101010001',
            'tujuan_pembiayaan' => 'BSI Griya',
            'nilai_pembiayaan' => 100000000,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.pdf.daftar'));

        $response->assertOk();
        $this->assertStringContainsString(
            'Daftar_Formulir_BSI_'.now()->format('Ymd').'.pdf',
            $response->headers->get('Content-Disposition')
        );
        $pdf = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        $this->assertStringContainsString('(Halaman 1 dari 1)', $this->teksPdf($pdf));
        $this->assertMatchesRegularExpression('~/MediaBox\s*\[\s*0(?:\.000)?\s+0(?:\.000)?\s+595(?:\.28)?\d*\s+841(?:\.89)?\d*\s*\]~', $pdf);
    }

    public function test_daftar_formulir_pdf_tanpa_data_tetap_menghasilkan_satu_halaman(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.pdf.daftar'));

        $response->assertOk();
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $response->getContent()));
    }

    public function test_daftar_formulir_pdf_dengan_lebih_dari_tiga_puluh_data_berpaginasi(): void
    {
        foreach (range(1, 36) as $index) {
            PengajuanPembiayaan::create([
                'no_pengajuan' => sprintf('BSI-GRIYA-PDF-%03d', $index),
                'user_id' => $this->nasabah->id,
                'nama_pemohon' => 'Nasabah Uji '.$index,
                'no_ktp_pemohon' => sprintf('320101010101%04d', $index),
                'tujuan_pembiayaan' => 'BSI Griya',
                'nilai_pembiayaan' => 100000000 + $index,
                'status' => 'diajukan',
                'submitted_at' => now()->subMinutes($index),
            ]);
        }

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.pdf.daftar'));

        $response->assertOk();
        $pdf = $response->getContent();
        $pageCount = preg_match_all('~/Type\s*/Page\b~', $pdf);
        $this->assertGreaterThan(1, $pageCount);
        $this->assertStringContainsString('(Halaman 1 dari '.$pageCount.')', $this->teksPdf($pdf));
    }

    public function test_nasabah_tidak_bisa_mengunduh_pdf_formulir_orang_lain(): void
    {
        $pengajuan = PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-GRIYA-PDF-2',
            'user_id' => $this->nasabahLain->id,
            'nama_pemohon' => $this->nasabahLain->name,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.formulir.pdf', $pengajuan))
            ->assertForbidden();
    }

    /* =================================================================
     | 5. Data nasabah sisi Administrasi
     *==================================================================*/

    public function test_admin_melihat_daftar_data_nasabah_dari_akun_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.nasabah.index'))
            ->assertOk()
            ->assertSee('nasabah@bsi.local')
            ->assertSee('siti@bsi.local')
            ->assertSee('budi@bsi.local')
            // Akun non-nasabah tidak masuk daftar ini.
            ->assertDontSee('bm@bsi.local');
    }

    public function test_admin_melihat_dan_mengedit_detail_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.nasabah.show', $this->nasabah))
            ->assertOk()
            ->assertSee($this->nasabah->nik);

        $this->actingAs($this->admin)
            ->get(route('admin.nasabah.edit', $this->nasabah))
            ->assertOk()
            ->assertSee('name="no_rekening"', false);
    }

    public function test_admin_melengkapi_data_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.nasabah.update', $this->nasabah), [
                'name' => 'Nasabah Demo',
                'email' => $this->nasabah->email,
                'nik' => $this->nasabah->nik,
                'no_hp' => '0812987654321',
                'alamat' => 'Jl. Baru No. 9',
                'provinsi' => 'Jawa Barat',
                'no_rekening' => '1234567890',
                'atas_nama_rekening' => 'Nasabah Demo',
                'bank_pemb_cair' => 'BSI',
            ])
            ->assertRedirect(route('admin.nasabah.show', $this->nasabah))
            ->assertSessionHas('success');

        $fresh = $this->nasabah->fresh();

        $this->assertSame('Jl. Baru No. 9', $fresh->alamat);
        $this->assertSame('1234567890', $fresh->no_rekening);
        $this->assertSame('BSI', $fresh->bank_pemb_cair);
    }

    public function test_admin_update_nasabah_menolak_nik_yang_tidak_16_digit(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.nasabah.update', $this->nasabah), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'nik' => '123',
            ])
            ->assertSessionHasErrors('nik');
    }

    public function test_admin_tidak_bisa_membuka_data_nasabah_akun_non_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.nasabah.show', $this->admin))
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get(route('admin.nasabah.edit', $this->admin))
            ->assertNotFound();
    }

    public function test_nasabah_tidak_bisa_membuka_halaman_data_nasabah_admin(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('admin.nasabah.index'))
            ->assertForbidden();

        $this->actingAs($this->nasabah)
            ->get(route('admin.nasabah.edit', $this->nasabah))
            ->assertForbidden();
    }

    /* =================================================================
     | 6. Foto profil
     *==================================================================*/

    public function test_admin_memuat_foto_profil_lewat_form_data_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.nasabah.update', $this->nasabah), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'foto' => $this->pngUpload(),
            ])
            ->assertRedirect(route('admin.nasabah.show', $this->nasabah));

        $this->assertNotNull($this->nasabah->fresh()->foto_profil);

        $this->actingAs($this->admin)
            ->get(route('foto.profil', $this->nasabah))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_untuk_peran_non_nasabah_foto_profil_lewat_profil_akun(): void
    {
        // Halaman profil akun hanya untuk Administrasi & Branch Manager.
        $this->actingAs($this->admin)
            ->get(route('profil.show'))
            ->assertOk();

        $this->actingAs($this->bm)
            ->get(route('profil.show'))
            ->assertOk();

        $this->actingAs($this->nasabah)
            ->get(route('profil.show'))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->put(route('profil.update'), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'foto' => $this->pngUpload(),
            ])
            ->assertSessionHas('success');

        $this->actingAs($this->admin)
            ->get(route('foto.profil', $this->admin))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_nasabah_memuat_foto_profil_via_halaman_profil_sendiri(): void
    {
        $this->actingAs($this->nasabah)
            ->put(route('nasabah.profile.update'), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'foto' => $this->pngUpload(),
            ])
            ->assertSessionHas('success');

        $this->actingAs($this->nasabah)
            ->get(route('foto.profil', $this->nasabah))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.profile.show'))
            ->assertOk()
            ->assertSee(route('foto.profil', $this->nasabah), false);
    }

    public function test_foto_profil_tidak_ada_menghasilkan_404(): void
    {
        $this->actingAs($this->admin)
            ->get(route('foto.profil', $this->admin))
            ->assertNotFound();
    }

    public function test_foto_profil_membutuhkan_login(): void
    {
        $this->get(route('foto.profil', $this->nasabah))
            ->assertRedirect(route('login'));
    }

    public function test_admin_dapat_menghapus_foto_profil_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.nasabah.update', $this->nasabah), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'foto' => $this->pngUpload(),
            ]);

        $this->assertNotNull($this->nasabah->fresh()->foto_profil);

        $this->actingAs($this->admin)
            ->put(route('admin.nasabah.update', $this->nasabah), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'hapus_foto' => '1',
            ])
            ->assertRedirect(route('admin.nasabah.show', $this->nasabah));

        $this->assertNull($this->nasabah->fresh()->foto_profil);
    }

    /* =================================================================
     | 7. Halaman baru bebas error render
     *==================================================================*/

    public function test_halaman_baru_admin_nasabah_dan_permintaan_dapat_dirender(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $halaman = [
            route('admin.nasabah.index'),
            route('admin.nasabah.show', $this->nasabah),
            route('admin.nasabah.edit', $this->nasabah),
            route('admin.permintaan.index'),
            route('admin.permintaan.show', $permintaan),
            route('profil.show'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->admin)
                ->get($url)
                ->assertOk();
        }
    }

    public function test_halaman_baru_nasabah_dapat_dirender(): void
    {
        $halaman = [
            route('nasabah.permintaan.index'),
            route('nasabah.formulir.index'),
            route('nasabah.profile.show'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->nasabah)
                ->get($url)
                ->assertOk();
        }
    }

    public function test_lebar_halaman_baru_memuat_status_permintaan_label(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee(__('permintaan.title'));
    }

    /* =================================================================
     | 8. Angket data terstruktur (seperti Google Form)
     *==================================================================*/

    public function test_admin_meminta_data_terstruktur_lalu_nasabah_mengisi_per_field(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'catatan_admin' => 'Lengkapi data berikut ya.',
                'permintaan_data' => [
                    ['label' => 'Nama ibu kandung', 'wajib' => '1'],
                    ['label' => 'Nomor NPWP', 'wajib' => '0'],
                ],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame([
            ['key' => '', 'grup' => '', 'label' => 'Nama ibu kandung', 'tipe' => 'text', 'opsi' => [], 'label_opsi' => [], 'wajib' => true],
            ['key' => '', 'grup' => '', 'label' => 'Nomor NPWP', 'tipe' => 'text', 'opsi' => [], 'label_opsi' => [], 'wajib' => false],
        ], $permintaan->permintaan_data);
        $this->assertTrue($permintaan->punyaAngket());

        // Halaman nasabah menampilkan tiap field yang diminta.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee('Nama ibu kandung')
            ->assertSee('Nomor NPWP')
            ->assertSee('name="jawaban_data[0][jawaban]"', false)
            ->assertSee('name="jawaban_data[1][jawaban]"', false);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_data' => [
                    ['jawaban' => 'Siti Aminah'],
                    ['jawaban' => ''],
                ],
                'jawaban_nasabah' => 'NPWP sedang diurus.',
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDikirim->value, $permintaan->status);
        $this->assertSame([
            ['key' => '', 'label' => 'Nama ibu kandung', 'jawaban' => 'Siti Aminah'],
            ['key' => '', 'label' => 'Nomor NPWP', 'jawaban' => ''],
        ], $permintaan->jawaban_data);
        $this->assertSame('NPWP sedang diurus.', $permintaan->jawaban_nasabah);

        // Admin melihat pasangan pertanyaan -> jawaban.
        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.show', $permintaan))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Nama ibu kandung');
    }

    public function test_nasabah_bisa_menyimpan_sebagian_tetapi_field_wajib_harus_diisi_sebelum_kirim(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDiminta->value,
            'permintaan_data' => [
                ['key' => '', 'label' => 'Nama ibu kandung', 'wajib' => true],
            ],
        ]);

        // "simpan" mengizinkan penyimpanan sebagian meski field wajib masih kosong.
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'simpan',
                'jawaban_data' => [['jawaban' => '']],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame([
            ['key' => '', 'label' => 'Nama ibu kandung', 'jawaban' => ''],
        ], $permintaan->jawaban_data);

        // Field wajib harus diisi sebelum data dikirim ke Administrasi.
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_data' => [['jawaban' => '']],
            ])
            ->assertSessionHasErrors('jawaban_data.0.jawaban');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDiminta->value, $permintaan->status);
        $this->assertSame([
            ['key' => '', 'label' => 'Nama ibu kandung', 'jawaban' => ''],
        ], $permintaan->jawaban_data);

        // Data tersimpan sebagian tetap terlihat oleh Administrasi.
        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.show', $permintaan))
            ->assertOk()
            ->assertSee('Nama ibu kandung');

        // Setelah diisi, "kirim" tetap berhasil menandai data terkirim.
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_data' => [['jawaban' => 'Siti Aminah']],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDikirim->value, $permintaan->status);
        $this->assertSame('Siti Aminah', $permintaan->jawaban_data[0]['jawaban']);
    }

    public function test_admin_tidak_bisa_minta_data_tanpa_field_maupun_catatan(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [])
            ->assertSessionHasErrors('permintaan_data');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::Menunggu->value, $permintaan->status);
    }

    public function test_field_dengan_label_kosong_disaring_saat_minta_data(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'permintaan_data' => [
                    ['label' => '   ', 'wajib' => '1'],
                    ['label' => 'Alamat email', 'wajib' => '1'],
                ],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame([
            ['key' => '', 'grup' => '', 'label' => 'Alamat email', 'tipe' => 'text', 'opsi' => [], 'label_opsi' => [], 'wajib' => true],
        ], $permintaan->permintaan_data);
    }

    public function test_field_template_dengan_tipe_dan_opsi_json_disimpan(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah);

        $this->actingAs($this->admin)
            ->patch(route('admin.permintaan.mintaData', $permintaan), [
                'permintaan_data' => [
                    [
                        'key' => 'jenis_kelamin_pemohon',
                        'label' => 'Jenis Kelamin',
                        'tipe' => 'radio',
                        'opsi_json' => json_encode([
                            ['value' => 'L', 'label' => 'Laki-laki'],
                            ['value' => 'P', 'label' => 'Perempuan'],
                        ]),
                        'wajib' => '1',
                    ],
                ],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame([
            [
                'key' => 'jenis_kelamin_pemohon',
                'grup' => '',
                'label' => 'Jenis Kelamin',
                'tipe' => 'radio',
                'opsi' => ['L', 'P'],
                'label_opsi' => ['Laki-laki', 'Perempuan'],
                'wajib' => true,
            ],
        ], $permintaan->permintaan_data);

        // Halaman nasabah merender input sesuai tipe (radio + pilihan opsi).
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.permintaan.index'))
            ->assertOk()
            ->assertSee('Laki-laki')
            ->assertSee('Perempuan');
    }

    public function test_jawaban_angket_berkey_terpasang_sebagai_prefill_formulir(): void
    {
        $permintaan = $this->buatPermintaan($this->nasabah, [
            'status' => StatusPermintaanFormulir::DataDiminta->value,
            'permintaan_data' => [
                ['key' => 'nama_pemohon', 'label' => 'Nama', 'tipe' => 'text', 'opsi' => [], 'label_opsi' => [], 'wajib' => true],
                ['key' => 'jenis_kelamin_pemohon', 'label' => 'Jenis Kelamin', 'tipe' => 'radio', 'opsi' => ['L', 'P'], 'label_opsi' => ['Laki-laki', 'Perempuan'], 'wajib' => false],
                ['key' => 'catatan_bebas', 'label' => 'Catatan', 'tipe' => 'text', 'opsi' => [], 'label_opsi' => [], 'wajib' => false],
            ],
        ]);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.permintaan.jawab', $permintaan), [
                'aksi' => 'kirim',
                'jawaban_data' => [
                    ['jawaban' => 'Budi Santoso'],
                    ['jawaban' => 'L'],
                    ['jawaban' => ''],
                ],
            ])
            ->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertSame(StatusPermintaanFormulir::DataDikirim->value, $permintaan->status);
        $this->assertSame([
            'nama_pemohon' => 'Budi Santoso',
            'jenis_kelamin_pemohon' => 'L',
        ], $permintaan->jawabanUntukFormulir());

        // Form dari permintaan tetap memakai seluruh field yang sama dengan
        // formulir reguler; hanya ada tambahan pengait permintaan.
        $regularForm = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create'))
            ->assertOk()
            ->getContent();

        $formDariPermintaan = $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create', ['permintaan' => $permintaan->id]))
            ->assertOk()
            ->getContent();

        preg_match_all('/<(?:input|select|textarea)\b[^>]*\bname="([^"]+)"/i', $regularForm, $regularNames);
        preg_match_all('/<(?:input|select|textarea)\b[^>]*\bname="([^"]+)"/i', $formDariPermintaan, $permintaanNames);

        $namesReguler = array_values(array_filter($regularNames[1], fn (string $name): bool => $name !== '_token'));
        $namesPermintaan = array_values(array_filter($permintaanNames[1], fn (string $name): bool => ! in_array($name, ['_token', 'permintaan_id'], true)));
        $this->assertSame($namesReguler, $namesPermintaan);

        // Setelah dikirim, permintaan muncul di antrean dan jawaban terbaca
        // di detail Administrasi sebelum formulir dibuat.
        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.index'))
            ->assertOk()
            ->assertSee($permintaan->no_permintaan);

        $this->actingAs($this->admin)
            ->get(route('admin.permintaan.show', $permintaan))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Laki-laki')
            ->assertSee(route('admin.pengajuan.create', ['permintaan' => $permintaan->id]));

        // Formulir baru dari permintaan ini memakai jawaban sebagai isi awal.
        $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create', ['permintaan' => $permintaan->id]))
            ->assertOk()
            ->assertSee('Budi Santoso');
    }
}
