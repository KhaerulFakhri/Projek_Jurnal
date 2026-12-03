<?php $__env->startSection('title', __('menu.kelolaBast')); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kelolaBast'), 'url' => route('admin.bast.index')],
        ['label' => $bastGroup->nama_nasabah ?? '-'],
    ];

    $statusOptions = ['Ada', 'Tidak Ada'];
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">BAST - <?php echo e($bastGroup->nama_nasabah ?? '-'); ?></h2>
                    <p class="text-sm text-text-muted"><?php echo e(__('bast.manageDesc')); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('admin.bast.index')); ?>" class="btn-outline">
                <i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?>

            </a>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('admin.bast.update', $bastGroup->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="card reveal in-view overflow-hidden p-0">
            <div class="card-header">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                    <h3 class="font-bold"><?php echo e(__('bast.documentList')); ?></h3>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th class="w-12"><?php echo e(__('common.no')); ?></th>
                            <th><?php echo e(__('bast.documentName')); ?></th>
                            <th class="w-44"><?php echo e(__('table.status')); ?></th>
                            <th class="w-48"><?php echo e(__('table.tanggal')); ?></th>
                            <th><?php echo e(__('bast.description')); ?></th>
                            <th class="w-80"><?php echo e(__('bast.berkas')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $bastItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $itemKey = \App\Models\BastDokumen::getDocKey($item);
                            $existing = $allBast->get($itemKey);
                            $statusBast = $existing?->statusBast();
                        ?>
                        <tr>
                            <td class="font-medium"><?php echo e($index + 1); ?></td>
                            <td class="font-medium"><?php echo e($item); ?></td>
                            <td>
                                <select name="bast_status[<?php echo e($itemKey); ?>]" class="form-select">
                                    <option value="">-- <?php echo e(__('common.choose')); ?> --</option>
                                    <?php $__currentLoopData = $statusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt); ?>" <?php if($existing && $existing->status === $opt): echo 'selected'; endif; ?>><?php echo e($opt === 'Ada' ? __('bast.statusAda') : __('bast.statusTidakAda')); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td>
                                <input type="date" name="bast_tanggal[<?php echo e($itemKey); ?>]" class="form-input" value="<?php echo e($existing?->tanggal_penerimaan?->format('Y-m-d') ?? ''); ?>">
                            </td>
                            <td>
                                <input type="text" name="bast_keterangan[<?php echo e($itemKey); ?>]" class="form-input" placeholder="<?php echo e(__('bast.description')); ?>" value="<?php echo e($existing?->keterangan ?? ''); ?>">
                            </td>
                            <td>
                                <div class="space-y-2">
                                    <span class="badge <?php echo e($existing?->statusBadgeClass() ?? 'badge-danger'); ?>">
                                        <i class="bi <?php echo e($statusBast?->icon() ?? 'bi-dash-circle'); ?>"></i> <?php echo e($statusBast?->label() ?? __('bast.statusBelum')); ?>

                                    </span>

                                    <?php if($existing && $existing->berkas): ?>
                                        <a href="<?php echo e(route('berkas.download', $existing->berkas)); ?>" class="btn-outline btn-sm w-full">
                                            <i class="bi <?php echo e($existing->berkas->icon()); ?>"></i> <?php echo e($existing->berkas->original_name); ?>

                                        </a>
                                    <?php endif; ?>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <?php if($statusBast?->menungguVerifikasi()): ?>
                                            <form method="POST" action="<?php echo e(route('admin.bast.verify', $existing)); ?>">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="status" value="diterima">
                                                <button type="submit" class="btn-success btn-sm"><i class="bi bi-check-circle"></i> <?php echo e(__('bast.accept')); ?></button>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('admin.bast.verify', $existing)); ?>" onsubmit="return confirm('<?php echo e(__('bast.reject')); ?>?')">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="btn-danger btn-sm"><i class="bi bi-x-circle"></i> <?php echo e(__('bast.reject')); ?></button>
                                            </form>
                                        <?php elseif($statusBast?->perluDilengkapi()): ?>
                                            <details class="w-full">
                                                <summary class="cursor-pointer select-none text-xs font-semibold text-warning-text">
                                                    <i class="bi bi-megaphone"></i> <?php echo e(__('bast.requestMissing')); ?>

                                                </summary>
                                                <form method="POST" action="<?php echo e(route('admin.bast.minta-lengkapi', $existing)); ?>" class="mt-2 space-y-2 rounded-lg border border-border-subtle bg-surface-weak p-2">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="text" name="instruksi" maxlength="2000" placeholder="<?php echo e(__('bast.missingText')); ?>" class="form-input w-full text-xs">
                                                    <div class="flex items-center gap-2">
                                                        <input type="date" name="tenggat" min="<?php echo e(now()->toDateString()); ?>" class="form-input w-full text-xs">
                                                        <button type="submit" class="btn-warning btn-xs"><i class="bi bi-send"></i></button>
                                                    </div>
                                                </form>
                                            </details>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="flex flex-wrap items-center justify-end gap-3 pt-4">
            <label class="me-auto inline-flex items-center gap-2 text-sm font-medium text-text-secondary">
                <input type="checkbox" name="is_draft" value="1" <?php if(old('is_draft', $bastGroup->is_draft)): echo 'checked'; endif; ?> class="h-4 w-4 rounded border-border-subtle text-bsi-gold-600 focus:ring-bsi-gold-500">
                <?php echo e(__('bast.saveAsDraft')); ?>

            </label>
            <a href="<?php echo e(route('admin.bast.index')); ?>" class="btn-outline">
                <i class="bi bi-x-lg"></i> <?php echo e(__('common.cancel')); ?>

            </a>
            <button type="submit" class="btn-warning">
                <i class="bi bi-check2-circle"></i> <?php echo e(__('bast.save')); ?>

            </button>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\bast\edit.blade.php ENDPATH**/ ?>