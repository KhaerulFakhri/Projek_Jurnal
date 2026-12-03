<?php $__env->startSection('title', __('slipGaji.adminTitle')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('slipGaji.adminTitle')],
    ];
?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('slipGaji.adminTitle'),'subtitle' => __('slipGaji.adminSubtitle'),'icon' => 'bi-cash-coin','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.adminTitle')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.adminSubtitle')),'icon' => 'bi-cash-coin','color' => 'green']); ?>
        <a href="<?php echo e(route('admin.slip-gaji.pdf', request()->query())); ?>" class="btn-outline">
            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> PDF
        </a>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn-outline">
            <i class="bi bi-people" aria-hidden="true"></i> <?php echo e(__('users.title')); ?>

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

    <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('slipGaji.totalSlipGaji'),'value' => $totalSlipGaji,'icon' => 'bi-cash-coin','color' => 'green','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.totalSlipGaji')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalSlipGaji),'icon' => 'bi-cash-coin','color' => 'green','countup' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('slipGaji.totalNasabahPengirim'),'value' => $nasabahPengirim,'icon' => 'bi-people','color' => 'blue','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.totalNasabahPengirim')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($nasabahPengirim),'icon' => 'bi-people','color' => 'blue','countup' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('slipGaji.totalBulanIni'),'value' => $totalBulanIni,'icon' => 'bi-calendar-check','color' => 'amber','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.totalBulanIni')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalBulanIni),'icon' => 'bi-calendar-check','color' => 'amber','countup' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('slipGaji.totalFoto'),'value' => $totalFoto,'icon' => 'bi-file-earmark-image','color' => 'neutral','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.totalFoto')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalFoto),'icon' => 'bi-file-earmark-image','color' => 'neutral','countup' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <div class="card overflow-hidden reveal">
        <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
            <form method="GET" action="<?php echo e(route('admin.slip-gaji.index')); ?>"
                  class="flex flex-1 flex-wrap items-center gap-2">
                <div class="relative min-w-[180px] flex-1">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="<?php echo e(__('slipGaji.cariPlaceholder')); ?>"
                           class="form-input w-full pl-9" aria-label="<?php echo e(__('slipGaji.cariPlaceholder')); ?>">
                </div>
                <select name="jenis" class="form-select w-auto" aria-label="<?php echo e(__('slipGaji.jenisBerkas')); ?>">
                    <option value=""><?php echo e(__('common.allStatus')); ?></option>
                    <option value="foto" <?php if(request('jenis') === 'foto'): echo 'selected'; endif; ?>><?php echo e(__('slipGaji.foto')); ?></option>
                    <option value="dokumen" <?php if(request('jenis') === 'dokumen'): echo 'selected'; endif; ?>><?php echo e(__('slipGaji.dokumen')); ?></option>
                </select>
                <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>"
                       class="form-input w-auto" aria-label="<?php echo e(__('slipGaji.dariPeriode')); ?>">
                <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>"
                       class="form-input w-auto" aria-label="<?php echo e(__('slipGaji.sampaiPeriode')); ?>">
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel" aria-hidden="true"></i> <?php echo e(__('common.filter')); ?>

                </button>
                <?php if(request()->hasAny(['search', 'jenis', 'date_from', 'date_to'])): ?>
                    <a href="<?php echo e(route('admin.slip-gaji.index')); ?>" class="btn-outline btn-sm">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> <?php echo e(__('common.reset')); ?>

                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th><?php echo e(__('common.no')); ?></th>
                        <th><?php echo e(__('common.nasabah')); ?></th>
                        <th><?php echo e(__('slipGaji.periode')); ?></th>
                        <th><?php echo e(__('slipGaji.penghasilan')); ?></th>
                        <th><?php echo e(__('slipGaji.jenisBerkas')); ?></th>
                        <th><?php echo e(__('slipGaji.file')); ?></th>
                        <th><?php echo e(__('table.tanggal')); ?></th>
                        <th><span class="sr-only"><?php echo e(__('common.actions')); ?></span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $slipGaji; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary">
                                <?php echo e(($slipGaji->currentPage() - 1) * $slipGaji->perPage() + $idx + 1); ?>

                            </td>
                            <td data-label="<?php echo e(__('common.nasabah')); ?>" class="font-medium text-text-primary">
                                <?php echo e($s->user?->name ?? '-'); ?>

                                <?php if($s->user?->no_rekening): ?>
                                    <span class="mt-0.5 block text-xs font-normal tabular-nums text-text-muted">
                                        <?php echo e($s->user->no_rekening); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?php echo e(__('slipGaji.periode')); ?>" class="whitespace-nowrap">
                                <?php echo e($s->periodeLabel()); ?>

                            </td>
                            <td data-label="<?php echo e(__('slipGaji.penghasilan')); ?>" class="tabular-nums">
                                <?php echo e($s->penghasilan !== null ? formatRupiah($s->penghasilan) : '-'); ?>

                            </td>
                            <td data-label="<?php echo e(__('slipGaji.jenisBerkas')); ?>">
                                <span class="badge <?php echo e($s->isFoto() ? 'badge-warning' : 'badge-primary'); ?>">
                                    <i class="bi <?php echo e($s->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf'); ?>"></i>
                                    <?php echo e($s->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen')); ?>

                                </span>
                            </td>
                            <td data-label="<?php echo e(__('slipGaji.file')); ?>" class="max-w-[220px]">
                                <?php if($s->berkas): ?>
                                    <span class="block truncate text-xs text-text-secondary">
                                        <?php echo e($s->berkas->original_name); ?>

                                    </span>
                                    <span class="mt-0.5 block text-xs text-text-faint">
                                        <?php echo e($s->berkas->ukuranTerbaca()); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-text-faint">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?php echo e(__('table.tanggal')); ?>" class="whitespace-nowrap">
                                <?php echo e($s->created_at->format('d M Y')); ?>

                            </td>
                            <td class="actions">
                                <a href="<?php echo e(route('admin.slip-gaji.show', $s)); ?>" class="btn-outline btn-sm">
                                    <i class="bi bi-eye" aria-hidden="true"></i> <?php echo e(__('common.view')); ?>

                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 8,'message' => __('slipGaji.adminEmpty'),'sub' => __('slipGaji.adminEmptySub'),'icon' => 'bi-cash-coin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 8,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.adminEmpty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.adminEmptySub')),'icon' => 'bi-cash-coin']); ?>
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

        <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($slipGaji->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\slip-gaji\index.blade.php ENDPATH**/ ?>