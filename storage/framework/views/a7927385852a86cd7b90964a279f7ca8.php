<?php $__env->startSection('title', __('kekurangan.createTitle')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin'), 'url' => route('admin.kekurangan.index')],
        ['label' => __('kekurangan.createTitle')],
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <i class="bi bi-folder2-open text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e(__('kekurangan.createTitle')); ?></h2>
                    <p class="text-sm text-text-muted"><?php echo e(__('kekurangan.createSub')); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('admin.kekurangan.index')); ?>" class="btn-outline">
                <i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?>

            </a>
        </div>
    </div>

    
    <div class="card reveal in-view p-0">
        <div class="card-header">
            <h3 class="font-bold"><?php echo e(__('kekurangan.chooseForm')); ?></h3>
        </div>
        <form method="GET" action="<?php echo e(route('admin.kekurangan.create')); ?>" class="p-5">
            <div class="flex flex-wrap items-start gap-3">
                <div class="min-w-[280px] flex-1">
                    <select name="formulir" class="form-select w-full">
                        <option value="">-- <?php echo e(__('kekurangan.selectForm')); ?> --</option>
                        <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>" <?php if($pengajuan && $pengajuan->id === $p->id): echo 'selected'; endif; ?>>
                                <?php echo e($p->nama_pemohon ?: 'Tanpa Nama'); ?> - <?php echo e($p->no_pengajuan ?: '#' . $p->id); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel"></i> <?php echo e(__('common.filter')); ?>

                </button>
            </div>
            <p class="mt-2 text-xs text-text-muted"><?php echo e(__('kekurangan.chooseFormHint')); ?></p>
        </form>
    </div>

    <?php if($pengajuan): ?>
        <form method="POST" action="<?php echo e(route('admin.kekurangan.store')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="formulir_id" value="<?php echo e($pengajuan->id); ?>">

            
            <div class="card reveal in-view p-0">
                <div class="card-header">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                        <h3 class="font-bold"><?php echo e($pengajuan->nama_pemohon ?: 'Tanpa Nama'); ?> - <?php echo e($pengajuan->no_pengajuan ?: '#' . $pengajuan->id); ?></h3>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th class="w-12"><?php echo e(__('common.no')); ?></th>
                                <th><?php echo e(__('bast.documentName')); ?></th>
                                <th class="w-40"><?php echo e(__('table.status')); ?></th>
                                <th class="w-40"><?php echo e(__('kekurangan.alreadyRequested')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $bastItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $row = $bastRows->get($item);
                                $finished = $row && $row->sudahDiterima();
                                $checked = old('bast_items', null) === null
                                    ? ($preselect !== 0 && $row && (int) $row->id === (int) $preselect)
                                    : in_array($item, old('bast_items', []), true);
                            ?>
                            <tr class="<?php echo e($finished ? 'opacity-60' : ''); ?>">
                                <td class="font-medium"><?php echo e($index + 1); ?></td>
                                <td class="font-medium"><?php echo e($item); ?></td>
                                <td>
                                    <?php if($row): ?>
                                        <span class="badge <?php echo e($row->statusBadgeClass()); ?>"><?php echo e($row->statusLabel()); ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-danger"><?php echo e(__('bast.statusBelum')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($finished): ?>
                                        <span class="text-xs text-success-text"><i class="bi bi-check-circle"></i> <?php echo e(__('kekurangan.statusDiterima')); ?></span>
                                    <?php elseif($row && $row->kekuranganBerkas->isNotEmpty()): ?>
                                        <?php
                                            $openCount = $row->kekuranganBerkas->filter(fn ($r) => $r->status->masihTerbuka() || $r->status->value === 'menunggu_verifikasi')->count();
                                        ?>
                                        <?php if($openCount > 0): ?>
                                            <span class="text-xs text-warning-text"><i class="bi bi-exclamation-triangle"></i> <?php echo e($openCount); ?>x</span>
                                        <?php else: ?>
                                            <span class="text-xs text-text-faint"><i class="bi bi-check-circle"></i> pernah</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xs text-text-faint">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if(!$finished): ?>
                                        <input type="checkbox" name="bast_items[]" value="<?php echo e($item); ?>" <?php if($checked): echo 'checked'; endif; ?> class="h-4 w-4">
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php $__errorArgs = ['bast_items'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="px-5 py-2 text-sm text-danger-text"><i class="bi bi-exclamation-circle"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold"><?php echo e(__('kekurangan.instruksi')); ?></h3></div>
                <div class="card-body space-y-4">
                    <div>
                        <label for="instruksi" class="form-label"><?php echo e(__('kekurangan.instruksi')); ?> <span class="text-danger-text">*</span></label>
                        <textarea name="instruksi" id="instruksi" rows="3" maxlength="2000" required
                                  class="form-input w-full <?php $__errorArgs = ['instruksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                  placeholder="<?php echo e(__('kekurangan.instruksiPlaceholder')); ?>"><?php echo e(old('instruksi')); ?></textarea>
                        <?php $__errorArgs = ['instruksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="tenggat" class="form-label"><?php echo e(__('kekurangan.tenggat')); ?></label>
                        <input type="date" name="tenggat" id="tenggat" value="<?php echo e(old('tenggat')); ?>" min="<?php echo e(now()->toDateString()); ?>" class="form-input w-full sm:w-64">
                        <?php $__errorArgs = ['tenggat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold"><?php echo e(__('kekurangan.customDoc')); ?></h3></div>
                <div class="card-body space-y-4">
                    <p class="text-xs text-text-muted"><?php echo e(__('kekurangan.customDocHint')); ?></p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama_berkas" class="form-label"><?php echo e(__('kekurangan.customDocName')); ?></label>
                            <input type="text" name="nama_berkas" id="nama_berkas" maxlength="255" value="<?php echo e(old('nama_berkas')); ?>" class="form-input w-full">
                        </div>
                        <div>
                            <label for="kategori" class="form-label"><?php echo e(__('kekurangan.category')); ?></label>
                            <select name="kategori" id="kategori" class="form-select w-full">
                                <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val); ?>" <?php if(old('kategori', 'dokumen') === $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <a href="<?php echo e(route('admin.kekurangan.index')); ?>" class="btn-outline">
                    <i class="bi bi-x-lg"></i> <?php echo e(__('common.cancel')); ?>

                </a>
                <button type="submit" class="btn-warning">
                    <i class="bi bi-send"></i> <?php echo e(__('kekurangan.send')); ?>

                </button>
            </div>
        </form>
    <?php else: ?>
        <div class="card">
            <div class="card-body flex flex-col items-center gap-3 py-14 text-center">
                <i class="bi bi-folder2-open text-4xl text-text-muted" aria-hidden="true"></i>
                <p class="text-sm text-text-muted"><?php echo e(__('kekurangan.noFormSelected')); ?></p>
            </div>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\kekurangan\create.blade.php ENDPATH**/ ?>