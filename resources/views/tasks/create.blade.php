<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-50 mb-1">
            Nouvelle tâche
        </h1>
        <p class="text-sm text-slate-400 mb-6">
            Créez une action à réaliser (relance, appel, rendez-vous…).
        </p>

        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl p-5">
            <form method="POST" action="{{ route('tasks.store') }}">
                @include('tasks.form', ['task' => $task])
            </form>
        </div>
    </div>
</x-app-layout>
