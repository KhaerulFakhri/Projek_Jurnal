@extends('layouts.app')

@section('title', __('report.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('report.title')],
    ];
@endphp

@section('content')
    <x-page-header :title="__('report.title')" :subtitle="__('report.subtitle')"
                   icon="bi-clipboard-data" color="blue">
        <a href="{{ route('admin.report.pdf', array_filter(request()->query())) }}"
           class="btn-outline">
            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> {{ __('report.exportPdf') }}
        </a>
        <a href="{{ route('admin.report.export', array_filter(request()->query())) }}"
           class="btn-outline">
            <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> {{ __('report.exportCsv') }}
        </a>
    </x-page-header>

    {{-- Ringkasan utama: On Progress vs Selesai --}}
    <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card :label="__('report.totalPengajuan')" :value="$ringkasan['total']"
                     icon="bi-files" color="blue" :countup="true" />
        <x-stat-card :label="__('report.onProgress')" :value="$ringkasan['on_progress']"
                     icon="bi-hourglass-split" color="amber" :countup="true"
                     :sub="__('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_on_progress'])" />
        <x-stat-card :label="__('report.selesai')" :value="$ringkasan['selesai']"
                     icon="bi-check2-all" color="green" :countup="true"
                     :sub="__('report.nilaiPembiayaan').' '.formatRupiah($ringkasan['nilai_selesai'])" />
        <x-stat-card :label="__('report.totalNilai')"
                     :value="formatRupiah($ringkasan['total_nilai'])" icon="bi-cash-stack"
                     color="blue" :countup="false" />
    </div>

    {{-- Rekap per status --}}
    <div class="card mb-5 overflow-hidden">
        <div class="border-b border-border-subtle px-5 py-4">
            <h2 class="t-h3 flex items-center gap-2">
                <i class="bi bi-bar-chart-line-up" aria-hidden="true"></i>
                {{ __('report.perStatus') }}
            </h2>
        </div>
        <div class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($perStatus as $s)
                <div class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-weak px-4 py-3">
                    <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
                    <span class="text-lg font-bold tabular-nums text-text-primary">{{ $s['jumlah'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Filter --}}
    <div class="card overflow-hidden reveal">
        <div class="flex flex-wrap items-center gap-3 border-b border-border-subtle px-4 py-3.5 sm:px-5">
            <form method="GET" action="{{ route('admin.report.index') }}"
                  class="flex flex-1 flex-wrap items-center gap-2">
                {{-- Tab kategori: On Progress / Selesai --}}
                <div class="inline-flex overflow-hidden rounded-lg border border-border-subtle text-text-secondary" role="tablist">
                    <a href="{{ route('admin.report.index', array_merge(request()->query(), ['kategori' => null])) }}"
                       class="px-3 py-2 text-sm font-medium transition @if ($kategori === null) bg-primary text-white @else hover:bg-surface-weak @endif">
                        {{ __('common.all') }}
                    </a>
                    <a href="{{ route('admin.report.index', array_merge(request()->query(), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS])) }}"
                       class="border-l border-border-subtle px-3 py-2 text-sm font-medium transition @if ($kategori === \App\Enums\StatusPengajuan::KATEGORI_ON_PROGRESS) bg-primary text-white @else hover:bg-surface-weak @endif">
                        {{ __('report.onProgress') }}
                    </a>
                    <a href="{{ route('admin.report.index', array_merge(request()->query(), ['kategori' => \App\Enums\StatusPengajuan::KATEGORI_SELESAI])) }}"
                       class="border-l border-border-subtle px-3 py-2 text-sm font-medium transition @if ($kategori === \App\Enums\StatusPengajuan::KATEGORI_SELESAI) bg-primary text-white @else hover:bg-surface-weak @endif">
                        {{ __('report.selesai') }}
                    </a>
                </div>

                <div class="relative min-w-[180px] flex-1">
                    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-faint"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('report.cariPlaceholder') }}"
                           class="form-input w-full pl-9" aria-label="{{ __('report.cariPlaceholder') }}">
                </div>
                <select name="status" class="form-select w-auto" aria-label="{{ __('table.status') }}">
                    <option value="">{{ __('common.allStatus') }}</option>
                    @foreach (\App\Enums\StatusPengajuan::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="form-input w-auto" aria-label="{{ __('report.dariTanggal') }}">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="form-input w-auto" aria-label="{{ __('report.sampaiTanggal') }}">
                <button type="submit" class="btn-primary btn-sm">
                    <i class="bi bi-funnel" aria-hidden="true"></i> {{ __('common.filter') }}
                </button>
                @if (request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                    <a href="{{ route('admin.report.index', $kategori ? ['kategori' => $kategori] : []) }}"
                       class="btn-outline btn-sm">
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
                        <th>{{ __('table.noFormulir') }}</th>
                        <th>{{ __('common.nasabah') }}</th>
                        <th>{{ __('produk.griya') }}</th>
                        <th class="text-right">{{ __('report.nilaiPembiayaan') }}</th>
                        <th>{{ __('report.noRekening') }}</th>
                        <th>{{ __('table.status') }}</th>
                        <th>{{ __('slipGaji.title') }}</th>
                        <th>{{ __('table.tanggal') }}</th>
                        <th><span class="sr-only">{{ __('common.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $idx => $p)
                        <tr>
                            <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">
                                {{ ($pengajuans->currentPage() - 1) * $pengajuans->perPage() + $idx + 1 }}
                            </td>
                            <td data-label="{{ __('table.noFormulir') }}" class="font-medium tabular-nums text-text-primary">
                                {{ $p->no_pengajuan }}
                            </td>
                            <td data-label="{{ __('common.nasabah') }}">
                                {{ $p->user?->name ?? $p->nama_pemohon }}
                                @if ($p->user)
                                    <span class="block text-xs text-text-muted">#{{ $p->user->id }}</span>
                                @endif
                            </td>
                            <td data-label="{{ __('produk.griya') }}">{{ $p->tujuan_pembiayaan }}</td>
                            <td data-label="{{ __('report.nilaiPembiayaan') }}" class="text-right tabular-nums">
                                {{ formatRupiah($p->nilai_pembiayaan) }}
                            </td>
                            <td data-label="{{ __('report.noRekening') }}" class="tabular-nums">
                                {{ $p->no_rekening ? '•••• ' . substr($p->no_rekening, -4) : '-' }}
                            </td>
                            <td data-label="{{ __('table.status') }}">
                                <span class="badge {{ $p->statusBadgeClass() }}">{{ $p->statusLabel() }}</span>
                                <span class="mt-0.5 block text-xs font-normal text-text-muted">{{ $p->kategoriStatusLabel() }}</span>
                            </td>
                            <td data-label="{{ __('slipGaji.title') }}" class="tabular-nums">
                                @if (($p->user?->slip_gaji_count ?? 0) > 0)
                                    <span class="badge badge-warning">{{ $p->user->slip_gaji_count }}</span>
                                @else
                                    <span class="text-text-faint">-</span>
                                @endif
                            </td>
                            <td data-label="{{ __('table.tanggal') }}">
                                {{ ($p->submitted_at ?? $p->created_at)?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="actions">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.pengajuan.show', $p) }}" class="btn-outline btn-sm">
                                        <i class="bi bi-eye" aria-hidden="true"></i> {{ __('common.view') }}
                                    </a>
                                    <a href="{{ route('admin.pengajuan.pdf', $p) }}" class="btn-outline btn-sm"
                                       title="{{ __('report.pdfFormulir') }}">
                                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                                        <span class="sr-only">{{ __('report.pdfFormulir') }}</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-table-empty :colspan="10" :message="__('report.empty')"
                                       :sub="__('report.emptySub')" icon="bi-clipboard-data" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border-subtle px-4 py-3.5">{{ $pengajuans->links() }}</div>
    </div>
@endsection
