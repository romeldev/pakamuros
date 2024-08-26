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
    $total = 0;
@endphp
<table width="100%">
    <tr>
        <td class="text-center" colspan="11">
            <strong><span class="font-size-10">KARDEX DE FARMACIA</span></strong> <br>
            @if ($filtros['almacenId'])
                <span class="font-size-12">{{ capitalize($farm->descripcion) }}</span> <br>
            @endif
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
            <th style="font-weight: bold;">Almacen</th>
            <th style="font-weight: bold;">Codigo</th>
            <th style="font-weight: bold;">Producto</th>
            <th style="font-weight: bold;">Reg.Sanitario</th>
            <th style="font-weight: bold;">TipoSalida</th>
            <th style="font-weight: bold;">Lote</th>
            <th style="font-weight: bold;">Cantidad</th>
            <th style="font-weight: bold;">Precio</th>
            <th style="font-weight: bold;">Total</th>
            <th style="font-weight: bold;">DiasVigente</th>
            <th style="font-weight: bold;">F.Venc.</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            @php
                if ($record['TiempoVigencia'] == 0) {
                    ++$total;
                }
            @endphp
            <tr>
                <td>{{ $record['Almacen'] }}</td>
                <td>{{ $record['Codigo'] }}</td>
                <td>{{ $record['Producto'] }}</td>
                <td>{{ $record['RegistroSanitario'] }}</td>
                <td>{{ $record['TipoSalida'] }}</td>
                <td>{{ $record['Lote'] }}</td>
                <td>{{ $record['Cantidad'] }}</td>
                <td>{{ $record['Precio'] }}</td>
                <td>{{ $record['Total'] }}</td>
                <td>{{ $record['TiempoVigencia'] }}</td>
                <td>{{ $record['FechaVencimiento'] ? \Carbon\Carbon::parse($record['FechaVencimiento'])->format('d-m-Y') : null }}
                </td>
            </tr>
        @endforeach
        <tr>
            <th colspan="11" style="font-weight: bold;">
                TOTAL: {{ $total }}
            </th>
        </tr>
        <tr>
            <th colspan="11" style="font-weight: bold;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
