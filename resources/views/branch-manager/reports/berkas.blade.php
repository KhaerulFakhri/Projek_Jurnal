@extends('layouts.app')

@section('title', __('menu.berkasNasabah'))
@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports'), 'url' => route('branch-manager.reports.index')], ['label' => __('menu.berkasNasabah')]]; @endphp

@section('content')
<x-page-header :title="__('berkasNasabah.title')" :subtitle="__('berkasNasabah.manageDesc')" icon="bi-folder2-open" color="amber" :count="__('common.total') . ': ' . $groups->total()">
    <a href="{{ route('branch-manager.reports.pdf.berkas', request()->query()) }}" target="_blank" class="btn-outline btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
</x-page-header>

<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <x-stat-card :label="__('berkasNasabah.totalBerkas')" :value="$ringkasan['total']" icon="bi-folder2-open" color="green" :countup="true" />
    <x-stat-card :label="__('common.nasabah')" :value="$ringkasan['nasabah']" icon="bi-people" color="amber" :countup="true" />
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('branch-manager.reports.berkas') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('berkasNasabah.search') }}" class="form-input min-w-[180px] flex-1">
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
            @if(request('search'))
                <a href="{{ route('branch-manager.reports.berkas') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th>{{ __('common.no') }}</th><th>{{ __('common.nasabah') }}</th><th>{{ __('berkasNasabah.fileCount') }}</th><th>{{ __('berkasNasabah.lastUpload') }}</th></tr></thead>
            <tbody>
            @forelse($groups as $idx => $group)
                <tr>
                    <td class="font-medium text-text-primary">{{ ($groups->currentPage() - 1) * $groups->perPage() + $idx + 1 }}</td>
                    <td class="font-medium text-text-primary">{{ $group->user?->name ?? '-' }}<p class="text-xs text-text-muted">{{ $group->user?->no_rekening ?? '-' }}</p></td>
                    <td><span class="badge badge-secondary"><i class="bi bi-file-earmark"></i> {{ $group->total }}</span></td>
                    <td class="text-text-muted">{{ $group->last_uploaded ? \Illuminate\Support\Carbon::parse($group->last_uploaded)->format('d M Y H:i') : '-' }}</td>
                </tr>
            @empty
                <x-table-empty :colspan="4" :message="__('berkasNasabah.empty')" :sub="__('berkasNasabah.emptySub')" icon="bi-folder2-open" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $groups->links() }}</div>
</div>
@endsection
