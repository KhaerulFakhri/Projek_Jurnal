<?php $__env->startSection('title', __('menu.koreksi')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('menu.koreksi')]]; ?>

<?php
    $statusFilter = [
        '' => __('admin.allStatus'),
        'baru' => ['label' => __('koreksi.statusBaru'), 'class' => 'badge-danger'],
        'diproses' => ['label' => __('koreksi.statusDiproses'), 'class' => 'badge-primary'],
        'selesai' => ['label' => __('koreksi.statusSelesai'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('koreksi.statusDitolak'), 'class' => 'badge-secondary'],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('koreksi.title'),'subtitle' => __('admin.koreksiDesc'),'icon' => 'bi-megaphone','color' => 'red','count' => $totalBaru . ' ' . __('koreksi.statusBaru')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('admin.koreksiDesc')),'icon' => 'bi-megaphone','color' => 'red','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalBaru . ' ' . __('koreksi.statusBaru'))]); ?>
    <span class="inline-flex items-center gap-1.5 rounded-full border border-danger-border bg-danger-bg px-3 py-1 text-xs font-semibold text-danger-text">
        <i class="bi bi-bell"></i> <?php echo e($totalBaru); ?> <?php echo e(__('koreksi.statusBaru')); ?>

    </span>
    <a href="<?php echo e(route('admin.laporan-koreksi.pdf', request()->query())); ?>" class="btn-outline btn-sm">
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

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="<?php echo e(route('admin.laporan-koreksi.index')); ?>" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('admin.searchKoreksi')); ?>"
                       class="form-input w-full pl-9" aria-label="<?php echo e(__('admin.searchKoreksi')); ?>">
            </div>
            <select name="status" class="form-select w-auto" aria-label="<?php echo e(__('table.status')); ?>">
                <?php $__currentLoopData = $statusFilter; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($val === ''): ?>
                        <option value="" <?php echo e(request('status') === null || request('status') === '' ? 'selected' : ''); ?>><?php echo e($opt); ?></option>
                    <?php else: ?>
                        <option value="<?php echo e($val); ?>" <?php echo e(request('status') === $val ? 'selected' : ''); ?>><?php echo e($opt['label']); ?></option>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
            <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('admin.laporan-koreksi.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> <?php echo e(__('common.reset')); ?></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('common.no')); ?></th>
                    <th><?php echo e(__('koreksi.source')); ?></th>
                    <th><?php echo e(__('koreksi.berkas')); ?></th>
                    <th><?php echo e(__('common.nasabah')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('koreksi.catatan')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('common.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="<?php echo e($l->status === 'baru' ? 'bg-danger-bg/30' : ''); ?>">
                    <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary"><?php echo e(($laporans->currentPage() - 1) * $laporans->perPage() + $idx + 1); ?></td>
                    <td data-label="<?php echo e(__('koreksi.source')); ?>">
                        <span class="badge <?php echo e($l->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($l->sumberLabel()); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('koreksi.berkas')); ?>" class="font-medium text-text-primary"><?php echo e($l->target() ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('common.nasabah')); ?>"><?php echo e($l->user?->name ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($l->created_at->format('d M Y')); ?></td>
                    <td data-label="<?php echo e(__('koreksi.catatan')); ?>"><?php echo e(\Illuminate\Support\Str::limit($l->catatan, 70)); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>"><span class="badge <?php echo e($l->statusBadgeClass()); ?>"><?php echo e($l->statusLabel()); ?></span></td>
                    <td class="actions">
                        <a href="<?php echo e(route('admin.laporan-koreksi.show', $l)); ?>" class="btn-outline btn-sm">
                            <i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?>

                        </a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 8,'message' => __('admin.koreksiEmpty'),'sub' => __('admin.koreksiEmptySub'),'icon' => 'bi-bell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 8,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('admin.koreksiEmpty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('admin.koreksiEmptySub')),'icon' => 'bi-bell']); ?>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\laporan-koreksi\index.blade.php ENDPATH**/ ?>