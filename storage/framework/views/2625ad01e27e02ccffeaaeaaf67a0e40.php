<?php $__env->startSection('title', __('menu.berkasNasabah')); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.berkasNasabah')],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('berkasNasabah.title'),'subtitle' => __('berkasNasabah.manageDesc'),'icon' => 'bi-folder2-open','color' => 'amber','count' => __('common.total') . ': ' . $grup->total()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.manageDesc')),'icon' => 'bi-folder2-open','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('common.total') . ': ' . $grup->total())]); ?>
    <a href="<?php echo e(route('admin.berkas-nasabah.pdf', request()->query())); ?>" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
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


<div class="grid gap-4 sm:grid-cols-2">
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-bg text-success-text"><i class="bi bi-folder2-open"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan['total']); ?></p>
                <p class="text-xs font-medium text-text-muted"><?php echo e(__('berkasNasabah.totalBerkas')); ?></p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-warning-bg text-warning-text"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan['menunggu']); ?></p>
                <p class="text-xs font-medium text-text-muted"><?php echo e(__('berkasNasabah.menungguVerifikasi')); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="<?php echo e(route('admin.berkas-nasabah.index')); ?>" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('berkasNasabah.search')); ?>"
                       class="form-input w-full pl-9" aria-label="<?php echo e(__('berkasNasabah.search')); ?>">
            </div>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('admin.berkas-nasabah.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> <?php echo e(__('common.reset')); ?></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('common.no')); ?></th>
                    <th><?php echo e(__('common.nasabah')); ?></th>
                    <th><?php echo e(__('berkasNasabah.fileCount')); ?></th>
                    <th><?php echo e(__('berkasNasabah.lastUpload')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('common.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $grup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary"><?php echo e(($grup->currentPage() - 1) * $grup->perPage() + $idx + 1); ?></td>
                    <td data-label="<?php echo e(__('common.nasabah')); ?>" class="font-medium text-text-primary">
                        <?php echo e($g->user?->name ?? '-'); ?>

                        <?php if($g->user?->no_rekening): ?>
                            <p class="text-xs text-text-muted"><?php echo e($g->user->no_rekening); ?></p>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('berkasNasabah.fileCount')); ?>">
                        <span class="badge badge-secondary"><i class="bi bi-file-earmark"></i> <?php echo e($g->total); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('berkasNasabah.lastUpload')); ?>" class="text-text-muted">
                        <?php echo e($g->last_uploaded ? \Illuminate\Support\Carbon::parse($g->last_uploaded)->format('d M Y H:i') : '-'); ?>

                    </td>
                    <td class="actions">
                        <a href="<?php echo e(route('admin.berkas-nasabah.show', $g->user_id)); ?>" class="btn-primary btn-sm">
                            <i class="bi bi-folder2-open"></i> <?php echo e(__('common.view')); ?>

                        </a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 5,'message' => __('berkasNasabah.empty'),'sub' => __('berkasNasabah.emptySub'),'icon' => 'bi-folder2-open']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 5,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.emptySub')),'icon' => 'bi-folder2-open']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($grup->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/berkas-nasabah/index.blade.php ENDPATH**/ ?>