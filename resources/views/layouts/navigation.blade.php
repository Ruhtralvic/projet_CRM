<nav class="border-b border-slate-800 bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between">

            <div class="flex items-center space-x-3">
                {{-- Logo + titre --}}
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <div class="h-8 w-8 rounded-xl bg-gradient-to-tr from-fuchsia-500 via-indigo-500 to-cyan-400 flex items-center justify-center shadow-lg shadow-fuchsia-500/30">
                        <span class="text-xs font-bold text-slate-950">C</span>
                    </div>
                    <span class="text-sm font-semibold tracking-wide text-slate-100">
                        Aovan's CRM
                    </span>
                </a>
            </div>


            {{-- Centre : liens principaux --}}
                <div class="hidden md:flex items-center space-x-6 text-sm">
                    <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-1 {{ request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-300' }}">
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('clients.index') }}"
                    class="flex items-center gap-1 {{ request()->routeIs('clients.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-300' }}">
                        <span>Clients</span>
                    </a>

                    @if (Route::has('deals.index'))
                        <a href="{{ route('deals.index') }}"
                        class="flex items-center gap-1 {{ request()->routeIs('deals.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-300' }}">
                            <span>Deals</span>
                        </a>
                    @endif

                    @if (Route::has('tasks.index'))
                        <a href="{{ route('tasks.index') }}"
                        class="flex items-center gap-1 {{ request()->routeIs('tasks.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-300' }}">
                            <span>Tâches</span>
                        </a>
                    @endif

                    {{-- 🔥 Nouveau : lien Statistiques --}}
                    @if (Route::has('stats'))
                        <a href="{{ route('stats') }}"
                        class="flex items-center gap-1 {{ request()->routeIs('stats') ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-300' }}">
                            <span>Statistiques</span>
                        </a>
                    @endif
                </div>


            {{-- Droite : notifications (future) + menu utilisateur --}}
            <div class="flex items-center space-x-4">

                {{-- Icône cloche (placeholder pour plus tard) --}}
                <button type="button"
                        class="hidden sm:inline-flex items-center justify-center rounded-full h-8 w-8 border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-cyan-300 hover:border-cyan-400/70 shadow-sm shadow-slate-900/60 transition">
                    <!-- simple icône cloche en SVG -->
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M14.857 17.657A2 2 0 0 1 13 19H11a2 2 0 0 1-1.857-1.343M6 9a6 6 0 1 1 12 0c0 1.657.3 3.048.8 4.243.243.586.365.879.352 1.09a1 1 0 0 1-.405.75C18.4 15.5 18.07 15.5 17.41 15.5H6.59c-.66 0-.99 0-1.337-.417a1 1 0 0 1-.405-.75c-.013-.211.109-.504.352-1.09C5.7 12.048 6 10.657 6 9Z"/>
                    </svg>
                </button>

                {{-- Menu utilisateur --}}
                @auth
                    <div class="relative">
                        <details class="group relative">
                            <summary class="list-none flex items-center cursor-pointer select-none">
                                <div class="mr-2 text-xs text-slate-300 text-right hidden sm:block">
                                    <div class="font-medium text-slate-100">
                                        {{ Auth::user()->name }}
                                    </div>
                                    <div class="text-[10px] text-slate-500">
                                        Connecté
                                    </div>
                                </div>
                                <div class="h-8 w-8 rounded-full bg-slate-800 border border-slate-600 flex items-center justify-center text-[11px] font-semibold text-slate-100">
                                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </summary>

                            <div class="absolute right-0 mt-2 w-44 rounded-xl border border-slate-700 bg-slate-950/95 shadow-xl shadow-black/70 py-1 text-sm z-20">
                                @if (Route::has('profile.edit'))
                                    <a href="{{ route('profile.edit') }}"
                                       class="block px-3 py-2 text-slate-200 hover:bg-slate-800/80">
                                        Profil
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-3 py-2 text-red-300 hover:bg-red-900/40 hover:text-red-100">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                @endauth
            </div>

        </div>
    </div>
</nav>
