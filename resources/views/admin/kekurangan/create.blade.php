@extends('layouts.app')

@section('title', __('kekurangan.createTitle'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kekuranganAdmin'), 'url' => route('admin.kekurangan.index')],
        ['label' => __('kekurangan.createTitle')],
    ];
@endphp

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <i class="bi bi-folder2-open text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ __('kekurangan.createTitle') }}</h2>
                    <p class="text-sm text-text-muted">{{ __('kekurangan.createSub') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.kekurangan.index') }}" class="btn-outline">
                <i class="bi bi-arrow-left"></i> {{ __('common.back') }}
            </a>
        </div>
    </div>

    {{-- Pilih pengajuan --}}
    <div class="card reveal in-view p-0">
        <div class="card-header">
            <h3 class="font-bold">{{ __('kekurangan.chooseForm') }}</h3>
        </div>
        <form method="GET" action="{{ route('admin.kekurangan.create') }}" class="p-5">
            <div class="flex flex-wrap items-start gap-3">
                <div class="min-w-[280px] flex-1">
                    <select name="formulir" class="form-select w-full">
                        <option value="">-- {{ __('kekurangan.selectForm') }} --</option>
                        @foreach($pengajuans as $p)
                            <option value="{{ $p->id }}" @selected($pengajuan && $pengajuan->id === $p->id)>
                                {{ $p->nama_pemohon ?: 'Tanpa Nama' }} - {{ $p->no_pengajuan ?: '#' . $p->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel"></i> {{ __('common.filter') }}
                </button>
            </div>
            <p class="mt-2 text-xs text-text-muted">{{ __('kekurangan.chooseFormHint') }}</p>
        </form>
    </div>

    @if($pengajuan)
        <form method="POST" action="{{ route('admin.kekurangan.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="formulir_id" value="{{ $pengajuan->id }}">

            {{-- Checklist BAST --}}
            <div class="card reveal in-view p-0">
                <div class="card-header">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                        <h3 class="font-bold">{{ $pengajuan->nama_pemohon ?: 'Tanpa Nama' }} - {{ $pengajuan->no_pengajuan ?: '#' . $pengajuan->id }}</h3>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th class="w-12">{{ __('common.no') }}</th>
                                <th>{{ __('bast.documentName') }}</th>
                                <th class="w-40">{{ __('table.status') }}</th>
                                <th class="w-40">{{ __('kekurangan.alreadyRequested') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($bastItems as $index => $item)
                            @php
                                $row = $bastRows->get($item);
                                $finished = $row && $row->sudahDiterima();
                                $checked = old('bast_items', null) === null
                                    ? ($preselect !== 0 && $row && (int) $row->id === (int) $preselect)
                                    : in_array($item, old('bast_items', []), true);
                            @endphp
                            <tr class="{{ $finished ? 'opacity-60' : '' }}">
                                <td class="font-medium">{{ $index + 1 }}</td>
                                <td class="font-medium">{{ $item }}</td>
                                <td>
                                    @if($row)
                                        <span class="badge {{ $row->statusBadgeClass() }}">{{ $row->statusLabel() }}</span>
                                    @else
                                        <span class="badge badge-danger">{{ __('bast.statusBelum') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($finished)
                                        <span class="text-xs text-success-text"><i class="bi bi-check-circle"></i> {{ __('kekurangan.statusDiterima') }}</span>
                                    @elseif($row && $row->kekuranganBerkas->isNotEmpty())
                                        @php
                                            $openCount = $row->kekuranganBerkas->filter(fn ($r) => $r->status->masihTerbuka() || $r->status->value === 'menunggu_verifikasi')->count();
                                        @endphp
                                        @if($openCount > 0)
                                            <span class="text-xs text-warning-text"><i class="bi bi-exclamation-triangle"></i> {{ $openCount }}x</span>
                                        @else
                                            <span class="text-xs text-text-faint"><i class="bi bi-check-circle"></i> pernah</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-text-faint">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(!$finished)
                                        <input type="checkbox" name="bast_items[]" value="{{ $item }}" @checked($checked) class="h-4 w-4">
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @error('bast_items')
                    <p class="px-5 py-2 text-sm text-danger-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- Instruksi & tenggat --}}
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold">{{ __('kekurangan.instruksi') }}</h3></div>
                <div class="card-body space-y-4">
                    <div>
                        <label for="instruksi" class="form-label">{{ __('kekurangan.instruksi') }} <span class="text-danger-text">*</span></label>
                        <textarea name="instruksi" id="instruksi" rows="3" maxlength="2000" required
                                  class="form-input w-full @error('instruksi') error @enderror"
                                  placeholder="{{ __('kekurangan.instruksiPlaceholder') }}">{{ old('instruksi') }}</textarea>
                        @error('instruksi')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tenggat" class="form-label">{{ __('kekurangan.tenggat') }}</label>
                        <input type="date" name="tenggat" id="tenggat" value="{{ old('tenggat') }}" min="{{ now()->toDateString() }}" class="form-input w-full sm:w-64">
                        @error('tenggat')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Dokumen bebas --}}
            <div class="card reveal in-view p-0">
                <div class="card-header"><h3 class="font-bold">{{ __('kekurangan.customDoc') }}</h3></div>
                <div class="card-body space-y-4">
                    <p class="text-xs text-text-muted">{{ __('kekurangan.customDocHint') }}</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama_berkas" class="form-label">{{ __('kekurangan.customDocName') }}</label>
                            <input type="text" name="nama_berkas" id="nama_berkas" maxlength="255" value="{{ old('nama_berkas') }}" class="form-input w-full">
                        </div>
                        <div>
                            <label for="kategori" class="form-label">{{ __('kekurangan.category') }}</label>
                            <select name="kategori" id="kategori" class="form-select w-full">
                                @foreach($kategoris as $val => $label)
                                    <option value="{{ $val }}" @selected(old('kategori', 'dokumen') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.kekurangan.index') }}" class="btn-outline">
                    <i class="bi bi-x-lg"></i> {{ __('common.cancel') }}
                </a>
                <button type="submit" class="btn-warning">
                    <i class="bi bi-send"></i> {{ __('kekurangan.send') }}
                </button>
            </div>
        </form>
    @else
        <div class="card">
            <div class="card-body flex flex-col items-center gap-3 py-14 text-center">
                <i class="bi bi-folder2-open text-4xl text-text-muted" aria-hidden="true"></i>
                <p class="text-sm text-text-muted">{{ __('kekurangan.noFormSelected') }}</p>
            </div>
        </div>
    @endif

</div>
@endsection