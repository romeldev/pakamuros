<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte Ingresos Emergencia</title>
</head>
<body>
    <table border="1" width="100%">
        <thead>
            <tr>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 6px; white-space: normal; word-wrap: break-word;">N°</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Cuenta</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Historia</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 35px; white-space: normal; word-wrap: break-word;">Paciente</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Fecha Ingreso</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 10px; white-space: normal; word-wrap: break-word;">Hora Ingreso</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 15px; white-space: normal; word-wrap: break-word;">Triaje Ingreso</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 15px; white-space: normal; word-wrap: break-word;">Tipo Atención</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 30px; white-space: normal; word-wrap: break-word;">Consultorio</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 50px; white-space: normal; word-wrap: break-word;">Diagnósticos</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 20px; white-space: normal; word-wrap: break-word;">Médico Atiende</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 20px; white-space: normal; word-wrap: break-word;">Registra Ingreso</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($triajes as $key => $triaje)

                @php
                    $atencion = $triaje->Atencion;
                    $historia = $triaje->ingreso->NroDocumento;
                @endphp

                <tr>
                    <td style="border: 1px solid #000000; text-align: center; hite-space: normal; word-wrap: break-word;">{{ $key +1 }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $atencion->IdAtencion }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $historia }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $triaje->Ingreso->ApellidosNombres }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $triaje->FechaCreacion->format('d/m/Y') }}</td>
                    <td style="border: 1px solid #000000; text-align: center; hite-space: normal; word-wrap: break-word;">{{ $triaje->FechaCreacion->format('H:m') }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $triaje->Ingreso->servicioTriaje->Nombre }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $triaje->TipoAtencionText }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $triaje->Servicio->Nombre }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">
                        @foreach ($triaje->TriajeDiagnosticos as $tDiagnostico)
                            {{ $tDiagnostico->Diagnostico->Codigo }} - {{ $tDiagnostico->Diagnostico->Descripcion }}@if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $triaje->Usuario->ApellidosNombres }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $triaje->Ingreso->Usuario->ApellidosNombres }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
