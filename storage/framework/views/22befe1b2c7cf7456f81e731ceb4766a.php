<?php $__env->startSection('title', __('pengajuan.title')); ?>


<?php $__env->startPush('styles'); ?>
<style>
    tr.saved-flash { background: rgba(5, 150, 105, 0.08); box-shadow: inset 3px 0 0 0 var(--color-bsi-green-600); animation: saved-pulse 2.4s ease-in-out; }
    @keyframes saved-pulse { 0% { background: rgba(5, 150, 105, 0.22); } 100% { background: rgba(5, 150, 105, 0.08); } }
    .badge-baru { display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.65rem; font-weight: 700; color: var(--color-bsi-green-600); }
</style>
<?php $__env->stopPush(); ?>

<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('menu.dataFormulir')]]; ?>

<?php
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
<?php $savedId = session('saved_id'); ?>
<?php if($savedId): ?>
    <div class="mb-4 rounded-xl border border-success-border bg-success-bg px-4 py-3 text-sm font-medium text-success-text">
        <i class="bi bi-check-circle-fill me-1"></i> <?php echo e(__('pengajuan.savedHere')); ?>

    </div>
<?php endif; ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('menu.dataFormulir'),'subtitle' => __('pengajuan.subtitle'),'icon' => 'bi-file-earmark-check','color' => 'green','count' => $pengajuans->total() . ' ' . __('pengajuan.formCount')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('menu.dataFormulir')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pengajuan.subtitle')),'icon' => 'bi-file-earmark-check','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pengajuans->total() . ' ' . __('pengajuan.formCount'))]); ?>
    <a href="<?php echo e(route('admin.pengajuan.pdf.daftar', request()->query())); ?>" class="btn-outline btn-sm">
        <i class="bi bi-printer" aria-hidden="true"></i> <?php echo e(__('report.pdfDaftarFormulir')); ?>

    </a>
    <a href="<?php echo e(route('admin.pengajuan.create')); ?>" class="btn-primary btn-sm"><i class="bi bi-plus-lg"></i> <?php echo e(__('pengajuan.createNew')); ?></a>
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
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('pengajuan.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status', 'date_from', 'date_to'])): ?>
            <a href="<?php echo e(route('admin.pengajuan.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('pengajuan.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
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
                <tr <?php if($savedId === $p->id): ?> class="saved-flash" <?php endif; ?>>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>" class="font-semibold text-text-primary"><?php echo e($p->no_pengajuan); ?>

                        <?php if($savedId === $p->id): ?><span class="badge-baru"><i class="bi bi-check-circle-fill"></i> <?php echo e(__('pengajuan.justSaved')); ?></span><?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('table.nasabah')); ?>" class="text-text-primary">
                        <?php echo e($p->user?->name ?: ($p->nama_pemohon ?: '-')); ?>

                    </td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($p->submitted_at?->format('d M Y') ?? $p->created_at?->format('d M Y') ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.nilai')); ?>" class="font-medium tabular-nums text-text-primary">Rp <?php echo e(number_format((float) ($p->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td data-label="<?php echo e(__('pengajuan.status')); ?>">
                        <form method="POST" action="<?php echo e(route('admin.pengajuan.status', $p)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-select text-xs" onchange="this.form.submit()" title="<?php echo e(__('pengajuan.changeStatus')); ?>" aria-label="<?php echo e(__('pengajuan.changeStatus')); ?>">
                                <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>" <?php if($p->status === $key): echo 'selected'; endif; ?>><?php echo e($item['label']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </form>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('admin.pengajuan.show', $p)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('pengajuan.view')); ?>"><i class="bi bi-eye"></i> <?php echo e(__('pengajuan.view')); ?></a>
                            <a href="<?php echo e(route('admin.pengajuan.pdf', $p)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('report.pdfFormulir')); ?>" aria-label="<?php echo e(__('report.pdfFormulir')); ?>">
                                <i class="bi bi-printer" aria-hidden="true"></i>
                            </a>
                            <a href="<?php echo e(route('admin.pengajuan.edit', $p)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('pengajuan.edit')); ?>"><i class="bi bi-pencil"></i> <?php echo e(__('pengajuan.edit')); ?></a>
                            <form method="POST" action="<?php echo e(route('admin.pengajuan.destroy', $p)); ?>" onsubmit="return confirm('<?php echo e(__('pengajuan.confirmDelete')); ?>')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-danger btn-sm" title="<?php echo e(__('pengajuan.delete')); ?>"><i class="bi bi-trash"></i></button>
                            </form>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\pengajuan\index.blade.php ENDPATH**/ ?>