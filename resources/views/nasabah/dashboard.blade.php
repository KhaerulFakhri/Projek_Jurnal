@extends('layouts.app')

@section('title', __('dashboard.welcome') . ' - ' . auth()->user()->name)


@php $breadcrumbs = [['label' => __('menu.dashboard')]]; @endphp

@php
    $statusList = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
    $totalFormulir = $formulirs->count();
@endphp

@section('content')
<x-page-header :title="__('dashboard.portalNasabah')" :subtitle="__('dashboard.nasabahDesc')" icon="bi-person-circle" color="green"
               :count="auth()->user()->name">
    <span class="text-sm font-medium text-text-muted">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
</x-page-header>

<div class="alert alert-info mb-5 flex items-start gap-3 reveal in-view">
    <i class="bi bi-house-heart mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div class="min-w-0 flex-1">
        <p class="font-semibold">{{ __('griya.title') }}</p>
        <p class="text-sm opacity-90">{{ __('griya.subtitle') }}</p>
    </div>
    <a href="{{ route('nasabah.pengajuan.index') }}" class="btn-primary btn-sm shrink-0">
        <i class="bi bi-eye" aria-hidden="true"></i> {{ __('griya.viewForm') }}
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-3">
    <x-stat-card :label="__('dashboard.myForms')" :value="$totalFormulir" icon="bi-file-earmark-text" color="blue" :countup="true" />
    <x-stat-card :label="__('slipGaji.title')" :value="$totalSlipGaji"
                 icon="bi-cash-coin" color="amber" :countup="true"
                 :sub="__('slipGaji.latestPeriod').': '.$slipGajiTerbaru" />
    <x-stat-card :label="__('koreksi.title')" :value="$koreksiList->whereIn('status', ['baru','diproses'])->count()" icon="bi-megaphone" color="red" :countup="true" />
</div>

@if($formulirs->isNotEmpty())
<div class="mt-6 space-y-4">
    @foreach($formulirs as $formulir)
        @php
            $st = $statusList[$formulir->status] ?? ['label' => ucfirst($formulir->status), 'class' => 'badge-secondary'];
            $bast = $formulir->bastDokumen;
            $bastTotal = $bast->count();
            $bastComplete = $bast->filter(fn ($dokumen) => $dokumen->sudahDiterima())->count();
            $bastDraft = $bast->contains(fn ($b) => $b->is_draft);
            $pct = $bastTotal > 0 ? round(($bastComplete / $bastTotal) * 100) : 0;
        @endphp
        <div class="card reveal in-view overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-5 py-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-md">
                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h3 class="truncate font-bold text-text-primary">{{ $formulir->nama_pemohon ?? auth()->user()->name }}</h3>
                        <p class="truncate text-xs text-text-muted">{{ $formulir->no_pengajuan }} &middot; {{ $formulir->nama_berkas }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                    @if($bastDraft)<span class="badge badge-warning"><i class="bi bi-pencil-square"></i> {{ __('koreksi.draft') }}</span>@endif
                </div>
            </div>
            <div class="grid gap-4 px-5 py-4 md:grid-cols-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('table.nilai') }}</p>
                    <p class="mt-1 font-bold tabular-nums text-text-primary">Rp {{ number_format((float) ($formulir->nilai_pembiayaan ?? 0), 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('table.tanggal') }}</p>
                    <p class="mt-1 text-sm font-semibold text-text-primary">{{ $formulir->submitted_at?->format('d M Y') ?? $formulir->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('bast.progress') }}</p>
                    @if($bastTotal > 0)
                        <div class="mt-1.5 flex items-center gap-2">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full bg-bsi-green-600" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums text-text-muted">{{ $bastComplete }}/{{ $bastTotal }}</span>
                        </div>
                    @else
                        <p class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-warning-border bg-warning-bg px-3 py-1 text-xs font-semibold text-warning-text">
                            <i class="bi bi-hourglass-split" aria-hidden="true"></i> {{ __('dashboard.bastPending') }}
                        </p>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 border-t border-border-subtle bg-surface-weak/50 px-5 py-3">
                <a href="{{ route('nasabah.pengajuan.show', $formulir) }}" class="btn-outline btn-sm">
                    <i class="bi bi-eye"></i> {{ __('dashboard.lihatDataFormulir') }}
                </a>
                @if($bastTotal > 0)
                    <a href="{{ route('nasabah.bast.show', $bast->first()->id) }}" class="btn-outline btn-sm">
                        <i class="bi bi-clipboard-check"></i> {{ __('dashboard.lihatBast') }}
                    </a>
                @endif
                <button type="button" onclick="bsiOpenKoreksi('koreksi-modal-formulir-{{ $formulir->id }}-x')" class="btn-warning btn-sm">
                    <i class="bi bi-megaphone"></i> {{ __('koreksi.reportBtn') }}
                </button>
            </div>
        </div>

        <x-koreksi-modal sumber="formulir" :formulir-id="$formulir->id"
            :title="__('koreksi.title') . ' - ' . __('koreksi.sourceForm')" />
    @endforeach
</div>
@else
    <div class="card mt-6 reveal in-view">
        <div class="empty-state m-3">
        <span class="empty-icon"><i class="bi bi-folder-plus text-3xl" aria-hidden="true"></i></span>
        <p class="font-medium text-text-primary">{{ __('dashboard.noLinkedForm') }}</p>
        <p class="mt-1 text-sm text-text-muted">{{ __('dashboard.noLinkedFormSub') }}</p>
    </div>
    </div>
@endif

@if($koreksiList->isNotEmpty())
<div class="card mt-6 overflow-hidden reveal">
    <div class="flex items-center justify-between gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-danger-bg text-danger-text"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary">{{ __('koreksi.riwayat') }}</h3>
        </div>
        <a href="{{ route('nasabah.koreksi.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-right"></i> {{ __('common.view') }}</a>
    </div>
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('koreksi.source') }}</th>
                    <th>{{ __('koreksi.berkas') }}</th>
                    <th>{{ __('table.tanggal') }}</th>
                    <th>{{ __('table.status') }}</th>
                </tr>
            </thead>
            <tbody>
            @foreach($koreksiList as $koreksi)
                <tr>
                    <td><span class="badge {{ $koreksi->sumber === 'bast' ? 'badge-warning' : 'badge-info' }}">{{ $koreksi->sumberLabel() }}</span></td>
                    <td class="font-medium text-text-primary">{{ $koreksi->target() ?? '-' }}</td>
                    <td>{{ $koreksi->created_at->format('d M Y') }}</td>
                    <td><span class="badge {{ $koreksi->statusBadgeClass() }}">{{ $koreksi->statusLabel() }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection