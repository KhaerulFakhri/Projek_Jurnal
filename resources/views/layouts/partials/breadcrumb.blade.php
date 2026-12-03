@if(isset($breadcrumbs) && count($breadcrumbs))
<nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-sm">
    <ol class="flex min-w-0 items-center gap-1.5">
        @foreach($breadcrumbs as $i => $crumb)
            <li class="flex min-w-0 items-center gap-1.5">
                @if($i > 0)
                    <i class="bi bi-chevron-right shrink-0 text-[10px] text-text-faint" aria-hidden="true"></i>
                @endif
                @if(isset($crumb['url']) && !$loop->last)
                    <a href="{{ $crumb['url'] }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-1.5 py-0.5 font-medium text-text-muted transition hover:bg-surface-strong hover:text-bsi-green-700 dark:hover:text-bsi-green-300">
                        @if($i === 0)<i class="bi bi-house-door text-xs" aria-hidden="true"></i>@endif
                        <span class="truncate">{{ $crumb['label'] }}</span>
                    </a>
                @else
                    <span aria-current="page" class="inline-flex min-w-0 items-center gap-1.5 rounded-lg px-1.5 py-0.5 font-semibold text-text-primary">
                        @if($i === 0)<i class="bi bi-house-door shrink-0 text-xs text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>@endif
                        <span class="truncate">{{ $crumb['label'] }}</span>
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@else
    <h1 class="truncate text-base font-bold tracking-tight text-text-primary">@yield('page-title', __('navbar.pageDashboard'))</h1>
@endif