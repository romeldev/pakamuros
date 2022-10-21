<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
@php
$items = $resources['detalles'];
$filtrosTexto = $resources['filtrosTexto'];
@endphp
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">REPORTE DE SALDO DE ALMACEN
                (GENERAL)</th>
        </tr>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">FILTROS: {{ $filtrosTexto }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->Nombres }} {{ Auth::user()->ApellidoPaterno }} {{ Auth::user()->ApellidoMaterno }} :::
                {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Farmacia</th>
            <th style="font-weight: bold;">CÓDIGO</th>
            <th style="font-weight: bold;">LOTE</th>
            <th style="font-weight: bold;">F.VENC.</th>
            <th style="font-weight: bold;">PRODUCTO</th>
            <th style="font-weight: bold;">FORMA_FARMACEUTICA</th>
            <th style="font-weight: bold;">STOCK MÍNIMO</th>
            <th style="font-weight: bold;">CANTIDAD</th>
            <th style="font-weight: bold;">PRECIO</th>
            <th style="font-weight: bold;">TOTAL</th>
            <th style="font-weight: bold;">TIPO SALIDA</th>
            <th style="font-weight: bold;">TIPO TOTAL</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
            @php
                $cant = 0;
                $total = 0;
            @endphp
            @foreach ($item as $detalle)
                @php
                    $cant += $detalle->Cantidad;
                    $subTotal = $detalle->Cantidad * $detalle->Precio;
                    $total += $subTotal;
                @endphp
                <tr>
                    <td>{{ $detalle->Almacen }}</td>
                    <td>{{ $detalle->Codigo }}</td>
                    <td>{{ $detalle->Lote }}</td>
                    <td>{{ $detalle->FechaVencimiento }}</td>
                    <td>{{ $detalle->Nombre }}</td>
                    <td>{{ $detalle->FormaFarmaceutica }}</td>
                    <td>{{ $detalle->StockMinimo }}</td>
                    <td>{{ $detalle->Cantidad }}</td>
                    <td>{{ $detalle->PrecioDistribucion }}</td>
                    <td>{{ $subTotal }}</td>
                    <td>{{ $detalle->IdTipoSalidaBienInsumo == 1 ? 'VENTA' : 'INTERSAN' }}</td>
                    <td>SUBTOTAL</td>
                </tr>
            @endforeach
            <tr>
                <td>{{ $detalle->Almacen }}</td>
                <td>{{ $detalle->Codigo }}</td>
                <td>-</td>
                <td>-</td>
                <td>{{ $detalle->Nombre }}</td>
                <td>{{ $detalle->FormaFarmaceutica }}</td>
                <td>{{ $detalle->StockMinimo }}</td>
                <td>{{ $cant }}</td>
                <td>{{ $detalle->PrecioDistribucion }}</td>
                <td>{{ $total }}</td>
                <td>{{ $detalle->IdTipoSalidaBienInsumo == 1 ? 'VENTA' : 'INTERSAN' }}</td>
                <td>TOTAL</td>
            </tr>
        @endforeach
    </tbody>
</table>
