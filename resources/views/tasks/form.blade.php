@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    {{-- Titre de la tâche -> title --}}
    <div class="flex flex-col gap-1 md:col-span-2">
        <label class="text-xs font-medium text-slate-300">Titre de la tâche *</label>
        <input
            type="text"
            name="title"
            value="{{ old('title', $task->title ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500"
            placeholder="Ex : Relancer pour devis, Appel découverte, Envoyer la proposition"
            required
        >
        @error('title')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Client concerné -> client_id --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Client concerné (optionnel)</label>
        <select
            name="client_id"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500">
            <option value="">Aucun client lié</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}"
                    @selected(old('client_id', $task->client_id ?? $selectedClientId ?? null) == $client->id)>
                    {{ $client->name }} @if($client->company) – {{ $client->company }} @endif
                </option>
            @endforeach
        </select>
        @error('client_id')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Échéance -> due_at --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Échéance (date / heure)</label>
        <input
            type="datetime-local"
            name="due_at"
            value="{{ old('due_at', isset($task->due_at) ? $task->due_at->format('Y-m-d\TH:i') : '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
        >
        @error('due_at')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Statut -> status (seulement en édition) --}}
    @if(isset($task) && $task->exists)
        <div class="flex flex-col gap-1">
            <label class="text-xs font-medium text-slate-300">Statut</label>
            <select
                name="status"
                class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500">
                <option value="pending" @selected(old('status', $task->status) === 'pending')>En cours</option>
                <option value="done"    @selected(old('status', $task->status) === 'done')>Terminée</option>
            </select>
            @error('status')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>

{{-- Description -> description --}}
<div class="mt-4">
    <label class="text-xs font-medium text-slate-300">Description (détails de la tâche)</label>
    <textarea
        name="description"
        rows="4"
        class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
        placeholder="Contexte, objectifs de l’appel, points à aborder, éléments à préparer..."
    >{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-6 flex justify-between items-center">
    <a href="{{ route('tasks.index') }}"
       class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-200 hover:border-slate-400 hover:text-slate-100 transition">
        Annuler
    </a>

    <button type="submit"
            class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-500 via-cyan-500 to-sky-500 px-5 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:brightness-110 transition">
        Enregistrer
    </button>
</div>
