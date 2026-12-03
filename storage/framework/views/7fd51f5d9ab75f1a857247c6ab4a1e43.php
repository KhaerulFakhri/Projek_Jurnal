<?php $__env->startSection('title', __('permintaan.title')); ?> 

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('permintaan.title')],
    ];
?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('permintaan.title'),'subtitle' => __('permintaan.subtitleNasabah'),'icon' => 'bi-inbox','color' => 'amber','count' => $permintaans->total() . ' ' . __('permintaan.count')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.subtitleNasabah')),'icon' => 'bi-inbox','color' => 'amber','count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($permintaans->total() . ' ' . __('permintaan.count'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>

<?php if($perluDiisi): ?>
    <div class="alert alert-warning mb-6 flex flex-wrap items-center gap-3 reveal in-view">
        <i class="bi bi-exclamation-circle shrink-0 text-xl" aria-hidden="true"></i>
        <div class="min-w-0 flex-1">
            <p class="font-bold"><?php echo e(__('permintaan.perluDiisiTitle')); ?></p>
            <p class="text-sm opacity-90"><?php echo e(__('permintaan.perluDiisiDesc', ['jumlah' => count($perluDiisi->fieldDiminta()), 'no' => $perluDiisi->no_permintaan])); ?></p>
        </div>
        <a href="#isi-<?php echo e($perluDiisi->id); ?>" class="btn-warning btn-sm shrink-0">
            <i class="bi bi-pencil-square" aria-hidden="true"></i> <?php echo e(__('permintaan.isiSekarang')); ?>

        </a>
    </div>
<?php endif; ?>

<?php if($bisaDiisi): ?>
    <?php $menungguIsi = $bisaDiisi->statusEnum()?->menungguNasabah() ?? false; ?>
    <section id="isi-<?php echo e($bisaDiisi->id); ?>" class="card reveal in-view mb-6 overflow-hidden border-2 border-warning-border p-0 scroll-mt-24">
        <div class="flex flex-wrap items-center gap-2 border-b border-warning-border bg-warning-bg px-5 py-4">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-warning-text text-white shadow-md">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="font-bold text-warning-text">
                    <?php if($menungguIsi): ?>
                        <?php echo e(__('permintaan.isiDataTitle', ['jumlah' => count($bisaDiisi->fieldDiminta())])); ?>

                    <?php else: ?>
                        <?php echo e(__('permintaan.dataTerkirimTitle')); ?>

                    <?php endif; ?>
                </h2>
                <p class="text-xs text-text-muted">
                    <?php echo e($bisaDiisi->no_permintaan); ?> &middot;
                    <?php echo e($menungguIsi ? __('permintaan.menungguDiisi') : __('permintaan.dataTerkirimDesc')); ?>

                </p>
            </div>
        </div>
        <div class="px-5 py-5">
            <?php echo $__env->make('nasabah.permintaan-formulir._jawab', ['p' => $bisaDiisi], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </section>
<?php endif; ?>

<div class="grid gap-6 lg:grid-cols-3">
    
    <div class="card reveal in-view overflow-hidden p-0 self-start lg:sticky lg:top-20 lg:col-span-1">
        <div class="card-header">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-send"></i></span>
                <div>
                    <h3 class="font-bold"><?php echo e(__('permintaan.buatPermintaan')); ?></h3>
                    <p class="text-xs text-text-muted"><?php echo e(__('permintaan.buatPermintaanDesc')); ?></p>
                </div>
            </div>
        </div>

        <?php if($adaTerbuka): ?>
            <div class="px-6 py-6">
                <div class="alert alert-info flex items-start gap-3">
                    <i class="bi bi-info-circle mt-0.5 shrink-0" aria-hidden="true"></i>
                    <div class="text-xs">
                        <p class="font-semibold"><?php echo e(__('permintaan.punyaTerbuka')); ?></p>
                        <p class="mt-0.5 opacity-90"><?php echo e(__('permintaan.punyaTerbukaDesc')); ?></p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('nasabah.permintaan.store')); ?>" class="space-y-3 px-6 py-6">
                <?php echo csrf_field(); ?>
        <div class="alert alert-info flex items-start gap-2.5 text-xs" role="note">
            <i class="bi bi-info-circle mt-0.5 shrink-0" aria-hidden="true"></i>
            <p><?php echo e(__('permintaan.dataPribadiOtomatis')); ?></p>
        </div>
        <div>
                    <label for="keperluan" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('permintaan.keperluan')); ?></label>
                    <textarea name="keperluan" id="keperluan" rows="5" maxlength="1000"
                              class="form-input w-full <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                              placeholder="<?php echo e(__('permintaan.keperluanPlaceholder')); ?>"></textarea>
                    <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <p class="text-xs text-text-muted"><?php echo e(__('permintaan.alurPermintaan')); ?></p>
                <button class="btn-primary w-full justify-center"><i class="bi bi-send"></i> <?php echo e(__('permintaan.kirimPermintaan')); ?></button>
            </form>
        <?php endif; ?>
    </div>

    
    <div class="space-y-4 lg:col-span-2">
        <form class="card grid gap-3 p-4 md:grid-cols-2" method="GET" role="search">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('permintaan.search')); ?>" class="form-input" aria-label="<?php echo e(__('permintaan.search')); ?>">
            <select name="status" class="form-select" aria-label="<?php echo e(__('common.allStatus')); ?>">
                <option value=""><?php echo e(__('common.allStatus')); ?></option>
                <?php $__currentLoopData = \App\Enums\StatusPermintaanFormulir::options(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($opt['label']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>

        <?php $__empty_1 = true; $__currentLoopData = $permintaans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $st = $p->statusEnum();
                $perluIsi = $st?->menungguNasabah() ?? false;
                $kelompokAngket = collect($p->fieldDiminta())
                    ->groupBy(fn (array $field): string => $field['grup'] !== '' ? $field['grup'] : __('permintaan.otherData'))
                    ->sortKeys();
                $allowedKeys = collect($p->fieldDiminta())->pluck('key')->filter()->flip();
                $jawabanDisaring = collect((array) $p->jawaban_data)
                    ->filter(fn ($jawaban): bool => is_array($jawaban) && (trim((string) ($jawaban['key'] ?? '')) === '' || $allowedKeys->has(trim((string) $jawaban['key']))))
                    ->values();
            ?>
            <article id="permintaan-<?php echo e($p->id); ?>" class="card reveal overflow-hidden p-0 scroll-mt-24 <?php echo e($perluIsi ? 'ring-2 ring-warning-border' : ''); ?>">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-5 py-4">
                    <div class="min-w-0">
                        <p class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300"><?php echo e($p->no_permintaan); ?></p>
                        <p class="mt-0.5 text-xs text-text-muted"><?php echo e($p->created_at?->format('d M Y H:i') ?? '-'); ?></p>
                    </div>
                    <span class="badge <?php echo e($st?->badgeClass() ?? 'badge-secondary'); ?>">
                        <i class="bi <?php echo e($st?->icon() ?? 'bi-circle'); ?> mr-1" aria-hidden="true"></i><?php echo e($st?->label() ?? '-'); ?>

                    </span>
                </div>

                <div class="px-5 py-4">
                    <p class="whitespace-pre-wrap text-sm leading-relaxed text-text-secondary"><?php echo e($p->keperluan); ?></p>

                    <?php if($p->catatan_admin || $p->punyaAngket()): ?>
                        <div class="mt-4 rounded-xl border border-gold-border bg-gold-bg/40 px-4 py-3">
                            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-bsi-gold-600 dark:text-bsi-gold-300">
                                <i class="bi bi-chat-left-text" aria-hidden="true"></i><?php echo e(__('permintaan.catatanAdmin')); ?>

                            </p>
                            <?php if($p->catatan_admin): ?>
                                <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary"><?php echo e($p->catatan_admin); ?></p>
                            <?php endif; ?>
                            <?php if($p->punyaAngket() && ! $perluIsi): ?>
                                <div class="mt-3 grid gap-3 md:grid-cols-2">
                                    <?php $__currentLoopData = $kelompokAngket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaKelompok => $fields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded-xl border border-gold-border/60 bg-white/40 px-3 py-3 dark:bg-white/5">
                                            <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                <i class="bi bi-folder2" aria-hidden="true"></i><?php echo e($namaKelompok); ?>

                                            </p>
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="inline-flex items-center gap-1 rounded-md border border-border-subtle bg-surface px-2 py-1 text-xs text-text-secondary">
                                                        <?php echo e($field['label']); ?>

                                                        <?php if($field['wajib']): ?>
                                                            <span class="text-[10px] font-semibold text-danger-text">(<?php echo e(__('permintaan.fieldWajib')); ?>)</span>
                                                        <?php else: ?>
                                                            <span class="text-[10px] text-text-muted">(<?php echo e(__('permintaan.opsional')); ?>)</span>
                                                        <?php endif; ?>
                                                    </span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                            <p class="mt-2 text-xs text-text-muted"><?php echo e($p->diprosesor?->name ?? '-'); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if($p->jawaban_nasabah || $jawabanDisaring->isNotEmpty()): ?>
                        <div class="mt-4 rounded-xl border border-info-border bg-info-bg/40 px-4 py-3">
                            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-info-text">
                                <i class="bi bi-reply" aria-hidden="true"></i><?php echo e(__('permintaan.jawabanNasabah')); ?>

                            </p>
                            <?php if($p->jawaban_nasabah): ?>
                                <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary"><?php echo e($p->jawaban_nasabah); ?></p>
                            <?php endif; ?>
                            <?php if($jawabanDisaring->isNotEmpty()): ?>
                                <div class="mt-3 grid gap-3 md:grid-cols-2">
                                    <?php $__currentLoopData = $jawabanDisaring; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jawaban): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $field = collect($p->fieldDiminta())->first(fn (array $item): bool => ($item['key'] ?? '') === ($jawaban['key'] ?? '') && $item['label'] === ($jawaban['label'] ?? ''));
                                        ?>
                                        <?php if($field): ?>
                                            <div class="rounded-xl border border-info-border/60 bg-white/50 px-3 py-3 dark:bg-white/5">
                                                <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                    <i class="bi bi-folder2" aria-hidden="true"></i><?php echo e($field['grup'] ?: __('permintaan.otherData')); ?>

                                                </p>
                                                <dl>
                                                    <dt class="text-xs font-semibold text-text-muted"><?php echo e($jawaban['label'] ?? $field['label']); ?></dt>
                                                    <dd class="mt-0.5 whitespace-pre-wrap text-sm text-text-secondary"><?php echo e(($jawaban['jawaban'] ?? '') !== '' ? $jawaban['jawaban'] : '-'); ?></dd>
                                                </dl>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($p->formulir): ?>
                        <p class="mt-4 text-sm text-text-secondary">
                            <?php echo e(__('permintaan.formulir')); ?>:
                            <a href="<?php echo e(route('nasabah.formulir.index')); ?>" class="font-semibold text-bsi-green-700 underline-offset-2 hover:underline dark:text-bsi-green-300"><?php echo e($p->formulir->no_pengajuan); ?></a>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if($st?->bisaDibatalkan()): ?>
                    <form method="POST" action="<?php echo e(route('nasabah.permintaan.batal', $p)); ?>"
                          class="flex items-center border-t border-border-subtle px-5 py-3"
                          onsubmit="return confirm('<?php echo e(__('permintaan.konfirmasiBatal')); ?>')">
                        <?php echo csrf_field(); ?>
                        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i> <?php echo e(__('common.delete')); ?></button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card">
                <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['message' => __('permintaan.empty'),'sub' => __('permintaan.emptySubNasabah'),'icon' => 'bi-inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('permintaan.emptySubNasabah')),'icon' => 'bi-inbox']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
            </div>
        <?php endif; ?>

        <div><?php echo e($permintaans->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\permintaan-formulir\index.blade.php ENDPATH**/ ?>