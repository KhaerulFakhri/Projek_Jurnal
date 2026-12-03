@if(session('success') || session('status'))
<div class="pointer-events-none fixed inset-x-4 bottom-4 z-[80] flex flex-col items-end gap-3 sm:inset-x-auto sm:right-6 sm:bottom-6"
     aria-live="polite" aria-atomic="true">
    @if(session('success'))
        <div role="status"
             class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-2xl border border-success-border bg-surface shadow-dropdown">
            <div class="flex items-start gap-3 p-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-success-bg text-success-text"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-text-primary">{{ session('success') }}</p>
                </div>
            </div>
            <div class="h-1 w-full bg-border-subtle">
                <div class="h-full rounded-r-full bg-success-text" style="width:100%"></div>
            </div>
        </div>
    @endif
    @if(session('status'))
        <div role="status"
             class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-2xl border border-info-border bg-surface shadow-dropdown">
            <div class="flex items-start gap-3 p-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-info-bg text-info-text"><i class="bi bi-info-circle-fill" aria-hidden="true"></i></span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-text-primary">{{ session('status') }}</p>
                </div>
            </div>
            <div class="h-1 w-full bg-border-subtle">
                <div class="h-full rounded-r-full bg-info-text" style="width:100%"></div>
            </div>
        </div>
    @endif
</div>
@endif

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-circle-fill mt-0.5 shrink-0" aria-hidden="true"></i>
        <div class="flex-1">
            <p class="font-semibold">{{ __('common.errors_occurred') }}</p>
            <ul class="mt-1 list-disc pl-4">
                @foreach($errors->all() as $error)
                    <li class="mt-0.5">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif