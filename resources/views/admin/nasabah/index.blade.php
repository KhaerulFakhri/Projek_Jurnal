@extends('layouts.app')

@section('title', __('dataNasabah.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title')],
    ];
@endphp

@section('content')
<x-page-header :title="__('dataNasabah.title')" :subtitle="__('dataNasabah.subtitle')" icon="bi-people" color="green"
               :count="$nasabahs->total() . ' ' . __('dataNasabah.count')" />

<div class="alert alert-info mb-5 flex items-start gap-3" role="note">
    <i class="bi bi-info-circle mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
    <div>
        <p class="font-semibold">{{ __('dataNasabah.sourceTitle') }}</p>
        <p class="text-sm opacity-90">{{ __('dataNasabah.sourceDesc') }}</p>
    </div>
</div>

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('dataNasabah.search') }}" class="form-input" aria-label="{{ __('dataNasabah.search') }}">
    <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        <option value="aktif" @selected(request('status') === 'aktif')>{{ __('users.active') }}</option>
        <option value="tidak_aktif" @selected(request('status') === 'tidak_aktif')>{{ __('users.deactivate') }}</option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.nasabah.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('dataNasabah.nasabah') }}</th>
                    <th>{{ __('profile.nik') }}</th>
                    <th>{{ __('profile.noRekening') }}</th>
                    <th>{{ __('profile.noHp') }}</th>
                    <th>{{ __('profile.kotaKab') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($nasabahs as $n)
                <tr>
                    <td data-label="{{ __('dataNasabah.nasabah') }}">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-surface-weak text-xs font-bold text-text-muted ring-1 ring-border-subtle">
                                @if($n->urlFotoProfil())
                                    <img src="{{ route('foto.profil', $n) }}" alt="{{ $n->name }}" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr($n->name, 0, 1)) }}
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-text-primary">{{ $n->name }}</p>
                                <p class="truncate text-xs text-text-muted">{{ $n->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td data-label="{{ __('profile.nik') }}" class="tabular-nums">{{ $n->nik ?: '-' }}</td>
                    <td data-label="{{ __('profile.noRekening') }}" class="tabular-nums">{{ $n->no_rekening ?: '-' }}</td>
                    <td data-label="{{ __('profile.noHp') }}" class="tabular-nums">{{ $n->no_hp ?: '-' }}</td>
                    <td data-label="{{ __('profile.kotaKab') }}">{{ $n->kota_kab ?: potongTeks($n->alamat, 25) }}</td>
                    <td data-label="{{ __('table.status') }}">
                        <span class="badge {{ $n->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                            {{ $n->status === 'aktif' ? __('users.active') : __('users.deactivate') }}
                        </span>
                    </td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.nasabah.show', $n) }}" class="btn-outline btn-sm" title="{{ __('common.view') }}"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.nasabah.edit', $n) }}" class="btn-outline btn-sm" title="{{ __('pengajuan.edit') }}"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="7" :message="__('dataNasabah.empty')" :sub="__('dataNasabah.emptySub')" icon="bi-people" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $nasabahs->links() }}</div>
</div>
@endsection
