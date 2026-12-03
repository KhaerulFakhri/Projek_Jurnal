@extends('layouts.app')

@section('title', __('menu.dashboard'))


@php $breadcrumbs = [['label' => __('menu.dashboard')]]; @endphp

@php
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info', 'bar' => 'bg-info-text'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning', 'bar' => 'bg-warning-text'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning', 'bar' => 'bg-warning-text'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary', 'bar' => 'bg-info-text'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success', 'bar' => 'bg-success-text'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger', 'bar' => 'bg-danger-text'],
    ];
    $statusTotal = max(1, (int) array_sum($statusCounts ?? []));
@endphp

@section('content')
<x-page-header :title="__('dashboard.welcome')" :subtitle="__('dashboard.bmDesc')" icon="bi-speedometer2" color="green" :count="$totalPengajuan . ' ' . __('pengajuan.formCount')">
    <span class="badge badge-info"><i class="bi bi-eye"></i> {{ __('dashboard.readOnly') }}</span>
    <a href="{{ route('branch-manager.pengajuan.index') }}" class="btn-outline btn-sm"><i class="bi bi-file-earmark-text"></i> {{ __('dashboard.lihatData') }}</a>
    <a href="{{ route('branch-manager.reports.index') }}" class="btn-primary btn-sm"><i class="bi bi-bar-chart"></i> {{ __('dashboard.lihatLaporan') }}</a>
</x-page-header>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card :label="__('dashboard.totalFormulir')" :value="$totalPengajuan" icon="bi-file-earmark-text" color="blue" :countup="true" />
    <x-stat-card :label="__('dashboard.totalNasabah')" :value="$totalPemohon" icon="bi-people" color="green" :countup="true" />
    <x-stat-card :label="__('dashboard.totalNilai')" :value="'Rp ' . number_format((float) $totalNilai, 0, ',', '.')" icon="bi-cash-stack" color="amber" />
    <x-stat-card :label="__('dashboard.totalBast')" :value="$totalBast" icon="bi-clipboard-check" color="sky" :countup="true" />
</div>

@include('partials.grafik')

@if(!empty($statusCounts))
<div class="card reveal mt-6 p-6">
    <div class="mb-5 flex items-center gap-2.5">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-pie-chart" aria-hidden="true"></i></span>
        <h3 class="font-bold text-text-primary">{{ __('dashboard.ringkasanStatus') }}</h3>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @foreach($statusList as $key => $tile)
            @php $count = $statusCounts[$key] ?? 0; @endphp
            <div class="rounded-xl border border-border-subtle bg-surface-raised p-4">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <span class="text-sm font-medium text-text-secondary">{{ $tile['label'] }}</span>
                    <span class="badge {{ $tile['class'] }}">{{ $count }}</span>
                </div>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-border-subtle">
                    <div class="h-full rounded-full {{ $tile['bar'] }}" style="width: {{ round(($count / $statusTotal) * 100) }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="card reveal mt-6 overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-bg text-success-text"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary">{{ __('dashboard.dataTerbaru') }}</h3>
        </div>
        <a href="{{ route('branch-manager.pengajuan.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-right"></i> {{ __('dashboard.lihatSemua') }}</a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th>{{ __('table.nasabah') }}</th>
                    <th>{{ __('table.tanggal') }}</th>
                    <th>{{ __('table.nilai') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.view') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentPengajuans as $app)
                <tr>
                    <td data-label="{{ __('table.noFormulir') }}"><a href="{{ route('branch-manager.pengajuan.show', $app) }}" class="font-semibold text-text-primary hover:underline">{{ $app->no_pengajuan }}</a></td>
                    <td data-label="{{ __('table.nasabah') }}">{{ $app->nama_pemohon ?? '-' }}</td>
                    <td data-label="{{ __('table.tanggal') }}">{{ $app->submitted_at?->format('d M Y') ?? $app->created_at->format('d M Y') }}</td>
                    <td data-label="{{ __('table.nilai') }}" class="font-medium tabular-nums text-text-primary">Rp {{ number_format((float) ($app->nilai_pembiayaan ?? 0), 0, ',', '.') }}</td>
                    <td data-label="{{ __('table.status') }}">
                        @php $status = $statusList[$app->status] ?? ['label' => $app->statusLabel(), 'class' => $app->statusBadgeClass()]; @endphp
                        <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                    </td>
                    <td class="actions">
                        <a href="{{ route('branch-manager.pengajuan.show', $app) }}" class="btn-outline btn-sm"><i class="bi bi-eye"></i> {{ __('common.view') }}</a>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('dashboard.belumAdaData')" :sub="__('dashboard.dataAkanMuncul')" icon="bi-inbox" />
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection