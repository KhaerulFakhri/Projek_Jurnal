<?php $__env->startSection('title', __('slipGaji.detailTitle')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('slipGaji.adminTitle'), 'url' => route('admin.slip-gaji.index')],
        ['label' => $slipGaji->periodeLabel()],
    ];

    $berkas = $slipGaji->berkas;
?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $slipGaji->periodeLabel(),'subtitle' => __('slipGaji.showSubtitle'),'icon' => 'bi-cash-coin','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($slipGaji->periodeLabel()),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.showSubtitle')),'icon' => 'bi-cash-coin','color' => 'green']); ?>
        <a href="<?php echo e(route('admin.slip-gaji.index')); ?>" class="btn-outline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> <?php echo e(__('common.back')); ?>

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

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            
            <div class="card p-5">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('slipGaji.periode')); ?></p>
                        <p class="mt-1 font-semibold text-text-primary"><?php echo e($slipGaji->periodeLabel()); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('slipGaji.penghasilan')); ?></p>
                        <p class="mt-1 font-semibold tabular-nums text-text-primary">
                            <?php echo e($slipGaji->penghasilan !== null ? formatRupiah($slipGaji->penghasilan) : '-'); ?>

                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('slipGaji.jenisBerkas')); ?></p>
                        <span class="badge <?php echo e($slipGaji->isFoto() ? 'badge-warning' : 'badge-primary'); ?> mt-1">
                            <i class="bi <?php echo e($slipGaji->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf'); ?>"></i>
                            <?php echo e($slipGaji->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen')); ?>

                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('table.tanggal')); ?></p>
                        <p class="mt-1 text-sm text-text-primary"><?php echo e($slipGaji->created_at->format('d M Y H:i')); ?></p>
                    </div>
                </div>

                <?php if($slipGaji->keterangan): ?>
                    <div class="mt-5 border-t border-border-subtle pt-5">
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('slipGaji.keterangan')); ?></p>
                        <p class="mt-1 text-sm whitespace-pre-line text-text-secondary"><?php echo e($slipGaji->keterangan); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="card overflow-hidden">
                <div class="border-b border-border-subtle px-6 py-4">
                    <h2 class="t-h3 flex items-center gap-2">
                        <i class="bi bi-paperclip" aria-hidden="true"></i>
                        <?php echo e(__('slipGaji.file')); ?>

                    </h2>
                </div>

                <?php if($berkas === null): ?>
                    <div class="px-6 py-10 text-center">
                        <span class="empty-icon mx-auto"><i class="bi bi-inbox text-3xl text-text-faint" aria-hidden="true"></i></span>
                        <p class="mt-3 text-sm font-semibold text-text-primary"><?php echo e(__('slipGaji.belumAdaBerkas')); ?></p>
                        <p class="text-sm text-text-muted"><?php echo e(__('slipGaji.belumAdaBerkasSub')); ?></p>
                    </div>
                <?php else: ?>
                    <div class="card-body">
                        <div class="flex flex-wrap items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border
                                         <?php echo e($slipGaji->isFoto() ? 'badge-warning' : 'badge-primary'); ?> bg-surface-weak">
                                <i class="bi <?php echo e($berkas->icon()); ?> text-2xl" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-text-primary"><?php echo e($berkas->original_name); ?></p>
                                <p class="mt-0.5 text-xs text-text-muted">
                                    <?php echo e($berkas->ekstensiLabel()); ?> &middot; <?php echo e($berkas->ukuranTerbaca()); ?>

                                    &middot; <?php echo e($berkas->created_at->format('d M Y H:i')); ?>

                                </p>
                            </div>
                            <a href="<?php echo e(route('berkas.download', $berkas)); ?>" class="btn-primary btn-sm">
                                <i class="bi bi-download" aria-hidden="true"></i> <?php echo e(__('common.download')); ?>

                            </a>
                        </div>

                        <?php if($slipGaji->isFoto()): ?>
                            <div class="mt-5 overflow-hidden rounded-xl border border-border-subtle bg-surface-weak">
                                <img src="<?php echo e(route('berkas.preview', $berkas)); ?>"
                                     alt="<?php echo e(__('slipGaji.previewAlt')); ?>"
                                     class="max-h-[520px] w-full object-contain">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php if($riwayatNasabah->isNotEmpty()): ?>
                <div class="card overflow-hidden">
                    <div class="border-b border-border-subtle px-6 py-4">
                        <h2 class="t-h3 flex items-center gap-2">
                            <i class="bi bi-clock-history" aria-hidden="true"></i>
                            <?php echo e(__('slipGaji.riwayatNasabah')); ?>

                            <span class="badge badge-info"><?php echo e($riwayatNasabah->count()); ?></span>
                        </h2>
                    </div>
                    <ul class="divide-y divide-[color:var(--border-subtle)]">
                        <?php $__currentLoopData = $riwayatNasabah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex flex-wrap items-center justify-between gap-3 px-6 py-3.5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <i class="bi <?php echo e($r->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf'); ?> text-lg text-text-muted"
                                       aria-hidden="true"></i>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-text-primary"><?php echo e($r->periodeLabel()); ?></p>
                                        <p class="truncate text-xs text-text-muted">
                                            <?php echo e($r->penghasilan !== null ? formatRupiah($r->penghasilan) : '-'); ?>

                                            <?php if($r->berkas): ?>
                                                &middot; <?php echo e($r->berkas->original_name); ?>

                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <a href="<?php echo e(route('admin.slip-gaji.show', $r)); ?>" class="btn-outline btn-sm">
                                    <i class="bi bi-eye" aria-hidden="true"></i> <?php echo e(__('common.view')); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="space-y-5">
            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['title' => __('common.nasabah'),'icon' => 'bi-person','tone' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('common.nasabah')),'icon' => 'bi-person','tone' => 'blue']); ?>
                <?php if($slipGaji->user): ?>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('auth.fullName')); ?></dt>
                            <dd class="mt-0.5 text-sm font-semibold text-text-primary"><?php echo e($slipGaji->user->name); ?></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('auth.email')); ?></dt>
                            <dd class="mt-0.5 break-all text-sm text-text-primary"><?php echo e($slipGaji->user->email); ?></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('profile.noRekening')); ?></dt>
                            <dd class="mt-0.5 text-sm tabular-nums text-text-primary">
                                <?php echo e($slipGaji->user->no_rekening ?? '-'); ?>

                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('profile.nik')); ?></dt>
                            <dd class="mt-0.5 text-sm tabular-nums text-text-primary">
                                <?php echo e($slipGaji->user->nik ?? '-'); ?>

                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 space-y-2 border-t border-border-subtle pt-5">
                        <a href="<?php echo e(route('admin.users.index', ['search' => $slipGaji->user->email])); ?>" class="btn-outline w-full justify-start">
                            <i class="bi bi-person-vcard" aria-hidden="true"></i> <?php echo e(__('slipGaji.lihatDataNasabah')); ?>

                        </a>
                        <a href="<?php echo e(route('admin.slip-gaji.index', ['user_id' => $slipGaji->user_id])); ?>"
                           class="btn-outline w-full justify-start">
                            <i class="bi bi-cash-stack" aria-hidden="true"></i> <?php echo e(__('slipGaji.semuaSlipGajiNasabah')); ?>

                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-text-muted">-</p>
                <?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\slip-gaji\show.blade.php ENDPATH**/ ?>