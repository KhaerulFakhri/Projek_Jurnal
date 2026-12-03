@extends('layouts.app')

@section('title', __('reports.bastTitle'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('reports.title'), 'url' => route('branch-manager.reports.index')], ['label' => __('reports.bastTitle')]]; @endphp

@section('content')
<x-page-header :title="__('reports.bastTitle')" :subtitle="__('reports.bastDesc')" icon="bi-clipboard-check" color="amber">
    <a href="{{ route('branch-manager.reports.pdf.bast', request()->query()) }}" target="_blank" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdfBast') }}
    </a>
</x-page-header>

<form class="card mb-6 grid gap-3 p-4 md:grid-cols-4" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('bast.search') }}" class="form-input md:col-span-2" aria-label="{{ __('bast.search') }}">
    <div class="flex gap-2 md:col-span-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->has('search'))
            <a href="{{ route('branch-manager.reports.bast') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <x-stat-card :label="__('reports.totalBast')" :value="$bastSummary['total']" icon="bi-clipboard-check" color="amber" :countup="true" />
    <x-stat-card :label="__('bast.statusComplete')" :value="$bastSummary['complete']" icon="bi-check-circle" color="green" :countup="true" />
    <x-stat-card :label="__('bast.statusPartial')" :value="$bastSummary['partial']" icon="bi-hourglass-split" color="amber" :countup="true" />
    <x-stat-card :label="__('bast.statusEmpty')" :value="$bastSummary['empty']" icon="bi-x-circle" color="red" :countup="true" />
    <x-stat-card :label="__('reports.bastDocsAda')" :value="$bastSummary['dokumen_ada'] . ' / ' . $bastSummary['total_dokumen']" icon="bi-folder-check" color="sky" />
</div>

<div class="card overflow-hidden reveal">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-bg text-warning-text"><i class="bi bi-list-check" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary">{{ __('reports.bastTitle') }}</h3>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('bast.customerName') }}</th>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th>{{ __('bast.documentCount') }}</th>
                    <th>{{ __('reports.bastDocsAda') }}</th>
                    <th>{{ __('bast.progress') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.view') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($bastGroups as $group)
                @php
                    $total = (int) $group->total;
                    $complete = (int) ($group->complete ?? 0);
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;

                    if ($complete >= $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success', 'bar' => 'bg-success-text'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning', 'bar' => 'bg-warning-text'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger', 'bar' => 'bg-text-faint'];
                    }
                @endphp
                <tr>
                    <td data-label="{{ __('bast.customerName') }}"><a href="{{ route('branch-manager.bast.show', $group->first_id) }}" class="font-medium text-text-primary hover:underline">{{ $group->nama_nasabah ?? '-' }}</a></td>
                    <td data-label="{{ __('table.noFormulir') }}">{{ $noFormulirMap[$group->pengajuan_id] ?? '-' }}</td>
                    <td data-label="{{ __('bast.documentCount') }}">{{ $total }}</td>
                    <td data-label="{{ __('reports.bastDocsAda') }}">{{ $complete }}</td>
                    <td data-label="{{ __('bast.progress') }}" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full {{ $bastStatus['bar'] }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="badge {{ $bastStatus['class'] }} shrink-0">{{ $bastStatus['label'] }}</span>
                        </div>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('branch-manager.bast.show', $group->first_id) }}" class="btn-outline btn-sm"><i class="bi bi-eye"></i> {{ __('common.view') }}</a>
                            <a href="{{ route('branch-manager.reports.pdf.bast.item', $group->first_id) }}" target="_blank" class="btn-success btn-sm" title="{{ __('reports.printPdf') }}"><i class="bi bi-file-earmark-pdf"></i> {{ __('reports.generatePdf') }}</a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('bast.empty')" :sub="__('reports.emptySub')" icon="bi-clipboard-x" />
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection