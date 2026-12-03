<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/favicon.png')); ?>">
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" sizes="32x32">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/favicon.png')); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> - BSI Pendataan</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('bsi-theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                if (t === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
            window.bsiToggleTheme = function () {
                var r = document.documentElement;
                var d = r.classList.toggle('dark');
                try { localStorage.setItem('bsi-theme', d ? 'dark' : 'light'); } catch (e) {}
            };
        })();
        function bsiTogglePassword(button, inputId) {
            var input = document.getElementById(inputId);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            var icon = button.querySelector('i');
            if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/css/auth.css']); ?>
</head>
<body class="auth-shell min-h-screen bg-[#f7f9f8] font-sans text-neutral-800 antialiased dark:text-neutral-100">

    <div class="grid min-h-screen lg:grid-cols-2">

        
        <aside class="auth-bg relative hidden overflow-hidden lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-16">
            <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl animate-float"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-amber-300/15 blur-3xl animate-float-delay"></div>
            <div class="pointer-events-none absolute right-10 top-1/3 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
            <i class="bi bi-asterisk pointer-events-none absolute right-16 top-16 text-5xl text-amber-300/30 animate-spin-slow"></i>
            <i class="bi bi-arrow-repeat pointer-events-none absolute bottom-24 left-16 text-6xl text-white/10 animate-spin-slow"></i>

            <div class="relative animate-fade-up flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-lg">
                    <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI" class="h-8 w-8 object-contain">
                </span>
                <div>
                    <p class="text-lg font-bold leading-tight text-white">BSI Pendataan</p>
                    <p class="text-xs text-white/50"><?php echo e(__('guest.ptbsi')); ?></p>
                </div>
            </div>

            <div class="relative">
                <h2 class="text-3xl font-extrabold leading-tight text-white xl:text-4xl">
                    <?php echo e(__('guest.heroTitle')); ?>

                </h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-white/65">
                    <?php echo e(__('guest.heroDesc')); ?>

                </p>

                <ul class="mt-10 space-y-4">
                    <?php
                        $points = [
                            ['bi-shield-check', __('guest.point1Title'), __('guest.point1Desc')],
                            ['bi-lightning-charge', __('guest.point2Title'), __('guest.point2Desc')],
                            ['bi-bell', __('guest.point3Title'), __('guest.point3Desc')],
                            ['bi-headset', __('guest.point4Title'), __('guest.point4Desc')],
                        ];
                    ?>
                    <?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$icon, $title, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="reveal-left flex items-center gap-4 <?php echo e($i === 0 ? 'in-view' : ''); ?>">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/8 text-white ring-1 ring-white/10 transition-transform hover:scale-110">
                                <i class="bi <?php echo e($icon); ?> text-lg"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white"><?php echo $title; ?></p>
                                <p class="text-[11px] text-white/50"><?php echo e($desc); ?></p>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <p class="relative text-[11px] text-white/35"><?php echo e(__('guest.ptbsi')); ?> &copy; <?php echo e(date('Y')); ?></p>
        </aside>

        
        <main class="relative flex min-h-screen items-center justify-center px-6 py-16 sm:px-10">
            <div class="pointer-events-none absolute left-1/2 top-0 hidden h-72 w-72 -translate-x-1/2 rounded-full bg-bsi-green-500/8 blur-3xl lg:block"></div>
            <div class="pointer-events-none absolute bottom-10 left-8 hidden h-40 w-40 rounded-full bg-amber-300/8 blur-3xl lg:block"></div>

            <div class="fixed right-4 top-4 z-20 flex items-center gap-3 animate-fade-up">
                <button type="button" onclick="bsiToggleTheme()" aria-label="<?php echo e(__('common.theme')); ?>" class="flex h-9 w-9 items-center justify-center rounded-full border border-neutral-200 bg-white text-neutral-500 shadow-sm transition hover:bg-neutral-50 dark:border-white/6 dark:bg-white/5 dark:text-white/40 dark:hover:bg-white/10">
                    <i class="bi bi-moon-stars-fill text-sm dark:hidden"></i>
                    <i class="bi bi-sun-fill hidden text-sm dark:inline-block"></i>
                </button>
            </div>

            <div class="w-full max-w-md">

                <div class="mb-8 flex flex-col items-center text-center lg:hidden">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-lg">
                        <img src="<?php echo e(asset('images/bsi-logo-crop.png')); ?>" alt="Logo BSI" class="h-11 w-11 object-contain">
                    </span>
                    <p class="mt-3 text-xl font-bold text-neutral-800 dark:text-white/90">BSI Pendataan</p>
                </div>

                <div class="auth-card relative overflow-hidden rounded-3xl bg-white p-7 sm:p-9 dark:bg-white/5 dark:text-neutral-100 dark:backdrop-blur-xl"
                     style="box-shadow: 0 2px 8px -2px rgb(0 0 0 / 0.04), 0 24px 56px -12px rgb(0 0 0 / 0.08);">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-linear-to-r from-bsi-green-700 via-bsi-green-500 to-bsi-gold-400"></div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-neutral-900 dark:text-white/90"><?php echo $__env->yieldContent('title'); ?></h2>
                    <?php if (! empty(trim($__env->yieldContent('subtitle')))): ?>
                        <p class="mt-1.5 text-sm text-neutral-400 dark:text-white/35"><?php echo $__env->yieldContent('subtitle'); ?></p>
                    <?php endif; ?>

                    <div class="mt-6">
                        <?php echo $__env->make('layouts.partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->yieldContent('content'); ?>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-500 transition hover:text-bsi-green-700 dark:text-white/35 dark:hover:text-bsi-green-400">
                        <i class="bi bi-arrow-left"></i> <?php echo e(__('guest.backHome')); ?>

                    </a>
                </div>

            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const els = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-zoom');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('in-view');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });
                els.forEach((el) => { if (!el.classList.contains('in-view')) io.observe(el); });
            }
        });
    </script>

</body>
</html>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/layouts/guest.blade.php ENDPATH**/ ?>