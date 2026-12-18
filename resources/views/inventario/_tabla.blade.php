<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Animal</th>
                    <th class="px-6 py-4">Arete</th>
                    <th class="px-6 py-4">Raza / Sexo</th>
                    <th class="px-6 py-4">Nacimiento</th>
                    <th class="px-6 py-4">Estado</th>
                    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                        <th class="px-6 py-4 text-right">Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($animales as $animal)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if ($animal->foto)
                                    <img
                                        src="{{ asset('storage/' . $animal->foto) }}"
                                        alt="{{ $animal->nombre ?? $animal->arete }}"
                                        class="h-11 w-11 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700 shrink-0"
                                    >
                                @else
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400">
                                        <span class="material-symbols-outlined text-[22px]">pets</span>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-900 dark:text-white truncate">
                                        {{ $animal->nombre ?: 'Sin nombre' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 capitalize">{{ $animal->sexo }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-mono font-semibold text-slate-800 dark:text-slate-200">
                            {{ $animal->arete }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">
                            {{ $animal->raza }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 dark:text-slate-400">
                            {{ $animal->fecha_nacimiento ? $animal->fecha_nacimiento->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-5 py-3.5">
                            <x-ui.estado-badge :estado="$animal->estado" />
                        </td>

                        @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-animal', {
                                            modo: 'editar',
                                            animal: {
                                                id: {{ $animal->id }},
                                                arete: @js($animal->arete),
                                                nombre: @js($animal->nombre ?? ''),
                                                raza: @js($animal->raza),
                                                sexo: @js($animal->sexo),
                                                fecha_nacimiento: @js($animal->fecha_nacimiento?->format('Y-m-d') ?? ''),
                                                estado: @js($animal->estado),
                                                foto_url: @js($animal->foto ? asset('storage/' . $animal->foto) : null)
                                            }
                                        })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                                        title="Editar animal"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>

                                    @if (Auth::user()->role === 'admin')
                                        <button
                                            type="button"
                                            @click="$dispatch('abrir-modal-eliminar', { id: {{ $animal->id }}, arete: @js($animal->arete) })"
                                            class="rounded-lg p-1.5 text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                            title="Eliminar animal"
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
                        <td colspan="6" class="px-5 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">inventory_2</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No hay animales registrados con estos criterios.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($animales->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3">
            {{ $animales->links() }}
        </div>
    @endif
</div>
