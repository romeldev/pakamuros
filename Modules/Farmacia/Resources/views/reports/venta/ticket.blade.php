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
                <strong class="font-size-15">{{ $tipoComprobante->Descripcion }}:
                    {{ $venta->movimiento->DocumentoNumero }}</strong> <br>
            </td>
        </tr>
    </table>
    <div class="font-size-9">
        <span>ALM.ORIGEN:</span>
        {{ '(' . $venta->movimiento->origen->codigoSISMED . ') ' . $venta->movimiento->origen->descripcion }}
        <br>
        @if ($venta->idPreVenta > 0)
            <span>PREVENTA:</span>
            {{ $venta->idPreVenta }}
            <br>
        @endif
        @if ($venta->paciente)
            <span>PACIENTE:</span>
            {{ implode(' ', [$venta->paciente->NroHistoriaClinica, $venta->paciente->FullName]) }}
            <br>
        @endif
        @if ($venta->diagnostico)
            <span>DIAGNOSTICO:</span>
            {{ implode(' ', ['(' . $venta->diagnostico->CodigoCIE10 . ')', $venta->diagnostico->Descripcion]) }}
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
    </table>
    <div class="mt-5">
        IMPRESO:
        {{ getUserAuth()->ApellidosNombres ?? '' }}
    </div>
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
