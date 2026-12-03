
<div x-data="berkasPreview()" class="contents">
    <div x-show="open"
         x-cloak
         x-transition.opacity.duration.150ms
         x-on:berkas-preview-open.window="openPreview($event.detail)"
         x-on:click.self="open = false"
         @keydown.escape.window="open = false"
         class="fixed inset-0 z-80 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-label="<?php echo e(__('common.view')); ?>">
        <div class="w-full max-w-2xl overflow-hidden rounded-2xl border border-border-subtle bg-surface-raised shadow-2xl">
            <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-5 py-3.5">
                <div class="min-w-0">
                    <h3 class="truncate text-sm font-bold tracking-tight text-text-primary" x-text="nama"></h3>
                    <p class="truncate text-xs text-text-muted" x-text="doc"></p>
                </div>
                <button type="button" class="btn-ghost btn-sm shrink-0" x-on:click="open = false" aria-label="<?php echo e(__('common.close')); ?>">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="max-h-[70vh] overflow-auto bg-black/5 p-4 dark:bg-black/40">
                <template x-if="image">
                    <img :src="url" :alt="nama" class="mx-auto max-h-[60vh] w-auto rounded-lg object-contain shadow-md">
                </template>
                <template x-if="!image">
                    <div class="flex flex-col items-center justify-center gap-3 py-14 text-center">
                        <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-surface-weak text-text-muted">
                            <i class="bi bi-file-earmark-pdf text-4xl"></i>
                        </span>
                        <p class="max-w-xs text-sm text-text-muted"><?php echo e(__('berkas.noPreview')); ?></p>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-border-subtle px-5 py-3">
                <a :href="download" class="btn-outline btn-sm">
                    <i class="bi bi-download"></i> <?php echo e(__('common.download')); ?>

                </a>
                <button type="button" class="btn-primary btn-sm" x-on:click="open = false"><?php echo e(__('common.close')); ?></button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    window.berkasPreview = function () {
        return {
            open: false,
            url: '',
            image: false,
            nama: '',
            doc: '',
            download: '',
            openPreview(detail) {
                this.url = detail.url || '';
                this.image = Boolean(detail.image);
                this.nama = detail.nama || '';
                this.doc = detail.doc || '';
                this.download = detail.download || '';
                this.open = true;
            },
        };
    };
</script>
<?php $__env->stopPush(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\partials\berkas-preview.blade.php ENDPATH**/ ?>