@extends('layouts.app')

@section('title', __('menu.applications'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')], ['label' => __('menu.applications')]]; @endphp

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
<x-page-header :title="__('menu.applications')" :subtitle="__('nasabah.formsDesc')" icon="bi-file-earmark-check" color="green"
               :count="$pengajuans->total() . ' ' . __('pengajuan.formCount')" />

{{-- Formulir diisi oleh Administrasi. Nasabah hanya melihat & dapat melapor. --}}
<div class="alert alert-info mb-5 flex items-start gap-3" role="note">
    <i class="bi bi-shield-check mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div>
        <p class="font-semibold">{{ __('griya.viewOnlyTitle') }}</p>
        <p class="text-sm opacity-90">{{ __('griya.viewOnlyNotice') }}</p>
    </div>
</div>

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
            <a href="{{ route('nasabah.pengajuan.index') }}" class="btn-outline" aria-label="{{ __('pengajuan.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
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
                @php $st = $statusList[$p->status] ?? ['label' => ucfirst($p->status), 'class' => 'badge-secondary']; @endphp
                <tr>
                    <td data-label="{{ __('table.noFormulir') }}" class="font-semibold text-text-primary">{{ $p->no_pengajuan }}</td>
                    <td data-label="{{ __('table.nasabah') }}" class="text-text-primary">{{ $p->user?->name ?: ($p->nama_pemohon ?: '-') }}</td>
                    <td data-label="{{ __('table.tanggal') }}">{{ $p->submitted_at?->format('d M Y') ?? $p->created_at?->format('d M Y') ?? '-' }}</td>
                    <td data-label="{{ __('table.nilai') }}" class="font-medium tabular-nums text-text-primary">Rp {{ number_format((float) ($p->nilai_pembiayaan ?? 0), 0, ',', '.') }}</td>
                    <td data-label="{{ __('pengajuan.status') }}"><span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('nasabah.pengajuan.show', $p) }}" class="btn-outline btn-sm" title="{{ __('pengajuan.view') }}"><i class="bi bi-eye"></i> {{ __('pengajuan.view') }}</a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('nasabah.noForm')" :sub="__('nasabah.noFormSub')" icon="bi-inbox" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
</div>
@endsection