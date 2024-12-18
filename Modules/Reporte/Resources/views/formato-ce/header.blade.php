<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formato - Header</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        
        .numero-receta {
            display: block;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: rgb(228, 44, 44);
        }
    </style>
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
    <div class="clearfix">
        <div style="width: 20%; float: left;">
            <img src="{{ $logoHospital }}" height="80px"/>
        </div>
        <div style="width: 60%; float: left; text-align: center;">
            <b style="font-size: 20px;">{{ $nombre }}</b>

            <div style="font-size: 14px;">
                <div>
                    <label for="">RUC: {{ $ruc }}</label>
                    <label for="">TEL: {{ $telefono }}</label>
                </div>
                <div>{{ $direccion }}</div>
            </div>

            <div style="font-size: 22px; font-weight: bold; padding-top: 10px;">
                HISTORIA CLÍNICA DE CONSULTA EXTERNA
            </div>
        </div>
        <div style="width: 20%; float: left; text-align: right">
            <img src="{{ $logoRegion }}" height="80px"/>
        </div>
    </div>
</body>
</html>