<?php $__env->startSection('title', __('menu.kelolaBast')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('bast.title')]]; ?>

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
    <a href="<?php echo e(route('admin.bast.pdf', request()->query())); ?>" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="<?php echo e(route('admin.bast.create')); ?>" class="btn-warning btn-sm">
        <i class="bi bi-plus-circle"></i> <?php echo e(__('menu.inputBast')); ?>

    </a>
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
                    $isDraft = (int) $group->is_draft === 1;

                    if ($isDraft) {
                        $bastStatus = ['label' => __('bast.statusDraft'), 'class' => 'badge-secondary', 'color' => 'text-text-muted', 'bar' => 'bg-text-faint'];
                    } elseif ($complete == $total && $total > 0) {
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
                            <a href="<?php echo e(route('admin.pengajuan.show', $group->pengajuan_id)); ?>" class="font-semibold text-text-primary hover:underline"><?php echo e($noFormulir[$group->pengajuan_id]); ?></a>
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
                        <?php if($group->first_id): ?>
                            <div class="flex items-center gap-1.5">
                                <a href="<?php echo e(route('admin.bast.edit', $group->first_id)); ?>" class="btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> <?php echo e(__('common.manage')); ?>

                                </a>
                                <form method="POST" action="<?php echo e(route('admin.bast.destroy', $group->first_id)); ?>" onsubmit="return confirm('<?php echo e(__('bast.confirmDelete')); ?>')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-danger btn-sm" title="<?php echo e(__('common.delete')); ?>"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        <?php endif; ?>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/bast/index.blade.php ENDPATH**/ ?>