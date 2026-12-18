<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="border-b border-slate-200 dark:border-slate-800 px-6 py-4">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Bitácora de Documentos Generados</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-3.5">Fecha y Hora</th>
                    <th class="px-6 py-3.5">Documento</th>
                    <th class="px-6 py-3.5">Categoría</th>
                    <th class="px-6 py-3.5">Formato</th>
                    <th class="px-6 py-3.5">Generado por</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($historial as $rep)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                            {{ $rep->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-3.5 font-mono text-xs text-slate-800 dark:text-slate-200">
                            {{ $rep->nombre_documento }}
                        </td>
                        <td class="px-6 py-3.5 text-slate-700 dark:text-slate-300">
                            {{ $rep->categoria }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $rep->formato === 'PDF'
                                ? 'bg-rose-500/15 text-rose-700 dark:text-rose-400'
                                : 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-400' }}">
                                {{ $rep->formato }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-slate-500 dark:text-slate-400">
                            {{ $rep->usuario->name ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                            Aún no se han generado reportes en el sistema.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($historial->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $historial->links() }}
        </div>
    @endif
</div>
