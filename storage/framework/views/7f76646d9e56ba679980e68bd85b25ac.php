<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center justify-between gap-4 sm:flex-row sm:items-center">

        <p class="text-sm text-neutral-500 dark:text-neutral-300">
            Menampilkan
            <span class="font-semibold text-neutral-800 dark:text-white"><?php echo e($paginator->firstItem()); ?></span>
            &ndash;
            <span class="font-semibold text-neutral-800 dark:text-white"><?php echo e($paginator->lastItem()); ?></span>
            dari
            <span class="font-semibold text-neutral-800 dark:text-white"><?php echo e($paginator->total()); ?></span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">

            <?php if($paginator->onFirstPage()): ?>
                <span aria-disabled="true" class="pointer-events-none inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-300 dark:border-neutral-700 dark:bg-white/5 dark:text-neutral-300">
                    <i class="bi bi-chevron-left"></i>
                </span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="Sebelumnya" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-600 transition hover:border-bsi-green-500 hover:bg-bsi-green-50 hover:text-bsi-green-700 dark:border-neutral-700 dark:bg-white/5 dark:text-neutral-300 dark:hover:border-bsi-green-500 dark:hover:bg-neutral-800 dark:hover:text-bsi-green-400">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span aria-disabled="true" class="inline-flex h-9 items-center justify-center px-2 text-sm font-medium text-neutral-400 dark:text-neutral-300">...</span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-sm font-bold text-white shadow-md shadow-bsi-green-700/30">
                                <?php echo e($page); ?>

                            </span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" aria-label="Halaman <?php echo e($page); ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-sm font-medium text-neutral-600 transition hover:border-bsi-green-500 hover:bg-bsi-green-50 hover:text-bsi-green-700 dark:border-neutral-700 dark:bg-white/5 dark:text-neutral-300 dark:hover:border-bsi-green-500 dark:hover:bg-neutral-800 dark:hover:text-bsi-green-400">
                                <?php echo e($page); ?>

                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="Selanjutnya" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-600 transition hover:border-bsi-green-500 hover:bg-bsi-green-50 hover:text-bsi-green-700 dark:border-neutral-700 dark:bg-white/5 dark:text-neutral-300 dark:hover:border-bsi-green-500 dark:hover:bg-neutral-800 dark:hover:text-bsi-green-400">
                    <i class="bi bi-chevron-right"></i>
                </a>
            <?php else: ?>
                <span aria-disabled="true" class="pointer-events-none inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-300 dark:border-neutral-700 dark:bg-white/5 dark:text-neutral-300">
                    <i class="bi bi-chevron-right"></i>
                </span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>