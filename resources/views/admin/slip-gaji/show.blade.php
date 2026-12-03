@extends('layouts.app')

@section('title', __('slipGaji.detailTitle'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('slipGaji.adminTitle'), 'url' => route('admin.slip-gaji.index')],
        ['label' => $slipGaji->periodeLabel()],
    ];

    $berkas = $slipGaji->berkas;
@endphp

@section('content')
    <x-page-header :title="$slipGaji->periodeLabel()" :subtitle="__('slipGaji.showSubtitle')"
                   icon="bi-cash-coin" color="green">
        <a href="{{ route('admin.slip-gaji.index') }}" class="btn-outline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> {{ __('common.back') }}
        </a>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            {{-- Ringkasan slip gaji --}}
            <div class="card p-5">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('slipGaji.periode') }}</p>
                        <p class="mt-1 font-semibold text-text-primary">{{ $slipGaji->periodeLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('slipGaji.penghasilan') }}</p>
                        <p class="mt-1 font-semibold tabular-nums text-text-primary">
                            {{ $slipGaji->penghasilan !== null ? formatRupiah($slipGaji->penghasilan) : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('slipGaji.jenisBerkas') }}</p>
                        <span class="badge {{ $slipGaji->isFoto() ? 'badge-warning' : 'badge-primary' }} mt-1">
                            <i class="bi {{ $slipGaji->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf' }}"></i>
                            {{ $slipGaji->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen') }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('table.tanggal') }}</p>
                        <p class="mt-1 text-sm text-text-primary">{{ $slipGaji->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                @if ($slipGaji->keterangan)
                    <div class="mt-5 border-t border-border-subtle pt-5">
                        <p class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('slipGaji.keterangan') }}</p>
                        <p class="mt-1 text-sm whitespace-pre-line text-text-secondary">{{ $slipGaji->keterangan }}</p>
                    </div>
                @endif
            </div>

            {{-- Berkas / foto --}}
            <div class="card overflow-hidden">
                <div class="border-b border-border-subtle px-6 py-4">
                    <h2 class="t-h3 flex items-center gap-2">
                        <i class="bi bi-paperclip" aria-hidden="true"></i>
                        {{ __('slipGaji.file') }}
                    </h2>
                </div>

                @if ($berkas === null)
                    <div class="px-6 py-10 text-center">
                        <span class="empty-icon mx-auto"><i class="bi bi-inbox text-3xl text-text-faint" aria-hidden="true"></i></span>
                        <p class="mt-3 text-sm font-semibold text-text-primary">{{ __('slipGaji.belumAdaBerkas') }}</p>
                        <p class="text-sm text-text-muted">{{ __('slipGaji.belumAdaBerkasSub') }}</p>
                    </div>
                @else
                    <div class="card-body">
                        <div class="flex flex-wrap items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border
                                         {{ $slipGaji->isFoto() ? 'badge-warning' : 'badge-primary' }} bg-surface-weak">
                                <i class="bi {{ $berkas->icon() }} text-2xl" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-text-primary">{{ $berkas->original_name }}</p>
                                <p class="mt-0.5 text-xs text-text-muted">
                                    {{ $berkas->ekstensiLabel() }} &middot; {{ $berkas->ukuranTerbaca() }}
                                    &middot; {{ $berkas->created_at->format('d M Y H:i') }}
                                </p>
                            </div>
                            <a href="{{ route('berkas.download', $berkas) }}" class="btn-primary btn-sm">
                                <i class="bi bi-download" aria-hidden="true"></i> {{ __('common.download') }}
                            </a>
                        </div>

                        @if ($slipGaji->isFoto())
                            <div class="mt-5 overflow-hidden rounded-xl border border-border-subtle bg-surface-weak">
                                <img src="{{ route('berkas.preview', $berkas) }}"
                                     alt="{{ __('slipGaji.previewAlt') }}"
                                     class="max-h-[520px] w-full object-contain">
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Riwayat slip gaji nasabah yang sama --}}
            @if ($riwayatNasabah->isNotEmpty())
                <div class="card overflow-hidden">
                    <div class="border-b border-border-subtle px-6 py-4">
                        <h2 class="t-h3 flex items-center gap-2">
                            <i class="bi bi-clock-history" aria-hidden="true"></i>
                            {{ __('slipGaji.riwayatNasabah') }}
                            <span class="badge badge-info">{{ $riwayatNasabah->count() }}</span>
                        </h2>
                    </div>
                    <ul class="divide-y divide-[color:var(--border-subtle)]">
                        @foreach ($riwayatNasabah as $r)
                            <li class="flex flex-wrap items-center justify-between gap-3 px-6 py-3.5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <i class="bi {{ $r->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf' }} text-lg text-text-muted"
                                       aria-hidden="true"></i>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-text-primary">{{ $r->periodeLabel() }}</p>
                                        <p class="truncate text-xs text-text-muted">
                                            {{ $r->penghasilan !== null ? formatRupiah($r->penghasilan) : '-' }}
                                            @if ($r->berkas)
                                                &middot; {{ $r->berkas->original_name }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.slip-gaji.show', $r) }}" class="btn-outline btn-sm">
                                    <i class="bi bi-eye" aria-hidden="true"></i> {{ __('common.view') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Data nasabah pengirim --}}
        <div class="space-y-5">
            <x-card :title="__('common.nasabah')" icon="bi-person" tone="blue">
                @if ($slipGaji->user)
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('auth.fullName') }}</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-text-primary">{{ $slipGaji->user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('auth.email') }}</dt>
                            <dd class="mt-0.5 break-all text-sm text-text-primary">{{ $slipGaji->user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('profile.noRekening') }}</dt>
                            <dd class="mt-0.5 text-sm tabular-nums text-text-primary">
                                {{ $slipGaji->user->no_rekening ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('profile.nik') }}</dt>
                            <dd class="mt-0.5 text-sm tabular-nums text-text-primary">
                                {{ $slipGaji->user->nik ?? '-' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 space-y-2 border-t border-border-subtle pt-5">
                        <a href="{{ route('admin.users.index', ['search' => $slipGaji->user->email]) }}" class="btn-outline w-full justify-start">
                            <i class="bi bi-person-vcard" aria-hidden="true"></i> {{ __('slipGaji.lihatDataNasabah') }}
                        </a>
                        <a href="{{ route('admin.slip-gaji.index', ['user_id' => $slipGaji->user_id]) }}"
                           class="btn-outline w-full justify-start">
                            <i class="bi bi-cash-stack" aria-hidden="true"></i> {{ __('slipGaji.semuaSlipGajiNasabah') }}
                        </a>
                    </div>
                @else
                    <p class="text-sm text-text-muted">-</p>
                @endif
            </x-card>
        </div>
    </div>
@endsection
