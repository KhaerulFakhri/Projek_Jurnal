@extends('layouts.app')

@section('title', __('pengajuan.edit') . ' - ' . $user->name)

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title'), 'url' => route('admin.nasabah.index')],
        ['label' => $user->name, 'url' => route('admin.nasabah.show', $user)],
        ['label' => __('pengajuan.edit')],
    ];
@endphp

@section('content')
<x-page-header :title="__('dataNasabah.editTitle')" :subtitle="$user->name" icon="bi-pencil-square" color="amber">
    <a href="{{ route('admin.nasabah.show', $user) }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
</x-page-header>

<form method="POST" action="{{ route('admin.nasabah.update', $user) }}" enctype="multipart/form-data"
      class="mx-auto max-w-3xl space-y-6">
    @csrf
    @method('PUT')

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">1</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.identitySection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionDataDiri') }}</p>
            </div>
        </div>
        <div class="space-y-5 px-5 py-5">
            @include('partials.profil-foto', ['user' => $user])
            @error('foto') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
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

                <div>
                    <label for="nik" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.nik') }}</label>
                    <input type="text" name="nik" id="nik" inputmode="numeric" maxlength="16" value="{{ old('nik', $user->nik) }}" class="form-input w-full tabular-nums @error('nik') error @enderror">
                    <p class="mt-1 text-xs text-text-muted">{{ __('dataNasabah.nikFormat') }}</p>
                    @error('nik') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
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
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">2</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.addressSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionAlamat') }}</p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-6">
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

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">3</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.rekeningSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionRekening') }}</p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-6">
            <div class="sm:col-span-3">
                <label for="no_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.noRekening') }}</label>
                <input type="text" name="no_rekening" id="no_rekening" inputmode="numeric" maxlength="50" placeholder="1234567890"
                       value="{{ old('no_rekening', $user->no_rekening) }}" class="form-input w-full tabular-nums @error('no_rekening') error @enderror">
                @error('no_rekening') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-3">
                <label for="atas_nama_rekening" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.atasNamaRekening') }}</label>
                <input type="text" name="atas_nama_rekening" id="atas_nama_rekening" maxlength="255"
                       value="{{ old('atas_nama_rekening', $user->atas_nama_rekening) }}" class="form-input w-full @error('atas_nama_rekening') error @enderror">
                @error('atas_nama_rekening') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-6">
                <label for="bank_pemb_cair" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.bankPembCair') }}</label>
                <input type="text" name="bank_pemb_cair" id="bank_pemb_cair" maxlength="255"
                       value="{{ old('bank_pemb_cair', $user->bank_pemb_cair) }}" class="form-input w-full @error('bank_pemb_cair') error @enderror">
                @error('bank_pemb_cair') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">4</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.spouseSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionPasangan') }}</p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-2">
            <div>
                <label for="nama_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.namaPasangan') }}</label>
                <input type="text" name="nama_pasangan" id="nama_pasangan" value="{{ old('nama_pasangan', $user->nama_pasangan) }}" class="form-input w-full @error('nama_pasangan') error @enderror">
                @error('nama_pasangan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="no_ktp_pasangan" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('profile.noKtpPasangan') }}</label>
                <input type="text" name="no_ktp_pasangan" id="no_ktp_pasangan" inputmode="numeric" maxlength="16"
                       value="{{ old('no_ktp_pasangan', $user->no_ktp_pasangan) }}" class="form-input w-full tabular-nums @error('no_ktp_pasangan') error @enderror">
                @error('no_ktp_pasangan') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">5</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.workSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionPekerjaan') }}</p>
            </div>
        </div>
        <div class="grid gap-5 px-5 py-5 sm:grid-cols-2">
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

    <div class="flex flex-wrap items-center justify-end gap-3 pb-8">
        <a href="{{ route('admin.nasabah.show', $user) }}" class="btn-outline"><i class="bi bi-x-lg"></i> {{ __('common.cancel') }}</a>
        <button type="submit" class="btn-primary group"><i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> {{ __('profile.save') }}</button>
    </div>
</form>
@endsection