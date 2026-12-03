<?php
    $editing = $editing ?? false;
    $readonly = $readonly ?? false;
    $permintaan = $permintaan ?? null;
    $prefill = $prefill ?? null;
    $p = $pengajuan ?? ($prefill ? new \App\Models\Pengajuan($prefill) : null);
    $nasabahs = $nasabahs ?? collect();
?>

<?php if($readonly): ?>
<fieldset class="form-readonly" disabled>
<?php else: ?>
<form action="<?php echo e($formAction); ?>" method="POST" id="formPengajuan" novalidate>
  <?php echo csrf_field(); ?>
  <?php if($editing): ?>
    <?php echo method_field('PUT'); ?>
  <?php endif; ?>
  <?php if($permintaan): ?>
    
    <input type="hidden" name="permintaan_id" value="<?php echo e($permintaan->id); ?>">
  <?php endif; ?>
<?php endif; ?>

  
  
  
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1><?php echo e(__('form.title')); ?></h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;"><?php echo e(__('form.sheet1')); ?></div>
      </div>
      <div class="bank-name">
        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    <div class="instruction-box">
      <strong><?php echo e(__('form.howToFill')); ?>:</strong> <?php echo e(__('form.howToFillDesc')); ?>

    </div>

    
    <div class="section-title"><?php echo e(__('form.purposeFinancing')); ?></div>
    <div class="radio-group">
      <label><input type="radio" name="tujuan_pembiayaan" value="BSI Griya" <?php if(old('tujuan_pembiayaan', $p?->tujuan_pembiayaan) === 'BSI Griya'): echo 'checked'; endif; ?>> BSI Griya</label>
    </div>

    
    <div class="section-title"><?php echo e(__('form.applicantData')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNoRekening')); ?></span>
      <input type="text" name="no_rekening" id="no_rekening" class="field-line" inputmode="numeric" placeholder="________________" autocomplete="off" value="<?php echo e(old('no_rekening', filled($p?->no_rekening) ? $p->no_rekening : $p?->user?->no_rekening)); ?>">
      <span id="no_rekening_status" style="font-size:7.5pt;margin-left:8px;color:#666;"><?php echo e(__('form.noRekeningHint')); ?></span>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNoEKtp')); ?></span>
      <select name="no_ktp_pemohon" id="no_ktp_pemohon" class="select-line">
        <option value="">-- <?php echo e(__('form.select')); ?> --</option>
        <?php $__currentLoopData = $nasabahs->whereNotNull('nik'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->nik); ?>" data-name="<?php echo e($u->name); ?>" data-email="<?php echo e($u->email); ?>" data-no_hp="<?php echo e($u->no_hp); ?>" data-id="<?php echo e($u->id); ?>" <?php if(old('no_ktp_pemohon', $p?->no_ktp_pemohon) === $u->nik): echo 'selected'; endif; ?>>
            <?php echo e($u->nik); ?> (<?php echo e($u->name); ?>)
          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNameKtp')); ?></span>
      <select name="nama_pemohon" id="nama_pemohon" class="select-line">
        <option value="">-- <?php echo e(__('form.select')); ?> --</option>
        <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->name); ?>" data-email="<?php echo e($u->email); ?>" data-nik="<?php echo e($u->nik); ?>" data-id="<?php echo e($u->id); ?>" <?php if(old('nama_pemohon', $p?->nama_pemohon) === $u->name): echo 'selected'; endif; ?>>
            <?php echo e($u->name); ?><?php if($u->nik): ?> (<?php echo e($u->nik); ?>) <?php endif; ?>
          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.emailLabel')); ?></span>
      <select name="email_pemohon" id="email_pemohon" class="select-line">
        <option value="">-- <?php echo e(__('form.select')); ?> --</option>
        <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->email); ?>" data-name="<?php echo e($u->name); ?>" data-nik="<?php echo e($u->nik); ?>" data-id="<?php echo e($u->id); ?>" <?php if(old('email_pemohon', $p?->email_pemohon) === $u->email): echo 'selected'; endif; ?>>
            <?php echo e($u->email); ?> (<?php echo e($u->name); ?>)
          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldGender')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="jenis_kelamin_pemohon" value="Laki-laki" <?php if(old('jenis_kelamin_pemohon', $p?->jenis_kelamin_pemohon) === 'Laki-laki'): echo 'checked'; endif; ?>> Laki-laki</label>
        <label><input type="radio" name="jenis_kelamin_pemohon" value="Perempuan" <?php if(old('jenis_kelamin_pemohon', $p?->jenis_kelamin_pemohon) === 'Perempuan'): echo 'checked'; endif; ?>> Perempuan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldPhone')); ?></span>
      <select name="no_hp_pemohon" id="no_hp_pemohon" class="select-line">
        <option value="">-- <?php echo e(__('form.select')); ?> --</option>
        <?php $__currentLoopData = $nasabahs->whereNotNull('no_hp'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->no_hp); ?>" data-name="<?php echo e($u->name); ?>" data-email="<?php echo e($u->email); ?>" data-nik="<?php echo e($u->nik); ?>" data-id="<?php echo e($u->id); ?>" <?php if(old('no_hp_pemohon', $p?->no_hp_pemohon) === $u->no_hp): echo 'selected'; endif; ?>>
            <?php echo e($u->no_hp); ?> (<?php echo e($u->name); ?>)
          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldMaritalStatus')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="status_pernikahan" value="Lajang" <?php if(old('status_pernikahan', $p?->status_pernikahan) === 'Lajang'): echo 'checked'; endif; ?>> Lajang</label>
        <label><input type="radio" name="status_pernikahan" value="Menikah" <?php if(old('status_pernikahan', $p?->status_pernikahan) === 'Menikah'): echo 'checked'; endif; ?>> Menikah</label>
        <label><input type="radio" name="status_pernikahan" value="Cerai Hidup" <?php if(old('status_pernikahan', $p?->status_pernikahan) === 'Cerai Hidup'): echo 'checked'; endif; ?>> Cerai Hidup</label>
        <label><input type="radio" name="status_pernikahan" value="Cerai Mati" <?php if(old('status_pernikahan', $p?->status_pernikahan) === 'Cerai Mati'): echo 'checked'; endif; ?>> Cerai Mati</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldEducation')); ?></span>
      <select name="pendidikan_pemohon" class="select-line">
        <option value=""><?php echo e(__('form.select')); ?></option>
        <?php $__currentLoopData = ['Tidak Sekolah','SD','SMP','SMA','D1','D2','D3','S1','S2','S3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($opt); ?>" <?php if(old('pendidikan_pemohon', $p?->pendidikan_pemohon) === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldDependents')); ?></span>
      <input type="number" name="jumlah_tanggungan" class="field-line" style="max-width:80px;" placeholder="0" value="<?php echo e(old('jumlah_tanggungan', $p?->jumlah_tanggungan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldMonthlyIncome')); ?></span>
      <input type="text" name="penghasilan_bulanan_pemohon" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('penghasilan_bulanan_pemohon', $p?->penghasilan_bulanan_pemohon)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldAddressKtp')); ?></span>
      <textarea name="alamat_ktp_pemohon" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;"><?php echo e(old('alamat_ktp_pemohon', $p?->alamat_ktp_pemohon)); ?></textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="rt_ktp" class="sub-line" style="width:40px;" value="<?php echo e(old('rt_ktp', $p?->rt_ktp)); ?>">
      <span class="sub-label">RW</span><input type="text" name="rw_ktp" class="sub-line" style="width:40px;" value="<?php echo e(old('rw_ktp', $p?->rw_ktp)); ?>">
      <span class="sub-label">Kel</span><input type="text" name="kelurahan_ktp" class="sub-line" style="width:100px;" value="<?php echo e(old('kelurahan_ktp', $p?->kelurahan_ktp)); ?>">
      <span class="sub-label">Kec</span><input type="text" name="kecamatan_ktp" class="sub-line" style="width:100px;" value="<?php echo e(old('kecamatan_ktp', $p?->kecamatan_ktp)); ?>">
      <span class="sub-label">Kota/Kab</span><input type="text" name="kota_kab_ktp" class="sub-line" style="width:100px;" value="<?php echo e(old('kota_kab_ktp', $p?->kota_kab_ktp)); ?>">
      <span class="sub-label">Prov</span><input type="text" name="provinsi_ktp" class="sub-line" style="width:80px;" value="<?php echo e(old('provinsi_ktp', $p?->provinsi_ktp)); ?>">
    </div>

    
    <div class="section-title"><?php echo e(__('form.spouseData')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNoEKtp')); ?></span>
      <input type="text" name="no_ktp_pasangan" class="field-line" maxlength="16" placeholder="________________" value="<?php echo e(old('no_ktp_pasangan', $p?->no_ktp_pasangan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNameKtp')); ?></span>
      <input type="text" name="nama_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('nama_pasangan', $p?->nama_pasangan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.emailLabel')); ?></span>
      <input type="email" name="email_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('email_pasangan', $p?->email_pasangan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldPhone')); ?></span>
      <input type="text" name="no_hp_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('no_hp_pasangan', $p?->no_hp_pasangan)); ?>">
    </div>

    
    <div class="section-title"><?php echo e(__('form.customerDeclaration')); ?></div>
    <div class="legal-text">
      <p style="margin-bottom:6px;"><?php echo e(__('form.declarationText1')); ?></p>
      <ol>
        <li><?php echo e(__('form.declarationItem1')); ?></li>
        <li><?php echo e(__('form.declarationItem2')); ?></li>
        <li><?php echo e(__('form.declarationItem3')); ?></li>
      </ol>
    </div>

    
    <div style="border-top:1px solid #999;padding-top:10px;margin-top:20px;">
      <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;"><?php echo e(__('form.bankAware')); ?>:</div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.markerMarketingInt')); ?></span><input type="text" name="kode_marketing_int" class="field-line" value="<?php echo e(old('kode_marketing_int', $p?->kode_marketing_int)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.markerMarketingRef')); ?></span><input type="text" name="kode_marketing_ref" class="field-line" value="<?php echo e(old('kode_marketing_ref', $p?->kode_marketing_ref)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.branchBookkeeping')); ?></span><input type="text" name="cabang_pembukuan" class="field-line" style="max-width:200px;" value="<?php echo e(old('cabang_pembukuan', $p?->cabang_pembukuan)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.date')); ?></span><input type="date" name="tgl_form_permohonan" class="field-line" style="max-width:150px;" value="<?php echo e(old('tgl_form_permohonan', $p?->tgl_form_permohonan?->format('Y-m-d'))); ?>"></div>

      </div>
    <div class="bank-only"><?php echo e(__('form.filledByBank')); ?></div>
    <div class="lembar-label"><?php echo e(__('form.sheet')); ?> 1</div>
  </div>
  <div class="page-break"></div>

  
  
  
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1><?php echo e(__('form.title')); ?></h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;"><?php echo e(__('form.sheet2')); ?></div>
      </div>
      <div class="bank-name">
        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    <div style="font-size:8pt;color:#555;margin-bottom:10px;font-style:italic;">
      <?php echo e(__('form.docDescription')); ?>

    </div>

    
    <div class="section-title"><?php echo e(__('form.financingData')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldFinancingValue')); ?></span>
      <input type="text" name="nilai_pembiayaan" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('nilai_pembiayaan', $p?->nilai_pembiayaan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldTenor')); ?></span>
      <input type="number" name="jangka_waktu_bulan" class="field-line" style="max-width:80px;" placeholder="___" value="<?php echo e(old('jangka_waktu_bulan', $p?->jangka_waktu_bulan)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldFinancingObject')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="objek_pembiayaan" value="Rumah" <?php if(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Rumah'): echo 'checked'; endif; ?>> Rumah</label>
        <label><input type="radio" name="objek_pembiayaan" value="Apartement" <?php if(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Apartement'): echo 'checked'; endif; ?>> Apartement</label>
        <label><input type="radio" name="objek_pembiayaan" value="Ruko" <?php if(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Ruko'): echo 'checked'; endif; ?>> Ruko</label>
        <label><input type="radio" name="objek_pembiayaan" value="Rukan" <?php if(old('objek_pembiayaan', $p?->objek_pembiayaan) === 'Rukan'): echo 'checked'; endif; ?>> Rukan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldJoinIncome')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="is_join_income" value="1" <?php if((int) old('is_join_income', (int) $p?->is_join_income) === 1): echo 'checked'; endif; ?>> <?php echo e(__('form.yes')); ?></label>
        <label><input type="radio" name="is_join_income" value="0" <?php if((int) old('is_join_income', (int) $p?->is_join_income) === 0): echo 'checked'; endif; ?>> <?php echo e(__('form.no')); ?></label>
      </div>
    </div>
    
    <div class="section-title"><?php echo e(__('form.collateralData')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldProjectName')); ?></span>
      <input type="text" name="nama_proyek_developer" class="field-line" placeholder="________________" value="<?php echo e(old('nama_proyek_developer', $p?->nama_proyek_developer)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldDevPhone')); ?></span>
      <input type="text" name="no_hp_dev_pemasok" class="field-line" placeholder="________________" value="<?php echo e(old('no_hp_dev_pemasok', $p?->no_hp_dev_pemasok)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldCollateralAddress')); ?></span>
      <textarea name="alamat_agunan" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;"><?php echo e(old('alamat_agunan', $p?->alamat_agunan)); ?></textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_agunan_rt" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_agunan_rt', $p?->alamat_agunan_rt)); ?>">
      <span class="sub-label">RW</span><input type="text" name="alamat_agunan_rw" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_agunan_rw', $p?->alamat_agunan_rw)); ?>">
      <span class="sub-label">Kel</span><input type="text" name="alamat_agunan_kel" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_agunan_kel', $p?->alamat_agunan_kel)); ?>">
      <span class="sub-label">Kec</span><input type="text" name="alamat_agunan_kec" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_agunan_kec', $p?->alamat_agunan_kec)); ?>">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_agunan_kota_kab" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_agunan_kota_kab', $p?->alamat_agunan_kota_kab)); ?>">
      <span class="sub-label">Prov</span><input type="text" name="alamat_agunan_prov" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_agunan_prov', $p?->alamat_agunan_prov)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldCertCondition')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="kondisi_sertifikat" value="Dikuasai Penjual" <?php if(old('kondisi_sertifikat', $p?->kondisi_sertifikat) === 'Dikuasai Penjual'): echo 'checked'; endif; ?>> Dikuasai Penjual</label>
        <label><input type="radio" name="kondisi_sertifikat" value="Diagunkan di bank lain" <?php if(old('kondisi_sertifikat', $p?->kondisi_sertifikat) === 'Diagunkan di bank lain'): echo 'checked'; endif; ?>> Diagunkan di bank lain</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldCertOwnerRelation')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Milik Sendiri" <?php if(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Milik Sendiri'): echo 'checked'; endif; ?>> Milik Sendiri</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Pasangan" <?php if(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Pasangan'): echo 'checked'; endif; ?>> Pasangan</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Orangtua" <?php if(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Orangtua'): echo 'checked'; endif; ?>> Orangtua</label>
        <label><input type="radio" name="hub_pemilik_sertifikat_dgn_nasabah" value="Mertua" <?php if(old('hub_pemilik_sertifikat_dgn_nasabah', $p?->hub_pemilik_sertifikat_dgn_nasabah) === 'Mertua'): echo 'checked'; endif; ?>> Mertua</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldDeveloperNpwp')); ?></span>
      <input type="text" name="npwp_developer" class="field-line" placeholder="________________" value="<?php echo e(old('npwp_developer', $p?->npwp_developer)); ?>">
    </div>

    
    <div class="section-title"><?php echo e(__('form.domicileData')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldSpouseEducation')); ?></span>
      <select name="pendidikan_pasangan" class="select-line">
        <option value=""><?php echo e(__('form.select')); ?></option>
        <?php $__currentLoopData = ['Tidak Sekolah','SD','SMP','SMA','D1','D2','D3','S1','S2','S3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($opt); ?>" <?php if(old('pendidikan_pasangan', $p?->pendidikan_pasangan) === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldAddressDomicile')); ?></span>
      <label class="checkbox-inline">
        <input type="checkbox" name="alamat_domisili_pemohon_mode" value="1" class="domisili-mode-check" data-mode="pemohon" <?php if((bool) old('alamat_domisili_pemohon_mode', (bool) $p?->alamat_domisili_pemohon_mode)): echo 'checked'; endif; ?>> <?php echo e(__('form.sameAsKtp')); ?>

      </label>
    </div>
    <div class="field-row">
      <div class="field-line" style="flex:1;">
        <textarea name="alamat_domisili_pemohon" class="field-textarea" rows="2" placeholder="________________________________________" style="width:100%;" data-ktp="alamat_ktp_pemohon"><?php echo e(old('alamat_domisili_pemohon', $p?->alamat_domisili_pemohon)); ?></textarea>
      </div>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_domisili_pemohon_rt" class="sub-line" style="width:40px;" data-ktp="rt_ktp" value="<?php echo e(old('alamat_domisili_pemohon_rt', $p?->alamat_domisili_pemohon_rt)); ?>">
      <span class="sub-label">RW</span><input type="text" name="alamat_domisili_pemohon_rw" class="sub-line" style="width:40px;" data-ktp="rw_ktp" value="<?php echo e(old('alamat_domisili_pemohon_rw', $p?->alamat_domisili_pemohon_rw)); ?>">
      <span class="sub-label">Kel</span><input type="text" name="alamat_domisili_pemohon_kel" class="sub-line" style="width:100px;" data-ktp="kelurahan_ktp" value="<?php echo e(old('alamat_domisili_pemohon_kel', $p?->alamat_domisili_pemohon_kel)); ?>">
      <span class="sub-label">Kec</span><input type="text" name="alamat_domisili_pemohon_kec" class="sub-line" style="width:100px;" data-ktp="kecamatan_ktp" value="<?php echo e(old('alamat_domisili_pemohon_kec', $p?->alamat_domisili_pemohon_kec)); ?>">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_domisili_pemohon_kota_kab" class="sub-line" style="width:100px;" data-ktp="kota_kab_ktp" value="<?php echo e(old('alamat_domisili_pemohon_kota_kab', $p?->alamat_domisili_pemohon_kota_kab)); ?>">
      <span class="sub-label">Prov</span><input type="text" name="alamat_domisili_pemohon_prov" class="sub-line" style="width:80px;" data-ktp="provinsi_ktp" value="<?php echo e(old('alamat_domisili_pemohon_prov', $p?->alamat_domisili_pemohon_prov)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldAddressDomicileSpouse')); ?></span>
      <select name="alamat_domisili_pasangan_mode" class="select-line" style="max-width:220px;">
        <option value=""><?php echo e(__('form.select')); ?></option>
        <option value="sama dengan KTP" <?php if(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'sama dengan KTP'): echo 'selected'; endif; ?>><?php echo e(__('form.sameAsKtp')); ?></option>
        <option value="sama dengan Pemohon" <?php if(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'sama dengan Pemohon'): echo 'selected'; endif; ?>><?php echo e(__('form.sameAsApplicant')); ?></option>
        <option value="Lainnya" <?php if(old('alamat_domisili_pasangan_mode', $p?->alamat_domisili_pasangan_mode) === 'Lainnya'): echo 'selected'; endif; ?>><?php echo e(__('form.others')); ?></option>
      </select>
    </div>
    <div class="field-row">
      <textarea name="alamat_domisili_pasangan" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1; margin-left:146px;"><?php echo e(old('alamat_domisili_pasangan', $p?->alamat_domisili_pasangan)); ?></textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_domisili_pasangan_rt" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_domisili_pasangan_rt', $p?->alamat_domisili_pasangan_rt)); ?>">
      <span class="sub-label">RW</span><input type="text" name="alamat_domisili_pasangan_rw" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_domisili_pasangan_rw', $p?->alamat_domisili_pasangan_rw)); ?>">
      <span class="sub-label">Kel</span><input type="text" name="alamat_domisili_pasangan_kel" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_domisili_pasangan_kel', $p?->alamat_domisili_pasangan_kel)); ?>">
      <span class="sub-label">Kec</span><input type="text" name="alamat_domisili_pasangan_kec" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_domisili_pasangan_kec', $p?->alamat_domisili_pasangan_kec)); ?>">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_domisili_pasangan_kota_kab" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_domisili_pasangan_kota_kab', $p?->alamat_domisili_pasangan_kota_kab)); ?>">
      <span class="sub-label">Prov</span><input type="text" name="alamat_domisili_pasangan_prov" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_domisili_pasangan_prov', $p?->alamat_domisili_pasangan_prov)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldBillingAddress')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="alamat_penagihan" value="Rumah" <?php if(old('alamat_penagihan', $p?->alamat_penagihan) === 'Rumah'): echo 'checked'; endif; ?>> Rumah</label>
        <label><input type="radio" name="alamat_penagihan" value="Kantor" <?php if(old('alamat_penagihan', $p?->alamat_penagihan) === 'Kantor'): echo 'checked'; endif; ?>> Kantor</label>
        <label><input type="radio" name="alamat_penagihan" value="Agunan" <?php if(old('alamat_penagihan', $p?->alamat_penagihan) === 'Agunan'): echo 'checked'; endif; ?>> Agunan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldNotification')); ?></span>
      <div class="checkbox-group">
        <label><input type="checkbox" name="notif_whatsapp" value="1" <?php if((bool) old('notif_whatsapp', (bool) $p?->notif_whatsapp)): echo 'checked'; endif; ?>> WhatsApp</label>
        <label><input type="checkbox" name="notif_sms" value="1" <?php if((bool) old('notif_sms', (bool) $p?->notif_sms)): echo 'checked'; endif; ?>> SMS</label>
        <label><input type="checkbox" name="notif_email" value="1" <?php if((bool) old('notif_email', (bool) $p?->notif_email)): echo 'checked'; endif; ?>> Email</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldCorrespondenceAddress')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="alamat_korespondensi" value="Kantor" <?php if(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Kantor'): echo 'checked'; endif; ?>> Kantor</label>
        <label><input type="radio" name="alamat_korespondensi" value="Tempat Tinggal/Domisili" <?php if(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Tempat Tinggal/Domisili'): echo 'checked'; endif; ?>> Tempat Tinggal/Domisili</label>
        <label><input type="radio" name="alamat_korespondensi" value="Sesuai KTP" <?php if(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Sesuai KTP'): echo 'checked'; endif; ?>> Sesuai KTP</label>
        <label><input type="radio" name="alamat_korespondensi" value="Agunan" <?php if(old('alamat_korespondensi', $p?->alamat_korespondensi) === 'Agunan'): echo 'checked'; endif; ?>> Agunan</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldHouseStatus')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="status_rumah_tinggal" value="Milik Sendiri" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Milik Sendiri'): echo 'checked'; endif; ?>> Milik Sendiri</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Milik Keluarga" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Milik Keluarga'): echo 'checked'; endif; ?>> Milik Keluarga</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Rumah Dinas" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Rumah Dinas'): echo 'checked'; endif; ?>> Rumah Dinas</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Kost" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Kost'): echo 'checked'; endif; ?>> Kost</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Angsuran KPR" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Angsuran KPR'): echo 'checked'; endif; ?>> Angsuran KPR</label>
        <label><input type="radio" name="status_rumah_tinggal" value="Sewa/Kontrak" <?php if(old('status_rumah_tinggal', $p?->status_rumah_tinggal) === 'Sewa/Kontrak'): echo 'checked'; endif; ?>> Sewa/Kontrak</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldStayDuration')); ?></span>
      <input type="number" name="lama_tinggal_tahun" class="field-line" style="max-width:80px;" placeholder="___" value="<?php echo e(old('lama_tinggal_tahun', $p?->lama_tinggal_tahun)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldHouseMortgaged')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="rumah_tinggal_dijaminkan" value="Ya" <?php if(old('rumah_tinggal_dijaminkan', $p?->rumah_tinggal_dijaminkan) === 'Ya'): echo 'checked'; endif; ?>> <?php echo e(__('form.yes')); ?></label>
        <label><input type="radio" name="rumah_tinggal_dijaminkan" value="Tidak" <?php if(old('rumah_tinggal_dijaminkan', $p?->rumah_tinggal_dijaminkan) === 'Tidak'): echo 'checked'; endif; ?>> <?php echo e(__('form.no')); ?></label>
      </div>
    </div>

    
    <div class="section-title"><?php echo e(__('form.nonHouseholdFamily')); ?></div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldName')); ?></span>
      <input type="text" name="nama_keluarga_darurat" class="field-line" placeholder="________________" value="<?php echo e(old('nama_keluarga_darurat', $p?->nama_keluarga_darurat)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.emailLabel')); ?></span>
      <input type="email" name="email_keluarga_darurat" class="field-line" placeholder="________________" value="<?php echo e(old('email_keluarga_darurat', $p?->email_keluarga_darurat)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldRelation')); ?></span>
      <div class="radio-group">
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Orang Tua" <?php if(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Orang Tua'): echo 'checked'; endif; ?>> Orang Tua</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Saudara Orang Tua" <?php if(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Saudara Orang Tua'): echo 'checked'; endif; ?>> Saudara Orang Tua</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Kakak / Adik" <?php if(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Kakak / Adik'): echo 'checked'; endif; ?>> Kakak / Adik</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Sepupu" <?php if(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Sepupu'): echo 'checked'; endif; ?>> Sepupu</label>
        <label><input type="radio" name="hubungan_dgn_nasabah" value="Anak" <?php if(old('hubungan_dgn_nasabah', $p?->hubungan_dgn_nasabah) === 'Anak'): echo 'checked'; endif; ?>> Anak</label>
      </div>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldFullAddress')); ?></span>
      <textarea name="alamat_keluarga_darurat" class="field-textarea" rows="2" placeholder="________________________________________" style="flex:1;"><?php echo e(old('alamat_keluarga_darurat', $p?->alamat_keluarga_darurat)); ?></textarea>
    </div>
    <div class="field-inline-group" style="margin-left:146px;">
      <span class="sub-label">RT</span><input type="text" name="alamat_keluarga_darurat_rt" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_keluarga_darurat_rt', $p?->alamat_keluarga_darurat_rt)); ?>">
      <span class="sub-label">RW</span><input type="text" name="alamat_keluarga_darurat_rw" class="sub-line" style="width:40px;" value="<?php echo e(old('alamat_keluarga_darurat_rw', $p?->alamat_keluarga_darurat_rw)); ?>">
      <span class="sub-label">Kel</span><input type="text" name="alamat_keluarga_darurat_kel" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_keluarga_darurat_kel', $p?->alamat_keluarga_darurat_kel)); ?>">
      <span class="sub-label">Kec</span><input type="text" name="alamat_keluarga_darurat_kec" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_keluarga_darurat_kec', $p?->alamat_keluarga_darurat_kec)); ?>">
      <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_keluarga_darurat_kota_kab" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_keluarga_darurat_kota_kab', $p?->alamat_keluarga_darurat_kota_kab)); ?>">
      <span class="sub-label">Prov</span><input type="text" name="alamat_keluarga_darurat_prov" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_keluarga_darurat_prov', $p?->alamat_keluarga_darurat_prov)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldPhoneTelp')); ?></span>
      <input type="text" name="no_hp_keluarga_darurat" class="field-line" placeholder="________________" value="<?php echo e(old('no_hp_keluarga_darurat', $p?->no_hp_keluarga_darurat)); ?>">
    </div>

    
    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
      <div class="lembar-label" style="margin:0;"><?php echo e(__('form.sheet')); ?> 2</div>
    </div>
  </div>
  <div class="page-break"></div>

  
  
  
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1><?php echo e(__('form.title')); ?></h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;"><?php echo e(__('form.sheet3')); ?></div>
      </div>
      <div class="bank-name">
        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    
    <div class="section-title"><?php echo e(__('form.employmentData')); ?></div>
    <table class="form-table">
      <thead>
        <tr>
          <th style="width:22%;"><?php echo e(__('form.paramEmployment')); ?></th>
          <th style="width:39%;"><?php echo e(__('form.applicantEmployment')); ?></th>
          <th style="width:39%;"><?php echo e(__('form.spouseEmployment')); ?></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldJobType')); ?></td>
          <td>
            <div class="radio-group" style="flex-direction:column;gap:2px;">
              <?php $__currentLoopData = ['ASN - PNS/CPNS','ASN - PPPK','ASN - Non PNS','Peg. BUMN/BUMD','Peg. Lembaga Negara','Peg. Swasta','Tenaga Kesehatan','Tenaga Pendidik','Dokter','Bidan','Peg. BSI','Peg. Yayasan','TNI/Polri','Wiraswasta','Notaris','Akuntan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label><input type="radio" name="jenis_pekerjaan_pemohon" value="<?php echo e($opt); ?>" <?php if(old('jenis_pekerjaan_pemohon', $p?->jenis_pekerjaan_pemohon) === $opt): echo 'checked'; endif; ?>> <?php echo e($opt); ?></label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </td>
          <td>
            <div class="radio-group" style="flex-direction:column;gap:2px;">
              <?php $__currentLoopData = ['ASN - PNS/CPNS','ASN - PPPK','ASN - Non PNS','Peg. BUMN/BUMD','Peg. Lembaga Negara','Peg. Swasta','Tenaga Kesehatan','Tenaga Pendidik','Dokter','Bidan','Peg. BSI','Peg. Yayasan','TNI/Polri','Wiraswasta','Notaris','Akuntan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label><input type="radio" name="jenis_pekerjaan_pasangan" value="<?php echo e($opt); ?>" <?php if(old('jenis_pekerjaan_pasangan', $p?->jenis_pekerjaan_pasangan) === $opt): echo 'checked'; endif; ?>> <?php echo e($opt); ?></label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldCompanyName')); ?></td>
          <td><input type="text" name="nama_perusahaan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('nama_perusahaan_pemohon', $p?->nama_perusahaan_pemohon)); ?>"></td>
          <td><input type="text" name="nama_perusahaan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('nama_perusahaan_pasangan', $p?->nama_perusahaan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldParentCompany')); ?></td>
          <td><input type="text" name="perusahaan_induk_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('perusahaan_induk_pemohon', $p?->perusahaan_induk_pemohon)); ?>"></td>
          <td><input type="text" name="perusahaan_induk_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('perusahaan_induk_pasangan', $p?->perusahaan_induk_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldEconomicSector')); ?></td>
          <td><input type="text" name="sektor_ekonomi_industri_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('sektor_ekonomi_industri_pemohon', $p?->sektor_ekonomi_industri_pemohon)); ?>"></td>
          <td><input type="text" name="sektor_ekonomi_industri_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('sektor_ekonomi_industri_pasangan', $p?->sektor_ekonomi_industri_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldRetirementAge')); ?></td>
          <td><input type="number" name="usia_pensiun_pemohon" class="field-line" style="max-width:60px;" placeholder="___" value="<?php echo e(old('usia_pensiun_pemohon', $p?->usia_pensiun_pemohon)); ?>"></td>
          <td><input type="number" name="usia_pensiun_pasangan" class="field-line" style="max-width:60px;" placeholder="___" value="<?php echo e(old('usia_pensiun_pasangan', $p?->usia_pensiun_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldJobStatus')); ?></td>
          <td><input type="text" name="status_pekerjaan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('status_pekerjaan_pemohon', $p?->status_pekerjaan_pemohon)); ?>"></td>
          <td><input type="text" name="status_pekerjaan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('status_pekerjaan_pasangan', $p?->status_pekerjaan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldPosition')); ?></td>
          <td><input type="text" name="jabatan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('jabatan_pemohon', $p?->jabatan_pemohon)); ?>"></td>
          <td><input type="text" name="jabatan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('jabatan_pasangan', $p?->jabatan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldPositionLevel')); ?></td>
          <td><input type="text" name="level_jabatan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('level_jabatan_pemohon', $p?->level_jabatan_pemohon)); ?>"></td>
          <td><input type="text" name="level_jabatan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('level_jabatan_pasangan', $p?->level_jabatan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldBusinessField')); ?></td>
          <td><input type="text" name="bidang_usaha_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('bidang_usaha_pemohon', $p?->bidang_usaha_pemohon)); ?>"></td>
          <td><input type="text" name="bidang_usaha_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('bidang_usaha_pasangan', $p?->bidang_usaha_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldCompanyAddress')); ?></td>
          <td>
            <textarea name="alamat_perusahaan_pemohon" class="field-textarea" rows="2" placeholder="________________________________________"><?php echo e(old('alamat_perusahaan_pemohon', $p?->alamat_perusahaan_pemohon)); ?></textarea>
            <div class="field-inline-group" style="margin-top:4px;">
              <span class="sub-label">Kel</span><input type="text" name="alamat_perusahaan_kel_pemohon" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_kel_pemohon', $p?->alamat_perusahaan_kel_pemohon)); ?>">
              <span class="sub-label">Kec</span><input type="text" name="alamat_perusahaan_kec_pemohon" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_kec_pemohon', $p?->alamat_perusahaan_kec_pemohon)); ?>">
              <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_perusahaan_kota_kab_pemohon" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_perusahaan_kota_kab_pemohon', $p?->alamat_perusahaan_kota_kab_pemohon)); ?>">
              <span class="sub-label">Prov</span><input type="text" name="alamat_perusahaan_prov_pemohon" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_prov_pemohon', $p?->alamat_perusahaan_prov_pemohon)); ?>">
            </div>
          </td>
          <td>
            <textarea name="alamat_perusahaan_pasangan" class="field-textarea" rows="2" placeholder="________________________________________"><?php echo e(old('alamat_perusahaan_pasangan', $p?->alamat_perusahaan_pasangan)); ?></textarea>
            <div class="field-inline-group" style="margin-top:4px;">
              <span class="sub-label">Kel</span><input type="text" name="alamat_perusahaan_kel_pasangan" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_kel_pasangan', $p?->alamat_perusahaan_kel_pasangan)); ?>">
              <span class="sub-label">Kec</span><input type="text" name="alamat_perusahaan_kec_pasangan" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_kec_pasangan', $p?->alamat_perusahaan_kec_pasangan)); ?>">
              <span class="sub-label">Kota/Kab</span><input type="text" name="alamat_perusahaan_kota_kab_pasangan" class="sub-line" style="width:100px;" value="<?php echo e(old('alamat_perusahaan_kota_kab_pasangan', $p?->alamat_perusahaan_kota_kab_pasangan)); ?>">
              <span class="sub-label">Prov</span><input type="text" name="alamat_perusahaan_prov_pasangan" class="sub-line" style="width:80px;" value="<?php echo e(old('alamat_perusahaan_prov_pasangan', $p?->alamat_perusahaan_prov_pasangan)); ?>">
            </div>
          </td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldCompanyPhone')); ?></td>
          <td><input type="text" name="no_telp_perusahaan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('no_telp_perusahaan_pemohon', $p?->no_telp_perusahaan_pemohon)); ?>"></td>
          <td><input type="text" name="no_telp_perusahaan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('no_telp_perusahaan_pasangan', $p?->no_telp_perusahaan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldCompanyEmail')); ?></td>
          <td><input type="email" name="email_perusahaan_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('email_perusahaan_pemohon', $p?->email_perusahaan_pemohon)); ?>"></td>
          <td><input type="email" name="email_perusahaan_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('email_perusahaan_pasangan', $p?->email_perusahaan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldDirectSupervisor')); ?></td>
          <td><input type="text" name="nama_atasan_langsung_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('nama_atasan_langsung_pemohon', $p?->nama_atasan_langsung_pemohon)); ?>"></td>
          <td><input type="text" name="nama_atasan_langsung_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('nama_atasan_langsung_pasangan', $p?->nama_atasan_langsung_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldSupervisorPhone')); ?></td>
          <td><input type="text" name="no_hp_atasan_langsung_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('no_hp_atasan_langsung_pemohon', $p?->no_hp_atasan_langsung_pemohon)); ?>"></td>
          <td><input type="text" name="no_hp_atasan_langsung_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('no_hp_atasan_langsung_pasangan', $p?->no_hp_atasan_langsung_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldWorkStartDate')); ?></td>
          <td><input type="date" name="tgl_mulai_bekerja_pemohon" class="field-line" style="max-width:140px;" value="<?php echo e(old('tgl_mulai_bekerja_pemohon', $p?->tgl_mulai_bekerja_pemohon?->format('Y-m-d'))); ?>"></td>
          <td><input type="date" name="tgl_mulai_bekerja_pasangan" class="field-line" style="max-width:140px;" value="<?php echo e(old('tgl_mulai_bekerja_pasangan', $p?->tgl_mulai_bekerja_pasangan?->format('Y-m-d'))); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldEmployeeCount')); ?></td>
          <td><input type="number" name="jumlah_pegawai_pemohon" class="field-line" style="max-width:80px;" placeholder="___" value="<?php echo e(old('jumlah_pegawai_pemohon', $p?->jumlah_pegawai_pemohon)); ?>"></td>
          <td><input type="number" name="jumlah_pegawai_pasangan" class="field-line" style="max-width:80px;" placeholder="___" value="<?php echo e(old('jumlah_pegawai_pasangan', $p?->jumlah_pegawai_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldYearEstablished')); ?></td>
          <td><input type="number" name="tahun_berdiri_perusahaan_pemohon" class="field-line" style="max-width:80px;" placeholder="____" value="<?php echo e(old('tahun_berdiri_perusahaan_pemohon', $p?->tahun_berdiri_perusahaan_pemohon)); ?>"></td>
          <td><input type="number" name="tahun_berdiri_perusahaan_pasangan" class="field-line" style="max-width:80px;" placeholder="____" value="<?php echo e(old('tahun_berdiri_perusahaan_pasangan', $p?->tahun_berdiri_perusahaan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldMonthlyIncome')); ?></td>
          <td><input type="text" name="penghasilan_per_bulan_pemohon" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('penghasilan_per_bulan_pemohon', $p?->penghasilan_per_bulan_pemohon)); ?>"></td>
          <td><input type="text" name="penghasilan_per_bulan_pasangan" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('penghasilan_per_bulan_pasangan', $p?->penghasilan_per_bulan_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldOtherIncome')); ?></td>
          <td><input type="text" name="penghasilan_lainnya_pemohon" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('penghasilan_lainnya_pemohon', $p?->penghasilan_lainnya_pemohon)); ?>"></td>
          <td><input type="text" name="penghasilan_lainnya_pasangan" class="field-line" placeholder="Rp _________________" value="<?php echo e(old('penghasilan_lainnya_pasangan', $p?->penghasilan_lainnya_pasangan)); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight:700;"><?php echo e(__('form.fieldWorkExperience')); ?></td>
          <td><input type="text" name="pengalaman_kerja_tempat_lain_pemohon" class="field-line" placeholder="________________" value="<?php echo e(old('pengalaman_kerja_tempat_lain_pemohon', $p?->pengalaman_kerja_tempat_lain_pemohon)); ?>"></td>
          <td><input type="text" name="pengalaman_kerja_tempat_lain_pasangan" class="field-line" placeholder="________________" value="<?php echo e(old('pengalaman_kerja_tempat_lain_pasangan', $p?->pengalaman_kerja_tempat_lain_pasangan)); ?>"></td>
        </tr>
      </tbody>
    </table>

    
    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #999;padding-top:10px;margin-top:16px;">
      <div class="lembar-label" style="margin:0;"><?php echo e(__('form.sheet')); ?> 3</div>
    </div>
  </div>
  <div class="page-break"></div>

  
  
  
  <div class="form-paper">
    <div class="form-header">
      <div>
        <h1><?php echo e(__('form.title')); ?></h1>
        <div style="font-size:8pt;color:#666;margin-top:2px;"><?php echo e(__('form.sheet4')); ?></div>
      </div>
      <div class="bank-name">
        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI">
        <span>BSI<br>BANK SYARIAH INDONESIA</span>
      </div>
    </div>

    
    <div class="section-title"><?php echo e(__('form.bankRelated')); ?></div>
    <div class="radio-group" style="flex-direction:column;gap:6px;margin-bottom:10px;">
      <label><input type="radio" name="status_hubungan_pihak_terkait" value="0" <?php if((int) old('status_hubungan_pihak_terkait', (int) $p?->status_hubungan_pihak_terkait) === 0): echo 'checked'; endif; ?>> <?php echo e(__('form.noRelatedParty')); ?></label>
      <label><input type="radio" name="status_hubungan_pihak_terkait" value="1" <?php if((int) old('status_hubungan_pihak_terkait', (int) $p?->status_hubungan_pihak_terkait) === 1): echo 'checked'; endif; ?>> <?php echo e(__('form.hasRelatedParty')); ?></label>
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.fieldName')); ?></span>
      <input type="text" name="nama_pihak_terkait_bsi" class="field-line" placeholder="________________" value="<?php echo e(old('nama_pihak_terkait_bsi', $p?->nama_pihak_terkait_bsi)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.positionLabel')); ?></span>
      <input type="text" name="jabatan_pihak_terkait_bsi" class="field-line" placeholder="________________" value="<?php echo e(old('jabatan_pihak_terkait_bsi', $p?->jabatan_pihak_terkait_bsi)); ?>">
    </div>
    <div class="field-row">
      <span class="field-label"><?php echo e(__('form.familyRelation')); ?></span>
      <input type="text" name="hubungan_keluarga_pihak_terkait" class="field-line" placeholder="________________" value="<?php echo e(old('hubungan_keluarga_pihak_terkait', $p?->hubungan_keluarga_pihak_terkait)); ?>">
    </div>

    
    <div class="section-title"><?php echo e(__('form.dataConsent')); ?></div>

    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>1. <?php echo e(__('form.consentAccess')); ?></strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_1_akses_layanan" value="Setuju" <?php if(old('consent_poin_1_akses_layanan', $p?->consent_poin_1_akses_layanan) === 'Setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.agree')); ?></label>
        <label><input type="radio" name="consent_poin_1_akses_layanan" value="Tidak setuju" <?php if(old('consent_poin_1_akses_layanan', $p?->consent_poin_1_akses_layanan) === 'Tidak setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.disagree')); ?></label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>2. <?php echo e(__('form.consentRoutine')); ?></strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_2_info_rutin" value="Setuju" <?php if(old('consent_poin_2_info_rutin', $p?->consent_poin_2_info_rutin) === 'Setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.agree')); ?></label>
        <label><input type="radio" name="consent_poin_2_info_rutin" value="Tidak setuju" <?php if(old('consent_poin_2_info_rutin', $p?->consent_poin_2_info_rutin) === 'Tidak setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.disagree')); ?></label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>3. <?php echo e(__('form.consentPersonalization')); ?></strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_3_personalisasi" value="Setuju" <?php if(old('consent_poin_3_personalisasi', $p?->consent_poin_3_personalisasi) === 'Setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.agree')); ?></label>
        <label><input type="radio" name="consent_poin_3_personalisasi" value="Tidak setuju" <?php if(old('consent_poin_3_personalisasi', $p?->consent_poin_3_personalisasi) === 'Tidak setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.disagree')); ?></label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:8px;">
      <strong>4. <?php echo e(__('form.consentThirdParty')); ?></strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_4_bagikan_pihak_ketiga" value="Setuju" <?php if(old('consent_poin_4_bagikan_pihak_ketiga', $p?->consent_poin_4_bagikan_pihak_ketiga) === 'Setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.agree')); ?></label>
        <label><input type="radio" name="consent_poin_4_bagikan_pihak_ketiga" value="Tidak setuju" <?php if(old('consent_poin_4_bagikan_pihak_ketiga', $p?->consent_poin_4_bagikan_pihak_ketiga) === 'Tidak setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.disagree')); ?></label>
      </div>
    </div>
    <div style="font-size:8pt;color:#333;margin-bottom:10px;">
      <strong>5. <?php echo e(__('form.consentBiometric')); ?></strong>
      <div class="radio-group" style="margin-left:20px;">
        <label><input type="radio" name="consent_poin_5_data_biometrik" value="Setuju" <?php if(old('consent_poin_5_data_biometrik', $p?->consent_poin_5_data_biometrik) === 'Setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.agree')); ?></label>
        <label><input type="radio" name="consent_poin_5_data_biometrik" value="Tidak setuju" <?php if(old('consent_poin_5_data_biometrik', $p?->consent_poin_5_data_biometrik) === 'Tidak setuju'): echo 'checked'; endif; ?>> <?php echo e(__('form.disagree')); ?></label>
      </div>
    </div>

    <div style="margin:10px 0;">
      <label style="display:inline-flex;align-items:center;gap:6px;font-size:8.5pt;cursor:pointer;">
        <input type="checkbox" name="consent_proses_data_pribadi" value="1" <?php if((bool) old('consent_proses_data_pribadi', (bool) $p?->consent_proses_data_pribadi)): echo 'checked'; endif; ?>>
        <?php echo e(__('form.consentPersonalData')); ?>

      </label>
    </div>

    
    <div class="section-title"><?php echo e(__('form.dataUsage')); ?></div>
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

    
    <div style="border-top:1px solid #999;padding-top:10px;margin-top:16px;">
      <div style="font-weight:700;font-size:8.5pt;margin-bottom:8px;"><?php echo e(__('form.bankAware')); ?>:</div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.markerMarketingInt')); ?></span><input type="text" name="kode_marketing_int" class="field-line" data-ref="kode_marketing_int" value="<?php echo e(old('kode_marketing_int', $p?->kode_marketing_int)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.markerMarketingRef')); ?></span><input type="text" name="kode_marketing_ref" class="field-line" data-ref="kode_marketing_ref" value="<?php echo e(old('kode_marketing_ref', $p?->kode_marketing_ref)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.branchBookkeeping')); ?></span><input type="text" name="cabang_pembukuan" class="field-line" style="max-width:200px;" data-ref="cabang_pembukuan" value="<?php echo e(old('cabang_pembukuan', $p?->cabang_pembukuan)); ?>"></div>
      <div class="field-row"><span class="field-label" style="min-width:180px;"><?php echo e(__('form.bankAware')); ?></span><input type="text" name="petugas_bank_mengetahui" class="field-line" value="<?php echo e(old('petugas_bank_mengetahui', $p?->petugas_bank_mengetahui)); ?>"></div>
    </div>
    <div class="bank-only"><?php echo e(__('form.filledByBank')); ?></div>
    <div class="lembar-label"><?php echo e(__('form.sheet')); ?> 4</div>
  </div>
  <div class="page-break"></div>

  
  
  
  <?php if (! ($readonly)): ?>
  <div class="no-print" style="max-width:210mm;margin:0 auto;padding:0 25mm;">
    <div class="card mb-4 p-4">
      <label for="user_id" class="mb-1.5 block text-sm font-semibold text-text-primary"><?php echo e(__('pengajuan.linkNasabah')); ?></label>
      <select name="user_id" id="user_id" class="form-input">
        <option value="">-- <?php echo e(__('pengajuan.linkNasabahAuto')); ?> --</option>
        <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->id); ?>" data-name="<?php echo e($u->name); ?>" data-email="<?php echo e($u->email); ?>" data-nik="<?php echo e($u->nik); ?>" <?php if((string) old('user_id', $p?->user_id) === (string) $u->id): echo 'selected'; endif; ?>>
            <?php echo e($u->name); ?>

            <?php if($u->nik): ?> (<?php echo e($u->nik); ?>) <?php endif; ?>
            <?php if($u->email): ?> - <?php echo e($u->email); ?> <?php endif; ?>
          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <p class="mt-1.5 text-xs text-text-muted"><?php echo e(__('pengajuan.linkNasabahHint')); ?></p>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:12px;align-items:center;padding:20px 0;">
      <p class="me-auto text-xs text-text-muted"><?php echo e(__('pengajuan.saveAnyHint')); ?></p>
      <a href="<?php echo e(route('admin.pengajuan.index')); ?>" class="btn-outline"><i class="bi bi-x-lg"></i> <?php echo e(__('common.cancel')); ?></a>
      <button type="submit" class="btn-primary"><i class="bi bi-check-lg"></i> <?php echo e(__('form.saveForm')); ?></button>
    </div>
  </div>
  <?php endif; ?>

<?php if($readonly): ?></fieldset><?php else: ?></form><?php endif; ?>

<?php if (! ($readonly)): ?>
<?php $__env->startPush('scripts'); ?>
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

  const url = <?php echo json_encode(route('admin.pengajuan.cariNasabah'), 15, 512) ?>;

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
          if (status) status.textContent = <?php echo json_encode(__('form.noRekeningFound'), 15, 512) ?>;
        } else if (status) {
          status.textContent = <?php echo json_encode(__('form.noRekeningNotFound'), 15, 512) ?>;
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
  const prefill = <?php echo json_encode($prefill, 15, 512) ?>;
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
<?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\pengajuan\_form.blade.php ENDPATH**/ ?>