@extends('layouts.app')

@section('title', __('permintaan.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('permintaan.title')],
    ];
    $ringkasanItem = [
        ['key' => 'menunggu', 'label' => __('permintaan.statusMenunggu'), 'class' => 'badge-warning', 'icon' => 'bi-hourglass-split'],
        ['key' => 'data_dikirim', 'label' => __('permintaan.statusDataDikirim'), 'class' => 'badge-primary', 'icon' => 'bi-reply'],
        ['key' => 'selesai', 'label' => __('permintaan.statusSelesai'), 'class' => 'badge-success', 'icon' => 'bi-check-circle'],
    ];
@endphp

@section('content')
<x-page-header :title="__('permintaan.title')" :subtitle="__('permintaan.subtitle')" icon="bi-inbox" color="amber"
               :count="$permintaans->total() . ' ' . __('permintaan.count')" />

{{-- Ringkasan status --}}
<div class="mb-5 grid gap-3 sm:grid-cols-3">
    @foreach($ringkasanItem as $item)
        <div class="card flex items-center gap-4 p-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface-weak ring-1 ring-border-subtle">
                <i class="bi {{ $item['icon'] }} text-lg text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
            </span>
            <div class="min-w-0">
                <p class="text-lg font-extrabold tabular-nums text-text-primary">{{ $ringkasan[$item['key']] }}</p>
                <p class="text-xs text-text-muted">{{ $item['label'] }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- Filter --}}
<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('permintaan.search') }}" class="form-input" aria-label="{{ __('permintaan.search') }}">
    <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        @foreach(\App\Enums\StatusPermintaanFormulir::options() as $value => $opt)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $opt['label'] }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.permintaan.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('permintaan.noPermintaan') }}</th>
                    <th>{{ __('permintaan.nasabah') }}</th>
                    <th>{{ __('permintaan.keperluan') }}</th>
                    <th>{{ __('permintaan.diajukan') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($permintaans as $p)
                @php $st = $p->statusEnum(); @endphp
                <tr>
                    <td data-label="{{ __('permintaan.noPermintaan') }}">
                        <span class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300">{{ $p->no_permintaan }}</span>
                    </td>
                    <td data-label="{{ __('permintaan.nasabah') }}">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-text-primary">{{ $p->user?->name ?? '-' }}</p>
                            <p class="truncate text-xs text-text-muted tabular-nums">{{ $p->user?->nik ?: $p->user?->no_rekening }}</p>
                        </div>
                    </td>
                    <td data-label="{{ __('permintaan.keperluan') }}">
                        <p class="max-w-[18rem] truncate">{{ $p->keperluan }}</p>
                    </td>
                    <td data-label="{{ __('permintaan.diajukan') }}" class="tabular-nums">{{ $p->created_at?->format('d M Y H:i') ?? '-' }}</td>
                    <td data-label="{{ __('table.status') }}">
                        <span class="badge {{ $st?->badgeClass() ?? 'badge-secondary' }}">
                            <i class="bi {{ $st?->icon() ?? 'bi-circle' }} mr-1" aria-hidden="true"></i>{{ $st?->label() ?? '-' }}
                        </span>
                    </td>
                    <td class="actions">
                        <a href="{{ route('admin.permintaan.show', $p) }}" class="btn-outline btn-sm" title="{{ __('common.view') }}"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('admin.permintaan.destroy', $p) }}" class="inline"
                              onsubmit="return confirm('{{ __('permintaan.confirmDeleteAdmin') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm" title="{{ __('common.delete') }}" aria-label="{{ __('common.delete') }}">
                                <i class="bi bi-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('permintaan.empty')" :sub="__('permintaan.emptySubAdmin')" icon="bi-inbox" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $permintaans->links() }}</div>
</div>
@endsection