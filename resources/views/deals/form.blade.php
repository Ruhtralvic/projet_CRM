@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    {{-- Client -> client_id --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Client *</label>
        <select
            name="client_id"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            required
        >
            <option value="">Sélectionner un client</option>
            @foreach($clients as $clientOption)
                <option value="{{ $clientOption->id }}"
                    @selected(old('client_id', $deal->client_id ?? $selectedClientId ?? null) == $clientOption->id)>
                    {{ $clientOption->name }} @if($clientOption->company) – {{ $clientOption->company }} @endif
                </option>
            @endforeach
        </select>
        @error('client_id')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Titre -> title --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Titre du deal *</label>
        <input
            type="text"
            name="title"
            value="{{ old('title', $deal->title ?? '') }}"
            required
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
            placeholder="Ex : Site vitrine pour ACME"
        >
        @error('title')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Montant -> amount --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Montant estimé (€)</label>
        <input
            type="number"
            name="amount"
            value="{{ old('amount', $deal->amount ?? '') }}"
            min="0"
            step="100"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500"
        >
        @error('amount')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Étape -> stage --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Étape du pipeline *</label>
        <select
            name="stage"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            required
        >
            @foreach($stages as $key => $label)
                <option value="{{ $key }}" @selected(old('stage', $deal->stage ?? 'lead') === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('stage')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Statut -> status (édition uniquement) --}}
    @if(isset($deal) && $deal->exists)
        <div class="flex flex-col gap-1">
            <label class="text-xs font-medium text-slate-300">Statut</label>
            <select
                name="status"
                class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500"
            >
                <option value="open"   @selected(old('status', $deal->status) === 'open')>Ouvert</option>
                <option value="closed" @selected(old('status', $deal->status) === 'closed')>Fermé</option>
            </select>
            @error('status')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>

{{-- Notes -> notes --}}
<div class="mt-4">
    <label class="text-xs font-medium text-slate-300">Notes internes</label>
    <textarea
        name="notes"
        rows="4"
        class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
        placeholder="Contexte, besoins du client, arguments, objections..."
    >{{ old('notes', $deal->notes ?? '') }}</textarea>
    @error('notes')
        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- Boutons Annuler / Enregistrer --}}
<div class="mt-6 flex justify-between items-center">
    <a href="{{ route('deals.index') }}"
       class="inline-flex items-center rounded-lg border border-slate-600 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-200 hover:border-slate-400 hover:text-slate-100 transition">
        Annuler
    </a>

    <button type="submit"
            class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-500 via-cyan-500 to-sky-500 px-5 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:brightness-110 transition">
        Enregistrer
    </button>
</div>
