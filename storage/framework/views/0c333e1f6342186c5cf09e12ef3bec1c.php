<?php $__env->startSection('title', __('pengajuan.edit') . ' - ' . $user->name); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title'), 'url' => route('admin.nasabah.index')],
        ['label' => $user->name, 'url' => route('admin.nasabah.show', $user)],
        ['label' => __('pengajuan.edit')],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('dataNasabah.editTitle'),'subtitle' => $user->name,'icon' => 'bi-pencil-square','color' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.editTitle')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->name),'icon' => 'bi-pencil-square','color' => 'amber']); ?>
    <a href="<?php echo e(route('admin.nasabah.show', $user)); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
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

<form method="POST" action="<?php echo e(route('admin.nasabah.update', $user)); ?>" enctype="multipart/form-data"
      class="mx-auto max-w-3xl space-y-6">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">1</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.identitySection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionDataDiri')); ?></p>
            </div>
        </div>
        <div class="space-y-5 px-5 py-5">
            <?php echo $__env->make('partials.profil-foto', ['user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.fullName')); ?> <span class="text-danger-text">*</span></label>
                    <input type="text" name="name" id="name" value="<?php echo e(old('name', $user->name)); ?>" class="form-input w-full <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.email')); ?> <span class="text-danger-text">*</span></label>
                    <input type="email" name="email" id="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-input w-full <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="nik" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.nik')); ?></label>
                    <input type="text" name="nik" id="nik" inputmode="numeric" maxlength="16" value="<?php echo e(old('nik', $user->nik)); ?>" class="form-input w-full tabular-nums <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <p class="mt-1 text-xs text-text-muted"><?php echo e(__('dataNasabah.nikFormat')); ?></p>
                    <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.noHp')); ?></label>
                    <input type="text" name="no_hp" id="no_hp" inputmode="tel" value="<?php echo e(old('no_hp', $user->no_hp)); ?>" class="form-input w-full <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="jenis_kelamin" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.jenisKelamin')); ?></label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select w-full <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <option value="">-- <?php echo e(__('form.select')); ?> --</option>
                        <option value="Laki-laki" <?php if(old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki'): echo 'selected'; endif; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if(old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan'): echo 'selected'; endif; ?>>Perempuan</option>
                    </select>
                    <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="tanggal_lahir" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.tanggalLahir')); ?></label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo e(old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d'))); ?>" class="form-input w-full <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="sm:col-span-2">
                    <label for="tempat_lahir" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.tempatLahir')); ?></label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo e(old('tempat_lahir', $user->tempat_lahir)); ?>" class="form-input w-full <?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">2</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.addressSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionAlamat')); ?></p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-6">
            <div class="sm:col-span-6">
                <label for="alamat" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.alamat')); ?></label>
                <textarea name="alamat" id="alamat" rows="3" maxlength="1000" class="form-input w-full <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('alamat', $user->alamat)); ?></textarea>
                <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-2">
                <label for="rt" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.rt')); ?></label>
                <input type="text" name="rt" id="rt" maxlength="5" value="<?php echo e(old('rt', $user->rt)); ?>" class="form-input w-full <?php $__errorArgs = ['rt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['rt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-2">
                <label for="rw" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.rw')); ?></label>
                <input type="text" name="rw" id="rw" maxlength="5" value="<?php echo e(old('rw', $user->rw)); ?>" class="form-input w-full <?php $__errorArgs = ['rw'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['rw'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-2">
                <label for="kelurahan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.kelurahan')); ?></label>
                <input type="text" name="kelurahan" id="kelurahan" value="<?php echo e(old('kelurahan', $user->kelurahan)); ?>" class="form-input w-full <?php $__errorArgs = ['kelurahan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['kelurahan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-3">
                <label for="kecamatan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.kecamatan')); ?></label>
                <input type="text" name="kecamatan" id="kecamatan" value="<?php echo e(old('kecamatan', $user->kecamatan)); ?>" class="form-input w-full <?php $__errorArgs = ['kecamatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['kecamatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-3">
                <label for="kota_kab" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.kotaKab')); ?></label>
                <input type="text" name="kota_kab" id="kota_kab" value="<?php echo e(old('kota_kab', $user->kota_kab)); ?>" class="form-input w-full <?php $__errorArgs = ['kota_kab'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['kota_kab'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-6">
                <label for="provinsi" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.provinsi')); ?></label>
                <input type="text" name="provinsi" id="provinsi" value="<?php echo e(old('provinsi', $user->provinsi)); ?>" class="form-input w-full <?php $__errorArgs = ['provinsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['provinsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">3</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.rekeningSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionRekening')); ?></p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-6">
            <div class="sm:col-span-3">
                <label for="no_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.noRekening')); ?></label>
                <input type="text" name="no_rekening" id="no_rekening" inputmode="numeric" maxlength="50" placeholder="1234567890"
                       value="<?php echo e(old('no_rekening', $user->no_rekening)); ?>" class="form-input w-full tabular-nums <?php $__errorArgs = ['no_rekening'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['no_rekening'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-3">
                <label for="atas_nama_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.atasNamaRekening')); ?></label>
                <input type="text" name="atas_nama_rekening" id="atas_nama_rekening" maxlength="255"
                       value="<?php echo e(old('atas_nama_rekening', $user->atas_nama_rekening)); ?>" class="form-input w-full <?php $__errorArgs = ['atas_nama_rekening'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['atas_nama_rekening'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sm:col-span-6">
                <label for="bank_pemb_cair" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.bankPembCair')); ?></label>
                <input type="text" name="bank_pemb_cair" id="bank_pemb_cair" maxlength="255"
                       value="<?php echo e(old('bank_pemb_cair', $user->bank_pemb_cair)); ?>" class="form-input w-full <?php $__errorArgs = ['bank_pemb_cair'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['bank_pemb_cair'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">4</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.spouseSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionPasangan')); ?></p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-2">
            <div>
                <label for="nama_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.namaPasangan')); ?></label>
                <input type="text" name="nama_pasangan" id="nama_pasangan" value="<?php echo e(old('nama_pasangan', $user->nama_pasangan)); ?>" class="form-input w-full <?php $__errorArgs = ['nama_pasangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['nama_pasangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label for="no_ktp_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.noKtpPasangan')); ?></label>
                <input type="text" name="no_ktp_pasangan" id="no_ktp_pasangan" inputmode="numeric" maxlength="16"
                       value="<?php echo e(old('no_ktp_pasangan', $user->no_ktp_pasangan)); ?>" class="form-input w-full tabular-nums <?php $__errorArgs = ['no_ktp_pasangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['no_ktp_pasangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">5</span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.workSection')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('dataNasabah.sectionPekerjaan')); ?></p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-2">
            <div>
                <label for="pekerjaan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.pekerjaan')); ?></label>
                <input type="text" name="pekerjaan" id="pekerjaan" value="<?php echo e(old('pekerjaan', $user->pekerjaan)); ?>" class="form-input w-full <?php $__errorArgs = ['pekerjaan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['pekerjaan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label for="penghasilan_bulanan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.penghasilanBulanan')); ?></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">Rp</span>
                    <input type="number" name="penghasilan_bulanan" id="penghasilan_bulanan" min="0" step="0.01" inputmode="decimal"
                           value="<?php echo e(old('penghasilan_bulanan', $user->penghasilan_bulanan)); ?>"
                           class="form-input w-full pl-9 tabular-nums <?php $__errorArgs = ['penghasilan_bulanan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                </div>
                <?php $__errorArgs = ['penghasilan_bulanan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3 pb-8">
        <a href="<?php echo e(route('admin.nasabah.show', $user)); ?>" class="btn-outline"><i class="bi bi-x-lg"></i> <?php echo e(__('common.cancel')); ?></a>
        <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> <?php echo e(__('profile.save')); ?></button>
    </div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\nasabah\edit.blade.php ENDPATH**/ ?>