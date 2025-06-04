<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>INFORME - PROCEDIMIENTO</title>
    {!! cssInline('css/oficio.css') !!}
</head>
<body>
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
            <td width="100px" class="text-center">
                <img src="{{ $logoHospital }}" alt="logo" height="80px">
            </td>
            <td class="text-center">
                <div style="font-size: 18px; font-weight: bold;">{{$nombre}}</div>
                <div>{{$direccion}}</div>
                <div>TEL: {{$telefono}}</div>
                <div>RUC: {{ $ruc }}</div>
            </td>
            <td width="100px" class="text-center">
                <img src="{{ $logoRegion }}" alt="logo" height="80px">
            </td>
        </tr>
    </table>

    <div class="line"></div>

</body>
</html>
