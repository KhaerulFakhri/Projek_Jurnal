@extends('layouts.app')

@section('title', __('menu.koreksi'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('menu.koreksi')]]; @endphp

@php
    $statusFilter = [
        '' => __('admin.allStatus'),
        'baru' => ['label' => __('koreksi.statusBaru'), 'class' => 'badge-danger'],
        'diproses' => ['label' => __('koreksi.statusDiproses'), 'class' => 'badge-primary'],
        'selesai' => ['label' => __('koreksi.statusSelesai'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('koreksi.statusDitolak'), 'class' => 'badge-secondary'],
    ];
@endphp

@section('content')
<x-page-header :title="__('koreksi.title')" :subtitle="__('admin.koreksiDesc')" icon="bi-megaphone" color="red"
               :count="$totalBaru . ' ' . __('koreksi.statusBaru')">
    <span class="inline-flex items-center gap-1.5 rounded-full border border-danger-border bg-danger-bg px-3 py-1 text-xs font-semibold text-danger-text">
        <i class="bi bi-bell"></i> {{ $totalBaru }} {{ __('koreksi.statusBaru') }}
    </span>
    <a href="{{ route('admin.laporan-koreksi.pdf', request()->query()) }}" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
</x-page-header>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('admin.laporan-koreksi.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.searchKoreksi') }}"
                       class="form-input w-full pl-9" aria-label="{{ __('admin.searchKoreksi') }}">
            </div>
            <select name="status" class="form-select w-auto" aria-label="{{ __('table.status') }}">
                @foreach($statusFilter as $val => $opt)
                    @if($val === '')
                        <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>{{ $opt }}</option>
                    @else
                        <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endif
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.laporan-koreksi.index') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('common.no') }}</th>
                    <th>{{ __('koreksi.source') }}</th>
                    <th>{{ __('koreksi.berkas') }}</th>
                    <th>{{ __('common.nasabah') }}</th>
                    <th>{{ __('table.tanggal') }}</th>
                    <th>{{ __('koreksi.catatan') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('common.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($laporans as $idx => $l)
                <tr class="{{ $l->status === 'baru' ? 'bg-danger-bg/30' : '' }}">
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($laporans->currentPage() - 1) * $laporans->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('koreksi.source') }}">
                        <span class="badge {{ $l->sumber === 'bast' ? 'badge-warning' : 'badge-info' }}">{{ $l->sumberLabel() }}</span>
                    </td>
                    <td data-label="{{ __('koreksi.berkas') }}" class="font-medium text-text-primary">{{ $l->target() ?? '-' }}</td>
                    <td data-label="{{ __('common.nasabah') }}">{{ $l->user?->name ?? '-' }}</td>
                    <td data-label="{{ __('table.tanggal') }}">{{ $l->created_at->format('d M Y') }}</td>
                    <td data-label="{{ __('koreksi.catatan') }}">{{ \Illuminate\Support\Str::limit($l->catatan, 70) }}</td>
                    <td data-label="{{ __('table.status') }}"><span class="badge {{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td>
                    <td class="actions">
                        <a href="{{ route('admin.laporan-koreksi.show', $l) }}" class="btn-outline btn-sm">
                            <i class="bi bi-eye"></i> {{ __('common.view') }}
                        </a>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="8" :message="__('admin.koreksiEmpty')" :sub="__('admin.koreksiEmptySub')" icon="bi-bell" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $laporans->links() }}</div>
</div>
@endsection