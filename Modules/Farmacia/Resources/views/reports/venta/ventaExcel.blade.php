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
{{-- @php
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
</table> --}}
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">N°Mov</th>
            <th style="font-weight: bold;">N°Comprobante</th>
            <th style="font-weight: bold;">Estado</th>
            <th style="font-weight: bold;">T.Finan.</th>
            <th style="font-weight: bold;">Cuenta</th>
            <th style="font-weight: bold;">Total</th>
            <th style="font-weight: bold;">Paciente</th>
            <th style="font-weight: bold;">Archivo</th>
            <th style="font-weight: bold;">IdPreventa</th>
            <th style="font-weight: bold;">Despacho</th>
            <th style="font-weight: bold;">Farmacia</th>
            <th style="font-weight: bold;">Fecha</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            <tr>
                <td>{{ $record['MovNumero'] }}</td>
                <td>{{ $record['DocumentoNumero'] }}</td>
                <td>{{ $record['Estado'] }}</td>
                <td>{{ $record['TipoFinanciamiento'] }}</td>
                <td>{{ $record['IdCuenta'] }}</td>
                <td>{{ $record['Total'] }}</td>
                <td>{{ $record['Paciente'] }}</td>
                <td>{{ $record['NroHistoriaClinica'] }}</td>
                <td>{{ $record['IdPreVenta'] }}</td>
                <td>{{ $record['Usuario'] }}</td>
                <td>{{ $record['FarmaciaOrigen'] }}</td>
                <td>{{ $record['FechaCreacion'] }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="13" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
