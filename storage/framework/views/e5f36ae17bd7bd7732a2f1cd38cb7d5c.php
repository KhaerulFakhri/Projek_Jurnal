

<?php $__env->startSection('title', __('menu.koreksi')); ?>

<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports'), 'url' => route('branch-manager.reports.index')], ['label' => __('menu.koreksi')]]; ?>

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
    <a href="<?php echo e(route('branch-manager.reports.pdf.koreksi', request()->query())); ?>" target="_blank" class="btn-outline btn-sm">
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
        <form method="GET" action="<?php echo e(route('branch-manager.reports.koreksi')); ?>" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('admin.searchKoreksi')); ?>" class="form-input min-w-[180px] flex-1">
            <select name="status" class="form-select w-auto">
                <option value=""><?php echo e(__('admin.allStatus')); ?></option>
                <?php $__currentLoopData = ['baru', 'diproses', 'selesai', 'ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>>
                        <?php echo e(match($status) { 'baru' => __('koreksi.statusBaru'), 'diproses' => __('koreksi.statusDiproses'), 'selesai' => __('koreksi.statusSelesai'), 'ditolak' => __('koreksi.statusDitolak') }); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
            <?php if(request()->hasAny(['search', 'status'])): ?>
                <a href="<?php echo e(route('branch-manager.reports.koreksi')); ?>" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> <?php echo e(__('common.reset')); ?></a>
            <?php endif; ?>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th><?php echo e(__('common.no')); ?></th><th><?php echo e(__('koreksi.source')); ?></th><th><?php echo e(__('koreksi.berkas')); ?></th><th><?php echo e(__('common.nasabah')); ?></th><th><?php echo e(__('table.tanggal')); ?></th><th><?php echo e(__('koreksi.catatan')); ?></th><th><?php echo e(__('table.status')); ?></th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium text-text-primary"><?php echo e(($laporans->currentPage() - 1) * $laporans->perPage() + $idx + 1); ?></td>
                    <td><span class="badge <?php echo e($laporan->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($laporan->sumberLabel()); ?></span></td>
                    <td class="font-medium text-text-primary"><?php echo e($laporan->target() ?? '-'); ?></td>
                    <td><?php echo e($laporan->user?->name ?? '-'); ?></td>
                    <td><?php echo e($laporan->created_at->format('d M Y')); ?></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($laporan->catatan, 70)); ?></td>
                    <td><span class="badge <?php echo e($laporan->statusBadgeClass()); ?>"><?php echo e($laporan->statusLabel()); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 7,'message' => __('admin.koreksiEmpty'),'sub' => __('admin.koreksiEmptySub'),'icon' => 'bi-bell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 7,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('admin.koreksiEmpty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('admin.koreksiEmptySub')),'icon' => 'bi-bell']); ?>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\reports\koreksi.blade.php ENDPATH**/ ?>