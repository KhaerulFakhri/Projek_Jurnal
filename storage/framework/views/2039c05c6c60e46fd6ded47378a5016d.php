<?php $__env->startSection('title', __('menu.dataBast')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')], ['label' => __('menu.dataBast')]]; ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('bast.title'),'subtitle' => __('nasabah.bastDesc'),'icon' => 'bi-clipboard-check','color' => 'amber','count' => $groups->total() . ' ' . __('common.nasabah')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('nasabah.bastDesc')),'icon' => 'bi-clipboard-check','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($groups->total() . ' ' . __('common.nasabah'))]); ?>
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
                    <th><span class="sr-only"><?php echo e(__('nasabah.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $total = $group->total;
                    $complete = $group->complete ?? 0;
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;
                    $isDraft = (int) $group->is_draft === 1;

                    if ($isDraft) {
                        $bastStatus = ['label' => __('bast.statusDraft'), 'class' => 'badge-secondary'];
                    } elseif ($complete == $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger'];
                    }
                ?>
                <tr>
                    <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary"><?php echo e(($groups->currentPage() - 1) * $groups->perPage() + $idx + 1); ?></td>
                    <td data-label="<?php echo e(__('bast.customerName')); ?>" class="font-medium text-text-primary"><?php echo e($group->nama_nasabah ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>">
                        <?php
                            $firstBast = $group->first_id ? \App\Models\BastDokumen::find($group->first_id) : null;
                            $noBast = $firstBast?->pengajuan?->no_pengajuan;
                        ?>
                        <?php if($noBast): ?>
                            <?php echo e($noBast); ?>

                        <?php else: ?>
                            <span class="text-text-faint">-</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('bast.progress')); ?>" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full <?php echo e($complete == $total && $total > 0 ? 'bg-success-text' : ($complete > 0 ? 'bg-warning-text' : 'bg-text-faint')); ?> transition-all duration-500" style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums text-text-muted"><?php echo e($complete); ?>/<?php echo e($total); ?></span>
                        </div>
                    </td>
                    <td data-label="<?php echo e(__('table.status')); ?>" class="text-left md:text-center"><span class="badge <?php echo e($bastStatus['class']); ?>"><?php echo e($bastStatus['label']); ?></span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('nasabah.bast.show', $group->first_id)); ?>" class="btn-outline btn-sm">
                                <i class="bi bi-eye"></i> <?php echo e(__('common.preview')); ?>

                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('bast.empty'),'sub' => __('nasabah.bastEmptySub'),'icon' => 'bi-clipboard-x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('nasabah.bastEmptySub')),'icon' => 'bi-clipboard-x']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($groups->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\bast\index.blade.php ENDPATH**/ ?>