@props([
    'message' => 'Tidak ada data',
    'sub' => null,
    'icon' => 'bi-inbox',
    'action' => null,
])

<div class="empty-state m-3">
    <span class="empty-icon"><i class="bi {{ $icon }} text-3xl" aria-hidden="true"></i></span>
    <p class="font-medium text-text-primary">{{ $message }}</p>
    @if($sub)
        <p class="mt-1 text-sm text-text-muted">{{ $sub }}</p>
    @endif
    @if(!empty($action))
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
