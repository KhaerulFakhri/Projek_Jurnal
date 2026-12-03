<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'subtitle' => null,
    'icon' => 'bi-folder2-open',
    'color' => 'green',
    'count' => null,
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
    'title',
    'subtitle' => null,
    'icon' => 'bi-folder2-open',
    'color' => 'green',
    'count' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tiles = [
        'green'  => 'from-bsi-green-700 to-bsi-green-900',
        'amber'  => 'from-bsi-gold-400 to-bsi-gold-600',
        'warning' => 'from-bsi-gold-400 to-bsi-gold-600',
        'sky'    => 'from-sky-500 to-blue-700',
        'blue'   => 'from-blue-500 to-indigo-700',
        'red'    => 'from-red-500 to-rose-700',
        'neutral'=> 'from-neutral-500 to-neutral-700',
    ];
    $tone = $tiles[$color] ?? $tiles['green'];
?>

<div class="animate-fade-up mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-linear-to-br <?php echo e($tone); ?> text-white shadow-md">
            <i class="bi <?php echo e($icon); ?> text-lg" aria-hidden="true"></i>
        </span>
        <div>
            <h2 class="t-h2 text-text-primary"><?php echo e($title); ?></h2>
            <?php if($subtitle): ?>
                <p class="mt-0.5 text-sm text-text-muted"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        <?php if($count): ?>
            <p class="text-sm font-medium text-text-muted"><?php echo e($count); ?></p>
        <?php endif; ?>
        <?php echo e($slot); ?>

    </div>
</div><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/components/page-header.blade.php ENDPATH**/ ?>