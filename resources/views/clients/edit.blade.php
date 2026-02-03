<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-50 mb-1">
            Modifier le client
        </h1>
        <p class="text-sm text-slate-400 mb-6">
            Mettez à jour les informations de ce client.
        </p>

        <div class="rounded-2xl border border-slate-800 bg-slate-950/90 shadow-xl p-6">
            <form
                method="POST"
                action="{{ route('clients.update', $client) }}"
                onsubmit="return confirm('Confirmer la modification de ce client ?');"
            >
                @csrf
                @method('PUT')

                @include('clients.form')

                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('clients.show', $client) }}"
                       class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-200 hover:border-slate-400 hover:text-slate-100 transition">
                        Annuler
                    </a>

                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-500 via-cyan-500 to-sky-500 px-6 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:brightness-110 transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
