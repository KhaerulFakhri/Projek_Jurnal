<?php $__env->startSection('title', __('menu.profile') . ' - ' . auth()->user()->name); ?>

<?php
    $user = auth()->user();
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.profile')],
    ];
    $initials = strtoupper(substr($user->name, 0, 1) . (str_contains($user->name, ' ') ? substr(strrchr($user->name, ' '), 1, 1) : ''));
    $isActive = $user->isActive();
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('menu.profile'),'subtitle' => __('profile.manageDesc'),'icon' => 'bi-person-gear','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('menu.profile')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('profile.manageDesc')),'icon' => 'bi-person-gear','color' => 'green']); ?>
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

<div class="grid gap-6 lg:grid-cols-3">

    
    <div class="card reveal in-view overflow-hidden p-0 lg:col-span-1 self-start">
        <div class="relative overflow-hidden bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 px-6 pb-10 pt-6 text-bsi-dark-950">
            <span class="pointer-events-none absolute -right-6 -top-8 h-28 w-28 rounded-full bg-white/20 blur-2xl" aria-hidden="true"></span>
            <span class="relative flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white/30 shadow-md ring-1 ring-white/40">
                <?php if(trim((string) $user->foto_profil) !== ''): ?>
                    <img src="<?php echo e(route('foto.profil', $user)); ?>" alt="<?php echo e($user->name); ?>" class="h-full w-full object-cover">
                <?php else: ?>
                    <span class="text-lg font-extrabold"><?php echo e($initials); ?></span>
                <?php endif; ?>
            </span>
            <p class="mt-3 text-lg font-extrabold leading-tight"><?php echo e($user->name); ?></p>
            <p class="text-xs font-medium text-bsi-dark-950/70"><?php echo e($user->role?->label ?? '-'); ?></p>
        </div>
        <div class="space-y-4 px-6 py-5">
            <div class="flex items-center justify-between gap-3">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-shield-check text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary"><?php echo e(__('profile.status')); ?></span>
                </span>
                <span class="badge <?php echo e($isActive ? 'badge-success' : 'badge-danger'); ?>">
                    <?php echo e($isActive ? __('users.active') : __('profile.statusInactive')); ?>

                </span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-calendar-event text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary"><?php echo e(__('profile.memberSince')); ?></span>
                </span>
                <span class="text-sm font-semibold text-text-primary tabular-nums"><?php echo e($user->created_at?->format('d M Y') ?? '-'); ?></span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-envelope text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary"><?php echo e(__('profile.email')); ?></span>
                </span>
                <span class="min-w-0 truncate text-sm font-semibold text-text-primary"><?php echo e($user->email); ?></span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-bank text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary"><?php echo e(__('profile.noRekening')); ?></span>
                </span>
                <span class="min-w-0 truncate text-sm font-semibold tabular-nums text-text-primary"><?php echo e($user->no_rekening ?: '-'); ?></span>
            </div>

            <div class="rounded-xl border border-info-border bg-info-bg/50 p-3.5">
                <p class="flex items-start gap-2 text-xs leading-relaxed text-text-secondary">
                    <i class="bi bi-info-circle mt-0.5 shrink-0 text-info-text" aria-hidden="true"></i>
                    <?php echo e(__('profile.rekeningDesc')); ?>

                </p>
            </div>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('nasabah.profile.update')); ?>" enctype="multipart/form-data" class="card reveal in-view overflow-hidden p-0 lg:col-span-2">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="card-header">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-md"><i class="bi bi-person-check"></i></span>
                <div>
                    <h3 class="font-bold"><?php echo e(__('profile.personalInfo')); ?></h3>
                    <p class="text-xs text-text-muted"><?php echo e(__('profile.personalInfoDesc')); ?></p>
                </div>
            </div>
        </div>

        <div class="space-y-7 px-6 py-6">

            
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-person-vcard text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    <?php echo e(__('profile.identitySection')); ?>

                </h4>

                <div class="mb-6 rounded-xl border border-border-subtle bg-surface-weak p-4">
                    <?php echo $__env->make('partials.profil-foto', ['user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-2 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.fullName')); ?></label>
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
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.email')); ?></label>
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
                        <div class="relative">
                            <input type="text" name="nik" id="nik" value="<?php echo e(old('nik', $user->nik)); ?>" class="form-input w-full bg-surface-weak pr-9 text-text-muted" disabled>
                            <i class="bi bi-lock-fill pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-text-faint" aria-hidden="true"></i>
                        </div>
                        <p class="mt-1 text-xs text-text-muted"><?php echo e(__('profile.nikLocked')); ?></p>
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
            </section>

            
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-geo-alt text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    <?php echo e(__('profile.addressSection')); ?>

                </h4>
                <div class="grid gap-5 sm:grid-cols-6">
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

            
            <section>
                <h4 class="mb-1 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-bank text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    <?php echo e(__('profile.rekeningSection')); ?>

                </h4>
                <p class="mb-4 text-xs text-text-muted"><?php echo e(__('profile.identityDesc')); ?></p>
                <div class="grid gap-5 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="no_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('profile.noRekening')); ?></label>
                        <input type="text" name="no_rekening" id="no_rekening" inputmode="numeric" maxlength="50"
                               placeholder="1234567890" value="<?php echo e(old('no_rekening', $user->no_rekening)); ?>"
                               class="form-input w-full tabular-nums <?php $__errorArgs = ['no_rekening'];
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
                               value="<?php echo e(old('atas_nama_rekening', $user->atas_nama_rekening)); ?>"
                               class="form-input w-full <?php $__errorArgs = ['atas_nama_rekening'];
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
                               value="<?php echo e(old('bank_pemb_cair', $user->bank_pemb_cair)); ?>"
                               class="form-input w-full <?php $__errorArgs = ['bank_pemb_cair'];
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

            
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-people text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    <?php echo e(__('profile.spouseSection')); ?>

                </h4>
                <div class="grid gap-5 sm:grid-cols-2">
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
                               value="<?php echo e(old('no_ktp_pasangan', $user->no_ktp_pasangan)); ?>"
                               class="form-input w-full tabular-nums <?php $__errorArgs = ['no_ktp_pasangan'];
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

            
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-briefcase text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    <?php echo e(__('profile.workSection')); ?>

                </h4>
                <div class="grid gap-5 sm:grid-cols-2">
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
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border-subtle px-6 py-4">
            <a href="<?php echo e(route('nasabah.dashboard')); ?>" class="btn-outline"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
            <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> <?php echo e(__('profile.save')); ?></button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\profile.blade.php ENDPATH**/ ?>