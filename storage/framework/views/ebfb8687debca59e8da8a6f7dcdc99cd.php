<?php $__env->startSection('title', __('dataNasabah.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title')],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('dataNasabah.title'),'subtitle' => __('dataNasabah.subtitle'),'icon' => 'bi-people','color' => 'green','count' => $nasabahs->total() . ' ' . __('dataNasabah.count')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.subtitle')),'icon' => 'bi-people','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($nasabahs->total() . ' ' . __('dataNasabah.count'))]); ?>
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

<div class="alert alert-info mb-5 flex items-start gap-3" role="note">
    <i class="bi bi-info-circle mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div>
        <p class="font-semibold"><?php echo e(__('dataNasabah.sourceTitle')); ?></p>
        <p class="text-sm opacity-90"><?php echo e(__('dataNasabah.sourceDesc')); ?></p>
    </div>
</div>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('dataNasabah.search')); ?>" class="form-input" aria-label="<?php echo e(__('dataNasabah.search')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.active')); ?></option>
        <option value="tidak_aktif" <?php if(request('status') === 'tidak_aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.deactivate')); ?></option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status'])): ?>
            <a href="<?php echo e(route('admin.nasabah.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('dataNasabah.nasabah')); ?></th>
                    <th><?php echo e(__('profile.nik')); ?></th>
                    <th><?php echo e(__('profile.noRekening')); ?></th>
                    <th><?php echo e(__('profile.noHp')); ?></th>
                    <th><?php echo e(__('profile.kotaKab')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('dataNasabah.nasabah')); ?>">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-surface-weak text-xs font-bold text-text-muted ring-1 ring-border-subtle">
                                <?php if($n->urlFotoProfil()): ?>
                                    <img src="<?php echo e(route('foto.profil', $n)); ?>" alt="<?php echo e($n->name); ?>" class="h-full w-full object-cover">
                                <?php else: ?>
                                    <?php echo e(strtoupper(substr($n->name, 0, 1))); ?>

                                <?php endif; ?>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-text-primary"><?php echo e($n->name); ?></p>
                                <p class="truncate text-xs text-text-muted"><?php echo e($n->email); ?></p>
                            </div>
                        </div>
                    </td>
                    <td data-label="<?php echo e(__('profile.nik')); ?>" class="tabular-nums"><?php echo e($n->nik ?: '-'); ?></td>
                    <td data-label="<?php echo e(__('profile.noRekening')); ?>" class="tabular-nums"><?php echo e($n->no_rekening ?: '-'); ?></td>
                    <td data-label="<?php echo e(__('profile.noHp')); ?>" class="tabular-nums"><?php echo e($n->no_hp ?: '-'); ?></td>
                    <td data-label="<?php echo e(__('profile.kotaKab')); ?>"><?php echo e($n->kota_kab ?: potongTeks($n->alamat, 25)); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <span class="badge <?php echo e($n->status === 'aktif' ? 'badge-success' : 'badge-danger'); ?>">
                            <?php echo e($n->status === 'aktif' ? __('users.active') : __('users.deactivate')); ?>

                        </span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('admin.nasabah.show', $n)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('common.view')); ?>"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('admin.nasabah.edit', $n)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('pengajuan.edit')); ?>"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 7,'message' => __('dataNasabah.empty'),'sub' => __('dataNasabah.emptySub'),'icon' => 'bi-people']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 7,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dataNasabah.emptySub')),'icon' => 'bi-people']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald1264eb3994796452a71a252a3bad0a1)): ?>
<?php $attributes = $__attributesOriginald1264eb3994796452a71a252a3bad0a1; ?>
<?php unset($__attributesOriginald1264eb3994796452a71a252a3bad0a1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald1264eb3994796452a71a252a3bad0a1)): ?>
<?php $component = $__componentOriginald1264eb3994796452a71a252a3bad0a1; ?>
<?php unset($__componentOriginald1264eb3994796452a71a252a3bad0a1); ?>
<?php endif; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($nasabahs->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/nasabah/index.blade.php ENDPATH**/ ?>