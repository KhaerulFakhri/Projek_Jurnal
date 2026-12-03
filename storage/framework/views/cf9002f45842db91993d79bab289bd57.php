<?php $__env->startSection('title', __('menu.koreksi')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')], ['label' => __('menu.koreksi')]]; ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('koreksi.title'),'subtitle' => __('nasabah.koreksiDesc'),'icon' => 'bi-megaphone','color' => 'red','count' => $laporans->total() . ' ' . __('koreksi.count')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('nasabah.koreksiDesc')),'icon' => 'bi-megaphone','color' => 'red','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($laporans->total() . ' ' . __('koreksi.count'))]); ?>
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
                    <th><?php echo e(__('koreksi.source')); ?></th>
                    <th><?php echo e(__('koreksi.berkas')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('koreksi.catatan')); ?></th>
                    <th><?php echo e(__('koreksi.respond')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('koreksi.source')); ?>">
                        <span class="badge <?php echo e($l->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($l->sumberLabel()); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('koreksi.berkas')); ?>" class="font-medium text-text-primary"><?php echo e($l->target() ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($l->created_at->format('d M Y H:i')); ?></td>
                    <td data-label="<?php echo e(__('koreksi.catatan')); ?>"><?php echo e(\Illuminate\Support\Str::limit($l->catatan, 80)); ?></td>
                    <td data-label="<?php echo e(__('koreksi.respond')); ?>">
                        <?php if($l->respon): ?>
                            <span class="text-text-secondary"><?php echo e(\Illuminate\Support\Str::limit($l->respon, 60)); ?></span>
                        <?php else: ?>
                            <span class="text-text-faint">-</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('table.status')); ?>"><span class="badge <?php echo e($l->statusBadgeClass()); ?>"><?php echo e($l->statusLabel()); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('koreksi.empty'),'sub' => __('koreksi.emptySub'),'icon' => 'bi-megaphone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.emptySub')),'icon' => 'bi-megaphone']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($laporans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/nasabah/koreksi/index.blade.php ENDPATH**/ ?>