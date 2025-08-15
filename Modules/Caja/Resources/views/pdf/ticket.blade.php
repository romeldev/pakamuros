<!DOCTYPE html>
<html>
@php($detalles = $document->DetallesView)
@php($resource = needle($document->toResource()))

<body>
    @if ($document->IdEstadoComprobante != 4)
        <watermarktext content="{{ $resource->estadoComprobante_text }}" alpha="0.5" />
    @endif
    @include('pdf.common.header_ticket')
    <table width="100%">
        <tr>
            <td class="text-center">
                <strong><span class="font-size-10">{{ $document->TipoComprobanteText }}</span></strong> <br>
                <strong class="font-size-12">{{ $resource->NroSerie }}-{{ $resource->NroDocumento }}</strong> <br>
            </td>
        </tr>
    </table>
    <hr class="line" style="margin: 4px">
    <div>
        <span class="font-size-11">
            F.EMISIÓN: {{ date('d-m-Y', strtotime($resource->FechaCobranza)) }}
            HORA: {{ date('h:i A', strtotime($resource->FechaCobranza)) }}
        </span><br>
        <span class="font-size-11">
            {{ $resource->tipo_doc_receptor }}:
            {{ $resource->nro_doc_receptor }}
        </span><br>
        <span class="font-size-11">
            CLIENTE: {{ capitalize($resource->razon_social_receptor) }}
        </span><br>
        <span class="font-size-11">
            PACIENTE: {{ capitalize($resource->paciente_text ?? $resource->RazonSocial) }}
        </span><br>
        @if ($resource->paciente_text)
            <span class="font-size-11">
                N°ARCHIVO: {{ $resource->NroHistoriaClinica }}
            </span><br>
            <span class="font-size-11">
                N°CUENTA: {{ $resource->IdCuentaAtencion }}
            </span><br>
        @endif
    </div>
    <table width="100%" style="page-break-inside: auto!important;" class="no-collapse">
        <thead>
            <tr>
                <td class="text-left font-size-9 border-bottom border-top" width="10%">CANT</td>
                <td class="font-size-9 border-bottom border-top text-left">CONCEPTO</td>
                <td class="text-left font-size-9 border-bottom border-top" width="15%">P. UNIT</td>
                <td class="text-left font-size-9 border-bottom border-top" width="20%">IMPORTE</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($detalles as $detalle)
                <tr>
                    @php($detalle = needle($detalle))
                    <td class="style-detalles align-top text-left">{{ $detalle->Cantidad }}
                    </td>
                    <td class="style-detalles text-left">({{ $detalle->Codigo }}) - {{ Str::limit($detalle->Nombre, 60, '...') }}</td>
                    <td class="style-detalles align-top text-left">{{ formatMoney($detalle->PrecioUnitario) }}</td>
                    <td class="text-left style-detalles align-top">{{ formatMoney($detalle->Total) }}</td>
                </tr>
            @endforeach

        </tbody>
        <tbody>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-top pr-2">SUBTOTAL</td>
                <td class="text-left font-size-9 border-top">{{ $resource->SubTotal }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">IGV</td>
                <td class="text-left font-size-9">{{ $resource->IGV }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">Adelantos</td>
                <td class="text-left font-size-9">{{ $resource->Adelantos }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-bottom pr-2">Exoneraciones</td>
                <td class="text-left font-size-9 border-bottom">{{ $resource->Exoneraciones }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">TOTAL</td>
                <td class="text-left font-size-9">S/ {{ $resource->Total }}</td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <td colspan="4" class="text-center font-size-9 border-top">SON:
                    {{ formatMoneyToLetter(formatMoney($resource->Total)) }} SOLES</td>
            </tr>
        </tbody>
    </table>

    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="font-size-9">Cajero(a): {{ $resource->cajero_nombre }}</td>
            </tr>
            <tr>
                <td class="font-size-9">Caja: {{ $resource->caja_text }}</td>
            </tr>
            <tr>
                <td>
                    <span class="ml-2">
                        @if ($resource->IdPreventa && $resource->idFarmacia)
                            PV: {{ $resource->IdPreventa }}F
                        @endif
                        @if ($resource->IdOrdenPago)
                            OP: {{ $resource->IdOrdenPago }}
                        @endif
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="font-size-9">
                    Observaciones: {{ $document->Observaciones }}
                </td>
            </tr>
        </tbody>
    </table>
    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="text-center pt-20">
                    <img src={{ 'data:image/png;base64,' . DNS2D::getBarcodePNG($document->getQRInformation(), 'QRCODE') }}
                        alt="QRCODE" width="150" height="150" style="vertical-align:bottom" />
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">CODÍGO HASH:
                    {{ hash('ripemd160', $document->getQRInformation()) }}
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9  pt-20">Representación impresa de la boleta de venta electrónica
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">Autorizado mediante Resolución de Intendencia N°
                    000128-2021/SUNAT
                </td>
            </tr>
        </tbody>
    </table>
</body>
<style>
    .style-detalles {
        font-size: 9px;
    }

    span {
        font-size: 9px;
    }
</style>

</html>
