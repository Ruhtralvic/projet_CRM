<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">

        {{-- En-tête --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                    Tâches
                </h1>
            </div>

            <a href="{{ route('tasks.create') }}"
               class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-500 to-cyan-500 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-950 shadow-lg shadow-emerald-500/30 hover:brightness-110 transition">
                + Nouvelle tâche
            </a>
        </div>

        {{-- Filtres --}}
        <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-sm">
            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-3">
                {{-- Statut --}}
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400 uppercase tracking-wide">Statut</span>
                    <select
                        name="status"
                        class="rounded-lg border border-slate-700 bg-slate-900/80 px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500">
                        <option value="open" {{ $status === 'open' ? 'selected' : '' }}>Ouvertes</option>
                        <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Terminées</option>
                        <option value="all"  {{ $status === 'all'  ? 'selected' : '' }}>Toutes</option>
                    </select>
                </div>

                {{-- Période --}}
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400 uppercase tracking-wide">Période</span>
                    <select
                        name="scope"
                        class="rounded-lg border border-slate-700 bg-slate-900/80 px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500">
                        <option value="today" {{ $scope === 'today' ? 'selected' : '' }}>Aujourd’hui</option>
                        <option value="week"  {{ $scope === 'week'  ? 'selected' : '' }}>Cette semaine</option>
                        <option value="late"  {{ $scope === 'late'  ? 'selected' : '' }}>En retard</option>
                        <option value="all"   {{ $scope === 'all'   ? 'selected' : '' }}>Toutes</option>
                    </select>
                </div>

                <button type="submit"
                        class="rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-100 hover:border-cyan-400 hover:text-cyan-200 transition">
                    Filtrer
                </button>
            </form>

            @if (session('status'))
                <p class="text-xs text-emerald-300">
                    {{ session('status') }}
                </p>
            @endif
        </div>

        {{-- Liste des tâches --}}
        <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
            <table class="min-w-full divide-y divide-slate-800 text-sm">
                <thead class="bg-slate-900/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Titre</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Échéance</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 bg-slate-950/60">
                    @forelse ($tasks as $task)
                        <tr class="hover:bg-slate-900/80 transition">
                            {{-- Titre cliquable -> détail de la tâche --}}
                            <td class="px-4 py-3 text-slate-100">
                                <a href="{{ route('tasks.show', $task) }}"
                                   class="block hover:text-cyan-300 transition">
                                    {{ $task->title }}
                                    @if ($task->description)
                                        <div class="mt-0.5 text-xs text-slate-500 line-clamp-1">
                                            {{ \Illuminate\Support\Str::limit($task->description, 80) }}
                                        </div>
                                    @endif
                                </a>
                            </td>

                            {{-- Client (inchangé) --}}
                            <td class="px-4 py-3 text-slate-300 text-sm">
                                @if($task->client)
                                    <a href="{{ route('clients.show', $task->client) }}" class="text-cyan-300 hover:text-cyan-200">
                                        {{ $task->client->name }}
                                    </a>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>

                            {{-- Échéance (inchangé) --}}
                            <td class="px-4 py-3 text-sm text-slate-200">
                                @if ($task->due_at)
                                    {{ $task->due_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>

                            {{-- Statut (inchangé) --}}
                            <td class="px-4 py-3 text-xs">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 border text-[10px]
                                    {{ $task->status === 'done'
                                        ? 'bg-emerald-500/15 text-emerald-200 border-emerald-500/40'
                                        : 'bg-amber-500/15 text-amber-200 border-amber-500/40' }}">
                                    {{ $task->status === 'done' ? 'Terminée' : 'En cours' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">
                                Aucune tâche ne correspond aux filtres actuels.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>

    </div>
</x-app-layout>
