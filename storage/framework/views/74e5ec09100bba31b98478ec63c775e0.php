<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'value',
    'icon' => 'bi-graph-up',
    'color' => 'green',
    'trend' => null,
    'trendText' => null,
    'trendVal' => null,
    'countup' => false,
    'sub' => null,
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
    'label',
    'value',
    'icon' => 'bi-graph-up',
    'color' => 'green',
    'trend' => null,
    'trendText' => null,
    'trendVal' => null,
    'countup' => false,
    'sub' => null,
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
        'emerald' => 'bg-success-bg text-success-text border-success-border',
        'teal' => 'bg-success-bg text-success-text border-success-border',
        'amber' => 'bg-warning-bg text-warning-text border-warning-border',
        'warning' => 'bg-warning-bg text-warning-text border-warning-border',
        'red' => 'bg-danger-bg text-danger-text border-danger-border',
        'blue' => 'bg-info-bg text-info-text border-info-border',
        'sky' => 'bg-info-bg text-info-text border-info-border',
        'neutral' => 'bg-neutral-bg text-neutral-text border-neutral-border',
    ];
    $tile = $tones[$color] ?? $tones['green'];
    $isNumeric = $countup && is_numeric(preg_replace('/[^\d.]/', '', (string) $value));
    $plain = $isNumeric ? (float) preg_replace('/[^\d.]/', '', (string) $value) : 0;
    $trendNum = $trendVal !== null && is_numeric($trendVal) ? (float) $trendVal : 0;
    $showTrend = !empty($trendText);
?>

<div class="card card-hover group relative overflow-hidden p-5"
     x-data="{ val: 0, tVal: 0 }"
     x-init="
         const run = (dur, setter, target) => {
             if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { setter(target); return; }
             const t0 = performance.now();
             const step = (t) => {
                 const p = Math.min((t - t0) / dur, 1);
                 setter(Math.round(target * (1 - Math.pow(1 - p, 3))));
                 if (p < 1) requestAnimationFrame(step);
             };
             requestAnimationFrame(step);
         };
         const start = () => {
             run(900, (v) => val = new Intl.NumberFormat('id-ID').format(v), <?php echo e($plain); ?>);
             if (<?php echo e($trendNum ? 'true' : 'false'); ?>) run(900, (v) => tVal = new Intl.NumberFormat('id-ID').format(v), <?php echo e($trendNum); ?>);
         };
         if ('IntersectionObserver' in window) {
             const io = new IntersectionObserver((entries) => {
                 if (entries[0].isIntersecting) { start(); io.disconnect(); }
             }, { threshold: 0.25 });
             io.observe($el);
         } else { start(); }
     ">
    <div class="relative flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate text-[13px] font-medium text-text-secondary"><?php echo e($label); ?></p>
            <p class="mt-1.5 truncate text-2xl font-extrabold tracking-tight tabular-nums text-text-primary">
                <?php if($isNumeric): ?>
                    <span x-text="val">0</span>
                <?php else: ?>
                    <?php echo e($value); ?>

                <?php endif; ?>
            </p>
            <?php if($sub): ?>
                <p class="mt-1 truncate text-xs text-text-muted"><?php echo e($sub); ?></p>
            <?php endif; ?>
            <?php if($showTrend): ?>
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium"
                   class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                       'text-success-text' => $trend === 'up',
                       'text-danger-text' => $trend === 'down',
                       'text-text-muted' => !in_array($trend, ['up', 'down'], true),
                   ]); ?>">
                    <?php if($trend === 'up'): ?>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    <?php elseif($trend === 'down'): ?>
                        <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    <?php else: ?>
                        <i class="bi bi-dash" aria-hidden="true"></i>
                    <?php endif; ?>
                    <?php if($trendVal !== null): ?>
                        <span x-text="tVal">0</span>
                    <?php endif; ?>
                    <span><?php echo e($trendText); ?></span>
                </p>
            <?php endif; ?>
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border <?php echo e($tile); ?> transition-transform duration-300 group-hover:scale-105">
            <i class="bi <?php echo e($icon); ?> text-xl" aria-hidden="true"></i>
        </span>
    </div>
</div><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\components\stat-card.blade.php ENDPATH**/ ?>