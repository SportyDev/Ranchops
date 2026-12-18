<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-ui.stat-card titulo="En Tratamiento" :valor="$enTratamiento" icono="coronavirus" color="primary" />
    <x-ui.stat-card titulo="Programados" :valor="$programados" icono="vaccines" color="amber" />
    <x-ui.stat-card titulo="Gestantes" :valor="$gestantes" icono="favorite" color="emerald" />
    <x-ui.stat-card titulo="Partos (30 días)" :valor="$partos30d" icono="event_available" color="sky" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Registros Médicos por Categoría</h3>
        <div class="h-60"><canvas id="chartVetSalud"></canvas></div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Estado Reproductivo del Hato</h3>
        <div class="h-60"><canvas id="chartVetRepro"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Casos Activos y Programados</h3>
            <a href="{{ route('salud.index') }}" class="text-xs font-semibold text-primary hover:underline">Gestionar</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 uppercase">
                    <tr>
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Animal / Lote</th>
                        <th class="px-5 py-3">Diagnóstico</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($casosActivos as $caso)
                        <tr>
                            <td class="px-5 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ $caso->fecha->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white">
                                {{ $caso->animal ? $caso->animal->arete : ($caso->lote_nombre ?: 'Lote') }}
                            </td>
                            <td class="px-5 py-3 text-slate-700 dark:text-slate-300">{{ $caso->diagnostico_tratamiento }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Sin casos pendientes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Próximos Partos Estimados</h3>
            <a href="{{ route('reproduccion.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver calendario</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 uppercase">
                    <tr>
                        <th class="px-5 py-3">Vaca</th>
                        <th class="px-5 py-3">Método</th>
                        <th class="px-5 py-3 text-right">Parto Estimado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($proximosPartos as $parto)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white">{{ $parto->animal->arete }}</td>
                            <td class="px-5 py-3 text-slate-600 dark:text-slate-300">{{ $parto->metodo }}</td>
                            <td class="px-5 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">
                                {{ $parto->fecha_parto_estimada->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Sin partos próximos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';

    new Chart(document.getElementById('chartVetSalud'), {
        type: 'bar',
        data: {
            labels: @js($saludCategorias['labels']),
            datasets: [{ data: @js($saludCategorias['datos']), backgroundColor: ['#f43f5e', '#0ea5e9', '#10b981'], borderRadius: 8 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { ticks: { color: textColor } }, y: { ticks: { color: textColor }, beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('chartVetRepro'), {
        type: 'doughnut',
        data: {
            labels: @js($estadoReproductivo['labels']),
            datasets: [{ data: @js($estadoReproductivo['datos']), backgroundColor: ['#8b5cf6', '#f59e0b', '#64748b'], borderWidth: 0 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10 } } }
        }
    });
});
</script>
