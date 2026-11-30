@if (session('success'))
    <div role="alert"
        class="mb-4 flex items-center justify-between rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">
        <div class="flex items-center gap-2.5">
            <x-heroicon-o-check-circle class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" />
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif
