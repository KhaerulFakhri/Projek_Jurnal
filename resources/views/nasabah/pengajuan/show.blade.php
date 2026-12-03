@extends('layouts.app')

@push('styles')
    @vite('resources/css/form-paper.css')
@endpush

@section('title', $pengajuan->no_pengajuan . ' - ' . __('pengajuan.showTitle'))


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.applications'), 'url' => route('nasabah.pengajuan.index')],
        ['label' => $pengajuan->no_pengajuan],
    ];
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
    $st = $statusList[$pengajuan->status] ?? ['label' => ucfirst($pengajuan->status), 'class' => 'badge-secondary'];

    $radioOptions = [
        'tujuan_pembiayaan' => ['BSI Griya'],
        'jenis_kelamin_pemohon' => ['Laki-laki', 'Perempuan'],
        'status_pernikahan' => ['Lajang', 'Menikah', 'Cerai Hidup', 'Cerai Mati'],
        'objek_pembiayaan' => ['Rumah', 'Apartement', 'Ruko', 'Rukan'],
        'is_join_income' => ['1' => 'Ya', '0' => 'Tidak'],
        'kondisi_sertifikat' => ['Dikuasai Penjual', 'Diagunkan di bank lain'],
        'hub_pemilik_sertifikat_dgn_nasabah' => ['Milik Sendiri', 'Pasangan', 'Orangtua', 'Mertua'],
        'status_rumah_tinggal' => ['Milik Sendiri', 'Milik Keluarga', 'Rumah Dinas', 'Kost', 'Angsuran KPR', 'Sewa/Kontrak'],
        'rumah_tinggal_dijaminkan' => ['Ya', 'Tidak'],
        'hubungan_dgn_nasabah' => ['Orang Tua', 'Saudara Orang Tua', 'Kakak / Adik', 'Sepupu', 'Anak'],
        'alamat_penagihan' => ['Rumah', 'Kantor', 'Agunan'],
        'status_hubungan_pihak_terkait' => ['0' => 'Saya tidak memiliki hubungan dengan pihak terkait bank', '1' => 'Saya memiliki hubungan dengan pihak terkait bank'],
    ];

    $pekerjaanRows = [
        'jenis_pekerjaan' => [
            'label' => 'Jenis Pekerjaan',
            'type' => 'radio',
            'options' => ['ASN - PNS/CPNS', 'ASN - PPPK', 'ASN - Non PNS', 'Peg. BUMN/BUMD', 'Peg. Lembaga Negara', 'Peg. Swasta', 'Tenaga Kesehatan', 'Tenaga Pendidik', 'Dokter', 'Bidan', 'Peg. BSI', 'Peg. Yayasan', 'TNI/Polri', 'Wiraswasta', 'Notaris', 'Akuntan'],
        ],
        'nama_perusahaan' => ['label' => 'Nama Perusahaan', 'type' => 'text'],
        'perusahaan_induk' => ['label' => 'Perusahaan Induk', 'type' => 'text'],
        'sektor_ekonomi_industri' => ['label' => 'Sektor Ekonomi', 'type' => 'text'],
        'usia_pensiun' => ['label' => 'Usia Pensiun', 'type' => 'text'],
        'status_pekerjaan' => ['label' => 'Status Pekerjaan', 'type' => 'text'],
        'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
        'level_jabatan' => ['label' => 'Level Jabatan', 'type' => 'text'],
        'bidang_usaha' => ['label' => 'Bidang Usaha', 'type' => 'text'],
        'alamat_perusahaan' => ['label' => 'Alamat Perusahaan', 'type' => 'textarea'],
        'no_telp_perusahaan' => ['label' => 'No. Telp Perusahaan', 'type' => 'text'],
        'email_perusahaan' => ['label' => 'Email Perusahaan', 'type' => 'text'],
        'nama_atasan_langsung' => ['label' => 'Nama Atasan Langsung', 'type' => 'text'],
        'no_hp_atasan_langsung' => ['label' => 'No. HP Atasan', 'type' => 'text'],
        'tgl_mulai_bekerja' => ['label' => 'Tgl Mulai Bekerja', 'type' => 'date'],
        'jumlah_pegawai' => ['label' => 'Jumlah Pegawai', 'type' => 'text'],
        'tahun_berdiri_perusahaan' => ['label' => 'Tahun Berdiri', 'type' => 'text'],
        'penghasilan_per_bulan' => ['label' => 'Penghasilan/Bulan', 'type' => 'money'],
        'penghasilan_lainnya' => ['label' => 'Penghasilan Lainnya', 'type' => 'money'],
        'pengalaman_kerja_tempat_lain' => ['label' => 'Pengalaman Kerja Tempat Lain', 'type' => 'text'],
    ];
