<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-4">Fecha</th>
                    <th class="px-6 py-4">Tipo</th>
                    <th class="px-6 py-4">Concepto / Categoría</th>
                    <th class="px-6 py-4">Registrado por</th>
                    <th class="px-6 py-4 text-right">Monto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($transacciones as $mov)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-3.5 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $mov->fecha->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            @if ($mov->tipo === 'ingreso')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                    <span class="material-symbols-outlined text-[14px]">south_west</span>
                                    Ingreso
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-700 dark:text-rose-400">
                                    <span class="material-symbols-outlined text-[14px]">north_east</span>
                                    Gasto
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-medium text-slate-900 dark:text-white">{{ $mov->descripcion }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Categoría: {{ $mov->categoria }}</p>
                        </td>
                        <td class="px-6 py-3.5 text-slate-500 dark:text-slate-400">
                            {{ $mov->usuario->name ?? 'Sistema' }}
                        </td>
                        <td class="px-6 py-3.5 text-right font-mono font-bold whitespace-nowrap {{ $mov->tipo === 'ingreso' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                            {{ $mov->tipo === 'ingreso' ? '+' : '-' }}${{ number_format($mov->monto, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-slate-600 mb-2">account_balance_wallet</span>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No hay movimientos financieros registrados.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transacciones->hasPages())
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-3">
            {{ $transacciones->links() }}
        </div>
    @endif
</div>
