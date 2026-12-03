<?php $__env->startPush('styles'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/form-paper.css'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('title', $pengajuan->no_pengajuan . ' - ' . __('pengajuan.showTitle')); ?>


<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.dataFormulir'), 'url' => route('admin.pengajuan.index')],
        ['label' => $pengajuan->no_pengajuan],
    ];
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
    $st = $statusList[$pengajuan->status] ?? ['label' => ucfirst($pengajuan->status), 'class' => 'badge-secondary'];
    $formatMoney = static fn ($value): string => filled($value)
        ? 'Rp '.number_format((float) $value, 0, ',', '.')
        : '';
?>

<?php $__env->startSection('content'); ?>

<div class="space-y-6">

    
    <div class="no-print card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-lg shadow-bsi-green-700/30">
                    <i class="bi bi-file-earmark-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary"><?php echo e($pengajuan->no_pengajuan); ?></h2>
                    <p class="text-sm text-text-muted"><?php echo e($pengajuan->nama_pemohon ?? '-'); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge <?php echo e($st['class']); ?>"><?php echo e($st['label']); ?></span>
                <a href="<?php echo e(route('admin.pengajuan.edit', $pengajuan)); ?>" class="btn-primary btn-sm"><i class="bi bi-pencil"></i> <?php echo e(__('pengajuan.edit')); ?></a>
                <form method="POST" action="<?php echo e(route('admin.pengajuan.destroy', $pengajuan)); ?>" onsubmit="return confirm('<?php echo e(__('pengajuan.confirmDelete')); ?>')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-danger btn-sm"><i class="bi bi-trash"></i> <?php echo e(__('pengajuan.delete')); ?></button>
                </form>
            </div>
        </div>
        <div class="px-6 py-5">
            <div class="grid gap-3 text-sm sm:grid-cols-3">
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('table.noFormulir')); ?></dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums"><?php echo e($pengajuan->no_pengajuan); ?></dd>
                </div>
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('table.nilai')); ?></dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums"><?php echo e($formatMoney($pengajuan->nilai_pembiayaan) ?: '-'); ?></dd>
                </div>
                <div class="rounded-xl bg-surface-weak p-3.5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-text-muted"><?php echo e(__('pengajuan.tanggalFormulir')); ?></dt>
                    <dd class="mt-1 text-lg font-bold"><?php echo e($pengajuan->tgl_form_permohonan?->format('d M Y') ?? '-'); ?></dd>
                </div>
            </div>
            <?php if($pengajuan->user): ?>
                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 rounded-xl border border-border-subtle bg-surface-weak px-3.5 py-2.5 text-xs sm:text-sm">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-text-primary"><i class="bi bi-person-badge text-bsi-green-700"></i><?php echo e(__('pengajuan.linkedAccount')); ?>:</span>
                    <span><?php echo e($pengajuan->user->name); ?></span>
                    <span class="text-text-muted"><?php echo e($pengajuan->user->email); ?></span>
                    <span class="hidden items-center gap-1.5 font-mono text-xs text-text-muted md:inline-flex sm:ml-auto"><i class="bi bi-file-earmark text-bsi-green-700"></i><?php echo e($pengajuan->nama_berkas); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <?php echo $__env->make('admin.pengajuan._form', [
        'readonly' => true,
        'pengajuan' => $pengajuan,
        'nasabahs' => $nasabahs,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="no-print" style="max-width:210mm;margin:0 auto;padding:0 25mm;">
        <div style="display:flex;justify-content:flex-end;gap:12px;padding:20px 0;">
            <a href="<?php echo e(route('admin.pengajuan.index')); ?>" class="btn-outline"><i class="bi bi-arrow-left"></i> <?php echo e(__('pengajuan.back')); ?></a>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/pengajuan/show.blade.php ENDPATH**/ ?>