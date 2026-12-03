<?php $__env->startSection('title', __('menu.kelolaBast')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('bast.title')]]; ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('bast.title'),'subtitle' => __('bast.manageDesc'),'icon' => 'bi-clipboard-check','color' => 'amber','count' => __('bast.totalCount') . ': ' . $bastGroups->total()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.manageDesc')),'icon' => 'bi-clipboard-check','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.totalCount') . ': ' . $bastGroups->total())]); ?>
    <span class="badge badge-secondary"><i class="bi bi-eye"></i> <?php echo e(__('dashboard.readOnly')); ?></span>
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

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-4" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('bast.search')); ?>" class="form-input" aria-label="<?php echo e(__('bast.search')); ?>">
    <select name="bast_status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <option value="complete" <?php if(request('bast_status') === 'complete'): echo 'selected'; endif; ?>><?php echo e(__('bast.statusComplete')); ?></option>
        <option value="partial" <?php if(request('bast_status') === 'partial'): echo 'selected'; endif; ?>><?php echo e(__('bast.statusPartial')); ?></option>
        <option value="empty" <?php if(request('bast_status') === 'empty'): echo 'selected'; endif; ?>><?php echo e(__('bast.statusEmpty')); ?></option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'bast_status'])): ?>
            <a href="<?php echo e(route('branch-manager.bast.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('common.no')); ?></th>
                    <th><?php echo e(__('bast.customerName')); ?></th>
                    <th><?php echo e(__('table.noFormulir')); ?></th>
                    <th class="text-center"><?php echo e(__('bast.progress')); ?></th>
                    <th class="text-center"><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $bastGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $total = $group->total;
                    $complete = $group->complete ?? 0;
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;

                    if ($complete == $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success', 'color' => 'text-success-text', 'bar' => 'bg-success-text'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning', 'color' => 'text-warning-text', 'bar' => 'bg-warning-text'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger', 'color' => 'text-danger-text', 'bar' => 'bg-text-faint'];
                    }
                ?>
                <tr>
                    <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary"><?php echo e(($bastGroups->currentPage() - 1) * $bastGroups->perPage() + $idx + 1); ?></td>
                    <td data-label="<?php echo e(__('bast.customerName')); ?>" class="font-medium text-text-primary"><?php echo e($group->nama_nasabah ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>">
                        <?php if($group->pengajuan_id && isset($noFormulir[$group->pengajuan_id])): ?>
                            <a href="<?php echo e(route('branch-manager.pengajuan.show', $group->pengajuan_id)); ?>" class="font-semibold text-text-primary hover:underline"><?php echo e($noFormulir[$group->pengajuan_id]); ?></a>
                        <?php else: ?>
                            <span class="text-text-faint">-</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('bast.progress')); ?>" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full <?php echo e($bastStatus['bar']); ?> transition-all duration-500" style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums <?php echo e($bastStatus['color']); ?>"><?php echo e($complete); ?>/<?php echo e($total); ?></span>
                        </div>
                    </td>
                    <td data-label="<?php echo e(__('table.status')); ?>" class="text-left md:text-center"><span class="badge <?php echo e($bastStatus['class']); ?>"><?php echo e($bastStatus['label']); ?></span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <?php if($group->first_id): ?>
                                <a href="<?php echo e(route('branch-manager.bast.show', $group->first_id)); ?>" class="btn-outline btn-sm"><i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('bast.empty'),'sub' => strip_tags(__('bast.emptyHint')),'icon' => 'bi-clipboard-x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(strip_tags(__('bast.emptyHint'))),'icon' => 'bi-clipboard-x']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($bastGroups->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\bast\index.blade.php ENDPATH**/ ?>