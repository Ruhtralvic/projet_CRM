<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Nom complet *</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $client->name ?? '') }}"
            required
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
            placeholder="Ex : Jean Dupont"
        >
        @error('name')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Entreprise</label>
        <input
            type="text"
            name="company"
            value="{{ old('company', $client->company ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            placeholder="Ex : ACME SAS"
        >
        @error('company')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $client->email ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            placeholder="vous@exemple.com"
        >
        @error('email')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Téléphone --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Téléphone</label>
        <input
            type="text"
            name="phone"
            value="{{ old('phone', $client->phone ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            placeholder="+33 6 12 34 56 78"
        >
        @error('phone')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Secteur --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Secteur</label>
        <input
            type="text"
            name="sector"
            value="{{ old('sector', $client->sector ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            placeholder="Ex : Immobilier, SaaS…"
        >
        @error('sector')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Origine --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Origine</label>
        <input
            type="text"
            name="origin"
            value="{{ old('origin', $client->origin ?? '') }}"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/70 focus:border-cyan-500"
            placeholder="LinkedIn, site web, bouche-à-oreille…"
        >
        @error('origin')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Budget estimé --}}
    <div class="flex flex-col gap-1">
        <label class="text-xs font-medium text-slate-300">Budget estimé (€)</label>
        <input
            type="number"
            name="estimated_budget"
            value="{{ old('estimated_budget', $client->estimated_budget ?? '') }}"
            min="0"
            step="100"
            class="rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/70 focus:border-emerald-500"
        >
        @error('estimated_budget')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4">
    <label class="text-xs font-medium text-slate-300">Notes internes</label>
    <textarea
        name="internal_notes"
        rows="4"
        class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-500/70 focus:border-fuchsia-500"
        placeholder="Infos importantes, contexte, préférences…"
    >{{ old('internal_notes', $client->internal_notes ?? '') }}</textarea>
    @error('internal_notes')
        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
    @enderror
</div>
