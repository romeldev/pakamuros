<!DOCTYPE html>
<html>
@php($headerPage = getDatosEncabezadoPdf())
@php($document = needle($document))

<body>
    <table width="100%">
        <tr>
            <td class="text-center">
                <img src="{{ asset('img/hosp-svg.jpg') }}" alt='Logo' width="150"><br>
                <strong class="font-size-12">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                <span class="font-size-10">RUC: {{ $headerPage->ruc }} TELF: {{ $headerPage->telefono }}</span> <br>
                <span class="font-size-10">{{ $headerPage->direccion }}</span> <br>
                <strong class="font-size-12">TICKET DE CAJA</strong> <br>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="60%">
                <span>FECHA: {{ date('d-m-Y') }}</span>
            </td>
            <td>
                <span>HORA: {{ date('H:i A') }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span>N°H.C: {{ $document->NroHistoriaClinica }}</span>
            </td>
            <td>
                <span>N°CUENTA: {{ $document->IdCuentaAtencion }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span>PACIENTE: {{ $document->paciente_text }}</span>
            </td>
        </tr>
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
                    <td class="style-detalles align-top">{{ $detalle->Cantidad ?? $detalle->cantidad }}</td>
                    <td class="style-detalles">{{ $detalle->NombreProducto }}</td>
                    <td class="style-detalles align-top">{{formatMoney( $detalle->PrecioUnitario )}}</td>
                    <td class="text-center style-detalles align-top">{{formatMoney( $detalle->Importe ?? $detalle->totalPorPagar )}}</td>
                </tr>
            @endforeach
        </tbody>
        <tbody>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-top">SUBTOTAL</td>
                <td class="text-center font-size-9 border-top">{{ $document->SubTotal }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">IGV</td>
                <td class="text-center font-size-9">{{ $document->IGV }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">Adelantos</td>
                <td class="text-center font-size-9">{{ $document->Adelantos }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-bottom">Exoneraciones</td>
                <td class="text-center font-size-9 border-bottom">{{ $document->Exoneraciones }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9">TOTAL</td>
                <td class="text-center font-size-9">S/.{{ $document->Total }}</td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <td colspan="4" class="text-center font-size-9 border-top">SON: {{ formatMoneyToLetter(sunatMoney($document->Total))}} NUEVOS SOLES</td>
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
