@extends('layouts.app')

@section('title', __('slipGaji.adminTitle'))
@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports'), 'url' => route('branch-manager.reports.index')], ['label' => __('slipGaji.adminTitle')]]; @endphp

@section('content')
<x-page-header :title="__('slipGaji.adminTitle')" :subtitle="__('slipGaji.adminSubtitle')" icon="bi-cash-coin" color="green">
    <a href="{{ route('branch-manager.reports.pdf.slip-gaji', request()->query()) }}" target="_blank" class="btn-outline"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
</x-page-header>

<div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card :label="__('slipGaji.totalSlipGaji')" :value="$totalSlipGaji" icon="bi-cash-coin" color="green" :countup="true" />
    <x-stat-card :label="__('slipGaji.totalNasabahPengirim')" :value="$nasabahPengirim" icon="bi-people" color="blue" :countup="true" />
    <x-stat-card :label="__('slipGaji.totalBulanIni')" :value="$totalBulanIni" icon="bi-calendar-check" color="amber" :countup="true" />
    <x-stat-card :label="__('slipGaji.totalFoto')" :value="$totalFoto" icon="bi-file-earmark-image" color="neutral" :countup="true" />
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('branch-manager.reports.slip-gaji') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('slipGaji.cariPlaceholder') }}" class="form-input min-w-[180px] flex-1">
            <select name="jenis" class="form-select w-auto"><option value="">{{ __('common.allStatus') }}</option><option value="foto" @selected(request('jenis') === 'foto')>{{ __('slipGaji.foto') }}</option><option value="dokumen" @selected(request('jenis') === 'dokumen')>{{ __('slipGaji.dokumen') }}</option></select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input w-auto">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input w-auto">
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
            @if(request()->hasAny(['search', 'jenis', 'date_from', 'date_to']))<a href="{{ route('branch-manager.reports.slip-gaji') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>@endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th>{{ __('common.no') }}</th><th>{{ __('common.nasabah') }}</th><th>{{ __('slipGaji.periode') }}</th><th>{{ __('slipGaji.penghasilan') }}</th><th>{{ __('slipGaji.jenisBerkas') }}</th><th>{{ __('slipGaji.file') }}</th><th>{{ __('table.tanggal') }}</th></tr></thead>
            <tbody>
            @forelse($slipGaji as $idx => $slip)
                <tr>
                    <td class="font-medium text-text-primary">{{ ($slipGaji->currentPage() - 1) * $slipGaji->perPage() + $idx + 1 }}</td>
                    <td class="font-medium text-text-primary">{{ $slip->user?->name ?? '-' }}<span class="mt-0.5 block text-xs text-text-muted">{{ $slip->user?->no_rekening ?? '-' }}</span></td>
                    <td>{{ $slip->periodeLabel() }}</td>
                    <td>{{ $slip->penghasilan !== null ? formatRupiah($slip->penghasilan) : '-' }}</td>
                    <td><span class="badge {{ $slip->isFoto() ? 'badge-warning' : 'badge-primary' }}">{{ $slip->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen') }}</span></td>
                    <td>{{ $slip->berkas?->original_name ?? '-' }}</td>
                    <td>{{ $slip->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <x-table-empty :colspan="7" :message="__('slipGaji.adminEmpty')" :sub="__('slipGaji.adminEmptySub')" icon="bi-cash-coin" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $slipGaji->links() }}</div>
</div>
@endsection
