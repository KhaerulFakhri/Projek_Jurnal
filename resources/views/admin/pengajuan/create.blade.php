@extends('layouts.app')

@push('styles')
    @vite('resources/css/form-paper.css')
@endpush

@section('title', __('pengajuan.createNew'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('permintaan.title'), 'url' => route('admin.permintaan.index')],
        ['label' => __('pengajuan.createNew')],
    ];
@endphp

@section('content')

<x-page-header :title="__('pengajuan.createNew')" :subtitle="__('pengajuan.subtitle')" icon="bi-file-earmark-text" color="green">
    <a href="{{ isset($permintaan) && $permintaan ? route('admin.permintaan.show', $permintaan) : route('admin.pengajuan.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
</x-page-header>

@if(isset($permintaan) && $permintaan)
    <div class="alert alert-info mb-5 flex items-start gap-3" role="note">
        <i class="bi bi-hourglass-split mt-0.5 shrink-0 text-lg" aria-hidden="true"></i>
        <div>
            <p class="font-semibold">{{ __('permintaan.createFrom') }} {{ $permintaan->no_permintaan }}</p>
            <p class="text-sm opacity-90">
                {{ $permintaan->user?->name ?? '-' }} &middot;
                {{ $permintaan->keperluan ? \Illuminate\Support\Str::limit($permintaan->keperluan, 140) : '-' }}
            </p>
            <p class="text-sm opacity-90">{{ __('permintaan.createFromHint') }}</p>
        </div>
    </div>
@endif

@include('admin.pengajuan._form', [
    'editing' => false,
    'formAction' => route('admin.pengajuan.store'),
    'permintaan' => $permintaan ?? null,
    'prefill' => $prefill ?? null,
])

@endsection
