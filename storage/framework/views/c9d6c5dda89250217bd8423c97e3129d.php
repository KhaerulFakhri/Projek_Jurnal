<?php $__env->startSection('title', __('bast.title') . ' - ' . $bastGroup->nama_nasabah); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')],
        ['label' => __('bast.title'), 'url' => route('branch-manager.bast.index')],
        ['label' => $bastGroup->nama_nasabah],
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-sky-500 to-blue-700 text-white shadow-lg shadow-sky-500/30">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e($bastGroup->nama_nasabah); ?></h2>
                    <p class="text-sm text-text-muted">
                        <?php echo e($allBast->count()); ?> <?php echo e(__('bast.documentCount')); ?> &middot; <?php echo e(__('table.noFormulir')); ?>: <?php echo e($bastGroup->pengajuan?->no_pengajuan ?? '-'); ?>

                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-secondary"><i class="bi bi-eye"></i> <?php echo e(__('dashboard.readOnly')); ?></span>
                <a href="<?php echo e(route('branch-manager.bast.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12"><?php echo e(__('common.no')); ?></th>
                        <th><?php echo e(__('bast.documentName')); ?></th>
                        <th class="text-center"><?php echo e(__('table.status')); ?></th>
                        <th class="text-center"><?php echo e(__('table.tanggal')); ?></th>
                        <th><?php echo e(__('bast.description')); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $allBast; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bast): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center font-medium"><?php echo e($index + 1); ?></td>
                        <td class="font-medium"><?php echo e($bast->nama_dokumen); ?></td>
                        <td class="text-center">
                            <span class="badge <?php echo e(match($bast->status) {
                                'Ada' => 'badge-success',
                                'Tidak Ada' => 'badge-danger',
                                'Dalam Proses' => 'badge-warning',
                                default => 'badge-secondary',
                            }); ?>"><?php echo e($bast->status); ?></span>
                        </td>
                        <td class="text-center"><?php echo e($bast->tanggal_penerimaan?->format('d M Y') ?? '-'); ?></td>
                        <td><?php echo e($bast->keterangan ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="empty-icon"><i class="bi bi-clipboard-x text-3xl"></i></span>
                                <p class="font-medium text-text-primary"><?php echo e(__('bast.emptyDocs')); ?></p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\bast\show.blade.php ENDPATH**/ ?>