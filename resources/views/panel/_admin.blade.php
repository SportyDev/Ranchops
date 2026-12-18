{{-- KPIs superiores --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>Total de Ganado</span>
            <span class="material-symbols-outlined text-[20px] text-primary">pets</span>
        </div>
        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalGanado }}</span>
            <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:text-emerald-400">{{ $enOrdena }} en ordeña</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>Leche (Este Mes)</span>
            <span class="material-symbols-outlined text-[20px] text-sky-500">water_drop</span>
        </div>
        <div class="mt-3 flex items-baseline gap-1.5">
            <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ number_format($litrosMes, 1) }}</span>
            <span class="text-xs font-semibold text-slate-400">L</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>Utilidad (Este Mes)</span>
            <span class="material-symbols-outlined text-[20px] text-emerald-500">payments</span>
        </div>
        @php $utilidad = $ingresosMes - $gastosMes; @endphp
        <div class="mt-3 flex items-baseline gap-1.5">
            <span class="text-2xl sm:text-3xl font-extrabold {{ $utilidad >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                {{ $utilidad < 0 ? '-' : '' }}${{ number_format(abs($utilidad), 0) }}
            </span>
            <span class="text-xs font-semibold text-slate-400">MXN</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>Alertas / Partos</span>
            <span class="material-symbols-outlined text-[20px] text-rose-500">medical_services</span>
        </div>
        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ $tratamiento }}</span>
            <span class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-400">{{ $partos30d }} partos (30d)</span>
        </div>
    </div>
</div>

