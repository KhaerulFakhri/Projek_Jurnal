<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'message' => 'Tidak ada data',
    'sub' => null,
    'icon' => 'bi-inbox',
    'action' => null,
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
    'message' => 'Tidak ada data',
    'sub' => null,
    'icon' => 'bi-inbox',
    'action' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="empty-state m-3">
    <span class="empty-icon"><i class="bi <?php echo e($icon); ?> text-3xl" aria-hidden="true"></i></span>
    <p class="font-medium text-text-primary"><?php echo e($message); ?></p>
    <?php if($sub): ?>
        <p class="mt-1 text-sm text-text-muted"><?php echo e($sub); ?></p>
    <?php endif; ?>
    <?php if(!empty($action)): ?>
        <div class="mt-4"><?php echo e($action); ?></div>
    <?php endif; ?>
</div>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\components\empty-state.blade.php ENDPATH**/ ?>