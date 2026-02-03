<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">

        {{-- Titre + barre d’actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                    Clients
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('clients.index') }}" class="hidden sm:flex items-center gap-2">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Rechercher (nom, entreprise, email...)"
                        class="w-64 rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
                    >
                    <button
                        type="submit"
                        class="rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-100 hover:border-cyan-400 hover:text-cyan-200 transition"
                    >
                        Rechercher
                    </button>
                </form>

                {{-- Version mobile du champ de recherche --}}
                <form method="GET" action="{{ route('clients.index') }}" class="sm:hidden w-full">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Rechercher un client..."
                        class="w-full rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500 mb-2"
                    >
                </form>

                <a href="{{ route('clients.create') }}"
                   class="inline-flex items-center rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-950 shadow-lg shadow-fuchsia-500/30 hover:brightness-110 transition">
                    + Nouveau client
                </a>
            </div>
        </div>

        {{-- Tableau des clients --}}
        <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl">
            <table class="min-w-full divide-y divide-slate-800 text-sm">
                <thead class="bg-slate-900/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Entreprise</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Téléphone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Budget estimé</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Dernière mise à jour</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 bg-slate-950/60">
                    @forelse ($clients as $client)
                        <tr class="hover:bg-slate-900/80 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('clients.show', $client) }}" class="text-sm font-medium text-cyan-300 hover:text-cyan-200">
                                    {{ $client->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                {{ $client->company ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                {{ $client->email ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                {{ $client->phone ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                @if ($client->estimated_budget)
                                    {{ number_format($client->estimated_budget, 0, ',', ' ') }} €
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">
                                {{ optional($client->updated_at)->diffForHumans() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-slate-500">
                                Aucun client pour le moment. Créez votre premier client pour démarrer votre CRM.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $clients->links() }}
        </div>
    </div>
</x-app-layout>
