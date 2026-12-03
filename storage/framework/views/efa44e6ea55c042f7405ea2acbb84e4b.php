<?php $__env->startSection('title', __('dashboard.welcome') . ' - ' . auth()->user()->name); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard')]]; ?>

<?php
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
    $totalFormulir = $formulirs->count();
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('dashboard.portalNasabah'),'subtitle' => __('dashboard.nasabahDesc'),'icon' => 'bi-person-circle','color' => 'green','count' => auth()->user()->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.portalNasabah')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.nasabahDesc')),'icon' => 'bi-person-circle','color' => 'green','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()->name)]); ?>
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

<div class="alert alert-info mb-5 flex items-start gap-3 reveal in-view">
    <i class="bi bi-house-heart mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div class="min-w-0 flex-1">
        <p class="font-semibold"><?php echo e(__('griya.title')); ?></p>
        <p class="text-sm opacity-90"><?php echo e(__('griya.subtitle')); ?></p>
    </div>
    <a href="<?php echo e(route('nasabah.pengajuan.index')); ?>" class="btn-primary btn-sm shrink-0">
        <i class="bi bi-eye" aria-hidden="true"></i> <?php echo e(__('griya.viewForm')); ?>

    </a>
</div>

<div class="grid gap-4 sm:grid-cols-3">
    <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('dashboard.myForms'),'value' => $totalFormulir,'icon' => 'bi-file-earmark-text','color' => 'blue','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('dashboard.myForms')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalFormulir),'icon' => 'bi-file-earmark-text','color' => 'blue','countup' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('slipGaji.title'),'value' => $totalSlipGaji,'icon' => 'bi-cash-coin','color' => 'amber','countup' => true,'sub' => __('slipGaji.latestPeriod').': '.$slipGajiTerbaru]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.title')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalSlipGaji),'icon' => 'bi-cash-coin','color' => 'amber','countup' => true,'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.latestPeriod').': '.$slipGajiTerbaru)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('koreksi.title'),'value' => $koreksiList->whereIn('status', ['baru','diproses'])->count(),'icon' => 'bi-megaphone','color' => 'red','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.title')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($koreksiList->whereIn('status', ['baru','diproses'])->count()),'icon' => 'bi-megaphone','color' => 'red','countup' => true]); ?>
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

