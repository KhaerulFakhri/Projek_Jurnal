@extends('layouts.app')

@section('title', __('slipGaji.adminTitle'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('slipGaji.adminTitle')],
    ];
@endphp

@section('content')
    <x-page-header :title="__('slipGaji.adminTitle')" :subtitle="__('slipGaji.adminSubtitle')"
                   icon="bi-cash-coin" color="green">
        <a href="{{ route('admin.slip-gaji.pdf', request()->query()) }}" class="btn-outline">
            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> PDF
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn-outline">
            <i class="bi bi-people" aria-hidden="true"></i> {{ __('users.title') }}
        </a>
    </x-page-header>

    <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card :label="__('slipGaji.totalSlipGaji')" :value="$totalSlipGaji"
                     icon="bi-cash-coin" color="green" :countup="true" />
        <x-stat-card :label="__('slipGaji.totalNasabahPengirim')" :value="$nasabahPengirim"
                     icon="bi-people" color="blue" :countup="true" />
        <x-stat-card :label="__('slipGaji.totalBulanIni')" :value="$totalBulanIni"
                     icon="bi-calendar-check" color="amber" :countup="true" />
        <x-stat-card :label="__('slipGaji.totalFoto')" :value="$totalFoto"
                     icon="bi-file-earmark-image" color="neutral" :countup="true" />
    </div>

    <div class="card overflow-hidden reveal">
        <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
            <form method="GET" action="{{ route('admin.slip-gaji.index') }}"
                  class="flex flex-1 flex-wrap items-center gap-2">
                <div class="relative min-w-[180px] flex-1">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('slipGaji.cariPlaceholder') }}"
                           class="form-input w-full pl-9" aria-label="{{ __('slipGaji.cariPlaceholder') }}">
                </div>
                <select name="jenis" class="form-select w-auto" aria-label="{{ __('slipGaji.jenisBerkas') }}">
                    <option value="">{{ __('common.allStatus') }}</option>
                    <option value="foto" @selected(request('jenis') === 'foto')>{{ __('slipGaji.foto') }}</option>
                    <option value="dokumen" @selected(request('jenis') === 'dokumen')>{{ __('slipGaji.dokumen') }}</option>
                </select>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="form-input w-auto" aria-label="{{ __('slipGaji.dariPeriode') }}">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="form-input w-auto" aria-label="{{ __('slipGaji.sampaiPeriode') }}">
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel" aria-hidden="true"></i> {{ __('common.filter') }}
                </button>
                @if (request()->hasAny(['search', 'jenis', 'date_from', 'date_to']))
                    <a href="{{ route('admin.slip-gaji.index') }}" class="btn-outline btn-sm">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> {{ __('common.reset') }}
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>{{ __('common.no') }}</th>
                        <th>{{ __('common.nasabah') }}</th>
                        <th>{{ __('slipGaji.periode') }}</th>
                        <th>{{ __('slipGaji.penghasilan') }}</th>
                        <th>{{ __('slipGaji.jenisBerkas') }}</th>
                        <th>{{ __('slipGaji.file') }}</th>
                        <th>{{ __('table.tanggal') }}</th>
                        <th><span class="sr-only">{{ __('common.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($slipGaji as $idx => $s)
                        <tr>
                            <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">
                                {{ ($slipGaji->currentPage() - 1) * $slipGaji->perPage() + $idx + 1 }}
                            </td>
                            <td data-label="{{ __('common.nasabah') }}" class="font-medium text-text-primary">
                                {{ $s->user?->name ?? '-' }}
                                @if ($s->user?->no_rekening)
                                    <span class="mt-0.5 block text-xs font-normal tabular-nums text-text-muted">
                                        {{ $s->user->no_rekening }}
                                    </span>
                                @endif
                            </td>
                            <td data-label="{{ __('slipGaji.periode') }}" class="whitespace-nowrap">
                                {{ $s->periodeLabel() }}
                            </td>
                            <td data-label="{{ __('slipGaji.penghasilan') }}" class="tabular-nums">
                                {{ $s->penghasilan !== null ? formatRupiah($s->penghasilan) : '-' }}
                            </td>
                            <td data-label="{{ __('slipGaji.jenisBerkas') }}">
                                <span class="badge {{ $s->isFoto() ? 'badge-warning' : 'badge-primary' }}">
                                    <i class="bi {{ $s->isFoto() ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf' }}"></i>
                                    {{ $s->isFoto() ? __('slipGaji.foto') : __('slipGaji.dokumen') }}
                                </span>
                            </td>
                            <td data-label="{{ __('slipGaji.file') }}" class="max-w-[220px]">
                                @if ($s->berkas)
                                    <span class="block truncate text-xs text-text-secondary">
                                        {{ $s->berkas->original_name }}
                                    </span>
                                    <span class="mt-0.5 block text-xs text-text-faint">
                                        {{ $s->berkas->ukuranTerbaca() }}
                                    </span>
                                @else
                                    <span class="text-text-faint">-</span>
                                @endif
                            </td>
                            <td data-label="{{ __('table.tanggal') }}" class="whitespace-nowrap">
                                {{ $s->created_at->format('d M Y') }}
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.slip-gaji.show', $s) }}" class="btn-outline btn-sm">
                                    <i class="bi bi-eye" aria-hidden="true"></i> {{ __('common.view') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <x-table-empty :colspan="8" :message="__('slipGaji.adminEmpty')"
                                       :sub="__('slipGaji.adminEmptySub')" icon="bi-cash-coin" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border-subtle px-4 py-3.5">{{ $slipGaji->links() }}</div>
    </div>
@endsection
