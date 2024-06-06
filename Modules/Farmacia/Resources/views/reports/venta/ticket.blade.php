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
                <strong class="font-size-15">{{ $tipoComprobante->Descripcion }}<br>
                    {{ $venta->movimiento->DocumentoNumero }}</strong> <br>
            </td>
        </tr>
    </table>
    <hr class="line" style="margin: 4px">
    <div class="font-size-12" style="margin-bottom: 2px">
        <span>Fecha Movimiento:</span>
        {{ $venta->movimiento->fechaCreacion->format('d/m/Y h:i A')  }}
        <br>
        <span>Almacén Origen:</span>
        {{ '(' . $venta->movimiento->origen->codigoSISMED . ') ' . ucwords(mb_convert_case($venta->movimiento->origen->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        <br>
        @if ($venta->idPreVenta > 0)
            <span>Preventa:</span>
            {{ $venta->idPreVenta }}
            <br>
        @endif
        @if ($venta->paciente)
            <span>Paciente:</span>
            {{ implode(' ', [$venta->paciente->NroHistoriaClinica, ucwords(mb_convert_case($venta->paciente->FullName, MB_CASE_LOWER, "UTF-8"))]) }}
            <br>
        @endif
        @if ($venta->diagnostico)
            <span>Diagnóstico:</span>
            {{ implode(' ', ['(' . $venta->diagnostico->CodigoCIE10 . ')', $venta->diagnostico->Descripcion]) }}
            <br>
        @endif
        <span>N° Movimiento:</span>
        {{ $venta->movNumero }}
        <br>
        @if ($venta->atencion)
            <span>N° Cuenta:</span>
            {{ $venta->atencion->IdCuentaAtencion . ' - ' . $venta->atencion->InfoText }}
            <br>
        @endif

    </div>
    <table width="100%" class="no-collapse">
        <thead>
            <tr>
                <th class="text-left border-bottom border-top" colspan="2">PRODUCTO</th>
                <th class="text-center border-bottom border-top" width="10%">UM</th>
                <th class="text-center border-bottom border-top" width="13%">CANT</th>
                <th class="text-center border-bottom border-top" width="13%">P.UNIT</th>
                <th class="text-right border-bottom border-top" width="14%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $detalle)
                <tr>
                    <td class="style-detalles text-left">{{ $detalle->bien->Codigo }}</td>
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
                <td class="style-detalles  align-top text-left border-top" colspan="2">
                    TOTAL:
                </td>
                <td colspan="4" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($venta->detalles->sum('total')) }}
                </td>
            </tr>
        </tbody>
    </table>
    <br>
    <div class="font-size-12">Creado Por:
        {{ ucwords(mb_convert_case($venta->movimiento->empleado->FullName, MB_CASE_LOWER, "UTF-8")) }}
    </div>
    <div class="font-size-12" style="margin-left: 54px">{{ $venta->movimiento->fechaCreacion->format('d/m/Y h:i A') }}</div>
    <div class="font-size-12">
        Impreso Por:
        {{ ucwords(mb_convert_case(getUserAuth()->ApellidosNombres ?? '', MB_CASE_LOWER, "UTF-8")) }}

    </div>
    <div class="font-size-12" style="margin-left: 54px">{{ now()->format('d/m/Y h:i A') }}</div>
</body>
<style>
    .style-detalles {
        font-size: 11px;
    }

    span {
        font-size: 10px;
    }

    .font-size-12 {
        font-size: 12px;
    }

    th {
        font-size: 9px;
    }
</style>

</html>