{{-- Fila 1 de Gráficas: Leche (6 meses) + Composición del Rebaño --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Producción de Leche (Últimos 6 Meses)</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Total mensual acumulado en litros</p>
            </div>
            <span class="rounded-lg bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-bold text-slate-600 dark:text-slate-300">{{ now()->year }}</span>
        </div>
        <div class="h-64">
            <canvas id="chartAdminLeche"></canvas>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Composición del Rebaño</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Distribución actual por estado</p>
        </div>
        <div class="h-64 flex items-center justify-center">
            <canvas id="chartAdminRebano"></canvas>
        </div>
    </div>
</div>

{{-- Fila 2 de Gráficas: Ingresos vs Gastos + Salud por Categoría --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Ingresos vs. Gastos Operativos</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Comparativa financiera de los últimos 6 meses (MXN)</p>
        </div>
        <div class="h-64">
            <canvas id="chartAdminFinanzas"></canvas>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Actividad Sanitaria</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Registros médicos por categoría</p>
        </div>
        <div class="h-64 flex items-center justify-center">
            <canvas id="chartAdminSalud"></canvas>
        </div>
    </div>
</div>

{{-- Fila 3: Tablas de Alertas Médicas y Últimos Movimientos Financieros --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    {{-- Alertas Recientes --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Alertas Sanitarias Activas</h3>
            <a href="{{ route('salud.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver todas</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 uppercase">
                    <tr>
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Animal / Lote</th>
                        <th class="px-5 py-3">Diagnóstico</th>
                        <th class="px-5 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($alertasMedicas as $alerta)
                        <tr>
                            <td class="px-5 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ $alerta->fecha->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white">
                                {{ $alerta->animal ? $alerta->animal->arete : ($alerta->lote_nombre ?: 'Lote') }}
                            </td>
                            <td class="px-5 py-3 text-slate-700 dark:text-slate-300">{{ Str::limit($alerta->diagnostico_tratamiento, 32) }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                <span class="rounded-full px-2 py-0.5 font-semibold {{ $alerta->estado === 'activo' ? 'bg-rose-500/15 text-rose-600 dark:text-rose-400' : 'bg-amber-500/15 text-amber-600 dark:text-amber-400' }}">
                                    {{ $alerta->estado === 'activo' ? 'Tratamiento' : 'Programado' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">Sin alertas sanitarias pendientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Últimos Movimientos Financieros --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Últimos Movimientos Financieros</h3>
            <a href="{{ route('finanzas.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver libro mayor</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 uppercase">
                    <tr>
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Concepto</th>
                        <th class="px-5 py-3 text-right">Monto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($ultimosMovimientos as $mov)
                        <tr>
                            <td class="px-5 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ $mov->fecha->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ Str::limit($mov->descripcion, 35) }}</p>
                                <p class="text-[11px] text-slate-400">{{ $mov->categoria }}</p>
                            </td>
                            <td class="px-5 py-3 text-right font-mono font-bold whitespace-nowrap {{ $mov->tipo === 'ingreso' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $mov->tipo === 'ingreso' ? '+' : '-' }}${{ number_format($mov->monto, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-slate-400">Sin movimientos financieros registrados.</td>
                        </tr>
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
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.2)';

    // Plugin ligero para mostrar las cantidades dentro de cada rebanada y el total al centro
    const doughnutMetricsPlugin = {
        id: 'doughnutMetrics',
        afterDatasetsDraw(chart) {
            const { ctx, data } = chart;
            const dataset = data.datasets[0];
            const meta = chart.getDatasetMeta(0);
            const total = dataset.data.reduce((acc, val) => acc + Number(val || 0), 0);

            ctx.save();

            // 1. Números sobre cada rebanada (solo si el valor es > 0)
            ctx.font = 'bold 12px sans-serif';
            ctx.fillStyle = '#ffffff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            meta.data.forEach((arc, index) => {
                const value = Number(dataset.data[index] || 0);
                if (value <= 0) return;

                const { x, y } = arc.tooltipPosition();
                ctx.fillText(value, x, y);
            });

            // 2. Total en el centro de la dona
            const { left, right, top, bottom } = chart.chartArea;
            const centerX = (left + right) / 2;
            const centerY = (top + bottom) / 2;

            ctx.font = 'bold 22px sans-serif';
            ctx.fillStyle = isDark ? '#f8fafc' : '#0f172a';
            ctx.fillText(total, centerX, centerY - 6);

            ctx.font = '600 10px sans-serif';
            ctx.fillStyle = textColor;
            ctx.fillText('TOTAL', centerX, centerY + 12);

            ctx.restore();
        }
    };

    // Helper para agregar "(cantidad)" a cada etiqueta de la leyenda
    const formatLegendWithCounts = (labels, datos) =>
        labels.map((label, i) => `${label} (${datos[i] ?? 0})`);

    // 1. Gráfica de Leche (Área/Línea)
    new Chart(document.getElementById('chartAdminLeche'), {
        type: 'line',
        data: {
            labels: @js($mesesLabels),
            datasets: [{
                label: 'Litros',
                data: @js($serieLeche),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: textColor } },
                y: { grid: { color: gridColor }, ticks: { color: textColor }, beginAtZero: true }
            }
        }
    });

    // 2. Composición del Rebaño (Dona con cantidades)
    const rebanoLabels = @js($composicion['labels']);
    const rebanoDatos = @js($composicion['datos']);

    new Chart(document.getElementById('chartAdminRebano'), {
        type: 'doughnut',
        data: {
            labels: formatLegendWithCounts(rebanoLabels, rebanoDatos),
            datasets: [{
                data: rebanoDatos,
                backgroundColor: ['#5E1B22', '#8b5cf6', '#f59e0b', '#38bdf8', '#64748b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, padding: 12, font: { size: 11 } } }
            }
        },
        plugins: [doughnutMetricsPlugin]
    });

    // 3. Ingresos vs Gastos (Barras agrupadas)
    new Chart(document.getElementById('chartAdminFinanzas'), {
        type: 'bar',
        data: {
            labels: @js($mesesLabels),
            datasets: [
                { label: 'Ingresos', data: @js($serieIngresos), backgroundColor: '#10b981', borderRadius: 6 },
                { label: 'Gastos',   data: @js($serieGastos),   backgroundColor: '#f43f5e', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: textColor, boxWidth: 10 } } },
            scales: {
                x: { grid: { display: false }, ticks: { color: textColor } },
                y: { grid: { color: gridColor }, ticks: { color: textColor }, beginAtZero: true }
            }
        }
    });

    // 4. Actividad Sanitaria (Dona con cantidades)
    const saludLabels = @js($saludCategorias['labels']);
    const saludDatos = @js($saludCategorias['datos']);

    new Chart(document.getElementById('chartAdminSalud'), {
        type: 'doughnut',
        data: {
            labels: formatLegendWithCounts(saludLabels, saludDatos),
            datasets: [{
                data: saludDatos,
                backgroundColor: ['#f43f5e', '#0ea5e9', '#10b981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, padding: 12, font: { size: 11 } } }
            }
        },
        plugins: [doughnutMetricsPlugin]
    });
});
</script>
