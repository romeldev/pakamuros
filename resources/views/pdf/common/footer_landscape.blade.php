<html>
@php
    $headerPage = getDatosEncabezadoPdf();
    $logoHospital = logoHospital('base64');
@endphp
<body>
<header>
    <table width="100%">
        <tr class="">
            <td width="15%" rowspan="3" class="border-top">
                @if ($logoHospital)
                    <img src="{{ $logoHospital }}" alt="Logo" style="width: 65px; height: 60px;">
                @endif
            </td>
            <td width="70%" class="text-center border-top">
                <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                <span class="">{{ $headerPage->direccion }}</span> <br>
            </td>
            <td width="15%" class="border-top mr-0">
                <span>{{ date('d-m-Y') }}</span> <br>
                <span>{{ date('H:i A') }}</span> <br>
                <span>{PAGENO} de {nbpg}</span>
            </td>
        </tr>
    </table>
</header>

</body>
