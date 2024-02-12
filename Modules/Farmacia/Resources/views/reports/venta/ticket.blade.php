<!DOCTYPE html>
<html>

<body>
    {{-- @if ($document->IdEstadoComprobante != 4)
        <watermarktext content="{{ $resource->estadoComprobante_text }}" alpha="0.5" />
    @endif --}}
    @include('pdf.common.header_ticket')
    <table width="100%">
        <tr>
            <td class="text-center">
                <span class="font-size-10">{{ $tipoComprobante->Descripcion }}</span> <br>
                <strong class="font-size-12">{{ $venta->movimiento->DocumentoNumero }}</strong> <br>
            </td>
        </tr>
    </table>
    <div class="font-size-9">
        <span>ALM.ORIGEN:</span>
        {{ '(' . $venta->movimiento->origen->codigoSISMED . ') ' . $venta->movimiento->origen->descripcion }}
        <br>
        <span>PREVENTA:</span>
        {{ $venta->idPreVenta }}
        <br>
        @if ($venta->paciente)
            <span>PACIENTE:</span>
            {{ implode(' ', [$venta->paciente->NroHistoriaClinica, $venta->paciente->FullName]) }}
            <br>
        @endif
        <span>VENDEDOR:</span>
        {{ $venta->movimiento->empleado->FullName }}
        <br>
        <span>N°MOVIMIENTO:</span>
        {{ $venta->movNumero }}
        <br>
        @if ($venta->atencion)
            <span>CUENTA:</span>
            {{ $venta->atencion->IdCuentaAtencion . ' - ' . $venta->atencion->InfoText }}
            <br>
        @endif
        <span>FECHA MOV:</span>
        {{ $venta->movimiento->fechaCreacion }}
        <br>
    </div>

    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse">
        <thead>
            <tr>
                <th class="text-left border-bottom border-top">PRODUCTO</th>
                <th class="text-center border-bottom border-top" width="10%">UM</th>
                <th class="text-center border-bottom border-top" width="10%">CANT</th>
                <th class="text-center border-bottom border-top" width="13%">P.UNIT</th>
                <th class="text-right border-bottom border-top" width="13%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $detalle)
                <tr>
                    <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                    <td class="style-detalles align-top text-center">
                        {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                    </td>
                    <td class="style-detalles align-top text-center">{{ $detalle->cantidad }}</td>
                    <td class="style-detalles align-top text-center">{{ formatMoney($detalle->precio) }}</td>
                    <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->total) }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="style-detalles  align-top text-left border-top">
                    TOTAL:
                </td>
                <td colspan="4" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($venta->detalles->sum('total')) }}
                </td>
            </tr>
        </tbody>
        {{-- <tbody>
            <tr>
                <td colspan="3" class="text-right border-top pr-2">SUBTOTAL</td>
                <td class="text-left border-top">{{ $resource->SubTotal }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right pr-2">IGV</td>
                <td class="text-left">{{ $resource->IGV }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right pr-2">Adelantos</td>
                <td class="text-left">{{ $resource->Adelantos }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right border-bottom pr-2">Exoneraciones</td>
                <td class="text-left border-bottom">{{ $resource->Exoneraciones }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right pr-2">TOTAL</td>
                <td class="text-left">S/ {{ $resource->Total }}</td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <td colspan="4" class="text-center border-top">SON:
                    {{ formatMoneyToLetter(sunatMoney($resource->Total)) }} SOLES</td>
            </tr>
        </tbody> --}}
    </table>
</body>
<style>
    .style-detalles {
        font-size: 9px;
    }

    span {
        font-size: 10px;
    }

    .font-size-9 {
        font-size: 9px;
    }

    th {
        font-size: 9px;
    }
</style>

</html>
