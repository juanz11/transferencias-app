<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Resumen de Unidades por Producto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1f4591;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #1f4591;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .filtros {
            margin-bottom: 15px;
            font-size: 12px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #1f4591;
            color: #fff;
            font-size: 11px;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #1f4591 !important;
            color: #fff;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Resumen de Unidades por Producto</h1>
        <p>Generado el {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="filtros">
        <strong>Droguería:</strong> {{ $drogueriaNombre }} &nbsp;|&nbsp;
        <strong>Zona:</strong> {{ $zonaNombre }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Producto</th>
                <th style="width: 30%; text-align: right;">Unidades totales</th>
            </tr>
        </thead>
        <tbody>
            @forelse($totalesPorProducto as $producto => $unidades)
                <tr>
                    <td>{{ $producto }}</td>
                    <td style="text-align: right;">{{ number_format($unidades) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align: center;">Sin datos</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td>Total general</td>
                <td style="text-align: right;">{{ number_format($totalUnidades) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Reporte generado automáticamente - {{ config('app.name') }}</p>
    </div>
</body>
</html>
