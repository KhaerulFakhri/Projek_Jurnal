@extends('layouts.app')

@section('title', __('slipGaji.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('slipGaji.title')],
    ];

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
@endphp

@section('content')
    <x-page-header :title="__('slipGaji.title')" :subtitle="__('slipGaji.subtitle')"
                   icon="bi-cash-coin" color="green">
        <a href="{{ route('nasabah.profile.show') }}" class="btn-outline">
            <i class="bi bi-person" aria-hidden="true"></i> {{ __('profile.personalInfo') }}
        </a>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- ================= FORM UNGGAH ================= --}}
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-body">
                    <h3 class="t-h3 mb-1">{{ __('slipGaji.add') }}</h3>
                    <p class="mb-4 text-xs text-text-muted">{{ __('slipGaji.fileHint') }}</p>

                    <form method="POST" action="{{ route('nasabah.slip-gaji.store') }}" enctype="multipart/form-data"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label for="periode" class="form-label">{{ __('slipGaji.periode') }}</label>
                            <input type="month" name="periode" id="periode" value="{{ old('periode') }}"
                                   class="form-input w-full @error('periode') error @enderror">
                            @error('periode')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="penghasilan" class="form-label">{{ __('slipGaji.penghasilan') }}</label>
                            <input type="number" name="penghasilan" id="penghasilan" min="0" step="0.01"
                                   value="{{ old('penghasilan') }}" inputmode="decimal"
                                   class="form-input w-full @error('penghasilan') error @enderror">
                            @error('penghasilan')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="keterangan" class="form-label">{{ __('slipGaji.keterangan') }}</label>
                            <textarea name="keterangan" id="keterangan" rows="2" maxlength="1000"
                                      class="form-input w-full @error('keterangan') error @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="berkas" class="form-label">
                                {{ __('slipGaji.file') }} <span class="text-danger-text">*</span>
                            </label>
                            <input type="file" name="berkas" id="berkas" required
                                   accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx"
                                   class="form-input w-full @error('berkas') error @enderror">
                            <p class="form-hint">{{ $formatUpload }}</p>
                            @error('berkas')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> {{ __('slipGaji.add') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= DAFTAR SLIP GAJI ================= --}}
        <div class="lg:col-span-2">
            @forelse($slipGaji as $s)
                <div class="card mb-4">
                    <div class="card-body flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border
                                         {{ $s->isFoto() ? 'badge-warning' : 'badge-primary' }} bg-surface-weak">
                                <i class="bi {{ $s->berkas?->icon() ?? 'bi-file-earmark' }} text-lg"
                                   aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h4 class="t-h4 truncate">{{ $s->periodeLabel() }}</h4>
                                <p class="mt-0.5 truncate text-xs text-text-muted">
                                    {{ $s->berkas?->original_name ?? __('slipGaji.file') }}
                                    @if ($s->berkas)
                                        &middot; {{ $s->berkas->ukuranTerbaca() }}
                                        &middot; {{ $s->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen') }}
                                    @endif
                                </p>
                                @if ($s->penghasilan !== null)
                                    <p class="mt-1 text-sm font-semibold text-text-primary">
                                        {{ __('slipGaji.penghasilan') }}: {{ formatRupiah($s->penghasilan) }}
                                    </p>
                                @endif
                                @if ($s->keterangan)
                                    <p class="mt-1 text-xs text-text-muted">{{ $s->keterangan }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            @if ($s->berkas)
                                <a href="{{ route('berkas.download', $s->berkas) }}" class="btn-outline btn-sm">
                                    <i class="bi bi-download" aria-hidden="true"></i> {{ __('slipGaji.download') }}
                                </a>
                            @endif

                            <form method="POST" action="{{ route('nasabah.slip-gaji.destroy', $s) }}"
                                  onsubmit="return confirm('{{ __('slipGaji.deleteConfirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ghost btn-sm text-danger-text">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                    <span class="sr-only">{{ __('slipGaji.deleteConfirm') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body flex flex-col items-center gap-3 py-12 text-center">
                        <i class="bi bi-file-earmark-text text-4xl text-text-muted" aria-hidden="true"></i>
                        <p class="text-sm text-text-muted">{{ __('slipGaji.empty') }}</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
