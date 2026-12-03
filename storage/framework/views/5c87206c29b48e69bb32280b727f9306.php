<?php
    $role = auth()->user()->roleName();
    $isAdmin = $role?->value === 'administrasi';
    $koreksiBaru = $isAdmin ? (int) \App\Models\LaporanKoreksi::belumDibaca()->count() : 0;
    $permintaanMenunggu = $isAdmin ? (int) \App\Models\PermintaanFormulir::whereIn('status', [
        \App\Enums\StatusPermintaanFormulir::Menunggu->value,
        \App\Enums\StatusPermintaanFormulir::DataDiminta->value,
        \App\Enums\StatusPermintaanFormulir::DataDikirim->value,
    ])->count() : 0;
    $permintaanNasabah = $role?->value === 'nasabah' ? (int) \App\Models\PermintaanFormulir::where('user_id', auth()->id())
        ->where('status', \App\Enums\StatusPermintaanFormulir::DataDiminta->value)
        ->count() : 0;
    $kekuranganMenunggu = $isAdmin ? (int) (\App\Models\BastDokumen::where('status_verifikasi', \App\Enums\StatusBast::Menunggu->value)
        ->whereNotNull('berkas_id')->count()
        + \App\Models\KekuranganBerkas::where('status', \App\Enums\StatusKekurangan::MenungguVerifikasi->value)->count()) : 0;
    $menus = match($role?->value) {
        'administrasi' => [
            [
                'label' => __('menu.sectionMain'),
                'items' => [
                    ['route' => 'admin.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
                ],
            ],
            [
                'label' => __('menu.sectionForms'),
                'items' => [
                    ['route' => 'admin.pengajuan.index', 'icon' => 'bi-file-earmark-check', 'label' => __('menu.dataFormulir')],
                    ['route' => 'admin.pengajuan.create', 'icon' => 'bi-plus-circle', 'label' => __('menu.inputFormulirBaru')],
                ],
            ],
            [
                'label' => __('menu.sectionNasabah'),
                'items' => [
                    ['route' => 'admin.nasabah.index', 'icon' => 'bi-people', 'label' => __('menu.dataNasabah')],
                    ['route' => 'admin.permintaan.index', 'icon' => 'bi-inbox', 'label' => __('menu.permintaan'), 'badge' => $permintaanMenunggu],
                ],
            ],
            [
                'label' => __('menu.sectionBast'),
                'items' => [
                    ['route' => 'admin.bast.create', 'icon' => 'bi-clipboard-plus', 'label' => __('menu.inputBast')],
                    ['route' => 'admin.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.kelolaBast')],
                ],
            ],
            [
                'label' => __('menu.sectionNotifications'),
                'items' => [
                    ['route' => 'admin.laporan-koreksi.index', 'icon' => 'bi-megaphone', 'label' => __('menu.koreksi'), 'badge' => $koreksiBaru],
                    ['route' => 'admin.berkas-nasabah.index', 'icon' => 'bi-folder2-open', 'label' => __('menu.berkasNasabah'), 'badge' => $kekuranganMenunggu],
                    ['route' => 'admin.slip-gaji.index', 'icon' => 'bi-cash-coin', 'label' => __('menu.slipGajiNasabah')],
                ],
            ],
            [
                'label' => __('menu.sectionReports'),
                'items' => [
                    ['route' => 'admin.report.index', 'icon' => 'bi-clipboard-data', 'label' => __('menu.reportStatus')],
                ],
            ],
        ],
        'nasabah' => [
            [
                'label' => __('menu.sectionMain'),
                'items' => [
                    ['route' => 'nasabah.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
                    ['route' => 'nasabah.profile.show', 'icon' => 'bi-person', 'label' => __('menu.profile')],
                ],
            ],
            [
                'label' => __('menu.sectionForms'),
                'items' => [
                    ['route' => 'nasabah.formulir.index', 'icon' => 'bi-file-earmark-text', 'label' => __('menu.applications')],
                    ['route' => 'nasabah.permintaan.index', 'icon' => 'bi-inbox', 'label' => __('menu.permintaan'), 'badge' => $permintaanNasabah],
                ],
            ],
            [
                'label' => __('menu.sectionDocuments'),
                'items' => [
                    ['route' => 'nasabah.berkas.index', 'icon' => 'bi-folder2-open', 'label' => __('menu.berkas')],
                    ['route' => 'nasabah.slip-gaji.index', 'icon' => 'bi-cash-coin', 'label' => __('menu.slipGaji')],
                    ['route' => 'nasabah.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.dataBast')],
                ],
            ],
            [
                'label' => __('menu.sectionNotifications'),
                'items' => [
                    ['route' => 'nasabah.koreksi.index', 'icon' => 'bi-megaphone', 'label' => __('menu.koreksi')],
                ],
            ],
        ],
        'branch_manager' => [
            [
                'label' => __('menu.sectionMain'),
                'items' => [
                    ['route' => 'branch-manager.dashboard', 'icon' => 'bi-speedometer2', 'label' => __('menu.dashboard')],
                ],
            ],
            [
                'label' => __('menu.sectionForms'),
                'items' => [
                    ['route' => 'branch-manager.pengajuan.index', 'icon' => 'bi-file-earmark-text', 'label' => __('menu.dataFormulir')],
                ],
            ],
            [
                'label' => __('menu.sectionBast'),
                'items' => [
                    ['route' => 'branch-manager.bast.index', 'icon' => 'bi-clipboard-check', 'label' => __('menu.dataBast')],
                ],
            ],
            [
                'label' => __('menu.sectionReports'),
                'items' => [
                    ['route' => 'branch-manager.reports.index', 'icon' => 'bi-file-earmark-text', 'label' => __('menu.reportsFormulir')],
                    ['route' => 'branch-manager.reports.bast', 'icon' => 'bi-clipboard-check', 'label' => __('menu.reportsBast')],
                    ['route' => 'branch-manager.reports.koreksi', 'icon' => 'bi-megaphone', 'label' => __('menu.koreksi')],
                    ['route' => 'branch-manager.reports.berkas', 'icon' => 'bi-folder2-open', 'label' => __('menu.berkasNasabah')],
                    ['route' => 'branch-manager.reports.slip-gaji', 'icon' => 'bi-cash-coin', 'label' => __('menu.slipGajiNasabah')],
                    ['route' => 'branch-manager.reports.report-pengajuan', 'icon' => 'bi-clipboard-data', 'label' => __('menu.reportStatus')],
                ],
            ],
        ],
        default => [],
    };
    $initials = strtoupper(substr(auth()->user()->name, 0, 1) . (str_contains(auth()->user()->name, ' ') ? substr(strrchr(auth()->user()->name, ' '), 1, 1) : ''));
    $activeSegments = request()->segments();
