<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProdukPembiayaan;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\PengajuanPembiayaan;
use App\Models\PermintaanFormulir;
use App\Models\User;
use App\Services\Admin\DaftarFormulirReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request, DaftarFormulirReport $daftarFormulir): View|RedirectResponse
    {
        $pengajuans = $daftarFormulir
            ->query($request)
            ->with('creator', 'user')
            ->paginate(15)
            ->withQueryString();

        // Cegah tabel kosong saat halaman (page) yang diminta melebihi jumlah
        // halaman tersedia (mis. ?page=2 padahal data tinggal di halaman 1).
        if ($pengajuans->currentPage() > $pengajuans->lastPage()) {
            return redirect()->to($pengajuans->url(1));
        }

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function create(Request $request): View
    {
        $nasabahs = $this->nasabahList();

        // Dibuka dari halaman permintaan: formulir diisi awal dari data
        // nasabah yang mengajukan permintaan tersebut.
        $permintaan = $this->permintaanDariRequest($request);

        // Data profil nasabah menjadi isi awal, lalu ditimpa oleh jawaban
        // angket (bila ada) karena jawaban nasabah lebih spesifik/terbaru.
        $prefill = array_merge(
            $permintaan?->user?->dataUntukFormulir() ?? [],
            $permintaan?->jawabanUntukFormulir() ?? [],
        );

        if ($prefill === []) {
            $prefill = null;
        }

        return view('admin.pengajuan.create', compact('nasabahs', 'permintaan', 'prefill'));
    }

    /**
     * Baca `?permintaan=` dan pastikan permintaan itu masih bisa diproses.
     */
    private function permintaanDariRequest(Request $request): ?PermintaanFormulir
    {
        $id = $request->input('permintaan');

        if (! $id) {
            return null;
        }

        $permintaan = PermintaanFormulir::with('user')->find($id);

        if (! $permintaan) {
            return null;
        }

        $status = $permintaan->statusEnum();

        // Hanya permintaan yang menunggu Administrasi yang boleh dibuatkan
        // formulirnya (permintaan data masih menunggu jawaban nasabah).
        return $status !== null && $status->menungguAdmin() ? $permintaan : null;
    }

    /**
     * Auto-fill formulir oleh Administrasi: cari data nasabah berdasarkan
     * nomor rekening yang diketik. Administrasi memang berhak melihat data
     * nasabah, sehingga pencarian tidak dibatasi ke satu nasabah saja.
     */
    public function cariNasabah(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'no_rekening' => ['required', 'string', 'max:50'],
        ]);

        $normalisasi = fn (?string $nilai): string => mb_strtolower(
            (string) preg_replace('/[^0-9A-Za-z]/', '', (string) $nilai)
        );

        $dicari = $normalisasi($validated['no_rekening']);
        $cocok = User::whereHas('role', fn ($r) => $r->where('nama_role', 'nasabah'))
            ->get()
            ->first(function (User $user) use ($normalisasi, $dicari): bool {
                $rekening = $normalisasi($user->no_rekening);

                return $rekening !== '' && $rekening === $dicari;
            });

        if (! $cocok) {
            return response()->json(['cocok' => false]);
        }

        $data = $cocok->dataUntukFormulir();

        return response()->json([
            'cocok' => true,
            'lengkap' => $data !== [],
            'data' => $data,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge($this->normalizeNumericFields($request->all()));

        $validated = $request->validate($this->formulirRules());

        $pengajuan = DB::transaction(function () use ($validated, $request) {
            $data = $this->trimToNull($validated);
            $data['created_by'] = auth()->id();
            $data['status'] = 'diajukan';
            $data['submitted_at'] = now();
            $data = $this->normalizeBooleans($data, $request);

            // Hubungkan otomatis ke akun nasabah yang NIK-nya cocok bila belum dipilih.
            $data['user_id'] = $this->resolveNasabahLink($data, $request);

            // Isi kolom nama/identitas pemohon dari akun nasabah yang dipilih agar
            // selalu tampil di tabel Data Formulir walau form dikosongkan.
            $data = $this->fillFromLinkedNasabah($data);

            // Generate No. Pengajuan (berdasarkan nomor tertinggi agar aman walau ada data dihapus).
            $year = now()->format('Y');
            $data['no_pengajuan'] = $this->nextNomorPengajuan($year);

            $pengajuan = Pengajuan::create($data);

            // Bila formulir ini dibuat dari sebuah permintaan nasabah,
            // tandai permintaan tersebut selesai dan tautkan formulirnya.
            $this->selesaikanPermintaan($request, $pengajuan, $data['user_id'] ?? null);

            Log::info('SIMPAN_FORMULIR_OK', ['id' => $pengajuan->id, 'no_pengajuan' => $pengajuan->no_pengajuan, 'nama' => $pengajuan->nama_pemohon ?? null, 'user' => auth()->id(), 'waktu' => now()->toDateTimeString(), 'ip' => request()->ip()]);

            return $pengajuan;
        });

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Formulir berhasil disimpan dan masuk ke data master.')
            ->with('saved_id', $pengajuan->id);
    }

    /**
     * Tandai permintaan formulir nasabah sebagai selesai setelah formulirnya
     * berhasil dibuat. Permintaan yang tidak valid diabaikan (tidak membuat
     * penyimpanan formulir gagal).
     */
    private function selesaikanPermintaan(Request $request, Pengajuan $pengajuan, ?int $userId): void
    {
        $permintaanId = $request->input('permintaan_id');

        if (! $permintaanId) {
            return;
        }

        $permintaan = PermintaanFormulir::find($permintaanId);

        if (! $permintaan) {
            return;
        }

        $status = $permintaan->statusEnum();

        if ($status === null || ! $status->menungguAdmin()) {
            return;
        }

        if ($userId !== null && (int) $permintaan->user_id !== $userId) {
            return;
        }

        $permintaan->update([
            'status' => 'selesai',
            'formulir_id' => $pengajuan->id,
            'diproses_oleh' => auth()->id(),
            'processed_at' => now(),
        ]);
    }

    public function show(Pengajuan $pengajuan): View
    {
        $nasabahs = $this->nasabahList();

        return view('admin.pengajuan.show', compact('pengajuan', 'nasabahs'));
    }

    public function edit(Pengajuan $pengajuan): View
    {
        $nasabahs = $this->nasabahList();

        return view('admin.pengajuan.edit', compact('pengajuan', 'nasabahs'));
    }

    private function nasabahList(): Collection
    {
        return User::whereHas('role', fn ($r) => $r->where('nama_role', 'nasabah'))
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'nik', 'no_hp']);
    }

    public function update(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $request->merge($this->normalizeNumericFields($request->all()));

        $validated = $request->validate($this->formulirRules());

        DB::transaction(function () use ($request, $validated, $pengajuan) {
            $data = $this->trimToNull($validated);
            $data = $this->normalizeBooleans($data, $request);
            $data['user_id'] = $this->resolveNasabahLink($data, $request);
            $data = $this->fillFromLinkedNasabah($data);

            $pengajuan->update($data);

            Log::info('SIMPAN_FORMULIR_OK', ['id' => $pengajuan->id, 'no_pengajuan' => $pengajuan->no_pengajuan, 'nama' => $pengajuan->nama_pemohon ?? null, 'user' => auth()->id(), 'waktu' => now()->toDateTimeString(), 'ip' => request()->ip()]);
        });

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Perubahan data formulir berhasil disimpan.')
            ->with('saved_id', $pengajuan->id);
    }

    /**
     * Aturan validasi tunggal yang dipakai oleh store() dan update() agar
     * penyimpanan data baru dan perbaharuan data selalu menangkap field yang
     * sama persis (tidak ada kemungkinan keduanya "melenceng").
     */
    private function formulirRules(): array
    {
        return [
            'tgl_form_permohonan' => 'nullable|date',
            'cabang_pembukuan' => 'nullable|string|max:255',
            'kode_marketing_int' => 'nullable|string|max:255',
            'kode_marketing_ref' => 'nullable|string|max:255',
            'petugas_bank_mengetahui' => 'nullable|string|max:255',
            'no_ktp_pemohon' => 'nullable|string|max:16',
            'nama_pemohon' => 'nullable|string|max:255',
            'user_id' => 'nullable|integer|exists:pengguna,id',
            'jenis_kelamin_pemohon' => 'nullable|in:Laki-laki,Perempuan',
            'status_pernikahan' => 'nullable|in:Lajang,Menikah,Cerai Hidup,Cerai Mati',
            'email_pemohon' => 'nullable|email|max:255',
            'no_hp_pemohon' => 'nullable|string|max:255',
            'alamat_ktp_pemohon' => 'nullable|string',
            'rt_ktp' => 'nullable|string|max:50',
            'rw_ktp' => 'nullable|string|max:50',
            'kelurahan_ktp' => 'nullable|string|max:255',
            'kecamatan_ktp' => 'nullable|string|max:255',
            'kota_kab_ktp' => 'nullable|string|max:255',
            'provinsi_ktp' => 'nullable|string|max:255',
            'no_ktp_pasangan' => 'nullable|string|max:16',
            'nama_pasangan' => 'nullable|string|max:255',
            'email_pasangan' => 'nullable|email|max:255',
            'no_hp_pasangan' => 'nullable|string|max:255',
            'tujuan_pembiayaan' => ['nullable', Rule::in(ProdukPembiayaan::values())],
            'pendidikan_pemohon' => 'nullable|in:S3,S2,S1,D3,D2,D1,SMA,SMP,SD,Tidak Sekolah',
            'pendidikan_pasangan' => 'nullable|in:S3,S2,S1,D3,D2,D1,SMA,SMP,SD,Tidak Sekolah',
            'jumlah_tanggungan' => 'nullable|integer',
            'penghasilan_bulanan_pemohon' => 'nullable|numeric|min:0',
            'is_join_income' => 'nullable|boolean',
            'alamat_domisili_pemohon_mode' => 'nullable|boolean',
            'alamat_domisili_pemohon' => 'nullable|string',
            'alamat_domisili_pemohon_rt' => 'nullable|string|max:50',
            'alamat_domisili_pemohon_rw' => 'nullable|string|max:50',
            'alamat_domisili_pemohon_kel' => 'nullable|string|max:255',
            'alamat_domisili_pemohon_kec' => 'nullable|string|max:255',
            'alamat_domisili_pemohon_kota_kab' => 'nullable|string|max:255',
            'alamat_domisili_pemohon_prov' => 'nullable|string|max:255',
            'status_rumah_tinggal' => 'nullable|in:Milik Sendiri,Milik Keluarga,Rumah Dinas,Kost,Angsuran KPR,Sewa/Kontrak',
            'lama_tinggal_tahun' => 'nullable|integer',
            'rumah_tinggal_dijaminkan' => 'nullable|in:Ya,Tidak',
            'alamat_domisili_pasangan_mode' => 'nullable|in:sama dengan KTP,sama dengan Pemohon,Lainnya',
            'alamat_domisili_pasangan' => 'nullable|string',
            'alamat_domisili_pasangan_rt' => 'nullable|string|max:50',
            'alamat_domisili_pasangan_rw' => 'nullable|string|max:50',
            'alamat_domisili_pasangan_kel' => 'nullable|string|max:255',
            'alamat_domisili_pasangan_kec' => 'nullable|string|max:255',
            'alamat_domisili_pasangan_kota_kab' => 'nullable|string|max:255',
            'alamat_domisili_pasangan_prov' => 'nullable|string|max:255',
            'nama_keluarga_darurat' => 'nullable|string|max:255',
            'hubungan_dgn_nasabah' => 'nullable|in:Orang Tua,Saudara Orang Tua,Kakak / Adik,Sepupu,Anak',
            'no_hp_keluarga_darurat' => 'nullable|string|max:255',
            'email_keluarga_darurat' => 'nullable|email|max:255',
            'alamat_keluarga_darurat' => 'nullable|string',
            'alamat_keluarga_darurat_rt' => 'nullable|string|max:50',
            'alamat_keluarga_darurat_rw' => 'nullable|string|max:50',
            'alamat_keluarga_darurat_kel' => 'nullable|string|max:255',
            'alamat_keluarga_darurat_kec' => 'nullable|string|max:255',
            'alamat_keluarga_darurat_kota_kab' => 'nullable|string|max:255',
            'alamat_keluarga_darurat_prov' => 'nullable|string|max:255',
            'nilai_pembiayaan' => 'nullable|numeric|min:0',
            'jangka_waktu_bulan' => 'nullable|integer',
            'join_income' => 'nullable|in:Ya,Tidak',
            'objek_pembiayaan' => 'nullable|in:Rumah,Apartement,Ruko,Rukan',
            'nama_proyek_developer' => 'nullable|string|max:255',
            'alamat_agunan' => 'nullable|string',
            'alamat_agunan_rt' => 'nullable|string|max:50',
            'alamat_agunan_rw' => 'nullable|string|max:50',
            'alamat_agunan_kel' => 'nullable|string|max:255',
            'alamat_agunan_kec' => 'nullable|string|max:255',
            'alamat_agunan_kota_kab' => 'nullable|string|max:255',
            'alamat_agunan_prov' => 'nullable|string|max:255',
            'no_hp_dev_pemasok' => 'nullable|string|max:255',
            'kondisi_sertifikat' => 'nullable|in:Dikuasai Penjual,Diagunkan di bank lain',
            'hub_pemilik_sertifikat_dgn_nasabah' => 'nullable|in:Milik Sendiri,Pasangan,Orangtua,Mertua',
            'npwp_developer' => 'nullable|string|max:255',
            'alamat_penagihan' => 'nullable|in:Rumah,Kantor,Agunan',
            'notif_whatsapp' => 'nullable|boolean',
            'notif_sms' => 'nullable|boolean',
            'notif_email' => 'nullable|boolean',
            'alamat_korespondensi' => 'nullable|in:Kantor,Tempat Tinggal/Domisili,Sesuai KTP,Agunan',
            'jenis_pekerjaan_pemohon' => 'nullable|in:ASN - PNS/CPNS,ASN - PPPK,ASN - Non PNS,Peg. BUMN/BUMD,Peg. Lembaga Negara,Peg. Swasta,Tenaga Kesehatan,Tenaga Pendidik,Dokter,Bidan,Peg. BSI,Peg. Yayasan,TNI/Polri,Wiraswasta,Notaris,Akuntan',
            'nama_perusahaan_pemohon' => 'nullable|string|max:255',
            'perusahaan_induk_pemohon' => 'nullable|string|max:255',
            'sektor_ekonomi_industri_pemohon' => 'nullable|string|max:255',
            'usia_pensiun_pemohon' => 'nullable|integer',
            'status_pekerjaan_pemohon' => 'nullable|string|max:255',
            'jabatan_pemohon' => 'nullable|string|max:255',
            'level_jabatan_pemohon' => 'nullable|string|max:255',
            'bidang_usaha_pemohon' => 'nullable|string|max:255',
            'alamat_perusahaan_pemohon' => 'nullable|string',
            'alamat_perusahaan_kel_pemohon' => 'nullable|string|max:255',
            'alamat_perusahaan_kec_pemohon' => 'nullable|string|max:255',
            'alamat_perusahaan_kota_kab_pemohon' => 'nullable|string|max:255',
            'alamat_perusahaan_prov_pemohon' => 'nullable|string|max:255',
            'no_telp_perusahaan_pemohon' => 'nullable|string|max:255',
            'email_perusahaan_pemohon' => 'nullable|email|max:255',
            'nama_atasan_langsung_pemohon' => 'nullable|string|max:255',
            'no_hp_atasan_langsung_pemohon' => 'nullable|string|max:255',
            'tgl_mulai_bekerja_pemohon' => 'nullable|date',
            'tahun_berdiri_perusahaan_pemohon' => 'nullable|integer',
            'jumlah_pegawai_pemohon' => 'nullable|integer',
            'penghasilan_per_bulan_pemohon' => 'nullable|numeric|min:0',
            'penghasilan_lainnya_pemohon' => 'nullable|numeric|min:0',
            'pengalaman_kerja_tempat_lain_pemohon' => 'nullable|string',
            'jenis_pekerjaan_pasangan' => 'nullable|in:ASN - PNS/CPNS,ASN - PPPK,ASN - Non PNS,Peg. BUMN/BUMD,Peg. Lembaga Negara,Peg. Swasta,Tenaga Kesehatan,Tenaga Pendidik,Dokter,Bidan,Peg. BSI,Peg. Yayasan,TNI/Polri,Wiraswasta,Notaris,Akuntan',
            'nama_perusahaan_pasangan' => 'nullable|string|max:255',
            'perusahaan_induk_pasangan' => 'nullable|string|max:255',
            'sektor_ekonomi_industri_pasangan' => 'nullable|string|max:255',
            'usia_pensiun_pasangan' => 'nullable|integer',
            'status_pekerjaan_pasangan' => 'nullable|string|max:255',
            'jabatan_pasangan' => 'nullable|string|max:255',
            'level_jabatan_pasangan' => 'nullable|string|max:255',
            'bidang_usaha_pasangan' => 'nullable|string|max:255',
            'alamat_perusahaan_pasangan' => 'nullable|string',
            'alamat_perusahaan_kel_pasangan' => 'nullable|string|max:255',
            'alamat_perusahaan_kec_pasangan' => 'nullable|string|max:255',
            'alamat_perusahaan_kota_kab_pasangan' => 'nullable|string|max:255',
            'alamat_perusahaan_prov_pasangan' => 'nullable|string|max:255',
            'no_telp_perusahaan_pasangan' => 'nullable|string|max:255',
            'email_perusahaan_pasangan' => 'nullable|email|max:255',
            'nama_atasan_langsung_pasangan' => 'nullable|string|max:255',
            'no_hp_atasan_langsung_pasangan' => 'nullable|string|max:255',
            'tgl_mulai_bekerja_pasangan' => 'nullable|date',
            'tahun_berdiri_perusahaan_pasangan' => 'nullable|integer',
            'jumlah_pegawai_pasangan' => 'nullable|integer',
            'penghasilan_per_bulan_pasangan' => 'nullable|numeric|min:0',
            'penghasilan_lainnya_pasangan' => 'nullable|numeric|min:0',
            'pengalaman_kerja_tempat_lain_pasangan' => 'nullable|string',
            'status_hubungan_pihak_terkait' => 'nullable|boolean',
            'nama_pihak_terkait_bsi' => 'nullable|string|max:255',
            'jabatan_pihak_terkait_bsi' => 'nullable|string|max:255',
            'hubungan_keluarga_pihak_terkait' => 'nullable|string|max:255',
            'consent_poin_1_akses_layanan' => 'nullable|in:Setuju,Tidak setuju',
            'consent_poin_2_info_rutin' => 'nullable|in:Setuju,Tidak setuju',
            'consent_poin_3_personalisasi' => 'nullable|in:Setuju,Tidak setuju',
            'consent_poin_4_bagikan_pihak_ketiga' => 'nullable|in:Setuju,Tidak setuju',
            'consent_poin_5_data_biometrik' => 'nullable|in:Setuju,Tidak setuju',
            'consent_proses_data_pribadi' => 'nullable|boolean',
        ];
    }

    private function normalizeBooleans(array $data, Request $request): array
    {
        $data['alamat_domisili_pemohon_mode'] = $request->boolean('alamat_domisili_pemohon_mode');
        $data['status_hubungan_pihak_terkait'] = $request->input('status_hubungan_pihak_terkait') === '1';
        $data['is_join_income'] = $request->input('is_join_income') === '1';
        $data['notif_whatsapp'] = $request->boolean('notif_whatsapp');
        $data['notif_sms'] = $request->boolean('notif_sms');
        $data['notif_email'] = $request->boolean('notif_email');
        $data['consent_proses_data_pribadi'] = $request->boolean('consent_proses_data_pribadi');

        return $data;
    }

    /**
     * Ubah string kosong / isi spasi menjadi null agar formulir yang dikosongkan
     * (kosong/parsial) tetap tersimpan rapi dan tidak menyimpan string kosong.
     */
    private function trimToNull(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $trimmed = trim($value);
                $data[$key] = $trimmed === '' ? null : $trimmed;
            }
        }

        return $data;
    }

    /**
     * Isi kolom identitas tunggal dari akun nasabah yang dipilih pada dropdown
     * bila kolomnya kosong agar kolom Nama Nasabah di Data Formulir selalu tampil.
     */
    private function fillFromLinkedNasabah(array $data): array
    {
        $userId = $data['user_id'] ?? null;

        if (! $userId) {
            return $data;
        }

        $user = User::find((int) $userId);

        if (! $user) {
            return $data;
        }

        if (empty(trim((string) ($data['nama_pemohon'] ?? '')))) {
            $data['nama_pemohon'] = $user->name;
        }
        if (empty(trim((string) ($data['no_ktp_pemohon'] ?? '')))) {
            $data['no_ktp_pemohon'] = $user->nik;
        }
        if (empty(trim((string) ($data['email_pemohon'] ?? '')))) {
            $data['email_pemohon'] = $user->email;
        }
        if (empty(trim((string) ($data['no_hp_pemohon'] ?? '')))) {
            $data['no_hp_pemohon'] = $user->no_hp;
        }

        return $data;
    }

    /**
     * Normalisasi kolom numerik sebelum validasi agar format angka Indonesia
     * ("350.000.000", "Rp 350.000.000", "1.234.567,89") tidak memicu error
     * validation.numeric / validation.integer.
     */
    private function normalizeNumericFields(array $input): array
    {
        $bulat = [
            'jumlah_tanggungan', 'lama_tinggal_tahun',
            'jangka_waktu_bulan', 'usia_pensiun_pemohon', 'tahun_berdiri_perusahaan_pemohon', 'jumlah_pegawai_pemohon',
            'usia_pensiun_pasangan', 'tahun_berdiri_perusahaan_pasangan', 'jumlah_pegawai_pasangan',
        ];

        $desimal = [
            'penghasilan_bulanan_pemohon', 'nilai_pembiayaan',
            'penghasilan_per_bulan_pemohon', 'penghasilan_lainnya_pemohon',
            'penghasilan_per_bulan_pasangan', 'penghasilan_lainnya_pasangan',
        ];

        foreach ($bulat as $field) {
            $input[$field] = $this->parseBilangan($input[$field] ?? null, false);
        }

        foreach ($desimal as $field) {
            $input[$field] = $this->parseBilangan($input[$field] ?? null, true);
        }

        return $input;
    }

    private function parseBilangan(mixed $value, bool $desimal): ?string
    {
        if ($value === null) {
            return null;
        }

        $s = trim((string) $value);
        if ($s === '') {
            return null;
        }

        $s = str_replace(['Rp', 'Rp.', 'rp', 'IDR', ' '], '', $s);

        $negatif = str_starts_with($s, '-');
        $s = ltrim($s, '-');

        // Format Indonesia: 1.234.567,89 (titik ribuan, koma desimal)
        if (preg_match('/^\d{1,3}(\.\d{3})*(,\d+)?$/', $s)) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
            $num = (float) $s;
        } elseif (preg_match('/^\d{1,3}(,\d{3})*(\.\d+)?$/', $s)) {
            // Format internasional: 1,234,567.89
            $s = str_replace(',', '', $s);
            $num = (float) $s;
        } elseif (is_numeric($s)) {
            $num = (float) $s;
        } else {
            // Tidak bisa diparse → kosongkan agar tidak memblokir penyimpanan.
            return null;
        }

        $num = $negatif ? -$num : $num;

        return $desimal ? (string) $num : (string) (int) round($num);
    }

    private function nextNomorPengajuan(string $year): string
    {
        $prefix = 'BSI-'.$year.'-';

        // Ambil nomor urut tertinggi di antara seluruh data (bukan hanya baris
        // terakhir) agar aman walau ada data dihapus atau format lama bercampur.
        $nomor = PengajuanPembiayaan::query()
            ->where('no_pengajuan', 'like', $prefix.'%')
            ->pluck('no_pengajuan')
            ->map(function (string $no) use ($prefix): int {
                $suffix = (string) substr($no, strlen($prefix));

                return ctype_digit($suffix) ? (int) $suffix : 0;
            });

        $next = $nomor->isNotEmpty() ? $nomor->max() + 1 : 1;

        return $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    private function resolveNasabahLink(array $data, Request $request): ?int
    {
        $userId = $data['user_id'] ?? null;

        if ($userId) {
            return (int) $userId;
        }

        $nik = $data['no_ktp_pemohon'] ?? $request->input('no_ktp_pemohon');

        if (! $nik) {
            return null;
        }

        $match = User::where('nik', $nik)
            ->whereHas('role', fn ($r) => $r->where('nama_role', 'nasabah'))
            ->first();

        return $match?->id;
    }

    public function updateStatus(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:diajukan,verifikasi_data,verifikasi_dokumen,diproses,disetujui,ditolak',
        ]);

        $pengajuan->update([
            'status' => $request->status,
            'submitted_at' => $pengajuan->submitted_at ?? now(),
        ]);

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan): RedirectResponse
    {
        $pengajuan->delete();

        return redirect()->route('admin.pengajuan.index')->with('success', 'Pengajuan berhasil dihapus.');
    }
}
