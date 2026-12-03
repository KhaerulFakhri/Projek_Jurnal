@props([
    'title',
    'subtitle' => null,
    'icon' => 'bi-folder2-open',
    'color' => 'green',
    'count' => null,
])

@php
    $tiles = [
        'green'  => 'from-bsi-green-700 to-bsi-green-900',
        'amber'  => 'from-bsi-gold-400 to-bsi-gold-600',
        'warning' => 'from-bsi-gold-400 to-bsi-gold-600',
        'sky'    => 'from-sky-500 to-blue-700',
        'blue'   => 'from-blue-500 to-indigo-700',
        'red'    => 'from-red-500 to-rose-700',
        'neutral'=> 'from-neutral-500 to-neutral-700',
    ];
    $tone = $tiles[$color] ?? $tiles['green'];
@endphp

<div class="animate-fade-up mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-linear-to-br {{ $tone }} text-white shadow-md">
            <i class="bi {{ $icon }} text-lg" aria-hidden="true"></i>
        </span>
        <div>
            <h2 class="t-h2 text-text-primary">{{ $title }}</h2>
            @if($subtitle)
                <p class="mt-0.5 text-sm text-text-muted">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        @if($count)
            <p class="text-sm font-medium text-text-muted">{{ $count }}</p>
        @endif
        {{ $slot }}
    </div>
</div>