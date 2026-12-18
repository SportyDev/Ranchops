<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Fecha y Hora</th>
                    <th class="px-6 py-4">Turno</th>
                    <th class="px-6 py-4">Vaca (Arete / Nombre)</th>
                    <th class="px-6 py-4">Litros (L)</th>
                    <th class="px-6 py-4">Registrado por</th>
                    @if (in_array(Auth::user()->role, ['admin', 'vaquero'], true))
                        <th class="px-6 py-4 text-right">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($producciones as $registro)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $registro->fecha_registro->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($registro->turno === 'manana')
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/15 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-400">
                                    <span class="material-symbols-outlined text-[14px]">wb_sunny</span>
                                    Mañana
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-500/15 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 dark:text-indigo-400">
                                    <span class="material-symbols-outlined text-[14px]">bedtime</span>
                                    Tarde
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-mono font-semibold text-slate-900 dark:text-white">{{ $registro->animal->arete }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $registro->animal->nombre ?: 'Sin nombre' }}</p>
                        </td>
                        <td class="px-6 py-3.5 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                            {{ number_format($registro->litros, 2) }} L
                        </td>
                        <td class="px-6 py-3.5 text-slate-500 dark:text-slate-400">
                            {{ $registro->usuario->name }}
                        </td>

                        @if (in_array(Auth::user()->role, ['admin', 'vaquero'], true))
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-produccion', {
                                            modo: 'editar',
                                            registro: {
                                                id: {{ $registro->id }},
                                                animal_id: {{ $registro->animal_id }},
                                                litros: '{{ $registro->litros }}',
                                                turno: '{{ $registro->turno }}',
                                                fecha_registro: '{{ $registro->fecha_registro->format('Y-m-d\TH:i') }}'
                                            }
                                        })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                                        title="Editar registro"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>

                                    @if (Auth::user()->role === 'admin')
                                        <button
                                            type="button"
                                            @click="$dispatch('abrir-modal-eliminar-produccion', { id: {{ $registro->id }}, arete: @js($registro->animal->arete), litros: '{{ $registro->litros }}' })"
                                            class="rounded-lg p-1.5 text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                            title="Eliminar registro"
                                        >
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">water_drop</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No hay registros de producción para este período.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($producciones->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $producciones->links() }}
        </div>
    @endif
</div>
