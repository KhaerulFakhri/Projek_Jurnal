@extends('layouts.app')

@push('styles')
    @vite('resources/css/form-paper.css')
@endpush

@section('title', __('bast.title') . ' - ' . $group->nama_nasabah)

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.dataBast'), 'url' => route('nasabah.bast.index')],
        ['label' => $group->nama_nasabah ?? '-'],
    ];

    $total = $items->count();
    $complete = $items->filter(fn ($item) => $item->sudahDiterima())->count();
    $menunggu = $items->filter(fn ($item) => $item->statusBast()->menungguVerifikasi())->count();
    $isDraft = (int) $items->first()?->is_draft === 1;

    $formatUpload = strtoupper(implode(', ', [
        ...config('berkas.extensi_dokumen'),
        ...config('berkas.extensi_foto'),
    ]));
@endphp

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="no-print card p-0 reveal in-view">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-lg">
                    <i class="bi bi-clipboard-check text-xl"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ $group->nama_nasabah ?? '-' }}</h2>
                    <p class="text-sm text-text-muted">
                        {{ $group->pengajuan?->no_pengajuan ?? __('bast.notLinked') }}
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($isDraft)
                    <span class="badge badge-warning"><i class="bi bi-pencil-square"></i> {{ __('bast.statusDraft') }}</span>
                @endif
                <span class="badge {{ $complete == $total && $total > 0 ? 'badge-success' : ($complete > 0 ? 'badge-warning' : 'badge-danger') }}">
                    {{ $complete }}/{{ $total }} {{ __('bast.progress') }}
                </span>
                @if($menunggu > 0)
                    <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> {{ $menunggu }} {{ __('bast.menungguCount') }}</span>
                @endif
                <a href="{{ route('nasabah.bast.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            </div>
        </div>
        <div class="px-6 py-3.5 text-sm text-text-muted">
            {{ __('bast.customerDocsDesc') }}
        </div>
    </div>

    {{-- Checklist dokumen --}}
    <div class="card overflow-hidden reveal">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">{{ __('common.no') }}</th>
                        <th>{{ __('bast.documentName') }}</th>
                        <th class="w-44">{{ __('table.status') }}</th>
                        <th class="w-64">{{ __('bast.berkas') }}</th>
                        <th class="w-64">{{ __('bast.upload') }}</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $i => $item)
                    @php
                        $statusBast = $item->statusBast();
                        $berkas = $item->berkas;
                        $bisaUpload = $statusBast->perluDilengkapi();
                    @endphp
                    <tr>
                        <td class="font-medium text-text-primary">{{ $i + 1 }}</td>
                        <td class="font-medium text-text-primary">{{ $item->nama_dokumen }}</td>
                        <td>
                            <span class="badge {{ $item->statusBadgeClass() }}">
                                <i class="bi {{ $item->statusBast()->icon() }}"></i> {{ $item->statusLabel() }}
                            </span>
                        </td>
                        <td>
                            @if($berkas)
                                <a href="{{ route('berkas.download', $berkas) }}" class="btn-outline btn-sm">
                                    <i class="bi {{ $berkas->icon() }}"></i> {{ $berkas->original_name }}
                                </a>
                                @if($item->uploaded_at)
                                    <p class="mt-1 text-xs text-text-muted">{{ __('bast.uploadedAt') }}: {{ $item->uploaded_at->format('d M Y H:i') }}</p>
                                @endif
                            @else
                                <span class="text-xs text-text-faint">-</span>
                            @endif
                        </td>
                        <td>
                            @if($bisaUpload)
                                <form method="POST" action="{{ route('nasabah.bast.upload', $item) }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-2">
                                    @csrf
                                    <div class="min-w-[180px] flex-1">
                                        <input type="file" name="berkas" id="berkas_{{ $item->id }}" required
                                               accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx"
                                               class="form-input w-full @error('berkas') error @enderror">
                                        <p class="form-hint">{{ $formatUpload }}</p>
                                        @error('berkas')<p class="form-hint text-danger-text">{{ $message }}</p>@enderror
                                    </div>
                                    <button type="submit" class="btn-warning btn-sm">
                                        <i class="bi bi-cloud-arrow-up"></i> {{ $berkas ? __('kekurangan.uploadAgain') : __('bast.upload') }}
                                    </button>
                                </form>
                            @elseif($statusBast->menungguVerifikasi())
                                <span class="text-xs font-medium text-warning-text"><i class="bi bi-hourglass-split"></i> {{ __('kekurangan.alreadyFulfilled') }}</span>
                            @else
                                <span class="text-xs font-medium text-success-text"><i class="bi bi-check-circle"></i> {{ __('kekurangan.statusDiterima') }}</span>
                            @endif

                            @if($item->catatan_admin)
                                <p class="mt-1.5 text-xs text-text-muted"><i class="bi bi-chat-left-text"></i> {{ $item->catatan_admin }}</p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <x-table-empty :colspan="5" :message="__('bast.emptyDocs')" icon="bi-clipboard-x" />
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection