<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'size' => 'md']));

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

foreach (array_filter((['status', 'size' => 'md']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $statuses = [
        'Ada' => ['label' => __('bast.statusAda'), 'class' => 'badge-success'],
        'Tidak Ada' => ['label' => __('bast.statusTidakAda'), 'class' => 'badge-danger'],
        'Dalam Proses' => ['label' => __('bast.statusDalamProses'), 'class' => 'badge-warning'],
    ];
    $info = $statuses[$status] ?? ['label' => $status ?? '-', 'class' => 'badge-secondary'];
?>

<span class="badge <?php echo e($info['class']); ?> <?php if($size === 'sm'): ?> text-xs px-2 py-0.5 <?php endif; ?>" role="status"><?php echo e($info['label']); ?></span><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\components\doc-status-badge.blade.php ENDPATH**/ ?>