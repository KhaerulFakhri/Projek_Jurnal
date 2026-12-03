@extends('layouts.app')

@section('title', __('kekurangan.title') . ' - ' . ($kekurangan->nama_berkas ?? '-'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin'), 'url' => route('admin.kekurangan.index')],
        ['label' => $kekurangan->nama_berkas ?? '-'],
    ];
@endphp

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <span class="flex h-7 w-7 items-center justify-center"><i class="bi {{ $kekurangan->kategori->icon() }} text-xl"></i></span>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ $kekurangan->nama_berkas }}</h2>
                    <p class="text-sm text-text-muted">{{ $kekurangan->user?->name ?? '-' }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $kekurangan->statusBadgeClass() }}">{{ $kekurangan->statusLabel() }}</span>
                <a href="{{ route('admin.kekurangan.index') }}" class="btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('common.back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Detail permintaan --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold">{{ __('kekurangan.instruksi') }}</h3></div>
                <div class="card-body space-y-4">
                    <p class="text-sm text-text-primary">{{ $kekurangan->instruksi }}</p>

                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-text-muted">{{ __('common.nasabah') }}</dt>
                            <dd class="font-medium text-text-primary">{{ $kekurangan->user?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted">{{ __('table.noFormulir') }}</dt>
                            <dd class="font-medium text-text-primary">
                                @if($kekurangan->formulir)
                                    <a href="{{ route('admin.pengajuan.show', $kekurangan->formulir_id) }}" class="hover:underline">{{ $kekurangan->formulir->no_pengajuan ?: '#' . $kekurangan->formulir_id }}</a>
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted">{{ __('kekurangan.category') }}</dt>
                            <dd><span class="badge {{ $kekurangan->kategori->badgeClass() }}">{{ $kekurangan->kategoriLabel() }}</span></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-muted">{{ __('kekurangan.tenggat') }}</dt>
                            <dd class="font-medium text-text-primary">
                                @if($kekurangan->tenggat)
                                    <span class="{{ $kekurangan->sudahLewatTenggat() ? 'text-danger-text font-semibold' : '' }}">{{ $kekurangan->tenggat->format('d M Y') }}</span>
                                @else
                                    {{ __('kekurangan.tenggatNone') }}
                                @endif
                            </dd>
                        </div>
                        @if($kekurangan->bast)
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-text-muted">{{ __('kekurangan.relatedBast') }}</dt>
                                <dd>
                                    <a href="{{ route('admin.bast.edit', $kekurangan->bast->id) }}" class="btn-outline btn-sm mt-1">
                                        <i class="bi bi-clipboard-check"></i> {{ $kekurangan->bast->nama_dokumen }}
                                    </a>
                                </dd>
                            </div>
                        @endif
                        @if($kekurangan->created_by)
                            <div>
                                <dt class="text-xs font-medium text-text-muted">{{ __('common.createdBy') }}</dt>
                                <dd class="font-medium text-text-primary">{{ $kekurangan->createdBy?->name ?? '-' }}</dd>
                            </div>
                        @endif
                        @if($kekurangan->verifikasi_catatan)
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-text-muted">{{ __('kekurangan.verifyNote') }}</dt>
                                <dd class="font-medium text-text-primary">{{ $kekurangan->verifikasi_catatan }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Berkas jawaban Nasabah --}}
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold">{{ __('kekurangan.file') }}</h3></div>
                <div class="card-body">
                    @forelse($kekurangan->berkas as $b)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-text-muted shadow-sm">
                                    <i class="bi {{ $b->icon() }} text-lg"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-text-primary">{{ $b->original_name }}</p>
                                    <p class="text-xs text-text-muted">
                                        {{ $b->ekstensiLabel() }} &middot; {{ $b->ukuranTerbaca() }} &middot; {{ $b->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('berkas.download', $b) }}" class="btn-outline btn-sm">
                                <i class="bi bi-download"></i> {{ __('common.download') }}
                            </a>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-text-muted"><i class="bi bi-inbox"></i> {{ __('kekurangan.belumAdaBerkas') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Panel verifikasi --}}
        <div class="lg:col-span-1">
            @if($kekurangan->status->transisiVerifikasi() !== [])
                <div class="card reveal in-view p-0">
                    <div class="card-header"><h3 class="font-bold">{{ __('kekurangan.verify') }}</h3></div>
                    <form method="POST" action="{{ route('admin.kekurangan.verifikasi', $kekurangan) }}" class="card-body space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="verifikasi_catatan" class="form-label">{{ __('kekurangan.verifyNote') }}</label>
                            <textarea name="verifikasi_catatan" id="verifikasi_catatan" rows="3" maxlength="2000"
                                      class="form-input w-full @error('verifikasi_catatan') error @enderror">{{ old('verifikasi_catatan') }}</textarea>
                            @error('verifikasi_catatan')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <button type="submit" name="status" value="diterima" class="btn-success">
                                <i class="bi bi-check-circle"></i> {{ __('kekurangan.accept') }}
                            </button>
                            <button type="submit" name="status" value="ditolak" class="btn-danger">
                                <i class="bi bi-x-circle"></i> {{ __('kekurangan.reject') }}
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card reveal in-view p-0">
                    <div class="card-body flex flex-col items-center gap-3 py-10 text-center">
                        <i class="bi {{ $kekurangan->status->icon() }} text-4xl text-text-muted"></i>
                        <p class="text-sm font-medium text-text-primary">{{ $kekurangan->statusLabel() }}</p>
                        @if($kekurangan->verified_at)
                            <p class="text-xs text-text-muted">{{ $kekurangan->verifiedBy?->name ?? '-' }} &middot; {{ $kekurangan->verified_at->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection