@php
    $tipe = $field['tipe'] ?? 'text';
    $opsi = $field['opsi'] ?? [];
    $labelOpsi = $field['label_opsi'] ?? $opsi;
    $errorKey = "jawaban_data.{$i}.jawaban";
    $name = "jawaban_data[{$i}][jawaban]";
    $nilai = old($errorKey, $nilaiLama ?? '');
    $id = "jawaban-{$p->id}-{$i}";
    $lebar = in_array($tipe, ['textarea', 'checkbox', 'radio'], true) ? 'md:col-span-2' : '';
    $wajib = (bool) ($field['wajib'] ?? false);
@endphp

<div class="{{ $lebar }}">
    @if($tipe === 'checkbox')
        <label for="{{ $id }}" class="flex cursor-pointer items-start gap-2.5 rounded-lg border border-border-subtle bg-surface-muted/40 px-3.5 py-2.5 text-sm text-text-secondary">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked($nilai) @required($wajib)
                   class="mt-0.5 h-4 w-4 shrink-0 rounded border-border-subtle text-bsi-green-700 focus:ring-bsi-green-600">
            <span>
                {{ $field['label'] }}
                @if($wajib)
                    <span class="text-xs font-semibold text-danger-text">({{ __('permintaan.fieldWajib') }})</span>
                @else
                    <span class="text-xs text-text-muted">({{ __('permintaan.opsional') }})</span>
                @endif
            </span>
        </label>
    @else
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-text-secondary">
            {{ $field['label'] }}
            @if($wajib)
                <span class="text-xs font-semibold text-danger-text">({{ __('permintaan.fieldWajib') }})</span>
            @else
                <span class="text-xs text-text-muted">({{ __('permintaan.opsional') }})</span>
            @endif
        </label>

        @if($tipe === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="2" maxlength="2000" @required($wajib)
                      class="form-input w-full @error($errorKey) error @enderror"
                      placeholder="{{ __('permintaan.jawabanFieldPlaceholder') }}">{{ $nilai }}</textarea>
        @elseif($tipe === 'select')
            <select id="{{ $id }}" name="{{ $name }}" @required($wajib)
                    class="form-select w-full @error($errorKey) error @enderror">
                <option value="">{{ __('form.select') }}</option>
                @foreach($opsi as $oi => $value)
                    <option value="{{ $value }}" @selected((string) $nilai === (string) $value)>{{ $labelOpsi[$oi] ?? $value }}</option>
                @endforeach
            </select>
        @elseif($tipe === 'radio')
            <div class="flex flex-wrap gap-x-4 gap-y-2 pt-0.5">
                @foreach($opsi as $oi => $value)
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-text-secondary">
                        <input type="radio" name="{{ $name }}" value="{{ $value }}" @checked((string) $nilai === (string) $value) @required($wajib)
                               class="h-4 w-4 border-border-subtle text-bsi-green-700 focus:ring-bsi-green-600">
                        {{ $labelOpsi[$oi] ?? $value }}
                    </label>
                @endforeach
            </div>
        @else
            <input type="{{ in_array($tipe, ['email', 'date', 'number'], true) ? $tipe : 'text' }}"
                   id="{{ $id }}" name="{{ $name }}" value="{{ $nilai }}" maxlength="2000" @required($wajib)
                   class="form-input w-full @error($errorKey) error @enderror"
                   placeholder="{{ __('permintaan.jawabanFieldPlaceholder') }}">
        @endif
    @endif

    @error($errorKey) <p class="mt-1 text-sm text-danger-text">{{ $message }}</p> @enderror
</div>
