<x-app-layout> 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-slate-100">

        {{-- Palette de couleurs par étape --}}
        @php
            $stageColors = [
                'lead'        => 'text-cyan-400',
                'qualified'   => 'text-indigo-400',
                'proposition' => 'text-blue-400',
                'negotiation' => 'text-orange-400',
                'won'         => 'text-emerald-400',
                'lost'        => 'text-red-400',
            ];
        @endphp

        {{-- En-tête --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-50">
                    Pipeline des deals
                </h1>
            </div>

            <a href="{{ route('deals.create') }}"
               class="inline-flex items-center rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-950 shadow-lg shadow-fuchsia-500/30 hover:brightness-110 transition">
                + Nouveau deal
            </a>
        </div>

        {{-- Pipeline Kanban --}}
        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4 md:gap-3 xl:gap-4">
            @foreach ($stages as $key => $label)
                <div class="flex flex-col rounded-2xl border border-slate-800 bg-slate-950/80 shadow-lg min-h-[220px]">

                    {{-- Titre avec couleur dynamique --}}
                    <div class="px-3 py-2.5 border-b border-slate-800 flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-wide {{ $stageColors[$key] ?? 'text-slate-200' }}">
                            {{ $label }}
                        </h2>

                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-900/90 border border-slate-700 text-slate-400">
                            {{ ($grouped[$key] ?? collect())->count() }}
                        </span>
                    </div>

                    <div class="flex-1 overflow-y-auto p-2 space-y-2">
                        @forelse ($grouped[$key] ?? [] as $deal)
                            <a href="{{ route('deals.show', $deal) }}"
                               class="block rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2 text-xs text-slate-200 hover:border-cyan-400 hover:bg-slate-900 transition">

                                <div class="flex items-center justify-between mb-1">
                                    <p class="font-semibold text-[13px] text-cyan-200 truncate" title="{{ $deal->title }}">
                                        {{ $deal->title }}
                                    </p>

                                    @if ($deal->amount)
                                        <span class="text-[11px] text-emerald-300 ml-2">
                                            {{ number_format($deal->amount, 0, ',', ' ') }} €
                                        </span>
                                    @endif
                                </div>

                                <p class="text-[11px] text-slate-400 truncate">
                                    {{ $deal->client?->name ?? 'Client inconnu' }}
                                </p>

                                <p class="mt-1 text-[10px] text-slate-500">
                                    MAJ : {{ optional($deal->updated_at)->diffForHumans() }}
                                </p>

                            </a>
                        @empty
                            <p class="text-[11px] text-slate-500 italic">
                                Aucun deal.
                            </p>
                        @endforelse
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
