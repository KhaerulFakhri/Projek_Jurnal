{{-- Form pengisian data yang diminta Administrasi. Variabel: $p (PermintaanFormulir). --}}
<form method="POST" action="{{ route('nasabah.permintaan.jawab', $p) }}" class="space-y-5">
    @csrf

    @if($p->punyaAngket())
        @error('jawaban_data') <p class="text-sm text-danger-text">{{ $message }}</p> @enderror

        @php
            $kelompok = [];
            $dataProfil = $p->user?->dataPribadiOtomatis() ?? [];
            foreach ($p->fieldDiminta() as $i => $field) {
                $nama = trim((string) ($field['grup'] ?? '')) ?: __('permintaan.otherData');
                $kelompok[$nama][] = ['i' => $i, 'field' => $field];
            }
        @endphp

        @foreach($kelompok as $nama => $items)
            <fieldset class="rounded-xl border border-border-subtle">
                <legend class="ml-2 flex items-center gap-2 px-1 text-sm font-bold text-bsi-green-700">
                    <i class="bi bi-folder2-open" aria-hidden="true"></i> {{ $nama }}
                </legend>
                <div class="grid gap-4 px-4 pt-2 pb-4 md:grid-cols-2">
                    @foreach($items as $item)
                        @include('nasabah.permintaan-formulir._field', [
                            'field' => $item['field'],
                            'i' => $item['i'],
                            'p' => $p,
                            'nilaiLama' => trim((string) data_get($p->jawaban_data, $item['i'].'.jawaban', '')) !== ''
                                ? data_get($p->jawaban_data, $item['i'].'.jawaban')
                                : ($dataProfil[$item['field']['key']] ?? ''),
                        ])
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <div>
            <label for="catatan-nasabah-{{ $p->id }}" class="mb-1.5 block text-sm font-semibold text-text-secondary">{{ __('permintaan.catatanTambahan') }}</label>
            <textarea id="catatan-nasabah-{{ $p->id }}" name="jawaban_nasabah" rows="2" maxlength="2000"
                      class="form-input w-full"
                      placeholder="{{ __('permintaan.catatanTambahanPlaceholder') }}">{{ old('jawaban_nasabah', $p->jawaban_nasabah) }}</textarea>
        </div>
    @else
        <textarea name="jawaban_nasabah" rows="4" maxlength="2000"
                  class="form-input w-full @error('jawaban_nasabah') error @enderror"
                  placeholder="{{ __('permintaan.jawabPlaceholder') }}">{{ old('jawaban_nasabah', $p->jawaban_nasabah) }}</textarea>
        @error('jawaban_nasabah') <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
    @endif

    <div class="flex flex-wrap items-center gap-2 border-t border-border-subtle pt-4">
        <button name="aksi" value="kirim" class="btn-primary"><i class="bi bi-send"></i> {{ __('permintaan.kirimJawaban') }}</button>
        <button name="aksi" value="simpan" class="btn-outline" formnovalidate><i class="bi bi-save"></i> {{ __('permintaan.simpanDraf') }}</button>
        <span class="text-xs text-text-muted">{{ __('permintaan.simpanNantiHint') }}</span>
    </div>
</form>
