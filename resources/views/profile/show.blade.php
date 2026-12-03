@extends('layouts.app')

@section('title', __('menu.profile') . ' - ' . auth()->user()->name)

@php
    $user = auth()->user();
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route(auth()->user()->isAdministrasi() ? 'admin.dashboard' : 'branch-manager.dashboard')],
        ['label' => __('menu.profile')],
    ];
    $isActive = $user->isActive();
@endphp

@section('content')
<x-page-header :title="__('menu.profile')" :subtitle="__('profile.manageDesc')" icon="bi-person-gear" color="green" />

<div class="mx-auto max-w-3xl space-y-6">

    {{-- Ringkasan akun --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex flex-wrap items-center gap-5 border-b border-border-subtle bg-surface-weak px-6 py-5">
            <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-surface text-2xl font-extrabold text-text-muted ring-1 ring-border-subtle">
                @if(trim((string) $user->foto_profil) !== '')
                    <img src="{{ route('foto.profil', $user) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                @else
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                @endif
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="truncate text-xl font-extrabold text-text-primary">{{ $user->name }}</h2>
                <p class="text-sm text-text-muted">{{ $user->role?->label ?? '-' }}</p>
                <p class="mt-1 text-xs text-text-muted">{{ __('profile.memberSince') }}: {{ $user->created_at?->format('d M Y') ?? '-' }}</p>
            </div>
            <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                {{ $isActive ? __('users.active') : __('profile.statusInactive') }}
            </span>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-6 py-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ __('profile.email') }}</dt>
                <dd class="mt-1 font-medium text-text-primary">{{ $user->email }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ __('table.status') }}</dt>
                <dd class="mt-1 font-medium text-text-primary">{{ $isActive ? __('users.active') : __('profile.statusInactive') }}</dd>
            </div>
        </dl>
    </section>

    {{-- Ubah profil --}}
    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data"
          class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-6 py-4">
            <span class="section-number"><i class="bi bi-pencil" aria-hidden="true"></i></span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.personalInfo') }}</h3>
                <p class="text-xs text-text-muted">{{ __('profile.photoDesc') }}</p>
            </div>
        </div>

        <div class="space-y-6 px-6 py-6">
            @include('partials.profil-foto', ['user' => $user])
            @error('foto') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.fullName') }} <span class="text-danger-text">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-input w-full @error('name') error @enderror" required>
                    @error('name') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.email') }} <span class="text-danger-text">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-input w-full @error('email') error @enderror" required>
                    @error('email') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border-subtle px-6 py-4">
            <a href="{{ route(auth()->user()->isAdministrasi() ? 'admin.dashboard' : 'branch-manager.dashboard') }}" class="btn-outline"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> {{ __('profile.save') }}</button>
        </div>
    </form>
</div>
@endsection