<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-50 mb-1">
            Modifier le deal
        </h1>
        <p class="text-sm text-slate-400 mb-6">
            Mettez à jour les informations de cette opportunité.
        </p>

        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 shadow-xl p-5">
            <form method="POST" action="{{ route('deals.update', $deal) }}">
                @method('PUT')
                @include('deals.form')
            </form>
        </div>
    </div>
</x-app-layout>
