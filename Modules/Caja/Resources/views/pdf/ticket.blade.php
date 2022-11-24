<!DOCTYPE html>
<html>
@php($headerPage = getDatosEncabezadoPdf())
@php($detalles = $document->getDetalles())
@php($resource = needle($document->toResource()))
<body>
    <table width="100%">
        <tr>
            <td class="text-center">
                <img src="{{ asset('img/hosp-svg.jpg') }}" alt='Logo' width="150"><br>
                <strong class="font-size-12">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                <span class="font-size-9">RUC: {{ $headerPage->ruc }}</span> <br>
                <span class="font-size-9">CENTRAL TELF: {{ $headerPage->telefono }}</span> <br>
                <span class="font-size-8">{{ $headerPage->direccion }}</span> <br>
                <span class="font-size-10">{{$document->TipoComprobanteText}}</span> <br>
                <strong class="font-size-12">{{ $resource->NroSerie }}-{{ $resource->NroDocumento }}</strong> <br>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="55%">
                <span>FECHA: {{ date('d-m-Y', strtotime($resource->FechaCobranza)) }}</span>
            </td>
            <td>
                <span>HORA: {{ date('h:i A', strtotime($resource->FechaCobranza)) }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span>RAZ.SOC: {{ $resource->RazonSocial }}</span>
            </td>
        </tr>
        @if (isset($resource->IdCuentaAtencion))
            <tr>
                <td>
                    <span>N°H.C: {{ $resource->NroHistoriaClinica }}</span>
                </td>
                <td>
                    <span>N°CUENTA: {{ $resource->IdCuentaAtencion }}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span>PACIENTE: {{ $resource->paciente_text }}</span>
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
                    <img src={{ 'data:image/png;base64,' . DNS2D::getBarcodePNG($document->getQRInformation(), 'QRCODE') }} alt="QRCODE"
                        width="80" height="80" style="vertical-align:bottom" />
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">CODÍGO HASH: {{hash('ripemd160', $document->getQRInformation())}}</td>
            </tr>
            <tr>
                <td class="text-center font-size-9  pt-20">Representación impresa de la boleta de venta electrónica</td>
            </tr>
            <tr>
                <td class="text-center font-size-9">Autorizado mediante Resolución de Intendencia N° 000128-2021/SUNAT</td>
            </tr>
        </tbody>
    </table>

</body>
<style>
    .style-detalles {
        font-size: 10px;
    }

    span {
        font-size: 10px;
    }
</style>

</html>
