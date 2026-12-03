<?php $__env->startPush('styles'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/form-paper.css'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('title', __('pengajuan.createNew')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('permintaan.title'), 'url' => route('admin.permintaan.index')],
        ['label' => __('pengajuan.createNew')],
    ];
?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('pengajuan.createNew'),'subtitle' => __('pengajuan.subtitle'),'icon' => 'bi-file-earmark-text','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pengajuan.createNew')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pengajuan.subtitle')),'icon' => 'bi-file-earmark-text','color' => 'green']); ?>
    <a href="<?php echo e(isset($permintaan) && $permintaan ? route('admin.permintaan.show', $permintaan) : route('admin.pengajuan.index')); ?>" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> <?php echo e(__('common.back')); ?></a>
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

<?php if(isset($permintaan) && $permintaan): ?>
    <div class="alert alert-info mb-5 flex items-start gap-3" role="note">
        <i class="bi bi-hourglass-split mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
        <div>
            <p class="font-semibold"><?php echo e(__('permintaan.createFrom')); ?> <?php echo e($permintaan->no_permintaan); ?></p>
            <p class="text-sm opacity-90">
                <?php echo e($permintaan->user?->name ?? '-'); ?> &middot;
                <?php echo e($permintaan->keperluan ? \Illuminate\Support\Str::limit($permintaan->keperluan, 140) : '-'); ?>

            </p>
            <p class="text-sm opacity-90"><?php echo e(__('permintaan.createFromHint')); ?></p>
        </div>
    </div>
<?php endif; ?>

<?php echo $__env->make('admin.pengajuan._form', [
    'editing' => false,
    'formAction' => route('admin.pengajuan.store'),
    'permintaan' => $permintaan ?? null,
    'prefill' => $prefill ?? null,
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/pengajuan/create.blade.php ENDPATH**/ ?>