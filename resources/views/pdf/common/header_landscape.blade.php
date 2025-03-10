<!DOCTYPE html>
<html>
    @php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };
    $nombre =  $getValue('NOMBRE');
    $ruc =  $getValue('RUC_EESS');
    $direccion =  $getValue('DIRECCION');
    $telefono =  $getValue('TELEFONO');
    $logoHospital = logoHospital('base64');
    $logoRegion = logoRegion('base64');
    @endphp


<body>
<header>
    <table width="100%">
        <tr class="">
            <td width="15%" rowspan="3" class="border-bottom">
                @if ($logoHospital)
                    <img src="{{ $logoHospital }}" alt="Logo" style="height: 70px;">
                @endif


            </td>
            <td width="70%" class="text-center border-bottom">
                <div class="text-center b">
                    <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;">{{ $nombre }}</div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">{{ $direccion }}</div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">TEL: {{ $telefono }}</div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">RUC: {{ $ruc }}</div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><b>{{ date('d-m-Y') }} - {{ date('H:i A') }}</b>
                    </div>
                </div>

            </td>
            {{-- <td width="15%" class="border-bottom mr-0">
                <span>{{ date('d-m-Y') }}</span> <br>
                <span>{{ date('H:i A') }}</span> <br>
                <span>{PAGENO} de {nbpg}</span>
            </td> --}}
            <td width="15%" rowspan="3" class="border-bottom">
                @if ($logoRegion)
                    <img src="{{ $logoRegion }}" alt="Logo" style="height: 70px;">
                @endif
            </td>
        </tr>
    </table>
</header>

</body>
