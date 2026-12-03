@extends('layouts.app')

@section('title', $permintaan->no_permintaan . ' - ' . __('permintaan.title'))

@php
    $breadcrumbs = [
        ['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('permintaan.title'), 'url' => route('admin.permintaan.index')],
        ['label' => $permintaan->no_permintaan],
    ];
    $st = $permintaan->statusEnum();
    $nasabah = $permintaan->user;
    $bisaMintaData = $st?->menungguAdmin() ?? false;
    $bisaBuatFormulir = $st?->menungguAdmin() ?? false;
    $bisaTolak = $st?->terbuka() ?? false;
    $kelompokAngket = collect($permintaan->fieldDiminta())
        ->groupBy(fn (array $field): string => $field['grup'] !== '' ? $field['grup'] : __('permintaan.otherData'))
        ->sortKeys();
    $jawabanData = collect((array) $permintaan->jawaban_data)
        ->map(fn ($jawaban): array => is_array($jawaban) ? $jawaban : [])
        ->values();
    $kelompokJawaban = collect($permintaan->fieldDiminta())
        ->values()
        ->map(function (array $field, int $i) use ($jawabanData): array {
            $jawaban = $jawabanData->get($i, []);

            return array_merge($field, [
                'jawaban' => trim((string) ($jawaban['jawaban'] ?? '')),
            ]);
        })
        ->groupBy(fn (array $field): string => $field['grup'] !== '' ? $field['grup'] : __('permintaan.otherData'))
        ->sortKeys();
@endphp

@section('content')

<div class="space-y-6">

    {{-- Status / header --}}
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border-subtle px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-bsi-gold-400 to-bsi-gold-600 text-white shadow-lg">
                    <i class="bi bi-inbox text-xl" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-text-primary">{{ $permintaan->no_permintaan }}</h2>
                    <p class="text-sm text-text-muted">{{ __('permintaan.diajukan') }}: {{ $permintaan->created_at?->format('d M Y H:i') ?? '-' }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @if($st)
                    <span class="badge {{ $st->badgeClass() }}"><i class="bi {{ $st->icon() }} mr-1" aria-hidden="true"></i>{{ $st->label() }}</span>
                @endif
                <a href="{{ route('admin.permintaan.index') }}" class="btn-outline btn-sm"><i class="bi bi-arrow-left"></i> {{ __('common.back') }}</a>
            </div>
        </div>

        <div class="grid gap-3 px-6 py-5 text-sm sm:grid-cols-3">
            <div class="rounded-xl bg-surface-weak p-3.5">
                <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('permintaan.nasabah') }}</dt>
                <dd class="mt-1 flex items-center gap-2.5">
                    @if($nasabah)
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-surface text-xs font-bold text-text-muted ring-1 ring-border-subtle">
                            @if(trim((string) $nasabah->foto_profil) !== '')
                                <img src="{{ route('foto.profil', $nasabah) }}" alt="{{ $nasabah->name }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(mb_substr($nasabah->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate font-semibold text-text-primary">{{ $nasabah->name }}</span>
                            <span class="block truncate text-xs text-text-muted tabular-nums">{{ $nasabah->nik ?: $nasabah->no_rekening }}</span>
                        </span>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div class="rounded-xl bg-surface-weak p-3.5">
                <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('permintaan.diprosesOleh') }}</dt>
                <dd class="mt-1 font-semibold text-text-primary">{{ $permintaan->diprosesor?->name ?? '-' }}</dd>
                @if($permintaan->processed_at)
                    <dd class="mt-0.5 text-xs text-text-muted">{{ $permintaan->processed_at->format('d M Y H:i') }}</dd>
                @endif
            </div>
            <div class="rounded-xl bg-surface-weak p-3.5">
                <dt class="text-xs font-medium uppercase tracking-wide text-text-muted">{{ __('permintaan.formulir') }}</dt>
                <dd class="mt-1 font-semibold text-text-primary">
                    @if($permintaan->formulir)
                        <a href="{{ route('admin.pengajuan.show', $permintaan->formulir) }}" class="text-bsi-green-700 underline-offset-2 hover:underline dark:text-bsi-green-300">
                            {{ $permintaan->formulir->no_pengajuan }}
                        </a>
                    @else
                        -
                    @endif
                </dd>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Keperluan --}}
            <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
                <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
                    <span class="section-number">1</span>
                    <div>
                        <h3 class="font-bold text-text-primary">{{ __('permintaan.keperluan') }}</h3>
                        <p class="text-xs text-text-muted">{{ __('permintaan.keperluanDesc') }}</p>
                    </div>
                </div>
                <div class="px-5 py-5">
                    <p class="whitespace-pre-wrap text-sm leading-relaxed text-text-secondary">{{ $permintaan->keperluan }}</p>
                </div>
            </section>

            {{-- Alur pemrosesan --}}
            @if($permintaan->catatan_admin || $permintaan->punyaAngket() || $permintaan->jawaban_nasabah || $permintaan->jawaban_data || $st?->value === 'selesai')
                <section class="reveal overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-sm">
                    <div class="flex items-center gap-3 border-b border-border-subtle bg-surface-weak px-5 py-3.5">
                        <span class="section-number">2</span>
                        <div>
                            <h3 class="font-bold text-text-primary">{{ __('permintaan.alur') }}</h3>
                            <p class="text-xs text-text-muted">{{ __('permintaan.alurDesc') }}</p>
                        </div>
                    </div>
                    <ol class="space-y-5 px-5 py-5">
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-bsi-green-700 text-white"><i class="bi bi-send text-sm" aria-hidden="true"></i></span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-text-primary">{{ __('permintaan.diajukan') }}</p>
                                <p class="text-xs text-text-muted">{{ $permintaan->created_at?->format('d M Y H:i') ?? '-' }}</p>
                                <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary">{{ $permintaan->keperluan }}</p>
                            </div>
                        </li>

                        @if($permintaan->catatan_admin || $permintaan->punyaAngket())
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-bsi-gold-400 text-bsi-dark-950"><i class="bi bi-chat-left-text text-sm" aria-hidden="true"></i></span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-text-primary">{{ __('permintaan.catatanAdmin') }}</p>
                                    <p class="text-xs text-text-muted">{{ $permintaan->diprosesor?->name ?? '-' }}</p>
                                    @if($permintaan->catatan_admin)
                                        <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary">{{ $permintaan->catatan_admin }}</p>
                                    @endif
                                    @if($kelompokAngket->isNotEmpty())
                                        <div class="mt-3 grid gap-3 md:grid-cols-2">
                                            @foreach($kelompokAngket as $namaKelompok => $fields)
                                                <div class="rounded-xl border border-border-subtle bg-surface-weak/60 px-3 py-3">
                                                    <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                        <i class="bi bi-folder2" aria-hidden="true"></i>{{ $namaKelompok }}
                                                    </p>
                                                    <div class="flex flex-wrap gap-1.5">
                                                        @foreach($fields as $field)
                                                            <span class="inline-flex items-center gap-1 rounded-md border border-border-subtle bg-surface px-2 py-1 text-xs text-text-secondary">
                                                                {{ $field['label'] }}
                                                                @if($field['wajib'])
                                                                    <span class="text-[10px] font-semibold text-danger-text">({{ __('permintaan.fieldWajib') }})</span>
                                                                @else
                                                                    <span class="text-[10px] text-text-muted">({{ __('permintaan.opsional') }})</span>
                                                                @endif
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endif

                        @if($permintaan->jawaban_nasabah || $permintaan->jawaban_data)
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-500 text-white"><i class="bi bi-reply text-sm" aria-hidden="true"></i></span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-text-primary">{{ __('permintaan.jawabanNasabah') }}</p>
                                    <p class="text-xs text-text-muted">{{ $permintaan->user?->name ?? '-' }}</p>
                                    @if($permintaan->jawaban_nasabah)
                                        <p class="mt-1 whitespace-pre-wrap text-sm text-text-secondary">{{ $permintaan->jawaban_nasabah }}</p>
                                    @endif
                                    @if($permintaan->jawaban_data)
                                        <div class="mt-3 grid gap-3 md:grid-cols-2">
                                            @foreach($kelompokJawaban as $namaKelompok => $fields)
                                                <div class="rounded-xl border border-border-subtle bg-surface-weak/60 px-3 py-3">
                                                    <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-bsi-green-700 dark:text-bsi-green-300">
                                                        <i class="bi bi-folder2" aria-hidden="true"></i>{{ $namaKelompok }}
                                                    </p>
                                                    <dl class="space-y-2">
                                                        @foreach($fields as $field)
                                                            <div class="rounded-lg border border-border-subtle bg-surface px-3 py-2">
                                                                <dt class="text-xs font-semibold text-text-muted">{{ $field['label'] }}</dt>
                                                                <dd class="mt-0.5 whitespace-pre-wrap text-sm text-text-secondary">{{ $field['jawaban'] !== '' ? $field['jawaban'] : '-' }}</dd>
                                                            </div>
                                                        @endforeach
                                                    </dl>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endif

                        @if($st?->value === 'selesai')
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-bsi-green-700 text-white"><i class="bi bi-check-lg text-sm" aria-hidden="true"></i></span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-text-primary">{{ __('permintaan.statusSelesai') }}</p>
                                    <p class="text-xs text-text-muted">{{ $permintaan->processed_at?->format('d M Y H:i') ?? '-' }}</p>
                                    @if($permintaan->formulir)
                                        <p class="mt-1 text-sm text-text-secondary">{{ __('permintaan.formulir') }}:
                                            <a href="{{ route('admin.pengajuan.show', $permintaan->formulir) }}" class="font-semibold text-bsi-green-700 underline-offset-2 hover:underline dark:text-bsi-green-300">{{ $permintaan->formulir->no_pengajuan }}</a>
                                        </p>
                                    @endif
                                </div>
                            </li>
                        @endif
                    </ol>
                </section>
            @endif
        </div>

        {{-- Panel aksi Admin --}}
        <div class="space-y-4 self-start lg:sticky lg:top-20">
            @if($bisaBuatFormulir)
                <div class="card p-5">
                    <h3 class="mb-1 text-sm font-bold text-text-primary">{{ __('permintaan.aksiTitle') }}</h3>
                    <p class="mb-4 text-xs text-text-muted">{{ __('permintaan.aksiDesc') }}</p>
                    <a href="{{ route('admin.pengajuan.create', ['permintaan' => $permintaan->id]) }}"
                       class="btn-primary w-full justify-center">
                        <i class="bi bi-file-earmark-plus"></i> {{ __('permintaan.buatFormulir') }}
                    </a>
                </div>
            @endif

            @if($bisaMintaData)
                @php
                    $fieldAwal = old('permintaan_data', $permintaan->fieldDiminta());
                    if ($fieldAwal === []) {
                        $fieldAwal = [['label' => '', 'wajib' => false]];
                    }
                @endphp
                <details class="card group p-5"
                         x-data="{
                            template: @js($template),
                            tipeList: @js(\App\Support\AngketFormulirTemplate::TIPE),
                            pilih: '',
                            fields: @js(array_values($fieldAwal)).map(f => ({
                                key: f.key ?? '',
                                grup: f.grup ?? '',
                                label: f.label ?? '',
                                tipe: f.tipe ?? 'text',
                                opsi: (f.opsi ?? []).map((v, i) => ({ value: v, label: (f.label_opsi ?? [])[i] ?? v })),
                                wajib: !!f.wajib
                            })),
                            mapField(f) {
                                return {
                                    key: f.key ?? '',
                                    grup: f.grup ?? '',
                                    label: f.label ?? '',
                                    tipe: f.tipe ?? 'text',
                                    opsi: (f.opsi ?? []).map((v, i) => ({ value: v, label: (f.label_opsi ?? [])[i] ?? v })),
                                    wajib: !!f.wajib
                                };
                            },
                            bersihkanKosong() {
                                this.fields = this.fields.filter(f => (f.label || '').trim() !== '' || (f.key || '').trim() !== '');
                            },
                            tambahKelompok(nama) {
                                if (! nama || ! this.template[nama]) return;
                                this.bersihkanKosong();
                                this.template[nama].forEach(f => this.fields.push(this.mapField(f)));
                                this.pilih = '';
                            },
                            tambahSemua() {
                                this.bersihkanKosong();
                                Object.values(this.template).forEach(g => g.forEach(f => this.fields.push(this.mapField(f))));
                            },
                            addField() { this.fields.push({ key: '', grup: '', label: '', tipe: 'text', opsi: [], wajib: false }); },
                            removeField(i) { this.fields.splice(i, 1); if (this.fields.length === 0) this.addField(); },
                            addOpsi(field) { field.opsi.push({ value: '', label: '' }); },
                            removeOpsi(field, i) { field.opsi.splice(i, 1); }
                         }">
                    <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-bold text-text-primary">
                        <i class="bi bi-chat-left-text text-bsi-green-700 dark:text-bsi-green-300" aria-hidden="true"></i>
                        {{ __('permintaan.mintaData') }}
                        <i class="bi bi-chevron-down ml-auto text-text-muted transition-transform group-open:rotate-180" aria-hidden="true"></i>
                    </summary>
                    <p class="mt-2 text-xs text-text-muted">{{ __('permintaan.mintaDataDesc') }}</p>
                    <form method="POST" action="{{ route('admin.permintaan.mintaData', $permintaan) }}" class="mt-3 space-y-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <p class="mb-2 text-xs font-semibold text-text-secondary">{{ __('permintaan.fieldTitle') }}</p>

                            <div class="mb-3 space-y-2 rounded-xl bg-surface-weak p-3">
                                <p class="text-xs font-semibold text-text-secondary">{{ __('permintaan.templateTitle') }}</p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <select x-model="pilih" class="form-select h-9 w-auto min-w-[12rem] text-xs">
                                        <option value="">{{ __('permintaan.pilihKelompok') }}</option>
                                        <template x-for="(g, nama) in template" :key="nama">
                                            <option :value="nama" x-text="nama"></option>
                                        </template>
                                    </select>
                                    <button type="button" @click="tambahKelompok(pilih)" :disabled="!pilih"
                                            class="btn-outline btn-sm" x-bind:class="{ 'opacity-50': !pilih }">
                                        <i class="bi bi-plus-lg"></i> {{ __('permintaan.tambahKelompok') }}
                                    </button>
                                    <button type="button" @click="tambahSemua()" class="btn-primary btn-sm">
                                        <i class="bi bi-list-check"></i> {{ __('permintaan.semuaData') }}
                                    </button>
                                    <button type="button" @click="addField()" class="btn-outline btn-sm">
                                        <i class="bi bi-plus-lg"></i> {{ __('permintaan.tambahField') }}
                                    </button>
                                </div>
                                <p class="text-[11px] text-text-muted">{{ __('permintaan.templateDesc') }}</p>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(field, index) in fields" :key="index">
                                    <div class="space-y-2 rounded-xl border border-border-subtle p-2.5">
                                        <input type="hidden" :name="`permintaan_data[${index}][key]`" :value="field.key">
                                        <input type="hidden" :name="`permintaan_data[${index}][grup]`" :value="field.grup">
                                        <input type="hidden" :name="`permintaan_data[${index}][opsi_json]`" :value="JSON.stringify(field.opsi)">
                                        <template x-if="field.grup">
                                            <span class="inline-flex items-center gap-1 rounded-md bg-bsi-green-50 px-2 py-0.5 text-[11px] font-semibold text-bsi-green-700 dark:bg-bsi-green-900/40 dark:text-bsi-green-300">
                                                <i class="bi bi-folder2" aria-hidden="true"></i><span x-text="field.grup"></span>
                                            </span>
                                        </template>
                                        <div class="flex items-start gap-2">
                                            <input type="text" :name="`permintaan_data[${index}][label]`" x-model="field.label" maxlength="255"
                                                   class="form-input w-full"
                                                   :placeholder="`{{ __('permintaan.fieldPlaceholder') }} ${index + 1}`">
                                            <label class="flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-border-subtle px-2.5 py-2 text-xs font-medium text-text-secondary">
                                                <input type="checkbox" :name="`permintaan_data[${index}][wajib]`" value="1" x-model="field.wajib">
                                                {{ __('permintaan.fieldWajib') }}
                                            </label>
                                            <button type="button" @click="removeField(index)"
                                                    class="flex shrink-0 items-center justify-center rounded-lg border border-border-subtle px-2.5 py-2 text-text-muted hover:text-danger-text"
                                                    :aria-label="'{{ __('permintaan.hapusField') }}'">
                                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <select :name="`permintaan_data[${index}][tipe]`" x-model="field.tipe" class="form-select h-8 w-auto text-xs">
                                                <template x-for="t in tipeList" :key="t">
                                                    <option :value="t" x-text="t"></option>
                                                </template>
                                            </select>
                                            <template x-if="field.tipe === 'select' || field.tipe === 'radio'">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <template x-for="(opt, oi) in field.opsi" :key="oi">
                                                        <span class="inline-flex items-center gap-1 rounded-lg border border-border-subtle px-2 py-1">
                                                            <input type="text" x-model="opt.value" :placeholder="'{{ __('permintaan.opsi') }} ' + (oi + 1)"
                                                                   class="w-24 bg-transparent text-xs outline-none">
                                                            <button type="button" @click="removeOpsi(field, oi)" class="text-text-muted hover:text-danger-text">
                                                                <i class="bi bi-x" aria-hidden="true"></i>
                                                            </button>
                                                        </span>
                                                    </template>
                                                    <button type="button" @click="addOpsi(field)" class="btn-outline btn-sm">
                                                        <i class="bi bi-plus-lg"></i> {{ __('permintaan.opsi') }}
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            @error('permintaan_data') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="catatan_admin" class="mb-1.5 block text-xs font-semibold text-text-secondary">{{ __('permintaan.catatanAdmin') }}</label>
                            <textarea name="catatan_admin" id="catatan_admin" rows="3" maxlength="1000"
                                      class="form-input w-full @error('catatan_admin') error @enderror"
                                      placeholder="{{ __('permintaan.catatanAdminPlaceholder') }}">{{ old('catatan_admin') }}</textarea>
                            @error('catatan_admin') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
                        </div>

                        <button class="btn-primary btn-sm w-full justify-center"><i class="bi bi-send"></i> {{ __('permintaan.kirimPermintaan') }}</button>
                    </form>
                </details>
            @endif

            @if($st?->menungguNasabah())
                <div class="alert alert-info flex items-start gap-3">
                    <i class="bi bi-hourglass-split mt-0.5" aria-hidden="true"></i>
                    <div class="text-sm">
                        <p class="font-semibold">{{ __('permintaan.menungguJawaban') }}</p>
                        <p class="opacity-90 text-xs">{{ __('permintaan.menungguJawabanDesc') }}</p>
                    </div>
                </div>
            @endif

            @if($bisaTolak)
                <details class="card group p-5">
                    <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-bold text-danger-text">
                        <i class="bi bi-x-circle" aria-hidden="true"></i>
                        {{ __('permintaan.tolak') }}
                        <i class="bi bi-chevron-down ml-auto text-text-muted transition-transform group-open:rotate-180" aria-hidden="true"></i>
                    </summary>
                    <p class="mt-2 text-xs text-text-muted">{{ __('permintaan.tolakDesc') }}</p>
                    <form method="POST" action="{{ route('admin.permintaan.tolak', $permintaan) }}" class="mt-3 space-y-3"
                          onsubmit="return confirm('{{ __('permintaan.konfirmasiTolak') }}')">
                        @csrf
                        @method('PATCH')
                        <textarea name="catatan_admin" rows="4" maxlength="1000"
                                  class="form-input w-full @error('catatan_admin') error @enderror"
                                  placeholder="{{ __('permintaan.tolakPlaceholder') }}"></textarea>
                        <button class="btn-danger btn-sm w-full justify-center"><i class="bi bi-x-lg"></i> {{ __('permintaan.tolak') }}</button>
                    </form>
                </details>
            @endif

            @if($st?->value === 'ditolak')
                <div class="alert alert-danger flex items-start gap-3">
                    <i class="bi bi-x-circle mt-0.5" aria-hidden="true"></i>
                    <div class="text-sm">
                        <p class="font-semibold">{{ __('permintaan.statusDitolak') }}</p>
                        <p class="mt-1 whitespace-pre-wrap opacity-90">{{ $permintaan->catatan_admin }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection