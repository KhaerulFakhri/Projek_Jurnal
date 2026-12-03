@extends('layouts.app')

@section('title', __('bast.title') . ' - ' . $bastGroup->nama_nasabah)


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('branch-manager.dashboard')],
        ['label' => __('bast.title'), 'url' => route('branch-manager.bast.index')],
        ['label' => $bastGroup->nama_nasabah],
    ];
@endphp

@section('content')
<div class="space-y-6">

    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-sky-500 to-blue-700 text-white shadow-lg shadow-sky-500/30">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ $bastGroup->nama_nasabah }}</h2>
                    <p class="text-sm text-text-muted">
                        {{ $allBast->count() }} {{ __('bast.documentCount') }} &middot; {{ __('table.noFormulir') }}: {{ $bastGroup->pengajuan?->no_pengajuan ?? '-' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-secondary"><i class="bi bi-eye"></i> {{ __('dashboard.readOnly') }}</span>
                <a href="{{ route('branch-manager.bast.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">{{ __('common.no') }}</th>
                        <th>{{ __('bast.documentName') }}</th>
                        <th class="text-center">{{ __('table.status') }}</th>
                        <th class="text-center">{{ __('table.tanggal') }}</th>
                        <th>{{ __('bast.description') }}</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($allBast as $index => $bast)
                    <tr>
                        <td class="text-center font-medium">{{ $index + 1 }}</td>
                        <td class="font-medium">{{ $bast->nama_dokumen }}</td>
                        <td class="text-center">
                            <span class="badge {{ match($bast->status) {
                                'Ada' => 'badge-success',
                                'Tidak Ada' => 'badge-danger',
                                'Dalam Proses' => 'badge-warning',
                                default => 'badge-secondary',
                            } }}">{{ $bast->status }}</span>
                        </td>
                        <td class="text-center">{{ $bast->tanggal_penerimaan?->format('d M Y') ?? '-' }}</td>
                        <td>{{ $bast->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="empty-icon"><i class="bi bi-clipboard-x text-3xl"></i></span>
                                <p class="font-medium text-text-primary">{{ __('bast.emptyDocs') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
