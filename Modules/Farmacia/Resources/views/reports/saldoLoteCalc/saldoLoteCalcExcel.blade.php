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
    $farm = \App\SIGH\Models\Common\FarmAlmacen::find($filtros['almacenId']);
@endphp
<table width="100%">
    <tr>
        <td class="text-center" colspan="8">
            <strong><span class="font-size-10">SALDO DE FARMACIA POR LOTES CALCULADOS</span></strong> <br>
            @if ($farm)
                <span class="font-size-12">{{ capitalize($farm->descripcion) }}</span> <br>
            @endif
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
            <th>Almacen</th>
            <th>Codigo</th>
            <th>Insumo</th>
            <th>Lote</th>
            <th>TipoSalida</th>
            {{-- <th>saldoLoteCalcExcel</th> --}}
            <th>Ingreso</th>
            <th>Egreso</th>
            <th>Saldo</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            <tr>
                <td>{{ $record['Almacen'] }}</td>
                <td>{{ $record['Codigo'] }}</td>
                <td>{{ $record['Insumo'] }}</td>
                <td>{{ $record['Lote'] }}</td>
                <td>{{ $record['TipoSalida'] }}</td>
                {{-- <td>{{ $record['saldoLoteCalcExcel'] }}</td> --}}
                <td>{{ $record['Ingreso'] }}</td>
                <td>{{ $record['Egreso'] }}</td>
                <td>{{ $record['Saldo'] }}</td>
        @endforeach
        <tr>
            <th colspan="8" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
