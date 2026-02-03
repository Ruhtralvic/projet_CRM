{{-- Sidebar fixe, qui glisse à gauche / droite --}}
<aside
    class="hidden md:block fixed top-[56px] bottom-0 left-0 z-30 w-60 border-r border-slate-800 bg-slate-950/95"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-60'"
    x-transition:enter="transition-transform duration-300 ease-out"
    x-transition:enter-start="-translate-x-60"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition-transform duration-300 ease-in"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-60"
>
    <nav class="flex flex-col h-full w-full py-4">

        {{-- Titre --}}
        <div class="px-4 pb-3">
            <p class="text-[11px] uppercase tracking-[0.18em] text-slate-500">
                Navigation
            </p>
        </div>

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
        class="mx-2 mb-1 flex items-center px-4 py-2.5 text-sm rounded-lg
                {{ request()->routeIs('dashboard')
                        ? 'bg-slate-900/90 text-cyan-300 ring-1 ring-cyan-500/50 shadow-md shadow-cyan-500/20'
                        : 'text-slate-300 hover:text-cyan-200 hover:bg-slate-900/70' }}">
            <span class="text-[13px] font-medium">Dashboard</span>
        </a>

        {{-- Clients --}}
        <a href="{{ route('clients.index') }}"
        class="mx-2 mb-1 flex items-center px-4 py-2.5 text-sm rounded-lg
                {{ request()->routeIs('clients.*')
                        ? 'bg-slate-900/90 text-cyan-300 ring-1 ring-cyan-500/50 shadow-md shadow-cyan-500/20'
                        : 'text-slate-300 hover:text-cyan-200 hover:bg-slate-900/70' }}">
            <span class="text-[13px] font-medium">Clients</span>
        </a>

        {{-- Deals --}}
        @if (Route::has('deals.index'))
            <a href="{{ route('deals.index') }}"
            class="mx-2 mb-1 flex items-center px-4 py-2.5 text-sm rounded-lg
                    {{ request()->routeIs('deals.*')
                            ? 'bg-slate-900/90 text-cyan-300 ring-1 ring-cyan-500/50 shadow-md shadow-cyan-500/20'
                            : 'text-slate-300 hover:text-cyan-200 hover:bg-slate-900/70' }}">
                <span class="text-[13px] font-medium">Deals</span>
            </a>
        @endif

        {{-- Tâches --}}
        @if (Route::has('tasks.index'))
            <a href="{{ route('tasks.index') }}"
            class="mx-2 mb-1 flex items-center px-4 py-2.5 text-sm rounded-lg
                    {{ request()->routeIs('tasks.*')
                            ? 'bg-slate-900/90 text-cyan-300 ring-1 ring-cyan-500/50 shadow-md shadow-cyan-500/20'
                            : 'text-slate-300 hover:text-cyan-200 hover:bg-slate-900/70' }}">
                <span class="text-[13px] font-medium">Tâches</span>
            </a>
        @endif

        {{-- Statistiques (nouveau) --}}
        @if (Route::has('stats'))
            <a href="{{ route('stats') }}"
            class="mx-2 mb-1 flex items-center px-4 py-2.5 text-sm rounded-lg
                    {{ request()->routeIs('stats')
                            ? 'bg-slate-900/90 text-cyan-300 ring-1 ring-cyan-500/50 shadow-md shadow-cyan-500/20'
                            : 'text-slate-300 hover:text-cyan-200 hover:bg-slate-900/70' }}">
                <span class="text-[13px] font-medium">Statistiques</span>
            </a>
        @endif


        {{-- Bas --}}
        <div class="mt-auto px-4 pt-4">
            <p class="text-[10px] text-slate-500">
                Mon CRM · v1
            </p>
        </div>

        {{-- Bouton de fermeture sur le bord droit de la sidebar --}}
        <button
            type="button"
            x-show="sidebarOpen"
            x-transition.opacity.duration.150ms
            @click="sidebarOpen = false"
            class="absolute top-1/2 -right-3 flex h-14 w-4 -translate-y-1/2 items-center justify-center rounded-r-full border border-slate-700 bg-slate-900/90 text-[11px] text-slate-300 hover:bg-slate-800 hover:text-cyan-300 transition"
            title="Réduire la navigation"
        >
            ‹
        </button>
    </nav>
</aside>

{{-- Handle visible quand la sidebar est fermée --}}
<button
    type="button"
    x-show="!sidebarOpen"
    x-transition.opacity.duration.150ms
    @click="sidebarOpen = true"
    class="hidden md:flex fixed top-[50%] left-0 z-20 h-14 w-4 -translate-y-1/2 items-center justify-center rounded-r-full border border-slate-700 bg-slate-900/90 text-[11px] text-slate-300 hover:bg-slate-800 hover:text-cyan-300 transition"
    title="Afficher la navigation"
>
    ›
</button>

