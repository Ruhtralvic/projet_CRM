<x-app-layout>
    <div class="min-h-screen bg-slate-950 text-slate-100">

        {{-- Contenu principal (header intégré, plus compact) --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-6">

            {{-- Bandeau compact : titre + filtre période --}}
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h1 class="text-lg font-semibold tracking-tight text-slate-50">
                        Tableau de bord
                    </h1>
                    <p class="mt-0.5 text-[11px] text-slate-400">
                        Vue d’ensemble de vos clients, deals et tâches.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        class="inline-flex items-center rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-1 text-[11px] text-slate-200 hover:border-slate-500 hover:text-slate-50 transition">
                        30 derniers jours
                    </button>
                </div>
            </div>

            {{-- 4 cartes de stats principales --}}
            <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- Clients --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-12 -right-10 h-32 w-32 rounded-full bg-fuchsia-500/25 blur-3xl"></div>
                    <div class="p-4 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-fuchsia-300/80">
                            Clients
                        </p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ $clientsCount ?? 0 }}
                            </p>
                            @if(!empty($newClientsThisMonth))
                                <span class="text-[11px] text-fuchsia-300/80">
                                    +{{ $newClientsThisMonth }} ce mois-ci
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Fiches clients que vous gérez.
                        </p>
                        <a href="{{ route('clients.index') }}" class="mt-3 inline-flex items-center text-xs font-medium text-fuchsia-300 hover:text-fuchsia-200">
                            Voir les clients
                            <span class="ml-1 text-[10px]">➜</span>
                        </a>
                    </div>
                </div>

                {{-- Pipeline (valeur des deals ouverts) --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-12 -right-10 h-32 w-32 rounded-full bg-cyan-500/25 blur-3xl"></div>
                    <div class="p-4 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-cyan-300/80">
                            Valeur du pipeline
                        </p>
                        <div class="mt-2 flex flex-col gap-1">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ number_format($openDealsAmount ?? 0, 0, ',', ' ') }} €
                            </p>
                            <p class="text-xs text-slate-400">
                                {{ $dealsCount ?? 0 }} opportunités en cours.
                            </p>
                        </div>
                        @if (Route::has('deals.index'))
                            <a href="{{ route('deals.index') }}" class="mt-3 inline-flex items-center text-xs font-medium text-cyan-300 hover:text-cyan-200">
                                Voir le pipeline
                                <span class="ml-1 text-[10px]">➜</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Deals gagnés ce mois-ci --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-12 -right-10 h-32 w-32 rounded-full bg-emerald-500/25 blur-3xl"></div>
                    <div class="p-4 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-emerald-300/80">
                            Deals gagnés (mois)
                        </p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ number_format($wonDealsAmountThisMonth ?? 0, 0, ',', ' ') }} €
                            </p>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $wonDealsCountThisMonth ?? 0 }} deals marqués comme gagnés.
                        </p>
                        @if(!empty($conversionRate))
                            <p class="mt-1 text-[11px] text-emerald-300/80">
                                Taux de conversion : {{ $conversionRate }} %
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Tâches en retard --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 shadow-xl">
                    <div class="absolute -top-12 -right-10 h-32 w-32 rounded-full bg-rose-500/25 blur-3xl"></div>
                    <div class="p-4 relative">
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-rose-300/80">
                            Tâches en retard
                        </p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <p class="text-3xl font-semibold text-slate-50">
                                {{ $overdueTasksCount ?? 0 }}
                            </p>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Tâches dont l’échéance est dépassée.
                        </p>
                        @if (Route::has('tasks.index'))
                            <a href="{{ route('tasks.index') }}" class="mt-3 inline-flex items-center text-xs font-medium text-rose-300 hover:text-rose-200">
                                Voir les tâches
                                <span class="ml-1 text-[10px]">➜</span>
                            </a>
                        @endif
                    </div>
                </div>

            </section>

                {{-- Pipeline (jauge compacte + chiffres) --}}
                <div class="xl:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                    <div class="border-b border-slate-800 px-4 py-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-100">
                            Vue du pipeline
                        </h2>
                        @if (Route::has('deals.index'))
                            <a href="{{ route('deals.index') }}" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">
                                Ouvrir le pipeline
                            </a>
                        @endif
                    </div>

                    <div class="p-4 space-y-3 text-sm">
                        <p class="text-xs text-slate-400">
                            Répartition de la valeur des deals par étape.
                        </p>

                        @php
                        // Pourcentages déjà calculés côté contrôleur (pour la jauge)
                        $stagePercentages = $stagePercentages ?? [
                            'nouveau'    => 0,
                            'interesse'  => 0,
                            'devis'      => 0,
                            'discussion' => 0,
                        ];

                        // Total des deals ouverts dans le pipeline
                        // adapte le nom si chez toi c'est $openDealsCount
                        $totalDealsOpen = $dealsCount ?? 0;

                        // Approximation du nombre de deals par étape à partir des pourcentages
                        $stageCounts = [];
                        foreach (['nouveau', 'interesse', 'devis', 'discussion'] as $key) {
                            $pct = $stagePercentages[$key] ?? 0;
                            $stageCounts[$key] = $totalDealsOpen > 0
                                ? max(0, (int) round($totalDealsOpen * $pct / 100))
                                : 0;
                        }
                    @endphp

                    {{-- Jauge de pipeline --}}
                    <div class="flex h-3 overflow-hidden rounded-full border border-slate-800 bg-slate-900">
                        <div class="h-full bg-fuchsia-500/80"
                            style="width: {{ $stagePercentages['nouveau'] ?? 0 }}%"></div>
                        <div class="h-full bg-cyan-500/80"
                            style="width: {{ $stagePercentages['interesse'] ?? 0 }}%"></div>
                        <div class="h-full bg-indigo-500/80"
                            style="width: {{ $stagePercentages['devis'] ?? 0 }}%"></div>
                        <div class="h-full bg-amber-500/80"
                            style="width: {{ $stagePercentages['discussion'] ?? 0 }}%"></div>
                    </div>

                    {{-- Légende + chiffres --}}
                    <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3 text-[11px] text-slate-400">
                        <div>
                            <div class="flex items-center gap-1 mb-0.5">
                                <span class="h-2 w-2 rounded-full bg-fuchsia-500"></span>
                                <span>Nouveau</span>
                            </div>
                            <p>{{ $stageCounts['nouveau'] }} deals · {{ $stagePercentages['nouveau'] ?? 0 }} %</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-1 mb-0.5">
                                <span class="h-2 w-2 rounded-full bg-cyan-500"></span>
                                <span>Intéressé</span>
                            </div>
                            <p>{{ $stageCounts['interesse'] }} deals · {{ $stagePercentages['interesse'] ?? 0 }} %</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-1 mb-0.5">
                                <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                                <span>Devis</span>
                            </div>
                            <p>{{ $stageCounts['devis'] }} deals · {{ $stagePercentages['devis'] ?? 0 }} %</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-1 mb-0.5">
                                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>Discussion</span>
                            </div>
                            <p>{{ $stageCounts['discussion'] }} deals · {{ $stagePercentages['discussion'] ?? 0 }} %</p>
                        </div>
                    </div>

                    <p class="mt-2 text-[11px] text-slate-500">
                        Total : <span class="font-medium text-slate-200">{{ $totalDealsOpen }}</span> deals ouverts.
                    </p>

                </div>



                {{-- Productivité & tâches / activité rapide --}}
                <div class="space-y-4">

                    {{-- Bloc productivité --}}
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                        <div class="border-b border-slate-800 px-4 py-3 flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-slate-100">
                                Productivité & tâches
                            </h2>
                            @if (Route::has('tasks.create'))
                                <a href="{{ route('tasks.create') }}" class="text-[11px] font-medium text-emerald-300 hover:text-emerald-200">
                                    + Nouvelle tâche
                                </a>
                            @endif
                        </div>

                        <div class="p-4 space-y-4 text-sm">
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

                            {{-- Jauge tâches --}}
                            <div class="mt-1">
                                <p class="text-xs text-slate-400 mb-2">
                                    Répartition des tâches en cours / terminées.
                                </p>
                                @php
                                    $pendingPct = $tasksPendingPercentage ?? 50;
                                    $donePct = max(0, 100 - $pendingPct);
                                @endphp
                                <div class="flex h-3 overflow-hidden rounded-full border border-slate-800 bg-slate-900">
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

                    {{-- Bloc "Prochaines actions" (compact + top 3) --}}
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
                        <div class="border-b border-slate-800 px-4 py-3 flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-slate-100">
                                Prochaines actions
                            </h2>
                            @if (Route::has('tasks.index'))
                                <a href="{{ route('tasks.index') }}" class="text-[11px] font-medium text-emerald-300 hover:text-emerald-200">
                                    Voir toutes les tâches
                                </a>
                            @endif
                        </div>

                        <div class="p-4 space-y-3 text-[11px]">
                            @php
                                $tasksPreview = collect($nextTasks ?? [])->take(3);
                            @endphp

                            @forelse($tasksPreview as $task)
                                <a href="{{ route('tasks.show', $task['id']) }}"
                                class="flex items-start gap-3 rounded-xl border border-slate-800 bg-slate-950 px-3 py-2 hover:border-emerald-400 hover:bg-slate-900 transition">
                                    <div class="mt-0.5 h-2 w-2 rounded-full
                                        @class([
                                            'bg-emerald-400' => $task['status'] === 'done',
                                            'bg-amber-400'   => $task['status'] === 'pending',
                                            'bg-rose-400'    => $task['overdue'] ?? false,
                                        ])">
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-slate-100">
                                            {{ $task['title'] ?? 'Tâche' }}
                                        </p>
                                        <p class="text-slate-500">
                                            {{ $task['client_name'] ?? 'Sans client' }}
                                        </p>
                                        <p class="mt-0.5 text-[10px] text-slate-500">
                                            Échéance : {{ $task['due_at'] ?? 'Non définie' }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <p class="text-[11px] text-slate-500">
                                    Aucune action à venir pour l’instant.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-app-layout>
