@extends('layouts.app')

@section('title', __('menu.berkas'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.berkas')],
    ];

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
@endphp

@section('content')
    <x-page-header :title="__('berkas.title')" :subtitle="__('berkas.subtitle')"
                   icon="bi-folder2-open" color="green">
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- ================= FORM UNGGAH ================= --}}
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-body">
                    <h3 class="t-h3 mb-1">{{ __('berkas.add') }}</h3>
                    <p class="mb-4 text-xs text-text-muted">{{ __('berkas.addHint') }}</p>

                    <form method="POST" action="{{ route('nasabah.berkas.store') }}" enctype="multipart/form-data"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label for="jenis" class="form-label">
                                {{ __('berkas.jenis') }} <span class="text-danger-text">*</span>
                            </label>
                            <select name="jenis" id="jenis" class="form-select w-full @error('jenis') error @enderror">
                                <option value="ktp" {{ old('jenis') === 'ktp' ? 'selected' : '' }}>{{ __('berkas.jenisKtp') }}</option>
                                <option value="kk" {{ old('jenis') === 'kk' ? 'selected' : '' }}>{{ __('berkas.jenisKk') }}</option>
                                <option value="slip_gaji" {{ old('jenis') === 'slip_gaji' ? 'selected' : '' }}>{{ __('berkas.jenisSlipGaji') }}</option>
                                <option value="lainnya" {{ old('jenis') === 'lainnya' ? 'selected' : '' }}>{{ __('berkas.jenisLainnya') }}</option>
                            </select>
                            @error('jenis')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div id="berkas-nama-lainnya-wrap" @if(old('jenis') !== 'lainnya') style="display:none" @endif>
                            <label for="nama_lainnya" class="form-label">{{ __('berkas.namaLainnya') }}</label>
                            <input type="text" name="nama_lainnya" id="nama_lainnya" value="{{ old('nama_lainnya') }}"
                                   maxlength="255" placeholder="{{ __('berkas.namaLainnyaPlaceholder') }}"
                                   class="form-input w-full @error('nama_lainnya') error @enderror">
                            @error('nama_lainnya')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="keterangan" class="form-label">{{ __('berkas.keterangan') }}</label>
                            <textarea name="keterangan" id="keterangan" rows="2" maxlength="1000"
                                      class="form-input w-full @error('keterangan') error @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="berkas" class="form-label">
                                {{ __('berkas.file') }} <span class="text-danger-text">*</span>
                            </label>
                            <input type="file" name="berkas" id="berkas" required
                                   accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx"
                                   class="form-input w-full @error('berkas') error @enderror">
                            <p class="form-hint">{{ $formatUpload }}</p>
                            @error('berkas')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> {{ __('berkas.add') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= DAFTAR BERKAS ================= --}}
        <div class="lg:col-span-2">
            @forelse($berkas as $b)
                @php
                    $bast = $bastByBerkas->get($b->id);
                    $slipGaji = $slipGajiById->get($b->id);
                    $bolehHapus = $b->kekurangan_berkas_id === null
                        && $bast === null
                        && $slipGaji === null;
                @endphp
                <div class="card mb-4">
                    <div class="card-body flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-weak text-text-muted ring-1 ring-border-subtle">
                                @if($b->isFoto())
                                    <img src="{{ route('berkas.preview', $b) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <i class="bi {{ $b->icon() }} text-lg" aria-hidden="true"></i>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <h4 class="t-h4 truncate">{{ $b->nama_berkas }}</h4>
                                <p class="mt-0.5 truncate text-xs text-text-muted">
                                    {{ $b->original_name }}
                                    &middot; {{ $b->ukuranTerbaca() }}
                                    &middot; {{ $b->ekstensiLabel() }} &middot; {{ $b->created_at->format('d M Y H:i') }}
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    @if($bast)
                                        <a href="{{ route('nasabah.bast.index') }}" class="badge badge-primary">
                                            <i class="bi bi-clipboard-check" aria-hidden="true"></i> {{ __('menu.dataBast') }} &middot; {{ $bast->nama_dokumen }}
                                        </a>
                                        <span class="badge {{ $bast->statusBadgeClass() }}">{{ $bast->statusLabel() }}</span>
                                    @elseif($slipGaji)
                                        <a href="{{ route('nasabah.slip-gaji.index') }}" class="badge badge-primary">
                                            <i class="bi bi-cash-coin" aria-hidden="true"></i> {{ __('slipGaji.title') }}
                                        </a>
                                    @elseif($b->kekuranganBerkas)
                                        <span class="badge badge-warning">
                                            <i class="bi bi-folder2-open" aria-hidden="true"></i> {{ __('berkas.requestAnswer') }} &middot; {{ $b->kekuranganBerkas->nama_berkas }}
                                        </span>
                                        <span class="badge {{ $b->kekuranganBerkas->statusBadgeClass() }}">{{ $b->kekuranganBerkas->statusLabel() }}</span>
                                    @else
                                        <span class="badge badge-secondary"><i class="bi bi-folder2-open" aria-hidden="true"></i> {{ __('berkas.personal') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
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
                            <a href="{{ route('berkas.download', $b) }}" class="btn-outline btn-sm"
                               title="{{ __('common.download') }}">
                                <i class="bi bi-download" aria-hidden="true"></i>
                            </a>
                            @if($bolehHapus)
                                <form method="POST" action="{{ route('nasabah.berkas.destroy', $b) }}"
                                      onsubmit="return confirm('{{ __('berkas.deleteConfirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost btn-sm text-danger-text">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                        <span class="sr-only">{{ __('berkas.deleteConfirm') }}</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body flex flex-col items-center gap-3 py-12 text-center">
                        <i class="bi bi-folder2-open text-4xl text-text-muted" aria-hidden="true"></i>
                        <p class="text-sm text-text-muted">{{ __('berkas.empty') }}</p>
                        <p class="text-xs text-text-muted">{{ __('berkas.emptySub') }}</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
    @include('partials.berkas-preview')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('jenis');
        var wrap = document.getElementById('berkas-nama-lainnya-wrap');
        if (!select || !wrap) return;

        function toggleLainnya() {
            wrap.style.display = select.value === 'lainnya' ? '' : 'none';
        }

        select.addEventListener('change', toggleLainnya);
        toggleLainnya();
    });
</script>
@endpush