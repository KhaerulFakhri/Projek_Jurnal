@extends('layouts.app')

@section('title', __('menu.kelolaBast'))


@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.kelolaBast'), 'url' => route('admin.bast.index')],
        ['label' => $bastGroup->nama_nasabah ?? '-'],
    ];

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
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">BAST - {{ $bastGroup->nama_nasabah ?? '-' }}</h2>
                    <p class="text-sm text-text-muted">{{ __('bast.manageDesc') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.bast.index') }}" class="btn-outline">
                <i class="bi bi-arrow-left"></i> {{ __('common.back') }}
            </a>
        </div>
    </div>

    {{-- Form BAST --}}
    <form method="POST" action="{{ route('admin.bast.update', $bastGroup->id) }}">
        @csrf
        @method('PUT')

        <div class="card reveal in-view overflow-hidden p-0">
            <div class="card-header">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-md"><i class="bi bi-clipboard-check"></i></span>
                    <h3 class="font-bold">{{ __('bast.documentList') }}</h3>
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
                            <th class="w-80">{{ __('bast.berkas') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($bastItems as $index => $item)
                        @php
                            $itemKey = \App\Models\BastDokumen::getDocKey($item);
                            $existing = $allBast->get($itemKey);
                            $statusBast = $existing?->statusBast();
                        @endphp
                        <tr>
                            <td class="font-medium">{{ $index + 1 }}</td>
                            <td class="font-medium">{{ $item }}</td>
                            <td>
                                <select name="bast_status[{{ $itemKey }}]" class="form-select">
                                    <option value="">-- {{ __('common.choose') }} --</option>
                                    @foreach($statusOptions as $opt)
                                        <option value="{{ $opt }}" @selected($existing && $existing->status === $opt)>{{ $opt === 'Ada' ? __('bast.statusAda') : __('bast.statusTidakAda') }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="date" name="bast_tanggal[{{ $itemKey }}]" class="form-input" value="{{ $existing?->tanggal_penerimaan?->format('Y-m-d') ?? '' }}">
                            </td>
                            <td>
                                <input type="text" name="bast_keterangan[{{ $itemKey }}]" class="form-input" placeholder="{{ __('bast.description') }}" value="{{ $existing?->keterangan ?? '' }}">
                            </td>
                            <td>
                                <div class="space-y-2">
                                    <span class="badge {{ $existing?->statusBadgeClass() ?? 'badge-danger' }}">
                                        <i class="bi {{ $statusBast?->icon() ?? 'bi-dash-circle' }}"></i> {{ $statusBast?->label() ?? __('bast.statusBelum') }}
                                    </span>

                                    @if($existing && $existing->berkas)
                                        <a href="{{ route('berkas.download', $existing->berkas) }}" class="btn-outline btn-sm w-full">
                                            <i class="bi {{ $existing->berkas->icon() }}"></i> {{ $existing->berkas->original_name }}
                                        </a>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($statusBast?->menungguVerifikasi())
                                            <form method="POST" action="{{ route('admin.bast.verify', $existing) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="diterima">
                                                <button type="submit" class="btn-success btn-sm"><i class="bi bi-check-circle"></i> {{ __('bast.accept') }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.bast.verify', $existing) }}" onsubmit="return confirm('{{ __('bast.reject') }}?')">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="btn-danger btn-sm"><i class="bi bi-x-circle"></i> {{ __('bast.reject') }}</button>
                                            </form>
                                        @elseif($statusBast?->perluDilengkapi())
                                            <details class="w-full">
                                                <summary class="cursor-pointer select-none text-xs font-semibold text-warning-text">
                                                    <i class="bi bi-megaphone"></i> {{ __('bast.requestMissing') }}
                                                </summary>
                                                <form method="POST" action="{{ route('admin.bast.minta-lengkapi', $existing) }}" class="mt-2 space-y-2 rounded-lg border border-border-subtle bg-surface-weak p-2">
                                                    @csrf
                                                    <input type="text" name="instruksi" maxlength="2000" placeholder="{{ __('bast.missingText') }}" class="form-input w-full text-xs">
                                                    <div class="flex items-center gap-2">
                                                        <input type="date" name="tenggat" min="{{ now()->toDateString() }}" class="form-input w-full text-xs">
                                                        <button type="submit" class="btn-warning btn-xs"><i class="bi bi-send"></i></button>
                                                    </div>
                                                </form>
                                            </details>
                                        @endif
                                    </div>
                                </div>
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
                <input type="checkbox" name="is_draft" value="1" @checked(old('is_draft', $bastGroup->is_draft)) class="h-4 w-4 rounded border-border-subtle text-bsi-gold-600 focus:ring-bsi-gold-500">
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
