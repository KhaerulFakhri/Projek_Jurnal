@extends('layouts.app')

@section('title', __('koreksi.title') . ' #' . $laporan->id)


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.koreksi'), 'url' => route('admin.laporan-koreksi.index')],
        ['label' => '#' . $laporan->id],
    ];
    $isBaru = $laporan->status === 'baru';
@endphp

@section('content')
<div class="space-y-6">

    <div class="card p-0 reveal in-view overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-danger-bg text-danger-text shadow-sm">
                    <i class="bi bi-megaphone" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 class="font-bold text-text-primary">{{ __('koreksi.title') }} #{{ $laporan->id }}</h2>
                    <p class="text-xs text-text-muted">{{ $laporan->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $laporan->sumber === 'bast' ? 'badge-warning' : 'badge-info' }}">{{ $laporan->sumberLabel() }}</span>
                <span class="badge {{ $laporan->statusBadgeClass() }}">{{ $laporan->statusLabel() }}</span>
                <a href="{{ route('admin.laporan-koreksi.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            </div>
        </div>

        <div class="grid gap-0 md:grid-cols-2">
            <div class="space-y-5 border-b p-6 md:border-b-0 md:border-r md:border-border-subtle">
                <div>
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-text-muted">{{ __('koreksi.details') }}</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('koreksi.source') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->sumberLabel() }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('koreksi.berkas') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">
                                @if($laporan->formulir)
                                    <a href="{{ route('admin.pengajuan.show', $laporan->formulir_id) }}" class="hover:underline">{{ $laporan->formulir->no_pengajuan ?: '#' . $laporan->formulir_id }}</a>
                                @elseif($laporan->bast)
                                    {{ $laporan->bast->nama_dokumen }}
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('common.nasabah') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->user?->name ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('auth.email') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->user?->email ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('koreksi.submitted') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                @if($laporan->processed_at)
                <div>
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-text-muted">{{ __('koreksi.processing') }}</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('koreksi.processor') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->processedBy?->name ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-medium text-text-muted">{{ __('koreksi.processedAt') }}</dt>
                            <dd class="text-right font-semibold text-text-primary">{{ $laporan->processed_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
                @endif
            </div>

            <div class="p-6">
                <h3 class="mb-2 text-sm font-bold uppercase tracking-wide text-text-muted">{{ __('koreksi.catatan') }}</h3>
                <div class="rounded-xl border border-border-subtle bg-surface-weak p-4 text-sm leading-relaxed text-text-secondary">
                    {!! nl2br(e($laporan->catatan)) !!}
                </div>

                @if($laporan->respon)
                    <h3 class="mb-2 mt-5 text-sm font-bold uppercase tracking-wide text-text-muted">{{ __('koreksi.respond') }}</h3>
                    <div class="rounded-xl border border-border-strong bg-success-bg/40 p-4 text-sm leading-relaxed text-text-secondary">
                        {!! nl2br(e($laporan->respon)) !!}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card reveal overflow-hidden">
        <div class="flex items-center gap-2.5 border-b border-border-subtle px-5 py-4">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary">{{ __('koreksi.updateAction') }}</h3>
        </div>
        <form method="POST" action="{{ route('admin.laporan-koreksi.status', $laporan) }}" class="space-y-4 p-5 sm:p-6">
            @csrf
            @method('PATCH')
            <input type="hidden" name="from_show" value="1">
            <div class="grid gap-4">
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-text-primary">{{ __('table.status') }}</label>
                    <select name="status" id="status" class="form-input max-w-sm" required>
                        <option value="baru" {{ $laporan->status === 'baru' ? 'selected' : '' }}>{{ __('koreksi.statusBaru') }}</option>
                        <option value="diproses" {{ $laporan->status === 'diproses' ? 'selected' : '' }}>{{ __('koreksi.statusDiproses') }}</option>
                        <option value="selesai" {{ $laporan->status === 'selesai' ? 'selected' : '' }}>{{ __('koreksi.statusSelesai') }}</option>
                        <option value="ditolak" {{ $laporan->status === 'ditolak' ? 'selected' : '' }}>{{ __('koreksi.statusDitolak') }}</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="respon" class="mb-1.5 block text-sm font-semibold text-text-primary">{{ __('koreksi.respond') }}</label>
                <textarea name="respon" id="respon" rows="4" class="form-input resize-y" placeholder="{{ __('koreksi.respondPlaceholder') }}">{{ old('respon', $laporan->respon) }}</textarea>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="submit" class="btn-primary"><i class="bi bi-check2-circle"></i> {{ __('form.updateStatus') }}</button>
                @if($laporan->formulir)
                    <a href="{{ route('admin.pengajuan.show', $laporan->formulir_id) }}" class="btn-outline">
                        <i class="bi bi-file-earmark-text"></i> {{ __('admin.viewFormular') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection