<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Header Hospital</title>
</head>
<body>
    <style>
        .table {
            border-collapse: collapse !important;
            width: 100%;
        }

        .text-center { text-align: center }

        .text-bold {font-weight: bold !important }
    </style>

    @php
        $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
        $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
        $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
        $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
        $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
    @endphp

    <table border="0" class="table">
        <tr>
            <td width="80px">
                {{-- <img src="{{asset('img/logo/logo-ticket-single.png')}}" alt="Logo" width="100%"> --}}
                <img src="{{imgInLine('img/logo/logo-ticket-single.png')}}" alt="Logo" width="100%">
            </td>
            <td class="text-center">
                <span class="text-bold">{{$nombre}}</span> <br>
                <span class="text-bold">{{$ruc}}</span> <br>
                <span>{{$direccion}}</span> <br>
                <span>Telf: {{$telefono}}</span>
            </td>
        </tr>
    </table>
</body>
</html>
