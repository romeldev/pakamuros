<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia de Emergencia</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/hce.css') }}">
</head>
<body>
    {{-- ANAMNESIS/ENFERMEDAD ACTUAL --}}
    <div style="background: rgb(214, 214, 214)">
        <span class="h3">ANAMNESIS/ENFERMEDAD ACTUAL</span>

        <div>
            <b>Motivo de consulta:</b>
            <span>{{ $evolucion->Motivo }}</span>
        </div>
        <div>
            <b>Tiempo de enfermedad:</b>
            <span>{{ $evolucion->TiempoEnfermedad }}</span>
        </div>
        <div>
            <b>Relato:</b>
            <span>{{ $evolucion->Relato }}</span>
        </div>
    </div>

    <br>
    {{-- ANTECEDENTES IMPORTANTES --}}
    <table border="1">
        <tr>
            <td width="50%">
                <b>ANTECEDENTES IMPORTANTES:</b> <br>
                {{-- {{ $evolucion->Antecedentes }} --}}
            </td>
            <td>
                <b>RAMS:</b> {{ $evolucion->Extras['Rams']?? '' }} <br>
                <b>TRANSFUSIONES:</b> {{ $evolucion->Extras['Transfusiones']?? '' }}
            </td>
        </tr>
    </table>
</body>
</html>