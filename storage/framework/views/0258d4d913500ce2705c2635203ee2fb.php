<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'colspan' => null,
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
    'colspan' => null,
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

<tr>
    <td <?php if($colspan): ?> colspan="<?php echo e($colspan); ?>" <?php endif; ?>>
        <?php echo $__env->make('components.empty-state', [
            'message' => $message,
            'sub' => $sub,
            'icon' => $icon,
            'action' => $action,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </td>
</tr>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/components/table-empty.blade.php ENDPATH**/ ?>