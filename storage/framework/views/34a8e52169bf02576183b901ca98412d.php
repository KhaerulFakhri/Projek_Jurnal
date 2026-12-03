<?php
    $roleVal = auth()->user()->roleName()?->value;
    $initials = strtoupper(substr(auth()->user()->name, 0, 1) . (str_contains(auth()->user()->name, ' ') ? substr(strrchr(auth()->user()->name, ' '), 1, 1) : ''));
?>

<header class="glass sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b px-4 md:px-6">
    <button type="button"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-text-muted transition hover:bg-surface-strong hover:text-text-primary lg:hidden"
            @click="sidebarOpen = !sidebarOpen"
            :aria-expanded="sidebarOpen.toString()"
            aria-controls="sidebar-drawer"
            aria-label="<?php echo e(__('navbar.toggleSidebar')); ?>">
        <i class="bi bi-list text-xl" aria-hidden="true"></i>
    </button>

    <div class="hidden shrink-0 lg:block">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface shadow-sm">
            <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI" class="h-6 w-6 object-contain">
        </span>
    </div>

    <div class="min-w-0 flex-1">
        <?php echo $__env->make('layouts.partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">

        <button type="button"
                @click="paletteOpen = true"
                class="hidden h-9 items-center gap-2 rounded-xl border border-border-strong bg-surface px-3 text-[13px] font-medium text-text-muted transition hover:border-border-strong hover:bg-surface-strong hover:text-text-secondary sm:flex"
                aria-label="<?php echo e(__('common.search') ?? 'Cari'); ?>">
            <i class="bi bi-search text-sm" aria-hidden="true"></i>
            <span class="hidden md:inline"><?php echo e(__('nav.searchPlaceholder')); ?></span>
            <kbd class="ml-1 hidden rounded-md border border-border-subtle bg-surface-weak px-1.5 py-0.5 font-mono text-[10px] text-text-faint lg:inline">Ctrl+K</kbd>
        </button>
        <button type="button"
                @click="paletteOpen = true"
                class="flex h-9 w-9 items-center justify-center rounded-xl border border-border-strong bg-surface text-text-muted transition hover:bg-surface-strong hover:text-text-primary sm:hidden"
                aria-label="<?php echo e(__('common.search') ?? 'Cari'); ?>">
            <i class="bi bi-search text-sm" aria-hidden="true"></i>
        </button>

        <span class="hidden h-6 w-px bg-border-subtle lg:block" aria-hidden="true"></span>

        <div x-data="{
                 now: new Date(),
                 timer: null,
                 locale: 'id-ID',
                 init() { this.timer = setInterval(() => { this.now = new Date(); }, 1000); },
                 destroy() { clearInterval(this.timer); },
                 time() { return this.now.toLocaleTimeString(this.locale, { hour: '2-digit', minute: '2-digit', second: '2-digit' }); },
                 date() { return this.now.toLocaleDateString(this.locale, { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }); },
             }" class="hidden shrink-0 items-center gap-2.5 text-right lg:flex">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface text-bsi-green-700 dark:text-bsi-green-300">
                <i class="bi bi-clock text-sm" aria-hidden="true"></i>
            </span>
            <div class="leading-tight">
                <p class="text-sm font-bold tabular-nums text-text-primary" x-text="time()"></p>
                <p class="text-[11px] text-text-muted" x-text="date()"></p>
            </div>
        </div>

        <?php if($roleVal === 'administrasi'): ?>
            <?php $koreksiBaru = (int) \App\Models\LaporanKoreksi::belumDibaca()->count(); ?>
            <a href="<?php echo e(route('admin.laporan-koreksi.index')); ?>"
               aria-label="<?php echo e(__('menu.koreksi')); ?>" title="<?php echo e(__('menu.koreksi')); ?>"
               class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-border-strong bg-surface text-text-muted transition hover:bg-surface-strong hover:text-bsi-green-700 dark:hover:text-bsi-green-300">
                <i class="bi bi-bell text-sm" aria-hidden="true"></i>
                <?php if($koreksiBaru > 0): ?>
                    <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger-text px-1 text-[9px] font-bold text-white shadow-sm"><?php echo e($koreksiBaru); ?></span>
                <?php endif; ?>
            </a>
        <?php endif; ?>

        <button type="button" onclick="bsiToggleTheme()" aria-label="<?php echo e(__('common.theme')); ?>"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-border-strong bg-surface text-text-muted transition hover:bg-surface-strong hover:text-bsi-green-700 dark:hover:text-bsi-green-300">
            <i class="bi bi-moon-stars-fill text-sm dark:hidden" aria-hidden="true"></i>
            <i class="bi bi-sun-fill hidden text-sm dark:inline-block" aria-hidden="true"></i>
        </button>

        <div x-data="{ open: false }" @click.outside="open = false" class="relative shrink-0">
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true"
                    aria-label="<?php echo e(auth()->user()->name); ?>"
                    class="flex items-center gap-2 rounded-xl border border-border-subtle bg-surface p-1 pr-2 transition hover:border-border-strong hover:bg-surface-weak sm:pr-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-bsi-green-600 to-bsi-green-800 text-xs font-bold text-white shadow-sm">
                    <?php if(trim((string) auth()->user()->foto_profil) !== ''): ?>
                        <img src="<?php echo e(route('foto.profil', auth()->user())); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="h-full w-full object-cover">
                    <?php else: ?>
                        <?php echo e($initials); ?>

                    <?php endif; ?>
                </span>
                <span class="hidden text-left sm:block">
                    <span class="block max-w-[9rem] truncate text-[13px] font-semibold leading-tight text-text-primary"><?php echo e(auth()->user()->name); ?></span>
                    <span class="block max-w-[9rem] truncate text-[11px] leading-tight text-text-muted"><?php echo e(auth()->user()->role?->label); ?></span>
                </span>
                <i class="bi bi-chevron-down hidden text-[10px] text-text-faint transition-transform duration-200 sm:inline" :class="open ? 'rotate-180' : ''" aria-hidden="true"></i>
            </button>

            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute right-0 top-full mt-2 w-64 overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-dropdown"
                 role="menu" aria-label="User menu">
                <div class="border-b border-border-subtle bg-surface-weak px-4 py-3">
                    <p class="text-sm font-semibold text-text-primary"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-text-muted"><?php echo e(auth()->user()->email); ?></p>
                </div>
                <div class="p-1.5">
                    <?php if($roleVal === 'nasabah'): ?>
                        <a href="<?php echo e(route('nasabah.profile.show')); ?>" role="menuitem"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-text-secondary transition hover:bg-surface-strong hover:text-text-primary">
                            <i class="bi bi-person text-base text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                            <?php echo e(__('menu.profile')); ?>

                        </a>
                        <a href="<?php echo e(route('nasabah.slip-gaji.index')); ?>" role="menuitem"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-text-secondary transition hover:bg-surface-strong hover:text-text-primary">
                            <i class="bi bi-cash-coin text-base text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                            <?php echo e(__('menu.slipGaji')); ?>

                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('profil.show')); ?>" role="menuitem"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-text-secondary transition hover:bg-surface-strong hover:text-text-primary">
                            <i class="bi bi-person text-base text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                            <?php echo e(__('menu.profile')); ?>

                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('password.change')); ?>" role="menuitem"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-text-secondary transition hover:bg-surface-strong hover:text-text-primary">
                        <i class="bi bi-shield-lock text-base text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                        <?php echo e(__('auth.changePassword')); ?>

                    </a>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" role="menuitem"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-danger-text transition hover:bg-danger-bg">
                            <i class="bi bi-box-arrow-right text-base" aria-hidden="true"></i>
                            <?php echo e(__('common.keluar')); ?>

                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/layouts/partials/navbar.blade.php ENDPATH**/ ?>