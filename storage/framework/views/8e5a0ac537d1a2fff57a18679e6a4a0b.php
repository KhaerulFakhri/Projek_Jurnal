<?php $__env->startSection('title', $user->name . ' - ' . __('dataNasabah.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title'), 'url' => route('admin.nasabah.index')],
        ['label' => $user->name],
    ];
    $inisial = strtoupper(mb_substr($user->name, 0, 1));
    $punyaFoto = trim((string) $user->foto_profil) !== '';

    $dataDiri = [
        'name' => __('profile.fullName'),
        'nik' => __('profile.nik'),
        'email' => __('profile.email'),
        'no_hp' => __('profile.noHp'),
        'jenis_kelamin' => __('profile.jenisKelamin'),
        'tempat_lahir' => __('profile.tempatLahir'),
        'tanggal_lahir' => __('profile.tanggalLahir'),
    ];
    $alamat = [
        'alamat' => __('profile.alamat'),
        'rt' => __('profile.rt'),
        'rw' => __('profile.rw'),
        'kelurahan' => __('profile.kelurahan'),
        'kecamatan' => __('profile.kecamatan'),
        'kota_kab' => __('profile.kotaKab'),
        'provinsi' => __('profile.provinsi'),
    ];
    $rekening = [
        'no_rekening' => __('profile.noRekening'),
        'atas_nama_rekening' => __('profile.atasNamaRekening'),
        'bank_pemb_cair' => __('profile.bankPembCair'),
    ];
    $pasangan = [
        'nama_pasangan' => __('profile.namaPasangan'),
        'no_ktp_pasangan' => __('profile.noKtpPasangan'),
    ];
    $pekerjaan = [
        'pekerjaan' => __('profile.pekerjaan'),
        'penghasilan_bulanan' => __('profile.penghasilanBulanan'),
    ];
    $nilai = fn (mixed $v) => filled($v) ? $v : '-';
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $user->name,'subtitle' => __('dataNasabah.detailSubtitle'),'icon' => 'bi-person-vcard','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->name),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.detailSubtitle')),'icon' => 'bi-person-vcard','color' => 'green']); ?>
    <a href="<?php echo e(route('admin.nasabah.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('dataNasabah.title')); ?></a>
    <a href="<?php echo e(route('admin.nasabah.edit', $user)); ?>" class="btn-primary btn-sm"><i class="bi bi-pencil"></i> <?php echo e(__('pengajuan.edit')); ?></a>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>


<div class="card reveal in-view overflow-hidden p-0">
    <div class="flex flex-wrap items-center gap-5 px-6 py-5">
        <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-surface-weak text-2xl font-extrabold text-text-muted ring-1 ring-border-subtle">
            <?php if($punyaFoto): ?>
                <img src="<?php echo e(route('foto.profil', $user)); ?>" alt="<?php echo e($user->name); ?>" class="h-full w-full object-cover">
            <?php else: ?>
                <?php echo e($inisial); ?>

            <?php endif; ?>
        </span>
        <div class="min-w-0 flex-1">
            <h2 class="truncate text-xl font-extrabold text-text-primary"><?php echo e($user->name); ?></h2>
            <p class="text-sm text-text-muted"><?php echo e($user->email); ?></p>
            <p class="mt-1 text-xs text-text-muted">
                <?php echo e(__('profile.memberSince')); ?>: <?php echo e($user->created_at?->format('d M Y') ?? '-'); ?>

            </p>
        </div>
        <span class="badge <?php echo e($user->status === 'aktif' ? 'badge-success' : 'badge-danger'); ?>">
            <?php echo e($user->status === 'aktif' ? __('users.active') : __('users.deactivate')); ?>

        </span>
    </div>
</div>

<div class="mt-6 space-y-6">
    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">1</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.identitySection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionDataDiri')); ?></p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            <?php $__currentLoopData = $dataDiri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e($label); ?></dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums"><?php echo e($nilai($user->{$field})); ?></dd>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </section>

    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">2</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.addressSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionAlamat')); ?></p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            <?php $__currentLoopData = $alamat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e($label); ?></dt>
                    <dd class="mt-1 font-medium text-text-primary"><?php echo e($nilai($user->{$field})); ?></dd>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </section>

    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">3</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.rekeningSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionRekening')); ?></p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            <?php $__currentLoopData = $rekening; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e($label); ?></dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums"><?php echo e($nilai($user->{$field})); ?></dd>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </section>

    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">4</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.spouseSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionPasangan')); ?></p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            <?php $__currentLoopData = $pasangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e($label); ?></dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums"><?php echo e($nilai($user->{$field})); ?></dd>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </section>

    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">5</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.workSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionPekerjaan')); ?></p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            <?php $__currentLoopData = $pekerjaan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e($label); ?></dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums">
                        <?php if($field === 'penghasilan_bulanan' && filled($user->penghasilan_bulanan)): ?>
                            Rp <?php echo e(number_format((float) $user->penghasilan_bulanan, 0, ',', '.')); ?>

                        <?php else: ?>
                            <?php echo e($nilai($user->{$field})); ?>

                        <?php endif; ?>
                    </dd>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\nasabah\show.blade.php ENDPATH**/ ?>