<?php if($formulirs->isNotEmpty()): ?>
<div class="mt-6 space-y-4">
    <?php $__currentLoopData = $formulirs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formulir): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $st = $statusList[$formulir->status] ?? ['label' => ucfirst($formulir->status), 'class' => 'badge-secondary'];
            $bast = $formulir->bastDokumen;
            $bastTotal = $bast->count();
            $bastComplete = $bast->filter(fn ($dokumen) => $dokumen->sudahDiterima())->count();
            $bastDraft = $bast->contains(fn ($b) => $b->is_draft);
            $pct = $bastTotal > 0 ? round(($bastComplete / $bastTotal) * 100) : 0;
        ?>
        <div class="card reveal in-view overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-5 py-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-md">
                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h3 class="truncate font-bold text-text-primary"><?php echo e($formulir->nama_pemohon ?? auth()->user()->name); ?></h3>
                        <p class="truncate text-xs text-text-muted"><?php echo e($formulir->no_pengajuan); ?> &middot; <?php echo e($formulir->nama_berkas); ?></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge <?php echo e($st['class']); ?>"><?php echo e($st['label']); ?></span>
                    <?php if($bastDraft): ?><span class="badge badge-warning"><i class="bi bi-pencil-square"></i> <?php echo e(__('koreksi.draft')); ?></span><?php endif; ?>
                </div>
            </div>
            <div class="grid gap-4 px-5 py-4 md:grid-cols-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('table.nilai')); ?></p>
                    <p class="mt-1 font-bold tabular-nums text-text-primary">Rp <?php echo e(number_format((float) ($formulir->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('table.tanggal')); ?></p>
                    <p class="mt-1 text-sm font-semibold text-text-primary"><?php echo e($formulir->submitted_at?->format('d M Y') ?? $formulir->created_at->format('d M Y')); ?></p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('bast.progress')); ?></p>
                    <?php if($bastTotal > 0): ?>
                        <div class="mt-1.5 flex items-center gap-2">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full bg-bsi-green-600" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums text-text-muted"><?php echo e($bastComplete); ?>/<?php echo e($bastTotal); ?></span>
                        </div>
                    <?php else: ?>
                        <p class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-warning-border bg-warning-bg px-3 py-1 text-xs font-semibold text-warning-text">
                            <i class="bi bi-hourglass-split" aria-hidden="true"></i> <?php echo e(__('dashboard.bastPending')); ?>

                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 border-t border-border-subtle bg-surface-weak/50 px-5 py-3">
                <a href="<?php echo e(route('nasabah.pengajuan.show', $formulir)); ?>" class="btn-outline btn-sm">
                    <i class="bi bi-eye"></i> <?php echo e(__('dashboard.lihatDataFormulir')); ?>

                </a>
                <?php if($bastTotal > 0): ?>
                    <a href="<?php echo e(route('nasabah.bast.show', $bast->first()->id)); ?>" class="btn-outline btn-sm">
                        <i class="bi bi-clipboard-check"></i> <?php echo e(__('dashboard.lihatBast')); ?>

                    </a>
                <?php endif; ?>
                <button type="button" onclick="bsiOpenKoreksi('koreksi-modal-formulir-<?php echo e($formulir->id); ?>-x')" class="btn-warning btn-sm">
                    <i class="bi bi-megaphone"></i> <?php echo e(__('koreksi.reportBtn')); ?>

                </button>
            </div>
        </div>

        <?php if (isset($component)) { $__componentOriginalb5f01c1d6814235491f330a136348f01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5f01c1d6814235491f330a136348f01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.koreksi-modal','data' => ['sumber' => 'formulir','formulirId' => $formulir->id,'title' => __('koreksi.title') . ' - ' . __('koreksi.sourceForm')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('koreksi-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sumber' => 'formulir','formulir-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formulir->id),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('koreksi.title') . ' - ' . __('koreksi.sourceForm'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5f01c1d6814235491f330a136348f01)): ?>
<?php $attributes = $__attributesOriginalb5f01c1d6814235491f330a136348f01; ?>
<?php unset($__attributesOriginalb5f01c1d6814235491f330a136348f01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5f01c1d6814235491f330a136348f01)): ?>
<?php $component = $__componentOriginalb5f01c1d6814235491f330a136348f01; ?>
<?php unset($__componentOriginalb5f01c1d6814235491f330a136348f01); ?>
<?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
    <div class="card mt-6 reveal in-view">
        <div class="empty-state m-3">
        <span class="empty-icon"><i class="bi bi-folder-plus text-3xl" aria-hidden="true"></i></span>
        <p class="font-medium text-text-primary"><?php echo e(__('dashboard.noLinkedForm')); ?></p>
        <p class="mt-1 text-sm text-text-muted"><?php echo e(__('dashboard.noLinkedFormSub')); ?></p>
    </div>
    </div>
<?php endif; ?>

<?php if($koreksiList->isNotEmpty()): ?>
<div class="card mt-6 overflow-hidden reveal">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-danger-bg text-danger-text"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('koreksi.riwayat')); ?></h3>
        </div>
        <a href="<?php echo e(route('nasabah.koreksi.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-right"></i> <?php echo e(__('common.view')); ?></a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th><?php echo e(__('koreksi.source')); ?></th>
                    <th><?php echo e(__('koreksi.berkas')); ?></th>
                    <th><?php echo e(__('table.tanggal')); ?></th>
                    <th><?php echo e(__('table.status')); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $koreksiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $koreksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><span class="badge <?php echo e($koreksi->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($koreksi->sumberLabel()); ?></span></td>
                    <td class="font-medium text-text-primary"><?php echo e($koreksi->target() ?? '-'); ?></td>
                    <td><?php echo e($koreksi->created_at->format('d M Y')); ?></td>
                    <td><span class="badge <?php echo e($koreksi->statusBadgeClass()); ?>"><?php echo e($koreksi->statusLabel()); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\dashboard.blade.php ENDPATH**/ ?>