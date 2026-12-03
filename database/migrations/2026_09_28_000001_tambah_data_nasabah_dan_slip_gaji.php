<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data master nasabah + slip gaji.
 *
 * 1. Tabel `pengguna` bertambahi data pribadi dan rekening yang dikelola
 *    nasabah sendiri, supaya tidak harus diisi ulang di setiap formulir.
 * 2. Tabel baru `slip_gaji` menyimpan slip gaji yang diunggah nasabah.
 *    File fisiknya tetap memakai tabel `berkas` (disk privat); tabel ini
 *    hanya menyimpan konteks: periode, penghasilan, dan keterangan.
 * 3. `kekurangan_berkas.kategori` ditambah nilai `slip_gaji` supaya Admin
 *    bisa meminta slip gaji sebagai kekurangan berkas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            // Rekening
            $table->string('no_rekening', 50)->nullable()->after('no_hp');
            $table->string('atas_nama_rekening', 255)->nullable()->after('no_rekening');
            $table->string('bank_pemb_cair', 255)->nullable()->after('atas_nama_rekening');

            // Identitas dasar
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('nik');
            $table->string('tempat_lahir', 255)->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');

            // Alamat sesuai KTP
            $table->text('alamat')->nullable()->after('tanggal_lahir');
            $table->string('rt', 5)->nullable()->after('alamat');
            $table->string('rw', 5)->nullable()->after('rt');
            $table->string('kelurahan', 255)->nullable()->after('rw');
            $table->string('kecamatan', 255)->nullable()->after('kelurahan');
            $table->string('kota_kab', 255)->nullable()->after('kecamatan');
            $table->string('provinsi', 255)->nullable()->after('kota_kab');

            // Data pasangan dan pekerjaan
            $table->string('nama_pasangan', 255)->nullable()->after('provinsi');
            $table->string('no_ktp_pasangan', 16)->nullable()->after('nama_pasangan');
            $table->string('pekerjaan', 255)->nullable()->after('no_ktp_pasangan');
            $table->decimal('penghasilan_bulanan', 18, 2)->nullable()->after('pekerjaan');
        });

        Schema::create('slip_gaji', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('pengguna')->cascadeOnDelete();

            // File fisiknya disimpan pada disk privat lewat tabel `berkas`.
            // cascadeOnDelete: slip gaji dihapus, berkas ikut terhapus.
            $table->foreignId('berkas_id')->unique()->constrained('berkas')->cascadeOnDelete();

            // Periode slip gaji, format YYYY-MM (contoh: 2026-08).
            $table->date('periode')->nullable();
            $table->decimal('penghasilan', 18, 2)->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'periode']);
        });

        // Admin bisa meminta slip gaji sebagai kekurangan berkas.
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement(
                'ALTER TABLE `kekurangan_berkas` MODIFY `kategori` '
                ."ENUM('data', 'dokumen', 'foto', 'slip_gaji') NOT NULL DEFAULT 'dokumen'"
            );
        } else {
            // SQLite tidak punya tipe ENUM. Kolomnya dibuat ulang sebagai
            // varchar supaya nilai 'slip_gaji' tetap bisa disimpan.
            Schema::table('kekurangan_berkas', function (Blueprint $table) {
                $table->string('kategori', 20)->nullable()->default('dokumen')->change();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gaji');

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement(
                'ALTER TABLE `kekurangan_berkas` MODIFY `kategori` '
                ."ENUM('data', 'dokumen', 'foto') NOT NULL DEFAULT 'dokumen'"
            );
        }

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn([
                'no_rekening', 'atas_nama_rekening', 'bank_pemb_cair',
                'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
                'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota_kab',
                'provinsi', 'nama_pasangan', 'no_ktp_pasangan', 'pekerjaan',
                'penghasilan_bulanan',
            ]);
        });
    }
};
