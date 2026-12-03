@extends('layouts.app')

@section('title', __('berkasNasabah.title') . ' - ' . ($nasabah->name ?? '-'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.berkasNasabah'), 'url' => route('admin.berkas-nasabah.index')],
        ['label' => $nasabah->name ?? '-'],
    ];

    $menunggu = $berkas->filter(function ($b) use ($bastMap) {
        $bast = $bastMap->get($b->id);
        return $bast && $bast->statusBast()->menungguVerifikasi();
    })->count();
@endphp

@section('content')
<x-page-header :title="$nasabah->name ?? '-'" :subtitle="__('berkasNasabah.detailDesc')" icon="bi-folder2-open"
               color="amber" :count="$berkas->count() . ' ' . __('berkasNasabah.fileCount')">
    <a href="{{ route('admin.berkas-nasabah.index') }}" class="btn-outline btn-sm">
        <i class="bi bi-arrow-left"></i> {{ __('common.back') }}
    </a>
</x-page-header>

@php
    $initials = strtoupper(substr(trim($nasabah->name ?? ''), 0, 1));
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card reveal in-view p-0">
            <div class="card-header flex items-center justify-between gap-3">
                <h3 class="font-bold">{{ __('berkasNasabah.fileList') }}</h3>
                @if($menunggu > 0)
                    <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> {{ $menunggu }} {{ __('berkasNasabah.menungguVerifikasi') }}</span>
                @endif
            </div>
            <div class="card-body space-y-3">
                @forelse($berkas as $b)
                    @php
                        $bast = $bastMap->get($b->id);
                        $status = $bast ? $bast->statusBast() : null;
                    @endphp
                    <div class="rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white text-text-muted shadow-sm ring-1 ring-border-subtle">
                                    @if($b->isFoto())
                                        <img src="{{ route('berkas.preview', $b) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <i class="bi {{ $b->icon() }} text-lg"></i>
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-text-primary">{{ $b->original_name }}</p>
                                    <p class="text-xs text-text-muted">
                                        {{ $b->ekstensiLabel() }} &middot; {{ $b->ukuranTerbaca() }} &middot; {{ $b->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if($bast)
                                    <span class="badge {{ $status->badgeClass() }}"><i class="bi {{ $status->icon() }}"></i> {{ $status->label() }}</span>
                                @elseif($b->kekuranganBerkas)
                                    <span class="badge {{ $b->kekuranganBerkas->statusBadgeClass() }}">{{ $b->kekuranganBerkas->statusLabel() }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('berkasNasabah.otherUpload') }}</span>
                                @endif
                                <button type="button"
                                        class="btn-outline btn-sm"
                                        title="{{ __('common.view') }}"
                                        data-url="{{ route('berkas.preview', $b) }}"
                                        data-image="{{ $b->isFoto() ? 1 : 0 }}"
                                        data-nama="{{ $b->original_name }}"
                                        data-doc="{{ $b->nama_berkas }}"
                                        data-download="{{ route('berkas.download', $b) }}"
                                        x-on:click="$dispatch('berkas-preview-open', { url: $el.dataset.url, image: $el.dataset.image === '1', nama: $el.dataset.nama, doc: $el.dataset.doc, download: $el.dataset.download })">
                                    <i class="bi bi-eye"></i> {{ __('common.view') }}
                                </button>
                                <a href="{{ route('berkas.download', $b) }}" class="btn-outline btn-sm" title="{{ __('common.download') }}">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>

                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle pt-2.5">
                            <p class="min-w-0 truncate text-xs text-text-muted">
                                @if($bast)
                                    <a href="{{ route('admin.bast.edit', $bast->id) }}" class="font-semibold text-text-primary hover:underline">
                                        <i class="bi bi-clipboard-check"></i> {{ $bast->nama_dokumen }}
                                    </a>
                                    @if($bast->pengajuan?->no_pengajuan)
                                        &middot; <a href="{{ route('admin.pengajuan.show', $bast->pengajuan_id) }}" class="hover:underline">{{ $bast->pengajuan->no_pengajuan }}</a>
                                    @endif
                                @elseif($b->kekuranganBerkas)
                                    <span><i class="bi bi-folder2-open"></i> {{ $b->kekuranganBerkas->nama_berkas }}</span>
                                @else
                                    <span><i class="bi bi-file-earmark"></i> {{ __('berkasNasabah.otherUpload') }}</span>
                                @endif
                            </p>

                            @if($bast && in_array($status?->value, ['menunggu', 'ditolak'], true))
                                <form method="POST" action="{{ route('admin.bast.verify', $bast->id) }}" class="flex items-center gap-2" onsubmit="return confirm('{{ __('berkasNasabah.verifyConfirm') }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="diterima" class="btn-success btn-sm" title="{{ __('bast.accept') }}">
                                        <i class="bi bi-check-circle"></i> {{ __('bast.accept') }}
                                    </button>
                                    <button type="submit" name="status" value="ditolak" class="btn-danger btn-sm" title="{{ __('bast.reject') }}">
                                        <i class="bi bi-x-circle"></i> {{ __('bast.reject') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state :message="__('berkasNasabah.noBerkas')" :sub="__('berkasNasabah.noBerkasSub')" icon="bi-folder2-open" />
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="card reveal in-view p-0">
            <div class="card-header"><h3 class="font-bold">{{ __('common.nasabah') }}</h3></div>
            <div class="card-body space-y-4 text-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-lg font-extrabold text-white shadow-md">
                    {{ $initials ?: '?' }}
                </span>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-text-muted">{{ __('common.nasabah') }}</dt>
                        <dd class="font-semibold text-text-primary">{{ $nasabah->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-text-muted">{{ __('profile.noRekening') }}</dt>
                        <dd class="font-semibold text-text-primary">{{ $nasabah->no_rekening ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-text-muted">{{ __('berkasNasabah.fileCount') }}</dt>
                        <dd><span class="badge badge-secondary"><i class="bi bi-file-earmark"></i> {{ $berkas->count() }}</span></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@include('partials.berkas-preview')
@endsection