@extends('layouts.app')

@section('title', __('permintaan.title')) 

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('permintaan.title')],
    ];
@endphp

@section('content')
<x-page-header :title="__('permintaan.title')" :subtitle="__('permintaan.subtitleNasabah')" icon="bi-inbox" color="amber"
               :count="$permintaans->total() . ' ' . __('permintaan.count')" />

@if($perluDiisi)
    <div class="alert alert-warning mb-6 flex flex-wrap items-center gap-3 reveal in-view">
        <i class="bi bi-exclamation-circle shrink-0 text-xl" aria-hidden="true"></i>
        <div class="min-w-0 flex-1">
            <p class="font-bold">{{ __('permintaan.perluDiisiTitle') }}</p>
            <p class="text-sm opacity-90">{{ __('permintaan.perluDiisiDesc', ['jumlah' => count($perluDiisi->fieldDiminta()), 'no' => $perluDiisi->no_permintaan]) }}</p>
        </div>
        <a href="#isi-{{ $perluDiisi->id }}" class="btn-warning btn-sm shrink-0">
            <i class="bi bi-pencil-square" aria-hidden="true"></i> {{ __('permintaan.isiSekarang') }}
        </a>
    </div>
@endif

@if($bisaDiisi)
    @php $menungguIsi = $bisaDiisi->statusEnum()?->menungguNasabah() ?? false; @endphp
    <section id="isi-{{ $bisaDiisi->id }}" class="card reveal in-view mb-6 overflow-hidden border-2 border-warning-border p-0 scroll-mt-24">
        <div class="flex flex-wrap items-center gap-2 border-b border-warning-border bg-warning-bg px-5 py-4">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-warning-text text-white shadow-md">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="font-bold text-warning-text">
                    @if($menungguIsi)
                        {{ __('permintaan.isiDataTitle', ['jumlah' => count($bisaDiisi->fieldDiminta())]) }}
                    @else
                        {{ __('permintaan.dataTerkirimTitle') }}
                    @endif
                </h2>
                <p class="text-xs text-text-muted">
                    {{ $bisaDiisi->no_permintaan }} &middot;
                    {{ $menungguIsi ? __('permintaan.menungguDiisi') : __('permintaan.dataTerkirimDesc') }}
                </p>
            </div>
        </div>
        <div class="px-5 py-5">
            @include('nasabah.permintaan-formulir._jawab', ['p' => $bisaDiisi])
        </div>
    </section>
@endif

