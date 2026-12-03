<?php $__env->startSection('title', __('menu.berkas')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.berkas')],
    ];

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('berkas.title'),'subtitle' => __('berkas.subtitle'),'icon' => 'bi-folder2-open','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkas.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('berkas.subtitle')),'icon' => 'bi-folder2-open','color' => 'green']); ?>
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
        
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-body">
                    <h3 class="t-h3 mb-1"><?php echo e(__('berkas.add')); ?></h3>
                    <p class="mb-4 text-xs text-text-muted"><?php echo e(__('berkas.addHint')); ?></p>

                    <form method="POST" action="<?php echo e(route('nasabah.berkas.store')); ?>" enctype="multipart/form-data"
                          class="space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="jenis" class="form-label">
                                <?php echo e(__('berkas.jenis')); ?> <span class="text-danger-text">*</span>
                            </label>
                            <select name="jenis" id="jenis" class="form-select w-full <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="ktp" <?php echo e(old('jenis') === 'ktp' ? 'selected' : ''); ?>><?php echo e(__('berkas.jenisKtp')); ?></option>
                                <option value="kk" <?php echo e(old('jenis') === 'kk' ? 'selected' : ''); ?>><?php echo e(__('berkas.jenisKk')); ?></option>
                                <option value="slip_gaji" <?php echo e(old('jenis') === 'slip_gaji' ? 'selected' : ''); ?>><?php echo e(__('berkas.jenisSlipGaji')); ?></option>
                                <option value="lainnya" <?php echo e(old('jenis') === 'lainnya' ? 'selected' : ''); ?>><?php echo e(__('berkas.jenisLainnya')); ?></option>
                            </select>
                            <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div id="berkas-nama-lainnya-wrap" <?php if(old('jenis') !== 'lainnya'): ?> style="display:none" <?php endif; ?>>
                            <label for="nama_lainnya" class="form-label"><?php echo e(__('berkas.namaLainnya')); ?></label>
                            <input type="text" name="nama_lainnya" id="nama_lainnya" value="<?php echo e(old('nama_lainnya')); ?>"
                                   maxlength="255" placeholder="<?php echo e(__('berkas.namaLainnyaPlaceholder')); ?>"
                                   class="form-input w-full <?php $__errorArgs = ['nama_lainnya'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['nama_lainnya'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="keterangan" class="form-label"><?php echo e(__('berkas.keterangan')); ?></label>
                            <textarea name="keterangan" id="keterangan" rows="2" maxlength="1000"
                                      class="form-input w-full <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('keterangan')); ?></textarea>
                            <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="berkas" class="form-label">
                                <?php echo e(__('berkas.file')); ?> <span class="text-danger-text">*</span>
                            </label>
                            <input type="file" name="berkas" id="berkas" required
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

                        <button type="submit" class="btn-primary w-full">
                            <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> <?php echo e(__('berkas.add')); ?>

                        </button>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2">
            <?php $__empty_1 = true; $__currentLoopData = $berkas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $bast = $bastByBerkas->get($b->id);
                    $slipGaji = $slipGajiById->get($b->id);
                    $bolehHapus = $b->kekurangan_berkas_id === null
                        && $bast === null
                        && $slipGaji === null;
                ?>
                <div class="card mb-4">
                    <div class="card-body flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-weak text-text-muted ring-1 ring-border-subtle">
                                <?php if($b->isFoto()): ?>
                                    <img src="<?php echo e(route('berkas.preview', $b)); ?>" alt="" class="h-full w-full object-cover" loading="lazy">
                                <?php else: ?>
                                    <i class="bi <?php echo e($b->icon()); ?> text-lg" aria-hidden="true"></i>
                                <?php endif; ?>
                            </span>
                            <div class="min-w-0">
                                <h4 class="t-h4 truncate"><?php echo e($b->nama_berkas); ?></h4>
                                <p class="mt-0.5 truncate text-xs text-text-muted">
                                    <?php echo e($b->original_name); ?>

                                    &middot; <?php echo e($b->ukuranTerbaca()); ?>

                                    &middot; <?php echo e($b->ekstensiLabel()); ?> &middot; <?php echo e($b->created_at->format('d M Y H:i')); ?>

                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <?php if($bast): ?>
                                        <a href="<?php echo e(route('nasabah.bast.index')); ?>" class="badge badge-primary">
                                            <i class="bi bi-clipboard-check" aria-hidden="true"></i> <?php echo e(__('menu.dataBast')); ?> &middot; <?php echo e($bast->nama_dokumen); ?>

                                        </a>
                                        <span class="badge <?php echo e($bast->statusBadgeClass()); ?>"><?php echo e($bast->statusLabel()); ?></span>
                                    <?php elseif($slipGaji): ?>
                                        <a href="<?php echo e(route('nasabah.slip-gaji.index')); ?>" class="badge badge-primary">
                                            <i class="bi bi-cash-coin" aria-hidden="true"></i> <?php echo e(__('slipGaji.title')); ?>

                                        </a>
                                    <?php elseif($b->kekuranganBerkas): ?>
                                        <span class="badge badge-warning">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i> <?php echo e(__('berkas.requestAnswer')); ?> &middot; <?php echo e($b->kekuranganBerkas->nama_berkas); ?>

                                        </span>
                                        <span class="badge <?php echo e($b->kekuranganBerkas->statusBadgeClass()); ?>"><?php echo e($b->kekuranganBerkas->statusLabel()); ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary"><i class="bi bi-folder2-open" aria-hidden="true"></i> <?php echo e(__('berkas.personal')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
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
                            <a href="<?php echo e(route('berkas.download', $b)); ?>" class="btn-outline btn-sm"
                               title="<?php echo e(__('common.download')); ?>">
                                <i class="bi bi-download" aria-hidden="true"></i>
                            </a>
                            <?php if($bolehHapus): ?>
                                <form method="POST" action="<?php echo e(route('nasabah.berkas.destroy', $b)); ?>"
                                      onsubmit="return confirm('<?php echo e(__('berkas.deleteConfirm')); ?>')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-ghost btn-sm text-danger-text">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                        <span class="sr-only"><?php echo e(__('berkas.deleteConfirm')); ?></span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card">
                    <div class="card-body flex flex-col items-center gap-3 py-12 text-center">
                        <i class="bi bi-folder2-open text-4xl text-text-muted" aria-hidden="true"></i>
                        <p class="text-sm text-text-muted"><?php echo e(__('berkas.empty')); ?></p>
                        <p class="text-xs text-text-muted"><?php echo e(__('berkas.emptySub')); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php echo $__env->make('partials.berkas-preview', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('jenis');
        var wrap = document.getElementById('berkas-nama-lainnya-wrap');
        if (!select || !wrap) return;

        function toggleLainnya() {
            wrap.style.display = select.value === 'lainnya' ? '' : 'none';
        }

        select.addEventListener('change', toggleLainnya);
        toggleLainnya();
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/nasabah/berkas/index.blade.php ENDPATH**/ ?>