<!DOCTYPE html>
<html>
@php($detalles = $document->getDetalles())
@php($resource = needle($document->toResource()))

<body>
    @if ($document->IdEstadoComprobante != 4)
        <span class="stamp">Declined</span>
    @endif
    @include('pdf.common.header_ticket')
    <table width="100%">
        <tr>
            <td class="text-center">
                <span class="font-size-10">{{ $document->TipoComprobanteText }}</span> <br>
                <strong class="font-size-12">{{ $resource->NroSerie }}-{{ $resource->NroDocumento }}</strong> <br>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td colspan="2">
                <span class="font-size-9">F.H.EMISIÓN:
                    {{ date('d-m-Y h:i A', strtotime($resource->FechaCobranza)) }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="font-size-9">CLIENTE: {{ $resource->paciente_text ?? $resource->RazonSocial }}</span>
            </td>
        </tr>
        @if ($resource->paciente_text)
            <tr>
                <td>
                    <span class="font-size-9">N°H.C: {{ $resource->NroHistoriaClinica }}</span>
                </td>
                <td>
                    <span class="font-size-9">N°CUENTA: {{ $resource->IdCuentaAtencion }}</span>
                </td>
            </tr>
        @endif
    </table>

    <table width="100%" style="page-break-inside: auto!important;" class="no-collapse">
        <thead>
            <tr>
                <td class="text-center font-size-9 border-bottom border-top">CANT</td>
                <td class="pl-2 font-size-9 border-bottom border-top">CONCEPTO</td>
                <td class="text-center font-size-9 border-bottom border-top">P.UNIT</td>
                <td class="text-center font-size-9 border-bottom border-top">IMPORTE</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($detalles as $detalle)
                <tr>
                    @php($detalle = needle($detalle))
                    <td class="style-detalles align-top text-center">{{ $detalle->Cantidad ?? $detalle->cantidad }}</td>
                    <td class="style-detalles">{{ $detalle->NombreProducto }}</td>
                    <td class="style-detalles align-top">{{ formatMoney($detalle->PrecioUnitario) }}</td>
                    <td class="text-center style-detalles align-top">
                        {{ formatMoney($detalle->Importe ?? $detalle->totalPorPagar) }}</td>
                </tr>
            @endforeach

        </tbody>
        <tbody>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-top">SUBTOTAL</td>
                <td class="text-center font-size-9 border-top">{{ $resource->SubTotal }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">IGV</td>
                <td class="text-center font-size-9">{{ $resource->IGV }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">Adelantos</td>
                <td class="text-center font-size-9">{{ $resource->Adelantos }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-bottom">Exoneraciones</td>
                <td class="text-center font-size-9 border-bottom">{{ $resource->Exoneraciones }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">TOTAL</td>
                <td class="text-center font-size-9">S/ {{ $resource->Total }}</td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <td colspan="4" class="text-center font-size-9 border-top">SON:
                    {{ formatMoneyToLetter(sunatMoney($resource->Total)) }} SOLES</td>
            </tr>
        </tbody>
    </table>

    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="font-size-9">CAJERO(A): {{ $resource->cajero_text }}</td>
            </tr>
            <tr>
                <td class="font-size-9">CAJA: {{ $resource->caja_text }}</td>
            </tr>
            <tr>
                <td class="text-center pt-20">
                    <img src={{ 'data:image/png;base64,' . DNS2D::getBarcodePNG($document->getQRInformation(), 'QRCODE') }}
                        alt="QRCODE" width="150" height="150" style="vertical-align:bottom" />
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">CODÍGO HASH: {{ hash('ripemd160', $document->getQRInformation()) }}
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9  pt-20">Representación impresa de la boleta de venta electrónica</td>
            </tr>
            <tr>
                <td class="text-center font-size-9">Autorizado mediante Resolución de Intendencia N° 000128-2021/SUNAT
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

    .stamp {
        font-size: 3rem;
        font-weight: 700;
        padding: 0.25rem 1rem;
        text-transform: uppercase;
        color: #D23 !important;
        border: 0.5rem double #D23 !important;
        transform: rotate(3deg) !important;
        -webkit-mask-position: 2rem 3rem !important;
        font-size: 2rem !important;
        -webkit-mask-image: url('/img/grunge.png');
        position: fixed;
        top: 50%;
        left: 45%;
        /* bring your own prefixes */
        transform: translate(-50%, -50%);
    }
</style>

</html>
