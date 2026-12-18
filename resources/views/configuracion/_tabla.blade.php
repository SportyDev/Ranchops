<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Usuario</th>
                    <th class="px-6 py-4">Correo Electrónico</th>
                    <th class="px-6 py-4">Rol de Acceso</th>
                    <th class="px-6 py-4">Fecha de Alta</th>
                    <th class="px-6 py-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($usuarios as $usr)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary font-bold text-xs uppercase">
                                    {{ strtoupper(substr($usr->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        {{ $usr->name }}
                                        @if ($usr->id === Auth::id())
                                            <span class="ml-1.5 rounded-md bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-500 dark:text-slate-400">Tú</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-slate-600 dark:text-slate-300">
                            {{ $usr->email }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($usr->role === 'admin')
                                <span class="inline-flex items-center rounded-full bg-primary/15 px-2.5 py-0.5 text-xs font-semibold text-primary ring-1 ring-inset ring-primary/30">
                                    Administrador
                                </span>
                            @elseif ($usr->role === 'veterinario')
                                <span class="inline-flex items-center rounded-full bg-sky-500/15 px-2.5 py-0.5 text-xs font-semibold text-sky-700 dark:text-sky-400 ring-1 ring-inset ring-sky-500/30">
                                    Veterinario
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                    Vaquero
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                            {{ $usr->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <button
                                    type="button"
                                    @click="$dispatch('abrir-modal-usuario', {
                                        modo: 'editar',
                                        usuario: {
                                            id: {{ $usr->id }},
                                            name: @js($usr->name),
                                            email: @js($usr->email),
                                            role: '{{ $usr->role }}'
                                        }
                                    })"
                                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                                    title="Editar usuario o restablecer contraseña"
                                >
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </button>

                                @if ($usr->id !== Auth::id())
                                    <button
                                        type="button"
                                        @click="$dispatch('abrir-modal-eliminar-usuario', { id: {{ $usr->id }}, nombre: @js($usr->name) })"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                        title="Eliminar usuario"
                                    >
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">group</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No se encontraron usuarios con estos criterios.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($usuarios->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $usuarios->links() }}
        </div>
    @endif
</div>
