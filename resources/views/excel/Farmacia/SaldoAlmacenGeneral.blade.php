<!-- Styles -->
@php
    $tiposSalidas = \Modules\Farmacia\Models\TipoSalidaBienInsumo::get();
@endphp
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">REPORTE DE SALDO DE ALMACEN (GENERAL)</th>
        </tr>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">FILTROS: {{ $filtrosTexto }}</th>
        </tr>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} ::: {{\Carbon\Carbon::now()->format('d-m-Y H:i')}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">CÓDIGO</th>
            <th style="font-weight: bold;">PRODUCTO</th>
            <th style="font-weight: bold;">FORMA_FARMACEUTICA</th>
            <th style="font-weight: bold;">STOCK MÍNIMO</th>
            <th style="font-weight: bold;">CANTIDAD</th>
            <th style="font-weight: bold;">PRECIO</th>
            <th style="font-weight: bold;">TOTAL</th>
            <th style="font-weight: bold;">TIPO SALIDA</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detalles as $detalle)
            <tr>
                <td>{{ $detalle->Codigo }}</td>
                <td>{{ $detalle->Nombre }}</td>
                <td>{{ $detalle->FormaFarmaceutica }}</td>
                <td>{{ $detalle->StockMinimo }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td>{{ $detalle->PrecioDistribucion }}</td>
                <td>{{ $detalle->cantidad * $detalle->Precio }}</td>
                {{-- <td>{{ $detalle->IdTipoSalidaBienInsumo == 1?'VENTA':'INTERSAN' }}</td> --}}
                <td>{{ needle($tiposSalidas->where('idTipoSalidaBienInsumo', $detalle->IdTipoSalidaBienInsumo)->first())->tipo  }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
