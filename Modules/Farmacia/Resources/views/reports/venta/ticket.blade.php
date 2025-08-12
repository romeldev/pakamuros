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
        <span>Fecha:</span>
        {{ $venta->movimiento->fechaCreacion->format('d/m/Y h:i A') }}
        <br>
        {{ '(' . $venta->movimiento->origen->codigoSISMED . ') ' . capitalize($venta->movimiento->origen->descripcion) }}
        <br>
        <span>N°Mov:</span>
        {{ $venta->movNumero }}
        <br>
        @if ($venta->idPreVenta > 0)
            <span>Preventa:</span>
            {{ $venta->idPreVenta }}
            <br>
        @endif
        @if ($venta->paciente)
            <hr class="line" style="margin: 4px">
            <strong>
                <span>N°Arhivo:</span>
                {{ $venta->paciente->NroHistoriaClinica }}
            </strong>
            <br>
            <span>Paciente:</span>
            {{ capitalize($venta->paciente->FullName) }}
            <br>
            <span>N°Historia:</span>
            {{ $venta->paciente->NroDocumento }}
            <br>
        @endif
        @if ($venta->atencion)
            <span>N°Cuenta:</span>
            {{ $venta->atencion->IdCuentaAtencion }}
            <br>
            {{ $venta->atencion->InfoText }}
            <br>
        @endif
        @if ($venta->diagnostico)
            <span>Dx:</span>
            {{ implode(' ', ['(' . $venta->diagnostico->CodigoCIE10 . ')', $venta->diagnostico->Descripcion]) }}
            <br>
        @endif

    </div>
    <table width="100%" class="no-collapse">
        <thead>
            <tr>
                <th class="text-left border-bottom border-top" colspan="2">PRODUCTO</th>
                <th class="text-center border-bottom border-top" width="12%">CANT</th>
                <th class="text-center border-bottom border-top" width="15%">P.UNIT</th>
                <th class="text-right border-bottom border-top" width="15%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $detalle)
                <tr>
                    <td class="style-detalles align-top text-left custom-text" width="18%">({{ $detalle->bien->Codigo }})</td>
                    <td class="style-detalles text-left">{{ $detalle->bien->Nombre }} Lote: {{ $detalle->Lote }}</td>
                    <td class="style-detalles align-top text-center custom-text">{{ $detalle->cantidad }}</td>
                    <td class="style-detalles align-top text-center custom-text">{{ formatMoney($detalle->precio) }}</td>
                    <td class="style-detalles  align-top text-right custom-text">{{ formatMoney($detalle->total) }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="style-detalles  align-top text-left border-top" colspan="2">
                    TOTAL:
                </td>
                <td colspan="3" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($venta->detalles->sum('total')) }}
                </td>
            </tr>
        </tbody>
    </table>
     @if ($venta->DatosAdicionales->Id)
        <div class="mt-3" style="font-size: .8rem" >
            Recibido por:<br>
            DNI: {{ $venta->DatosAdicionales->NroDocumento }}<br>
            Apellidos y Nombre: {{ capitalize($venta->DatosAdicionales->ApellidosNombre) }}<br>
            Dirección: {{ capitalize($venta->DatosAdicionales->Direccion) }}
        </div>
    @endif
    <br>
    <div class="font-size-12">Creado Por:
        {{ capitalize($venta->movimiento->empleado->FullName) }}
    </div>
    <div class="font-size-12" style="margin-left: 54px">{{ $venta->movimiento->fechaCreacion->format('d/m/Y h:i A') }}
    </div>
    <div class="font-size-12">
        Impreso Por:
        {{ capitalize(getUserAuth()->ApellidosNombres ?? '') }}

    </div>
    <div class="font-size-12" style="margin-left: 54px">{{ now()->format('d/m/Y h:i A') }}</div>
</body>
<style>
    .style-detalles {
        font-size: 12px;
        font-family: 'MS Gothic'
    }

    .custom-text{
    }

    span {
        font-size: 12px;
    }

    .font-size-12 {
        font-size: 12px;
    }

    th {
        font-size: 9px;
    }
</style>

</html>
