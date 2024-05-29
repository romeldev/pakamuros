<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
@php
    $filtros = $resources['filtros'];
    $codigo = $filtros['codigo'];
    $saldos = $resources['saldoIni'];
@endphp
<table width="100%">
    <tr>
        <td class="text-center" colspan="14">
            <strong><span class="font-size-10">KARDEX DE FARMACIA</span></strong> <br>
            <span class="font-size-12">Desde: {{ $filtros['fechaInicio'] }} - Hasta: {{ $filtros['fechaFin'] }}</span>
            <br>
            @if (isset($filtros['codigo']))
                @php
                    $codigos = explode(',', $filtros['codigo']);
                    $prods = \App\SIGH\Models\Facturacion\CatalogoBienInsumo::whereIn('Codigo', $codigos)->get();
                    $prods_text = $prods
                        ->map(function ($item) {
                            return '(' . $item->Codigo . ')' . $item->Nombre;
                        })
                        ->implode(', ');
                @endphp
                <span class="font-size-12">Producto: {{ $prods_text }} </span>
            @endif
            <br>
        </td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Fecha</th>
            <th style="font-weight: bold;">Tipo</th>
            <th style="font-weight: bold;">N°Mov</th>
            <th style="font-weight: bold;">Ingreso</th>
            <th style="font-weight: bold;">Salida</th>
            <th style="font-weight: bold;">Saldo</th>
            <th style="font-weight: bold;">Concepto</th>
            <th style="font-weight: bold;">Operación</th>
            <th style="font-weight: bold;">Origen</th>
            <th style="font-weight: bold;">Destino</th>
            <th style="font-weight: bold;">Prescriptor</th>
            <th style="font-weight: bold;">servicioIngreso</th>
            <th style="font-weight: bold;">N° Cuenta</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            @php
                if ($record['MovTipo'] == 'E') {
                    $saldos += $record['Cantidad'];
                } else {
                    $saldos -= $record['Cantidad'];
                }
            @endphp
            <tr>
                <td>{{ $record['FechaCreacion'] }}</td>
                <td>{{ $record['MovTipo'] }}</td>
                <td>{{ $record['MovNumero'] }}</td>
                <td>{{ $record['MovTipo'] == 'E' ? $record['Cantidad'] : null }}</td>
                <td>{{ $record['MovTipo'] == 'S' ? $record['Cantidad'] : null }}</td>
                <td>{{ $saldos }}</td>
                <td>{{ $record['TipoConcepto'] }}</td>
                <td>{{ $record['TipoOperacion'] }}</td>
                <td>{{ $record['Origen'] }}</td>
                <td>{{ $record['Destino'] }}</td>
                <td>{{ $record['Prescriptor'] }}</td>
                <td>{{ $record['ServicioIngreso'] }}</td>
                <td>{{ $record['IdCuentaAtencion'] }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="13" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
