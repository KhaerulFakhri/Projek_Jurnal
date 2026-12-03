@extends('layouts.app')

@section('title', __('menu.kekuranganAdmin'))


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin')],
    ];

    $statusFilter = [
        '' => __('common.allStatus'),
        'menunggu' => ['label' => __('kekurangan.statusMenunggu'), 'class' => 'badge-danger'],
        'menunggu_verifikasi' => ['label' => __('kekurangan.statusMenungguVerifikasi'), 'class' => 'badge-warning'],
        'diterima' => ['label' => __('kekurangan.statusDiterima'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('kekurangan.statusDitolak'), 'class' => 'badge-secondary'],
    ];
@endphp

@section('content')
<x-page-header :title="__('kekurangan.title')" :subtitle="__('kekurangan.manageDesc')" icon="bi-folder2-open"
               color="amber" :count="__('common.total') . ': ' . $kekurangans->total()">
    <a href="{{ route('admin.kekurangan.create') }}" class="btn-warning btn-sm">
        <i class="bi bi-plus-circle"></i> {{ __('kekurangan.add') }}
    </a>
</x-page-header>

{{-- Ringkasan --}}
<div class="grid gap-4 sm:grid-cols-3">
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-danger-bg text-danger-text"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary">{{ $ringkasan['menunggu'] }}</p>
                <p class="text-xs font-medium text-text-muted">{{ __('kekurangan.statusMenunggu') }}</p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-warning-bg text-warning-text"><i class="bi bi-cloud-arrow-up"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary">{{ $ringkasan['menunggu_verifikasi'] }}</p>
                <p class="text-xs font-medium text-text-muted">{{ __('kekurangan.statusMenungguVerifikasi') }}</p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-bg text-success-text"><i class="bi bi-check-circle"></i></span>
            <div>
                <p class="text-2xl font-extrabold tabular-nums text-text-primary">{{ $ringkasan['diterima'] }}</p>
                <p class="text-xs font-medium text-text-muted">{{ __('kekurangan.statusDiterima') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('admin.kekurangan.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative min-w-[180px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('kekurangan.search') }}"
                       class="form-input w-full pl-9" aria-label="{{ __('kekurangan.search') }}">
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
                <a href="{{ route('admin.kekurangan.index') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('common.no') }}</th>
                    <th>{{ __('common.nasabah') }}</th>
                    <th>{{ __('kekurangan.document') }}</th>
                    <th>{{ __('kekurangan.category') }}</th>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th>{{ __('kekurangan.tenggat') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('common.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($kekurangans as $idx => $k)
                <tr class="{{ $k->status->value === 'menunggu' ? 'bg-danger-bg/30' : '' }}">
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($kekurangans->currentPage() - 1) * $kekurangans->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('common.nasabah') }}" class="font-medium text-text-primary">
                        {{ $k->user?->name ?? '-' }}
                        @if($k->user?->no_rekening)
                            <p class="text-xs text-text-muted">{{ $k->user->no_rekening }}</p>
                        @endif
                    </td>
                    <td data-label="{{ __('kekurangan.document') }}">
                        <span class="badge {{ $k->kategori->badgeClass() }}"><i class="bi {{ $k->kategori->icon() }}"></i> {{ $k->nama_berkas }}</span>
                    </td>
                    <td data-label="{{ __('kekurangan.category') }}">{{ $k->kategoriLabel() }}</td>
                    <td data-label="{{ __('table.noFormulir') }}">
                        @if($k->formulir?->no_pengajuan)
                            <a href="{{ route('admin.pengajuan.show', $k->formulir_id) }}" class="font-semibold text-text-primary hover:underline">{{ $k->formulir->no_pengajuan }}</a>
                        @else
                            <span class="text-text-faint">-</span>
                        @endif
                    </td>
                    <td data-label="{{ __('kekurangan.tenggat') }}">
                        @if($k->tenggat)
                            <span class="{{ $k->sudahLewatTenggat() ? 'text-danger-text font-semibold' : '' }}">{{ $k->tenggat->format('d/m/Y') }}</span>
                        @else
                            <span class="text-text-faint">{{ __('kekurangan.tenggatNone') }}</span>
                        @endif
                    </td>
                    <td data-label="{{ __('table.status') }}"><span class="badge {{ $k->statusBadgeClass() }}">{{ $k->statusLabel() }}</span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.kekurangan.show', $k) }}" class="btn-outline btn-sm">
                                <i class="bi bi-eye"></i> {{ __('common.view') }}
                            </a>
                            <form method="POST" action="{{ route('admin.kekurangan.destroy', $k) }}" onsubmit="return confirm('{{ __('kekurangan.deleteConfirm') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-ghost btn-sm text-danger-text" title="{{ __('common.delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="8" :message="__('kekurangan.empty')" :sub="__('kekurangan.emptySub')" icon="bi-folder2-open" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $kekurangans->links() }}</div>
</div>
@endsection