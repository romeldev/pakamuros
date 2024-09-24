<html>

<body>
<header>
    <table width="100%">
        <tr class="">
            <td width="15%" rowspan="3" class="border-bottom">
                {{-- <img src="{{ asset('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 40px;"> --}}
                <img src="{{imgInLine('img/hosp-svg.jpg')}}" alt="" style="width: 120px; height: 40px;">
            </td>
            <td width="70%" class="text-center border-bottom">
                <strong class="title">{{ $cabecera->nombre_establecimiento }}</strong> <br>
                <span class="">RUC: {{ $cabecera->ruc }}</span> <br>
                <span class="">{{ $cabecera->direccion }}</span> <br>
                <span class=""><strong><i>Reporte generado por:</i></strong> {{ $cabecera->usuario }}</span> <br>
            </td>
            <td width="15%" class="border-bottom mr-0">
                <span>{{ date('d-m-Y') }}</span> <br>
                <span>{{ date('H:i A') }}</span> <br>
                <span>{PAGENO} de {nbpg}</span>
            </td>
        </tr>
    </table>
</header>

</body>