@endphp

@section('content')


<div class="space-y-6">

    {{-- Status Bar (no-print) --}}
    <div class="no-print card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-lg shadow-bsi-green-700/30">
                    <i class="bi bi-file-earmark-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ $pengajuan->no_pengajuan }}</h2>
                    <p class="text-sm text-text-muted">{{ $pengajuan->nama_pemohon ?? '-' }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                <a href="{{ route('nasabah.formulir.pdf', $pengajuan) }}" target="_blank" class="btn-outline btn-sm"><i class="bi bi-file-earmark-arrow-down"></i> {{ __('formulirSaya.preview') }}</a>
                <a href="{{ route('nasabah.formulir.pdf', ['pengajuan' => $pengajuan, 'download' => 1]) }}" class="btn-primary btn-sm"><i class="bi bi-download"></i> {{ __('common.download') }}</a>
                <button type="button" onclick="window.print()" class="btn-outline btn-sm"><i class="bi bi-printer"></i> {{ __('common.print') }}</button>
                <button type="button" onclick="bsiOpenKoreksi('koreksi-modal-formulir-{{ $pengajuan->id }}-x')" class="btn-warning btn-sm">
                    <i class="bi bi-megaphone"></i> {{ __('koreksi.reportBtn') }}
                </button>
                <a href="{{ route('nasabah.pengajuan.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('pengajuan.back') }}</a>
            </div>
        </div>
        <div class="px-6 py-5">
            <div class="grid gap-3 text-sm sm:grid-cols-3">
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('table.noFormulir') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums">{{ $pengajuan->no_pengajuan }}</dd>
                </div>
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('table.nilai') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums">Rp {{ number_format((float) ($pengajuan->nilai_pembiayaan ?? 0), 0, ',', '.') }}</dd>
                </div>
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('pengajuan.tanggalFormulir') }}</dt>
                    <dd class="mt-1 text-lg font-bold">{{ $pengajuan->tgl_form_permohonan?->format('d M Y') ?? '-' }}</dd>
                </div>
            </div>
            @if($pengajuan->user)
                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 rounded-xl border border-border-subtle bg-surface-weak px-3.5 py-2.5 text-xs sm:text-sm">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-text-primary"><i class="bi bi-person-badge text-bsi-green-700"></i>{{ __('pengajuan.linkedAccount') }}:</span>
                    <span>{{ $pengajuan->user->name }}</span>
                    <span class="text-text-muted">{{ $pengajuan->user->email }}</span>
                    <span class="hidden items-center gap-1.5 font-mono text-xs text-text-muted md:inline-flex sm:ml-auto"><i class="bi bi-file-earmark text-bsi-green-700"></i>{{ $pengajuan->nama_berkas }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- LEMBAR 1 - Data Pemohon & Pasangan                           --}}
    {{-- ============================================================ --}}
    <div class="form-paper">
        <div class="form-header">
            <div>
                <h1>Formulir Pembiayaan Griya</h1>
                <div style="font-size:8pt;color:#666;margin-top:2px;">Lembar 1 - Data Pemohon &amp; Pasangan</div>
            </div>
            <div class="bank-name">
                <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
                <span>BSI<br>BANK SYARIAH INDONESIA</span>
            </div>
        </div>

        <div class="instruction-box">
            <strong>Cara Mengisi:</strong> Harap diisi lengkap menggunakan huruf cetak, rapi tanpa coretan, dan melampirkan data-data yang dibutuhkan. Jika ada perubahan isian di formulir, wajib ditandatangani calon nasabah. Pengisian dapat berkonsultasi dengan staf BSI.
        </div>

        {{-- Section A - Tujuan Pembiayaan --}}
        <div class="section-title">Tujuan Pembiayaan</div>
        <div class="radio-display">
            @foreach($radioOptions['tujuan_pembiayaan'] as $opt)
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->tujuan_pembiayaan ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
            @endforeach
        </div>

        {{-- Section B - Data Pemohon --}}
        <div class="section-title">Data Pemohon</div>
        <div class="field-row">
            <span class="field-label">Nomor Rekening</span>
            <span class="field-value">{{ $pengajuan->user?->no_rekening ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Nomor E-KTP</span>
            <span class="field-value">{{ $pengajuan->no_ktp_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Nama Sesuai E-KTP</span>
            <span class="field-value">{{ $pengajuan->nama_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Email</span>
            <span class="field-value">{{ $pengajuan->email_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Jenis Kelamin</span>
            <div class="radio-display">
                @foreach($radioOptions['jenis_kelamin_pemohon'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->jenis_kelamin_pemohon ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">No. HP</span>
            <span class="field-value">{{ $pengajuan->no_hp_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Status Pernikahan</span>
            <div class="radio-display">
                @foreach($radioOptions['status_pernikahan'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->status_pernikahan ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Pendidikan Terakhir</span>
            <span class="field-value">{{ $pengajuan->pendidikan_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Jumlah Tanggungan</span>
            <span class="field-value" style="max-width:80px;">{{ $pengajuan->jumlah_tanggungan ?? '' }}</span>
        </div>

        {{-- Section C - Data Pasangan --}}
        <div class="section-title">Data Pasangan</div>
        <div class="field-row">
            <span class="field-label">Nomor E-KTP</span>
            <span class="field-value">{{ $pengajuan->no_ktp_pasangan ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Nama Sesuai E-KTP</span>
            <span class="field-value">{{ $pengajuan->nama_pasangan ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Email</span>
            <span class="field-value">{{ $pengajuan->email_pasangan ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">No. HP</span>
            <span class="field-value">{{ $pengajuan->no_hp_pasangan ?? '' }}</span>
        </div>

        {{-- Section D - Pernyataan Nasabah --}}
        <div class="section-title">Pernyataan Nasabah</div>
        <div class="legal-text">
            <p style="margin-bottom:6px;">Saya yang bertanda tangan di bawah ini:</p>
            <ol>
                <li>Bersedia memenuhi syarat dan ketentuan pembiayaan Griya BSI.</li>
                <li>Memberikan kuasa kepada BSI untuk melakukan pengecekan data dan/atau verifikasi kepada pihak manapun yang dianggap perlu.</li>
                <li>Menyatakan bahwa data yang saya berikan dalam formulir ini adalah benar dan lengkap.</li>
            </ol>
        </div>

        {{-- Footer --}}
        <div style="border-top:1px solid #999;padding-top:10px;margin-top:20px;">
            <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;">Petugas Bank Mengetahui:</div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Nama/Kode Marketing Int</span><span class="field-value">{{ $pengajuan->kode_marketing_int ?? '' }}</span></div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Nama/Kode Marketing Referral</span><span class="field-value">{{ $pengajuan->kode_marketing_ref ?? '' }}</span></div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Cabang Pembukuan</span><span class="field-value" style="max-width:200px;">{{ $pengajuan->cabang_pembukuan ?? '' }}</span></div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Tanggal</span><span class="field-value" style="max-width:150px;">{{ $pengajuan->tgl_form_permohonan?->format('d/m/Y') ?? '' }}</span></div>
        </div>
        <div class="bank-only">Diisi oleh Bank</div>
        <div class="lembar-label">Lembar 1</div>
    </div>
    <div class="page-break"></div>

    {{-- ============================================================ --}}
    {{-- LEMBAR 2 - Data Pembiayaan, Agunan & Domisili                --}}
    {{-- ============================================================ --}}
    <div class="form-paper">
        <div class="form-header">
            <div>
                <h1>Formulir Pembiayaan Griya</h1>
                <div style="font-size:8pt;color:#666;margin-top:2px;">Lembar 2 - Data Pembiayaan &amp; Agunan</div>
            </div>
            <div class="bank-name">
                <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
                <span>BSI<br>BANK SYARIAH INDONESIA</span>
            </div>
        </div>

        <div style="font-size:8pt;color:#555;margin-bottom:10px;font-style:italic;">
            Dokumen ini merupakan satu kesatuan dengan dokumen yang telah diisi oleh nasabah.
        </div>

        {{-- Section E - Data Pembiayaan --}}
        <div class="section-title">Data Pembiayaan</div>
        <div class="field-row">
            <span class="field-label">Nilai Pembiayaan</span>
            <span class="field-value">Rp {{ number_format((float) ($pengajuan->nilai_pembiayaan ?? 0), 0, ',', '.') }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Jangka Waktu (bulan)</span>
            <span class="field-value" style="max-width:80px;">{{ $pengajuan->jangka_waktu_bulan ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Objek Pembiayaan</span>
            <div class="radio-display">
                @foreach($radioOptions['objek_pembiayaan'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->objek_pembiayaan ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Join Income</span>
            <div class="radio-display">
                @foreach($radioOptions['is_join_income'] as $val => $label)
                    <span class="radio-opt{{ ($pengajuan->is_join_income ?? '') == $val ? ' selected' : '' }}">{{ $label }}</span>
                @endforeach
            </div>
        </div>
        {{-- Section F - Data Agunan --}}
        <div class="section-title">Data Agunan</div>
        <div class="field-row">
            <span class="field-label">Nama Proyek (Developer)</span>
            <span class="field-value">{{ $pengajuan->nama_proyek_developer ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">No. HP Dev/Pemasok</span>
            <span class="field-value">{{ $pengajuan->no_hp_dev_pemasok ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Alamat Agunan</span>
            <span class="field-value textarea-value">{{ $pengajuan->alamat_agunan ?? '' }}</span>
        </div>
        <div class="field-inline-group" style="margin-left:146px;">
            <span class="sub-label">RT</span><span class="sub-value">{{ $pengajuan->alamat_agunan_rt ?? '' }}</span>
            <span class="sub-label">RW</span><span class="sub-value">{{ $pengajuan->alamat_agunan_rw ?? '' }}</span>
            <span class="sub-label">Kel</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_agunan_kel ?? '' }}</span>
            <span class="sub-label">Kec</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_agunan_kec ?? '' }}</span>
            <span class="sub-label">Kota/Kab</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_agunan_kota_kab ?? '' }}</span>
            <span class="sub-label">Prov</span><span class="sub-value" style="width:80px;">{{ $pengajuan->alamat_agunan_prov ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Kondisi Sertifikat</span>
            <div class="radio-display">
                @foreach($radioOptions['kondisi_sertifikat'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->kondisi_sertifikat ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Hub. Pemilik Sertifikat</span>
            <div class="radio-display">
                @foreach($radioOptions['hub_pemilik_sertifikat_dgn_nasabah'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->hub_pemilik_sertifikat_dgn_nasabah ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">NPWP Developer</span>
            <span class="field-value">{{ $pengajuan->npwp_developer ?? '' }}</span>
        </div>

        {{-- Section G - Data Domisili & Rumah Tinggal --}}
        <div class="section-title">Data Domisili &amp; Rumah Tinggal</div>
        <div class="field-row">
            <span class="field-label">Pendidikan Pemohon</span>
            <span class="field-value">{{ $pengajuan->pendidikan_pemohon ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Pendidikan Pasangan</span>
            <span class="field-value">{{ $pengajuan->pendidikan_pasangan ?? '' }}</span>
        </div>

        <div class="field-row">
            <span class="field-label">Alamat Domisili (KTP)</span>
            <span class="field-value textarea-value">{{ $pengajuan->alamat_ktp_pemohon ?? '' }}</span>
        </div>
        <div class="field-inline-group" style="margin-left:146px;">
            <span class="sub-label">RT</span><span class="sub-value">{{ $pengajuan->rt_ktp ?? '' }}</span>
            <span class="sub-label">RW</span><span class="sub-value">{{ $pengajuan->rw_ktp ?? '' }}</span>
            <span class="sub-label">Kel</span><span class="sub-value" style="width:100px;">{{ $pengajuan->kelurahan_ktp ?? '' }}</span>
            <span class="sub-label">Kec</span><span class="sub-value" style="width:100px;">{{ $pengajuan->kecamatan_ktp ?? '' }}</span>
            <span class="sub-label">Kota/Kab</span><span class="sub-value" style="width:100px;">{{ $pengajuan->kota_kab_ktp ?? '' }}</span>
            <span class="sub-label">Prov</span><span class="sub-value" style="width:80px;">{{ $pengajuan->provinsi_ktp ?? '' }}</span>
        </div>

        @if($pengajuan->alamat_domisili_pemohon_mode)
        <div class="field-row">
            <span class="field-label">Alamat Domisili (Saat Ini)</span>
            <span class="field-value textarea-value">{{ $pengajuan->alamat_domisili_pemohon ?? '' }}</span>
        </div>
        <div class="field-inline-group" style="margin-left:146px;">
            <span class="sub-label">RT</span><span class="sub-value">{{ $pengajuan->alamat_domisili_pemohon_rt ?? '' }}</span>
            <span class="sub-label">RW</span><span class="sub-value">{{ $pengajuan->alamat_domisili_pemohon_rw ?? '' }}</span>
            <span class="sub-label">Kel</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_domisili_pemohon_kel ?? '' }}</span>
            <span class="sub-label">Kec</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_domisili_pemohon_kec ?? '' }}</span>
            <span class="sub-label">Kota/Kab</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_domisili_pemohon_kota_kab ?? '' }}</span>
            <span class="sub-label">Prov</span><span class="sub-value" style="width:80px;">{{ $pengajuan->alamat_domisili_pemohon_prov ?? '' }}</span>
        </div>
        @endif

        <div class="field-row">
            <span class="field-label">Alamat Penagihan</span>
            <div class="radio-display">
                @foreach($radioOptions['alamat_penagihan'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->alamat_penagihan ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Notifikasi Proses</span>
            <div class="checkbox-display">
                <span class="chk-opt{{ ($pengajuan->notif_whatsapp ?? false) ? ' checked' : '' }}">WhatsApp</span>
                <span class="chk-opt{{ ($pengajuan->notif_sms ?? false) ? ' checked' : '' }}">SMS</span>
                <span class="chk-opt{{ ($pengajuan->notif_email ?? false) ? ' checked' : '' }}">Email</span>
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Status Rumah Tinggal</span>
            <div class="radio-display">
                @foreach($radioOptions['status_rumah_tinggal'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->status_rumah_tinggal ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Lama Tinggal (tahun)</span>
            <span class="field-value" style="max-width:80px;">{{ $pengajuan->lama_tinggal_tahun ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Rumah Tinggal Dijaminkan</span>
            <div class="radio-display">
                @foreach($radioOptions['rumah_tinggal_dijaminkan'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->rumah_tinggal_dijaminkan ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>

        {{-- Section H - Data Keluarga Tidak Serumah --}}
        <div class="section-title">Data Keluarga Tidak Serumah</div>
        <div class="field-row">
            <span class="field-label">Nama</span>
            <span class="field-value">{{ $pengajuan->nama_keluarga_darurat ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Hub. dgn Nasabah</span>
            <div class="radio-display">
                @foreach($radioOptions['hubungan_dgn_nasabah'] as $opt)
                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->hubungan_dgn_nasabah ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                @endforeach
            </div>
        </div>
        <div class="field-row">
            <span class="field-label">Alamat Lengkap</span>
            <span class="field-value textarea-value">{{ $pengajuan->alamat_keluarga_darurat ?? '' }}</span>
        </div>
        <div class="field-inline-group" style="margin-left:146px;">
            <span class="sub-label">RT</span><span class="sub-value">{{ $pengajuan->alamat_keluarga_darurat_rt ?? '' }}</span>
            <span class="sub-label">RW</span><span class="sub-value">{{ $pengajuan->alamat_keluarga_darurat_rw ?? '' }}</span>
            <span class="sub-label">Kel</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_keluarga_darurat_kel ?? '' }}</span>
            <span class="sub-label">Kec</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_keluarga_darurat_kec ?? '' }}</span>
            <span class="sub-label">Kota/Kab</span><span class="sub-value" style="width:100px;">{{ $pengajuan->alamat_keluarga_darurat_kota_kab ?? '' }}</span>
            <span class="sub-label">Prov</span><span class="sub-value" style="width:80px;">{{ $pengajuan->alamat_keluarga_darurat_prov ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">No. HP/Telp</span>
            <span class="field-value">{{ $pengajuan->no_hp_keluarga_darurat ?? '' }}</span>
        </div>

        {{-- Footer --}}
        <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
            <div class="lembar-label" style="margin:0;">Lembar 2</div>
        </div>
    </div>
    <div class="page-break"></div>

    {{-- ============================================================ --}}
    {{-- LEMBAR 3 - Data Pekerjaan                                    --}}
    {{-- ============================================================ --}}
    <div class="form-paper">
        <div class="form-header">
            <div>
                <h1>Formulir Pembiayaan Griya</h1>
                <div style="font-size:8pt;color:#666;margin-top:2px;">Lembar 3 - Data Pekerjaan</div>
            </div>
            <div class="bank-name">
                <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
                <span>BSI<br>BANK SYARIAH INDONESIA</span>
            </div>
        </div>

        {{-- Section I - Data Pekerjaan --}}
        <div class="section-title">Data Pekerjaan</div>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width:22%;">Parameter Pekerjaan</th>
                    <th style="width:39%;">Data Pekerjaan Pemohon</th>
                    <th style="width:39%;">Data Pekerjaan Pasangan (Khusus Join Income)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pekerjaanRows as $key => $row)
                <tr>
                    <td style="font-weight:700;">{{ $row['label'] }}</td>
                    <td>
                        @if($row['type'] === 'radio')
                            <div class="radio-display" style="flex-direction:column;gap:2px;">
                                @foreach($row['options'] as $opt)
                                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->{$key . '_pemohon'} ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                                @endforeach
                            </div>
                        @elseif($row['type'] === 'money')
                            <span class="field-value">Rp {{ number_format((float) ($pengajuan->{$key . '_pemohon'} ?? 0), 0, ',', '.') }}</span>
                        @elseif($row['type'] === 'date')
                            <span class="field-value" style="max-width:140px;">{{ $pengajuan->{$key . '_pemohon'}?->format('d/m/Y') ?? '' }}</span>
                        @elseif($row['type'] === 'textarea')
                            <span class="field-value textarea-value">{{ $pengajuan->{$key . '_pemohon'} ?? '' }}</span>
                        @else
                            <span class="field-value">{{ $pengajuan->{$key . '_pemohon'} ?? '' }}</span>
                        @endif
                    </td>
                    <td>
                        @if($row['type'] === 'radio')
                            <div class="radio-display" style="flex-direction:column;gap:2px;">
                                @foreach($row['options'] as $opt)
                                    <span class="radio-opt{{ (strcasecmp(trim($pengajuan->{$key . '_pasangan'} ?? ''), $opt) === 0) ? ' selected' : '' }}">{{ $opt }}</span>
                                @endforeach
                            </div>
                        @elseif($row['type'] === 'money')
                            <span class="field-value">Rp {{ number_format((float) ($pengajuan->{$key . '_pasangan'} ?? 0), 0, ',', '.') }}</span>
                        @elseif($row['type'] === 'date')
                            <span class="field-value" style="max-width:140px;">{{ $pengajuan->{$key . '_pasangan'}?->format('d/m/Y') ?? '' }}</span>
                        @elseif($row['type'] === 'textarea')
                            <span class="field-value textarea-value">{{ $pengajuan->{$key . '_pasangan'} ?? '' }}</span>
                        @else
                            <span class="field-value">{{ $pengajuan->{$key . '_pasangan'} ?? '' }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Footer --}}
        <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
            <div class="lembar-label" style="margin:0;">Lembar 3</div>
        </div>
    </div>
    <div class="page-break"></div>

    {{-- ============================================================ --}}
    {{-- LEMBAR 4 - Pernyataan, Kuasa dan Persetujuan                 --}}
    {{-- ============================================================ --}}
    <div class="form-paper">
        <div class="form-header">
            <div>
                <h1>Formulir Pembiayaan Griya</h1>
                <div style="font-size:8pt;color:#666;margin-top:2px;">Lembar 4 - Pernyataan, Kuasa dan Persetujuan</div>
            </div>
            <div class="bank-name">
                <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
                <span>BSI<br>BANK SYARIAH INDONESIA</span>
            </div>
        </div>

        {{-- Section J - Hubungan dengan Pihak Terkait Bank --}}
        <div class="section-title">Hubungan dengan Pihak Terkait Bank</div>
        <div class="radio-display" style="flex-direction:column;gap:6px;margin-bottom:10px;">
            @foreach($radioOptions['status_hubungan_pihak_terkait'] as $val => $label)
                <span class="radio-opt{{ ($pengajuan->status_hubungan_pihak_terkait ?? '') == $val ? ' selected' : '' }}">{{ $label }}</span>
            @endforeach
        </div>
        <div class="field-row">
            <span class="field-label">Nama</span>
            <span class="field-value">{{ $pengajuan->nama_pihak_terkait_bsi ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Jabatan</span>
            <span class="field-value">{{ $pengajuan->jabatan_pihak_terkait_bsi ?? '' }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">Hubungan Keluarga</span>
            <span class="field-value">{{ $pengajuan->hubungan_keluarga_pihak_terkait ?? '' }}</span>
        </div>

        {{-- Section K - Persetujuan Pemrosesan Data Pribadi --}}
        <div class="section-title">Persetujuan Pemrosesan Data Pribadi</div>

        <div style="font-size:8pt;color:#333;margin-bottom:8px;">
            <strong>1. Pemberian akses layanan</strong>
            <div class="radio-display" style="margin-left:20px;">
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_1_akses_layanan ?? ''), 'Setuju') === 0) ? ' selected' : '' }}">Setuju</span>
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_1_akses_layanan ?? ''), 'Tidak setuju') === 0) ? ' selected' : '' }}">Tidak setuju</span>
            </div>
        </div>
        <div style="font-size:8pt;color:#333;margin-bottom:8px;">
            <strong>2. Informasi rutin</strong>
            <div class="radio-display" style="margin-left:20px;">
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_2_info_rutin ?? ''), 'Setuju') === 0) ? ' selected' : '' }}">Setuju</span>
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_2_info_rutin ?? ''), 'Tidak setuju') === 0) ? ' selected' : '' }}">Tidak setuju</span>
            </div>
        </div>
        <div style="font-size:8pt;color:#333;margin-bottom:8px;">
            <strong>3. Personalisasi</strong>
            <div class="radio-display" style="margin-left:20px;">
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_3_personalisasi ?? ''), 'Setuju') === 0) ? ' selected' : '' }}">Setuju</span>
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_3_personalisasi ?? ''), 'Tidak setuju') === 0) ? ' selected' : '' }}">Tidak setuju</span>
            </div>
        </div>
        <div style="font-size:8pt;color:#333;margin-bottom:8px;">
            <strong>4. Bagikan pihak ketiga</strong>
            <div class="radio-display" style="margin-left:20px;">
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_4_bagikan_pihak_ketiga ?? ''), 'Setuju') === 0) ? ' selected' : '' }}">Setuju</span>
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_4_bagikan_pihak_ketiga ?? ''), 'Tidak setuju') === 0) ? ' selected' : '' }}">Tidak setuju</span>
            </div>
        </div>
        <div style="font-size:8pt;color:#333;margin-bottom:10px;">
            <strong>5. Data biometrik</strong>
            <div class="radio-display" style="margin-left:20px;">
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_5_data_biometrik ?? ''), 'Setuju') === 0) ? ' selected' : '' }}">Setuju</span>
                <span class="radio-opt{{ (strcasecmp(trim($pengajuan->consent_poin_5_data_biometrik ?? ''), 'Tidak setuju') === 0) ? ' selected' : '' }}">Tidak setuju</span>
            </div>
        </div>

        <div style="margin:10px 0;">
            <span style="display:inline-flex;align-items:center;gap:6px;font-size:8.5pt;">
                <span class="chk-opt{{ ($pengajuan->consent_proses_data_pribadi ?? false) ? ' checked' : '' }}"></span>
                Saya menyetujui pemrosesan data pribadi saya sesuai ketentuan yang berlaku.
            </span>
        </div>

        {{-- Section L - Penggunaan Informasi & Data Nasabah --}}
        <div class="section-title">Penggunaan Informasi &amp; Data Nasabah</div>
        <div class="legal-text">
            <ol>
                <li>Nasabah memberikan persetujuan kepada BSI untuk mengakses, mengumpulkan, memproses, dan menggunakan data pribadi Nasabah sehubungan dengan layanan perbankan BSI.</li>
                <li>BSI dapat menggunakan data pribadi Nasabah untuk keperluan analisis kredit, identifikasi, verifikasi, dan pemrosesan transaksi perbankan.</li>
                <li>Data pribadi Nasabah dapat dikomunikasikan oleh BSI kepada pihak ketiga yang bekerja sama dengan BSI, sesuai dengan peraturan perundang-undangan yang berlaku.</li>
                <li>Nasabah berhak meminta akses, koreksi, atau penghapusan data pribadi Nasabah sesuai dengan ketentuan peraturan perundang-undangan.</li>
                <li>BSI menjamin kerahasiaan data pribadi Nasabah dan akan melindunginya sesuai dengan peraturan perundang-undangan yang berlaku.</li>
                <li>Nasabah menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan penggunaan informasi dan data sebagaimana tercantum dalam dokumen ini.</li>
            </ol>
        </div>

        {{-- Footer --}}
        <div style="border-top:1px solid #999;padding-top:10px;margin-top:16px;">
            <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;">Petugas Bank Mengetahui:</div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Nama/Kode Marketing Int</span><span class="field-value">{{ $pengajuan->kode_marketing_int ?? '' }}</span></div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Nama/Kode Marketing Referral</span><span class="field-value">{{ $pengajuan->kode_marketing_ref ?? '' }}</span></div>
            <div class="field-row"><span class="field-label" style="min-width:180px;">Cabang Pembukuan</span><span class="field-value" style="max-width:200px;">{{ $pengajuan->cabang_pembukuan ?? '' }}</span></div>
        </div>
        <div class="bank-only">Diisi oleh Bank</div>
        <div class="lembar-label">Lembar 4</div>
    </div>

    {{-- Kembali --}}
    <div class="no-print" style="max-width:210mm;margin:0 auto;padding:0 25mm;">
        <div style="display:flex;justify-content:flex-end;gap:12px;padding:20px 0;">
            <a href="{{ route('nasabah.pengajuan.index') }}" class="btn-outline"><i class="bi bi-arrow-left"></i> {{ __('pengajuan.back') }}</a>
        </div>
    </div>

    <x-koreksi-modal sumber="formulir" :formulir-id="$pengajuan->id"
        :title="__('koreksi.title') . ' - ' . __('koreksi.sourceForm')" />

</div>
@endsection