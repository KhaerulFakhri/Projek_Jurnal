@props([
    'sumber' => 'formulir',
    'formulirId' => null,
    'bastId' => null,
    'title' => null,
    'subtitle' => null,
])

@php
    $modalId = 'koreksi-modal-' . $sumber . '-' . $formulirId . '-' . ($bastId ?? 'x');
@endphp

<div id="{{ $modalId }}"
     x-data="{ open: false }"
     x-show="open"
     x-cloak
     x-transition.opacity.duration.150ms
     class="fixed inset-0 z-[60] flex items-center justify-center px-4 py-8"
     aria-modal="true" role="dialog"
     @keydown.escape.window.prevent="open = false">
    <div class="absolute inset-0 bg-black/45 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-modal">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-linear-to-r from-bsi-green-700 via-bsi-green-500 to-bsi-gold-400"></div>
        <div class="border-b border-border-subtle px-5 py-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-text-primary">{{ $title ?? __('koreksi.title') }}</h3>
                    <p class="mt-0.5 text-sm text-text-muted">{{ $subtitle ?? __('koreksi.subtitle') }}</p>
                </div>
                <button type="button" @click="open = false" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-text-muted transition hover:bg-surface-strong hover:text-text-primary" aria-label="{{ __('common.close') }}">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>
        </div>
        <form method="POST" action="{{ route('nasabah.koreksi.store') }}" class="p-5">
            @csrf
            <input type="hidden" name="sumber" value="{{ $sumber }}">
            <input type="hidden" name="formulir_id" value="{{ $formulirId }}">
            @if($bastId)
                <input type="hidden" name="bast_id" value="{{ $bastId }}">
            @endif
            <div>
                <label for="catatan-{{ $modalId }}" class="mb-1.5 block text-sm font-semibold text-text-primary">
                    {{ __('koreksi.catatan') }}
                </label>
                <textarea name="catatan" id="catatan-{{ $modalId }}" rows="4" required class="form-input resize-y">{{ old('catatan') }}</textarea>
                <p class="mt-1.5 text-xs text-text-muted">{{ __('koreksi.hint') }}</p>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" @click="open = false" class="btn-outline">{{ __('common.cancel') }}</button>
                <button type="submit" class="btn-primary"><i class="bi bi-send"></i> {{ __('koreksi.submit') }}</button>
            </div>
        </form>
    </div>
</div>

@once
@push('scripts')
<script>
    window.bsiOpenKoreksi = function (id) {
        var el = document.getElementById(id);
        if (el && el._x_dataStack) {
            el._x_dataStack[0].open = true;
        }
    };
</script>
@endpush
@endonce