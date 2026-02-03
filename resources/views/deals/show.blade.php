<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">

        {{-- En-tête --}}
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                    {{ $deal->title }}
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    {{ $deal->client?->name ?? 'Client inconnu' }}
                    @if($deal->client?->company)
                        • {{ $deal->client->company }}
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('deals.edit', $deal) }}"
                   class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-100 hover:border-cyan-400 hover:text-cyan-200 transition">
                    Modifier
                </a>

                <form method="POST" action="{{ route('deals.destroy', $deal) }}"
                      onsubmit="return confirm('Supprimer ce deal ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center rounded-lg border border-red-500/70 bg-red-900/40 px-3 py-1.5 text-xs font-medium text-red-100 hover:bg-red-800/70 transition">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        {{-- Résumé --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow">
                <h2 class="text-sm font-semibold text-slate-100 mb-3">Détails du deal</h2>
                <dl class="text-sm space-y-2 text-slate-300">
                    <div>
                        <dt class="text-xs text-slate-500">Client</dt>
                        <dd>
                            @if($deal->client)
                                <a href="{{ route('clients.show', $deal->client) }}" class="text-cyan-300 hover:text-cyan-200">
                                    {{ $deal->client->name }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-slate-500">Montant</dt>
                        <dd>
                            @if ($deal->amount)
                                {{ number_format($deal->amount, 0, ',', ' ') }} €
                            @else
                                —
                            @endif
                        </dd>
                    </div>

                                {{-- Étape + changement direct --}}
                                <div>
                                <dt class="text-xs text-slate-500">Étape</dt>
                                <dd class="mt-1 text-xs">

                                    @php
                                        $stageClasses = [
                                            'lead'        => 'bg-fuchsia-500/15 text-fuchsia-200 border-fuchsia-500/40',
                                            'qualified'   => 'bg-cyan-500/15 text-cyan-200 border-cyan-500/40',
                                            'proposal'    => 'bg-indigo-500/15 text-indigo-200 border-indigo-500/40',
                                            'negotiation' => 'bg-amber-500/15 text-amber-200 border-amber-500/40',
                                            'won'         => 'bg-emerald-500/15 text-emerald-200 border-emerald-500/40',
                                            'lost'        => 'bg-rose-500/15 text-rose-200 border-rose-500/40',
                                        ];
                                        $stageClass = $stageClasses[$deal->stage] ?? 'bg-slate-600/20 text-slate-200 border-slate-500/40';
                                    @endphp

                                    <div class="relative inline-block">

                                        {{-- Bulle visible --}}
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium border {{ $stageClass }}">
                                            ● {{ $stages[$deal->stage] ?? ucfirst($deal->stage) }}
                                        </span>

                                        {{-- Formulaire invisible par-dessus la bulle --}}
                                        <form method="POST"
                                            action="{{ route('deals.update', $deal) }}"
                                            class="absolute inset-0">
                                            @csrf
                                            @method('PUT')

                                            {{-- Champs nécessaires pour ne modifier que l’étape --}}
                                            <input type="hidden" name="client_id" value="{{ $deal->client_id }}">
                                            <input type="hidden" name="title" value="{{ $deal->title }}">
                                            <input type="hidden" name="amount" value="{{ $deal->amount }}">
                                            <input type="hidden" name="status" value="{{ $deal->status }}">
                                            <input type="hidden" name="notes" value="{{ $deal->notes }}">
                                            @if($deal->closed_at)
                                                <input type="hidden" name="closed_at" value="{{ $deal->closed_at->format('Y-m-d\TH:i') }}">
                                            @endif

                                            {{-- Select full-size, invisible, qui autosoumet --}}
                                            <select
                                                name="stage"
                                                class="w-full h-full opacity-0 cursor-pointer"
                                                onchange="this.form.submit()">
                                                @foreach($stages as $key => $label)
                                                    <option value="{{ $key }}" @selected($deal->stage === $key)>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </dd>
                            </div>


                                    <div>
                                        <dt class="text-xs text-slate-500">Statut</dt>
                                        <dd class="mt-1">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px]
                                                {{ $deal->status === 'open'
                                                    ? 'bg-emerald-500/15 text-emerald-200 border border-emerald-500/40'
                                                    : 'bg-slate-600/20 text-slate-200 border border-slate-500/40' }}">
                                                {{ $deal->status === 'open' ? 'Ouvert' : 'Fermé' }}
                                            </span>
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow">
                                <h2 class="text-sm font-semibold text-slate-100 mb-3">Chronologie</h2>
                                <dl class="text-sm space-y-2 text-slate-300">
                                    <div>
                                        <dt class="text-xs text-slate-500">Créé le</dt>
                                        <dd>{{ optional($deal->created_at)->format('d/m/Y H:i') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-slate-500">Dernière mise à jour</dt>
                                        <dd>{{ optional($deal->updated_at)->diffForHumans() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-slate-500">Fermé le</dt>
                                        <dd>{{ $deal->closed_at ? $deal->closed_at->format('d/m/Y H:i') : '—' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

        {{-- Notes internes --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow">
            <h2 class="text-sm font-semibold text-slate-100 mb-3">Notes internes</h2>
            @if ($deal->notes)
                <p class="text-sm text-slate-200 whitespace-pre-line">
                    {{ $deal->notes }}
                </p>
            @else
                <p class="text-sm text-slate-500">
                    Aucune note pour le moment.
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
