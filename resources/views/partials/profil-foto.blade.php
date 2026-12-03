@props(['user' => null])

@php
    $user = $user ?? auth()->user();
    $punyaFoto = trim((string) $user->foto_profil) !== '';
    $inisial = strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="flex flex-wrap items-center gap-5">
    <div class="relative h-24 w-24 shrink-0 overflow-hidden rounded-full bg-surface-weak ring-2 ring-border-subtle">
        @if($punyaFoto)
            <img id="profil-foto-pratinjau" src="{{ route('foto.profil', $user) }}"
                 alt="{{ $user->name }}" class="h-full w-full object-cover">
        @else
            <div id="profil-foto-pratinjau"
                 class="flex h-full w-full items-center justify-center text-3xl font-extrabold text-text-muted">{{ $inisial }}</div>
        @endif
    </div>

    <div class="min-w-0">
        <label for="foto" class="btn-outline btn-sm mb-1.5 cursor-pointer">
            <i class="bi bi-camera"></i> {{ $punyaFoto ? __('fotoProfil.ganti') : __('fotoProfil.choose') }}
        </label>
        <p class="text-xs text-text-muted">{{ __('fotoProfil.hint') }}</p>
    </div>

    @if($punyaFoto)
        <label class="flex cursor-pointer items-start gap-2 text-sm text-text-secondary">
            <input type="checkbox" name="hapus_foto" value="1" class="mt-0.5">
            {{ __('fotoProfil.remove') }}
        </label>
    @endif
</div>

<input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" class="hidden"
       aria-label="{{ __('fotoProfil.choose') }}">

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('foto');
    const target = document.getElementById('profil-foto-pratinjau');
    if (!input || !target) return;
    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            if (target.tagName === 'IMG') {
                target.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = @json($user->name);
                img.className = 'h-full w-full object-cover';
                target.replaceWith(img);
            }
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush