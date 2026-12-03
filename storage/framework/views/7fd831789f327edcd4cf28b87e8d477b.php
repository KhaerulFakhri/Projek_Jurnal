<?php
    $roleVal = auth()->user()->roleName()?->value ?? '';
    $roleLabel = auth()->user()->role?->label ?? '';
    $menus = match($roleVal) {
        'administrasi' => [
            ['route' => 'admin.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
            ['route' => 'admin.pengajuan.index', 'icon' => 'bi-file-earmark-check', 'label' => __('menu.dataFormulir')],
            ['route' => 'admin.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.kelolaBast')],
            ['route' => 'admin.users.index', 'icon' => 'bi-people', 'label' => __('users.title')],
            ['route' => 'admin.laporan-koreksi.index', 'icon' => 'bi-megaphone', 'label' => __('menu.koreksi')],
        ],
        'branch_manager' => [
            ['route' => 'branch-manager.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
            ['route' => 'branch-manager.pengajuan.index', 'icon' => 'bi-file-earmark-text', 'label' => __('menu.bmApplications')],
            ['route' => 'branch-manager.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.dataBast')],
            ['route' => 'branch-manager.reports.index', 'icon' => 'bi-bar-chart', 'label' => __('menu.reportsFormulir')],
            ['route' => 'branch-manager.reports.bast', 'icon' => 'bi-clipboard2-pulse', 'label' => __('menu.reportsBast')],
        ],
        default => [
            ['route' => 'nasabah.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
            ['route' => 'nasabah.pengajuan.index', 'icon' => 'bi-file-earmark-text', 'label' => __('menu.applications')],
            ['route' => 'nasabah.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.dataBast')],
            ['route' => 'nasabah.koreksi.index', 'icon' => 'bi-megaphone', 'label' => __('menu.koreksi')],
        ],
    };
    $currentName = request()->route()?->getName() ?? '';
?>

<footer class="app-footer">
    <div class="app-footer-inner">
        <div class="app-footer-grid">
            <div class="app-footer-brand">
                <div class="app-footer-brand-head">
                    <span class="app-footer-logo">
                        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI" class="h-8 w-8 object-contain">
                    </span>
                    <div>
                        <p class="app-footer-company"><?php echo e(__('common.ptbsi')); ?></p>
                        <p class="app-footer-sys"><?php echo e(__('common.sysdesc')); ?></p>
                    </div>
                </div>
                <p class="app-footer-about"><?php echo e(__('footer.about')); ?></p>
                <span class="app-footer-role">
                    <i class="bi bi-person-badge app-footer-role-icon" aria-hidden="true"></i>
                    <span><?php echo e(__('footer.loggedInAs')); ?></span>
                    <strong><?php echo e($roleLabel); ?></strong>
                </span>
            </div>

            <div class="app-footer-links">
                <p class="app-footer-caption"><?php echo e(__('footer.quickLinks')); ?></p>
                <nav class="app-footer-nav" aria-label="<?php echo e(__('footer.quickLinks')); ?>">
                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $isActive = $currentName === $item['route'] || str_starts_with($currentName, str_replace('.index', '.', $item['route'])); ?>
                        <a href="<?php echo e(route($item['route'])); ?>" class="app-footer-link <?php if($isActive): ?> app-footer-link-active <?php endif; ?>"
                           <?php if($isActive): ?> aria-current="page" <?php endif; ?>>
                            <i class="bi <?php echo e($item['icon']); ?> app-footer-link-icon" aria-hidden="true"></i>
                            <?php echo e($item['label']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </div>
        </div>

        <div class="app-footer-bottom">
            <p class="app-footer-copy">&copy; <?php echo e(date('Y')); ?> <?php echo e(__('common.ptbsi')); ?> &mdash; <?php echo e(__('footer.rights')); ?></p>
            <div class="app-footer-bottom-right">
                <p class="app-footer-meta"><?php echo e(__('footer.syslabel')); ?></p>
                <a href="#main" class="app-footer-gotop" title="<?php echo e(__('common.toTop')); ?>">
                    <?php echo e(__('common.toTop')); ?> <i class="bi bi-arrow-up" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</footer><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/components/app-footer.blade.php ENDPATH**/ ?>