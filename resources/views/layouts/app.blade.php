<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <title>@yield('title', __('common.ptbsi')) - BSI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Theme bootstrap — avoid FOUC, sets <html class="dark"> before paint --}}
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('bsi-theme');
                if (!theme) theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                if (theme === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-surface-sunken font-sans text-text-primary antialiased">
    <div class="app-shell" x-data="appShell()" @keydown.escape.window.prevent="closePalette()">

        @include('layouts.partials.sidebar')

        {{-- Backdrop drawer: menutup sidebar saat diklik di HP/tablet --}}
        <div x-show="! isDesktop && sidebarOpen"
             x-cloak
             x-transition.opacity.duration.200ms
             @click="closeSidebar()"
             class="fixed inset-0 z-30 bg-black/50 backdrop-blur-[2px] lg:hidden"
             aria-hidden="true"></div>

        <div class="app-shell-wrapper transition-all duration-300 ease-in-out"
             :class="sidebarCollapsed ? 'sidebar-collapsed' : ''">

            @include('layouts.partials.navbar')

            <main class="main-content" id="main">
                <div class="container">
                    @include('layouts.partials.alerts')
                    @hasSection('page-title')
                        <h1 class="page-title">@yield('page-title')</h1>
                    @endif
                    @yield('content')
                </div>
            </main>

            @include('components.app-footer')
        </div>

        <x-theme-toggle />

        {{-- Command palette — quick navigation (⌘K / Ctrl+K) --}}
        <div x-show="paletteOpen" x-cloak
             x-transition.opacity.duration.150ms
             class="fixed inset-0 z-50 flex items-start justify-center px-4 pt-[12vh]"
             aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="closePalette()"></div>
            <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-modal">
                <div class="flex items-center gap-3 border-b border-border-subtle px-4">
                    <i class="bi bi-search text-sm text-text-muted" aria-hidden="true"></i>
                    <input x-ref="paletteInput" type="text" x-model="paletteQuery"
                           placeholder="{{ __('common.search') }}"
                           class="h-12 w-full bg-transparent text-sm text-text-primary placeholder:text-text-faint focus:outline-none"
                           @keydown.arrow-down.prevent="paletteMove(1)"
                           @keydown.arrow-up.prevent="paletteMove(-1)"
                           @keydown.enter.prevent="paletteGo()"
                           @keydown.escape.prevent="closePalette()">
                    <kbd class="rounded-md border border-border-subtle bg-surface-weak px-1.5 py-0.5 font-mono text-[10px] text-text-faint">ESC</kbd>
                </div>
                <ul class="max-h-72 overflow-y-auto p-2">
                    <template x-for="(item, i) in filteredPaletteItems" :key="item.href">
                        <li>
                            <a :href="item.href"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition"
                               :class="paletteActive === i ? 'bg-surface-strong text-text-primary' : 'text-text-secondary hover:bg-surface-weak'"
                               @mouseenter="paletteActive = i"
                               @click="closePalette()">
                                <i class="bi bi-arrow-right-short text-base text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                                <span x-text="item.label" class="min-w-0 truncate"></span>
                            </a>
                        </li>
                    </template>
                    <li x-show="!filteredPaletteItems.length" x-cloak class="px-3 py-6 text-center text-sm text-text-muted">
                        {{ __('common.noResults') }}
                    </li>
                </ul>
            </div>
        </div>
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

    @stack('scripts')
</body>
</html>