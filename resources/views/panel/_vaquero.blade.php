<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <x-ui.stat-card titulo="Ordeñado Hoy" :valor="number_format($litrosHoy, 1) . ' L'" icono="water_drop" color="emerald" />
    <x-ui.stat-card titulo="Mañana / Tarde" :valor="number_format($litrosManana, 0) . ' / ' . number_format($litrosTarde, 0) . ' L'" icono="wb_sunny" color="amber" />
    <x-ui.stat-card titulo="Vacas en Ordeña" :valor="$vacasOrdena" icono="pets" color="primary" />
</div>

<div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm mb-6">
    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Producción Diaria (Últimos 7 Días)</h3>
    <div class="h-64"><canvas id="chartVaquero7Dias"></canvas></div>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Últimas Ordeñas Registradas</h3>
        <a href="{{ route('produccion.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver historial completo</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 uppercase">
                <tr>
                    <th class="px-5 py-3">Fecha y Hora</th>
                    <th class="px-5 py-3">Turno</th>
                    <th class="px-5 py-3">Vaca</th>
                    <th class="px-5 py-3 text-right">Litros</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($ultimasOrdenas as $ord)
                    <tr>
                        <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $ord->fecha_registro->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 capitalize text-slate-700 dark:text-slate-300">{{ $ord->turno === 'manana' ? 'Mañana' : 'Tarde' }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white">{{ $ord->animal->arete }}</td>
                        <td class="px-5 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($ord->litros, 2) }} L</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Sin registros recientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.2)';

    const barMetricsPlugin = {
        id: 'barMetrics',
        afterDatasetsDraw(chart) {
            const { ctx, data } = chart;
            const dataset = data.datasets[0];
            const meta = chart.getDatasetMeta(0);

            ctx.save();
            ctx.font = 'bold 11px sans-serif';
            ctx.fillStyle = isDark ? '#e2e8f0' : '#334155';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';

            meta.data.forEach((bar, index) => {
                const value = Number(dataset.data[index] || 0);
                if (value <= 0) return;

                ctx.fillText(`${value} L`, bar.x, bar.y - 5);
            });

            ctx.restore();
        }
    };

    new Chart(document.getElementById('chartVaquero7Dias'), {
        type: 'bar',
        data: {
            labels: @js($diasLabels),
            datasets: [{ label: 'Litros', data: @js($serie7Dias), backgroundColor: '#10b981', borderRadius: 8 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 20 } },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: textColor } },
                y: { grid: { color: gridColor }, ticks: { color: textColor }, beginAtZero: true }
            }
        },
        plugins: [barMetricsPlugin]
    });
});
</script>
