<x-app-layout>
    <div class="min-h-screen bg-slate-950 text-slate-100">

        {{-- Bandeau en haut --}}
        <header class="border-b border-slate-800 bg-slate-950/80 backdrop-blur">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                        Statistiques & analyses
                    </h1>
                    <p class="mt-1 text-sm text-slate-400">
                        Vue détaillée de vos performances commerciales, clients et tâches.
                    </p>
                </div>

                {{-- Filtre période (placeholder, à brancher plus tard) --}}
                <div class="flex items-center gap-3">
                    <button
                        class="inline-flex items-center rounded-xl border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-xs text-slate-200 hover:border-slate-500 hover:text-slate-50 transition">
                        30 derniers jours
                    </button>
                    <button
                        class="inline-flex items-center rounded-xl border border-slate-800 bg-slate-950/80 px-3 py-1.5 text-[11px] text-slate-400 hover:border-slate-600 hover:text-slate-100 transition">
                        Personnaliser (bientôt)
                    </button>
                </div>
            </div>
        </header>

        {{-- Contenu principal --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

            {{-- Ligne de KPIs principaux --}}
            <section class="grid grid-cols-1 md:grid-cols-4 gap-6">
                {{-- Taux de conversion --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-10 -right-10 h-24 w-24 rounded-full bg-emerald-500/25 blur-3xl"></div>
                    <div class="p-5 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-emerald-300/80">
                            Taux de conversion
                        </p>
                        <div class="mt-3 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ $conversionRate ?? '0' }}%
                            </p>
                            <span class="text-[11px] text-emerald-300/80">
                                des deals gagnés
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Sur la période sélectionnée.
                        </p>
                    </div>
                </div>

                {{-- Valeur du pipeline --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-12 -right-8 h-28 w-28 rounded-full bg-cyan-500/25 blur-3xl"></div>
                    <div class="p-5 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-cyan-300/80">
                            Valeur du pipeline
                        </p>
                        <div class="mt-3 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ number_format($pipelineValue ?? 0, 0, ',', ' ') }} €
                            </p>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Montant total des deals ouverts.
                        </p>
                    </div>
                </div>

                {{-- CA gagné ce mois-ci --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-10 -right-10 h-24 w-24 rounded-full bg-fuchsia-500/25 blur-3xl"></div>
                    <div class="p-5 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-fuchsia-300/80">
                            CA gagné
                        </p>
                        <div class="mt-3 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ number_format($revenueThisMonth ?? 0, 0, ',', ' ') }} €
                            </p>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Deals marqués comme gagnés sur le mois.
                        </p>
                    </div>
                </div>

                {{-- Tâches en retard --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-10 -right-12 h-28 w-28 rounded-full bg-rose-500/25 blur-3xl"></div>
                    <div class="p-5 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-rose-300/80">
                            Tâches en retard
                        </p>
                        <div class="mt-3 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ $overdueTasksCount ?? 0 }}
                            </p>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Tâches dont l’échéance est dépassée.
                        </p>
                        @if (Route::has('tasks.index'))
                            <a href="{{ route('tasks.index') }}" class="mt-3 inline-flex items-center text-[11px] font-medium text-rose-300 hover:text-rose-200">
                                Voir les tâches en retard
                                <span class="ml-1 text-[10px]">➜</span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Pipeline + répartition clients --}}
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Performance du pipeline --}}
                <div class="lg:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                    <div class="border-b border-slate-800 px-5 py-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-100">
                            Performance du pipeline
                        </h2>
                        @if (Route::has('deals.index'))
                            <a href="{{ route('deals.index') }}" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">
                                Ouvrir le pipeline
                            </a>
                        @endif
                    </div>

                    <div class="p-5 space-y-4 text-sm">
                        {{-- Barre horizontale segmentée (placeholder) --}}
                        <div>
                            <p class="text-xs text-slate-400 mb-2">
                                Répartition des deals par étape (en valeur €).
                            </p>

                            <div class="flex h-3 overflow-hidden rounded-full border border-slate-800 bg-slate-900">
                                {{-- Exemple : chaque div = une étape, width à adapter en pourcentage --}}
                                <div class="h-full bg-fuchsia-500/70" style="width: {{ $stagePercentages['lead'] ?? 10 }}%"></div>
                                <div class="h-full bg-cyan-500/70" style="width: {{ $stagePercentages['qualified'] ?? 20 }}%"></div>
                                <div class="h-full bg-indigo-500/70" style="width: {{ $stagePercentages['proposal'] ?? 30 }}%"></div>
                                <div class="h-full bg-amber-500/70" style="width: {{ $stagePercentages['negotiation'] ?? 20 }}%"></div>
                                <div class="h-full bg-emerald-500/70" style="width: {{ $stagePercentages['closing'] ?? 20 }}%"></div>
                            </div>

                            <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 text-[11px] text-slate-400">
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-fuchsia-500"></span>
                                    Lead
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-cyan-500"></span>
                                    Intéressés
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                                    Devis envoyés
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    En discussion
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    En clôture
                                </div>
                            </div>
                        </div>

                        {{-- Placeholder pour un futur graphique ligne/barres --}}
                        <div class="mt-4">
                            <p class="text-xs text-slate-400 mb-2">
                                Évolution du nombre de deals gagnés par mois.
                            </p>
                            <div
                                class="flex items-center justify-center rounded-xl border border-dashed border-slate-700 bg-slate-950/70 px-4 py-10 text-[11px] text-slate-500">
                                Zone graphique (à brancher avec un composant chart JS plus tard).
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Répartition des clients --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                    <div class="border-b border-slate-800 px-5 py-3">
                        <h2 class="text-sm font-semibold text-slate-100">
                            Répartition des clients
                        </h2>
                    </div>

                    <div class="p-5 space-y-4 text-sm">
                        <p class="text-xs text-slate-400">
                            Aperçu des types de clients que vous attirez le plus.
                        </p>

                        {{-- Liste secteurs / origines (placeholders dynamiques) --}}
                        <div class="space-y-3">
                            @forelse(($topSectors ?? []) as $sector)
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-medium text-slate-100">
                                            {{ $sector['label'] }}
                                        </span>
                                        <span class="text-[11px] text-slate-500">
                                            {{ $sector['clients_count'] }} clients ·
                                            {{ number_format($sector['percentage'], 1, ',', ' ') }} %
                                        </span>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-slate-900 px-2 py-1 text-[11px] text-slate-300">
                                        {{ $sector['tagline'] ?? 'Secteur prioritaire' }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-[11px] text-slate-500">
                                    Pas encore assez de données pour afficher cette section.
                                </p>
                            @endforelse
                        </div>

                        <div class="mt-4 border-t border-slate-800 pt-3">
                            <p class="text-[11px] text-slate-500">
                                Tu pourras alimenter ces données avec des agrégations sur la table <code class="text-[10px] text-slate-400">clients</code>
                                (champ <code>sector</code>, <code>origin</code>, etc.).
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Productivité & tâches --}}
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Tâches / productivité --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                    <div class="border-b border-slate-800 px-5 py-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-100">
                            Productivité & tâches
                        </h2>
                        @if (Route::has('tasks.index'))
                            <a href="{{ route('tasks.index') }}" class="text-[11px] font-medium text-emerald-300 hover:text-emerald-200">
                                Voir toutes les tâches
                            </a>
                        @endif
                    </div>

                    <div class="p-5 space-y-4 text-sm">
                        <div class="grid grid-cols-3 gap-3 text-center text-[11px]">
                            <div class="rounded-xl border border-slate-800 bg-slate-950/90 px-2 py-3">
                                <p class="text-slate-400">Aujourd’hui</p>
                                <p class="mt-1 text-lg font-semibold text-slate-50">
                                    {{ $tasksTodayCount ?? 0 }}
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-800 bg-slate-950/90 px-2 py-3">
                                <p class="text-slate-400">Cette semaine</p>
                                <p class="mt-1 text-lg font-semibold text-slate-50">
                                    {{ $tasksWeekCount ?? 0 }}
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-800 bg-slate-950/90 px-2 py-3">
                                <p class="text-slate-400">Terminées</p>
                                <p class="mt-1 text-lg font-semibold text-emerald-400">
                                    {{ $tasksDoneCount ?? 0 }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs text-slate-400 mb-2">
                                Répartition des tâches (en cours vs terminées).
                            </p>
                            <div class="flex h-3 overflow-hidden rounded-full border border-slate-800 bg-slate-900">
                                @php
                                    $pendingPct = $tasksPendingPercentage ?? 50;
                                    $donePct = max(0, 100 - $pendingPct);
                                @endphp
                                <div class="h-full bg-amber-500/80" style="width: {{ $pendingPct }}%"></div>
                                <div class="h-full bg-emerald-500/80" style="width: {{ $donePct }}%"></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[11px] text-slate-400">
                                <span class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    En cours
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Terminées
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Historique d’activité --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                    <div class="border-b border-slate-800 px-5 py-3">
                        <h2 class="text-sm font-semibold text-slate-100">
                            Historique d’activité
                        </h2>
                    </div>

                    <div class="p-5 space-y-4 text-sm">
                        <p class="text-xs text-slate-400">
                            Dernières actions sur vos clients, deals et tâches.
                        </p>

                        <div class="space-y-3 text-[11px]">
                            @forelse(($recentActivities ?? []) as $activity)
                                <div class="flex items-start gap-3">
                                    <div class="mt-0.5 h-2 w-2 rounded-full
                                        @class([
                                            'bg-emerald-400' => $activity['type'] === 'task',
                                            'bg-cyan-400'   => $activity['type'] === 'deal',
                                            'bg-fuchsia-400'=> $activity['type'] === 'client',
                                            'bg-slate-500'  => ! in_array($activity['type'], ['task','deal','client']),
                                        ])">
                                    </div>
                                    <div>
                                        <p class="text-slate-100">
                                            {{ $activity['label'] ?? 'Action' }}
                                        </p>
                                        <p class="text-slate-500">
                                            {{ $activity['description'] ?? '' }}
                                        </p>
                                        <p class="mt-0.5 text-[10px] text-slate-500">
                                            {{ $activity['date'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-[11px] text-slate-500">
                                    Aucune activité récente à afficher pour le moment.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </section>

        </main>
    </div>
</x-app-layout>
