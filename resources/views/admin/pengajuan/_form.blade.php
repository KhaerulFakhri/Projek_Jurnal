@php
    $editing = $editing ?? false;
    $readonly = $readonly ?? false;
    $permintaan = $permintaan ?? null;
    $prefill = $prefill ?? null;
    $p = $pengajuan ?? ($prefill ? new \App\Models\Pengajuan($prefill) : null);
    $nasabahs = $nasabahs ?? collect();
@endphp

@if($readonly)
<fieldset class="form-readonly" disabled>
@else
<form action="{{ $formAction }}" method="POST" id="formPengajuan" novalidate>
  @csrf
  @if($editing)
    @method('PUT')
  @endif
  @if($permintaan)
    {{-- Mengaitkan formulir ini dengan permintaan nasabah yang memicu pembuatannya. --}}
    <input type="hidden" name="permintaan_id" value="{{ $permintaan->id }}">
  @endif
@endif

  {{-- ============================================================ --}}
  {{-- LEMBAR 1 - Data Pemohon & Pasangan                           --}}
  {{-- ============================================================ --}}
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1>{{ __('form.title') }}</h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;">{{ __('form.sheet1') }}</div>
      </div>
      <div class="bank-name">
        <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    <div class="instruction-box">
      <strong>{{ __('form.howToFill') }}:</strong> {{ __('form.howToFillDesc') }}
    </div>

    {{-- Section A - Tujuan Pembiayaan --}}
    <div class="section-title">{{ __('form.purposeFinancing') }}</div>
    <div class="radio-group">
      <label><input type="radio" name="tujuan_pembiayaan" value="BSI Griya" @checked(old('tujuan_pembiayaan', $p?->tujuan_pembiayaan) === 'BSI Griya')> BSI Griya</label>
    </div>

    {{-- Section B - Data Pemohon --}}
    <div class="section-title">{{ __('form.applicantData') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNoRekening') }}</span>
      <input type="text" name="no_rekening" id="no_rekening" class="field-line" inputmode="numeric" placeholder="________________" autocomplete="off" value="{{ old('no_rekening', filled($p?->no_rekening) ? $p->no_rekening : $p?->user?->no_rekening) }}">
      <span id="no_rekening_status" style="font-size:7.5pt;margin-left:8px;color:#666;">{{ __('form.noRekeningHint') }}</span>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNoEKtp') }}</span>
      <select name="no_ktp_pemohon" id="no_ktp_pemohon" class="select-line">
        <option value="">-- {{ __('form.select') }} --</option>
        @foreach($nasabahs->whereNotNull('nik') as $u)
          <option value="{{ $u->nik }}" data-name="{{ $u->name }}" data-email="{{ $u->email }}" data-no_hp="{{ $u->no_hp }}" data-id="{{ $u->id }}" @selected(old('no_ktp_pemohon', $p?->no_ktp_pemohon) === $u->nik)>
            {{ $u->nik }} ({{ $u->name }})
          </option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNameKtp') }}</span>
      <select name="nama_pemohon" id="nama_pemohon" class="select-line">
        <option value="">-- {{ __('form.select') }} --</option>
        @foreach($nasabahs as $u)
          <option value="{{ $u->name }}" data-email="{{ $u->email }}" data-nik="{{ $u->nik }}" data-id="{{ $u->id }}" @selected(old('nama_pemohon', $p?->nama_pemohon) === $u->name)>
            {{ $u->name }}@if($u->nik) ({{ $u->nik }}) @endif
          </option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.emailLabel') }}</span>
      <select name="email_pemohon" id="email_pemohon" class="select-line">
        <option value="">-- {{ __('form.select') }} --</option>
        @foreach($nasabahs as $u)
          <option value="{{ $u->email }}" data-name="{{ $u->name }}" data-nik="{{ $u->nik }}" data-id="{{ $u->id }}" @selected(old('email_pemohon', $p?->email_pemohon) === $u->email)>
            {{ $u->email }} ({{ $u->name }})
          </option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldGender') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="jenis_kelamin_pemohon" value="Laki-laki" @checked(old('jenis_kelamin_pemohon', $p?->jenis_kelamin_pemohon) === 'Laki-laki')> Laki-laki</label>
        <label><input type="radio" name="jenis_kelamin_pemohon" value="Perempuan" @checked(old('jenis_kelamin_pemohon', $p?->jenis_kelamin_pemohon) === 'Perempuan')> Perempuan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldPhone') }}</span>
      <select name="no_hp_pemohon" id="no_hp_pemohon" class="select-line">
        <option value="">-- {{ __('form.select') }} --</option>
        @foreach($nasabahs->whereNotNull('no_hp') as $u)
          <option value="{{ $u->no_hp }}" data-name="{{ $u->name }}" data-email="{{ $u->email }}" data-nik="{{ $u->nik }}" data-id="{{ $u->id }}" @selected(old('no_hp_pemohon', $p?->no_hp_pemohon) === $u->no_hp)>
            {{ $u->no_hp }} ({{ $u->name }})
          </option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldMaritalStatus') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="status_pernikahan" value="Lajang" @checked(old('status_pernikahan', $p?->status_pernikahan) === 'Lajang')> Lajang</label>
        <label><input type="radio" name="status_pernikahan" value="Menikah" @checked(old('status_pernikahan', $p?->status_pernikahan) === 'Menikah')> Menikah</label>
        <label><input type="radio" name="status_pernikahan" value="Cerai Hidup" @checked(old('status_pernikahan', $p?->status_pernikahan) === 'Cerai Hidup')> Cerai Hidup</label>
        <label><input type="radio" name="status_pernikahan" value="Cerai Mati" @checked(old('status_pernikahan', $p?->status_pernikahan) === 'Cerai Mati')> Cerai Mati</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldEducation') }}</span>
      <select name="pendidikan_pemohon" class="select-line">
        <option value="">{{ __('form.select') }}</option>
        @foreach(['Tidak Sekolah','SD','SMP','SMA','D1','D2','D3','S1','S2','S3'] as $opt)
          <option value="{{ $opt }}" @selected(old('pendidikan_pemohon', $p?->pendidikan_pemohon) === $opt)>{{ $opt }}</option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldDependents') }}</span>
      <input type="number" name="jumlah_tanggungan" class="field-line" style="max-width:80px;" placeholder="0" value="{{ old('jumlah_tanggungan', $p?->jumlah_tanggungan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldMonthlyIncome') }}</span>
      <input type="text" name="penghasilan_bulanan_pemohon" class="field-line" placeholder="Rp _________________" value="{{ old('penghasilan_bulanan_pemohon', $p?->penghasilan_bulanan_pemohon) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldAddressKtp') }}</span>
      <textarea name="alamat_ktp_pemohon" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;">{{ old('alamat_ktp_pemohon', $p?->alamat_ktp_pemohon) }}</textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="rt_ktp" class="sub-line" style="width:40px;" value="{{ old('rt_ktp', $p?->rt_ktp) }}">
      <span class="sub-label">RW</span><input type="text" name="rw_ktp" class="sub-line" style="width:40px;" value="{{ old('rw_ktp', $p?->rw_ktp) }}">
      <span class="sub-label">Kel</span><input type="text" name="kelurahan_ktp" class="sub-line" style="width:100px;" value="{{ old('kelurahan_ktp', $p?->kelurahan_ktp) }}">
      <span class="sub-label">Kec</span><input type="text" name="kecamatan_ktp" class="sub-line" style="width:100px;" value="{{ old('kecamatan_ktp', $p?->kecamatan_ktp) }}">
      <span class="sub-label">Kota/Kab</span><input type="text" name="kota_kab_ktp" class="sub-line" style="width:100px;" value="{{ old('kota_kab_ktp', $p?->kota_kab_ktp) }}">
      <span class="sub-label">Prov</span><input type="text" name="provinsi_ktp" class="sub-line" style="width:80px;" value="{{ old('provinsi_ktp', $p?->provinsi_ktp) }}">
    </div>

    {{-- Section C - Data Pasangan --}}
    <div class="section-title">{{ __('form.spouseData') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNoEKtp') }}</span>
      <input type="text" name="no_ktp_pasangan" class="field-line" maxlength="16" placeholder="________________" value="{{ old('no_ktp_pasangan', $p?->no_ktp_pasangan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNameKtp') }}</span>
      <input type="text" name="nama_pasangan" class="field-line" placeholder="________________" value="{{ old('nama_pasangan', $p?->nama_pasangan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.emailLabel') }}</span>
      <input type="email" name="email_pasangan" class="field-line" placeholder="________________" value="{{ old('email_pasangan', $p?->email_pasangan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldPhone') }}</span>
      <input type="text" name="no_hp_pasangan" class="field-line" placeholder="________________" value="{{ old('no_hp_pasangan', $p?->no_hp_pasangan) }}">
    </div>

    {{-- Section D - Pernyataan Nasabah --}}
    <div class="section-title">{{ __('form.customerDeclaration') }}</div>
    <div class="legal-text">
      <p style="margin-bottom:6px;">{{ __('form.declarationText1') }}</p>
      <ol>
        <li>{{ __('form.declarationItem1') }}</li>
        <li>{{ __('form.declarationItem2') }}</li>
        <li>{{ __('form.declarationItem3') }}</li>
      </ol>
    </div>

    {{-- Footer --}}
    <div style="border-top:1px solid #999;padding-top:10px;margin-top:20px;">
      <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;">{{ __('form.bankAware') }}:</div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.markerMarketingInt') }}</span><input type="text" name="kode_marketing_int" class="field-line" value="{{ old('kode_marketing_int', $p?->kode_marketing_int) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.markerMarketingRef') }}</span><input type="text" name="kode_marketing_ref" class="field-line" value="{{ old('kode_marketing_ref', $p?->kode_marketing_ref) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.branchBookkeeping') }}</span><input type="text" name="cabang_pembukuan" class="field-line" style="max-width:200px;" value="{{ old('cabang_pembukuan', $p?->cabang_pembukuan) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.date') }}</span><input type="date" name="tgl_form_permohonan" class="field-line" style="max-width:150px;" value="{{ old('tgl_form_permohonan', $p?->tgl_form_permohonan?->format('Y-m-d')) }}"></div>

      </div>
    <div class="bank-only">{{ __('form.filledByBank') }}</div>
    <div class="lembar-label">{{ __('form.sheet') }} 1</div>
  </div>
  <div class="page-break"></div>

  {{-- ============================================================ --}}
  {{-- LEMBAR 2 - Data Pembiayaan, Agunan & Domisili                --}}
  {{-- ============================================================ --}}
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1>{{ __('form.title') }}</h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;">{{ __('form.sheet2') }}</div>
      </div>
      <div class="bank-name">
        <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    <div style="font-size:8pt;color:#555;margin-bottom:10px;font-style:italic;">
      {{ __('form.docDescription') }}
    </div>

    {{-- Section E - Data Pembiayaan --}}
    <div class="section-title">{{ __('form.financingData') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldFinancingValue') }}</span>
      <input type="text" name="nilai_pembiayaan" class="field-line" placeholder="Rp _________________" value="{{ old('nilai_pembiayaan', $p?->nilai_pembiayaan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldTenor') }}</span>
      <input type="number" name="jangka_waktu_bulan" class="field-line" style="max-width:80px;" placeholder="___" value="{{ old('jangka_waktu_bulan', $p?->jangka_waktu_bulan) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldFinancingObject') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="objek_pembiayaan" value="Rumah" @checked(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Rumah')> Rumah</label>
        <label><input type="radio" name="objek_pembiayaan" value="Apartement" @checked(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Apartement')> Apartement</label>
        <label><input type="radio" name="objek_pembiayaan" value="Ruko" @checked(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Ruko')> Ruko</label>
        <label><input type="radio" name="objek_pembiayaan" value="Rukan" @checked(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Rukan')> Rukan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldJoinIncome') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="is_join_income" value="1" @checked((int) old('is_join_income', (int) $p?->is_join_income) === 1)> {{ __('form.yes') }}</label>
        <label><input type="radio" name="is_join_income" value="0" @checked((int) old('is_join_income', (int) $p?->is_join_income) === 0)> {{ __('form.no') }}</label>
      </div>
    </div>
    {{-- Section F - Data Agunan --}}
    <div class="section-title">{{ __('form.collateralData') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldProjectName') }}</span>
      <input type="text" name="nama_proyek_developer" class="field-line" placeholder="________________" value="{{ old('nama_proyek_developer', $p?->nama_proyek_developer) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldDevPhone') }}</span>
      <input type="text" name="no_hp_dev_pemasok" class="field-line" placeholder="________________" value="{{ old('no_hp_dev_pemasok', $p?->no_hp_dev_pemasok) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldCollateralAddress') }}</span>
      <textarea name="alamat_agunan" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;">{{ old('alamat_agunan', $p?->alamat_agunan) }}</textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_agunan_rt" class="sub-line" style="width:40px;" value="{{ old('alamat_agunan_rt', $p?->alamat_agunan_rt) }}">
      <span class="sub-label">RW</span><input type="text" name="alamat_agunan_rw" class="sub-line" style="width:40px;" value="{{ old('alamat_agunan_rw', $p?->alamat_agunan_rw) }}">
      <span class="sub-label">Kel</span><input type="text" name="alamat_agunan_kel" class="sub-line" style="width:100px;" value="{{ old('alamat_agunan_kel', $p?->alamat_agunan_kel) }}">
      <span class="sub-label">Kec</span><input type="text" name="alamat_agunan_kec" class="sub-line" style="width:100px;" value="{{ old('alamat_agunan_kec', $p?->alamat_agunan_kec) }}">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_agunan_kota_kab" class="sub-line" style="width:100px;" value="{{ old('alamat_agunan_kota_kab', $p?->alamat_agunan_kota_kab) }}">
      <span class="sub-label">Prov</span><input type="text" name="alamat_agunan_prov" class="sub-line" style="width:80px;" value="{{ old('alamat_agunan_prov', $p?->alamat_agunan_prov) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldCertCondition') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="kondisi_sertifikat" value="Dikuasai Penjual" @checked(old('kondisi_sertifikat', $p?->kondisi_sertifikat) === 'Dikuasai Penjual')> Dikuasai Penjual</label>
        <label><input type="radio" name="kondisi_sertifikat" value="Diagunkan di bank lain" @checked(old('kondisi_sertifikat', $p?->kondisi_sertifikat) === 'Diagunkan di bank lain')> Diagunkan di bank lain</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldCertOwnerRelation') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Milik Sendiri" @checked(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Milik Sendiri')> Milik Sendiri</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Pasangan" @checked(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Pasangan')> Pasangan</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Orangtua" @checked(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Orangtua')> Orangtua</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Mertua" @checked(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Mertua')> Mertua</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldDeveloperNpwp') }}</span>
      <input type="text" name="npwp_developer" class="field-line" placeholder="________________" value="{{ old('npwp_developer', $p?->npwp_developer) }}">
    </div>

    {{-- Section G - Data Domisili & Rumah Tinggal --}}
    <div class="section-title">{{ __('form.domicileData') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldSpouseEducation') }}</span>
      <select name="pendidikan_pasangan" class="select-line">
        <option value="">{{ __('form.select') }}</option>
        @foreach(['Tidak Sekolah','SD','SMP','SMA','D1','D2','D3','S1','S2','S3'] as $opt)
          <option value="{{ $opt }}" @selected(old('pendidikan_pasangan', $p?->pendidikan_pasangan) === $opt)>{{ $opt }}</option>
        @endforeach
      </select>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldAddressDomicile') }}</span>
      <label class="checkbox-inline">
        <input type="checkbox" name="alamat_domisili_pemohon_mode" value="1" class="domisili-mode-check" data-mode="pemohon" @checked((bool) old('alamat_domisili_pemohon_mode', (bool) $p?->alamat_domisili_pemohon_mode))> {{ __('form.sameAsKtp') }}
      </label>
    </div>
    <div class="field-row">
      <div class="field-line" style="flex:1;">
        <textarea name="alamat_domisili_pemohon" class="field-textarea" rows="2" placeholder="________________________________________" style="width:100%;" data-ktp="alamat_ktp_pemohon">{{ old('alamat_domisili_pemohon', $p?->alamat_domisili_pemohon) }}</textarea>
      </div>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_domisili_pemohon_rt" class="sub-line" style="width:40px;" data-ktp="rt_ktp" value="{{ old('alamat_domisili_pemohon_rt', $p?->alamat_domisili_pemohon_rt) }}">
      <span class="sub-label">RW</span><input type="text" name="alamat_domisili_pemohon_rw" class="sub-line" style="width:40px;" data-ktp="rw_ktp" value="{{ old('alamat_domisili_pemohon_rw', $p?->alamat_domisili_pemohon_rw) }}">
      <span class="sub-label">Kel</span><input type="text" name="alamat_domisili_pemohon_kel" class="sub-line" style="width:100px;" data-ktp="kelurahan_ktp" value="{{ old('alamat_domisili_pemohon_kel', $p?->alamat_domisili_pemohon_kel) }}">
      <span class="sub-label">Kec</span><input type="text" name="alamat_domisili_pemohon_kec" class="sub-line" style="width:100px;" data-ktp="kecamatan_ktp" value="{{ old('alamat_domisili_pemohon_kec', $p?->alamat_domisili_pemohon_kec) }}">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_domisili_pemohon_kota_kab" class="sub-line" style="width:100px;" data-ktp="kota_kab_ktp" value="{{ old('alamat_domisili_pemohon_kota_kab', $p?->alamat_domisili_pemohon_kota_kab) }}">
      <span class="sub-label">Prov</span><input type="text" name="alamat_domisili_pemohon_prov" class="sub-line" style="width:80px;" data-ktp="provinsi_ktp" value="{{ old('alamat_domisili_pemohon_prov', $p?->alamat_domisili_pemohon_prov) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldAddressDomicileSpouse') }}</span>
      <select name="alamat_domisili_pasangan_mode" class="select-line" style="max-width:220px;">
        <option value="">{{ __('form.select') }}</option>
        <option value="sama dengan KTP" @selected(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'sama dengan KTP')>{{ __('form.sameAsKtp') }}</option>
        <option value="sama dengan Pemohon" @selected(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'sama dengan Pemohon')>{{ __('form.sameAsApplicant') }}</option>
        <option value="Lainnya" @selected(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'Lainnya')>{{ __('form.others') }}</option>
      </select>
    </div>
    <div class="field-row">
      <textarea name="alamat_domisili_pasangan" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1; margin-left:146px;">{{ old('alamat_domisili_pasangan', $p?->alamat_domisili_pasangan) }}</textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_domisili_pasangan_rt" class="sub-line" style="width:40px;" value="{{ old('alamat_domisili_pasangan_rt', $p?->alamat_domisili_pasangan_rt) }}">
      <span class="sub-label">RW</span><input type="text" name="alamat_domisili_pasangan_rw" class="sub-line" style="width:40px;" value="{{ old('alamat_domisili_pasangan_rw', $p?->alamat_domisili_pasangan_rw) }}">
      <span class="sub-label">Kel</span><input type="text" name="alamat_domisili_pasangan_kel" class="sub-line" style="width:100px;" value="{{ old('alamat_domisili_pasangan_kel', $p?->alamat_domisili_pasangan_kel) }}">
      <span class="sub-label">Kec</span><input type="text" name="alamat_domisili_pasangan_kec" class="sub-line" style="width:100px;" value="{{ old('alamat_domisili_pasangan_kec', $p?->alamat_domisili_pasangan_kec) }}">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_domisili_pasangan_kota_kab" class="sub-line" style="width:100px;" value="{{ old('alamat_domisili_pasangan_kota_kab', $p?->alamat_domisili_pasangan_kota_kab) }}">
      <span class="sub-label">Prov</span><input type="text" name="alamat_domisili_pasangan_prov" class="sub-line" style="width:80px;" value="{{ old('alamat_domisili_pasangan_prov', $p?->alamat_domisili_pasangan_prov) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldBillingAddress') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="alamat_penagihan" value="Rumah" @checked(old('alamat_penagihan', $p?->alamat_penagihan) === 'Rumah')> Rumah</label>
        <label><input type="radio" name="alamat_penagihan" value="Kantor" @checked(old('alamat_penagihan', $p?->alamat_penagihan) === 'Kantor')> Kantor</label>
        <label><input type="radio" name="alamat_penagihan" value="Agunan" @checked(old('alamat_penagihan', $p?->alamat_penagihan) === 'Agunan')> Agunan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldNotification') }}</span>
      <div class="checkbox-group">
        <label><input type="checkbox" name="notif_whatsapp" value="1" @checked((bool) old('notif_whatsapp', (bool) $p?->notif_whatsapp))> WhatsApp</label>
        <label><input type="checkbox" name="notif_sms" value="1" @checked((bool) old('notif_sms', (bool) $p?->notif_sms))> SMS</label>
        <label><input type="checkbox" name="notif_email" value="1" @checked((bool) old('notif_email', (bool) $p?->notif_email))> Email</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldCorrespondenceAddress') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="alamat_korespondensi" value="Kantor" @checked(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Kantor')> Kantor</label>
        <label><input type="radio" name="alamat_korespondensi" value="Tempat Tinggal/Domisili" @checked(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Tempat Tinggal/Domisili')> Tempat Tinggal/Domisili</label>
        <label><input type="radio" name="alamat_korespondensi" value="Sesuai KTP" @checked(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Sesuai KTP')> Sesuai KTP</label>
        <label><input type="radio" name="alamat_korespondensi" value="Agunan" @checked(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Agunan')> Agunan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldHouseStatus') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="status_rumah_tinggal" value="Milik Sendiri" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Milik Sendiri')> Milik Sendiri</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Milik Keluarga" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Milik Keluarga')> Milik Keluarga</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Rumah Dinas" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Rumah Dinas')> Rumah Dinas</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Kost" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Kost')> Kost</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Angsuran KPR" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Angsuran KPR')> Angsuran KPR</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Sewa/Kontrak" @checked(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Sewa/Kontrak')> Sewa/Kontrak</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldStayDuration') }}</span>
      <input type="number" name="lama_tinggal_tahun" class="field-line" style="max-width:80px;" placeholder="___" value="{{ old('lama_tinggal_tahun', $p?->lama_tinggal_tahun) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldHouseMortgaged') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="rumah_tinggal_dijaminkan" value="Ya" @checked(old('rumah_tinggal_dijaminkan', $p?->rumah_tinggal_dijaminkan) === 'Ya')> {{ __('form.yes') }}</label>
        <label><input type="radio" name="rumah_tinggal_dijaminkan" value="Tidak" @checked(old('rumah_tinggal_dijaminkan', $p?->rumah_tinggal_dijaminkan) === 'Tidak')> {{ __('form.no') }}</label>
      </div>
    </div>

    {{-- Section H - Data Keluarga Tidak Serumah --}}
    <div class="section-title">{{ __('form.nonHouseholdFamily') }}</div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldName') }}</span>
      <input type="text" name="nama_keluarga_darurat" class="field-line" placeholder="________________" value="{{ old('nama_keluarga_darurat', $p?->nama_keluarga_darurat) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.emailLabel') }}</span>
      <input type="email" name="email_keluarga_darurat" class="field-line" placeholder="________________" value="{{ old('email_keluarga_darurat', $p?->email_keluarga_darurat) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldRelation') }}</span>
      <div class="radio-group">
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Orang Tua" @checked(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Orang Tua')> Orang Tua</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Saudara Orang Tua" @checked(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Saudara Orang Tua')> Saudara Orang Tua</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Kakak / Adik" @checked(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Kakak / Adik')> Kakak / Adik</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Sepupu" @checked(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Sepupu')> Sepupu</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Anak" @checked(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Anak')> Anak</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldFullAddress') }}</span>
      <textarea name="alamat_keluarga_darurat" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;">{{ old('alamat_keluarga_darurat', $p?->alamat_keluarga_darurat) }}</textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_keluarga_darurat_rt" class="sub-line" style="width:40px;" value="{{ old('alamat_keluarga_darurat_rt', $p?->alamat_keluarga_darurat_rt) }}">
      <span class="sub-label">RW</span><input type="text" name="alamat_keluarga_darurat_rw" class="sub-line" style="width:40px;" value="{{ old('alamat_keluarga_darurat_rw', $p?->alamat_keluarga_darurat_rw) }}">
      <span class="sub-label">Kel</span><input type="text" name="alamat_keluarga_darurat_kel" class="sub-line" style="width:100px;" value="{{ old('alamat_keluarga_darurat_kel', $p?->alamat_keluarga_darurat_kel) }}">
      <span class="sub-label">Kec</span><input type="text" name="alamat_keluarga_darurat_kec" class="sub-line" style="width:100px;" value="{{ old('alamat_keluarga_darurat_kec', $p?->alamat_keluarga_darurat_kec) }}">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_keluarga_darurat_kota_kab" class="sub-line" style="width:100px;" value="{{ old('alamat_keluarga_darurat_kota_kab', $p?->alamat_keluarga_darurat_kota_kab) }}">
      <span class="sub-label">Prov</span><input type="text" name="alamat_keluarga_darurat_prov" class="sub-line" style="width:80px;" value="{{ old('alamat_keluarga_darurat_prov', $p?->alamat_keluarga_darurat_prov) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldPhoneTelp') }}</span>
      <input type="text" name="no_hp_keluarga_darurat" class="field-line" placeholder="________________" value="{{ old('no_hp_keluarga_darurat', $p?->no_hp_keluarga_darurat) }}">
    </div>

    {{-- Footer --}}
    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
      <div class="lembar-label" style="margin:0;">{{ __('form.sheet') }} 2</div>
    </div>
  </div>
  <div class="page-break"></div>

  {{-- ============================================================ --}}
  {{-- LEMBAR 3 - Data Pekerjaan                                     --}}
  {{-- ============================================================ --}}
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1>{{ __('form.title') }}</h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;">{{ __('form.sheet3') }}</div>
      </div>
      <div class="bank-name">
        <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    {{-- Section I - Data Pekerjaan --}}
    <div class="section-title">{{ __('form.employmentData') }}</div>
    <table class="form-table">
      <thead>
        <tr>
          <th style="width:22%;">{{ __('form.paramEmployment') }}</th>
          <th style="width:39%;">{{ __('form.applicantEmployment') }}</th>
          <th style="width:39%;">{{ __('form.spouseEmployment') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldJobType') }}</td>
          <td>
            <div class="radio-group" style="flex-direction:column;gap:2px;">
              @foreach(['ASN - PNS/CPNS','ASN - PPPK','ASN - Non PNS','Peg. BUMN/BUMD','Peg. Lembaga Negara','Peg. Swasta','Tenaga Kesehatan','Tenaga Pendidik','Dokter','Bidan','Peg. BSI','Peg. Yayasan','TNI/Polri','Wiraswasta','Notaris','Akuntan'] as $opt)
                <label><input type="radio" name="jenis_pekerjaan_pemohon" value="{{ $opt }}" @checked(old('jenis_pekerjaan_pemohon', $p?->jenis_pekerjaan_pemohon) === $opt)> {{ $opt }}</label>
              @endforeach
            </div>
          </td>
          <td>
            <div class="radio-group" style="flex-direction:column;gap:2px;">
              @foreach(['ASN - PNS/CPNS','ASN - PPPK','ASN - Non PNS','Peg. BUMN/BUMD','Peg. Lembaga Negara','Peg. Swasta','Tenaga Kesehatan','Tenaga Pendidik','Dokter','Bidan','Peg. BSI','Peg. Yayasan','TNI/Polri','Wiraswasta','Notaris','Akuntan'] as $opt)
                <label><input type="radio" name="jenis_pekerjaan_pasangan" value="{{ $opt }}" @checked(old('jenis_pekerjaan_pasangan', $p?->jenis_pekerjaan_pasangan) === $opt)> {{ $opt }}</label>
              @endforeach
            </div>
          </td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldCompanyName') }}</td>
          <td><input type="text" name="nama_perusahaan_pemohon" class="field-line" placeholder="________________" value="{{ old('nama_perusahaan_pemohon', $p?->nama_perusahaan_pemohon) }}"></td>
          <td><input type="text" name="nama_perusahaan_pasangan" class="field-line" placeholder="________________" value="{{ old('nama_perusahaan_pasangan', $p?->nama_perusahaan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldParentCompany') }}</td>
          <td><input type="text" name="perusahaan_induk_pemohon" class="field-line" placeholder="________________" value="{{ old('perusahaan_induk_pemohon', $p?->perusahaan_induk_pemohon) }}"></td>
          <td><input type="text" name="perusahaan_induk_pasangan" class="field-line" placeholder="________________" value="{{ old('perusahaan_induk_pasangan', $p?->perusahaan_induk_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldEconomicSector') }}</td>
          <td><input type="text" name="sektor_ekonomi_industri_pemohon" class="field-line" placeholder="________________" value="{{ old('sektor_ekonomi_industri_pemohon', $p?->sektor_ekonomi_industri_pemohon) }}"></td>
          <td><input type="text" name="sektor_ekonomi_industri_pasangan" class="field-line" placeholder="________________" value="{{ old('sektor_ekonomi_industri_pasangan', $p?->sektor_ekonomi_industri_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldRetirementAge') }}</td>
          <td><input type="number" name="usia_pensiun_pemohon" class="field-line" style="max-width:60px;" placeholder="___" value="{{ old('usia_pensiun_pemohon', $p?->usia_pensiun_pemohon) }}"></td>
          <td><input type="number" name="usia_pensiun_pasangan" class="field-line" style="max-width:60px;" placeholder="___" value="{{ old('usia_pensiun_pasangan', $p?->usia_pensiun_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldJobStatus') }}</td>
          <td><input type="text" name="status_pekerjaan_pemohon" class="field-line" placeholder="________________" value="{{ old('status_pekerjaan_pemohon', $p?->status_pekerjaan_pemohon) }}"></td>
          <td><input type="text" name="status_pekerjaan_pasangan" class="field-line" placeholder="________________" value="{{ old('status_pekerjaan_pasangan', $p?->status_pekerjaan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldPosition') }}</td>
          <td><input type="text" name="jabatan_pemohon" class="field-line" placeholder="________________" value="{{ old('jabatan_pemohon', $p?->jabatan_pemohon) }}"></td>
          <td><input type="text" name="jabatan_pasangan" class="field-line" placeholder="________________" value="{{ old('jabatan_pasangan', $p?->jabatan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldPositionLevel') }}</td>
          <td><input type="text" name="level_jabatan_pemohon" class="field-line" placeholder="________________" value="{{ old('level_jabatan_pemohon', $p?->level_jabatan_pemohon) }}"></td>
          <td><input type="text" name="level_jabatan_pasangan" class="field-line" placeholder="________________" value="{{ old('level_jabatan_pasangan', $p?->level_jabatan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldBusinessField') }}</td>
          <td><input type="text" name="bidang_usaha_pemohon" class="field-line" placeholder="________________" value="{{ old('bidang_usaha_pemohon', $p?->bidang_usaha_pemohon) }}"></td>
          <td><input type="text" name="bidang_usaha_pasangan" class="field-line" placeholder="________________" value="{{ old('bidang_usaha_pasangan', $p?->bidang_usaha_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldCompanyAddress') }}</td>
          <td>
            <textarea name="alamat_perusahaan_pemohon" class="field-textarea" rows="2" placeholder="________________________________________">{{ old('alamat_perusahaan_pemohon', $p?->alamat_perusahaan_pemohon) }}</textarea>
            <div class="field-inline-group" style="margin-top:4px;">
              <span class="sub-label">Kel</span><input type="text" name="alamat_perusahaan_kel_pemohon" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_kel_pemohon', $p?->alamat_perusahaan_kel_pemohon) }}">
              <span class="sub-label">Kec</span><input type="text" name="alamat_perusahaan_kec_pemohon" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_kec_pemohon', $p?->alamat_perusahaan_kec_pemohon) }}">
              <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_perusahaan_kota_kab_pemohon" class="sub-line" style="width:100px;" value="{{ old('alamat_perusahaan_kota_kab_pemohon', $p?->alamat_perusahaan_kota_kab_pemohon) }}">
              <span class="sub-label">Prov</span><input type="text" name="alamat_perusahaan_prov_pemohon" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_prov_pemohon', $p?->alamat_perusahaan_prov_pemohon) }}">
            </div>
          </td>
          <td>
            <textarea name="alamat_perusahaan_pasangan" class="field-textarea" rows="2" placeholder="________________________________________">{{ old('alamat_perusahaan_pasangan', $p?->alamat_perusahaan_pasangan) }}</textarea>
            <div class="field-inline-group" style="margin-top:4px;">
              <span class="sub-label">Kel</span><input type="text" name="alamat_perusahaan_kel_pasangan" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_kel_pasangan', $p?->alamat_perusahaan_kel_pasangan) }}">
              <span class="sub-label">Kec</span><input type="text" name="alamat_perusahaan_kec_pasangan" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_kec_pasangan', $p?->alamat_perusahaan_kec_pasangan) }}">
              <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_perusahaan_kota_kab_pasangan" class="sub-line" style="width:100px;" value="{{ old('alamat_perusahaan_kota_kab_pasangan', $p?->alamat_perusahaan_kota_kab_pasangan) }}">
              <span class="sub-label">Prov</span><input type="text" name="alamat_perusahaan_prov_pasangan" class="sub-line" style="width:80px;" value="{{ old('alamat_perusahaan_prov_pasangan', $p?->alamat_perusahaan_prov_pasangan) }}">
            </div>
          </td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldCompanyPhone') }}</td>
          <td><input type="text" name="no_telp_perusahaan_pemohon" class="field-line" placeholder="________________" value="{{ old('no_telp_perusahaan_pemohon', $p?->no_telp_perusahaan_pemohon) }}"></td>
          <td><input type="text" name="no_telp_perusahaan_pasangan" class="field-line" placeholder="________________" value="{{ old('no_telp_perusahaan_pasangan', $p?->no_telp_perusahaan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldCompanyEmail') }}</td>
          <td><input type="email" name="email_perusahaan_pemohon" class="field-line" placeholder="________________" value="{{ old('email_perusahaan_pemohon', $p?->email_perusahaan_pemohon) }}"></td>
          <td><input type="email" name="email_perusahaan_pasangan" class="field-line" placeholder="________________" value="{{ old('email_perusahaan_pasangan', $p?->email_perusahaan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldDirectSupervisor') }}</td>
          <td><input type="text" name="nama_atasan_langsung_pemohon" class="field-line" placeholder="________________" value="{{ old('nama_atasan_langsung_pemohon', $p?->nama_atasan_langsung_pemohon) }}"></td>
          <td><input type="text" name="nama_atasan_langsung_pasangan" class="field-line" placeholder="________________" value="{{ old('nama_atasan_langsung_pasangan', $p?->nama_atasan_langsung_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldSupervisorPhone') }}</td>
          <td><input type="text" name="no_hp_atasan_langsung_pemohon" class="field-line" placeholder="________________" value="{{ old('no_hp_atasan_langsung_pemohon', $p?->no_hp_atasan_langsung_pemohon) }}"></td>
          <td><input type="text" name="no_hp_atasan_langsung_pasangan" class="field-line" placeholder="________________" value="{{ old('no_hp_atasan_langsung_pasangan', $p?->no_hp_atasan_langsung_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldWorkStartDate') }}</td>
          <td><input type="date" name="tgl_mulai_bekerja_pemohon" class="field-line" style="max-width:140px;" value="{{ old('tgl_mulai_bekerja_pemohon', $p?->tgl_mulai_bekerja_pemohon?->format('Y-m-d')) }}"></td>
          <td><input type="date" name="tgl_mulai_bekerja_pasangan" class="field-line" style="max-width:140px;" value="{{ old('tgl_mulai_bekerja_pasangan', $p?->tgl_mulai_bekerja_pasangan?->format('Y-m-d')) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldEmployeeCount') }}</td>
          <td><input type="number" name="jumlah_pegawai_pemohon" class="field-line" style="max-width:80px;" placeholder="___" value="{{ old('jumlah_pegawai_pemohon', $p?->jumlah_pegawai_pemohon) }}"></td>
          <td><input type="number" name="jumlah_pegawai_pasangan" class="field-line" style="max-width:80px;" placeholder="___" value="{{ old('jumlah_pegawai_pasangan', $p?->jumlah_pegawai_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldYearEstablished') }}</td>
          <td><input type="number" name="tahun_berdiri_perusahaan_pemohon" class="field-line" style="max-width:80px;" placeholder="____" value="{{ old('tahun_berdiri_perusahaan_pemohon', $p?->tahun_berdiri_perusahaan_pemohon) }}"></td>
          <td><input type="number" name="tahun_berdiri_perusahaan_pasangan" class="field-line" style="max-width:80px;" placeholder="____" value="{{ old('tahun_berdiri_perusahaan_pasangan', $p?->tahun_berdiri_perusahaan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldMonthlyIncome') }}</td>
          <td><input type="text" name="penghasilan_per_bulan_pemohon" class="field-line" placeholder="Rp _________________" value="{{ old('penghasilan_per_bulan_pemohon', $p?->penghasilan_per_bulan_pemohon) }}"></td>
          <td><input type="text" name="penghasilan_per_bulan_pasangan" class="field-line" placeholder="Rp _________________" value="{{ old('penghasilan_per_bulan_pasangan', $p?->penghasilan_per_bulan_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldOtherIncome') }}</td>
          <td><input type="text" name="penghasilan_lainnya_pemohon" class="field-line" placeholder="Rp _________________" value="{{ old('penghasilan_lainnya_pemohon', $p?->penghasilan_lainnya_pemohon) }}"></td>
          <td><input type="text" name="penghasilan_lainnya_pasangan" class="field-line" placeholder="Rp _________________" value="{{ old('penghasilan_lainnya_pasangan', $p?->penghasilan_lainnya_pasangan) }}"></td>
        </tr>
        <tr>
          <td style="font-weight:700;">{{ __('form.fieldWorkExperience') }}</td>
          <td><input type="text" name="pengalaman_kerja_tempat_lain_pemohon" class="field-line" placeholder="________________" value="{{ old('pengalaman_kerja_tempat_lain_pemohon', $p?->pengalaman_kerja_tempat_lain_pemohon) }}"></td>
          <td><input type="text" name="pengalaman_kerja_tempat_lain_pasangan" class="field-line" placeholder="________________" value="{{ old('pengalaman_kerja_tempat_lain_pasangan', $p?->pengalaman_kerja_tempat_lain_pasangan) }}"></td>
        </tr>
      </tbody>
    </table>

    {{-- Footer --}}
    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
      <div class="lembar-label" style="margin:0;">{{ __('form.sheet') }} 3</div>
    </div>
  </div>
  <div class="page-break"></div>

  {{-- ============================================================ --}}
  {{-- LEMBAR 4 - Pernyataan, Kuasa dan Persetujuan                 --}}
  {{-- ============================================================ --}}
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1>{{ __('form.title') }}</h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;">{{ __('form.sheet4') }}</div>
      </div>
      <div class="bank-name">
        <img src="{{ asset('images/bsi-logo-crop.png') }}" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    {{-- Section J - Hubungan dengan Pihak Terkait Bank --}}
    <div class="section-title">{{ __('form.bankRelated') }}</div>
    <div class="radio-group" style="flex-direction:column;gap:6px;margin-bottom:10px;">
      <label><input type="radio" name="status_hubungan_pihak_terkait" value="0" @checked((int) old('status_hubungan_pihak_terkait', (int) $p?->status_hubungan_pihak_terkait) === 0)> {{ __('form.noRelatedParty') }}</label>
      <label><input type="radio" name="status_hubungan_pihak_terkait" value="1" @checked((int) old('status_hubungan_pihak_terkait', (int) $p?->status_hubungan_pihak_terkait) === 1)> {{ __('form.hasRelatedParty') }}</label>
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.fieldName') }}</span>
      <input type="text" name="nama_pihak_terkait_bsi" class="field-line" placeholder="________________" value="{{ old('nama_pihak_terkait_bsi', $p?->nama_pihak_terkait_bsi) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.positionLabel') }}</span>
      <input type="text" name="jabatan_pihak_terkait_bsi" class="field-line" placeholder="________________" value="{{ old('jabatan_pihak_terkait_bsi', $p?->jabatan_pihak_terkait_bsi) }}">
    </div>
    <div class="field-row">
      <span class="field-label">{{ __('form.familyRelation') }}</span>
      <input type="text" name="hubungan_keluarga_pihak_terkait" class="field-line" placeholder="________________" value="{{ old('hubungan_keluarga_pihak_terkait', $p?->hubungan_keluarga_pihak_terkait) }}">
    </div>

    {{-- Section K - Persetujuan Pemrosesan Data Pribadi --}}
    <div class="section-title">{{ __('form.dataConsent') }}</div>

    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>1. {{ __('form.consentAccess') }}</strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_1_akses_layanan" value="Setuju" @checked(old('consent_poin_1_akses_layanan', $p?->consent_poin_1_akses_layanan) === 'Setuju')> {{ __('form.agree') }}</label>
        <label><input type="radio" name="consent_poin_1_akses_layanan" value="Tidak setuju" @checked(old('consent_poin_1_akses_layanan', $p?->consent_poin_1_akses_layanan) === 'Tidak setuju')> {{ __('form.disagree') }}</label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>2. {{ __('form.consentRoutine') }}</strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_2_info_rutin" value="Setuju" @checked(old('consent_poin_2_info_rutin', $p?->consent_poin_2_info_rutin) === 'Setuju')> {{ __('form.agree') }}</label>
        <label><input type="radio" name="consent_poin_2_info_rutin" value="Tidak setuju" @checked(old('consent_poin_2_info_rutin', $p?->consent_poin_2_info_rutin) === 'Tidak setuju')> {{ __('form.disagree') }}</label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>3. {{ __('form.consentPersonalization') }}</strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_3_personalisasi" value="Setuju" @checked(old('consent_poin_3_personalisasi', $p?->consent_poin_3_personalisasi) === 'Setuju')> {{ __('form.agree') }}</label>
        <label><input type="radio" name="consent_poin_3_personalisasi" value="Tidak setuju" @checked(old('consent_poin_3_personalisasi', $p?->consent_poin_3_personalisasi) === 'Tidak setuju')> {{ __('form.disagree') }}</label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>4. {{ __('form.consentThirdParty') }}</strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_4_bagikan_pihak_ketiga" value="Setuju" @checked(old('consent_poin_4_bagikan_pihak_ketiga', $p?->consent_poin_4_bagikan_pihak_ketiga) === 'Setuju')> {{ __('form.agree') }}</label>
        <label><input type="radio" name="consent_poin_4_bagikan_pihak_ketiga" value="Tidak setuju" @checked(old('consent_poin_4_bagikan_pihak_ketiga', $p?->consent_poin_4_bagikan_pihak_ketiga) === 'Tidak setuju')> {{ __('form.disagree') }}</label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:10px;">
      <strong>5. {{ __('form.consentBiometric') }}</strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_5_data_biometrik" value="Setuju" @checked(old('consent_poin_5_data_biometrik', $p?->consent_poin_5_data_biometrik) === 'Setuju')> {{ __('form.agree') }}</label>
        <label><input type="radio" name="consent_poin_5_data_biometrik" value="Tidak setuju" @checked(old('consent_poin_5_data_biometrik', $p?->consent_poin_5_data_biometrik) === 'Tidak setuju')> {{ __('form.disagree') }}</label>
      </div>
    </div>

    <div style="margin:10px 0;">
      <label style="display:inline-flex;align-items:center;gap:6px;font-size:8.5pt;cursor:pointer;">
        <input type="checkbox" name="consent_proses_data_pribadi" value="1" @checked((bool) old('consent_proses_data_pribadi', (bool) $p?->consent_proses_data_pribadi))>
        {{ __('form.consentPersonalData') }}
      </label>
    </div>

    {{-- Section L - Penggunaan Informasi & Data Nasabah --}}
    <div class="section-title">{{ __('form.dataUsage') }}</div>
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
      <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;">{{ __('form.bankAware') }}:</div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.markerMarketingInt') }}</span><input type="text" name="kode_marketing_int" class="field-line" data-ref="kode_marketing_int" value="{{ old('kode_marketing_int', $p?->kode_marketing_int) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.markerMarketingRef') }}</span><input type="text" name="kode_marketing_ref" class="field-line" data-ref="kode_marketing_ref" value="{{ old('kode_marketing_ref', $p?->kode_marketing_ref) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.branchBookkeeping') }}</span><input type="text" name="cabang_pembukuan" class="field-line" style="max-width:200px;" data-ref="cabang_pembukuan" value="{{ old('cabang_pembukuan', $p?->cabang_pembukuan) }}"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;">{{ __('form.bankAware') }}</span><input type="text" name="petugas_bank_mengetahui" class="field-line" value="{{ old('petugas_bank_mengetahui', $p?->petugas_bank_mengetahui) }}"></div>
    </div>
    <div class="bank-only">{{ __('form.filledByBank') }}</div>
    <div class="lembar-label">{{ __('form.sheet') }} 4</div>
  </div>
  <div class="page-break"></div>

  {{-- ============================================================ --}}
  {{-- SUBMIT SECTION (disembunyikan pada mode lihat/read-only)      --}}
  {{-- ============================================================ --}}
  @unless($readonly)
  <div class="no-print" style="max-width:210mm;margin:0 auto;padding:0 25mm;">
    <div class="card mb-4 p-4">
      <label for="user_id" class="mb-1.5 block text-sm font-semibold text-text-primary">{{ __('pengajuan.linkNasabah') }}</label>
      <select name="user_id" id="user_id" class="form-input">
        <option value="">-- {{ __('pengajuan.linkNasabahAuto') }} --</option>
        @foreach($nasabahs as $u)
          <option value="{{ $u->id }}" data-name="{{ $u->name }}" data-email="{{ $u->email }}" data-nik="{{ $u->nik }}" @selected((string) old('user_id', $p?->user_id) === (string) $u->id)>
            {{ $u->name }}
            @if($u->nik) ({{ $u->nik }}) @endif
            @if($u->email) - {{ $u->email }} @endif
          </option>
        @endforeach
      </select>
      <p class="mt-1.5 text-xs text-text-muted">{{ __('pengajuan.linkNasabahHint') }}</p>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:12px;align-items:center;padding:20px 0;">
      <p class="me-auto text-xs text-text-muted">{{ __('pengajuan.saveAnyHint') }}</p>
      <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline"><i class="bi bi-x-lg"></i> {{ __('common.cancel') }}</a>
      <button type="submit" class="btn-primary"><i class="bi bi-check-lg"></i> {{ __('form.saveForm') }}</button>
    </div>
  </div>
  @endunless

@if($readonly)</fieldset>@else</form>@endif

@unless($readonly)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const sel = {
    nama: document.getElementById('nama_pemohon'),
    email: document.getElementById('email_pemohon'),
    nik: document.getElementById('no_ktp_pemohon'),
    hp: document.getElementById('no_hp_pemohon'),
    user: document.getElementById('user_id'),
  };
  if (!sel.nama || !sel.email || !sel.user) return;

  const exists = function (selEl, v) {
    if (!selEl) return false;
    return Array.from(selEl.options).some(function (o) { return String(o.value) === String(v); });
  };
  const pick = function (selEl, v) {
    if (exists(selEl, v)) { selEl.value = v; }
  };
  const syncFrom = function (src) {
    const o = src.options[src.selectedIndex];
    if (!o || !o.value) return;
    pick(sel.nama, o.dataset.name);
    pick(sel.email, o.dataset.email);
    pick(sel.nik, o.dataset.nik);
    pick(sel.hp, o.dataset.no_hp);
    pick(sel.user, o.dataset.id);
  };

  Object.keys(sel).forEach(function (k) {
    if (sel[k]) sel[k].addEventListener('change', function () { syncFrom(sel[k]); });
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const cb = document.querySelector('input[name="alamat_domisili_pemohon_mode"]');
  if (!cb) return;
  const map = {
    alamat_domisili_pemohon: 'alamat_ktp_pemohon',
    alamat_domisili_pemohon_rt: 'rt_ktp',
    alamat_domisili_pemohon_rw: 'rw_ktp',
    alamat_domisili_pemohon_kel: 'kelurahan_ktp',
    alamat_domisili_pemohon_kec: 'kecamatan_ktp',
    alamat_domisili_pemohon_kota_kab: 'kota_kab_ktp',
    alamat_domisili_pemohon_prov: 'provinsi_ktp',
  };
  const srcQuery = 'textarea[name="__N__"], input[name="__N__"]';
  const copyFrom = function () {
    Object.keys(map).forEach(function (target) {
      const srcEl = document.querySelector(srcQuery.replace('__N__', map[target]));
      const dstEl = document.querySelector(srcQuery.replace('__N__', target));
      if (!srcEl || !dstEl) return;
      if (cb.checked) {
        dstEl.value = srcEl.value;
      }
    });
  };
  cb.addEventListener('change', copyFrom);
  ['alamat_ktp_pemohon','rt_ktp','rw_ktp','kelurahan_ktp','kecamatan_ktp','kota_kab_ktp','provinsi_ktp'].forEach(function (name) {
    const el = document.querySelector(srcQuery.replace('__N__', name));
    if (el) el.addEventListener('input', function () { if (cb.checked) copyFrom(); });
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  ['kode_marketing_int', 'kode_marketing_ref', 'cabang_pembukuan'].forEach(function (name) {
    const srcEl = document.querySelector('input[name="' + name + '"]');
    const dstEl = document.querySelector('input[data-ref="' + name + '"]');
    if (!srcEl || !dstEl) return;
    srcEl.addEventListener('input', function () {
      dstEl.value = srcEl.value;
    });
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('no_rekening');
  const status = document.getElementById('no_rekening_status');
  if (!input) return;

  const url = @json(route('admin.pengajuan.cariNasabah'));

  const setValue = function (name, value) {
    if (value === undefined || value === null || value === '') return;
    const el = document.querySelector('[name="' + name + '"]');
    if (!el) return;
    if (el.tagName === 'SELECT') {
      const has = Array.from(el.options).some(function (o) { return String(o.value) === String(value); });
      if (has) el.value = value;
    } else if (el.type === 'radio') {
      document.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
        if (String(r.value) === String(value)) r.checked = true;
      });
    } else {
      el.value = value;
    }
  };

  const apply = function (data) {
    Object.keys(data || {}).forEach(function (key) { setValue(key, data[key]); });
  };

  let timer = null;
  const lookup = function () {
    const val = input.value.trim();
    if (val === '') { if (status) status.textContent = ''; return; }
    fetch(url + '?no_rekening=' + encodeURIComponent(val), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.cocok) {
          apply(res.data);
          if (status) status.textContent = @json(__('form.noRekeningFound'));
        } else if (status) {
          status.textContent = @json(__('form.noRekeningNotFound'));
        }
      })
      .catch(function () { if (status) status.textContent = ''; });
  };

  input.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(lookup, 500);
  });
});
</script>
<script>
// Isi awal formulir dari permintaan nasabah: hanya mengisi kolom yang
// masih kosong, sehingga data lama / pilihan admin tidak tertimpa.
document.addEventListener('DOMContentLoaded', function () {
  const prefill = @json($prefill);
  if (!prefill) return;

  const kosong = function (el) {
    if (!el) return false;
    if (el.type === 'radio' || el.type === 'checkbox') {
      return !Array.from(document.querySelectorAll('input[name="' + el.name + '"]')).some(function (r) { return r.checked; });
    }
    return String(el.value || '').trim() === '';
  };

  Object.keys(prefill).forEach(function (key) {
    const value = prefill[key];
    if (value === undefined || value === null || String(value).trim() === '') return;

    const el = document.querySelector('[name="' + key + '"]');
    if (!el || !kosong(el)) return;

    if (el.tagName === 'SELECT') {
      const ada = Array.from(el.options).some(function (o) { return String(o.value) === String(value); });
      if (ada) el.value = value;
    } else if (el.type === 'radio') {
      document.querySelectorAll('input[name="' + key + '"]').forEach(function (r) {
        if (String(r.value) === String(value)) r.checked = true;
      });
    } else {
      el.value = value;
    }
  });
});
</script>
@endpush
@endunless