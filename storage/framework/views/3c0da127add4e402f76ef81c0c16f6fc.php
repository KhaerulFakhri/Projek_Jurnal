<?php $__env->startSection('title', __('koreksi.title') . ' #' . $laporan->id); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.koreksi'), 'url' => route('admin.laporan-koreksi.index')],
        ['label' => '#' . $laporan->id],
    ];
    $isBaru = $laporan->status === 'baru';
?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <div class="card p-0 reveal in-view overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-danger-bg text-danger-text shadow-sm">
                    <i class="bi bi-megaphone" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 class="font-bold text-text-primary"><?php echo e(__('koreksi.title')); ?> #<?php echo e($laporan->id); ?></h2>
                    <p class="text-xs text-text-muted"><?php echo e($laporan->created_at->format('d M Y H:i')); ?></p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge <?php echo e($laporan->sumber === 'bast' ? 'badge-warning' : 'badge-info'); ?>"><?php echo e($laporan->sumberLabel()); ?></span>
                <span class="badge <?php echo e($laporan->statusBadgeClass()); ?>"><?php echo e($laporan->statusLabel()); ?></span>
                <a href="<?php echo e(route('admin.laporan-koreksi.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
            </div>
        </div>

        <div class="grid gap-0 md:grid-cols-2">
            <div class="space-y-5 border-b p-6 md:border-b-0 md:border-r md:border-border-subtle">
                <div>
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-text-muted"><?php echo e(__('koreksi.details')); ?></h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('koreksi.source')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->sumberLabel()); ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('koreksi.berkas')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary">
                                <?php if($laporan->formulir): ?>
                                    <a href="<?php echo e(route('admin.pengajuan.show', $laporan->formulir_id)); ?>" class="hover:underline"><?php echo e($laporan->formulir->no_pengajuan ?: '#' . $laporan->formulir_id); ?></a>
                                <?php elseif($laporan->bast): ?>
                                    <?php echo e($laporan->bast->nama_dokumen); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('common.nasabah')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->user?->name ?? '-'); ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('auth.email')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->user?->email ?? '-'); ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('koreksi.submitted')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->created_at->format('d M Y H:i')); ?></dd>
                        </div>
                    </dl>
                </div>

                <?php if($laporan->processed_at): ?>
                <div>
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-text-muted"><?php echo e(__('koreksi.processing')); ?></h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('koreksi.processor')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->processedBy?->name ?? '-'); ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted"><?php echo e(__('koreksi.processedAt')); ?></dt>
                            <dd class="text-right font-semibold text-text-primary"><?php echo e($laporan->processed_at->format('d M Y H:i')); ?></dd>
                        </div>
                    </dl>
                </div>
                <?php endif; ?>
            </div>

            <div class="p-6">
                <h3 class="mb-2 text-sm font-bold uppercase tracking-wide text-text-muted"><?php echo e(__('koreksi.catatan')); ?></h3>
                <div class="rounded-xl border border-border-subtle bg-surface-weak p-4 text-sm leading-relaxed text-text-secondary">
                    <?php echo nl2br(e($laporan->catatan)); ?>

                </div>

                <?php if($laporan->respon): ?>
                    <h3 class="mb-2 mt-5 text-sm font-bold uppercase tracking-wide text-text-muted"><?php echo e(__('koreksi.respond')); ?></h3>
                    <div class="rounded-xl border border-border-strong bg-success-bg/40 p-4 text-sm leading-relaxed text-text-secondary">
                        <?php echo nl2br(e($laporan->respon)); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card reveal overflow-hidden">
        <div class="flex items-center gap-2.5 border-b border-border-subtle px-5 py-4">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('koreksi.updateAction')); ?></h3>
        </div>
        <form method="POST" action="<?php echo e(route('admin.laporan-koreksi.status', $laporan)); ?>" class="space-y-4 p-5 sm:p-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="from_show" value="1">
            <div class="grid gap-4">
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-text-primary"><?php echo e(__('table.status')); ?></label>
                    <select name="status" id="status" class="form-input max-w-sm" required>
                        <option value="baru" <?php echo e($laporan->status === 'baru' ? 'selected' : ''); ?>><?php echo e(__('koreksi.statusBaru')); ?></option>
                        <option value="diproses" <?php echo e($laporan->status === 'diproses' ? 'selected' : ''); ?>><?php echo e(__('koreksi.statusDiproses')); ?></option>
                        <option value="selesai" <?php echo e($laporan->status === 'selesai' ? 'selected' : ''); ?>><?php echo e(__('koreksi.statusSelesai')); ?></option>
                        <option value="ditolak" <?php echo e($laporan->status === 'ditolak' ? 'selected' : ''); ?>><?php echo e(__('koreksi.statusDitolak')); ?></option>
                    </select>
                </div>
            </div>
            <div>
                <label for="respon" class="mb-1.5 block text-sm font-semibold text-text-primary"><?php echo e(__('koreksi.respond')); ?></label>
                <textarea name="respon" id="respon" rows="4" class="form-input resize-y" placeholder="<?php echo e(__('koreksi.respondPlaceholder')); ?>"><?php echo e(old('respon', $laporan->respon)); ?></textarea>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="submit" class="btn-primary"><i class="bi bi-check2-circle"></i> <?php echo e(__('form.updateStatus')); ?></button>
                <?php if($laporan->formulir): ?>
                    <a href="<?php echo e(route('admin.pengajuan.show', $laporan->formulir_id)); ?>" class="btn-outline">
                        <i class="bi bi-file-earmark-text"></i> <?php echo e(__('admin.viewFormular')); ?>

                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\laporan-koreksi\show.blade.php ENDPATH**/ ?>