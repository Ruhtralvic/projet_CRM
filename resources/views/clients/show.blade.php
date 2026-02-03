<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100" x-data="{ tab: 'overview' }">

        {{-- En-tête client --}}
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                    {{ $client->name }}
                </h1>
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
                    @if($client->company)
                        <span class="inline-flex items-center rounded-full bg-slate-900/80 px-2.5 py-1 border border-slate-700/80">
                            Entreprise : <span class="ml-1 text-slate-100">{{ $client->company }}</span>
                        </span>
                    @endif
                    @if($client->sector)
                        <span class="inline-flex items-center rounded-full bg-slate-900/80 px-2.5 py-1 border border-slate-700/80">
                            Secteur : <span class="ml-1 text-slate-100">{{ $client->sector }}</span>
                        </span>
                    @endif
                    @if($client->origin)
                        <span class="inline-flex items-center rounded-full bg-slate-900/80 px-2.5 py-1 border border-slate-700/80">
                            Origine : <span class="ml-1 text-slate-100">{{ $client->origin }}</span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('clients.edit', $client) }}"
                   class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-100 hover:border-cyan-400 hover:text-cyan-200 transition">
                    Modifier
                </a>

                @if (Route::has('deals.create'))
                    <a href="{{ route('deals.create', ['client_id' => $client->id]) }}"
                       class="inline-flex items-center rounded-lg border border-fuchsia-500/80 bg-fuchsia-600/20 px-3 py-1.5 text-xs font-medium text-fuchsia-200 hover:bg-fuchsia-500/30 transition">
                        + Créer un deal
                    </a>
                @endif

                @if (Route::has('tasks.create'))
                    <a href="{{ route('tasks.create', ['client_id' => $client->id]) }}"
                       class="inline-flex items-center rounded-lg border border-emerald-500/80 bg-emerald-600/20 px-3 py-1.5 text-xs font-medium text-emerald-200 hover:bg-emerald-500/30 transition">
                        + Créer une tâche
                    </a>
                @endif
            </div>
        </div>

        {{-- Onglets --}}
        <div class="mb-4 border-b border-slate-800">
            <nav class="-mb-px flex space-x-6 text-sm">
                <button
                    type="button"
                    @click="tab = 'overview'"
                    :class="tab === 'overview'
                        ? 'border-cyan-400 text-cyan-300'
                        : 'border-transparent text-slate-400 hover:text-slate-200 hover:border-slate-600'"
                    class="whitespace-nowrap border-b-2 px-1 pb-2"
                >
                    Vue d’ensemble
                </button>

                <button
                    type="button"
                    @click="tab = 'activity'"
                    :class="tab === 'activity'
                        ? 'border-fuchsia-400 text-fuchsia-300'
                        : 'border-transparent text-slate-400 hover:text-slate-200 hover:border-slate-600'"
                    class="whitespace-nowrap border-b-2 px-1 pb-2"
                >
                    Activité & notes
                </button>
            </nav>
        </div>

        {{-- TAB : Vue d’ensemble --}}
        <div x-show="tab === 'overview'" x-cloak class="space-y-6">
            {{-- Infos principales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow">
                    <h2 class="text-sm font-semibold text-slate-100 mb-3">Informations de contact</h2>
                    <dl class="text-sm space-y-2 text-slate-300">
                        <div>
                            <dt class="text-xs text-slate-500">Email</dt>
                            <dd>{{ $client->email ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Téléphone</dt>
                            <dd>{{ $client->phone ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Budget estimé</dt>
                            <dd>
                                @if ($client->estimated_budget)
                                    {{ number_format($client->estimated_budget, 0, ',', ' ') }} €
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Notes internes</dt>
                            <dd class="text-slate-300 whitespace-pre-line">
                                {{ $client->internal_notes ?: '—' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Stats simples placeholder --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow">
                    <h2 class="text-sm font-semibold text-slate-100 mb-3">Résumé</h2>
                    <ul class="text-sm space-y-2 text-slate-300">
                        <li>
                            <span class="text-slate-500 text-xs">Nombre de deals</span><br>
                            {{ $client->deals->count() }}
                        </li>
                        <li>
                            <span class="text-slate-500 text-xs">Tâches associées</span><br>
                            {{ $client->tasks->count() }}
                        </li>
                        <li>
                            <span class="text-slate-500 text-xs">Dernière mise à jour</span><br>
                            {{ optional($client->updated_at)->diffForHumans() }}
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Deals associés --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow">
                <div class="px-5 py-3 border-b border-slate-800 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-100">Deals associés</h2>
                    @if (Route::has('deals.create'))
                        <a href="{{ route('deals.create', ['client_id' => $client->id]) }}"
                           class="text-xs text-cyan-300 hover:text-cyan-200">
                            + Nouveau deal
                        </a>
                    @endif
                </div>
                <div class="p-5 text-sm">
                    @if ($client->deals->isEmpty())
                        <p class="text-slate-500 text-sm">
                            Aucun deal pour ce client pour le moment.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-slate-800">
                                <thead class="bg-slate-900/80">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-400">Titre</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-400">Montant</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-400">Étape</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-400">Statut</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-400">Création</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800 bg-slate-950/60">
                                    @foreach ($client->deals as $deal)
                                        <tr class="hover:bg-slate-900/70">
                                            <td class="px-3 py-2 text-cyan-300">
                                                @if (Route::has('deals.show'))
                                                    <a href="{{ route('deals.show', $deal) }}" class="hover:text-cyan-200">
                                                        {{ $deal->title }}
                                                    </a>
                                                @else
                                                    {{ $deal->title }}
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 text-slate-200">
                                                @if ($deal->amount)
                                                    {{ number_format($deal->amount, 0, ',', ' ') }} €
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 text-xs text-slate-300">
                                                {{ $deal->stage }}
                                            </td>
                                            <td class="px-3 py-2 text-xs">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px]
                                                    {{ $deal->status === 'open'
                                                        ? 'bg-emerald-500/15 text-emerald-200 border border-emerald-500/40'
                                                        : 'bg-slate-600/20 text-slate-200 border border-slate-500/40' }}">
                                                    {{ $deal->status === 'open' ? 'Ouvert' : 'Fermé' }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2 text-xs text-slate-400">
                                                {{ optional($deal->created_at)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tâches associées --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow">
                <div class="px-5 py-3 border-b border-slate-800 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-100">Tâches associées</h2>
                    @if (Route::has('tasks.create'))
                        <a href="{{ route('tasks.create', ['client_id' => $client->id]) }}"
                           class="text-xs text-emerald-300 hover:text-emerald-200">
                            + Nouvelle tâche
                        </a>
                    @endif
                </div>
                <div class="p-5 text-sm">
                    @if ($client->tasks->isEmpty())
                        <p class="text-slate-500 text-sm">
                            Aucune tâche associée à ce client.
                        </p>
                    @else
                        <ul class="space-y-2 text-sm">
                            @foreach ($client->tasks as $task)
                                <li class="flex items-center justify-between rounded-lg border border-slate-800 bg-slate-900/60 px-3 py-2">
                                    <div>
                                        <p class="text-slate-100 text-sm">
                                            {{ $task->title }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Échéance :
                                            {{ $task->due_at ? $task->due_at->format('d/m/Y H:i') : '—' }}
                                        </p>
                                    </div>
                                    <div class="text-xs">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 border text-[10px]
                                            {{ $task->status === 'done'
                                                ? 'bg-emerald-500/15 text-emerald-200 border-emerald-500/40'
                                                : 'bg-amber-500/15 text-amber-200 border-amber-500/40' }}">
                                            {{ $task->status === 'done' ? 'Terminée' : 'En cours' }}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- TAB : Activité & notes --}}
        <div x-show="tab === 'activity'" x-cloak class="space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow">
                <div class="px-5 py-3 border-b border-slate-800 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-100">Timeline d’activité & notes</h2>
                </div>

                <div class="p-5 text-sm space-y-4">
                    {{-- Formulaire ajout note --}}
                    <form method="POST" action="{{ route('clients.notes.store', $client) }}" class="space-y-2">
                        @csrf
                        <label for="note-content" class="text-xs text-slate-300">
                            Ajouter une note rapide
                        </label>
                        <textarea
                            id="note-content"
                            name="content"
                            rows="3"
                            class="w-full rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
                            placeholder="Appel téléphonique, réunion, remarques importantes..."
                        >{{ old('content') }}</textarea>
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-gradient-to-r from-fuchsia-500 to-cyan-500 px-4 py-1.5 text-xs font-semibold text-slate-950 shadow hover:brightness-110 transition">
                                Enregistrer la note
                            </button>
                        </div>
                    </form>

                    @if (session('status'))
                        <p class="text-xs text-emerald-300">
                            {{ session('status') }}
                        </p>
                    @endif

                    {{-- Liste des notes --}}
                    @if ($client->notes->isEmpty())
                        <p class="text-slate-500 text-sm mt-2">
                            Aucune note pour l’instant. Ajoutez vos premières interactions avec ce client.
                        </p>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($client->notes as $note)
                                <li class="border border-slate-800 rounded-lg bg-slate-900/70 px-3 py-2.5">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[11px] uppercase tracking-wide text-slate-500">
                                            {{ $note->type ?? 'Note' }}
                                        </span>
                                        <span class="text-[11px] text-slate-500">
                                            {{ optional($note->created_at)->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-100 whitespace-pre-line">
                                        {{ $note->content }}
                                    </p>
                                    @if($note->author)
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Par {{ $note->author->name }}
                                        </p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
