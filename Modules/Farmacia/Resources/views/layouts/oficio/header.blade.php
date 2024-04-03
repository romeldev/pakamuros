@php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function ($codigo) use ($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };

    $nombre = $getValue('NOMBRE');
    $ruc = $getValue('RUC_EESS');
    $direccion = $getValue('DIRECCION');
    $telefono = $getValue('TELEFONO');

    $logoHospital = logoHospital('base64');
@endphp


<body>
    <header>
        <table width="100%">
            <tr class="">
                <td width="15%" rowspan="3" class="border-bottom">
                    @if ($logoHospital)
                        <img src="{{ $logoHospital }}" alt="Logo" style="width: 100px; height: 60px;">
                    @endif


                </td>
                <td width="70%" class="text-center border-bottom">
                    <strong class="title">{{ $nombre }}</strong> <br>
                    <span class="">TELÉFONO: {{ $telefono }}</span>
                    <span class="">| RUC: {{ $ruc }}</span> <br>
                    <span class="">{{ $direccion }}</span> <br>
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
