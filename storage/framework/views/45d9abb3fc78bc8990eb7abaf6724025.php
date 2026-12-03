<?php if(isset($breadcrumbs) && count($breadcrumbs)): ?>
<nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-sm">
    <ol class="flex min-w-0 items-center gap-1.5">
        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="flex min-w-0 items-center gap-1.5">
                <?php if($i > 0): ?>
                    <i class="bi bi-chevron-right shrink-0 text-[10px] text-text-faint" aria-hidden="true"></i>
                <?php endif; ?>
                <?php if(isset($crumb['url']) && !$loop->last): ?>
                    <a href="<?php echo e($crumb['url']); ?>" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-1.5 py-0.5 font-medium text-text-muted transition hover:bg-surface-strong hover:text-bsi-green-700 dark:hover:text-bsi-green-300">
                        <?php if($i === 0): ?><i class="bi bi-house-door text-xs" aria-hidden="true"></i><?php endif; ?>
                        <span class="truncate"><?php echo e($crumb['label']); ?></span>
                    </a>
                <?php else: ?>
                    <span aria-current="page" class="inline-flex min-w-0 items-center gap-1.5 rounded-lg px-1.5 py-0.5 font-semibold text-text-primary">
                        <?php if($i === 0): ?><i class="bi bi-house-door shrink-0 text-xs text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i><?php endif; ?>
                        <span class="truncate"><?php echo e($crumb['label']); ?></span>
                    </span>
                <?php endif; ?>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
</nav>
<?php else: ?>
    <h1 class="truncate text-base font-bold tracking-tight text-text-primary"><?php echo $__env->yieldContent('page-title', __('navbar.pageDashboard')); ?></h1>
<?php endif; ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/layouts/partials/breadcrumb.blade.php ENDPATH**/ ?>