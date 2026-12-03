<?php $__env->startSection('title', __('menu.profile') . ' - ' . auth()->user()->name); ?>

<?php
    $user = auth()->user();
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route(auth()->user()->isAdministrasi() ? 'admin.dashboard' : 'branch-manager.dashboard')],
        ['label' => __('menu.profile')],
    ];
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

<div class="mx-auto max-w-3xl space-y-6">

    
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex flex-wrap items-center gap-5 border-b border-border-subtle bg-surface-weak px-6 py-5">
            <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-surface text-2xl font-extrabold text-text-muted ring-1 ring-border-subtle">
                <?php if(trim((string) $user->foto_profil) !== ''): ?>
                    <img src="<?php echo e(route('foto.profil', $user)); ?>" alt="<?php echo e($user->name); ?>" class="h-full w-full object-cover">
                <?php else: ?>
                    <?php echo e(strtoupper(mb_substr($user->name, 0, 1))); ?>

                <?php endif; ?>
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="truncate text-xl font-extrabold text-text-primary"><?php echo e($user->name); ?></h2>
                <p class="text-sm text-text-muted"><?php echo e($user->role?->label ?? '-'); ?></p>
                <p class="mt-1 text-xs text-text-muted"><?php echo e(__('profile.memberSince')); ?>: <?php echo e($user->created_at?->format('d M Y') ?? '-'); ?></p>
            </div>
            <span class="badge <?php echo e($isActive ? 'badge-success' : 'badge-danger'); ?>">
                <?php echo e($isActive ? __('users.active') : __('profile.statusInactive')); ?>

            </span>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-6 py-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e(__('profile.email')); ?></dt>
                <dd class="mt-1 font-medium text-text-primary"><?php echo e($user->email); ?></dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted"><?php echo e(__('table.status')); ?></dt>
                <dd class="mt-1 font-medium text-text-primary"><?php echo e($isActive ? __('users.active') : __('profile.statusInactive')); ?></dd>
            </div>
        </dl>
    </section>

    
    <form method="POST" action="<?php echo e(route('profil.update')); ?>" enctype="multipart/form-data"
          class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-6 py-4">
            <span class="section-number"><i class="bi bi-pencil" aria-hidden="true"></i></span>
            <div>
                <h3 class="font-bold text-text-primary"><?php echo e(__('profile.personalInfo')); ?></h3>
                <p class="text-xs text-text-muted"><?php echo e(__('profile.photoDesc')); ?></p>
            </div>
        </div>

        <div class="space-y-6 px-6 py-6">
            <?php echo $__env->make('partials.profil-foto', ['user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <div class="grid gap-5 sm:grid-cols-2">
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
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border-subtle px-6 py-4">
            <a href="<?php echo e(route(auth()->user()->isAdministrasi() ? 'admin.dashboard' : 'branch-manager.dashboard')); ?>" class="btn-outline"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
            <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> <?php echo e(__('profile.save')); ?></button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\profile\show.blade.php ENDPATH**/ ?>