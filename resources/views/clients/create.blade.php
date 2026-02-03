<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-50 mb-1">
            Nouveau client
        </h1>
        <p class="text-sm text-slate-400 mb-6">
            Ajoutez un nouveau client dans votre CRM.
        </p>

        {{-- Carte sombre --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-950/90 shadow-xl p-6">
            <form method="POST" action="{{ route('clients.store') }}">
                @csrf

                @include('clients.form', ['client' => $client ?? null])

                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('clients.index') }}"
                       class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-200 hover:border-slate-400 hover:text-slate-100 transition">
                        Annuler
                    </a>

                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-gradient-to-r from-fuchsia-500 via-indigo-500 to-cyan-500 px-6 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-fuchsia-500/40 hover:brightness-110 transition">
                        Créer le client
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
