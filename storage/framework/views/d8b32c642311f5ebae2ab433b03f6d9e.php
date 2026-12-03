<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user' => null]));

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

foreach (array_filter((['user' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user = $user ?? auth()->user();
    $punyaFoto = trim((string) $user->foto_profil) !== '';
    $inisial = strtoupper(mb_substr($user->name, 0, 1));
?>

<div class="flex flex-wrap items-center gap-5">
    <div class="relative h-24 w-24 shrink-0 overflow-hidden rounded-full bg-surface-weak ring-2 ring-border-subtle">
        <?php if($punyaFoto): ?>
            <img id="profil-foto-pratinjau" src="<?php echo e(route('foto.profil', $user)); ?>"
                 alt="<?php echo e($user->name); ?>" class="h-full w-full object-cover">
        <?php else: ?>
            <div id="profil-foto-pratinjau"
                 class="flex h-full w-full items-center justify-center text-3xl font-extrabold text-text-muted"><?php echo e($inisial); ?></div>
        <?php endif; ?>
    </div>

    <div class="min-w-0">
        <label for="foto" class="btn-outline btn-sm mb-1.5 cursor-pointer">
            <i class="bi bi-camera"></i> <?php echo e($punyaFoto ? __('fotoProfil.ganti') : __('fotoProfil.choose')); ?>

        </label>
        <p class="text-xs text-text-muted"><?php echo e(__('fotoProfil.hint')); ?></p>
    </div>

    <?php if($punyaFoto): ?>
        <label class="flex cursor-pointer items-start gap-2 text-sm text-text-secondary">
            <input type="checkbox" name="hapus_foto" value="1" class="mt-0.5">
            <?php echo e(__('fotoProfil.remove')); ?>

        </label>
    <?php endif; ?>
</div>

<input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" class="hidden"
       aria-label="<?php echo e(__('fotoProfil.choose')); ?>">

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('foto');
    const target = document.getElementById('profil-foto-pratinjau');
    if (!input || !target) return;
    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            if (target.tagName === 'IMG') {
                target.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = <?php echo json_encode($user->name, 15, 512) ?>;
                img.className = 'h-full w-full object-cover';
                target.replaceWith(img);
            }
        };
        reader.readAsDataURL(file);
    });
});
</script>
<?php $__env->stopPush(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\partials\profil-foto.blade.php ENDPATH**/ ?>