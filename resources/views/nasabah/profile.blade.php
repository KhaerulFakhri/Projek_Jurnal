@extends('layouts.app')

@section('title', __('menu.profile') . ' - ' . auth()->user()->name)

@php
    $user = auth()->user();
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')],
        ['label' => __('menu.profile')],
    ];
    $initials = strtoupper(substr($user->name, 0, 1) . (str_contains($user->name, ' ') ? substr(strrchr($user->name, ' '), 1, 1) : ''));
    $isActive = $user->isActive();
@endphp

@section('content')
<x-page-header :title="__('menu.profile')" :subtitle="__('profile.manageDesc')" icon="bi-person-gear" color="green" />

<div class="grid gap-6 lg:grid-cols-3">

    {{-- Account summary --}}
    <div class="card reveal in-view overflow-hidden p-0 lg:col-span-1 self-start">
        <div class="relative overflow-hidden bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 px-6 pb-10 pt-6 text-bsi-dark-950">
            <span class="pointer-events-none absolute -right-6 -top-8 h-28 w-28 rounded-full bg-white/20 blur-2xl" aria-hidden="true"></span>
            <span class="relative flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white/30 shadow-md ring-1 ring-white/40">
                @if(trim((string) $user->foto_profil) !== '')
                    <img src="{{ route('foto.profil', $user) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                @else
                    <span class="text-lg font-extrabold">{{ $initials }}</span>
                @endif
            </span>
            <p class="mt-3 text-lg font-extrabold leading-tight">{{ $user->name }}</p>
            <p class="text-xs font-medium text-bsi-dark-950/70">{{ $user->role?->label ?? '-' }}</p>
        </div>
        <div class="space-y-4 px-6 py-5">
            <div class="flex items-center justify-between gap-3">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-shield-check text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary">{{ __('profile.status') }}</span>
                </span>
                <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                    {{ $isActive ? __('users.active') : __('profile.statusInactive') }}
                </span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-calendar-event text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary">{{ __('profile.memberSince') }}</span>
                </span>
                <span class="text-sm font-semibold text-text-primary tabular-nums">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-envelope text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary">{{ __('profile.email') }}</span>
                </span>
                <span class="min-w-0 truncate text-sm font-semibold text-text-primary">{{ $user->email }}</span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-border-subtle pt-4">
                <span class="flex items-center gap-2.5 text-sm">
                    <i class="bi bi-bank text-bsi-green-700" aria-hidden="true"></i>
                    <span class="font-medium text-text-secondary">{{ __('profile.noRekening') }}</span>
                </span>
                <span class="min-w-0 truncate text-sm font-semibold tabular-nums text-text-primary">{{ $user->no_rekening ?: '-' }}</span>
            </div>

            <div class="rounded-xl border border-info-border bg-info-bg/50 p-3.5">
                <p class="flex items-start gap-2 text-xs leading-relaxed text-text-secondary">
                    <i class="bi bi-info-circle mt-0.5 shrink-0 text-info-text" aria-hidden="true"></i>
                    {{ __('profile.rekeningDesc') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Edit form --}}
    <form method="POST" action="{{ route('nasabah.profile.update') }}" enctype="multipart/form-data" class="card reveal in-view overflow-hidden p-0 lg:col-span-2">
        @csrf
        @method('PUT')

        <div class="card-header">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-linear-to-br from-bsi-green-700 to-bsi-green-900 text-white shadow-md"><i class="bi bi-person-check"></i></span>
                <div>
                    <h3 class="font-bold">{{ __('profile.personalInfo') }}</h3>
                    <p class="text-xs text-text-muted">{{ __('profile.personalInfoDesc') }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-7 px-6 py-6">

            {{-- ================= DATA PRIBADI ================= --}}
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-person-vcard text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    {{ __('profile.identitySection') }}
                </h4>

                <div class="mb-6 rounded-xl border border-border-subtle bg-surface-weak p-4">
                    @include('partials.profil-foto', ['user' => $user])
                    @error('foto') <p class="mt-2 text-sm text-danger-text">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.fullName') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-input w-full @error('name') error @enderror" required>
                        @error('name') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-input w-full @error('email') error @enderror" required>
                        @error('email') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nik" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.nik') }}</label>
                        <div class="relative">
                            <input type="text" name="nik" id="nik" value="{{ old('nik', $user->nik) }}" class="form-input w-full bg-surface-weak pr-9 text-text-muted" disabled>
                            <i class="bi bi-lock-fill pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-text-faint" aria-hidden="true"></i>
                        </div>
                        <p class="mt-1 text-xs text-text-muted">{{ __('profile.nikLocked') }}</p>
                    </div>

                    <div>
                        <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.noHp') }}</label>
                        <input type="text" name="no_hp" id="no_hp" inputmode="tel" value="{{ old('no_hp', $user->no_hp) }}" class="form-input w-full @error('no_hp') error @enderror">
                        @error('no_hp') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.jenisKelamin') }}</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select w-full @error('jenis_kelamin') error @enderror">
                            <option value="">-- {{ __('form.select') }} --</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.tanggalLahir') }}</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d')) }}" class="form-input w-full @error('tanggal_lahir') error @enderror">
                        @error('tanggal_lahir') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="tempat_lahir" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.tempatLahir') }}</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" class="form-input w-full @error('tempat_lahir') error @enderror">
                        @error('tempat_lahir') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- ================= ALAMAT ================= --}}
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-geo-alt text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    {{ __('profile.addressSection') }}
                </h4>
                <div class="grid gap-5 sm:grid-cols-6">
                    <div class="sm:col-span-6">
                        <label for="alamat" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.alamat') }}</label>
                        <textarea name="alamat" id="alamat" rows="3" maxlength="1000" class="form-input w-full @error('alamat') error @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="rt" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.rt') }}</label>
                        <input type="text" name="rt" id="rt" maxlength="5" value="{{ old('rt', $user->rt) }}" class="form-input w-full @error('rt') error @enderror">
                        @error('rt') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="rw" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.rw') }}</label>
                        <input type="text" name="rw" id="rw" maxlength="5" value="{{ old('rw', $user->rw) }}" class="form-input w-full @error('rw') error @enderror">
                        @error('rw') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="kelurahan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.kelurahan') }}</label>
                        <input type="text" name="kelurahan" id="kelurahan" value="{{ old('kelurahan', $user->kelurahan) }}" class="form-input w-full @error('kelurahan') error @enderror">
                        @error('kelurahan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="kecamatan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.kecamatan') }}</label>
                        <input type="text" name="kecamatan" id="kecamatan" value="{{ old('kecamatan', $user->kecamatan) }}" class="form-input w-full @error('kecamatan') error @enderror">
                        @error('kecamatan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="kota_kab" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.kotaKab') }}</label>
                        <input type="text" name="kota_kab" id="kota_kab" value="{{ old('kota_kab', $user->kota_kab) }}" class="form-input w-full @error('kota_kab') error @enderror">
                        @error('kota_kab') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="provinsi" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.provinsi') }}</label>
                        <input type="text" name="provinsi" id="provinsi" value="{{ old('provinsi', $user->provinsi) }}" class="form-input w-full @error('provinsi') error @enderror">
                        @error('provinsi') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- ================= DATA REKENING ================= --}}
            <section>
                <h4 class="mb-1 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-bank text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    {{ __('profile.rekeningSection') }}
                </h4>
                <p class="mb-4 text-xs text-text-muted">{{ __('profile.identityDesc') }}</p>
                <div class="grid gap-5 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="no_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.noRekening') }}</label>
                        <input type="text" name="no_rekening" id="no_rekening" inputmode="numeric" maxlength="50"
                               placeholder="1234567890" value="{{ old('no_rekening', $user->no_rekening) }}"
                               class="form-input w-full tabular-nums @error('no_rekening') error @enderror">
                        @error('no_rekening') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="atas_nama_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.atasNamaRekening') }}</label>
                        <input type="text" name="atas_nama_rekening" id="atas_nama_rekening" maxlength="255"
                               value="{{ old('atas_nama_rekening', $user->atas_nama_rekening) }}"
                               class="form-input w-full @error('atas_nama_rekening') error @enderror">
                        @error('atas_nama_rekening') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="bank_pemb_cair" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.bankPembCair') }}</label>
                        <input type="text" name="bank_pemb_cair" id="bank_pemb_cair" maxlength="255"
                               value="{{ old('bank_pemb_cair', $user->bank_pemb_cair) }}"
                               class="form-input w-full @error('bank_pemb_cair') error @enderror">
                        @error('bank_pemb_cair') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- ================= DATA PASANGAN ================= --}}
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-people text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    {{ __('profile.spouseSection') }}
                </h4>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.namaPasangan') }}</label>
                        <input type="text" name="nama_pasangan" id="nama_pasangan" value="{{ old('nama_pasangan', $user->nama_pasangan) }}" class="form-input w-full @error('nama_pasangan') error @enderror">
                        @error('nama_pasangan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="no_ktp_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.noKtpPasangan') }}</label>
                        <input type="text" name="no_ktp_pasangan" id="no_ktp_pasangan" inputmode="numeric" maxlength="16"
                               value="{{ old('no_ktp_pasangan', $user->no_ktp_pasangan) }}"
                               class="form-input w-full tabular-nums @error('no_ktp_pasangan') error @enderror">
                        @error('no_ktp_pasangan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- ================= DATA PEKERJAAN ================= --}}
            <section>
                <h4 class="mb-4 flex items-center gap-2 text-sm font-bold text-text-primary">
                    <i class="bi bi-briefcase text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                    {{ __('profile.workSection') }}
                </h4>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="pekerjaan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.pekerjaan') }}</label>
                        <input type="text" name="pekerjaan" id="pekerjaan" value="{{ old('pekerjaan', $user->pekerjaan) }}" class="form-input w-full @error('pekerjaan') error @enderror">
                        @error('pekerjaan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="penghasilan_bulanan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.penghasilanBulanan') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">Rp</span>
                            <input type="number" name="penghasilan_bulanan" id="penghasilan_bulanan" min="0" step="0.01" inputmode="decimal"
                                   value="{{ old('penghasilan_bulanan', $user->penghasilan_bulanan) }}"
                                   class="form-input w-full pl-9 tabular-nums @error('penghasilan_bulanan') error @enderror">
                        </div>
                        @error('penghasilan_bulanan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border-subtle px-6 py-4">
            <a href="{{ route('nasabah.dashboard') }}" class="btn-outline"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> {{ __('profile.save') }}</button>
        </div>
    </form>
</div>
@endsection