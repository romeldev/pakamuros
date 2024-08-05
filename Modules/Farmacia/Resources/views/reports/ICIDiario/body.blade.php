@php
    $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
@endphp
<!DOCTYPE html>
<html lang="en">

<body>
    <table width="100%">
        <thead>
            <tr>
                <th colspan="2">PRODUCTO FARMACÉUTICO</th>
                <th colspan="4">INGRESOS</th>
                <th colspan="8">SALIDAS</th>
                <th></th>
            </tr>
            <tr>
                <th>CÓDIGO</th>
                <th>NOMBRE</th>
                <th>PREC.VTA</th>
                <th>INGRE(a)</th>
                <th>DEV(b)</th>
                <th>(a) + (b)</th>
                <th>VENTAS</th>
                <th>SIS</th>
                <th>SOAT</th>
                <th>CONV</th>
                <th>CRED. HOSP.</th>
                <th>INTER SANIT</th>
                <th>OTRAS SAL</th>
                <th>TOTAL SALIDAS</th>
                <th>SALDO FINAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $item)
                <tr class="with-border">
                    <td>{{ $item['Codigo'] }}</td>
                    <td>{{ $item['Insumo'] }}</td>
                    <td>{{ formatMoney($item['PrecioOperacion']) }}</td>
                    <td>{{ $item['Ingreso'] }}</td>
                    <td>{{ $item['Devolucion'] }}</td>
                    <td>{{ $item['Ingreso'] + $item['Devolucion'] }}</td>
                    <td>{{ $item['Venta'] }}</td>
                    <td>{{ $item['Sis'] }}</td>
                    <td>{{ $item['Soat'] }}</td>
                    <td>{{ $item['OtrosConv'] }}</td>
                    <td>{{ $item['CredHosp'] }}</td>
                    <td>{{ $item['InterSan'] }}</td>
                    <td>{{ $item['OtrasSal'] }}</td>
                    <td>{{ $item['Total'] }}</td>
                    <td>{{ $item['StockFin'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
<style>
    th {
        font-size: 9px;
        font-weight: normal;
    }

    .with-border td {
        text-align: center;
        border: 1px solid #ababab
    }

    .documentosc {
        border: 1px solid #ffffff;
        background-color: #f2f2f2;
    }

    table.with-bg th {
        border: 1px solid #ddd;
    }

    .with-bg tr th,
    .with-bg tr td {
        border: 1px solid #ddd;
        padding: 2px;
    }

    .with-bg tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
