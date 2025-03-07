<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @foreach ($escala->escalaDetalles as $subescala)
            {{ $subescala->subescala->Descripcion ?? 'Sin nombre' }}
        @endforeach
    </title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @foreach ($escala->escalaDetalles as $subescala)
        <div class="title">{{ $subescala->subescala->Descripcion ?? 'Sin nombre' }}</div>
        <div class="subtitle">Fecha: {{ $escala->FechaRegistro ?? 'Sin fecha' }}</div>

        <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
            <thead>
                <tr>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">Nombre de campo</th>
                    <th style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">Descripción</th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subescala->camposDetalle as $campo)
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">{{ $campo->campo->Descripcion ?? 'Sin nombre' }}</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">{{ $campo->valorCampo->Descripcion ?? 'Sin descripción' }}</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">{{ $campo->valorCampo->Valor ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">Puntaje total</td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">{{ $subescala->Puntaje ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach
</body>
</html>