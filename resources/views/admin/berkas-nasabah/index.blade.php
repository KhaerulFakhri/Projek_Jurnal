@extends('layouts.app')

@section('title', __('menu.berkasNasabah'))


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.berkasNasabah')],
    ];
@endphp

@section('content')
<x-page-header :title="__('berkasNasabah.title')" :subtitle="__('berkasNasabah.manageDesc')" icon="bi-folder2-open"
               color="amber" :count="__('common.total') . ': ' . $grup->total()">
    <a href="{{ route('admin.berkas-nasabah.pdf', request()->query()) }}" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
</x-page-header>

{{-- Ringkasan --}}
<div class="grid gap-4 sm:grid-cols-2">
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-bg text-success-text"><i class="bi bi-folder2-open"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary">{{ $ringkasan['total'] }}</p>
                <p class="text-xs font-medium text-text-muted">{{ __('berkasNasabah.totalBerkas') }}</p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-warning-bg text-warning-text"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary">{{ $ringkasan['menunggu'] }}</p>
                <p class="text-xs font-medium text-text-muted">{{ __('berkasNasabah.menungguVerifikasi') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('admin.berkas-nasabah.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('berkasNasabah.search') }}"
                       class="form-input w-full pl-9" aria-label="{{ __('berkasNasabah.search') }}">
            </div>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
            @if(request('search'))
                <a href="{{ route('admin.berkas-nasabah.index') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('common.no') }}</th>
                    <th>{{ __('common.nasabah') }}</th>
                    <th>{{ __('berkasNasabah.fileCount') }}</th>
                    <th>{{ __('berkasNasabah.lastUpload') }}</th>
                    <th><span class="sr-only">{{ __('common.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($grup as $idx => $g)
                <tr>
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($grup->currentPage() - 1) * $grup->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('common.nasabah') }}" class="font-medium text-text-primary">
                        {{ $g->user?->name ?? '-' }}
                        @if($g->user?->no_rekening)
                            <p class="text-xs text-text-muted">{{ $g->user->no_rekening }}</p>
                        @endif
                    </td>
                    <td data-label="{{ __('berkasNasabah.fileCount') }}">
                        <span class="badge badge-secondary"><i class="bi bi-file-earmark"></i> {{ $g->total }}</span>
                    </td>
                    <td data-label="{{ __('berkasNasabah.lastUpload') }}" class="text-text-muted">
                        {{ $g->last_uploaded ? \Illuminate\Support\Carbon::parse($g->last_uploaded)->format('d M Y H:i') : '-' }}
                    </td>
                    <td class="actions">
                        <a href="{{ route('admin.berkas-nasabah.show', $g->user_id) }}" class="btn-primary btn-sm">
                            <i class="bi bi-folder2-open"></i> {{ __('common.view') }}
                        </a>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="5" :message="__('berkasNasabah.empty')" :sub="__('berkasNasabah.emptySub')" icon="bi-folder2-open" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $grup->links() }}</div>
</div>
@endsection