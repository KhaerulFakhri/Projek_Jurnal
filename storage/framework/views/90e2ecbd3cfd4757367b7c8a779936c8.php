<?php $__env->startSection('title', __('slipGaji.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('slipGaji.title')],
    ];

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('slipGaji.title'),'subtitle' => __('slipGaji.subtitle'),'icon' => 'bi-cash-coin','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('slipGaji.subtitle')),'icon' => 'bi-cash-coin','color' => 'green']); ?>
        <a href="<?php echo e(route('nasabah.profile.show')); ?>" class="btn-outline">
            <i class="bi bi-person" aria-hidden="true"></i> <?php echo e(__('profile.personalInfo')); ?>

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
        
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-body">
                    <h3 class="t-h3 mb-1"><?php echo e(__('slipGaji.add')); ?></h3>
                    <p class="mb-4 text-xs text-text-muted"><?php echo e(__('slipGaji.fileHint')); ?></p>

                    <form method="POST" action="<?php echo e(route('nasabah.slip-gaji.store')); ?>" enctype="multipart/form-data"
                          class="space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="periode" class="form-label"><?php echo e(__('slipGaji.periode')); ?></label>
                            <input type="month" name="periode" id="periode" value="<?php echo e(old('periode')); ?>"
                                   class="form-input w-full <?php $__errorArgs = ['periode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['periode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="penghasilan" class="form-label"><?php echo e(__('slipGaji.penghasilan')); ?></label>
                            <input type="number" name="penghasilan" id="penghasilan" min="0" step="0.01"
                                   value="<?php echo e(old('penghasilan')); ?>" inputmode="decimal"
                                   class="form-input w-full <?php $__errorArgs = ['penghasilan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['penghasilan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-hint text-danger-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="keterangan" class="form-label"><?php echo e(__('slipGaji.keterangan')); ?></label>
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
                                <?php echo e(__('slipGaji.file')); ?> <span class="text-danger-text">*</span>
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
                            <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> <?php echo e(__('slipGaji.add')); ?>

                        </button>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2">
            <?php $__empty_1 = true; $__currentLoopData = $slipGaji; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card mb-4">
                    <div class="card-body flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border
                                         <?php echo e($s->isFoto() ? 'badge-warning' : 'badge-primary'); ?> bg-surface-weak">
                                <i class="bi <?php echo e($s->berkas?->icon() ?? 'bi-file-earmark'); ?> text-lg"
                                   aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h4 class="t-h4 truncate"><?php echo e($s->periodeLabel()); ?></h4>
                                <p class="mt-0.5 truncate text-xs text-text-muted">
                                    <?php echo e($s->berkas?->original_name ?? __('slipGaji.file')); ?>

                                    <?php if($s->berkas): ?>
                                        &middot; <?php echo e($s->berkas->ukuranTerbaca()); ?>

                                        &middot; <?php echo e($s->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen')); ?>

                                    <?php endif; ?>
                                </p>
                                <?php if($s->penghasilan !== null): ?>
                                    <p class="mt-1 text-sm font-semibold text-text-primary">
                                        <?php echo e(__('slipGaji.penghasilan')); ?>: <?php echo e(formatRupiah($s->penghasilan)); ?>

                                    </p>
                                <?php endif; ?>
                                <?php if($s->keterangan): ?>
                                    <p class="mt-1 text-xs text-text-muted"><?php echo e($s->keterangan); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <?php if($s->berkas): ?>
                                <a href="<?php echo e(route('berkas.download', $s->berkas)); ?>" class="btn-outline btn-sm">
                                    <i class="bi bi-download" aria-hidden="true"></i> <?php echo e(__('slipGaji.download')); ?>

                                </a>
                            <?php endif; ?>

                            <form method="POST" action="<?php echo e(route('nasabah.slip-gaji.destroy', $s)); ?>"
                                  onsubmit="return confirm('<?php echo e(__('slipGaji.deleteConfirm')); ?>')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-ghost btn-sm text-danger-text">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                    <span class="sr-only"><?php echo e(__('slipGaji.deleteConfirm')); ?></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card">
                    <div class="card-body flex flex-col items-center gap-3 py-12 text-center">
                        <i class="bi bi-file-earmark-text text-4xl text-text-muted" aria-hidden="true"></i>
                        <p class="text-sm text-text-muted"><?php echo e(__('slipGaji.empty')); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\slip-gaji\index.blade.php ENDPATH**/ ?>