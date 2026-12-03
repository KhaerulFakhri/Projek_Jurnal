<?php $__env->startSection('title', __('bast.createTitle')); ?>


<?php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('bast.createTitle')]]; ?>

<?php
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
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e(__('bast.createTitle')); ?></h2>
                    <p class="text-sm text-text-muted"><?php echo e(__('bast.createDesc')); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('admin.bast.index')); ?>" class="btn-outline">
                <i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?>

            </a>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('admin.bast.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="card reveal in-view overflow-hidden p-0">
            <div class="card-header">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                    <h3 class="font-bold"><?php echo e(__('bast.documentList')); ?></h3>
                </div>
            </div>

            <div class="space-y-4 border-b border-border-subtle px-6 py-4">
                <?php if($pengajuan): ?>
                    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-warning-border bg-warning-bg px-4 py-3 text-sm text-warning-text">
                        <i class="bi bi-link-45deg"></i>
                        <span><?php echo e(__('bast.linkedToForm')); ?>:
                            <a href="<?php echo e(route('admin.pengajuan.show', $pengajuan)); ?>" class="font-semibold underline hover:no-underline"><?php echo e($pengajuan->no_pengajuan); ?></a>
                            <?php if($pengajuan->nama_pemohon): ?> — <?php echo e($pengajuan->nama_pemohon); ?><?php endif; ?>
                        </span>
                        <a href="<?php echo e(route('admin.bast.create')); ?>" class="ms-auto text-xs font-semibold underline hover:no-underline"><i class="bi bi-x-lg"></i> <?php echo e(__('bast.unlink')); ?></a>
                    </div>
                    <input type="hidden" name="pengajuan_id" value="<?php echo e($pengajuan->id); ?>">
                <?php endif; ?>
                <div>
                    <label for="nama_nasabah" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('bast.customerName')); ?></label>
                    <input type="text" name="nama_nasabah" id="nama_nasabah" class="form-input max-w-xl" placeholder="<?php echo e(__('bast.namePlaceholder')); ?>" value="<?php echo e(old('nama_nasabah', $pengajuan->nama_pemohon ?? '')); ?>">
                    <?php $__errorArgs = ['nama_nasabah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $bastItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $itemKey = \App\Models\BastDokumen::getDocKey($item);
                        ?>
                        <tr>
                            <td class="font-medium"><?php echo e($index + 1); ?></td>
                            <td class="font-medium"><?php echo e($item); ?></td>
                            <td>
                                <select name="bast_status[<?php echo e($itemKey); ?>]" class="form-select">
                                    <option value="">-- <?php echo e(__('common.choose')); ?> --</option>
                                    <?php $__currentLoopData = $statusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt); ?>" <?php if((string) old("bast_status.{$itemKey}") === $opt): echo 'selected'; endif; ?>><?php echo e($opt === 'Ada' ? __('bast.statusAda') : __('bast.statusTidakAda')); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td>
                                <input type="date" name="bast_tanggal[<?php echo e($itemKey); ?>]" class="form-input">
                            </td>
                            <td>
                                <input type="text" name="bast_keterangan[<?php echo e($itemKey); ?>]" class="form-input" placeholder="<?php echo e(__('bast.description')); ?>">
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="flex flex-wrap items-center justify-end gap-3 pt-4">
            <label class="me-auto inline-flex items-center gap-2 text-sm font-medium text-text-secondary">
                <input type="checkbox" name="is_draft" value="1" <?php if(old('is_draft', true)): echo 'checked'; endif; ?> class="h-4 w-4 rounded border-border-subtle text-bsi-gold-600 focus:ring-bsi-gold-500">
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



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\bast\create.blade.php ENDPATH**/ ?>