<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sumber' => 'formulir',
    'formulirId' => null,
    'bastId' => null,
    'title' => null,
    'subtitle' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'sumber' => 'formulir',
    'formulirId' => null,
    'bastId' => null,
    'title' => null,
    'subtitle' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $modalId = 'koreksi-modal-' . $sumber . '-' . $formulirId . '-' . ($bastId ?? 'x');
?>

<div id="<?php echo e($modalId); ?>"
     x-data="{ open: false }"
     x-show="open"
     x-cloak
     x-transition.opacity.duration.150ms
     class="fixed inset-0 z-[60] flex items-center justify-center px-4 py-8"
     aria-modal="true" role="dialog"
     @keydown.escape.window.prevent="open = false">
    <div class="absolute inset-0 bg-black/45 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-modal">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-linear-to-r from-bsi-green-700 via-bsi-green-500 to-bsi-gold-400"></div>
        <div class="border-b border-border-subtle px-5 py-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-text-primary"><?php echo e($title ?? __('koreksi.title')); ?></h3>
                    <p class="mt-0.5 text-sm text-text-muted"><?php echo e($subtitle ?? __('koreksi.subtitle')); ?></p>
                </div>
                <button type="button" @click="open = false" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-text-muted transition hover:bg-surface-strong hover:text-text-primary" aria-label="<?php echo e(__('common.close')); ?>">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('nasabah.koreksi.store')); ?>" class="p-5">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="sumber" value="<?php echo e($sumber); ?>">
            <input type="hidden" name="formulir_id" value="<?php echo e($formulirId); ?>">
            <?php if($bastId): ?>
                <input type="hidden" name="bast_id" value="<?php echo e($bastId); ?>">
            <?php endif; ?>
            <div>
                <label for="catatan-<?php echo e($modalId); ?>" class="mb-1.5 block text-sm font-semibold text-text-primary">
                    <?php echo e(__('koreksi.catatan')); ?>

                </label>
                <textarea name="catatan" id="catatan-<?php echo e($modalId); ?>" rows="4" required class="form-input resize-y"><?php echo e(old('catatan')); ?></textarea>
                <p class="mt-1.5 text-xs text-text-muted"><?php echo e(__('koreksi.hint')); ?></p>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" @click="open = false" class="btn-outline"><?php echo e(__('common.cancel')); ?></button>
                <button type="submit" class="btn-primary"><i class="bi bi-send"></i> <?php echo e(__('koreksi.submit')); ?></button>
            </div>
        </form>
    </div>
</div>

<?php if (! $__env->hasRenderedOnce('001115ad-1323-4410-8736-82a6682c2dc1')): $__env->markAsRenderedOnce('001115ad-1323-4410-8736-82a6682c2dc1'); ?>
<?php $__env->startPush('scripts'); ?>
<script>
    window.bsiOpenKoreksi = function (id) {
        var el = document.getElementById(id);
        if (el && el._x_dataStack) {
            el._x_dataStack[0].open = true;
        }
    };
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/components/koreksi-modal.blade.php ENDPATH**/ ?>