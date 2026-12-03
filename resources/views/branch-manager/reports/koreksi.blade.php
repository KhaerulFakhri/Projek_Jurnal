@extends('layouts.app')

@section('title', __('menu.koreksi'))

@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports'), 'url' => route('branch-manager.reports.index')], ['label' => __('menu.koreksi')]]; @endphp

@section('content')
<x-page-header :title="__('koreksi.title')" :subtitle="__('admin.koreksiDesc')" icon="bi-megaphone" color="red" :count="$totalBaru . ' ' . __('koreksi.statusBaru')">
    <a href="{{ route('branch-manager.reports.pdf.koreksi', request()->query()) }}" target="_blank" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
</x-page-header>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('branch-manager.reports.koreksi') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.searchKoreksi') }}" class="form-input min-w-[180px] flex-1">
            <select name="status" class="form-select w-auto">
                <option value="">{{ __('admin.allStatus') }}</option>
                @foreach(['baru', 'diproses', 'selesai', 'ditolak'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ match($status) { 'baru' => __('koreksi.statusBaru'), 'diproses' => __('koreksi.statusDiproses'), 'selesai' => __('koreksi.statusSelesai'), 'ditolak' => __('koreksi.statusDitolak') } }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('branch-manager.reports.koreksi') }}" class="btn-outline btn-sm"><i class="bi bi-x-lg"></i> {{ __('common.reset') }}</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th>{{ __('common.no') }}</th><th>{{ __('koreksi.source') }}</th><th>{{ __('koreksi.berkas') }}</th><th>{{ __('common.nasabah') }}</th><th>{{ __('table.tanggal') }}</th><th>{{ __('koreksi.catatan') }}</th><th>{{ __('table.status') }}</th></tr></thead>
            <tbody>
            @forelse($laporans as $idx => $laporan)
                <tr>
                    <td class="font-medium text-text-primary">{{ ($laporans->currentPage() - 1) * $laporans->perPage() + $idx + 1 }}</td>
                    <td><span class="badge {{ $laporan->sumber === 'bast' ? 'badge-warning' : 'badge-info' }}">{{ $laporan->sumberLabel() }}</span></td>
                    <td class="font-medium text-text-primary">{{ $laporan->target() ?? '-' }}</td>
                    <td>{{ $laporan->user?->name ?? '-' }}</td>
                    <td>{{ $laporan->created_at->format('d M Y') }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($laporan->catatan, 70) }}</td>
                    <td><span class="badge {{ $laporan->statusBadgeClass() }}">{{ $laporan->statusLabel() }}</span></td>
                </tr>
            @empty
                <x-table-empty :colspan="7" :message="__('admin.koreksiEmpty')" :sub="__('admin.koreksiEmptySub')" icon="bi-bell" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $laporans->links() }}</div>
</div>
@endsection
