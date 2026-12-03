<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'green',
    'action' => null,
    'footer' => null,
    'flush' => false,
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
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'green',
    'action' => null,
    'footer' => null,
    'flush' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tones = [
        'green' => 'bg-success-bg text-success-text border-success-border',
        'blue' => 'bg-info-bg text-info-text border-info-border',
        'amber' => 'bg-warning-bg text-warning-text border-warning-border',
        'red' => 'bg-danger-bg text-danger-text border-danger-border',
        'neutral' => 'bg-neutral-bg text-neutral-text border-neutral-border',
    ];
    $tile = $tones[$tone] ?? $tones['green'];
?>

<div <?php echo e($attributes->merge(['class' => 'card'])); ?>>
    <?php if($icon || $title || $subtitle || !empty($action)): ?>
        <div class="card-header px-6 pt-5">
            <div class="flex min-w-0 items-center gap-3">
                <?php if($icon): ?>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border <?php echo e($tile); ?>"><i class="bi <?php echo e($icon); ?> text-lg"></i></span>
                <?php endif; ?>
                <div class="min-w-0">
                    <?php if($title): ?>
                        <h3 class="t-h3 truncate"><?php echo e($title); ?></h3>
                    <?php endif; ?>
                    <?php if($subtitle): ?>
                        <p class="truncate text-[13px] text-text-muted"><?php echo e($subtitle); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php if(!empty($action)): ?>
                <div class="flex shrink-0 items-center gap-2"><?php echo e($action); ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['px-6 py-5' => !$flush, 'p-0' => $flush]); ?>"><?php echo e($slot); ?></div>

    <?php if(!empty($footer)): ?>
        <div class="rounded-b-2xl border-t border-border-subtle bg-surface-weak px-6 py-3.5"><?php echo e($footer); ?></div>
    <?php endif; ?>
</div><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/components/card.blade.php ENDPATH**/ ?>