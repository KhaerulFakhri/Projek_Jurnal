@extends('layouts.app')

@section('title', __('menu.reports'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports')]]; @endphp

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
<x-page-header :title="__('reports.title')" :subtitle="__('reports.desc')" icon="bi-bar-chart" color="green">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('branch-manager.reports.pdf.formulir', request()->only(['search', 'status', 'date_from', 'date_to'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdfFormulir') }}
        </a>
        <a href="{{ route('branch-manager.reports.pdf.report-pengajuan', request()->only(['search', 'status', 'date_from', 'date_to', 'kategori'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('report.exportPdf') }}
        </a>
        <a href="{{ route('branch-manager.reports.pdf.bast', request()->only(['search', 'date_from', 'date_to'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdfBast') }}
        </a>
        <a href="{{ route('branch-manager.reports.pdf.koreksi', request()->only(['search', 'date_from', 'date_to'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdf') }} {{ __('koreksi.title') }}
        </a>
        <a href="{{ route('branch-manager.reports.pdf.berkas', request()->only(['search'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdf') }} {{ __('berkasNasabah.title') }}
        </a>
        <a href="{{ route('branch-manager.reports.pdf.slip-gaji', request()->only(['search', 'date_from', 'date_to'])) }}" target="_blank" class="btn-outline btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> {{ __('reports.printPdf') }} {{ __('slipGaji.title') }}
        </a>
    </div>
</x-page-header>

<form class="card mb-6 grid gap-3 p-4 md:grid-cols-7" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('reports.search') }}" class="form-input md:col-span-2" aria-label="{{ __('reports.search') }}">
    <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        @foreach($statusList as $key => $item)
            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $item['label'] }}</option>
        @endforeach
    </select>
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input" aria-label="{{ __('reports.dateFrom') }}">
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input" aria-label="{{ __('pengajuan.dateTo') }}">
    <div class="flex gap-2 md:col-span-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
            <a href="{{ route('branch-manager.reports.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <x-stat-card :label="__('reports.totalFormulir')" :value="$summary['total']" icon="bi-files" color="blue" :countup="true" />
    <x-stat-card :label="__('status.disetujui')" :value="$summary['disetujui']" icon="bi-check-circle" color="green" :countup="true" />
    <x-stat-card :label="__('status.ditolak')" :value="$summary['ditolak']" icon="bi-x-circle" color="red" :countup="true" />
    <x-stat-card :label="__('status.diproses')" :value="$summary['diproses']" icon="bi-hourglass-split" color="amber" :countup="true" />
    <x-stat-card :label="__('dashboard.totalNilai')" :value="'Rp ' . number_format((float) $summary['total_nilai'], 0, ',', '.')" icon="bi-cash-stack" color="sky" />
</div>

<div class="card overflow-hidden reveal">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-list-check" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary">{{ __('reports.formulirTitle') }}</h3>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th>{{ __('bast.customerName') }}</th>
                    <th>{{ __('reports.purpose') }}</th>
                    <th>{{ __('table.nilai') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.view') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($pengajuans as $item)
                <tr>
                    <td data-label="{{ __('table.noFormulir') }}" class="font-medium text-text-primary">{{ $item->no_pengajuan }}</td>
                    <td data-label="{{ __('bast.customerName') }}">{{ $item->nama_pemohon ?? '-' }}</td>
                    <td data-label="{{ __('reports.purpose') }}">{{ $item->tujuan_pembiayaan ?? '-' }}</td>
                    <td data-label="{{ __('table.nilai') }}" class="font-medium tabular-nums text-text-primary">Rp {{ number_format((float) ($item->nilai_pembiayaan ?? 0), 0, ',', '.') }}</td>
                    <td data-label="{{ __('table.status') }}">
                        @php $status = $statusList[$item->status] ?? ['label' => $item->statusLabel(), 'class' => 'badge-secondary']; @endphp
                        <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('branch-manager.pengajuan.show', $item) }}" class="btn-outline btn-sm"><i class="bi bi-eye"></i> {{ __('common.view') }}</a>
                            <a href="{{ route('branch-manager.reports.pdf.formulir.item', $item) }}" target="_blank" class="btn-success btn-sm" title="{{ __('reports.printPdf') }}"><i class="bi bi-file-earmark-pdf"></i> {{ __('reports.generatePdf') }}</a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('reports.empty')" :sub="__('reports.emptySub')" icon="bi-clipboard-x" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
</div>
@endsection