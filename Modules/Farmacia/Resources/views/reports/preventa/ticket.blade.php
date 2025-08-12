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
                <strong class="font-size-15">
                    PREVENTA N°:{{ $preventa->idPreventa }}F</strong> <br>
            </td>
        </tr>
    </table>
    <div class="font-size-9">
        <span>ALM.ORIGEN:</span>
        {{ '(' . $preventa->almacen->codigoSISMED . ') ' . $preventa->almacen->descripcion }}
        <br>
        @if ($preventa->idPreVenta > 0)
            <span>PREVENTA:</span>
            {{ $preventa->idPreVenta }}
            <br>
        @endif
        @if ($preventa->paciente)
            <span>PACIENTE:</span>
            {{ implode(' ', [$preventa->paciente->NroHistoriaClinica, $preventa->paciente->NombreCompleto]) }}
            <br>
        @endif
        <span>VENDEDOR:</span>
        {{ $preventa->usuario->FullName }}
        <br>
        @if ($preventa->atencion)
            <span>CUENTA:</span>
            {{ $preventa->atencion->IdCuentaAtencion . ' - ' . $preventa->atencion->InfoText }}
            <br>
        @endif
        <span>FECHA MOV:</span>
        {{ $preventa->FechaCreacion->format('Y-m-d'). ' ' . $preventa->HoraCreacion }}
        <br>
    </div>

    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse">
        <thead>
            <tr>
                <th colspan="2" class="text-left border-bottom border-top">PRODUCTO</th>
                <th class="text-center border-bottom border-top" width="10%">UM</th>
                <th class="text-center border-bottom border-top" width="13%">CANT</th>
                <th class="text-center border-bottom border-top" width="13%">P.UNIT</th>
                <th class="text-right border-bottom border-top" width="13%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($preventa->detalles as $detalle)
                <tr>
                    <td class="style-detalles text-left" width="13%">{{ $detalle->bien->Codigo }}</td>
                    <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                    <td class="style-detalles align-top text-center">
                        {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                    </td>
                    <td class="style-detalles align-top text-center">{{ $detalle->Cantidad }}</td>
                    <td class="style-detalles align-top text-center">{{ formatMoney($detalle->Precio) }}</td>
                    <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->Importe) }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="style-detalles  align-top text-left border-top" colspan="2">
                    TOTAL:
                </td>
                <td colspan="4" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($preventa->detalles->sum('Importe')) }}
                </td>
            </tr>
        </tbody>
    </table>
    @if ($preventa->DatosAdicionales->Id)
        <div class="mt-2" style="font-size: .8rem" >
            Recibido por:</strong><br>
            DNI: {{ $preventa->DatosAdicionales->NroDocumento }}<br>
            Apellidos y Nombre: {{ capitalize($preventa->DatosAdicionales->ApellidosNombre) }}<br>
            Dirección: {{ capitalize($preventa->DatosAdicionales->Direccion) }}
        </div>
    @endif
    <div class="mt-2">
        Impreso:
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
        font-size: 8px;
    }
</style>

</html>
