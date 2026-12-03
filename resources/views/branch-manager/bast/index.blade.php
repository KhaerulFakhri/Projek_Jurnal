@extends('layouts.app')

@section('title', __('menu.kelolaBast'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('bast.title')]]; @endphp

@section('content')
<x-page-header :title="__('bast.title')" :subtitle="__('bast.manageDesc')" icon="bi-clipboard-check" color="amber"
               :count="__('bast.totalCount') . ': ' . $bastGroups->total()">
    <span class="badge badge-secondary"><i class="bi bi-eye"></i> {{ __('dashboard.readOnly') }}</span>
</x-page-header>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-4" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('bast.search') }}" class="form-input" aria-label="{{ __('bast.search') }}">
    <select name="bast_status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        <option value="complete" @selected(request('bast_status') === 'complete')>{{ __('bast.statusComplete') }}</option>
        <option value="partial" @selected(request('bast_status') === 'partial')>{{ __('bast.statusPartial') }}</option>
        <option value="empty" @selected(request('bast_status') === 'empty')>{{ __('bast.statusEmpty') }}</option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'bast_status']))
            <a href="{{ route('branch-manager.bast.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('common.no') }}</th>
                    <th>{{ __('bast.customerName') }}</th>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th class="text-center">{{ __('bast.progress') }}</th>
                    <th class="text-center">{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($bastGroups as $idx => $group)
                @php
                    $total = $group->total;
                    $complete = $group->complete ?? 0;
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;

                    if ($complete == $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success', 'color' => 'text-success-text', 'bar' => 'bg-success-text'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning', 'color' => 'text-warning-text', 'bar' => 'bg-warning-text'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger', 'color' => 'text-danger-text', 'bar' => 'bg-text-faint'];
                    }
                @endphp
                <tr>
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($bastGroups->currentPage() - 1) * $bastGroups->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('bast.customerName') }}" class="font-medium text-text-primary">{{ $group->nama_nasabah ?? '-' }}</td>
                    <td data-label="{{ __('table.noFormulir') }}">
                        @if($group->pengajuan_id && isset($noFormulir[$group->pengajuan_id]))
                            <a href="{{ route('branch-manager.pengajuan.show', $group->pengajuan_id) }}" class="font-semibold text-text-primary hover:underline">{{ $noFormulir[$group->pengajuan_id] }}</a>
                        @else
                            <span class="text-text-faint">-</span>
                        @endif
                    </td>
                    <td data-label="{{ __('bast.progress') }}" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full {{ $bastStatus['bar'] }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums {{ $bastStatus['color'] }}">{{ $complete }}/{{ $total }}</span>
                        </div>
                    </td>
                    <td data-label="{{ __('table.status') }}" class="text-left md:text-center"><span class="badge {{ $bastStatus['class'] }}">{{ $bastStatus['label'] }}</span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            @if($group->first_id)
                                <a href="{{ route('branch-manager.bast.show', $group->first_id) }}" class="btn-outline btn-sm"><i class="bi bi-eye"></i> {{ __('common.view') }}</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('bast.empty')" :sub="strip_tags(__('bast.emptyHint'))" icon="bi-clipboard-x" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $bastGroups->links() }}</div>
</div>
@endsection