<?php $__env->startSection('title', __('menu.kekuranganAdmin')); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin')],
    ];

    $statusFilter = [
        '' => __('common.allStatus'),
        'menunggu' => ['label' => __('kekurangan.statusMenunggu'), 'class' => 'badge-danger'],
        'menunggu_verifikasi' => ['label' => __('kekurangan.statusMenungguVerifikasi'), 'class' => 'badge-warning'],
        'diterima' => ['label' => __('kekurangan.statusDiterima'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('kekurangan.statusDitolak'), 'class' => 'badge-secondary'],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('kekurangan.title'),'subtitle' => __('kekurangan.manageDesc'),'icon' => 'bi-folder2-open','color' => 'amber','count' => __('common.total') . ': ' . $kekurangans->total()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('kekurangan.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('kekurangan.manageDesc')),'icon' => 'bi-folder2-open','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('common.total') . ': ' . $kekurangans->total())]); ?>
    <a href="<?php echo e(route('admin.kekurangan.create')); ?>" class="btn-warning btn-sm">
        <i class="bi bi-plus-circle"></i> <?php echo e(__('kekurangan.add')); ?>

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


<div class="grid gap-4 sm:grid-cols-3">
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-danger-bg text-danger-text"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan['menunggu']); ?></p>
                <p class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.statusMenunggu')); ?></p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-warning-bg text-warning-text"><i class="bi bi-cloud-arrow-up"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan['menunggu_verifikasi']); ?></p>
                <p class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.statusMenungguVerifikasi')); ?></p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-bg text-success-text"><i class="bi bi-check-circle"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan['diterima']); ?></p>
                <p class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.statusDiterima')); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="<?php echo e(route('admin.kekurangan.index')); ?>" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('kekurangan.search')); ?>"
                       class="form-input w-full pl-9" aria-label="<?php echo e(__('kekurangan.search')); ?>">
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
                <a href="<?php echo e(route('admin.kekurangan.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> <?php echo e(__('common.reset')); ?></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('common.no')); ?></th>
                    <th><?php echo e(__('common.nasabah')); ?></th>
                    <th><?php echo e(__('kekurangan.document')); ?></th>
                    <th><?php echo e(__('kekurangan.category')); ?></th>
                    <th><?php echo e(__('table.noFormulir')); ?></th>
                    <th><?php echo e(__('kekurangan.tenggat')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('common.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $kekurangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="<?php echo e($k->status->value === 'menunggu' ? 'bg-danger-bg/30' : ''); ?>">
                    <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary"><?php echo e(($kekurangans->currentPage() - 1) * $kekurangans->perPage() + $idx + 1); ?></td>
                    <td data-label="<?php echo e(__('common.nasabah')); ?>" class="font-medium text-text-primary">
                        <?php echo e($k->user?->name ?? '-'); ?>

                        <?php if($k->user?->no_rekening): ?>
                            <p class="text-xs text-text-muted"><?php echo e($k->user->no_rekening); ?></p>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('kekurangan.document')); ?>">
                        <span class="badge <?php echo e($k->kategori->badgeClass()); ?>"><i class="bi <?php echo e($k->kategori->icon()); ?>"></i> <?php echo e($k->nama_berkas); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('kekurangan.category')); ?>"><?php echo e($k->kategoriLabel()); ?></td>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>">
                        <?php if($k->formulir?->no_pengajuan): ?>
                            <a href="<?php echo e(route('admin.pengajuan.show', $k->formulir_id)); ?>" class="font-semibold text-text-primary hover:underline"><?php echo e($k->formulir->no_pengajuan); ?></a>
                        <?php else: ?>
                            <span class="text-text-faint">-</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('kekurangan.tenggat')); ?>">
                        <?php if($k->tenggat): ?>
                            <span class="<?php echo e($k->sudahLewatTenggat() ? 'text-danger-text font-semibold' : ''); ?>"><?php echo e($k->tenggat->format('d/m/Y')); ?></span>
                        <?php else: ?>
                            <span class="text-text-faint"><?php echo e(__('kekurangan.tenggatNone')); ?></span>
                        <?php endif; ?>
                    </td>
                    <td data-label="<?php echo e(__('table.status')); ?>"><span class="badge <?php echo e($k->statusBadgeClass()); ?>"><?php echo e($k->statusLabel()); ?></span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('admin.kekurangan.show', $k)); ?>" class="btn-outline btn-sm">
                                <i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?>

                            </a>
                            <form method="POST" action="<?php echo e(route('admin.kekurangan.destroy', $k)); ?>" onsubmit="return confirm('<?php echo e(__('kekurangan.deleteConfirm')); ?>')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-ghost btn-sm text-danger-text" title="<?php echo e(__('common.delete')); ?>"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 8,'message' => __('kekurangan.empty'),'sub' => __('kekurangan.emptySub'),'icon' => 'bi-folder2-open']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 8,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('kekurangan.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('kekurangan.emptySub')),'icon' => 'bi-folder2-open']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($kekurangans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\kekurangan\index.blade.php ENDPATH**/ ?>