<html>

<body>
{{--<header>--}}
{{--    <table width="100%">--}}
{{--        <tr class="">--}}
{{--            <td width="15%" rowspan="3" class="border-bottom">--}}
{{--                <img src="{{ asset('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 40px;">--}}
{{--            </td>--}}
{{--            <td width="70%" class="text-center border-bottom">--}}
{{--                <strong class="title">{{ $datosEncabezadoPdf->nombre_establecimiento }}</strong> <br>--}}
{{--                <span class="">RUC: {{ $datosEncabezadoPdf->ruc }}</span> <br>--}}
{{--                <span class="">{{ $datosEncabezadoPdf->direccion }}</span> <br>--}}
{{--            </td>--}}
{{--            <td width="15%" class="border-bottom mr-0">--}}
{{--                <span>{{ date('d-m-Y') }}</span> <br>--}}
{{--                <span>{{ date('H:i A') }}</span> <br>--}}
{{--                <span>{PAGENO} de {nbpg}</span>--}}
{{--            </td>--}}
{{--        </tr>--}}
{{--    </table>--}}
{{--</header>--}}

{{-- Cabecera del reporte --}}
<table width="100%">
    <tr>
        <td width="100%" class="text-center">
            <span class="title">REPORTE DE CONSUMO POR PACIENTE (POR MEDICAMENTO Y DIAGNÓSTICO)</span> <br>
            <span>Filtro: {{ $datosCabeceraReporte->filtro }}</span> <br>
            <span>Paciente: {!! $datosCabeceraReporte->paciente  !!} </span> <br>
            <span><strong>MES: {{ $mesDescripcion }}</strong></span>
        </td>
    </tr>
</table>

{{-- Tabla del reporte--}}
<table width="100%" class="mt-2">

    {{-- Tabla del reporte de consumo: Cabecera --}}
    <thead>
    <tr>
        @foreach($datosEncabezadoConsumo as $encabezado)
            <th style="border: 1px solid #000000; background: lightgrey">{{ $encabezado["text"] }}</th>
        @endforeach
    </tr>
    </thead>

    {{-- Tabla del reporte de consumo: Cuerpo --}}
    @php($sumPrecioTotal = 0)
    <tbody>
    @foreach($listadoConsumo as $row)
        <tr>
            @foreach($datosEncabezadoConsumo as $encabezado)
                @if(in_array($encabezado["value"], ["precio", "cantidad_total", "precio_total"]))
                    <td style="border: 1px solid #000000" width="50px" class="text-right">
                        {{ $row->{$encabezado["value"]} }}
                    </td>
                @elseif(in_array($encabezado["value"], ["codigo","cod_diagnostico"]))
                    <td style="border: 1px solid #000000" width="50px" class="text-center">
                        {{ $row->{$encabezado["value"]} }}
                    </td>
                @elseif($encabezado["value"] == "denominacion")
                    <td style="border: 1px solid #000000">
                        {{ $row->{$encabezado["value"]} }}
                    </td>
                @elseif($encabezado["value"] == "diagnostico")
                    <td style="border: 1px solid #000000" width="">
                        {{ \Illuminate\Support\Str::limit($row->{$encabezado["value"]}, 30) }}
                    </td>
                @else
                    <td style="border: 1px solid #000000" width="22px" class="text-right">
                        {{ $row->{$encabezado["value"]} }}
                    </td>
                @endif
            @endforeach
                {{-- Calculo de sumarizacion --}}
                @php($sumPrecioTotal += $row->precio_total)
        </tr>
    @endforeach
    <tr style="background: lightgrey; border: 1px solid #000000">
        <td colspan="{{ count($datosEncabezadoConsumo) - 2 }}" class="text-center">
            <strong>TOTAL</strong>
        </td>
        <td colspan="2" class="text-center">
            <strong>S/ {{ $sumPrecioTotal }}</strong>
        </td>
    </tr>
    </tbody>
</table>

</body>

</html>
