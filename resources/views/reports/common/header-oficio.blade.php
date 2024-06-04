@php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;

    $logoHospital = logoHospital('base64');
    $logoRegion = logoRegion('base64');
@endphp


<table width="100%">
    <tr>
        <td width="100px">
            {{-- <img src="{{ $logoHospital }}" alt="logo del hospital" width="100%"> --}}
        </td>
        <td style="text-align: center;">
            <span>{{$nombre}}</span> <br>
            <span>{{$direccion}}</span> <br>
            <span>TEL: {{$telefono}}</span>
            <span style="padding: 0 20px">|</span>
            <span>RUC: {{ $ruc }}</span>
        </td>
        <td width="100px">
            <img src="{{ $logoRegion }}" alt="logo del hospital" width="100%">
        </td>
    </tr>
</table>