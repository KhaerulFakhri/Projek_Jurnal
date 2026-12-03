<?php

use App\Http\Controllers\Admin\BastController as AdminBastController;
use App\Http\Controllers\Admin\BerkasNasabahController as AdminBerkasNasabahController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KekuranganBerkasController as AdminKekuranganBerkasController;
use App\Http\Controllers\Admin\LaporanKoreksiController as AdminLaporanKoreksiController;
use App\Http\Controllers\Admin\NasabahController as AdminNasabahController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PermintaanFormulirController as AdminPermintaanFormulirController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SlipGajiController as AdminSlipGajiController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\BranchManager\BastController as BranchManagerBastController;
use App\Http\Controllers\BranchManager\DashboardController as BranchManagerDashboardController;
use App\Http\Controllers\BranchManager\PengajuanController as BranchManagerPengajuanController;
use App\Http\Controllers\BranchManager\ReportController as BranchManagerReportController;
use App\Http\Controllers\FotoProfilController;
use App\Http\Controllers\Nasabah\BastController as NasabahBastController;
use App\Http\Controllers\Nasabah\BerkasController as NasabahBerkasController;
use App\Http\Controllers\Nasabah\DashboardController as NasabahDashboardController;
use App\Http\Controllers\Nasabah\FormulirController as NasabahFormulirController;
use App\Http\Controllers\Nasabah\KoreksiController as NasabahKoreksiController;
use App\Http\Controllers\Nasabah\PengajuanController as NasabahPengajuanController;
use App\Http\Controllers\Nasabah\PermintaanFormulirController as NasabahPermintaanFormulirController;
use App\Http\Controllers\Nasabah\ProfileController as NasabahProfileController;
use App\Http\Controllers\Nasabah\SlipGajiController as NasabahSlipGajiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $dashboardRoute = Auth::user()->roleName()?->dashboardRoute();

        return redirect()->route($dashboardRoute ?? 'login');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    Route::put('/password/change', [PasswordController::class, 'update'])->name('password.change.update');

    // Foto profil tersimpan pada disk privat, jadi disajikan lewat route ini.
    Route::get('/foto-profil/{user}', FotoProfilController::class)->name('foto.profil');

    // Profil akun untuk peran non-nasabah (nasabah punya halaman sendiri).
    Route::middleware('role:administrasi,branch_manager')->group(function () {
        Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:administrasi')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/buat', [AdminPengajuanController::class, 'create'])->name('pengajuan.create');
        // Cari data nasabah berdasarkan nomor rekening untuk mengisi formulir otomatis.
        Route::get('/pengajuan/cari-nasabah', [AdminPengajuanController::class, 'cariNasabah'])->name('pengajuan.cariNasabah');
        Route::get('/pengajuan/pdf', [AdminReportController::class, 'pdfDaftarFormulir'])->name('pengajuan.pdf.daftar');
        Route::get('/pengajuan/{pengajuan}/pdf', [AdminReportController::class, 'pdfFormulirItem'])->name('pengajuan.pdf');
        Route::post('/pengajuan', [AdminPengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::get('/pengajuan/{pengajuan}/edit', [AdminPengajuanController::class, 'edit'])->name('pengajuan.edit');
        Route::put('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'update'])->name('pengajuan.update');
        Route::delete('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'destroy'])->name('pengajuan.destroy');
        Route::patch('/pengajuan/{pengajuan}/status', [AdminPengajuanController::class, 'updateStatus'])->name('pengajuan.status');

        Route::get('/bast', [AdminBastController::class, 'index'])->name('bast.index');
        Route::get('/bast/pdf', [AdminBastController::class, 'exportPdf'])->name('bast.pdf');
        Route::get('/bast/buat', [AdminBastController::class, 'create'])->name('bast.create');
        Route::post('/bast', [AdminBastController::class, 'store'])->name('bast.store');
        Route::get('/bast/{id}/edit', [AdminBastController::class, 'edit'])->name('bast.edit');
        Route::put('/bast/{id}', [AdminBastController::class, 'update'])->name('bast.update');
        Route::delete('/bast/{id}', [AdminBastController::class, 'destroy'])->name('bast.destroy');
        Route::patch('/bast/{bast}/verifikasi', [AdminBastController::class, 'verify'])->name('bast.verify');
        Route::post('/bast/{bast}/minta-lengkapi', [AdminBastController::class, 'mintaLengkapi'])->name('bast.minta-lengkapi');

        // Seluruh berkas yang diunggah Nasabah (pengganti menu kekurangan).
        Route::get('/berkas-nasabah', [AdminBerkasNasabahController::class, 'index'])->name('berkas-nasabah.index');
        Route::get('/berkas-nasabah/pdf', [AdminBerkasNasabahController::class, 'exportPdf'])->name('berkas-nasabah.pdf');
        Route::get('/berkas-nasabah/{nasabah}', [AdminBerkasNasabahController::class, 'show'])->name('berkas-nasabah.show');

        // Kelola permintaan kelengkapan berkas Nasabah.
        Route::get('/kekurangan', [AdminKekuranganBerkasController::class, 'index'])->name('kekurangan.index');
        Route::get('/kekurangan/buat', [AdminKekuranganBerkasController::class, 'create'])->name('kekurangan.create');
        Route::post('/kekurangan', [AdminKekuranganBerkasController::class, 'store'])->name('kekurangan.store');
        Route::get('/kekurangan/{kekurangan}', [AdminKekuranganBerkasController::class, 'show'])->name('kekurangan.show');
        Route::patch('/kekurangan/{kekurangan}/verifikasi', [AdminKekuranganBerkasController::class, 'verifikasi'])->name('kekurangan.verifikasi');
        Route::delete('/kekurangan/{kekurangan}', [AdminKekuranganBerkasController::class, 'destroy'])->name('kekurangan.destroy');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

        // Data pribadi nasabah, diambil langsung dari akun nasabah.
        Route::get('/nasabah', [AdminNasabahController::class, 'index'])->name('nasabah.index');
        Route::get('/nasabah/{user}', [AdminNasabahController::class, 'show'])->name('nasabah.show');
        Route::get('/nasabah/{user}/edit', [AdminNasabahController::class, 'edit'])->name('nasabah.edit');
        Route::put('/nasabah/{user}', [AdminNasabahController::class, 'update'])->name('nasabah.update');

        // Permintaan formulir pembiayaan dari nasabah.
        Route::get('/permintaan-formulir', [AdminPermintaanFormulirController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan-formulir/{permintaan}', [AdminPermintaanFormulirController::class, 'show'])->name('permintaan.show');
        Route::delete('/permintaan-formulir/{permintaan}', [AdminPermintaanFormulirController::class, 'destroy'])->name('permintaan.destroy');
        Route::patch('/permintaan-formulir/{permintaan}/minta-data', [AdminPermintaanFormulirController::class, 'mintaData'])->name('permintaan.mintaData');
        Route::patch('/permintaan-formulir/{permintaan}/tolak', [AdminPermintaanFormulirController::class, 'tolak'])->name('permintaan.tolak');

        Route::get('/laporan-koreksi', [AdminLaporanKoreksiController::class, 'index'])->name('laporan-koreksi.index');
        Route::get('/laporan-koreksi/pdf', [AdminLaporanKoreksiController::class, 'exportPdf'])->name('laporan-koreksi.pdf');
        Route::get('/laporan-koreksi/{id}', [AdminLaporanKoreksiController::class, 'show'])->name('laporan-koreksi.show');
        Route::patch('/laporan-koreksi/{id}/status', [AdminLaporanKoreksiController::class, 'updateStatus'])->name('laporan-koreksi.status');

        // Report & tracking status pengajuan (On Progress / Selesai)
        Route::get('/report', [AdminReportController::class, 'index'])->name('report.index');
        Route::get('/report/pdf', [AdminReportController::class, 'exportPdf'])->name('report.pdf');
        Route::get('/report/export', [AdminReportController::class, 'export'])->name('report.export');

        // Slip gaji yang diunggah para Nasabah (halaman pantau).
        Route::get('/slip-gaji', [AdminSlipGajiController::class, 'index'])->name('slip-gaji.index');
        Route::get('/slip-gaji/pdf', [AdminSlipGajiController::class, 'exportPdf'])->name('slip-gaji.pdf');
        Route::get('/slip-gaji/{slipGaji}', [AdminSlipGajiController::class, 'show'])->name('slip-gaji.show');
    });

    Route::prefix('nasabah')->name('nasabah.')->middleware('role:nasabah')->group(function () {
        Route::get('/dashboard', [NasabahDashboardController::class, 'index'])->name('dashboard');

        // Nasabah hanya dapat MELIHAT formulir yang telah diinput Administrasi.
        // Bila ada data salah/kurang, Nasabah menyampaikannya lewat menu Koreksi.
        Route::get('/pengajuan', [NasabahPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [NasabahPengajuanController::class, 'show'])->name('pengajuan.show');

        // Formulir saya: daftar formulir + pratinjau/unduh PDF.
        Route::get('/formulir', [NasabahFormulirController::class, 'index'])->name('formulir.index');
        Route::get('/formulir/{pengajuan}/pdf', [NasabahFormulirController::class, 'pdf'])->name('formulir.pdf');

        // Permintaan pembuatan formulir ke Administrasi.
        Route::get('/permintaan-formulir', [NasabahPermintaanFormulirController::class, 'index'])->name('permintaan.index');
        Route::post('/permintaan-formulir', [NasabahPermintaanFormulirController::class, 'store'])->name('permintaan.store');
        Route::post('/permintaan-formulir/{permintaan}/jawab', [NasabahPermintaanFormulirController::class, 'jawab'])->name('permintaan.jawab');
        Route::post('/permintaan-formulir/{permintaan}/batal', [NasabahPermintaanFormulirController::class, 'batal'])->name('permintaan.batal');

        Route::get('/bast', [NasabahBastController::class, 'index'])->name('bast.index');
        Route::get('/bast/{id}', [NasabahBastController::class, 'show'])->name('bast.show');
        Route::post('/bast/{bast}/upload', [NasabahBastController::class, 'upload'])->name('bast.upload');

        // Permintaan kelengkapan berkas dari Administrasi.
        // (Sisi Nasabah dihapus — unggahan dijawab lewat halaman BAST/Berkas.)
        Route::get('/koreksi', [NasabahKoreksiController::class, 'index'])->name('koreksi.index');
        Route::post('/koreksi', [NasabahKoreksiController::class, 'store'])->name('koreksi.store');

        Route::get('/profil', [NasabahProfileController::class, 'show'])->name('profile.show');
        Route::put('/profil', [NasabahProfileController::class, 'update'])->name('profile.update');

        // Pencarian data pribadi berdasarkan nomor rekening (auto-fill
        // formulir). Hanya mengembalikan data milik nasabah yang sedang login.
        Route::get('/profil/rekening', [NasabahProfileController::class, 'cariRekening'])
            ->name('profile.cariRekening');

        // Slip gaji yang diunggah nasabah sendiri (dokumen atau foto).
        Route::get('/slip-gaji', [NasabahSlipGajiController::class, 'index'])->name('slip-gaji.index');
        Route::post('/slip-gaji', [NasabahSlipGajiController::class, 'store'])->name('slip-gaji.store');
        Route::delete('/slip-gaji/{slipGaji}', [NasabahSlipGajiController::class, 'destroy'])->name('slip-gaji.destroy');

        // Berkas pribadi Nasabah (KK, KTP, slip gaji, dll) yang diunggah mandiri.
        Route::get('/berkas', [NasabahBerkasController::class, 'index'])->name('berkas.index');
        Route::post('/berkas', [NasabahBerkasController::class, 'store'])->name('berkas.store');
        Route::delete('/berkas/{berkas}', [NasabahBerkasController::class, 'destroy'])->name('berkas.destroy');
    });

    Route::prefix('branch-manager')->name('branch-manager.')->middleware('role:branch_manager')->group(function () {
        Route::get('/dashboard', [BranchManagerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengajuan', [BranchManagerPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [BranchManagerPengajuanController::class, 'show'])->name('pengajuan.show');

        Route::get('/bast', [BranchManagerBastController::class, 'index'])->name('bast.index');
        Route::get('/bast/{id}', [BranchManagerBastController::class, 'show'])->name('bast.show');

        Route::get('/laporan', [BranchManagerReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/bast', [BranchManagerReportController::class, 'bastIndex'])->name('reports.bast');
        Route::get('/laporan/koreksi', [BranchManagerReportController::class, 'koreksiIndex'])->name('reports.koreksi');
        Route::get('/laporan/berkas', [BranchManagerReportController::class, 'berkasIndex'])->name('reports.berkas');
        Route::get('/laporan/slip-gaji', [BranchManagerReportController::class, 'slipGajiIndex'])->name('reports.slip-gaji');
        Route::get('/laporan/report-pengajuan', [BranchManagerReportController::class, 'reportPengajuanIndex'])->name('reports.report-pengajuan');
        Route::get('/laporan/cetak-pdf-report-pengajuan', [BranchManagerReportController::class, 'cetakPdfStatusPengajuan'])->name('reports.pdf.report-pengajuan');
        Route::get('/laporan/cetak-pdf-formulir', [BranchManagerReportController::class, 'cetakPdfFormulir'])->name('reports.pdf.formulir');
        Route::get('/laporan/cetak-pdf-daftar-formulir', [BranchManagerReportController::class, 'cetakPdfDaftarFormulir'])->name('reports.pdf.daftar-formulir');
        Route::get('/laporan/cetak-pdf-formulir/{pengajuan}', [BranchManagerReportController::class, 'cetakPdfFormulirItem'])->name('reports.pdf.formulir.item');
        Route::get('/laporan/cetak-pdf-bast', [BranchManagerReportController::class, 'cetakPdfBast'])->name('reports.pdf.bast');
        Route::get('/laporan/cetak-pdf-koreksi', [BranchManagerReportController::class, 'cetakPdfKoreksi'])->name('reports.pdf.koreksi');
        Route::get('/laporan/cetak-pdf-berkas', [BranchManagerReportController::class, 'cetakPdfBerkas'])->name('reports.pdf.berkas');
        Route::get('/laporan/cetak-pdf-slip-gaji', [BranchManagerReportController::class, 'cetakPdfSlipGaji'])->name('reports.pdf.slip-gaji');
        Route::get('/laporan/cetak-pdf-bast/{id}', [BranchManagerReportController::class, 'cetakPdfBastItem'])->name('reports.pdf.bast.item');
    });

    // Unduh berkas Nasabah (dokumen/foto). Berkas disimpan di disk privat,
    // sehingga seluruh peran harus melewati route bersandi ini.
    Route::get('/berkas/{berkas}', BerkasController::class)->name('berkas.download');
    // Pratinjau inline (foto) untuk tampil di popup.
    Route::get('/berkas-preview/{berkas}', [BerkasController::class, 'preview'])->name('berkas.preview');

});
