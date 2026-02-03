<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">

        {{-- En-tête --}}
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50 mb-1">
                    {{ $task->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
                    {{-- Statut (badge style tableau) --}}
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium border
                        {{ $task->status === 'done'
                            ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40'
                            : 'bg-amber-500/15 text-amber-300 border-amber-500/40' }}">
                        ● {{ $task->status === 'done' ? 'Terminée' : 'En cours' }}
                    </span>


                    {{-- Échéance --}}
                    @if($task->due_at)
                        @php
                            $isOverdue = $task->status === 'pending' && $task->due_at->isPast();
                        @endphp
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 border
                            {{ $isOverdue
                                ? 'bg-rose-500/10 border-rose-500/60 text-rose-200'
                                : 'bg-slate-900/80 border-slate-700 text-slate-300' }}">
                            Échéance :
                            <span class="ml-1 text-slate-50">
                                {{ $task->due_at->format('d/m/Y H:i') }}
                            </span>
                            @if($isOverdue)
                                <span class="ml-2 text-[10px] uppercase tracking-wide">
                                    En retard
                                </span>
                            @endif
                        </span>
                    @endif

                    {{-- Client --}}
                    @if($task->client)
                        <span class="inline-flex items-center rounded-full bg-slate-900/80 border border-slate-700 px-2 py-0.5">
                            Client :
                            <span class="ml-1 text-slate-200">
                                {{ $task->client->name }}
                                @if($task->client->company)
                                    · {{ $task->client->company }}
                                @endif
                            </span>
                        </span>
                    @endif
                </div>
            </div>

            {{-- Actions rapides (hors carte) --}}
            <div class="flex flex-col items-end gap-2">
                <a href="{{ route('tasks.edit', $task) }}"
                   class="inline-flex items-center rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-100 hover:border-slate-500 hover:text-slate-50 transition">
                    Modifier
                </a>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Supprimer définitivement cette tâche ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center rounded-lg border border-rose-700/70 bg-rose-950/40 px-3 py-1.5 text-xs font-medium text-rose-200 hover:border-rose-400 hover:text-rose-100 transition">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        {{-- Bloc contenu --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl overflow-hidden">
            {{-- Bandeau coloré en haut --}}
            <div class="h-1.5 bg-gradient-to-r from-emerald-500 via-cyan-500 to-sky-500"></div>

            <div class="p-5 space-y-6">
                {{-- Infos principales --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-xl bg-slate-900/60 border border-slate-800 px-3 py-3">
                        <p class="text-[11px] font-medium text-slate-400 mb-1">
                            Créée le
                        </p>
                        <p class="text-slate-100">
                            {{ $task->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            {{ $task->created_at->diffForHumans() }}
                        </p>
                    </div>

                    @if($task->due_at)
                        <div class="rounded-xl bg-slate-900/60 border border-slate-800 px-3 py-3">
                            <p class="text-[11px] font-medium text-slate-400 mb-1">
                                Échéance
                            </p>
                            <p class="text-slate-100">
                                {{ $task->due_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $task->due_at->diffForHumans() }}
                            </p>
                        </div>
                    @endif

                    <div class="rounded-xl bg-slate-900/60 border border-slate-800 px-3 py-3">
                        <p class="text-[11px] font-medium text-slate-400 mb-1">
                            Statut
                        </p>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium border
                            {{ $task->status === 'done'
                                ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40'
                                : 'bg-amber-500/15 text-amber-300 border-amber-500/40' }}">
                            ● {{ $task->status === 'done' ? 'Tâche terminée' : 'Tâche en cours' }}
                        </span>
                        @if($task->completed_at)
                            <p class="text-[11px] text-slate-500">
                                Terminée le {{ $task->completed_at->format('d/m/Y H:i') }}
                            </p>
                        @else
                            <p class="text-[11px] text-slate-500">
                                Non encore terminée.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="rounded-xl bg-slate-900/60 border border-slate-800 px-4 py-4">
                    <p class="text-xs font-medium text-slate-400 mb-1">
                        Description
                    </p>
                    @if($task->description)
                        <p class="text-sm text-slate-100 leading-relaxed whitespace-pre-line">
                            {{ $task->description }}
                        </p>
                    @else
                        <p class="text-xs text-slate-500">
                            Aucune description renseignée pour cette tâche.
                        </p>
                    @endif
                </div>

                {{-- Footer : action principale dans la carte --}}
                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-[11px] text-slate-500">
                        @if($task->status === 'pending')
                            Pensez à marquer cette tâche comme terminée une fois l’action réalisée.
                        @else
                            Cette tâche est marquée comme terminée. Vous pouvez la remettre en cours si besoin.
                        @endif
                    </div>

                    {{-- Marquer comme terminée / remettre en cours (déplacé ici) --}}
                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="flex justify-end">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <input type="hidden" name="client_id" value="{{ $task->client_id }}">
                        <input type="hidden" name="due_at" value="{{ $task->due_at ? $task->due_at->format('Y-m-d\TH:i') : '' }}">
                        <input type="hidden" name="description" value="{{ $task->description }}">
                        <input type="hidden" name="status" value="{{ $task->status === 'done' ? 'pending' : 'done' }}">

                        <button type="submit"
                                class="inline-flex items-center rounded-lg bg-gradient-to-r
                                       {{ $task->status === 'done'
                                            ? 'from-amber-500 via-orange-500 to-rose-500'
                                            : 'from-emerald-500 via-cyan-500 to-sky-500' }}
                                       px-4 py-2 text-xs font-semibold text-slate-950 shadow-lg hover:brightness-110 transition">
                            {{ $task->status === 'done' ? 'Remettre en cours' : 'Marquer comme terminée' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Lien retour --}}
        <div class="mt-6">
            <a href="{{ route('tasks.index') }}"
               class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition">
                ← Retour à la liste des tâches
            </a>
        </div>

    </div>
</x-app-layout>
