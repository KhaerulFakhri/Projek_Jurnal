@extends('layouts.app')

@push('styles')
    @vite('resources/css/form-paper.css')
@endpush

@section('title', __('pengajuan.edit') . ' ' . $pengajuan->no_pengajuan)

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('menu.applicationsAdmin'), 'url' => route('admin.pengajuan.index')],
        ['label' => __('pengajuan.edit') . ' ' . $pengajuan->no_pengajuan],
    ];
@endphp

@section('content')

<x-page-header :title="__('pengajuan.edit') . ' ' . $pengajuan->no_pengajuan" :subtitle="__('pengajuan.subtitle')" icon="bi-file-earmark-text" color="green">
    <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
</x-page-header>

@include('admin.pengajuan._form', [
    'editing' => true,
    'formAction' => route('admin.pengajuan.update', $pengajuan),
    'pengajuan' => $pengajuan,
])

@endsection