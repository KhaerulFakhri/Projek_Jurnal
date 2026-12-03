<?php $__env->startSection('title', __('menu.dashboard')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard')]]; ?>

<?php
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info', 'bar' => 'bg-info-text'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning', 'bar' => 'bg-warning-text'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning', 'bar' => 'bg-warning-text'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary', 'bar' => 'bg-info-text'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success', 'bar' => 'bg-success-text'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger', 'bar' => 'bg-danger-text'],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('dashboard.portalAdmin'),'subtitle' => __('dashboard.adminDesc'),'icon' => 'bi-speedometer2','color' => 'green','count' => $totalPengajuan . ' ' . __('pengajuan.formCount')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.portalAdmin')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.adminDesc')),'icon' => 'bi-speedometer2','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalPengajuan . ' ' . __('pengajuan.formCount'))]); ?>
    <span class="text-sm font-medium text-text-muted"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?></span>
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

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.totalFormulir'),'value' => $totalPengajuan,'icon' => 'bi-file-earmark-text','color' => 'blue','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.totalFormulir')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalPengajuan),'icon' => 'bi-file-earmark-text','color' => 'blue','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.totalNasabah'),'value' => $totalPemohon,'icon' => 'bi-people','color' => 'green','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.totalNasabah')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalPemohon),'icon' => 'bi-people','color' => 'green','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.totalNilai'),'value' => 'Rp ' . number_format((float) $totalNilai, 0, ',', '.'),'icon' => 'bi-cash-stack','color' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.totalNilai')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format((float) $totalNilai, 0, ',', '.')),'icon' => 'bi-cash-stack','color' => 'amber']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.totalBast'),'value' => $totalBast,'icon' => 'bi-clipboard-check','color' => 'sky','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.totalBast')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalBast),'icon' => 'bi-clipboard-check','color' => 'sky','countup' => true]); ?>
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

<?php echo $__env->make('partials.grafik', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card reveal mt-6 overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-bg text-success-text"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('dashboard.dataTerbaru')); ?></h3>
        </div>
        <a href="<?php echo e(route('admin.pengajuan.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-right"></i> <?php echo e(__('dashboard.lihatSemua')); ?></a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('table.noFormulir')); ?></th>
                    <th><?php echo e(__('table.nasabah')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('table.nilai')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                    <th><span class="sr-only"><?php echo e(__('pengajuan.view')); ?></span></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recentPengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="<?php echo e(__('table.noFormulir')); ?>"><a href="<?php echo e(route('admin.pengajuan.show', $app)); ?>" class="font-semibold text-text-primary hover:underline"><?php echo e($app->no_pengajuan); ?></a></td>
                    <td data-label="<?php echo e(__('table.nasabah')); ?>"><?php echo e($app->nama_pemohon ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($app->submitted_at?->format('d M Y') ?? $app->created_at->format('d M Y')); ?></td>
                    <td data-label="<?php echo e(__('table.nilai')); ?>" class="font-medium tabular-nums text-text-primary">Rp <?php echo e(number_format((float) ($app->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>">
                        <?php $status = $statusList[$app->status] ?? ['label' => $app->statusLabel(), 'class' => $app->statusBadgeClass()]; ?>
                        <span class="badge <?php echo e($status['class']); ?>"><?php echo e($status['label']); ?></span>
                    </td>
                    <td class="actions">
                        <a href="<?php echo e(route('admin.pengajuan.show', $app)); ?>" class="btn-outline btn-sm"><i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?></a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 6,'message' => __('dashboard.belumAdaData'),'sub' => __('dashboard.dataAkanMuncul'),'icon' => 'bi-inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 6,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.belumAdaData')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.dataAkanMuncul')),'icon' => 'bi-inbox']); ?>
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
</div>

<?php if(isset($recentKoreksi) && $recentKoreksi->isNotEmpty()): ?>
<div class="card reveal mt-6 overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="relative flex h-8 w-8 items-center justify-center rounded-lg bg-danger-bg text-danger-text">
                <i class="bi bi-megaphone" aria-hidden="true"></i>
                <?php if($totalKoreksiBaru > 0): ?>
                    <span class="absolute -right-1.5 -top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger-text px-1 text-[9px] font-bold text-white shadow-sm"><?php echo e($totalKoreksiBaru); ?></span>
                <?php endif; ?>
            </span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('dashboard.koreksiTerbaru')); ?></h3>
        </div>
        <a href="<?php echo e(route('admin.laporan-koreksi.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-right"></i> <?php echo e(__('dashboard.lihatSemua')); ?></a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('koreksi.source')); ?></th>
                    <th><?php echo e(__('koreksi.berkas')); ?></th>
                    <th><?php echo e(__('common.nasabah')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('koreksi.catatan')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $recentKoreksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td data-label="<?php echo e(__('koreksi.source')); ?>"><span class="badge <?php echo e($k->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($k->sumberLabel()); ?></span></td>
                    <td data-label="<?php echo e(__('koreksi.berkas')); ?>" class="font-medium text-text-primary"><?php echo e($k->target() ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('common.nasabah')); ?>"><?php echo e($k->user?->name ?? '-'); ?></td>
                    <td data-label="<?php echo e(__('table.tanggal')); ?>"><?php echo e($k->created_at->format('d M Y')); ?></td>
                    <td data-label="<?php echo e(__('koreksi.catatan')); ?>"><?php echo e(\Illuminate\Support\Str::limit($k->catatan, 60)); ?></td>
                    <td data-label="<?php echo e(__('table.status')); ?>"><span class="badge <?php echo e($k->statusBadgeClass()); ?>"><?php echo e($k->statusLabel()); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>