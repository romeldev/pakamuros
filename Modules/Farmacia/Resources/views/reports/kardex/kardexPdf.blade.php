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
    $codigo = $filtros['codigo'];
    $saldos = $saldoIni;
    $ingreso = $saldoIni;
    $salida = 0;
    $farm = \App\SIGH\Models\Common\FarmAlmacen::find($filtros['almacenId']);
@endphp
<table width="100%">
    <tr>
        <td class="text-center">
            <strong><span class="font-size-10">KARDEX DE FARMACIA</span></strong> <br>
            <span class="font-size-12">{{ capitalize($farm->descripcion) }}</span> <br>
            <span class="font-size-12">Desde: {{ $filtros['fechaInicio'] }} - Hasta: {{ $filtros['fechaFin'] }}</span>
            <br>
            @if (isset($filtros['codigo']))
                @php
                    $codigos = explode(',', $filtros['codigo']);
                    $prods = \App\SIGH\Models\Facturacion\CatalogoBienInsumo::whereIn('Codigo', $codigos)->get();
                    $prods_text = $prods
                        ->map(function ($item) {
                            return '(' . $item->Codigo . ') ' . $item->Nombre;
                        })
                        ->implode(', ');
                @endphp
                <span class="font-size-12">Producto: {{ capitalize($prods_text) }} </span>
            @endif
            <br>
        </td>
    </tr>
</table>
<table width="100%">
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>N°Mov</th>
            <th>Ingreso</th>
            <th>Salida</th>
            <th>Saldos</th>
            <th>Concepto</th>
            <th>Operación</th>
            <th>Doc.Origen</th>
            <th>Documento</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Paciente</th>
            <th>Prescriptor</th>
            <th>servicioIngreso</th>
            <th>Lote</th>
            <th>F.Venc.</th>
            <th>Cuenta</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td colspan="2">{{ '<<SALDOS>>' }}</td>
            <td colspan="2">{{ $saldos }}</td>
            <td>{{ $saldos }}</td>
            <td colspan="11"></td>
        </tr>
        @foreach ($resources['records'] as $record)
            @php
                if ($record['MovTipo'] == 'E') {
                    $saldos += $record['Cantidad'];
                    $ingreso += $record['Cantidad'];
                } else {
                    $saldos -= $record['Cantidad'];
                    $salida += $record['Cantidad'];
                }
                $class = $saldos < 0 ? 'error-row red--text' : 'black--text';
            @endphp
            <tr class="{{ $class }}">
                <td>{{ $record['FechaCreacion'] }}</td>
                <td>{{ $record['MovTipo'] }}</td>
                <td>{{ $record['MovNumero'] }}</td>
                <td>{{ $record['MovTipo'] == 'E' ? $record['Cantidad'] : null }}</td>
                <td>{{ $record['MovTipo'] == 'S' ? $record['Cantidad'] : null }}</td>
                <td>{{ $saldos }}</td>
                <td>{{ $record['TipoConcepto'] }}</td>
                <td>{{ $record['TipoOperacion'] }}</td>
                <td>{{ $record['DocumentoNumeroOrigen'] . ' (' . $record['DocumentoOrigenAbr'] . ')' }}</td>
                <td>{{ $record['DocumentoNumero'] . ' (' . $record['DocumentoAbr'] . ')' }}</td>
                <td>{{ $record['Origen'] }}</td>
                <td>{{ $record['Destino'] }}</td>
                <td>{{ $record['Paciente'] }}</td>
                <td>{{ $record['Prescriptor'] }}</td>
                <td>{{ $record['ServicioIngreso'] }}</td>
                <td>{{ $record['Lote'] }}</td>
                <td>{{ $record['FechaVencimiento'] ? \Carbon\Carbon::parse($record['FechaVencimiento'])->format('d-m-Y') : null }}
                <td>{{ $record['IdCuentaAtencion'] }}</td>
        @endforeach
        <tr>
            <th colspan="3">
            </th>
            <th style="font-weight: bold;">
                {{ $ingreso }}
            </th>
            <th style="font-weight: bold;">
                {{ $salida }}
            </th>
            <th colspan="12">
            </th>
        </tr>
        <tr>
            <th colspan="17" style="font-weight: bold;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>

<style>
    table th {
        border: 1px solid #ddd;
        font-weight: bold;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 2px;
        text-align: center;
        font-size: 10px;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr.error-row {
        background-color: #ffcccc;
    }
</style>
