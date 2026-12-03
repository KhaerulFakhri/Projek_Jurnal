<?php $__env->startPush('styles'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/form-paper.css'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('title', __('bast.title') . ' - ' . $group->nama_nasabah); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.dataBast'), 'url' => route('nasabah.bast.index')],
        ['label' => $group->nama_nasabah ?? '-'],
    ];

    $total = $items->count();
    $complete = $items->filter(fn ($item) => $item->sudahDiterima())->count();
    $menunggu = $items->filter(fn ($item) => $item->statusBast()->menungguVerifikasi())->count();
    $isDraft = (int) $items->first()?->is_draft === 1;

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="no-print card p-0 reveal in-view">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-lg">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e($group->nama_nasabah ?? '-'); ?></h2>
                    <p class="text-sm text-text-muted">
                        <?php echo e($group->pengajuan?->no_pengajuan ?? __('bast.notLinked')); ?>

                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?php if($isDraft): ?>
                    <span class="badge badge-warning"><i class="bi bi-pencil-square"></i> <?php echo e(__('bast.statusDraft')); ?></span>
                <?php endif; ?>
                <span class="badge <?php echo e($complete == $total && $total > 0 ? 'badge-success' : ($complete > 0 ? 'badge-warning' : 'badge-danger')); ?>">
                    <?php echo e($complete); ?>/<?php echo e($total); ?> <?php echo e(__('bast.progress')); ?>

                </span>
                <?php if($menunggu > 0): ?>
                    <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> <?php echo e($menunggu); ?> <?php echo e(__('bast.menungguCount')); ?></span>
                <?php endif; ?>
                <a href="<?php echo e(route('nasabah.bast.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
            </div>
        </div>
        <div class="px-6 py-3.5 text-sm text-text-muted">
            <?php echo e(__('bast.customerDocsDesc')); ?>

        </div>
    </div>

    
    <div class="card overflow-hidden reveal">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12"><?php echo e(__('common.no')); ?></th>
                        <th><?php echo e(__('bast.documentName')); ?></th>
                        <th class="w-44"><?php echo e(__('table.status')); ?></th>
                        <th class="w-64"><?php echo e(__('bast.berkas')); ?></th>
                        <th class="w-64"><?php echo e(__('bast.upload')); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusBast = $item->statusBast();
                        $berkas = $item->berkas;
                        $bisaUpload = $statusBast->perluDilengkapi();
                    ?>
                    <tr>
                        <td class="font-medium text-text-primary"><?php echo e($i + 1); ?></td>
                        <td class="font-medium text-text-primary"><?php echo e($item->nama_dokumen); ?></td>
                        <td>
                            <span class="badge <?php echo e($item->statusBadgeClass()); ?>">
                                <i class="bi <?php echo e($item->statusBast()->icon()); ?>"></i> <?php echo e($item->statusLabel()); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($berkas): ?>
                                <a href="<?php echo e(route('berkas.download', $berkas)); ?>" class="btn-outline btn-sm">
                                    <i class="bi <?php echo e($berkas->icon()); ?>"></i> <?php echo e($berkas->original_name); ?>

                                </a>
                                <?php if($item->uploaded_at): ?>
                                    <p class="mt-1 text-xs text-text-muted"><?php echo e(__('bast.uploadedAt')); ?>: <?php echo e($item->uploaded_at->format('d M Y H:i')); ?></p>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-xs text-text-faint">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($bisaUpload): ?>
                                <form method="POST" action="<?php echo e(route('nasabah.bast.upload', $item)); ?>" enctype="multipart/form-data" class="flex flex-wrap items-end gap-2">
                                    <?php echo csrf_field(); ?>
                                    <div class="min-w-[180px] flex-1">
                                        <input type="file" name="berkas" id="berkas_<?php echo e($item->id); ?>" required
                                               accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx"
                                               class="form-input w-full <?php $__errorArgs = ['berkas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <p class="form-hint"><?php echo e($formatUpload); ?></p>
                                        <?php $__errorArgs = ['berkas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <button type="submit" class="btn-warning btn-sm">
                                        <i class="bi bi-cloud-arrow-up"></i> <?php echo e($berkas ? __('kekurangan.uploadAgain') : __('bast.upload')); ?>

                                    </button>
                                </form>
                            <?php elseif($statusBast->menungguVerifikasi()): ?>
                                <span class="text-xs font-medium text-warning-text"><i class="bi bi-hourglass-split"></i> <?php echo e(__('kekurangan.alreadyFulfilled')); ?></span>
                            <?php else: ?>
                                <span class="text-xs font-medium text-success-text"><i class="bi bi-check-circle"></i> <?php echo e(__('kekurangan.statusDiterima')); ?></span>
                            <?php endif; ?>

                            <?php if($item->catatan_admin): ?>
                                <p class="mt-1.5 text-xs text-text-muted"><i class="bi bi-chat-left-text"></i> <?php echo e($item->catatan_admin); ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 5,'message' => __('bast.emptyDocs'),'icon' => 'bi-clipboard-x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 5,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('bast.emptyDocs')),'icon' => 'bi-clipboard-x']); ?>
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

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\bast\show.blade.php ENDPATH**/ ?>