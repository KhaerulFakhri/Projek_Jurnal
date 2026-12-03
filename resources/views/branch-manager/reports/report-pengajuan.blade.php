@extends('layouts.app')

@section('title', __('report.title'))
@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')], ['label' => __('menu.reports'), 'url' => route('branch-manager.reports.index')], ['label' => __('report.title')]]; @endphp

@section('content')
<x-page-header :title="__('report.title')" :subtitle="__('report.subtitle')" icon="bi-clipboard-data" color="blue">
    <a href="{{ route('branch-manager.reports.pdf.report-pengajuan', request()->query()) }}" target="_blank" class="btn-outline"><i class="bi bi-file-earmark-pdf"></i> {{ __('report.exportPdf') }}</a>
</x-page-header>

<div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card :label="__('report.totalPengajuan')" :value="$ringkasan['total']" icon="bi-files" color="blue" :countup="true" />
    <x-stat-card :label="__('report.onProgress')" :value="$ringkasan['on_progress']" icon="bi-hourglass-split" color="amber" :countup="true" />
    <x-stat-card :label="__('report.selesai')" :value="$ringkasan['selesai']" icon="bi-check2-all" color="green" :countup="true" />
    <x-stat-card :label="__('report.totalNilai')" :value="formatRupiah($ringkasan['total_nilai'])" icon="bi-cash-stack" color="blue" />
</div>

<div class="card mb-5 overflow-hidden">
    <div class="border-b border-border-subtle px-5 py-4"><h2 class="t-h3 flex items-center gap-2"><i class="bi bi-bar-chart-line-up"></i>{{ __('report.perStatus') }}</h2></div>
    <div class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($perStatus as $status)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                <span class="text-lg font-bold tabular-nums text-text-primary">{{ $status['jumlah'] }}</span>
            </div>
        @endforeach
    </div>
</div>

<div class="card overflow-hidden reveal">
    <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <form method="GET" action="{{ route('branch-manager.reports.report-pengajuan') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="inline-flex overflow-hidden rounded-lg border border-border-subtle text-text-secondary">
                <a href="{{ route('branch-manager.reports.report-pengajuan', array_merge(request()->except('kategori'), [])) }}" class="px-3 py-2 text-sm @if(!$kategori) bg-primary text-white @endif">{{ __('common.all') }}</a>
                <a href="{{ route('branch-manager.reports.report-pengajuan', array_merge(request()->except('kategori'), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS])) }}" class="border-l border-border-subtle px-3 py-2 text-sm @if($kategori === \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS) bg-primary text-white @endif">{{ __('report.onProgress') }}</a>
                <a href="{{ route('branch-manager.reports.report-pengajuan', array_merge(request()->except('kategori'), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_SELESAI])) }}" class="border-l border-border-subtle px-3 py-2 text-sm @if($kategori === \App\Enums\StatusPengajuan::KATEGORI_SELESAI) bg-primary text-white @endif">{{ __('report.selesai') }}</a>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('report.cariPlaceholder') }}" class="form-input min-w-[180px] flex-1">
            <select name="status" class="form-select w-auto">
                <option value="">{{ __('common.allStatus') }}</option>
                @foreach(\App\Enums\StatusPengajuan::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input w-auto">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input w-auto">
            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead><tr><th>{{ __('common.no') }}</th><th>{{ __('table.noFormulir') }}</th><th>{{ __('common.nasabah') }}</th><th>{{ __('produk.griya') }}</th><th>{{ __('report.nilaiPembiayaan') }}</th><th>{{ __('report.noRekening') }}</th><th>{{ __('table.status') }}</th><th>{{ __('slipGaji.title') }}</th><th>{{ __('table.tanggal') }}</th><th><span class="sr-only">{{ __('common.actions') }}</span></th></tr></thead>
            <tbody>
            @forelse($pengajuans as $idx => $pengajuan)
                <tr>
                    <td class="font-medium text-text-primary">{{ ($pengajuans->currentPage() - 1) * $pengajuans->perPage() + $idx + 1 }}</td>
                    <td class="font-medium text-text-primary">{{ $pengajuan->no_pengajuan }}</td>
                    <td>{{ $pengajuan->user?->name ?? $pengajuan->nama_pemohon }}</td>
                    <td>{{ $pengajuan->tujuan_pembiayaan }}</td>
                    <td class="tabular-nums">{{ formatRupiah($pengajuan->nilai_pembiayaan) }}</td>
                    <td>{{ $pengajuan->no_rekening ? '•••• ' . substr($pengajuan->no_rekening, -4) : '-' }}</td>
                    <td><span class="badge {{ $pengajuan->statusBadgeClass() }}">{{ $pengajuan->statusLabel() }}</span></td>
                    <td>{{ $pengajuan->user?->slip_gaji_count ?? 0 }}</td>
                    <td>{{ ($pengajuan->submitted_at ?? $pengajuan->created_at)?->format('d M Y') ?? '-' }}</td>
                    <td class="actions"><a href="{{ route('branch-manager.pengajuan.show', $pengajuan) }}" class="btn-outline btn-sm"><i class="bi bi-eye"></i> {{ __('common.view') }}</a></td>
                </tr>
            @empty
                <x-table-empty :colspan="10" :message="__('report.empty')" :sub="__('report.emptySub')" icon="bi-clipboard-data" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
</div>
@endsection
