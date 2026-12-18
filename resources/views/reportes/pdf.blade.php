<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} - RanchOps</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #5E1B22; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #5E1B22; }
        .meta { font-size: 10px; color: #64748b; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #5E1B22; color: #ffffff; text-align: left; padding: 7px 8px; font-size: 10px; text-transform: uppercase; }
        td { border-bottom: 1px solid #e2e8f0; padding: 6px 8px; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .footer { margin-top: 16px; font-size: 9px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RanchOps — {{ $titulo }}</h1>
        <div class="meta">
            Generado el {{ now()->format('d/m/Y H:i') }} por {{ $generadoPor }}
            @if ($desde || $hasta)
                | Período: {{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'Inicio' }}
                a {{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'Hoy' }}
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($encabezados as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    @foreach ($fila as $celda)
                        <td>{{ $celda }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($encabezados) }}" style="text-align: center; padding: 20px; color: #64748b;">
                        No hay registros para mostrar en este reporte.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total de registros: {{ count($filas) }} | Sistema de Gestión Ganadera RanchOps
    </div>
</body>
</html>
