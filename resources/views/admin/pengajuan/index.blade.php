@extends('layouts.app')

@section('title', __('pengajuan.title'))


@push('styles')
<style>
    tr.saved-flash { background: rgba(5, 150, 105, 0.08); box-shadow: inset 3px 0 0 0 var(--color-bsi-green-600); animation: saved-pulse 2.4s ease-in-out; }
    @keyframes saved-pulse { 0% { background: rgba(5, 150, 105, 0.22); } 100% { background: rgba(5, 150, 105, 0.08); } }
    .badge-baru { display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.65rem; font-weight: 700; color: var(--color-bsi-green-600); }
</style>
@endpush

@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('menu.dataFormulir')]]; @endphp

@php
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
@endphp

@section('content')
@php $savedId = session('saved_id'); @endphp
@if($savedId)
    <div class="mb-4 rounded-xl border border-success-border bg-success-bg px-4 py-3 text-sm font-medium text-success-text">
        <i class="bi bi-check-circle-fill me-1"></i> {{ __('pengajuan.savedHere') }}
    </div>
@endif
<x-page-header :title="__('menu.dataFormulir')" :subtitle="__('pengajuan.subtitle')" icon="bi-file-earmark-check" color="green"
               :count="$pengajuans->total() . ' ' . __('pengajuan.formCount')">
    <a href="{{ route('admin.pengajuan.pdf.daftar', request()->query()) }}" class="btn-outline btn-sm">
        <i class="bi bi-printer" aria-hidden="true"></i> {{ __('report.pdfDaftarFormulir') }}
    </a>
    <a href="{{ route('admin.pengajuan.create') }}" class="btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('pengajuan.createNew') }}</a>
</x-page-header>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-5" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('pengajuan.searchPlaceholder') }}" class="form-input" aria-label="{{ __('pengajuan.searchPlaceholder') }}">
    <select name="status" class="form-select" aria-label="{{ __('pengajuan.allStatus') }}">
        <option value="">{{ __('pengajuan.allStatus') }}</option>
        @foreach($statusList as $key => $item)
            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $item['label'] }}</option>
        @endforeach
    </select>
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input" aria-label="{{ __('pengajuan.dateFrom') }}">
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input" aria-label="{{ __('pengajuan.dateTo') }}">
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('pengajuan.filter') }}</button>
        @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
            <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline" aria-label="{{ __('pengajuan.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th>{{ __('table.nasabah') }}</th>
                    <th>{{ __('table.tanggal') }}</th>
                    <th>{{ __('table.nilai') }}</th>
                    <th>{{ __('pengajuan.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($pengajuans as $p)
                <tr @if($savedId === $p->id) class="saved-flash" @endif>
                    <td data-label="{{ __('table.noFormulir') }}" class="font-semibold text-text-primary">{{ $p->no_pengajuan }}
                        @if($savedId === $p->id)<span class="badge-baru"><i class="bi bi-check-circle-fill"></i> {{ __('pengajuan.justSaved') }}</span>@endif
                    </td>
                    <td data-label="{{ __('table.nasabah') }}" class="text-text-primary">
                        {{ $p->user?->name ?: ($p->nama_pemohon ?: '-') }}
                    </td>
                    <td data-label="{{ __('table.tanggal') }}">{{ $p->submitted_at?->format('d M Y') ?? $p->created_at?->format('d M Y') ?? '-' }}</td>
                    <td data-label="{{ __('table.nilai') }}" class="font-medium tabular-nums text-text-primary">Rp {{ number_format((float) ($p->nilai_pembiayaan ?? 0), 0, ',', '.') }}</td>
                    <td data-label="{{ __('pengajuan.status') }}">
                        <form method="POST" action="{{ route('admin.pengajuan.status', $p) }}">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select text-xs" onchange="this.form.submit()" title="{{ __('pengajuan.changeStatus') }}" aria-label="{{ __('pengajuan.changeStatus') }}">
                                @foreach($statusList as $key => $item)
                                    <option value="{{ $key }}" @selected($p->status === $key)>{{ $item['label'] }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.pengajuan.show', $p) }}" class="btn-outline btn-sm" title="{{ __('pengajuan.view') }}"><i class="bi bi-eye"></i> {{ __('pengajuan.view') }}</a>
                            <a href="{{ route('admin.pengajuan.pdf', $p) }}" class="btn-outline btn-sm" title="{{ __('report.pdfFormulir') }}" aria-label="{{ __('report.pdfFormulir') }}">
                                <i class="bi bi-printer" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('admin.pengajuan.edit', $p) }}" class="btn-outline btn-sm" title="{{ __('pengajuan.edit') }}"><i class="bi bi-pencil"></i> {{ __('pengajuan.edit') }}</a>
                            <form method="POST" action="{{ route('admin.pengajuan.destroy', $p) }}" onsubmit="return confirm('{{ __('pengajuan.confirmDelete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm" title="{{ __('pengajuan.delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('pengajuan.noData')" :sub="__('pengajuan.noDataSub')" icon="bi-inbox" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
</div>
@endsection