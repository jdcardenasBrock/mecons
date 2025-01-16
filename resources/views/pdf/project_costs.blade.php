{{-- resources/views/pdf/project_costs.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <title>Costos del Proyecto</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
            font-size: 13px;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h4> <b>Costos del Proyecto:</b> {{ Str::ucfirst($projectName)  }}</h4>
    <h4> <b>Cliente:</b> {{ Str::ucfirst($clientName)  }}</h4>
    <p><small> Fecha de generación del reporte: {{ $currentDate }}</small> </p> <!-- Línea para la fecha -->

    @foreach ($groupedCosts as $category => $costsInCategory)
        <h5>{{ $category }}</h5>
        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Fecha</th>
                    <th>Número de Factura</th>
                    <th>Contacto</th>
                    <th>Valor</th>
                    <th>Categoría</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($costsInCategory as $cost)
                    <tr>
                        <td>{{ ucwords($cost->concept) }}</td>
                        <td>{{ \Carbon\Carbon::parse($cost->date)->format('d/m/Y') }}</td>
                        <td>{{ $cost->invoice_number }}</td>
                        <td>{{ ucwords($cost->contact) }}</td>
                        <td> $ {{ number_format($cost->value, 2) }}</td>
                        <td>{{ ucwords(strtolower($cost->category)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total: </strong>{{ number_format($totalsByCategory[$category], 2) }}</p>
    @endforeach
    <h3>Resumen General</h3>
    <table>
        <tr>
            <td><strong>Total del Proyecto:</strong></td>
            <td>$ {{ number_format($totalProjectIncome, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Gran Total de Costos:</strong></td>
            <td>$ {{ number_format($grandTotalCost, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Rentabilidad:</strong></td>
            <td>$ {{ number_format($profitability, 2) }}</td>
        </tr>
    </table>
</body>

</html>
