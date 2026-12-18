<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Vaca (Arete / Nombre)</th>
                    <th class="px-6 py-4">Último Servicio</th>
                    <th class="px-6 py-4">Método / Toro</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4">Parto Estimado</th>
                    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                        <th class="px-6 py-4 text-right">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($reproducciones as $item)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5">
                            <p class="font-mono font-semibold text-slate-900 dark:text-white">{{ $item->animal->arete }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item->animal->nombre ?: 'Sin nombre' }}</p>
                        </td>
                        <td class="px-6 py-3.5 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $item->fecha_servicio->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-medium text-slate-800 dark:text-slate-200">{{ $item->metodo }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item->toro_semen ?: 'No especificado' }}</p>
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($item->estado === 'gestante')
                                <span class="inline-flex items-center rounded-full bg-violet-500/15 px-2.5 py-0.5 text-xs font-semibold text-violet-700 dark:text-violet-400 ring-1 ring-inset ring-violet-500/30">
                                    Gestante Confirmada
                                </span>
                            @elseif ($item->estado === 'observacion')
                                <span class="inline-flex items-center rounded-full bg-amber-500/15 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-500/30">
                                    En Observación
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-500/15 px-2.5 py-0.5 text-xs font-semibold text-slate-700 dark:text-slate-300 ring-1 ring-inset ring-slate-500/30">
                                    Vacía / Falló
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($item->estado === 'gestante' && $item->fecha_parto_estimada)
                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-600 dark:text-emerald-400">
                                    <span class="material-symbols-outlined text-[16px]">event_available</span>
                                    {{ $item->fecha_parto_estimada->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">N/A</span>
                            @endif
                        </td>

                        @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-reproduccion', {
                                            modo: 'editar',
                                            registro: {
                                                id: {{ $item->id }},
                                                animal_id: '{{ $item->animal_id }}',
                                                fecha_servicio: '{{ $item->fecha_servicio->format('Y-m-d') }}',
                                                metodo: @js($item->metodo),
                                                toro_semen: @js($item->toro_semen ?? ''),
                                                estado: '{{ $item->estado }}',
                                                fecha_parto_estimada: '{{ $item->fecha_parto_estimada?->format('Y-m-d') ?? '' }}'
                                            }
                                        })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                                        title="Editar registro"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-eliminar-reproduccion', { id: {{ $item->id }}, arete: @js($item->animal->arete) })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                        title="Eliminar registro"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">event</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No hay registros reproductivos con estos criterios.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reproducciones->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $reproducciones->links() }}
        </div>
    @endif
</div>
