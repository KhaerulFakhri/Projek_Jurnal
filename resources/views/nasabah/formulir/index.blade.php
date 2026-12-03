@extends('layouts.app')

@section('title', __('formulirSaya.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('formulirSaya.title')],
    ];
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
<x-page-header :title="__('formulirSaya.title')" :subtitle="__('formulirSaya.subtitle')" icon="bi-file-earmark-check" color="green"
               :count="$pengajuans->total() . ' ' . __('pengajuan.formCount')" />

{{-- Info --}}
<div class="alert alert-info mb-5 flex items-start gap-3" role="note">
    <i class="bi bi-info-circle mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div>
        <p class="font-semibold">{{ __('formulirSaya.infoTitle') }}</p>
        <p class="text-sm opacity-90">{{ __('formulirSaya.infoDesc') }}</p>
    </div>
</div>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('formulirSaya.search') }}" class="form-input" aria-label="{{ __('formulirSaya.search') }}">
    <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        @foreach($statusList as $value => $opt)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $opt['label'] }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('nasabah.formulir.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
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
                    <th>{{ __('pengajuan.tujuan') }}</th>
                    <th>{{ __('table.nilai') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($pengajuans as $q)
                @php $st = $statusList[$q->status] ?? ['label' => ucfirst($q->status), 'class' => 'badge-secondary']; @endphp
                <tr>
                    <td data-label="{{ __('table.noFormulir') }}">
                        <span class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300">{{ $q->no_pengajuan }}</span>
                    </td>
                    <td data-label="{{ __('table.nasabah') }}">
                        <p class="font-medium text-text-primary">{{ $q->user?->name ?: ($q->nama_pemohon ?: '-') }}</p>
                    </td>
                    <td data-label="{{ __('table.tanggal') }}" class="tabular-nums">{{ $q->tgl_form_permohonan?->format('d M Y') ?? $q->created_at?->format('d M Y') ?? '-' }}</td>
                    <td data-label="{{ __('pengajuan.tujuan') }}">{{ $q->tujuan_pembiayaan ?: '-' }}</td>
                    <td data-label="{{ __('table.nilai') }}" class="tabular-nums">Rp {{ number_format((float) ($q->nilai_pembiayaan ?? 0), 0, ',', '.') }}</td>
                    <td data-label="{{ __('table.status') }}">
                        <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('nasabah.pengajuan.show', $q) }}" class="btn-outline btn-sm" title="{{ __('common.view') }}"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('nasabah.formulir.pdf', $q) }}" target="_blank" class="btn-outline btn-sm" title="{{ __('common.preview') }}"><i class="bi bi-file-earmark-arrow-down"></i></a>
                            <a href="{{ route('nasabah.formulir.pdf', $q->id) }}?download=1" class="btn-primary btn-sm" title="{{ __('common.download') }}"><i class="bi bi-download"></i></a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="7" :message="__('formulirSaya.empty')" :sub="__('formulirSaya.emptySub')" icon="bi-file-earmark-text" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
</div>
@endsection