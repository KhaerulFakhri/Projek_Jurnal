<?php $__env->startSection('title', __('users.title')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('users.title')]]; ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('users.manageTitle'),'subtitle' => __('users.manageDesc'),'icon' => 'bi-person-gear','color' => 'green','count' => $users->total() . ' ' . __('users.count')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('users.manageTitle')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('users.manageDesc')),'icon' => 'bi-person-gear','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($users->total() . ' ' . __('users.count'))]); ?>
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

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('users.search')); ?>" class="form-input" aria-label="<?php echo e(__('users.search')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.active')); ?></option>
        <option value="tidak_aktif" <?php if(request('status') === 'tidak_aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.deactivate')); ?></option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status'])): ?>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('auth.fullName')); ?></th>
                    <th><?php echo e(__('auth.email')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('auth.fullName')); ?>" class="font-medium text-text-primary"><?php echo e($user->name); ?></td>
                    <td data-label="<?php echo e(__('auth.email')); ?>"><?php echo e($user->email); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <span class="badge <?php echo e($user->status === 'aktif' ? 'badge-success' : 'badge-danger'); ?>">
                            <?php echo e($user->status === 'aktif' ? __('users.active') : __('users.deactivate')); ?>

                        </span>
                    </td>
                    <td class="actions">
                        <form method="POST" action="<?php echo e(route('admin.users.status', $user)); ?>" class="flex items-center gap-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-select text-xs" onchange="this.form.submit()" aria-label="<?php echo e(__('table.status')); ?>">
                                <option value="aktif" <?php if($user->status === 'aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.active')); ?></option>
                                <option value="tidak_aktif" <?php if($user->status === 'tidak_aktif'): echo 'selected'; endif; ?>><?php echo e(__('users.deactivate')); ?></option>
                            </select>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 4,'message' => __('users.empty'),'icon' => 'bi-person']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 4,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('users.empty')),'icon' => 'bi-person']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($users->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\users\index.blade.php ENDPATH**/ ?>