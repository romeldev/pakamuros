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
                <th style="border-top: none;"></th>
                <th colspan="4">INGRESOS</th>
                <th colspan="8">SALIDAS</th>
                <th style="border-top: none; border-right: none;"></th>
            </tr>
            <tr>
                <th rowspan="2" width="4%">CÓDIGO</th>
                <th rowspan="2" width="14%" style="text-align: left;">NOMBRE</th>
                <th rowspan="2" width="4.5%">SALDO PREV.</th>
                <th rowspan="2" width="4.5%">PREC.VTA</th>
                <th rowspan="2" width="4%">INGRE(a)</th>
                <th rowspan="2" width="4%">DEV(b)</th>
                <th rowspan="2" width="4%">(a) + (b)</th>
                <th colspan="3" width="9%">VENTAS</th>
                <th colspan="3" width="9%">SIS</th>
                <th colspan="3" width="9%">SOAT</th>
                <th colspan="3" width="9%">CONV</th>
                <th colspan="3" width="9%">CRED. HOSP.</th>
                <th rowspan="2" width="4%">INTER SANIT</th>
                <th rowspan="2" width="4%">OTRAS SAL</th>
                <th rowspan="2" width="4%">TOTAL SALIDAS</th>
                <th rowspan="2" width="4%">SALDO FINAL</th>
            </tr>
            <tr>
                <th width="3%">S</th>
                <th width="3%">D</th>
                <th width="3%" class="bk-gray">T</th>
                <th width="3%">S</th>
                <th width="3%">D</th>
                <th width="3%" class="bk-gray">T</th>
                <th width="3%">S</th>
                <th width="3%">D</th>
                <th width="3%" class="bk-gray">T</th>
                <th width="3%">S</th>
                <th width="3%">D</th>
                <th width="3%" class="bk-gray">T</th>
                <th width="3%">S</th>
                <th width="3%">D</th>
                <th width="3%" class="bk-gray">T</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($records as $item)
                <tr class="with-border">
                    <td>{{ $item['Codigo'] }}</td>
                    <td style="text-align: left;">{{ $item['Insumo'] }}</td>
                    <td>{{ $item['SaldoPrevio'] }}</td>
                    <td>{{ formatMoney($item['PrecioOperacion']) }}</td>
                    <td>{{ $item['Ingreso'] }}</td>
                    <td>{{ $item['Devolucion'] }}</td>
                    <td>{{ $item['Ingreso'] + $item['Devolucion'] }}</td>
                    <td>{{ $item['Venta'] }}</td>
                    <td>{{ $item['DevVenta'] }}</td>
                    <td class="bk-gray">{{ $item['TotalVenta'] }}</td>
                    <td>{{ $item['Sis'] }}</td>
                    <td>{{ $item['DevSis'] }}</td>
                    <td class="bk-gray">{{ $item['TotalSis'] }}</td>
                    <td>{{ $item['Soat'] }}</td>
                    <td>{{ $item['DevSoat'] }}</td>
                    <td class="bk-gray">{{ $item['TotalSoat'] }}</td>
                    <td>{{ $item['OtrosConv'] }}</td>
                    <td>{{ $item['DevOtrConv'] }}</td>
                    <td class="bk-gray">{{ $item['TotalOtrosConv'] }}</td>
                    <td>{{ $item['CredHosp'] }}</td>
                    <td>{{ $item['DevCredHosp'] }}</td>
                    <td class="bk-gray">{{ $item['TotalCredHosp'] }}</td>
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

    .bk-gray {
        background-color: #d7d7d7
    }
</style>
