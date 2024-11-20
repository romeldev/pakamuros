<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Paquetes</title>
</head>
<body>

    <style>
        .cell {
            background:  #011E7C !important;
            color: white !important
        }
    </style>
    <table width="100%" border="1">
        <thead>
            <tr>
                <td align="center"><b>#</b></td>
                <td align="center"><b>CÓDIGO</b></td>
                <td align="center"><b>NOMBRE</b></td>
                <td align="center"><b>FECHA DE CREACIÓN</b></td>
                {{-- <td align="center"><b>USUARIO</b></td> --}}
                <td align="center"><b>PUNTO DE CARGA</b></td>
            </tr>
        </thead>
        <tbody>
            @foreach ($paquetesData as $paquete)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td align="center">{{ strtoupper($paquete['Codigo']) }}</td>
                    <td>{{ strtoupper($paquete['Descripcion']) }}</td>
                    <td align="center">{{ $paquete['FechaCreacion'] }}</td>
                    {{-- <td>{{ strtoupper($paquete['nombreUsuario']) }}</td> --}}
                    <td align="center">{{ $paquete['nombrePuntoCarga'] }}</td>

                    {{-- <td align="center">{{strtoupper($paquete->usuario->Nombres . ' ' . $paquete->usuario->ApellidoPaterno. ' ' . $paquete->usuario->ApellidoMaterno)}}</td> --}}
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
