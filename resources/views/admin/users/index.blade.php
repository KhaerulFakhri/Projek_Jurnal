@extends('layouts.app')

@section('title', __('users.title'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('users.title')]]; @endphp

@section('content')
<x-page-header :title="__('users.manageTitle')" :subtitle="__('users.manageDesc')" icon="bi-person-gear" color="green"
               :count="$users->total() . ' ' . __('users.count')" />

<form class="card mb-5 grid gap-3 p-4 md:grid-cols-3" method="GET" role="search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('users.search') }}" class="form-input" aria-label="{{ __('users.search') }}">
    <select name="status" class="form-select" aria-label="{{ __('common.allStatus') }}">
        <option value="">{{ __('common.allStatus') }}</option>
        <option value="aktif" @selected(request('status') === 'aktif')>{{ __('users.active') }}</option>
        <option value="tidak_aktif" @selected(request('status') === 'tidak_aktif')>{{ __('users.deactivate') }}</option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1"><i class="bi bi-funnel"></i> {{ __('common.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.users.index') }}" class="btn-outline" aria-label="{{ __('common.resetFilter') }}"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('auth.fullName') }}</th>
                    <th>{{ __('auth.email') }}</th>
                    <th>{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td data-label="{{ __('auth.fullName') }}" class="font-medium text-text-primary">{{ $user->name }}</td>
                    <td data-label="{{ __('auth.email') }}">{{ $user->email }}</td>
                    <td data-label="{{ __('table.status') }}">
                        <span class="badge {{ $user->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                            {{ $user->status === 'aktif' ? __('users.active') : __('users.deactivate') }}
                        </span>
                    </td>
                    <td class="actions">
                        <form method="POST" action="{{ route('admin.users.status', $user) }}" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select text-xs" onchange="this.form.submit()" aria-label="{{ __('table.status') }}">
                                <option value="aktif" @selected($user->status === 'aktif')>{{ __('users.active') }}</option>
                                <option value="tidak_aktif" @selected($user->status === 'tidak_aktif')>{{ __('users.deactivate') }}</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="4" :message="__('users.empty')" icon="bi-person" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $users->links() }}</div>
</div>
@endsection