?>

<aside id="sidebar-drawer"
       class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col overflow-hidden bg-linear-to-b from-[#04301f57] via-[#04301f] to-[#063f2c] text-white transition-all duration-300 ease-in-out lg:translate-x-0"
       :class="[
           sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-72',
       ]"
       style="box-shadow: 4px 0 32px -12px rgba(0,0,0,0.35);"
       aria-label="Sidebar"
       role="navigation">

    <span class="hero-pattern absolute inset-0 opacity-50" aria-hidden="true"></span>
    <span class="pointer-events-none absolute -left-20 -top-24 h-64 w-64 rounded-full bg-bsi-green-500/15 blur-3xl" aria-hidden="true"></span>

    <div class="relative flex h-16 shrink-0 items-center gap-3 border-b border-white/8 px-5"
         :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''">
        <span class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white shadow-md shadow-black/10">
            <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI" class="h-7 w-7 object-contain">
        </span>
        <div class="relative min-w-0 flex-1" :class="sidebarCollapsed ? 'lg:hidden' : ''">
            <p class="truncate text-[13px] font-bold leading-tight tracking-tight">BSI Pendataan</p>
            <p class="truncate text-[10px] font-medium text-white/45"><?php echo e(__('menu.sidebarSub')); ?></p>
        </div>
        <button type="button"
                @click="toggleSidebarCollapse"
                :title="sidebarCollapsed ? '<?php echo e(__('navbar.expandSidebar')); ?>' : '<?php echo e(__('navbar.collapseSidebar')); ?>'"
                :aria-label="sidebarCollapsed ? '<?php echo e(__('navbar.expandSidebar')); ?>' : '<?php echo e(__('navbar.collapseSidebar')); ?>'"
                :aria-expanded="(!sidebarCollapsed).toString()"
                class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-white/50 transition hover:border-white/25 hover:bg-white/10 hover:text-white lg:flex">
            <i class="bi text-sm" :class="sidebarCollapsed ? 'bi-chevron-right' : 'bi-chevron-left'" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="sidebar-scroll relative flex-1 space-y-4 overflow-y-auto px-3 py-4" aria-label="Menu utama">
        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <p class="px-3.5 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white/35"
                   :class="sidebarCollapsed ? 'lg:hidden' : ''">
                    <?php echo e($section['label']); ?>

                </p>
                <div class="space-y-1">
                    <?php $__currentLoopData = $section['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $active = request()->routeIs($menu['route'])
                                || request()->routeIs(str_replace('.index', '.*', $menu['route']).'*')
                                || (str_ends_with($menu['route'], '.index') && request()->routeIs(str_replace('.index', '', $menu['route']).'.index'));
                        ?>
                        <a href="<?php echo e(app('url')->route($menu['route'])); ?>"
                           class="group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-medium transition-all duration-200 <?php echo e($active ? 'bg-white/10 text-white' : 'text-white/55 hover:bg-white/5 hover:text-white/90'); ?>"
                           :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
                           @click="closeSidebar()"
                           <?php if($active): ?> aria-current="page" <?php endif; ?>>
                            <?php if($active): ?>
                                <span class="absolute inset-y-1.5 left-0 w-[3px] rounded-r-full bg-bsi-gold-400 shadow-[0_0_12px_rgba(212,168,67,0.5)]"
                                      :class="sidebarCollapsed ? 'lg:hidden' : ''" aria-hidden="true"></span>
                            <?php endif; ?>
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                <i class="bi <?php echo e($menu['icon']); ?> text-[15px] transition-transform duration-200 group-hover:scale-110 <?php echo e($active ? 'text-bsi-gold-300' : 'opacity-75'); ?>" aria-hidden="true"></i>
                            </span>
                            <span class="min-w-0 truncate" :class="sidebarCollapsed ? 'lg:hidden' : ''"><?php echo e($menu['label']); ?></span>

                            <?php if(!empty($menu['badge']) && $menu['badge'] > 0): ?>
                                <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-danger-text px-1.5 text-[10px] font-bold text-white shadow-sm"
                                      :class="sidebarCollapsed ? 'lg:hidden' : ''"><?php echo e($menu['badge']); ?></span>
                            <?php endif; ?>

                            <?php if($active): ?>
                                <span class="ml-auto flex h-1.5 w-1.5 shrink-0 rounded-full bg-bsi-green-400 lg:hidden" :class="sidebarCollapsed ? '' : ''" aria-hidden="true"></span>
                            <?php endif; ?>

                            <?php if(!$active): ?>
                                <span class="pointer-events-none absolute left-full top-1/2 z-50 ml-3 hidden -translate-y-1/2 items-center whitespace-nowrap rounded-lg border border-white/10 bg-[#062015] px-3 py-2 text-xs font-semibold text-white opacity-0 shadow-xl shadow-black/40 transition-opacity duration-150 group-hover:opacity-100 lg:group-hover:flex"
                                      :class="sidebarCollapsed ? 'lg:flex' : ''" role="tooltip">
                                    <span class="absolute left-[-3px] top-1/2 h-2 w-2 -translate-y-1/2 rotate-45 border-b border-l border-white/10 bg-[#062015]"></span>
                                    <?php echo e($menu['label']); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="relative shrink-0 border-t border-white/8 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/6 p-3 backdrop-blur-sm"
             :class="sidebarCollapsed ? 'lg:flex-col lg:gap-2 lg:p-2' : ''">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-xs font-bold text-bsi-dark-950 shadow-md shadow-bsi-gold-600/20"
                title="<?php echo e(auth()->user()->name); ?>">
                <?php if(trim((string) auth()->user()->foto_profil) !== ''): ?>
                    <img src="<?php echo e(route('foto.profil', auth()->user())); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="h-full w-full object-cover">
                <?php else: ?>
                    <?php echo e($initials); ?>

                <?php endif; ?>
            </span>
            <div class="min-w-0 flex-1" :class="sidebarCollapsed ? 'lg:hidden' : ''">
                <p class="truncate text-[13px] font-semibold leading-tight"><?php echo e(auth()->user()->name); ?></p>
                <p class="truncate text-[10px] text-white/45"><?php echo e(auth()->user()->role?->label); ?></p>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="shrink-0" :class="sidebarCollapsed ? 'lg:hidden' : ''">
                <?php echo csrf_field(); ?>
                <button type="submit" title="<?php echo e(__('common.keluar')); ?>" class="flex h-8 w-8 items-center justify-center rounded-lg text-white/40 transition hover:bg-white/10 hover:text-white/90">
                    <i class="bi bi-box-arrow-right text-sm" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>
</aside><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\layouts\partials\sidebar.blade.php ENDPATH**/ ?>