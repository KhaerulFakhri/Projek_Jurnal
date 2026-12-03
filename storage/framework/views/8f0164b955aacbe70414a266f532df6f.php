<?php $__env->startSection('title', __('formulirSaya.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('formulirSaya.title')],
    ];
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
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('formulirSaya.title'),'subtitle' => __('formulirSaya.subtitle'),'icon' => 'bi-file-earmark-check','color' => 'green','count' => $pengajuans->total() . ' ' . __('pengajuan.formCount')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('formulirSaya.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('formulirSaya.subtitle')),'icon' => 'bi-file-earmark-check','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pengajuans->total() . ' ' . __('pengajuan.formCount'))]); ?>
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
        <p class="font-semibold"><?php echo e(__('formulirSaya.infoTitle')); ?></p>
        <p class="text-sm opacity-90"><?php echo e(__('formulirSaya.infoDesc')); ?></p>
    </div>
</div>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('formulirSaya.search')); ?>" class="form-input" aria-label="<?php echo e(__('formulirSaya.search')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($opt['label']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status'])): ?>
            <a href="<?php echo e(route('nasabah.formulir.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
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
                    <th><?php echo e(__('pengajuan.tujuan')); ?></th>
                    <th><?php echo e(__('table.nilai')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $st = $statusList[$q->status] ?? ['label' => ucfirst($q->status), 'class' => 'badge-secondary']; ?>
                <tr>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>">
                        <span class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300"><?php echo e($q->no_pengajuan); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('table.nasabah')); ?>">
                        <p class="font-medium text-text-primary"><?php echo e($q->user?->name ?: ($q->nama_pemohon ?: '-')); ?></p>
                    </td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>" class="tabular-nums"><?php echo e($q->tgl_form_permohonan?->format('d M Y') ?? $q->created_at?->format('d M Y') ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('pengajuan.tujuan')); ?>"><?php echo e($q->tujuan_pembiayaan ?: '-'); ?></td>
                    <td data-label="<?php echo e(__('table.nilai')); ?>" class="tabular-nums">Rp <?php echo e(number_format((float) ($q->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <span class="badge <?php echo e($st['class']); ?>"><?php echo e($st['label']); ?></span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('nasabah.pengajuan.show', $q)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('common.view')); ?>"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('nasabah.formulir.pdf', $q)); ?>" target="_blank" class="btn-outline btn-sm" title="<?php echo e(__('common.preview')); ?>"><i class="bi bi-file-earmark-arrow-down"></i></a>
                            <a href="<?php echo e(route('nasabah.formulir.pdf', $q->id)); ?>?download=1" class="btn-primary btn-sm" title="<?php echo e(__('common.download')); ?>"><i class="bi bi-download"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 7,'message' => __('formulirSaya.empty'),'sub' => __('formulirSaya.emptySub'),'icon' => 'bi-file-earmark-text']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 7,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('formulirSaya.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('formulirSaya.emptySub')),'icon' => 'bi-file-earmark-text']); ?>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/nasabah/formulir/index.blade.php ENDPATH**/ ?>