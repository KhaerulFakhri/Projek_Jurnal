@extends('layouts.guest')

@section('title', __('register.title'))
@section('subtitle', __('register.subtitle'))

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
        <label class="form-label">{{ __('register.fullName') }}</label>
        <div class="relative">
            <i class="bi bi-person pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="name" value="{{ old('name') }}" class="form-input pl-10 @error('name') error @enderror" required autofocus>
        </div>
        @error('name')
            <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="form-label">{{ __('register.nik') }}</label>
        <div class="relative">
            <i class="bi bi-credit-card-2-front pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" class="form-input pl-10 @error('nik') error @enderror" required>
        </div>
        @error('nik')
            <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="form-label">{{ __('register.phone') }}</label>
        <div class="relative">
            <i class="bi bi-telephone pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-input pl-10 @error('no_hp') error @enderror">
        </div>
        @error('no_hp')
            <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="form-label">{{ __('auth.email') }}</label>
        <div class="relative">
            <i class="bi bi-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="email" name="email" value="{{ old('email') }}" class="form-input pl-10 @error('email') error @enderror" required>
        </div>
        @error('email')
            <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="form-label">{{ __('auth.password') }}</label>
        <div class="relative mt-1.5">
            <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input id="password" type="password" name="password" class="form-input pl-10 pr-11 @error('password') error @enderror" required>
            <button type="button" onclick="bsiTogglePassword(this, 'password')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-neutral-400 transition hover:text-neutral-600">
                <i class="bi bi-eye text-lg"></i>
            </button>
        </div>
        @error('password')
            <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
        @enderror
        <p class="mt-1 text-xs text-neutral-400">{{ __('auth.newPasswordHint') }}</p>
    </div>
    <div>
        <label class="form-label">{{ __('register.confirmPassword') }}</label>
        <div class="relative mt-1.5">
            <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input id="password-confirm" type="password" name="password_confirmation" class="form-input pl-10 pr-11 @error('password') error @enderror" required>
            <button type="button" onclick="bsiTogglePassword(this, 'password-confirm')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-neutral-400 transition hover:text-neutral-600">
                <i class="bi bi-eye text-lg"></i>
            </button>
        </div>
    </div>
    <button type="submit" class="btn-primary group w-full">
        <i class="bi bi-person-plus transition group-hover:translate-x-0.5"></i> {{ __('register.submit') }}
    </button>
    <p class="text-center text-sm text-neutral-500 dark:text-white/35">
        {{ __('register.haveAccount') }}
        <a href="{{ route('login') }}" class="font-semibold text-bsi-green-700 hover:underline dark:text-bsi-green-400">{{ __('auth.login') }}</a>
    </p>
</form>
@endsection