@php
    $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
@endphp
<!DOCTYPE html>
<html lang="en">

<body>
    <table width="100%">
        <thead>
            <tr>
                <th colspan="3"> <strong>PRODUCTO FARMACÉUTICO</strong> </th>
                <th rowspan="3"> PRECIO DE OPERACIÓN </th>
                <th rowspan="3"> SALIDA DEL MES ANTERIOR SISMED </th>
                <th rowspan="3"> INGRESOS </th>
                <th rowspan="3"> REINGRESOS </th>
                <th colspan="6"> <strong>SALIDAS</strong> </th>
                <th rowspan="3"> TOTAL SALUDAS SUMA(H..M) </th>
                <th rowspan="2"> SALDO FINAL DISPONIBLE UNIDADES </th>
                <th rowspan="3"> FECHA DE EXPIRACIÓN MÁS PRÓXIMA </th>
            </tr>
            <tr>
                <th rowspan="2"> CÓDIGO </th>
                <th rowspan="2"> DESCRIPCIÓN </th>
                <th rowspan="2"> UNIDAD CONSUMO </th>
                <th> DISTRIBUCIÓN </th>
                <th rowspan="2"> TRANSFERENCIA </th>
                <th colspan="2"> DEVOLUCIÓN DE ALMACEN LOGÍSTICA </th>
                <th> VENTA INSTITUC. </th>
                <th> EXONERACIÓN </th>
            </tr>
            <tr>
                <th> UNIDADES </th>
                <th> VENCIDOS </th>
                <th> MERMA </th>
                <th> UNIDADES </th>
                <th> UNIDADES </th>
                <th> (E+F+F)-N </th>
            </tr>
            <tr>
                <th>A</th>
                <th>B</th>
                <th>C</th>
                <th>D</th>
                <th>E</th>
                <th>F</th>
                <th>G</th>
                <th>H</th>
                <th>I</th>
                <th>J</th>
                <th>K</th>
                <th>L</th>
                <th>M</th>
                <th>N</th>
                <th>O</th>
                <th>P</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $item)
                <tr>
                    <td>{{ $item['Codigo'] }}</td>
                    <td>{{ $item['Insumo'] }}</td>
                    <td>{{ $item['FormaFarmaceutica'] }}</td>
                    <td>{{ $item['PrecioOperacion'] }}</td>
                    <td>{{ $item['Saldo'] }}</td>
                    <td>{{ $item['Ingreso'] }}</td>
                    <td>0</td>
                    <td>{{ $item['Distri'] }}</td>
                    <td>{{ $item['Transf'] }}</td>
                    <td>{{ $item['Vencido'] }}</td>
                    <td>{{ $item['Merma'] }}</td>
                    <td>{{ $item['VentaInst'] }}</td>
                    <td>{{ $item['Exo'] }}</td>
                    <td>{{ $item['Total'] }}</td>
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

    td {
        text-align: center;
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
