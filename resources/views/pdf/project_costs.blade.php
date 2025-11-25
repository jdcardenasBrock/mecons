{{-- resources/views/pdf/project_costs.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <title>Costos del Proyecto</title>
    <style>
        table {
            width: 100%;
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }

        th,
        td {
            padding: 8px;
            font-family: Arial, Helvetica, sans-serif;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        p {
            font-size: 12px;
        }

        h4 {
            color: #00365a;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            font-weight: 600;
        }
        .navbar-right{
            flex-basis: 40%;
            text-align: right;
        }
        img {
            position: absolute;
            top: 0;
            right: 0; /* Alinea la imagen al borde derecho */
            height:80px;
        }
        .container{
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <img src="https://inversionesmecons.com/logos/black.jpeg">
    <div calss="container">
        <h4> <b>Costos del Proyecto:</b> {{ Str::ucfirst($projectName) }}</h4>
        <h4> <b>Cliente:</b> {{ Str::ucfirst($clientName) }}</h4>
        <p><b>Numero de Contrato: </b> {{ $contract_number }} | <b>Numero de Factura: </b>
            {{ $invoice_number }} |
            <b>Arquitecto a Cargo: </b> {{ ucwords($architect_in_charge) }} | <b>Ingeniero a
                Cargo: </b> {{ ucwords($engineer_in_charge) }}
        </p>
        <p> Fecha de generación del reporte: {{ $currentDate }}</p>
        <h4>Resumen General</h4>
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
                <td>{{ $rentabilidad }}</td>
            </tr>
        </table>
        @foreach ($groupedCosts as $category => $costsInCategory)
            <h4><u>{{ $category }}</u></h4>
            <table>
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Fecha</th>
                        <th>Número de Factura</th>
                        <th>Contacto</th>
                        <th>Valor</th>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p><strong>Total: </strong> $ {{ number_format($totalsByCategory[$category], 2) }}</p>
        @endforeach
    </div>

</body>

</html>
