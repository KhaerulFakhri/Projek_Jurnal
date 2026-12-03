@extends('layouts.guest')

@section('title', __('auth.login'))
@section('subtitle', __('auth.loginSub'))

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="form-label">{{ __('auth.email') }}</label>
        <div class="relative">
            <i class="bi bi-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="email" name="email" value="{{ old('email') }}" class="form-input pl-10 @error('email') error @enderror" required autofocus>
        </div>
    </div>
    <div>
        <div class="flex items-center justify-between">
            <label class="form-label mb-0">{{ __('auth.password') }}</label>
        </div>
        <div class="relative mt-1.5">
            <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input id="password" type="password" name="password" class="form-input pl-10 pr-11 @error('password') error @enderror" required>
            <button type="button" onclick="bsiTogglePassword(this, 'password')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-neutral-400 transition hover:text-neutral-600">
                <i class="bi bi-eye text-lg"></i>
            </button>
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-500">
        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-neutral-300 dark:border-neutral-600 text-bsi-green-700 focus:ring-bsi-green-500/30">
        {{ __('auth.remember') }}
    </label>
    <button type="submit" class="btn-primary group w-full">
        <i class="bi bi-box-arrow-in-right transition group-hover:translate-x-0.5"></i> {{ __('auth.login') }}
    </button>
    <p class="text-center text-sm text-neutral-500 dark:text-white/35">
        {{ __('register.noAccount') }}
        <a href="{{ route('register') }}" class="font-semibold text-bsi-green-700 hover:underline dark:text-bsi-green-400">{{ __('register.title') }}</a>
    </p>
</form>
@endsection