<div class="grid gap-6 lg:grid-cols-3">
    {{-- Form ajukan permintaan --}}
    <div class="card reveal in-view overflow-hidden p-0 self-start lg:sticky lg:top-20 lg:col-span-1">
        <div class="card-header">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-send"></i></span>
                <div>
                    <h3 class="font-bold">{{ __('permintaan.buatPermintaan') }}</h3>
                    <p class="text-xs text-text-muted">{{ __('permintaan.buatPermintaanDesc') }}</p>
                </div>
            </div>
        </div>

        @if($adaTerbuka)
            <div class="px-6 py-6">
                <div class="alert alert-info flex items-start gap-3">
                    <i class="bi bi-info-circle mt-0.5 shrink-0" aria-hidden="true"></i>
                    <div class="text-xs">
                        <p class="font-semibold">{{ __('permintaan.punyaTerbuka') }}</p>
                        <p class="mt-0.5 opacity-90">{{ __('permintaan.punyaTerbukaDesc') }}</p>
                    </div>
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('nasabah.permintaan.store') }}" class="space-y-3 px-6 py-6">
                @csrf
        <div class="alert alert-info flex items-start gap-2.5 text-xs" role="note">
            <i class="bi bi-info-circle mt-0.5 shrink-0" aria-hidden="true"></i>
            <p>{{ __('permintaan.dataPribadiOtomatis') }}</p>
        </div>
        <div>
                    <label for="keperluan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('permintaan.keperluan') }}</label>
                    <textarea name="keperluan" id="keperluan" rows="5" maxlength="1000"
                              class="form-input w-full @error('keperluan') error @enderror"
                              placeholder="{{ __('permintaan.keperluanPlaceholder') }}"></textarea>
                    @error('keperluan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                </div>
                <p class="text-xs text-text-muted">{{ __('permintaan.alurPermintaan') }}</p>
                <button class="btn-primary w-full justify-center"><i class="bi bi-send"></i> {{ __('permintaan.kirimPermintaan') }}</button>
            </form>
        @endif
    </div>

    {{-- Daftar permintaan --}}
    <div class="space-y-4 lg:col-span-2">
        <form class="card grid gap-3 p-4 md:grid-cols-2" method="GET" role="search">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('permintaan.search') }}" class="form-input" aria-label="{{ __('permintaan.search') }}">
            <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
                <option value="">{{ __('common.allStatus') }}</option>
                @foreach(\App\Enums\StatusPermintaanFormulir::options() as $value => $opt)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $opt['label'] }}</option>
                @endforeach
            </select>
        </form>

        @forelse($permintaans as $p)
            @php
                $st = $p->statusEnum();
                $perluIsi = $st?->menungguNasabah() ?? false;
                $kelompokAngket = collect($p->fieldDiminta())
                    ->groupBy(fn (array $field): string => $field['grup'] !== '' ? $field['grup'] : __('permintaan.otherData'))
                    ->sortKeys();
                $allowedKeys = collect($p->fieldDiminta())->pluck('key')->filter()->flip();
                $jawabanDisaring = collect((array) $p->jawaban_data)
                    ->filter(fn ($jawaban): bool => is_array($jawaban) && (trim((string) ($jawaban['key'] ?? '')) === '' || $allowedKeys->has(trim((string) $jawaban['key']))))
                    ->values();
            @endphp
            <article id="permintaan-{{ $p->id }}" class="card reveal overflow-hidden p-0 scroll-mt-24 {{ $perluIsi ? 'ring-2 ring-warning-border' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-5 py-4">
                    <div class="min-w-0">
                        <p class="font-mono text-xs font-semibold text-bsi-green-700 dark:text-bsi-green-300">{{ $p->no_permintaan }}</p>
                        <p class="mt-0.5 text-xs text-text-muted">{{ $p->created_at?->format('d M Y H:i') ?? '-' }}</p>
                    </div>
                    <span class="badge {{ $st?->badgeClass() ?? 'badge-secondary' }}">
                        <i class="bi {{ $st?->icon() ?? 'bi-circle' }} mr-1" aria-hidden="true"></i>{{ $st?->label() ?? '-' }}
                    </span>
                </div>

                <div class="px-5 py-4">
                    <p class="whitespace-pre-wrap text-sm leading-relaxed text-text-secondary">{{ $p->keperluan }}</p>

                    @if($p->catatan_admin || $p->punyaAngket())
                        <div class="mt-4 rounded-xl border border-gold-border bg-gold-bg/40 px-4 py-3">
                            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-bsi-gold-600 dark:text-bsi-gold-300">
                                <i class="bi bi-chat-left-text" aria-hidden="true"></i>{{ __('permintaan.catatanAdmin') }}
                            </p>
                            @if($p->catatan_admin)
                                <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary">{{ $p->catatan_admin }}</p>
                            @endif
                            @if($p->punyaAngket() && ! $perluIsi)
                                <div class="mt-3 grid gap-3 md:grid-cols-2">
                                    @foreach($kelompokAngket as $namaKelompok => $fields)
                                        <div class="rounded-xl border border-gold-border/60 bg-white/40 px-3 py-3 dark:bg-white/5">
                                            <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                <i class="bi bi-folder2" aria-hidden="true"></i>{{ $namaKelompok }}
                                            </p>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($fields as $field)
                                                    <span class="inline-flex items-center gap-1 rounded-md border border-border-subtle bg-surface px-2 py-1 text-xs text-text-secondary">
                                                        {{ $field['label'] }}
                                                        @if($field['wajib'])
                                                            <span class="text-[10px] font-semibold text-danger-text">({{ __('permintaan.fieldWajib') }})</span>
                                                        @else
                                                            <span class="text-[10px] text-text-muted">({{ __('permintaan.opsional') }})</span>
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <p class="mt-2 text-xs text-text-muted">{{ $p->diprosesor?->name ?? '-' }}</p>
                        </div>
                    @endif

                    @if($p->jawaban_nasabah || $jawabanDisaring->isNotEmpty())
                        <div class="mt-4 rounded-xl border border-info-border bg-info-bg/40 px-4 py-3">
                            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-info-text">
                                <i class="bi bi-reply" aria-hidden="true"></i>{{ __('permintaan.jawabanNasabah') }}
                            </p>
                            @if($p->jawaban_nasabah)
                                <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary">{{ $p->jawaban_nasabah }}</p>
                            @endif
                            @if($jawabanDisaring->isNotEmpty())
                                <div class="mt-3 grid gap-3 md:grid-cols-2">
                                    @foreach($jawabanDisaring as $jawaban)
                                        @php
                                            $field = collect($p->fieldDiminta())->first(fn (array $item): bool => ($item['key'] ?? '') === ($jawaban['key'] ?? '') && $item['label'] === ($jawaban['label'] ?? ''));
                                        @endphp
                                        @if($field)
                                            <div class="rounded-xl border border-info-border/60 bg-white/50 px-3 py-3 dark:bg-white/5">
                                                <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                    <i class="bi bi-folder2" aria-hidden="true"></i>{{ $field['grup'] ?: __('permintaan.otherData') }}
                                                </p>
                                                <dl>
                                                    <dt class="text-xs font-semibold text-text-muted">{{ $jawaban['label'] ?? $field['label'] }}</dt>
                                                    <dd class="mt-0.5 whitespace-pre-wrap text-sm text-text-secondary">{{ ($jawaban['jawaban'] ?? '') !== '' ? $jawaban['jawaban'] : '-' }}</dd>
                                                </dl>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($p->formulir)
                        <p class="mt-4 text-sm text-text-secondary">
                            {{ __('permintaan.formulir') }}:
                            <a href="{{ route('nasabah.formulir.index') }}" class="font-semibold text-bsi-green-700 underline-offset-2 hover:underline dark:text-bsi-green-300">{{ $p->formulir->no_pengajuan }}</a>
                        </p>
                    @endif
                </div>

                @if($st?->bisaDibatalkan())
                    <form method="POST" action="{{ route('nasabah.permintaan.batal', $p) }}"
                          class="flex items-center border-t border-border-subtle px-5 py-3"
                          onsubmit="return confirm('{{ __('permintaan.konfirmasiBatal') }}')">
                        @csrf
                        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i> {{ __('common.delete') }}</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="card">
                <x-empty-state :message="__('permintaan.empty')" :sub="__('permintaan.emptySubNasabah')" icon="bi-inbox" />
            </div>
        @endforelse

        <div>{{ $permintaans->links() }}</div>
    </div>
</div>
@endsection