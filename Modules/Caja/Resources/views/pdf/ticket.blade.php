<!DOCTYPE html>
<html>
@php($headerPage = getDatosEncabezadoPdf())

<body>
    <table width="100%">
        <tr>
            <td class="text-center">
                <img src="{{ asset('img/hosp-svg.jpg') }}" alt='Logo' width="150"><br>
                <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                <span class="font-size-10">RUC: {{ $headerPage->ruc }}  TELF: {{ $headerPage->telefono }}</span> <br>
                <span class="font-size-10">{{ $headerPage->direccion }}</span> <br>
                <strong class="title">TICKET DE CAJA</strong> <br>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="60%">
                <span>FECHA: {{ date('d-m-Y')}}</span>
            </td>
            <td>
                <span>HORA: {{ date('H:i A')}}</span>
            </td>
        </tr>
        <tr>

        </tr>
    </table>
    <table width="100%" style="page-break-inside: auto!important;" class="no-collapse">
        <tbody>
            <tr>
                <td><b>Service Type</b></td>
                <td><b>Price</b></td>
            </tr>
            <tr>
                <td colspan="2">
                    <hr>
                </td>
            </tr>
            @for ($i = 0; $i < 30; $i++)
                <tr>
                    <td><b>Clean Cars {{ $i }}</b></td>
                    <td><b>15.7 USD</b></td>
                </tr>
            @endfor
        </tbody>

    </table>

</body>

</html>
