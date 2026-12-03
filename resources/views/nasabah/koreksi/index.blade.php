@extends('layouts.app')

@section('title', __('menu.koreksi'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')], ['label' => __('menu.koreksi')]]; @endphp

@section('content')
<x-page-header :title="__('koreksi.title')" :subtitle="__('nasabah.koreksiDesc')" icon="bi-megaphone" color="red"
               :count="$laporans->total() . ' ' . __('koreksi.count')" />

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('koreksi.source') }}</th>
                    <th>{{ __('koreksi.berkas') }}</th>
                    <th>{{ __('table.tanggal') }}</th>
                    <th>{{ __('koreksi.catatan') }}</th>
                    <th>{{ __('koreksi.respond') }}</th>
                    <th>{{ __('table.status') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse($laporans as $l)
                <tr>
                    <td data-label="{{ __('koreksi.source') }}">
                        <span class="badge {{ $l->sumber === 'bast' ? 'badge-warning' : 'badge-info' }}">{{ $l->sumberLabel() }}</span>
                    </td>
                    <td data-label="{{ __('koreksi.berkas') }}" class="font-medium text-text-primary">{{ $l->target() ?? '-' }}</td>
                    <td data-label="{{ __('table.tanggal') }}">{{ $l->created_at->format('d M Y H:i') }}</td>
                    <td data-label="{{ __('koreksi.catatan') }}">{{ \Illuminate\Support\Str::limit($l->catatan, 80) }}</td>
                    <td data-label="{{ __('koreksi.respond') }}">
                        @if($l->respon)
                            <span class="text-text-secondary">{{ \Illuminate\Support\Str::limit($l->respon, 60) }}</span>
                        @else
                            <span class="text-text-faint">-</span>
                        @endif
                    </td>
                    <td data-label="{{ __('table.status') }}"><span class="badge {{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('koreksi.empty')" :sub="__('koreksi.emptySub')" icon="bi-megaphone" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $laporans->links() }}</div>
</div>
@endsection