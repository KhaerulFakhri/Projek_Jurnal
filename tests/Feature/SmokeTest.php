<?php

namespace Tests\Feature;

use App\Models\BastDokumen;
use App\Models\Berkas;
use App\Models\LaporanKoreksi;
use App\Models\PengajuanPembiayaan;
use App\Models\SlipGaji;
use App\Models\User;
use App\Services\Admin\PdfFooter;
use App\Services\FormulirPembiayaanPdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function makePengajuan(): PengajuanPembiayaan
    {
        return PengajuanPembiayaan::create([
            'no_pengajuan' => 'BSI-TEST-'.uniqid(),
            'created_by' => User::where('email', 'admin@bsi.local')->value('id'),
            'status' => 'diajukan',
            'submitted_at' => now(),
            'nama_pemohon' => 'Ahmad Fauzi',
            'no_ktp_pemohon' => '3201010101010001',
        ]);
    }

    private function makeBast(): BastDokumen
    {
        $pengajuan = PengajuanPembiayaan::first() ?? $this->makePengajuan();

        return BastDokumen::firstOrCreate(
            ['nama_dokumen' => BastDokumen::BAST_ITEMS[0], 'pengajuan_id' => $pengajuan->id],
            [
                'nama_nasabah' => $pengajuan->nama_pemohon,
                'status' => 'Ada',
            ]
        );
    }

    public function test_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_page_loads(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_login_redirects_by_role(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $bm = User::where('email', 'bm@bsi.local')->first();

        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        $this->post(route('login'), ['email' => $bm->email, 'password' => 'password'])
            ->assertRedirect(route('branch-manager.dashboard'));
    }

    public function test_admin_pages_load(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengajuan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengajuan.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_admin_bast_pages_load(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $bast = $this->makeBast();

        $this->actingAs($admin)->get(route('admin.bast.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bast.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bast.edit', $bast->id))->assertOk();
    }

    public function test_admin_can_download_all_list_report_pdfs(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();
        $this->makeBast();
        LaporanKoreksi::create([
            'user_id' => $admin->id,
            'sumber' => 'formulir',
            'formulir_id' => $pengajuan->id,
            'catatan' => 'Mohon periksa kembali data.',
            'status' => 'baru',
        ]);

        foreach ([
            route('admin.bast.pdf'),
            route('admin.laporan-koreksi.pdf', ['status' => 'baru']),
            route('admin.berkas-nasabah.pdf', ['search' => 'Ahmad']),
            route('admin.slip-gaji.pdf', ['jenis' => 'dokumen']),
            route('admin.report.pdf', ['search' => 'Ahmad']),
            route('admin.pengajuan.pdf.daftar'),
        ] as $url) {
            $response = $this->actingAs($admin)->get($url);

            $response->assertOk();
            $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
        }
    }

    public function test_branch_manager_can_download_all_list_report_pdfs(): void
    {
        $branchManager = User::where('email', 'bm@bsi.local')->firstOrFail();
        $nasabah = User::where('email', 'nasabah@bsi.local')->firstOrFail();
        $pengajuan = $this->makePengajuan();
        $this->makeBast();
        LaporanKoreksi::create([
            'user_id' => $nasabah->id,
            'sumber' => 'formulir',
            'formulir_id' => $pengajuan->id,
            'catatan' => 'Mohon periksa kembali data.',
            'status' => 'baru',
        ]);
        $berkas = Berkas::create([
            'user_id' => $nasabah->id,
            'nama_berkas' => 'Slip Gaji',
            'path' => 'slip-gaji/test.pdf',
            'original_name' => 'slip-gaji.pdf',
            'extension' => 'pdf',
            'mime_type' => 'application/pdf',
            'ukuran_kb' => 120,
            'uploaded_by' => $nasabah->id,
        ]);
        SlipGaji::create([
            'user_id' => $nasabah->id,
            'berkas_id' => $berkas->id,
            'periode' => now()->startOfMonth(),
            'penghasilan' => 8500000,
        ]);

        foreach ([
            route('branch-manager.reports.pdf.report-pengajuan'),
            route('branch-manager.reports.pdf.formulir'),
            route('branch-manager.reports.pdf.daftar-formulir'),
            route('branch-manager.reports.pdf.bast'),
            route('branch-manager.reports.pdf.koreksi'),
            route('branch-manager.reports.pdf.berkas'),
            route('branch-manager.reports.pdf.slip-gaji'),
        ] as $url) {
            $response = $this->actingAs($branchManager)->get($url);

            $response->assertOk();
            $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
        }
    }

    public function test_admin_report_pdf_footer_is_registered(): void
    {
        $pdf = app(PdfFooter::class)->apply(
            Pdf::loadHTML('<p>PDF report</p>')
        );

        $this->assertArrayHasKey('end_document', $pdf->getDomPDF()->getCallbacks());
        $this->assertCount(1, $pdf->getDomPDF()->getCallbacks()['end_document']);
    }

    public function test_admin_list_pdf_template_omits_print_metadata_strip(): void
    {
        $html = view('admin.reports.pdf-daftar', [
            'judul' => 'Laporan Rekapitulasi Formulir Pembiayaan Nasabah',
            'deskripsi' => 'Rekapitulasi data nasabah.',
            'columns' => [['key' => 'number', 'label' => 'No.']],
            'rows' => [],
            'noLaporan' => 'BSI/RPT/TEST',
            'logoDataUri' => 'data:image/png;base64,',
        ])->render();

        $this->assertStringContainsString('Laporan Rekapitulasi Formulir Pembiayaan Nasabah', $html);
        $this->assertStringNotContainsString('Dicetak Oleh', $html);
        $this->assertStringNotContainsString('Tanggal Cetak', $html);
        $this->assertStringNotContainsString('Jumlah Data', $html);
        $this->assertStringNotContainsString('>Filter<', $html);
        $this->assertStringNotContainsString('Halaman ', $html);
        $this->assertStringContainsString('Disetujui oleh,', $html);
        $this->assertStringContainsString('Branch Manager', $html);

        $formulirHtml = view('admin.pengajuan.pdf-daftar', [
            'pengajuans' => collect(),
            'noLaporan' => 'BSI/FM/TEST',
            'logoDataUri' => 'data:image/png;base64,',
        ])->render();

        $this->assertStringNotContainsString('footer', strtolower($formulirHtml));
        $this->assertStringNotContainsString('Dokumen dihasilkan otomatis', $formulirHtml);
        $this->assertStringNotContainsString('Dicetak:', $formulirHtml);
        $this->assertStringContainsString('Disetujui oleh,', $formulirHtml);
    }

    public function test_auth_pages_load(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $this->actingAs($admin)->get(route('password.change'))->assertOk();
    }

    public function test_branch_manager_bast_show_page_loads(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $bast = $this->makeBast();

        $this->actingAs($bm)->get(route('branch-manager.bast.show', $bast->id))->assertOk();
    }

    public function test_admin_can_view_pengajuan(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($admin)->get(route('admin.pengajuan.show', $pengajuan))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengajuan.edit', $pengajuan))->assertOk();
    }

    public function test_admin_can_update_status(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($admin)
            ->patch(route('admin.pengajuan.status', $pengajuan), [
                'status' => 'verifikasi_data',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('formulir', [
            'id' => $pengajuan->id,
            'status' => 'verifikasi_data',
        ]);
    }

    public function test_branch_manager_pages_load(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();

        $this->actingAs($bm)->get(route('branch-manager.dashboard'))->assertOk();
        $this->actingAs($bm)->get(route('branch-manager.pengajuan.index'))->assertOk();
        $this->actingAs($bm)->get(route('branch-manager.reports.index'))->assertOk();
    }

    public function test_branch_manager_can_view_pengajuan(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($bm)->get(route('branch-manager.pengajuan.show', $pengajuan))->assertOk();
    }

    public function test_branch_manager_can_download_pdf_per_formulir(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $pengajuan = $this->makePengajuan();
        $pengajuan->forceFill([
            'no_rekening' => '1234567890',
            'email_pemohon' => 'nasabah@example.com',
            'no_hp_pemohon' => '081234567890',
            'alamat_ktp_pemohon' => 'Jl. Merdeka No. 123, Kelurahan Sukamaju, Kecamatan Setiabudi',
            'alamat_agunan' => 'Perumahan Griya Sejahtera Blok A No. 10, Kota Bandung',
            'alamat_domisili_pemohon' => 'Jl. Merdeka No. 123, Kelurahan Sukamaju, Kecamatan Setiabudi',
            'nama_keluarga_darurat' => 'Siti Aminah',
            'email_keluarga_darurat' => 'keluarga@example.com',
            'no_hp_keluarga_darurat' => '081298765432',
            'jenis_pekerjaan_pemohon' => 'Peg. Swasta',
            'nama_perusahaan_pemohon' => 'PT Contoh Perusahaan Indonesia',
            'alamat_perusahaan_pemohon' => 'Jl. Industri Raya No. 25, Bandung',
            'no_telp_perusahaan_pemohon' => '0221234567',
            'status_hubungan_pihak_terkait' => 0,
            'consent_poin_1_akses_layanan' => 'Setuju',
            'consent_poin_2_info_rutin' => 'Setuju',
            'consent_poin_3_personalisasi' => 'Tidak setuju',
            'consent_poin_4_bagikan_pihak_ketiga' => 'Setuju',
            'consent_poin_5_data_biometrik' => 'Setuju',
        ])->save();

        $pdf = app(FormulirPembiayaanPdf::class)->buat($pengajuan);
        $pdf->output();
        $this->assertSame(4, $pdf->getDomPDF()->getCanvas()->get_page_count());

        $response = $this->actingAs($bm)->get(route('branch-manager.reports.pdf.formulir.item', $pengajuan));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_branch_manager_can_download_pdf_per_bast(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $bast = $this->makeBast();

        $response = $this->actingAs($bm)->get(route('branch-manager.reports.pdf.bast.item', $bast->id));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reports_page_has_per_item_pdf_buttons(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $pengajuan = $this->makePengajuan();
        $bast = $this->makeBast();

        $this->actingAs($bm)
            ->get(route('branch-manager.reports.index'))
            ->assertOk()
            ->assertSee(route('branch-manager.reports.pdf.formulir.item', $pengajuan));

        $this->actingAs($bm)
            ->get(route('branch-manager.reports.bast'))
            ->assertOk()
            ->assertSee(route('branch-manager.reports.pdf.bast.item', $bast->id));

        $this->actingAs($bm)
            ->get(route('branch-manager.reports.report-pengajuan'))
            ->assertOk();

        $reportsPage = $this->actingAs($bm)->get(route('branch-manager.reports.index'))->assertOk();
        foreach ([
            'branch-manager.reports.pdf.report-pengajuan',
            'branch-manager.reports.pdf.formulir',
            'branch-manager.reports.pdf.bast',
            'branch-manager.reports.pdf.koreksi',
            'branch-manager.reports.pdf.berkas',
            'branch-manager.reports.pdf.slip-gaji',
        ] as $routeName) {
            $reportsPage->assertSee(route($routeName), false);
        }

        $this->actingAs($bm)
            ->get(route('branch-manager.pengajuan.index'))
            ->assertOk();

        $sidebar = $this->actingAs($bm)->get(route('branch-manager.dashboard'))->assertOk();
        foreach ([
            'branch-manager.reports.report-pengajuan',
            'branch-manager.reports.koreksi',
            'branch-manager.reports.berkas',
            'branch-manager.reports.slip-gaji',
        ] as $routeName) {
            $sidebar->assertSee(route($routeName), false);
        }

        foreach ([
            'branch-manager.reports.pdf.report-pengajuan',
            'branch-manager.reports.pdf.daftar-formulir',
            'branch-manager.reports.pdf.koreksi',
            'branch-manager.reports.pdf.berkas',
            'branch-manager.reports.pdf.slip-gaji',
        ] as $routeName) {
            $sidebar->assertDontSee(route($routeName), false);
        }
    }

    public function test_branch_manager_cannot_update_pengajuan(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($bm)
            ->patch(route('admin.pengajuan.status', $pengajuan), ['status' => 'diproses'])
            ->assertForbidden();
    }

    public function test_unauthenticated_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect();
        $this->get(route('branch-manager.dashboard'))->assertRedirect();
    }

    public function test_admin_cannot_access_branch_manager_pages(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $this->actingAs($admin)->get(route('branch-manager.dashboard'))->assertForbidden();
    }

    public function test_branch_manager_cannot_access_admin_pages(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();

        $this->actingAs($bm)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_branch_manager_bast_pages_load(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $bast = $this->makeBast();

        $this->actingAs($bm)->get(route('branch-manager.bast.index'))->assertOk();
        $this->actingAs($bm)->get(route('branch-manager.bast.show', $bast->id))->assertOk();
    }

    public function test_branch_manager_cannot_write_bast(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();

        $this->actingAs($bm)->get('/branch-manager/bast/buat')->assertNotFound();
        $this->actingAs($bm)->post('/branch-manager/bast')->assertMethodNotAllowed();
    }

    public function test_branch_manager_cannot_update_pengajuan_status(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($bm)
            ->patch('/branch-manager/pengajuan/'.$pengajuan->id.'/status', ['status' => 'diproses'])
            ->assertNotFound();

        $this->assertDatabaseHas('formulir', [
            'id' => $pengajuan->id,
            'status' => 'diajukan',
        ]);
    }

    public function test_branch_manager_cannot_edit_bast(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $bast = BastDokumen::create([
            'nama_nasabah' => 'Nasabah Uji BM',
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Tidak Ada',
        ]);

        $this->actingAs($bm)->get('/branch-manager/bast/'.$bast->id.'/edit')->assertNotFound();
        $this->actingAs($bm)->put('/branch-manager/bast/'.$bast->id)->assertMethodNotAllowed();

        $this->assertDatabaseHas('bast', [
            'nama_nasabah' => 'Nasabah Uji BM',
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Tidak Ada',
        ]);
    }

    public function test_branch_manager_cannot_delete_bast(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();
        $bast = BastDokumen::create([
            'nama_nasabah' => 'Nasabah Hapus BM',
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Tidak Ada',
        ]);

        $this->actingAs($bm)->delete('/branch-manager/bast/'.$bast->id)->assertMethodNotAllowed();

        $this->assertDatabaseHas('bast', ['nama_nasabah' => 'Nasabah Hapus BM']);
    }

    public function test_branch_manager_can_change_password(): void
    {
        $bm = User::where('email', 'bm@bsi.local')->first();

        $this->actingAs($bm)->get(route('password.change'))->assertOk();

        $this->actingAs($bm)
            ->put(route('password.change.update'), [
                'current_password' => 'password',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('passwordbaru123', $bm->fresh()->password));
    }

    public function test_nasabah_pages_load(): void
    {
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();

        $this->actingAs($nasabah)->get(route('nasabah.dashboard'))->assertOk();
        $this->actingAs($nasabah)->get(route('nasabah.pengajuan.index'))->assertOk();
        $this->actingAs($nasabah)->get(route('nasabah.bast.index'))->assertOk();
        $this->actingAs($nasabah)->get(route('nasabah.koreksi.index'))->assertOk();
    }

    public function test_nasabah_bast_index_shows_no_formulir(): void
    {
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();
        $pengajuan = $this->makePengajuan();
        $pengajuan->update(['nama_pemohon' => $nasabah->name]);

        BastDokumen::create([
            'nama_nasabah' => $nasabah->name,
            'pengajuan_id' => $pengajuan->id,
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Ada',
        ]);

        $this->actingAs($nasabah)->get(route('nasabah.bast.index'))
            ->assertOk()
            ->assertSee($pengajuan->no_pengajuan);
    }

    public function test_pagination_out_of_range_redirects_to_first_page(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $bm = User::where('email', 'bm@bsi.local')->first();
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();

        $this->actingAs($admin)->get(route('admin.bast.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($admin)->get(route('admin.users.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($admin)->get(route('admin.laporan-koreksi.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($bm)->get(route('branch-manager.bast.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($bm)->get(route('branch-manager.reports.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($nasabah)->get(route('nasabah.pengajuan.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($nasabah)->get(route('nasabah.bast.index', ['page' => 999]))->assertRedirect();
        $this->actingAs($nasabah)->get(route('nasabah.koreksi.index', ['page' => 999]))->assertRedirect();
    }

    public function test_admin_can_store_linked_bast(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $payload = ['pengajuan_id' => $pengajuan->id, 'nama_nasabah' => $pengajuan->nama_pemohon];
        foreach (BastDokumen::BAST_ITEMS as $item) {
            $key = BastDokumen::getDocKey($item);
            $payload['bast_status'][$key] = 'Tidak Ada';
        }

        $this->actingAs($admin)
            ->post(route('admin.bast.store'), $payload)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bast', [
            'pengajuan_id' => $pengajuan->id,
            'nama_nasabah' => $pengajuan->nama_pemohon,
        ]);
    }

    public function test_admin_can_store_manual_bast_without_form(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $payload = ['nama_nasabah' => 'Nasabah Manual'];
        foreach (BastDokumen::BAST_ITEMS as $item) {
            $key = BastDokumen::getDocKey($item);
            $payload['bast_status'][$key] = 'Ada';
        }

        $this->actingAs($admin)
            ->post(route('admin.bast.store'), $payload)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bast', [
            'nama_nasabah' => 'Nasabah Manual',
            'pengajuan_id' => null,
        ]);
    }

    public function test_admin_can_store_partial_pengajuan_then_edit_and_delete(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.store'), ['nama_pemohon' => 'Nasabah Parsial'])
            ->assertSessionHas('success');

        $pengajuan = PengajuanPembiayaan::where('nama_pemohon', 'Nasabah Parsial')->first();
        $this->assertNotNull($pengajuan);

        $this->actingAs($admin)->get(route('admin.pengajuan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengajuan.edit', $pengajuan))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.pengajuan.update', $pengajuan), ['nama_pemohon' => 'Nasabah Sudah Diubah', 'no_ktp_pemohon' => '1234567890123456'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('formulir', [
            'id' => $pengajuan->id,
            'nama_pemohon' => 'Nasabah Sudah Diubah',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.pengajuan.destroy', $pengajuan))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('formulir', ['id' => $pengajuan->id]);
    }

    public function test_admin_can_delete_formulir_with_related_records(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        // BAST dan laporan koreksi mereferensikan formulir ini; penghapusan
        // formulir harus tetap berhasil agar data selalu bisa dikelola.
        BastDokumen::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_nasabah' => $pengajuan->nama_pemohon,
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Ada',
        ]);

        LaporanKoreksi::create([
            'user_id' => $admin->id,
            'sumber' => 'formulir',
            'formulir_id' => $pengajuan->id,
            'catatan' => 'Uji penghapusan terhubung',
            'status' => 'baru',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.pengajuan.destroy', $pengajuan))
            ->assertRedirect(route('admin.pengajuan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('formulir', ['id' => $pengajuan->id]);
    }

    public function test_admin_stored_formulir_appears_in_data_formulir_table(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.store'), ['nama_pemohon' => 'Sinkron ke Data Formulir'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('formulir', [
            'nama_pemohon' => 'Sinkron ke Data Formulir',
            'status' => 'diajukan',
        ]);

        $this->actingAs($admin)->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSee('Sinkron ke Data Formulir')
            ->assertSee('IntersectionObserver');
    }

    public function test_admin_edit_formulir_uses_same_dropdown_form_as_create(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();
        $pengajuan = $this->makePengajuan();
        $pengajuan->update([
            'user_id' => $nasabah->id,
            'nama_pemohon' => $nasabah->name,
            'no_ktp_pemohon' => $nasabah->nik,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pengajuan.edit', $pengajuan));
        $response->assertOk()
            ->assertSee('name="nama_pemohon"', false)
            ->assertSee('name="user_id"', false)
            ->assertSee('value="PUT"', false)
            ->assertSee($nasabah->name);
    }

    public function test_admin_can_update_formulir_with_full_fields(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $pengajuan = $this->makePengajuan();

        $this->actingAs($admin)
            ->put(route('admin.pengajuan.update', $pengajuan), [
                'nama_pemohon' => 'Update Lengkap',
                'tujuan_pembiayaan' => 'BSI Griya',
                'nilai_pembiayaan' => 'Rp 350.000.000',
                'is_join_income' => '1',
                'notif_whatsapp' => '1',
                'status_hubungan_pihak_terkait' => '1',
                'consent_proses_data_pribadi' => '1',
            ])
            ->assertSessionHas('success');

        $fresh = $pengajuan->fresh();

        $this->assertSame('Update Lengkap', $fresh->nama_pemohon);
        $this->assertSame('BSI Griya', $fresh->tujuan_pembiayaan);
        $this->assertSame(350000000.0, (float) $fresh->nilai_pembiayaan);
        $this->assertTrue($fresh->is_join_income);
        $this->assertTrue($fresh->notif_whatsapp);
        $this->assertTrue($fresh->status_hubungan_pihak_terkait);
        $this->assertTrue($fresh->consent_proses_data_pribadi);
    }

    public function test_formulir_nama_nasabah_renders_linked_account_name(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();
        $nasabah = User::where('email', 'nasabah@bsi.local')->first();

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.store'), ['user_id' => (string) $nasabah->id])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('formulir', ['nama_pemohon' => $nasabah->name]);

        $this->actingAs($admin)->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSee($nasabah->name);
    }

    public function test_admin_can_store_bast_with_name_only_then_delete(): void
    {
        $admin = User::where('email', 'admin@bsi.local')->first();

        $this->actingAs($admin)
            ->post(route('admin.bast.store'), ['nama_nasabah' => 'Nasabah Draft'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bast', [
            'nama_nasabah' => 'Nasabah Draft',
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Tidak Ada',
        ]);

        $bast = BastDokumen::where('nama_nasabah', 'Nasabah Draft')->first();

        $this->actingAs($admin)->get(route('admin.bast.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bast.edit', $bast->id))->assertOk();

        $payload = ['nama_nasabah' => 'Nasabah Draft'];
        foreach (BastDokumen::BAST_ITEMS as $i => $item) {
            $key = BastDokumen::getDocKey($item);
            $payload['bast_status'][$key] = $i < 3 ? 'Ada' : '';
        }

        $this->actingAs($admin)
            ->put(route('admin.bast.update', $bast->id), $payload)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bast', [
            'nama_nasabah' => 'Nasabah Draft',
            'nama_dokumen' => BastDokumen::BAST_ITEMS[0],
            'status' => 'Ada',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.bast.destroy', $bast->id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('bast', ['nama_nasabah' => 'Nasabah Draft']);
    }
}
