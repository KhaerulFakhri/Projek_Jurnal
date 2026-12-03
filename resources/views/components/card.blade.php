@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'green',
    'action' => null,
    'footer' => null,
    'flush' => false,
])

@php
    $tones = [
        'green' => 'bg-success-bg text-success-text border-success-border',
        'blue' => 'bg-info-bg text-info-text border-info-border',
        'amber' => 'bg-warning-bg text-warning-text border-warning-border',
        'red' => 'bg-danger-bg text-danger-text border-danger-border',
        'neutral' => 'bg-neutral-bg text-neutral-text border-neutral-border',
    ];
    $tile = $tones[$tone] ?? $tones['green'];
@endphp

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if($icon || $title || $subtitle || !empty($action))
        <div class="card-header px-6 pt-5">
            <div class="flex min-w-0 items-center gap-3">
                @if($icon)
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $tile }}"><i class="bi {{ $icon }} text-lg"></i></span>
                @endif
                <div class="min-w-0">
                    @if($title)
                        <h3 class="t-h3 truncate">{{ $title }}</h3>
                    @endif
                    @if($subtitle)
                        <p class="truncate text-[13px] text-text-muted">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @if(!empty($action))
                <div class="flex shrink-0 items-center gap-2">{{ $action }}</div>
            @endif
        </div>
    @endif

    <div @class(['px-6 py-5' => !$flush, 'p-0' => $flush])>{{ $slot }}</div>

    @if(!empty($footer))
        <div class="rounded-b-2xl border-t border-border-subtle bg-surface-weak px-6 py-3.5">{{ $footer }}</div>
    @endif
</div>