<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Licitaciones - {{ $unidad }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #1a3a8a;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #f0f2f5;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            color: #555;
        }
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-success {
            color: #28a745;
        }
        .badge {
            background-color: #e9ecf9;
            color: #1a3a8a;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .page-break {
            page-break-after: always;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }
        .table-striped tbody tr:hover {
            background-color: #f0f7ff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LICITACIONES - UNIDAD {{ strtoupper($unidad) }}</h1>
        <p>Fecha de exportación: {{ $fecha_exportacion }}</p>
        <p>Total de registros: {{ count($licitaciones) }}</p>
    </div>

    @if(count($licitaciones) > 0)
        <table class="table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th class="text-end">Presupuesto</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($licitaciones as $licitacion)
                <tr>
                    <td><span class="badge">#{{ $licitacion->id_licitacion }}</span></td>
                    <td>{{ $licitacion->descripcion }}</td>
                    <td class="text-end text-success">$ {{ number_format($licitacion->monto_presupuesto, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($licitacion->fecha_inicio_contrato)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($licitacion->fecha_termino_contrato)->format('d/m/Y') }}</td>
                    <td>{{ $licitacion->observaciones ?: '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Resumen estadístico -->
        <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
            <h4 style="margin: 0 0 10px; font-size: 14px; color: #333;">Resumen</h4>
            <table style="width: auto; border: none;">
                <tr>
                    <td style="border: none; padding: 5px 10px 5px 0;"><strong>Total licitaciones:</strong></td>
                    <td style="border: none; padding: 5px 0;">{{ count($licitaciones) }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 5px 10px 5px 0;"><strong>Presupuesto total:</strong></td>
                    <td style="border: none; padding: 5px 0; color: #28a745; font-weight: bold;">
                        $ {{ number_format($licitaciones->sum('monto_presupuesto'), 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td style="border: none; padding: 5px 10px 5px 0;"><strong>Presupuesto promedio:</strong></td>
                    <td style="border: none; padding: 5px 0;">
                        $ {{ number_format($licitaciones->avg('monto_presupuesto') ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>
    @else
        <div class="text-center" style="padding: 50px 0; color: #999;">
            <p>No hay licitaciones registradas</p>
        </div>
    @endif

    <div class="footer">
        <p>Documento generado automáticamente - {{ now()->format('d/m/Y') }}</p>
    </div>
</body>
</html>
