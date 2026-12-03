@extends('layouts.app')

@section('title', __('bast.createTitle'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('bast.createTitle')]]; @endphp

@php
    $statusOptions = ['Ada', 'Tidak Ada'];
@endphp

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg shadow-bsi-gold-600/30">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ __('bast.createTitle') }}</h2>
                    <p class="text-sm text-text-muted">{{ __('bast.createDesc') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.bast.index') }}" class="btn-outline">
                <i class="bi bi-arrow-left"></i> {{ __('common.back') }}
            </a>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.bast.store') }}">
        @csrf

        <div class="card reveal in-view overflow-hidden p-0">
            <div class="card-header">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                    <h3 class="font-bold">{{ __('bast.documentList') }}</h3>
                </div>
            </div>

            <div class="space-y-4 border-b border-border-subtle px-6 py-4">
                @if($pengajuan)
                    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-warning-border bg-warning-bg px-4 py-3 text-sm text-warning-text">
                        <i class="bi bi-link-45deg"></i>
                        <span>{{ __('bast.linkedToForm') }}:
                            <a href="{{ route('admin.pengajuan.show', $pengajuan) }}" class="font-semibold underline hover:no-underline">{{ $pengajuan->no_pengajuan }}</a>
                            @if($pengajuan->nama_pemohon) — {{ $pengajuan->nama_pemohon }}@endif
                        </span>
                        <a href="{{ route('admin.bast.create') }}" class="ms-auto text-xs font-semibold underline hover:no-underline"><i class="bi bi-x-lg"></i> {{ __('bast.unlink') }}</a>
                    </div>
                    <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
                @endif
                <div>
                    <label for="nama_nasabah" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('bast.customerName') }}</label>
                    <input type="text" name="nama_nasabah" id="nama_nasabah" class="form-input max-w-xl" placeholder="{{ __('bast.namePlaceholder') }}" value="{{ old('nama_nasabah', $pengajuan->nama_pemohon ?? '') }}">
                    @error('nama_nasabah')
                        <p class="mt-1 text-sm text-danger-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th class="w-12">{{ __('common.no') }}</th>
                            <th>{{ __('bast.documentName') }}</th>
                            <th class="w-44">{{ __('table.status') }}</th>
                            <th class="w-48">{{ __('table.tanggal') }}</th>
                            <th>{{ __('bast.description') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($bastItems as $index => $item)
                        @php
                            $itemKey = \App\Models\BastDokumen::getDocKey($item);
                        @endphp
                        <tr>
                            <td class="font-medium">{{ $index + 1 }}</td>
                            <td class="font-medium">{{ $item }}</td>
                            <td>
                                <select name="bast_status[{{ $itemKey }}]" class="form-select">
                                    <option value="">-- {{ __('common.choose') }} --</option>
                                    @foreach($statusOptions as $opt)
                                        <option value="{{ $opt }}" @selected((string) old("bast_status.{$itemKey}") === $opt)>{{ $opt === 'Ada' ? __('bast.statusAda') : __('bast.statusTidakAda') }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="date" name="bast_tanggal[{{ $itemKey }}]" class="form-input">
                            </td>
                            <td>
                                <input type="text" name="bast_keterangan[{{ $itemKey }}]" class="form-input" placeholder="{{ __('bast.description') }}">
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap items-center justify-end gap-3 pt-4">
            <label class="me-auto inline-flex items-center gap-2 text-sm font-medium text-text-secondary">
                <input type="checkbox" name="is_draft" value="1" @checked(old('is_draft', true)) class="h-4 w-4 rounded border-border-subtle text-bsi-gold-600 focus:ring-bsi-gold-500">
                {{ __('bast.saveAsDraft') }}
            </label>
            <a href="{{ route('admin.bast.index') }}" class="btn-outline">
                <i class="bi bi-x-lg"></i> {{ __('common.cancel') }}
            </a>
            <button type="submit" class="btn-warning">
                <i class="bi bi-check2-circle"></i> {{ __('bast.save') }}
            </button>
        </div>
    </form>

</div>
@endsection


