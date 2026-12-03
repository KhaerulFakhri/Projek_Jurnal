<?php $__env->startSection('title', __('kekurangan.title') . ' - ' . ($kekurangan->nama_berkas ?? '-')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin'), 'url' => route('admin.kekurangan.index')],
        ['label' => $kekurangan->nama_berkas ?? '-'],
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <span class="flex h-7 w-7 items-center justify-center"><i class="bi <?php echo e($kekurangan->kategori->icon()); ?> text-xl"></i></span>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e($kekurangan->nama_berkas); ?></h2>
                    <p class="text-sm text-text-muted"><?php echo e($kekurangan->user?->name ?? '-'); ?></p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge <?php echo e($kekurangan->statusBadgeClass()); ?>"><?php echo e($kekurangan->statusLabel()); ?></span>
                <a href="<?php echo e(route('admin.kekurangan.index')); ?>" class="btn-outline">
                    <i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?>

                </a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        
        <div class="space-y-6 lg:col-span-2">
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold"><?php echo e(__('kekurangan.instruksi')); ?></h3></div>
                <div class="card-body space-y-4">
                    <p class="text-sm text-text-primary"><?php echo e($kekurangan->instruksi); ?></p>

                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-text-muted"><?php echo e(__('common.nasabah')); ?></dt>
                            <dd class="font-medium text-text-primary"><?php echo e($kekurangan->user?->name ?? '-'); ?></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted"><?php echo e(__('table.noFormulir')); ?></dt>
                            <dd class="font-medium text-text-primary">
                                <?php if($kekurangan->formulir): ?>
                                    <a href="<?php echo e(route('admin.pengajuan.show', $kekurangan->formulir_id)); ?>" class="hover:underline"><?php echo e($kekurangan->formulir->no_pengajuan ?: '#' . $kekurangan->formulir_id); ?></a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.category')); ?></dt>
                            <dd><span class="badge <?php echo e($kekurangan->kategori->badgeClass()); ?>"><?php echo e($kekurangan->kategoriLabel()); ?></span></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.tenggat')); ?></dt>
                            <dd class="font-medium text-text-primary">
                                <?php if($kekurangan->tenggat): ?>
                                    <span class="<?php echo e($kekurangan->sudahLewatTenggat() ? 'text-danger-text font-semibold' : ''); ?>"><?php echo e($kekurangan->tenggat->format('d M Y')); ?></span>
                                <?php else: ?>
                                    <?php echo e(__('kekurangan.tenggatNone')); ?>

                                <?php endif; ?>
                            </dd>
                        </div>
                        <?php if($kekurangan->bast): ?>
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.relatedBast')); ?></dt>
                                <dd>
                                    <a href="<?php echo e(route('admin.bast.edit', $kekurangan->bast->id)); ?>" class="btn-outline btn-sm mt-1">
                                        <i class="bi bi-clipboard-check"></i> <?php echo e($kekurangan->bast->nama_dokumen); ?>

                                    </a>
                                </dd>
                            </div>
                        <?php endif; ?>
                        <?php if($kekurangan->created_by): ?>
                            <div>
                                <dt class="text-xs font-medium text-text-muted"><?php echo e(__('common.createdBy')); ?></dt>
                                <dd class="font-medium text-text-primary"><?php echo e($kekurangan->createdBy?->name ?? '-'); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if($kekurangan->verifikasi_catatan): ?>
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-text-muted"><?php echo e(__('kekurangan.verifyNote')); ?></dt>
                                <dd class="font-medium text-text-primary"><?php echo e($kekurangan->verifikasi_catatan); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold"><?php echo e(__('kekurangan.file')); ?></h3></div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $kekurangan->berkas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-text-muted shadow-sm">
                                    <i class="bi <?php echo e($b->icon()); ?> text-lg"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-text-primary"><?php echo e($b->original_name); ?></p>
                                    <p class="text-xs text-text-muted">
                                        <?php echo e($b->ekstensiLabel()); ?> &middot; <?php echo e($b->ukuranTerbaca()); ?> &middot; <?php echo e($b->created_at->format('d M Y H:i')); ?>

                                    </p>
                                </div>
                            </div>
                            <a href="<?php echo e(route('berkas.download', $b)); ?>" class="btn-outline btn-sm">
                                <i class="bi bi-download"></i> <?php echo e(__('common.download')); ?>

                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="py-6 text-center text-sm text-text-muted"><i class="bi bi-inbox"></i> <?php echo e(__('kekurangan.belumAdaBerkas')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-1">
            <?php if($kekurangan->status->transisiVerifikasi() !== []): ?>
                <div class="card reveal in-view p-0">
                    <div class="card-header"><h3 class="font-bold"><?php echo e(__('kekurangan.verify')); ?></h3></div>
                    <form method="POST" action="<?php echo e(route('admin.kekurangan.verifikasi', $kekurangan)); ?>" class="card-body space-y-4">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <div>
                            <label for="verifikasi_catatan" class="form-label"><?php echo e(__('kekurangan.verifyNote')); ?></label>
                            <textarea name="verifikasi_catatan" id="verifikasi_catatan" rows="3" maxlength="2000"
                                      class="form-input w-full <?php $__errorArgs = ['verifikasi_catatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('verifikasi_catatan')); ?></textarea>
                            <?php $__errorArgs = ['verifikasi_catatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="flex flex-col gap-2">
                            <button type="submit" name="status" value="diterima" class="btn-success">
                                <i class="bi bi-check-circle"></i> <?php echo e(__('kekurangan.accept')); ?>

                            </button>
                            <button type="submit" name="status" value="ditolak" class="btn-danger">
                                <i class="bi bi-x-circle"></i> <?php echo e(__('kekurangan.reject')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="card reveal in-view p-0">
                    <div class="card-body flex flex-col items-center gap-3 py-10 text-center">
                        <i class="bi <?php echo e($kekurangan->status->icon()); ?> text-4xl text-text-muted"></i>
                        <p class="text-sm font-medium text-text-primary"><?php echo e($kekurangan->statusLabel()); ?></p>
                        <?php if($kekurangan->verified_at): ?>
                            <p class="text-xs text-text-muted"><?php echo e($kekurangan->verifiedBy?->name ?? '-'); ?> &middot; <?php echo e($kekurangan->verified_at->format('d M Y H:i')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\kekurangan\show.blade.php ENDPATH**/ ?>