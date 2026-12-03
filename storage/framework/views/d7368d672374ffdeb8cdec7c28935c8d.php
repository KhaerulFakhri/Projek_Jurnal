<?php $__env->startSection('title', __('berkasNasabah.title') . ' - ' . ($nasabah->name ?? '-')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.berkasNasabah'), 'url' => route('admin.berkas-nasabah.index')],
        ['label' => $nasabah->name ?? '-'],
    ];

    $menunggu = $berkas->filter(function ($b) use ($bastMap) {
        $bast = $bastMap->get($b->id);
        return $bast && $bast->statusBast()->menungguVerifikasi();
    })->count();
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $nasabah->name ?? '-','subtitle' => __('berkasNasabah.detailDesc'),'icon' => 'bi-folder2-open','color' => 'amber','count' => $berkas->count() . ' ' . __('berkasNasabah.fileCount')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($nasabah->name ?? '-'),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.detailDesc')),'icon' => 'bi-folder2-open','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($berkas->count() . ' ' . __('berkasNasabah.fileCount'))]); ?>
    <a href="<?php echo e(route('admin.berkas-nasabah.index')); ?>" class="btn-outline btn-sm">
        <i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?>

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

<?php
    $initials = strtoupper(substr(trim($nasabah->name ?? ''), 0, 1));
?>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card reveal in-view p-0">
            <div class="card-header flex items-center justify-between gap-3">
                <h3 class="font-bold"><?php echo e(__('berkasNasabah.fileList')); ?></h3>
                <?php if($menunggu > 0): ?>
                    <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> <?php echo e($menunggu); ?> <?php echo e(__('berkasNasabah.menungguVerifikasi')); ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $berkas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $bast = $bastMap->get($b->id);
                        $status = $bast ? $bast->statusBast() : null;
                    ?>
                    <div class="rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white text-text-muted shadow-sm ring-1 ring-border-subtle">
                                    <?php if($b->isFoto()): ?>
                                        <img src="<?php echo e(route('berkas.preview', $b)); ?>" alt="" class="h-full w-full object-cover" loading="lazy">
                                    <?php else: ?>
                                        <i class="bi <?php echo e($b->icon()); ?> text-lg"></i>
                                    <?php endif; ?>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-text-primary"><?php echo e($b->original_name); ?></p>
                                    <p class="text-xs text-text-muted">
                                        <?php echo e($b->ekstensiLabel()); ?> &middot; <?php echo e($b->ukuranTerbaca()); ?> &middot; <?php echo e($b->created_at->format('d M Y H:i')); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <?php if($bast): ?>
                                    <span class="badge <?php echo e($status->badgeClass()); ?>"><i class="bi <?php echo e($status->icon()); ?>"></i> <?php echo e($status->label()); ?></span>
                                <?php elseif($b->kekuranganBerkas): ?>
                                    <span class="badge <?php echo e($b->kekuranganBerkas->statusBadgeClass()); ?>"><?php echo e($b->kekuranganBerkas->statusLabel()); ?></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?php echo e(__('berkasNasabah.otherUpload')); ?></span>
                                <?php endif; ?>
                                <button type="button"
                                        class="btn-outline btn-sm"
                                        title="<?php echo e(__('common.view')); ?>"
                                        data-url="<?php echo e(route('berkas.preview', $b)); ?>"
                                        data-image="<?php echo e($b->isFoto() ? 1 : 0); ?>"
                                        data-nama="<?php echo e($b->original_name); ?>"
                                        data-doc="<?php echo e($b->nama_berkas); ?>"
                                        data-download="<?php echo e(route('berkas.download', $b)); ?>"
                                        x-on:click="$dispatch('berkas-preview-open', { url: $el.dataset.url, image: $el.dataset.image === '1', nama: $el.dataset.nama, doc: $el.dataset.doc, download: $el.dataset.download })">
                                    <i class="bi bi-eye"></i> <?php echo e(__('common.view')); ?>

                                </button>
                                <a href="<?php echo e(route('berkas.download', $b)); ?>" class="btn-outline btn-sm" title="<?php echo e(__('common.download')); ?>">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>

                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle pt-2.5">
                            <p class="min-w-0 truncate text-xs text-text-muted">
                                <?php if($bast): ?>
                                    <a href="<?php echo e(route('admin.bast.edit', $bast->id)); ?>" class="font-semibold text-text-primary hover:underline">
                                        <i class="bi bi-clipboard-check"></i> <?php echo e($bast->nama_dokumen); ?>

                                    </a>
                                    <?php if($bast->pengajuan?->no_pengajuan): ?>
                                        &middot; <a href="<?php echo e(route('admin.pengajuan.show', $bast->pengajuan_id)); ?>" class="hover:underline"><?php echo e($bast->pengajuan->no_pengajuan); ?></a>
                                    <?php endif; ?>
                                <?php elseif($b->kekuranganBerkas): ?>
                                    <span><i class="bi bi-folder2-open"></i> <?php echo e($b->kekuranganBerkas->nama_berkas); ?></span>
                                <?php else: ?>
                                    <span><i class="bi bi-file-earmark"></i> <?php echo e(__('berkasNasabah.otherUpload')); ?></span>
                                <?php endif; ?>
                            </p>

                            <?php if($bast && in_array($status?->value, ['menunggu', 'ditolak'], true)): ?>
                                <form method="POST" action="<?php echo e(route('admin.bast.verify', $bast->id)); ?>" class="flex items-center gap-2" onsubmit="return confirm('<?php echo e(__('berkasNasabah.verifyConfirm')); ?>')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" name="status" value="diterima" class="btn-success btn-sm" title="<?php echo e(__('bast.accept')); ?>">
                                        <i class="bi bi-check-circle"></i> <?php echo e(__('bast.accept')); ?>

                                    </button>
                                    <button type="submit" name="status" value="ditolak" class="btn-danger btn-sm" title="<?php echo e(__('bast.reject')); ?>">
                                        <i class="bi bi-x-circle"></i> <?php echo e(__('bast.reject')); ?>

                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['message' => __('berkasNasabah.noBerkas'),'sub' => __('berkasNasabah.noBerkasSub'),'icon' => 'bi-folder2-open']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.noBerkas')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkasNasabah.noBerkasSub')),'icon' => 'bi-folder2-open']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="card reveal in-view p-0">
            <div class="card-header"><h3 class="font-bold"><?php echo e(__('common.nasabah')); ?></h3></div>
            <div class="card-body space-y-4 text-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-lg font-extrabold text-white shadow-md">
                    <?php echo e($initials ?: '?'); ?>

                </span>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-text-muted"><?php echo e(__('common.nasabah')); ?></dt>
                        <dd class="font-semibold text-text-primary"><?php echo e($nasabah->name ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-text-muted"><?php echo e(__('profile.noRekening')); ?></dt>
                        <dd class="font-semibold text-text-primary"><?php echo e($nasabah->no_rekening ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-text-muted"><?php echo e(__('berkasNasabah.fileCount')); ?></dt>
                        <dd><span class="badge badge-secondary"><i class="bi bi-file-earmark"></i> <?php echo e($berkas->count()); ?></span></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php echo $__env->make('partials.berkas-preview', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/berkas-nasabah/show.blade.php ENDPATH**/ ?>