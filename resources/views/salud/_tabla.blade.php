<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Fecha</th>
                    <th class="px-6 py-4">Categoría</th>
                    <th class="px-6 py-4">Vaca / Lote</th>
                    <th class="px-6 py-4">Diagnóstico / Procedimiento</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4">Veterinario</th>
                    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                        <th class="px-6 py-4 text-right">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($registros as $item)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $item->fecha->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($item->categoria === 'enfermedad')
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">
                                    <span class="material-symbols-outlined text-[16px]">coronavirus</span>
                                    Enfermedad
                                </span>
                            @elseif ($item->categoria === 'vacuna')
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-600 dark:text-sky-400">
                                    <span class="material-symbols-outlined text-[16px]">vaccines</span>
                                    Vacuna
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                                    <span class="material-symbols-outlined text-[16px]">health_and_safety</span>
                                    Revisión
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            @if ($item->animal)
                                <p class="font-mono font-semibold text-slate-900 dark:text-white">{{ $item->animal->arete }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item->animal->nombre ?: 'Sin nombre' }}</p>
                            @else
                                <p class="font-semibold text-slate-900 dark:text-white">Lote</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item->lote_nombre ?: 'General' }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-medium text-slate-800 dark:text-slate-200">{{ $item->diagnostico_tratamiento }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Costo: ${{ number_format($item->costo, 2) }}</p>
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($item->estado === 'activo')
                                <span class="inline-flex items-center rounded-full bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-500/30">
                                    En Tratamiento
                                </span>
                            @elseif ($item->estado === 'programado')
                                <span class="inline-flex items-center rounded-full bg-amber-500/15 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-500/30">
                                    Programado
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                    Completado
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-slate-600 dark:text-slate-300">
                            {{ $item->veterinario ?: '—' }}
                        </td>

                        @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-salud', {
                                            modo: 'editar',
                                            registro: {
                                                id: {{ $item->id }},
                                                animal_id: @js($item->animal_id ? (string) $item->animal_id : ''),
                                                lote_nombre: @js($item->lote_nombre ?? ''),
                                                fecha: '{{ $item->fecha->format('Y-m-d') }}',
                                                categoria: '{{ $item->categoria }}',
                                                diagnostico_tratamiento: @js($item->diagnostico_tratamiento),
                                                estado: '{{ $item->estado }}',
                                                veterinario: @js($item->veterinario ?? ''),
                                                costo: '{{ $item->costo }}'
                                            }
                                        })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                                        title="Editar registro"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-eliminar-salud', { id: {{ $item->id }}, titulo: @js($item->diagnostico_tratamiento) })"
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
                        <td colspan="7" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">medical_services</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No hay registros médicos con estos criterios.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($registros->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $registros->links() }}
        </div>
    @endif
</div>
