@if (session('status'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition.opacity.duration.200ms
        class="fixed right-4 top-[72px] z-40 max-w-sm rounded-xl border border-emerald-500/50 bg-emerald-900/80 px-4 py-3 text-sm text-emerald-50 shadow-xl shadow-emerald-500/30"
    >
        <div class="flex items-start gap-2">
            <span class="mt-[2px] text-lg">✔</span>
            <div class="flex-1">
                {{ session('status') }}
            </div>
            <button
                type="button"
                class="ml-2 text-xs text-emerald-100/80 hover:text-emerald-50"
                @click="show = false"
            >
                ✕
            </button>
        </div>
    </div>
@endif
