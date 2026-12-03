<?php

namespace Tests\Feature;

use App\Enums\KategoriKekurangan;
use App\Enums\ProdukPembiayaan;
use App\Enums\StatusPengajuan;
use App\Models\BastDokumen;
use App\Models\Berkas;
use App\Models\PengajuanPembiayaan;
use App\Models\SlipGaji;
use App\Models\User;
use Database\Seeders\BsiGriyaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Menguji alur BSI Griya end-to-end untuk dua peran: Nasabah & Admin.
 *
 * Fokus pengujian:
 *  1. Nasabah hanya MELIHAT formulir yang telah diinput Administrasi.
 *  2. Nasabah dapat melaporkan data yang salah/kurang lewat menu Koreksi.
 *  3. Admin melihat slip gaji yang diunggah para Nasabah.
 *  4. Report mengelompokkan status menjadi On Progress / Selesai.
 *  5. Otorisasi role & kepemilikan berkas ditegakkan.
 */
class BsiGriyaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $nasabah;

    private User $nasabahLain;

    private User $branchManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@bsi.local')->firstOrFail();
        $this->nasabah = User::where('email', 'nasabah@bsi.local')->firstOrFail();
        $this->nasabahLain = User::where('email', 'siti@bsi.local')->firstOrFail();
        $this->branchManager = User::where('email', 'bm@bsi.local')->firstOrFail();

        Storage::fake('local');
    }

    /* =================================================================
     | Helpers
     *==================================================================*/

    private function buatPengajuanGriya(?User $pemilik = null, array $ubah = []): PengajuanPembiayaan
    {
        $pemilik ??= $this->nasabah;

        $pengajuan = new PengajuanPembiayaan;
        $pengajuan->forceFill(array_merge([
            'no_pengajuan' => 'BSI-GRIYA-TEST-'.uniqid(),
            'user_id' => $pemilik->id,
            'nama_pemohon' => $pemilik->name,
            'no_ktp_pemohon' => $pemilik->nik ?? '3201010101010001',
            'tujuan_pembiayaan' => ProdukPembiayaan::Griya->value,
            'nilai_pembiayaan' => 250000000,
            'status' => StatusPengajuan::Diajukan->value,
            'submitted_at' => now(),
        ], $ubah));

        $pengajuan->save();

        return $pengajuan;
    }

    /**
     * Buat slip gaji langsung lewat model (tanpa HTTP) untuk kebutuhan
     * pengujian halaman pantau admin.
     */
    private function buatSlipGaji(?User $pemilik = null, array $ubah = []): SlipGaji
    {
        $pemilik ??= $this->nasabah;

        $berkas = Berkas::create([
            'user_id' => $pemilik->id,
            'nama_berkas' => __('slipGaji.file'),
            'path' => 'slip-gaji/'.uniqid().'.pdf',
            'original_name' => 'slip-gaji.pdf',
            'extension' => $ubah['extension'] ?? 'pdf',
            'mime_type' => ($ubah['extension'] ?? 'pdf') === 'pdf' ? 'application/pdf' : 'image/jpeg',
            'ukuran_kb' => 120,
            'uploaded_by' => $pemilik->id,
        ]);

        return SlipGaji::create([
            'user_id' => $pemilik->id,
            'berkas_id' => $berkas->id,
            'periode' => $ubah['periode'] ?? '2026-01-01',
            'penghasilan' => $ubah['penghasilan'] ?? 8500000,
            'keterangan' => $ubah['keterangan'] ?? null,
        ]);
    }

    /* =================================================================
     | 1. Produk dikunci ke BSI Griya
     *==================================================================*/

    public function test_enum_produk_hanya_memiliki_bsi_griya(): void
    {
        $this->assertSame([ProdukPembiayaan::Griya->value], ProdukPembiayaan::values());
        $this->assertSame('BSI Griya', ProdukPembiayaan::Griya->value);
    }

    public function test_nasabah_tidak_lagi_punya_route_membuat_atau_mengubah_formulir(): void
    {
        $router = app('router')->getRoutes();

        foreach (['nasabah.pengajuan.create', 'nasabah.pengajuan.store', 'nasabah.pengajuan.edit', 'nasabah.pengajuan.update'] as $nama) {
            $this->assertFalse(
                $router->hasNamedRoute($nama),
                "Route {$nama} seharusnya sudah dihapus: Nasabah hanya boleh melihat."
            );
        }
    }

    public function test_halaman_nasabah_tidak_menampilkan_form_input_maupun_tombol_ubah(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);

        // Tidak ada tombol/link menuju formulir pengisian.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.index'))
            ->assertOk()
            ->assertDontSee('/nasabah/pengajuan/baru', false)
            ->assertDontSee('/nasabah/pengajuan/'.$pengajuan->id.'/ubah', false);

        // Halaman detail pun tidak memuat field input pengisian.
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.show', $pengajuan))
            ->assertOk()
            ->assertDontSee('name="nama_pemohon"', false)
            ->assertDontSee('/nasabah/pengajuan/baru', false);
    }

    /* =================================================================
     | 2. Nasabah melaporkan kesalahan/kekurangan data ke Administrasi
     *==================================================================*/

    public function test_nasabah_dapat_melaporkan_kesalahan_formulir_ke_administrasi(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);

        // Halaman detail menyediakan tombol lapor (menuju koreksi.store).
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.show', $pengajuan))
            ->assertOk()
            ->assertSee(route('nasabah.koreksi.store'), false);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.koreksi.store'), [
                'sumber' => 'formulir',
                'formulir_id' => $pengajuan->id,
                'catatan' => 'Nama pasangan salah ketik.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('laporan_koreksi', [
            'user_id' => $this->nasabah->id,
            'formulir_id' => $pengajuan->id,
            'status' => 'baru',
        ]);
    }

    public function test_nasabah_hanya_melihat_formulir_miliknya_sendiri(): void
    {
        $milikSendiri = $this->buatPengajuanGriya($this->nasabah, [
            'no_pengajuan' => 'BSI-GRIYA-SENDIRI',
        ]);
        $milikOrangLain = $this->buatPengajuanGriya($this->nasabahLain, [
            'no_pengajuan' => 'BSI-GRIYA-ORANG-LAIN',
        ]);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.index'))
            ->assertOk()
            ->assertSee($milikSendiri->no_pengajuan)
            ->assertDontSee($milikOrangLain->no_pengajuan);
    }

    /* =================================================================
     | 3. Admin melihat slip gaji nasabah
     *==================================================================*/

    public function test_admin_melihat_daftar_slip_gaji_nasabah(): void
    {
        $this->buatSlipGaji($this->nasabah, ['periode' => '2026-01-01']);
        $this->buatSlipGaji($this->nasabahLain, ['periode' => '2026-02-01']);

        $this->actingAs($this->admin)
            ->get(route('admin.slip-gaji.index'))
            ->assertOk()
            ->assertSee($this->nasabah->name)
            ->assertSee($this->nasabahLain->name);
    }

    public function test_admin_melihat_detail_slip_gaji_nasabah(): void
    {
        $slipGaji = $this->buatSlipGaji($this->nasabah, [
            'periode' => '2026-03-01',
            'keterangan' => 'Slip gaji Maret',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.slip-gaji.show', $slipGaji))
            ->assertOk()
            ->assertSee('Slip gaji Maret')
            ->assertSee($this->nasabah->name);
    }

    public function test_admin_dapat_memfilter_slip_gaji_berdasarkan_jenis_foto(): void
    {
        $dokumen = $this->buatSlipGaji($this->nasabah, ['periode' => '2026-01-01']);
        $foto = $this->buatSlipGaji($this->nasabahLain, ['periode' => '2026-02-01', 'extension' => 'jpg']);

        $this->actingAs($this->admin)
            ->get(route('admin.slip-gaji.index', ['jenis' => 'foto']))
            ->assertOk()
            ->assertSee($foto->user->name)
            ->assertDontSee($dokumen->user->name);
    }

    public function test_admin_dapat_mencari_slip_gaji_berdasarkan_nama_nasabah(): void
    {
        $this->nasabah->update(['no_rekening' => '1234567890']);
        $this->buatSlipGaji($this->nasabah);
        $this->buatSlipGaji($this->nasabahLain);

        $this->actingAs($this->admin)
            ->get(route('admin.slip-gaji.index', ['search' => '1234567890']))
            ->assertOk()
            ->assertSee($this->nasabah->name)
            ->assertDontSee($this->nasabahLain->name);
    }

    public function test_nasabah_tidak_bisa_membuka_halaman_slip_gaji_admin(): void
    {
        $slipGaji = $this->buatSlipGaji($this->nasabah);

        $this->actingAs($this->nasabah)
            ->get(route('admin.slip-gaji.index'))
            ->assertForbidden();

        $this->actingAs($this->nasabah)
            ->get(route('admin.slip-gaji.show', $slipGaji))
            ->assertForbidden();
    }

    public function test_menu_slip_gaji_nasabah_tampil_untuk_admin(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.slip-gaji.index'), false);
    }

    /* =================================================================
     | 4. Report & tracking
     *==================================================================*/

    public function test_report_mengelompokkan_status_on_progress_dan_selesai(): void
    {
        $this->buatPengajuanGriya($this->nasabah, ['status' => StatusPengajuan::Diajukan->value]);
        $this->buatPengajuanGriya($this->nasabah, ['status' => StatusPengajuan::Diproses->value]);
        $this->buatPengajuanGriya($this->nasabah, ['status' => StatusPengajuan::Disetujui->value]);
        $this->buatPengajuanGriya($this->nasabah, ['status' => StatusPengajuan::Ditolak->value]);

        $this->actingAs($this->admin)
            ->get(route('admin.report.index', ['kategori' => StatusPengajuan::KATEGORI_ON_PROGRESS]))
            ->assertOk()
            ->assertSee('On Progress');
    }

    public function test_report_dapat_diekspor_sebagai_csv(): void
    {
        $this->buatPengajuanGriya($this->nasabah);

        $response = $this->actingAs($this->admin)->get(route('admin.report.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('rekap-pengajuan', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('No. Formulir', $response->streamedContent());
    }

    public function test_report_menampilkan_jumlah_slip_gaji_nasabah(): void
    {
        $this->nasabah->update(['name' => 'Nasabah Slip Gaji']);
        $this->buatPengajuanGriya($this->nasabah);
        $this->buatSlipGaji($this->nasabah);

        $this->actingAs($this->admin)
            ->get(route('admin.report.index'))
            ->assertOk()
            ->assertSee('Nasabah Slip Gaji');
    }

    public function test_branch_manager_tidak_bisa_membuka_report_admin(): void
    {
        $this->actingAs($this->branchManager)
            ->get(route('admin.report.index'))
            ->assertForbidden();
    }

    /* =================================================================
     | 5. Otorisasi halaman
     *==================================================================*/

    public function test_halaman_baru_hanya_boleh_diakses_peran_terbatas(): void
    {
        // Route yang dilindungi `role:` middleware menolak dengan 403
        // (lihat App\Http\Middleware\EnsureRole).
        $this->actingAs($this->admin)->get(route('nasabah.pengajuan.index'))->assertForbidden();

        $this->actingAs($this->nasabah)->get(route('admin.slip-gaji.index'))->assertForbidden();
        $this->actingAs($this->nasabah)->get(route('admin.report.index'))->assertForbidden();
    }

    public function test_admin_dan_nasabah_bisa_membuka_halaman_baru(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.slip-gaji.index'))->assertOk();
        $this->actingAs($this->admin)
            ->get(route('admin.report.index'))->assertOk();

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.index'))->assertOk();
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.slip-gaji.index'))->assertOk();
    }

    /* =================================================================
     | 6. Akses berkas privat
     *==================================================================*/

    public function test_pemilik_dan_admin_bisa_mengunduh_berkas(): void
    {
        $this->actingAs($this->nasabah)->post(route('nasabah.slip-gaji.store'), [
            'periode' => '2026-01',
            'berkas' => UploadedFile::fake()->create('slip.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $berkas = SlipGaji::firstOrFail()->berkas;

        $this->actingAs($this->nasabah)
            ->get(route('berkas.download', $berkas))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('berkas.download', $berkas))
            ->assertOk();
    }

    public function test_nasabah_lain_tidak_bisa_mengunduh_berkas(): void
    {
        $this->actingAs($this->nasabah)->post(route('nasabah.slip-gaji.store'), [
            'periode' => '2026-01',
            'berkas' => UploadedFile::fake()->create('slip.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $berkas = SlipGaji::firstOrFail()->berkas;

        $this->actingAs($this->nasabahLain)
            ->get(route('berkas.download', $berkas))
            ->assertForbidden();
    }

    public function test_berkas_tidak_bisa_diakses_tanpa_login(): void
    {
        $this->actingAs($this->nasabah)->post(route('nasabah.slip-gaji.store'), [
            'periode' => '2026-01',
            'berkas' => UploadedFile::fake()->create('slip.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $berkas = SlipGaji::firstOrFail()->berkas;

        $this->post('/logout');

        $this->get(route('berkas.download', $berkas))->assertRedirect(route('login'));
    }

    /* =================================================================
     | 7. Data demo
     *==================================================================*/

    public function test_seeder_data_demo_mencakup_semua_status(): void
    {
        $this->seed(BsiGriyaDemoSeeder::class);

        // Tiap status report harus punya minimal satu contoh.
        foreach (StatusPengajuan::cases() as $status) {
            $this->assertGreaterThan(
                0,
                PengajuanPembiayaan::where('status', $status->value)->count(),
                "Status {$status->value} tidak memiliki data demo."
            );
        }

        // Seluruh data demo harus produk BSI Griya.
        $this->assertSame(0, PengajuanPembiayaan::whereNull('tujuan_pembiayaan')->count());
    }

    public function test_seeder_data_demo_bersifat_idempotent(): void
    {
        $this->seed(BsiGriyaDemoSeeder::class);
        $pengajuanPertama = PengajuanPembiayaan::count();

        $this->seed(BsiGriyaDemoSeeder::class);

        $this->assertSame($pengajuanPertama, PengajuanPembiayaan::count());
    }

    /* =================================================================
     | 8. Profil nasabah: alamat, rekening, pekerjaan
     *==================================================================*/

    public function test_nasabah_bisa_menyimpan_data_alamat_dan_rekening(): void
    {
        $this->actingAs($this->nasabah)
            ->put(route('nasabah.profile.update'), [
                'name' => 'Ahmad Fauzi',
                'email' => $this->nasabah->email,
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1990-05-17',
                'alamat' => 'Jl. Merdeka No. 1',
                'rt' => '001',
                'rw' => '002',
                'kelurahan' => 'Sukamaju',
                'kecamatan' => 'Cibeunying',
                'kota_kab' => 'Bandung',
                'provinsi' => 'Jawa Barat',
                'no_rekening' => '1234567890',
                'atas_nama_rekening' => 'Ahmad Fauzi',
                'bank_pemb_cair' => 'BSI',
                'nama_pasangan' => 'Siti Aminah',
                'no_ktp_pasangan' => '3201010202020002',
                'pekerjaan' => 'Wiraswasta',
                'penghasilan_bulanan' => '8500000',
            ])
            ->assertSessionHas('success');

        $user = $this->nasabah->fresh();

        $this->assertSame('1234567890', $user->no_rekening);
        $this->assertSame('Ahmad Fauzi', $user->atas_nama_rekening);
        $this->assertSame('BSI', $user->bank_pemb_cair);
        $this->assertSame('Jl. Merdeka No. 1', $user->alamat);
        $this->assertSame('Jawa Barat', $user->provinsi);
        $this->assertSame('Siti Aminah', $user->nama_pasangan);
        $this->assertSame('8500000.00', $user->penghasilan_bulanan);
    }

    public function test_profil_menolak_nomor_rekening_berhuruf_aneh(): void
    {
        $this->actingAs($this->nasabah)
            ->put(route('nasabah.profile.update'), [
                'name' => $this->nasabah->name,
                'email' => $this->nasabah->email,
                'no_rekening' => '1234<script>',
            ])
            ->assertSessionHasErrors('no_rekening');
    }

    public function test_halaman_profil_menampilkan_field_alamat_dan_rekening(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.profile.show'))
            ->assertOk()
            // Field yang dulu tidak ada di halaman profil.
            ->assertSee('name="no_rekening"', false)
            ->assertSee('name="atas_nama_rekening"', false)
            ->assertSee('name="bank_pemb_cair"', false)
            ->assertSee('name="alamat"', false)
            ->assertSee('name="rt"', false)
            ->assertSee('name="rw"', false)
            ->assertSee('name="kelurahan"', false)
            ->assertSee('name="kecamatan"', false)
            ->assertSee('name="kota_kab"', false)
            ->assertSee('name="provinsi"', false)
            ->assertSee('name="jenis_kelamin"', false)
            ->assertSee('name="tempat_lahir"', false)
            ->assertSee('name="tanggal_lahir"', false)
            ->assertSee('name="nama_pasangan"', false)
            ->assertSee('name="no_ktp_pasangan"', false)
            ->assertSee('name="pekerjaan"', false)
            ->assertSee('name="penghasilan_bulanan"', false);
    }

    /* =================================================================
     | 9. Auto-fill formulir dari nomor rekening profil
     *==================================================================*/

    public function test_auto_fill_mengembalikan_data_pribadi_saat_rekening_cocok(): void
    {
        $this->nasabah->update([
            'nik' => '3201010101010001',
            'name' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Merdeka No. 1',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Sukamaju',
            'kecamatan' => 'Cibeunying',
            'kota_kab' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'no_rekening' => '1234567890',
            'atas_nama_rekening' => 'Ahmad Fauzi',
            'bank_pemb_cair' => 'BSI',
            'pekerjaan' => 'Wiraswasta',
            'penghasilan_bulanan' => '8500000',
        ]);

        $this->actingAs($this->nasabah)
            ->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '1234567890']))
            ->assertOk()
            ->assertJson([
                'cocok' => true,
                'lengkap' => true,
                'data' => [
                    'no_ktp_pemohon' => '3201010101010001',
                    'nama_pemohon' => 'Ahmad Fauzi',
                    'jenis_kelamin_pemohon' => 'Laki-laki',
                    'alamat_ktp_pemohon' => 'Jl. Merdeka No. 1',
                    'rt_ktp' => '001',
                    'rw_ktp' => '002',
                    'kelurahan_ktp' => 'Sukamaju',
                    'kecamatan_ktp' => 'Cibeunying',
                    'kota_kab_ktp' => 'Bandung',
                    'provinsi_ktp' => 'Jawa Barat',
                    'atas_nama_rekening' => 'Ahmad Fauzi',
                    'bank_pemb_cair' => 'BSI',
                    'pekerjaan_pemohon' => 'Wiraswasta',
                ],
            ]);
    }

    public function test_auto_fill_mengabaikan_spasi_dan_tanda_hubung(): void
    {
        $this->nasabah->update(['no_rekening' => '1234-5678']);

        $this->actingAs($this->nasabah)
            ->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '12345678']))
            ->assertOk()
            ->assertJson(['cocok' => true]);
    }

    public function test_auto_fill_menolak_rekening_yang_tidak_cocok(): void
    {
        $this->nasabah->update(['no_rekening' => '1234567890']);

        $this->actingAs($this->nasabah)
            ->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '9999999999']))
            ->assertOk()
            ->assertJson([
                'cocok' => false,
                'alasan' => 'tidak_cocok',
            ])
            // Penting: tidak boleh membocorkan data nasabah.
            ->assertJsonMissingPath('data');
    }

    public function test_auto_fill_menandai_kalau_profil_belum_punya_rekening(): void
    {
        $this->nasabah->update(['no_rekening' => null]);

        $this->actingAs($this->nasabah)
            ->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '1234567890']))
            ->assertOk()
            ->assertJson([
                'cocok' => false,
                'alasan' => 'profil_kosong',
            ]);
    }

    public function test_auto_fill_hanya_membaca_rekening_milik_sendiri(): void
    {
        // Dua nasabah punya nomor rekening yang sama persis.
        $this->nasabah->update(['no_rekening' => '1234567890']);
        $this->nasabahLain->update(['no_rekening' => '1234567890']);

        // Mencoba memakai rekening yang bukan miliknya tetap ditolak.
        $this->actingAs($this->nasabahLain)
            ->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '9999999999']))
            ->assertOk()
            ->assertJson(['cocok' => false])
            ->assertJsonMissingPath('data');
    }

    public function test_auto_fill_membutuhkan_login(): void
    {
        $this->getJson(route('nasabah.profile.cariRekening', ['no_rekening' => '1234567890']))
            ->assertUnauthorized();
    }

    /* =================================================================
     | 10. Slip gaji yang diunggah nasabah sendiri
     *==================================================================*/

    public function test_nasabah_bisa_mengunggah_slip_gaji_sebagai_dokumen(): void
    {
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.slip-gaji.store'), [
                'periode' => '2026-01',
                'penghasilan' => '8500000',
                'keterangan' => 'Slip gaji Januari',
                'berkas' => UploadedFile::fake()->create('slip.pdf', 120, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $slipGaji = SlipGaji::firstOrFail();

        $this->assertSame($this->nasabah->id, $slipGaji->user_id);
        // Periode disimpan sebagai tanggal (input form berupa YYYY-MM).
        $this->assertSame('2026-01-01', $slipGaji->periode->toDateString());
        $this->assertSame('8500000.00', $slipGaji->penghasilan);
        $this->assertSame('Slip gaji Januari', $slipGaji->keterangan);
        $this->assertFalse($slipGaji->isFoto());
    }

    public function test_nasabah_bisa_mengunggah_slip_gaji_sebagai_foto(): void
    {
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.slip-gaji.store'), [
                'periode' => '2026-02',
                // `fake()->create()` dipakai (bukan `fake()->image()`) supaya
                // test tidak bergantung ekstensi GD.
                'berkas' => UploadedFile::fake()->create('slip.jpg', 200, 'image/jpeg'),
            ])
            ->assertSessionHas('success');

        $slipGaji = SlipGaji::firstOrFail();

        $this->assertTrue($slipGaji->isFoto(), 'Slip gaji jpg harus terdeteksi sebagai foto.');
        $this->assertSame('2026-02-01', $slipGaji->periode->toDateString());
    }

    public function test_slip_gaji_wajib_lampirkan_berkas(): void
    {
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.slip-gaji.store'), ['periode' => '2026-01'])
            ->assertSessionHasErrors('berkas');

        $this->assertSame(0, SlipGaji::count());
    }

    public function test_slip_gaji_tidak_bisa_dihapus_oleh_nasabah_lain(): void
    {
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.slip-gaji.store'), [
                'periode' => '2026-01',
                'berkas' => UploadedFile::fake()->create('slip.pdf', 120, 'application/pdf'),
            ]);

        $slipGaji = SlipGaji::firstOrFail();

        $this->actingAs($this->nasabahLain)
            ->delete(route('nasabah.slip-gaji.destroy', $slipGaji))
            ->assertForbidden();

        $this->assertDatabaseHas('slip_gaji', ['id' => $slipGaji->id]);
    }

    public function test_menu_slip_gaji_tampil_untuk_nasabah(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.dashboard'))
            ->assertOk()
            ->assertSee(route('nasabah.slip-gaji.index'), false);
    }

    public function test_admin_tidak_melihat_menu_slip_gaji_nasabah(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('nasabah.slip-gaji.index'), false);
    }

    public function test_menu_kekurangan_berkas_tidak_ada_untuk_nasabah(): void
    {
        // Menu "Kekurangan Berkas" di sisi Nasabah dihapus; unggahan
        // dilakukan lewat halaman Berkas / BAST.
        $this->assertFalse(app('router')->getRoutes()->hasNamedRoute('nasabah.kekurangan.index'));
        $this->assertFalse(app('router')->getRoutes()->hasNamedRoute('nasabah.kekurangan.upload'));

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.dashboard'))
            ->assertOk()
            ->assertDontSee(__('menu.kekurangan'));
    }

    public function test_menu_berkas_nasabah_tampil_di_administrasi_menggantikan_kekurangan(): void
    {
        // Menu "Kekurangan Berkas" di sidebar Administrasi diganti "Berkas Nasabah".
        $this->assertTrue(app('router')->getRoutes()->hasNamedRoute('admin.berkas-nasabah.index'));
        $this->assertTrue(app('router')->getRoutes()->hasNamedRoute('admin.berkas-nasabah.show'));

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.berkas-nasabah.index'), false)
            ->assertSee(__('menu.berkasNasabah'))
            ->assertDontSee(__('menu.kekuranganAdmin'));
    }

    public function test_menu_pengajuan_griya_sudah_tidak_ada_di_sidebar_nasabah(): void
    {
        $this->actingAs($this->nasabah)
            ->get(route('nasabah.dashboard'))
            ->assertOk()
            // Label menu sidebar "Pengajuan BSI Griya" sudah dihapus.
            ->assertDontSee(__('menu.createGriya'));
    }

    public function test_kategori_slip_gaji_menerima_dokumen_dan_foto(): void
    {
        $kategori = KategoriKekurangan::SlipGaji;

        $this->assertTrue($kategori->perluBerkas());
        $this->assertTrue($kategori->bolehFoto());
        $this->assertFalse($kategori->wajibGambar());

        // Gabungan ekstensi dokumen + foto.
        $this->assertContains('pdf', $kategori->extensi());
        $this->assertContains('jpg', $kategori->extensi());
        $this->assertContains('png', $kategori->extensi());
    }

    /* =================================================================
     | 11. Halaman yang dirender harus bebas error route
     *==================================================================*/

    /**
     * Semua halaman yang berpotensi memakai `route()` wajib benar-benar
     * dirender. Halaman yang salah nama route hanya ketahuan saat dibuka
     * (RouteNotFoundException), jadi harus ditutup test render.
     */
    public function test_semua_halaman_nasabah_dapat_dirender(): void
    {
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.slip-gaji.store'), [
                'periode' => '2026-01',
                'berkas' => UploadedFile::fake()->create('slip.pdf', 120, 'application/pdf'),
            ]);

        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = BastDokumen::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_nasabah' => $this->nasabah->name,
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'is_draft' => false,
        ]);

        $halaman = [
            route('nasabah.dashboard'),
            route('nasabah.profile.show'),
            route('nasabah.slip-gaji.index'),
            route('nasabah.berkas.index'),
            route('nasabah.pengajuan.index'),
            route('nasabah.pengajuan.show', $pengajuan),
            route('nasabah.bast.index'),
            route('nasabah.bast.show', $bast->id),
            route('nasabah.koreksi.index'),
            route('password.change'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->nasabah)
                ->get($url)
                ->assertOk("Halaman {$url} gagal dirender.");
        }
    }

    public function test_semua_halaman_administrasi_dapat_dirender(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $slipGaji = $this->buatSlipGaji($this->nasabah);
        $bast = $this->buatBast($this->nasabah, $pengajuan, BastDokumen::BAST_ITEMS[1]);

        $halaman = [
            route('admin.dashboard'),
            route('admin.pengajuan.index'),
            route('admin.pengajuan.create'),
            route('admin.pengajuan.show', $pengajuan),
            route('admin.bast.index'),
            route('admin.bast.create'),
            route('admin.bast.edit', $bast->id),
            route('admin.users.index'),
            route('admin.slip-gaji.index'),
            route('admin.slip-gaji.show', $slipGaji),
            route('admin.laporan-koreksi.index'),
            route('admin.kekurangan.index'),
            route('admin.kekurangan.create'),
            route('admin.berkas-nasabah.index'),
            route('admin.berkas-nasabah.show', $this->nasabah),
            route('admin.report.index'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->admin)
                ->get($url)
                ->assertOk("Halaman {$url} gagal dirender.");
        }
    }

    public function test_semua_halaman_branch_manager_dapat_dirender(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = BastDokumen::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_nasabah' => $this->nasabah->name,
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'is_draft' => false,
        ]);

        $halaman = [
            route('branch-manager.dashboard'),
            route('branch-manager.pengajuan.index'),
            route('branch-manager.pengajuan.show', $pengajuan),
            route('branch-manager.bast.index'),
            route('branch-manager.bast.show', $bast->id),
            route('branch-manager.reports.index'),
            route('branch-manager.reports.bast'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->branchManager)
                ->get($url)
                ->assertOk("Halaman {$url} gagal dirender.");
        }
    }

    /**
     * Menangkap salah tulis nama route (mis. `nasabah.profil.show`)
     * yang hanya ketahuan saat view dirender.
     */
    public function test_tidak_ada_nama_route_typo_di_seluruh_view(): void
    {
        $terdaftar = collect(app('router')->getRoutes()->getRoutes())
            ->map(fn ($r) => $r->getName())
            ->filter()
            ->values()
            ->all();

        $berkas = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(resource_path('views'))
        );

        $ditemukan = [];

        foreach ($berkas as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $isi = (string) file_get_contents($file->getPathname());

            // Tangkap route('...') dan @js(route('...')).
            preg_match_all("/route\(\s*'([^']+)'/", $isi, $cocok);

            foreach ($cocok[1] as $nama) {
                if (! in_array($nama, $terdaftar, true)) {
                    $ditemukan[] = $file->getPathname().' -> '.$nama;
                }
            }
        }

        $this->assertSame([], $ditemukan, "Nama route tidak dikenal:\n".implode("\n", $ditemukan));
    }

    /* =================================================================
     | 12. Formulir 4 lembar & auto-fill nomor rekening oleh Admin
     *==================================================================*/

    public function test_admin_dapat_autofill_data_pemohon_lewat_nomor_rekening(): void
    {
        $this->nasabah->update([
            'nik' => '3201010101010009',
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@example.test',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Merdeka No. 1',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Sukamaju',
            'kecamatan' => 'Cibeunying',
            'kota_kab' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'no_rekening' => '1234567890',
            'penghasilan_bulanan' => '8500000',
        ]);

        $this->actingAs($this->admin)
            ->getJson(route('admin.pengajuan.cariNasabah', ['no_rekening' => '1234567890']))
            ->assertOk()
            ->assertJson(['cocok' => true])
            ->assertJsonFragment([
                'no_ktp_pemohon' => '3201010101010009',
                'nama_pemohon' => 'Ahmad Fauzi',
                'email_pemohon' => 'ahmad.fauzi@example.test',
                'no_hp_pemohon' => '081234567890',
                'jenis_kelamin_pemohon' => 'Laki-laki',
                'alamat_ktp_pemohon' => 'Jl. Merdeka No. 1',
                'kota_kab_ktp' => 'Bandung',
                'provinsi_ktp' => 'Jawa Barat',
                'no_rekening' => '1234567890',
                'user_id' => (string) $this->nasabah->id,
            ]);
    }

    public function test_admin_autofill_tidak_mengembalikan_data_bila_rekening_tidak_dikenal(): void
    {
        $this->nasabah->update(['no_rekening' => '1234567890']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.pengajuan.cariNasabah', ['no_rekening' => '0000000000']))
            ->assertOk()
            ->assertJson(['cocok' => false])
            ->assertJsonMissingPath('data');
    }

    public function test_autofill_nomor_rekening_admin_hanya_untuk_administrasi(): void
    {
        $this->nasabah->update(['no_rekening' => '1234567890']);

        $this->actingAs($this->nasabah)
            ->getJson(route('admin.pengajuan.cariNasabah', ['no_rekening' => '1234567890']))
            ->assertForbidden();
    }

    public function test_formulir_admin_memiliki_empat_lembar_tanpa_nilai_topup(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.pengajuan.create'))
            ->assertOk()
            ->assertSee('Lembar 3 - Data Pekerjaan')
            ->assertSee('Lembar 4 - Pernyataan, Kuasa dan Persetujuan')
            ->assertSee('Nomor Rekening')
            ->assertDontSee('Nilai Pembiayaan TopUp');
    }

    public function test_formulir_nasabah_memiliki_empat_lembar_tanpa_nilai_topup(): void
    {
        $this->nasabah->update(['no_rekening' => '1234567890']);
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.pengajuan.show', $pengajuan))
            ->assertOk()
            ->assertSee('Lembar 3 - Data Pekerjaan')
            ->assertSee('Lembar 4 - Pernyataan, Kuasa dan Persetujuan')
            ->assertSee('1234567890')
            ->assertDontSee('Nilai Pembiayaan TopUp');
    }

    /* =================================================================
     | 13. BAST dokumen: unggah Nasabah & verifikasi Admin
     *==================================================================*/

    private function buatBast(User $pemilik, PengajuanPembiayaan $pengajuan, ?string $dokumen = null): BastDokumen
    {
        $dokumen ??= BastDokumen::BAST_ITEMS[1];

        return BastDokumen::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_nasabah' => $pemilik->name,
            'nama_dokumen' => $dokumen,
            'status' => 'Tidak Ada',
            'is_draft' => false,
        ]);
    }

    public function test_nasabah_mengunggah_dokumen_bast_dan_admin_memverifikasi(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = $this->buatBast($this->nasabah, $pengajuan);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.bast.upload', $bast), [
                'berkas' => UploadedFile::fake()->create('ktp.pdf', 150, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $bastBaru = $bast->fresh();

        $this->assertNotNull($bastBaru->berkas_id);
        $this->assertSame('Ada', $bastBaru->status);
        $this->assertSame('menunggu', $bastBaru->status_verifikasi->value);
        $this->assertDatabaseHas('berkas', [
            'id' => $bastBaru->berkas_id,
            'kekurangan_berkas_id' => null,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.bast.verify', $bast), ['status' => 'diterima'])
            ->assertSessionHas('success');

        $this->assertSame('diterima', $bastBaru->fresh()->status_verifikasi->value);
    }

    public function test_unggahan_nasabah_muncul_di_berkas_nasabah_dan_admin_memverifikasi(): void
    {
        // Menu "Berkas Nasabah" di Administrasi menampilkan semua berkas
        // yang diunggah Nasabah dan memungkinkan verifikasi dari sana.
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = $this->buatBast($this->nasabah, $pengajuan, 'Kartu Tanda Penduduk (KTP)');

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.bast.upload', $bast), [
                'berkas' => UploadedFile::fake()->create('ktp-ktpnasabah.pdf', 150, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $berkas = $bast->fresh()->berkas;

        $this->assertNotNull($berkas);
        $this->assertSame('ktp-ktpnasabah.pdf', $berkas->original_name);

        $this->actingAs($this->admin)
            ->get(route('admin.berkas-nasabah.index'))
            ->assertOk()
            ->assertSee($this->nasabah->name);

        $this->actingAs($this->admin)
            ->get(route('admin.berkas-nasabah.show', $this->nasabah))
            ->assertOk()
            ->assertSee('ktp-ktpnasabah.pdf', false)
            ->assertSee($bast->nama_dokumen);

        $this->actingAs($this->admin)
            ->patch(route('admin.bast.verify', $bast), ['status' => 'diterima'])
            ->assertSessionHas('success');

        $this->assertSame('diterima', $bast->fresh()->status_verifikasi->value);
    }

    public function test_nasabah_lain_tidak_bisa_mengunggah_dokumen_bast_orang_lain(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = $this->buatBast($this->nasabah, $pengajuan);

        $this->actingAs($this->nasabahLain)
            ->post(route('nasabah.bast.upload', $bast), [
                'berkas' => UploadedFile::fake()->create('ktp.pdf', 150, 'application/pdf'),
            ])
            ->assertForbidden();

        $this->assertNull($bast->fresh()->berkas_id);
    }

    public function test_admin_membuat_permintaan_kekurangan_dan_nasabah_melengkapinya(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah, ['no_pengajuan' => 'BSI-GRIYA-KURANG']);
        $dokumen = 'Kartu Tanda Penduduk (KTP)';

        $this->actingAs($this->admin)
            ->post(route('admin.kekurangan.store'), [
                'formulir_id' => $pengajuan->id,
                'bast_items' => [$dokumen],
                'instruksi' => 'Unggah foto KTP Anda yang jelas.',
            ])
            ->assertSessionHas('success');

        $kekurangan = \App\Models\KekuranganBerkas::firstOrFail();

        $this->assertSame($this->nasabah->id, $kekurangan->user_id);
        $this->assertSame($pengajuan->id, $kekurangan->formulir_id);
        $this->assertSame('menunggu', $kekurangan->status->value);
        $this->assertNotNull($kekurangan->bast_id);

        // Tanpa menu kekurangan, Nasabah menjawab lewat unggah di halaman BAST.
        $bast = $kekurangan->bast;
        $this->assertNotNull($bast);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.bast.upload', $bast), [
                'berkas' => UploadedFile::fake()->create('ktp.pdf', 200, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $kekurangan = $kekurangan->fresh();

        $this->assertSame('menunggu_verifikasi', $kekurangan->status->value);
        $this->assertNotNull($kekurangan->responded_at);
        $this->assertSame('menunggu', $bast->fresh()->status_verifikasi->value);
        $this->assertDatabaseHas('berkas', [
            'kekurangan_berkas_id' => $kekurangan->id,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.kekurangan.verifikasi', $kekurangan), [
                'status' => 'diterima',
                'verifikasi_catatan' => 'Berkas valid.',
            ])
            ->assertSessionHas('success');

        $this->assertSame('diterima', $kekurangan->fresh()->status->value);
        $this->assertSame('diterima', $kekurangan->bast->fresh()->status_verifikasi->value);
    }

    public function test_admin_minta_lengkapi_langsung_dari_halaman_bast(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah, ['no_pengajuan' => 'BSI-GRIYA-MINTA']);
        $bast = $this->buatBast($this->nasabah, $pengajuan);

        $this->actingAs($this->admin)
            ->post(route('admin.bast.minta-lengkapi', $bast), [
                'instruksi' => 'Foto KTP kurang jelas.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kekurangan_berkas', [
            'bast_id' => $bast->id,
            'user_id' => $this->nasabah->id,
            'nama_berkas' => $bast->nama_dokumen,
            'status' => 'menunggu',
        ]);
    }

    public function test_nasabah_mengunggah_berkas_pribadi_dan_tampil_di_berkas_nasabah(): void
    {
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $this->buatBast($this->nasabah, $pengajuan, 'Kartu Keluarga (KK)');

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.berkas.store'), [
                'jenis' => 'kk',
                'berkas' => UploadedFile::fake()->create('kk-nasabah.pdf', 150, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $berkas = \App\Models\Berkas::where('user_id', $this->nasabah->id)
            ->where('nama_berkas', 'Kartu Keluarga (KK)')
            ->firstOrFail();

        $this->assertSame('kk-nasabah.pdf', $berkas->original_name);
        $this->assertStringStartsWith('berkas/', $berkas->path);

        $this->actingAs($this->nasabah)
            ->get(route('nasabah.berkas.index'))
            ->assertOk()
            ->assertSee('kk-nasabah.pdf', false);

        // Administrasi melihatnya di menu "Berkas Nasabah".
        $this->actingAs($this->admin)
            ->get(route('admin.berkas-nasabah.index'))
            ->assertOk()
            ->assertSee($this->nasabah->name);

        $this->actingAs($this->admin)
            ->get(route('admin.berkas-nasabah.show', $this->nasabah))
            ->assertOk()
            ->assertSee('kk-nasabah.pdf', false);
    }

    public function test_nasabah_dapat_menghapus_berkas_pribadi_tapi_tidak_berkas_bast(): void
    {
        // Berkas mandiri boleh dihapus.
        $this->actingAs($this->nasabah)
            ->post(route('nasabah.berkas.store'), [
                'jenis' => 'ktp',
                'berkas' => UploadedFile::fake()->create('ktp-bebas.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $mandiri = \App\Models\Berkas::firstOrFail();

        $this->actingAs($this->nasabah)
            ->delete(route('nasabah.berkas.destroy', $mandiri))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('berkas', ['id' => $mandiri->id]);

        // Berkas yang dipakai dokumen BAST tidak boleh dihapus.
        $pengajuan = $this->buatPengajuanGriya($this->nasabah);
        $bast = $this->buatBast($this->nasabah, $pengajuan);

        $this->actingAs($this->nasabah)
            ->post(route('nasabah.bast.upload', $bast), [
                'berkas' => UploadedFile::fake()->create('ktp-bast.pdf', 150, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $berkasBast = $bast->fresh()->berkas;
        $this->assertNotNull($berkasBast);

        $this->actingAs($this->nasabah)
            ->delete(route('nasabah.berkas.destroy', $berkasBast))
            ->assertForbidden();

        $this->assertDatabaseHas('berkas', ['id' => $berkasBast->id]);
    }
}
