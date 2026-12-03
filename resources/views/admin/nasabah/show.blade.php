@extends('layouts.app')

@section('title', $user->name . ' - ' . __('dataNasabah.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('dataNasabah.title'), 'url' => route('admin.nasabah.index')],
        ['label' => $user->name],
    ];
    $inisial = strtoupper(mb_substr($user->name, 0, 1));
    $punyaFoto = trim((string) $user->foto_profil) !== '';

    $dataDiri = [
        'name' => __('profile.fullName'),
        'nik' => __('profile.nik'),
        'email' => __('profile.email'),
        'no_hp' => __('profile.noHp'),
        'jenis_kelamin' => __('profile.jenisKelamin'),
        'tempat_lahir' => __('profile.tempatLahir'),
        'tanggal_lahir' => __('profile.tanggalLahir'),
    ];
    $alamat = [
        'alamat' => __('profile.alamat'),
        'rt' => __('profile.rt'),
        'rw' => __('profile.rw'),
        'kelurahan' => __('profile.kelurahan'),
        'kecamatan' => __('profile.kecamatan'),
        'kota_kab' => __('profile.kotaKab'),
        'provinsi' => __('profile.provinsi'),
    ];
    $rekening = [
        'no_rekening' => __('profile.noRekening'),
        'atas_nama_rekening' => __('profile.atasNamaRekening'),
        'bank_pemb_cair' => __('profile.bankPembCair'),
    ];
    $pasangan = [
        'nama_pasangan' => __('profile.namaPasangan'),
        'no_ktp_pasangan' => __('profile.noKtpPasangan'),
    ];
    $pekerjaan = [
        'pekerjaan' => __('profile.pekerjaan'),
        'penghasilan_bulanan' => __('profile.penghasilanBulanan'),
    ];
    $nilai = fn (mixed $v) => filled($v) ? $v : '-';
@endphp

@section('content')
<x-page-header :title="$user->name" :subtitle="__('dataNasabah.detailSubtitle')" icon="bi-person-vcard" color="green">
    <a href="{{ route('admin.nasabah.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('dataNasabah.title') }}</a>
    <a href="{{ route('admin.nasabah.edit', $user) }}" class="btn-primary btn-sm"><i class="bi bi-pencil"></i> {{ __('pengajuan.edit') }}</a>
</x-page-header>

{{-- Ringkasan akun --}}
<div class="card reveal in-view overflow-hidden p-0">
    <div class="flex flex-wrap items-center gap-5 px-6 py-5">
        <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-surface-weak text-2xl font-extrabold text-text-muted ring-1 ring-border-subtle">
            @if($punyaFoto)
                <img src="{{ route('foto.profil', $user) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
            @else
                {{ $inisial }}
            @endif
        </span>
        <div class="min-w-0 flex-1">
            <h2 class="truncate text-xl font-extrabold text-text-primary">{{ $user->name }}</h2>
            <p class="text-sm text-text-muted">{{ $user->email }}</p>
            <p class="mt-1 text-xs text-text-muted">
                {{ __('profile.memberSince') }}: {{ $user->created_at?->format('d M Y') ?? '-' }}
            </p>
        </div>
        <span class="badge {{ $user->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
            {{ $user->status === 'aktif' ? __('users.active') : __('users.deactivate') }}
        </span>
    </div>
</div>

<div class="mt-6 space-y-6">
    {{-- ============ Data Diri ============ --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">1</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.identitySection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionDataDiri') }}</p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            @foreach($dataDiri as $field => $label)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums">{{ $nilai($user->{$field}) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ============ Alamat ============ --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">2</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.addressSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionAlamat') }}</p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            @foreach($alamat as $field => $label)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-medium text-text-primary">{{ $nilai($user->{$field}) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ============ Data Rekening ============ --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">3</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.rekeningSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionRekening') }}</p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            @foreach($rekening as $field => $label)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums">{{ $nilai($user->{$field}) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ============ Data Pasangan ============ --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">4</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.spouseSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionPasangan') }}</p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            @foreach($pasangan as $field => $label)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums">{{ $nilai($user->{$field}) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ============ Data Pekerjaan ============ --}}
    <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
        <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
            <span class="section-number">5</span>
            <div>
                <h3 class="font-bold text-text-primary">{{ __('profile.workSection') }}</h3>
                <p class="text-xs text-text-muted">{{ __('dataNasabah.sectionPekerjaan') }}</p>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-4 px-5 py-5 sm:grid-cols-2">
            @foreach($pekerjaan as $field => $label)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-text-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-medium text-text-primary tabular-nums">
                        @if($field === 'penghasilan_bulanan' && filled($user->penghasilan_bulanan))
                            Rp {{ number_format((float) $user->penghasilan_bulanan, 0, ',', '.') }}
                        @else
                            {{ $nilai($user->{$field}) }}
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>
    </section>
</div>
@endsection