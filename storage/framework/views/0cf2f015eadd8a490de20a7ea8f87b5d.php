<?php $__env->startSection('title', __('permintaan.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('permintaan.title')],
    ];
    $ringkasanItem = [
        ['key' => 'menunggu', 'label' => __('permintaan.statusMenunggu'), 'class' => 'badge-warning', 'icon' => 'bi-hourglass-split'],
        ['key' => 'data_dikirim', 'label' => __('permintaan.statusDataDikirim'), 'class' => 'badge-primary', 'icon' => 'bi-reply'],
        ['key' => 'selesai', 'label' => __('permintaan.statusSelesai'), 'class' => 'badge-success', 'icon' => 'bi-check-circle'],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('permintaan.title'),'subtitle' => __('permintaan.subtitle'),'icon' => 'bi-inbox','color' => 'amber','count' => $permintaans->total() . ' ' . __('permintaan.count')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.subtitle')),'icon' => 'bi-inbox','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($permintaans->total() . ' ' . __('permintaan.count'))]); ?>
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


<div class="mb-5 grid gap-3 sm:grid-cols-3">
    <?php $__currentLoopData = $ringkasanItem; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card flex items-center gap-4 p-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface-weak ring-1 ring-border-subtle">
                <i class="bi <?php echo e($item['icon']); ?> text-lg text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
            </span>
            <div class="min-w-0">
                <p class="text-lg font-extrabold tabular-nums text-text-primary"><?php echo e($ringkasan[$item['key']]); ?></p>
                <p class="text-xs text-text-muted"><?php echo e($item['label']); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('permintaan.search')); ?>" class="form-input" aria-label="<?php echo e(__('permintaan.search')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <?php $__currentLoopData = \App\Enums\StatusPermintaanFormulir::options(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($opt['label']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status'])): ?>
            <a href="<?php echo e(route('admin.permintaan.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('permintaan.noPermintaan')); ?></th>
                    <th><?php echo e(__('permintaan.nasabah')); ?></th>
                    <th><?php echo e(__('permintaan.keperluan')); ?></th>
                    <th><?php echo e(__('permintaan.diajukan')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.actions')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $permintaans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $st = $p->statusEnum(); ?>
                <tr>
                    <td data-label="<?php echo e(__('permintaan.noPermintaan')); ?>">
                        <span class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300"><?php echo e($p->no_permintaan); ?></span>
                    </td>
                    <td data-label="<?php echo e(__('permintaan.nasabah')); ?>">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-text-primary"><?php echo e($p->user?->name ?? '-'); ?></p>
                            <p class="truncate text-xs text-text-muted tabular-nums"><?php echo e($p->user?->nik ?: $p->user?->no_rekening); ?></p>
                        </div>
                    </td>
                    <td data-label="<?php echo e(__('permintaan.keperluan')); ?>">
                        <p class="max-w-[18rem] truncate"><?php echo e($p->keperluan); ?></p>
                    </td>
                    <td data-label="<?php echo e(__('permintaan.diajukan')); ?>" class="tabular-nums"><?php echo e($p->created_at?->format('d M Y H:i') ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <span class="badge <?php echo e($st?->badgeClass() ?? 'badge-secondary'); ?>">
                            <i class="bi <?php echo e($st?->icon() ?? 'bi-circle'); ?> mr-1" aria-hidden="true"></i><?php echo e($st?->label() ?? '-'); ?>

                        </span>
                    </td>
                    <td class="actions">
                        <a href="<?php echo e(route('admin.permintaan.show', $p)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('common.view')); ?>"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="<?php echo e(route('admin.permintaan.destroy', $p)); ?>" class="inline"
                              onsubmit="return confirm('<?php echo e(__('permintaan.confirmDeleteAdmin')); ?>')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-danger btn-sm" title="<?php echo e(__('common.delete')); ?>" aria-label="<?php echo e(__('common.delete')); ?>">
                                <i class="bi bi-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('permintaan.empty'),'sub' => __('permintaan.emptySubAdmin'),'icon' => 'bi-inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.emptySubAdmin')),'icon' => 'bi-inbox']); ?>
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
    <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($permintaans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/permintaan-formulir/index.blade.php ENDPATH**/ ?>