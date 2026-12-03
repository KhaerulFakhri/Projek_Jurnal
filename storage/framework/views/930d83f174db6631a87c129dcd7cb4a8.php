<?php $__env->startSection('title', __('report.title')); ?>

<?php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('report.title')],
    ];
?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => __('report.title'),'subtitle' => __('report.subtitle'),'icon' => 'bi-clipboard-data','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.title')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.subtitle')),'icon' => 'bi-clipboard-data','color' => 'blue']); ?>
        <a href="<?php echo e(route('admin.report.pdf', array_filter(request()->query()))); ?>"
           class="btn-outline">
            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> <?php echo e(__('report.exportPdf')); ?>

        </a>
        <a href="<?php echo e(route('admin.report.export', array_filter(request()->query()))); ?>"
           class="btn-outline">
            <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> <?php echo e(__('report.exportCsv')); ?>

        </a>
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

    
    <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('report.totalPengajuan'),'value' => $ringkasan['total'],'icon' => 'bi-files','color' => 'blue','countup' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.totalPengajuan')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasan['total']),'icon' => 'bi-files','color' => 'blue','countup' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('report.onProgress'),'value' => $ringkasan['on_progress'],'icon' => 'bi-hourglass-split','color' => 'amber','countup' => true,'sub' => __('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_on_progress'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.onProgress')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasan['on_progress']),'icon' => 'bi-hourglass-split','color' => 'amber','countup' => true,'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_on_progress']))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('report.selesai'),'value' => $ringkasan['selesai'],'icon' => 'bi-check2-all','color' => 'green','countup' => true,'sub' => __('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_selesai'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.selesai')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasan['selesai']),'icon' => 'bi-check2-all','color' => 'green','countup' => true,'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_selesai']))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => __('report.totalNilai'),'value' => formatRupiah($ringkasan['total_nilai']),'icon' => 'bi-cash-stack','color' => 'blue','countup' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.totalNilai')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(formatRupiah($ringkasan['total_nilai'])),'icon' => 'bi-cash-stack','color' => 'blue','countup' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    
    <div class="card mb-5 overflow-hidden">
        <div class="border-b border-border-subtle px-5 py-4">
            <h2 class="t-h3 flex items-center gap-2">
                <i class="bi bi-bar-chart-line-up" aria-hidden="true"></i>
                <?php echo e(__('report.perStatus')); ?>

            </h2>
        </div>
        <div class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php $__currentLoopData = $perStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                    <span class="badge <?php echo e($s['class']); ?>"><?php echo e($s['label']); ?></span>
                    <span class="text-lg font-bold tabular-nums text-text-primary"><?php echo e($s['jumlah']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="card overflow-hidden reveal">
        <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
            <form method="GET" action="<?php echo e(route('admin.report.index')); ?>"
                  class="flex flex-1 flex-wrap items-center gap-2">
                
                <div class="inline-flex overflow-hidden rounded-lg border border-border-subtle text-text-secondary" role="tablist">
                    <a href="<?php echo e(route('admin.report.index', array_merge(request()->query(), ['kategori' => null]))); ?>"
                       class="px-3 py-2 text-sm font-medium transition <?php if($kategori === null): ?> bg-primary text-white <?php else: ?> hover:bg-surface-weak <?php endif; ?>">
                        <?php echo e(__('common.all')); ?>

                    </a>
                    <a href="<?php echo e(route('admin.report.index', array_merge(request()->query(), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS]))); ?>"
                       class="border-l border-border-subtle px-3 py-2 text-sm font-medium transition <?php if($kategori === \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS): ?> bg-primary text-white <?php else: ?> hover:bg-surface-weak <?php endif; ?>">
                        <?php echo e(__('report.onProgress')); ?>

                    </a>
                    <a href="<?php echo e(route('admin.report.index', array_merge(request()->query(), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_SELESAI]))); ?>"
                       class="border-l border-border-subtle px-3 py-2 text-sm font-medium transition <?php if($kategori === \App\Enums\StatusPengajuan::KATEGORI_SELESAI): ?> bg-primary text-white <?php else: ?> hover:bg-surface-weak <?php endif; ?>">
                        <?php echo e(__('report.selesai')); ?>

                    </a>
                </div>

                <div class="relative min-w-[180px] flex-1">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="<?php echo e(__('report.cariPlaceholder')); ?>"
                           class="form-input w-full pl-9" aria-label="<?php echo e(__('report.cariPlaceholder')); ?>">
                </div>
                <select name="status" class="form-select w-auto" aria-label="<?php echo e(__('table.status')); ?>">
                    <option value=""><?php echo e(__('common.allStatus')); ?></option>
                    <?php $__currentLoopData = \App\Enums\StatusPengajuan::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->value); ?>" <?php if(request('status') === $s->value): echo 'selected'; endif; ?>><?php echo e($s->label()); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>"
                       class="form-input w-auto" aria-label="<?php echo e(__('report.dariTanggal')); ?>">
                <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>"
                       class="form-input w-auto" aria-label="<?php echo e(__('report.sampaiTanggal')); ?>">
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel" aria-hidden="true"></i> <?php echo e(__('common.filter')); ?>

                </button>
                <?php if(request()->hasAny(['search', 'status', 'date_from', 'date_to'])): ?>
                    <a href="<?php echo e(route('admin.report.index', $kategori ? ['kategori' => $kategori] : [])); ?>"
                       class="btn-outline btn-sm">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> <?php echo e(__('common.reset')); ?>

                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th><?php echo e(__('common.no')); ?></th>
                        <th><?php echo e(__('table.noFormulir')); ?></th>
                        <th><?php echo e(__('common.nasabah')); ?></th>
                        <th><?php echo e(__('produk.griya')); ?></th>
                        <th class="text-right"><?php echo e(__('report.nilaiPembiayaan')); ?></th>
                        <th><?php echo e(__('report.noRekening')); ?></th>
                        <th><?php echo e(__('table.status')); ?></th>
                        <th><?php echo e(__('slipGaji.title')); ?></th>
                        <th><?php echo e(__('table.tanggal')); ?></th>
                        <th><span class="sr-only"><?php echo e(__('common.actions')); ?></span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td data-label="<?php echo e(__('common.no')); ?>" class="font-medium text-text-primary">
                                <?php echo e(($pengajuans->currentPage() - 1) * $pengajuans->perPage() + $idx + 1); ?>

                            </td>
                            <td data-label="<?php echo e(__('table.noFormulir')); ?>" class="font-medium tabular-nums text-text-primary">
                                <?php echo e($p->no_pengajuan); ?>

                            </td>
                            <td data-label="<?php echo e(__('common.nasabah')); ?>">
                                <?php echo e($p->user?->name ?? $p->nama_pemohon); ?>

                                <?php if($p->user): ?>
                                    <span class="block text-xs text-text-muted">#<?php echo e($p->user->id); ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?php echo e(__('produk.griya')); ?>"><?php echo e($p->tujuan_pembiayaan); ?></td>
                            <td data-label="<?php echo e(__('report.nilaiPembiayaan')); ?>" class="text-right tabular-nums">
                                <?php echo e(formatRupiah($p->nilai_pembiayaan)); ?>

                            </td>
                            <td data-label="<?php echo e(__('report.noRekening')); ?>" class="tabular-nums">
                                <?php echo e($p->no_rekening ? '•••• ' . substr($p->no_rekening, -4) : '-'); ?>

                            </td>
                            <td data-label="<?php echo e(__('table.status')); ?>">
                                <span class="badge <?php echo e($p->statusBadgeClass()); ?>"><?php echo e($p->statusLabel()); ?></span>
                                <span class="mt-0.5 block text-xs font-normal text-text-muted"><?php echo e($p->kategoriStatusLabel()); ?></span>
                            </td>
                            <td data-label="<?php echo e(__('slipGaji.title')); ?>" class="tabular-nums">
                                <?php if(($p->user?->slip_gaji_count ?? 0) > 0): ?>
                                    <span class="badge badge-warning"><?php echo e($p->user->slip_gaji_count); ?></span>
                                <?php else: ?>
                                    <span class="text-text-faint">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?php echo e(__('table.tanggal')); ?>">
                                <?php echo e(($p->submitted_at ?? $p->created_at)?->format('d M Y') ?? '-'); ?>

                            </td>
                            <td class="actions">
                                <div class="flex items-center gap-1.5">
                                    <a href="<?php echo e(route('admin.pengajuan.show', $p)); ?>" class="btn-outline btn-sm">
                                        <i class="bi bi-eye" aria-hidden="true"></i> <?php echo e(__('common.view')); ?>

                                    </a>
                                    <a href="<?php echo e(route('admin.pengajuan.pdf', $p)); ?>" class="btn-outline btn-sm"
                                       title="<?php echo e(__('report.pdfFormulir')); ?>">
                                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                                        <span class="sr-only"><?php echo e(__('report.pdfFormulir')); ?></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php if (isset($component)) { $__componentOriginald1264eb3994796452a71a252a3bad0a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald1264eb3994796452a71a252a3bad0a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-empty','data' => ['colspan' => 10,'message' => __('report.empty'),'sub' => __('report.emptySub'),'icon' => 'bi-clipboard-data']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['colspan' => 10,'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.empty')),'sub' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('report.emptySub')),'icon' => 'bi-clipboard-data']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald1264eb3994796452a71a252a3bad0a1)): ?>
<?php $attributes = $__attributesOriginald1264eb3994796452a71a252a3bad0a1; ?>
<?php unset($__attributesOriginald1264eb3994796452a71a252a3bad0a1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald1264eb3994796452a71a252a3bad0a1)): ?>
<?php $component = $__componentOriginald1264eb3994796452a71a252a3bad0a1; ?>
<?php unset($__componentOriginald1264eb3994796452a71a252a3bad0a1); ?>
<?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="border-t border-border-subtle px-4 py-3.5"><?php echo e($pengajuans->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\admin\report\index.blade.php ENDPATH**/ ?>