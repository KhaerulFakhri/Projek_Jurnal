<?php $__env->startSection('title', __('menu.reports')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports')]]; ?>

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
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('reports.title'),'subtitle' => __('reports.desc'),'icon' => 'bi-bar-chart','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('reports.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('reports.desc')),'icon' => 'bi-bar-chart','color' => 'green']); ?>
    <div class="flex flex-wrap gap-2">
        <a href="<?php echo e(route('branch-manager.reports.pdf.formulir', request()->only(['search', 'status', 'date_from', 'date_to']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.printPdfFormulir')); ?>

        </a>
        <a href="<?php echo e(route('branch-manager.reports.pdf.report-pengajuan', request()->only(['search', 'status', 'date_from', 'date_to', 'kategori']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('report.exportPdf')); ?>

        </a>
        <a href="<?php echo e(route('branch-manager.reports.pdf.bast', request()->only(['search', 'date_from', 'date_to']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.printPdfBast')); ?>

        </a>
        <a href="<?php echo e(route('branch-manager.reports.pdf.koreksi', request()->only(['search', 'date_from', 'date_to']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.printPdf')); ?> <?php echo e(__('koreksi.title')); ?>

        </a>
        <a href="<?php echo e(route('branch-manager.reports.pdf.berkas', request()->only(['search']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.printPdf')); ?> <?php echo e(__('berkasNasabah.title')); ?>

        </a>
        <a href="<?php echo e(route('branch-manager.reports.pdf.slip-gaji', request()->only(['search', 'date_from', 'date_to']))); ?>" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.printPdf')); ?> <?php echo e(__('slipGaji.title')); ?>

        </a>
    </div>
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

<form class="card mb-6 grid gap-3 p-4 md:grid-cols-7" method="GET" role="search">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('reports.search')); ?>" class="form-input md:col-span-2" aria-label="<?php echo e(__('reports.search')); ?>">
    <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
        <option value=""><?php echo e(__('common.allStatus')); ?></option>
        <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($item['label']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="form-input" aria-label="<?php echo e(__('reports.dateFrom')); ?>">
    <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="form-input" aria-label="<?php echo e(__('pengajuan.dateTo')); ?>">
    <div class="flex gap-2 md:col-span-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?></button>
        <?php if(request()->hasAny(['search', 'status', 'date_from', 'date_to'])): ?>
            <a href="<?php echo e(route('branch-manager.reports.index')); ?>" class="btn-outline" aria-label="<?php echo e(__('common.resetFilter')); ?>"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('reports.totalFormulir'),'value' => $summary['total'],'icon' => 'bi-files','color' => 'blue','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('reports.totalFormulir')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['total']),'icon' => 'bi-files','color' => 'blue','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('status.disetujui'),'value' => $summary['disetujui'],'icon' => 'bi-check-circle','color' => 'green','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('status.disetujui')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['disetujui']),'icon' => 'bi-check-circle','color' => 'green','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('status.ditolak'),'value' => $summary['ditolak'],'icon' => 'bi-x-circle','color' => 'red','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('status.ditolak')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['ditolak']),'icon' => 'bi-x-circle','color' => 'red','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('status.diproses'),'value' => $summary['diproses'],'icon' => 'bi-hourglass-split','color' => 'amber','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('status.diproses')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['diproses']),'icon' => 'bi-hourglass-split','color' => 'amber','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.totalNilai'),'value' => 'Rp ' . number_format((float) $summary['total_nilai'], 0, ',', '.'),'icon' => 'bi-cash-stack','color' => 'sky']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.totalNilai')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format((float) $summary['total_nilai'], 0, ',', '.')),'icon' => 'bi-cash-stack','color' => 'sky']); ?>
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
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-list-check" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('reports.formulirTitle')); ?></h3>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('table.noFormulir')); ?></th>
                    <th><?php echo e(__('bast.customerName')); ?></th>
                    <th><?php echo e(__('reports.purpose')); ?></th>
                    <th><?php echo e(__('table.nilai')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.view')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>" class="font-medium text-text-primary"><?php echo e($item->no_pengajuan); ?></td>
                    <td data-label="<?php echo e(__('bast.customerName')); ?>"><?php echo e($item->nama_pemohon ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('reports.purpose')); ?>"><?php echo e($item->tujuan_pembiayaan ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.nilai')); ?>" class="font-medium tabular-nums text-text-primary">Rp <?php echo e(number_format((float) ($item->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <?php $status = $statusList[$item->status] ?? ['label' => $item->statusLabel(), 'class' => 'badge-secondary']; ?>
                        <span class="badge <?php echo e($status['class']); ?>"><?php echo e($status['label']); ?></span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="<?php echo e(route('branch-manager.pengajuan.show', $item)); ?>" class="btn-outline btn-sm"><i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?></a>
                            <a href="<?php echo e(route('branch-manager.reports.pdf.formulir.item', $item)); ?>" target="_blank" class="btn-success btn-sm" title="<?php echo e(__('reports.printPdf')); ?>"><i class="bi bi-file-earmark-pdf"></i> <?php echo e(__('reports.generatePdf')); ?></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('reports.empty'),'sub' => __('reports.emptySub'),'icon' => 'bi-clipboard-x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('reports.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('reports.emptySub')),'icon' => 'bi-clipboard-x']); ?>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/branch-manager/reports/index.blade.php ENDPATH**/ ?>