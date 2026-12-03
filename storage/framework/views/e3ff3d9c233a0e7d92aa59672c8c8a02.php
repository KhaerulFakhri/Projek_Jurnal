<?php $__env->startSection('title', __('pengajuan.title')); ?>


<?php
    $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.dataFormulir')]];
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
?>

<?php $__env->startSection('content'); ?>
<form class="card mb-5 grid gap-3 p-4 md:grid-cols-5" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('pengajuan.searchPlaceholder')); ?>" class="form-input" aria-label="<?php echo e(__('pengajuan.searchPlaceholder')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('pengajuan.allStatus')); ?>">
        <option value=""><?php echo e(__('pengajuan.allStatus')); ?></option>
        <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($item['label']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="form-input" aria-label="<?php echo e(__('pengajuan.dateFrom')); ?>">
    <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="form-input" aria-label="<?php echo e(__('pengajuan.dateTo')); ?>">
    <div class="flex gap-2">
        <button type="submit" class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('pengajuan.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status', 'date_from', 'date_to'])): ?>
            <a href="<?php echo e(route('branch-manager.pengajuan.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('pengajuan.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('table.noFormulir')); ?></th>
                    <th><?php echo e(__('table.nasabah')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('table.nilai')); ?></th>
                    <th><?php echo e(__('pengajuan.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $st = $statusList[$p->status] ?? ['label' => ucfirst(str_replace('_', ' ', $p->status)), 'class' => 'badge-secondary']; ?>
                <tr>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>" class="font-semibold text-text-primary"><?php echo e($p->no_pengajuan); ?></td>
                    <td data-label="<?php echo e(__('table.nasabah')); ?>" class="text-text-primary"><?php echo e($p->user?->name ?: ($p->nama_pemohon ?: '-')); ?></td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($p->submitted_at?->format('d M Y') ?? $p->created_at?->format('d M Y') ?? $p->tgl_form_permohonan?->format('d M Y') ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.nilai')); ?>" class="font-medium tabular-nums text-text-primary">Rp <?php echo e(number_format((float) ($p->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td data-label="<?php echo e(__('pengajuan.status')); ?>">
                        <span class="badge <?php echo e($st['class']); ?>"><?php echo e($st['label']); ?></span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('branch-manager.pengajuan.show', $p)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('pengajuan.view')); ?>"><i class="bi bi-eye"></i> <?php echo e(__('pengajuan.view')); ?></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('pengajuan.noData'),'sub' => __('pengajuan.noDataSub'),'icon' => 'bi-inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pengajuan.noData')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pengajuan.noDataSub')),'icon' => 'bi-inbox']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($pengajuans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\pengajuan\index.blade.php ENDPATH**/ ?>