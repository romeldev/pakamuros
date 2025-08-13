<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte Estancias de Pacientes</title>
</head>
<body>
    <table border="1" width="100%">
        <thead>
            <tr>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 6px; white-space: normal; word-wrap: break-word;">N°</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Cuenta</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Historia Clínica</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 35px; white-space: normal; word-wrap: break-word;">Paciente</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Edad</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Sexo</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 8px; white-space: normal; word-wrap: break-word;">Financimiento</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 8px; white-space: normal; word-wrap: break-word;">Código</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Tipo Cama</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 20px; white-space: normal; word-wrap: break-word;">Consultorio</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 50px; white-space: normal; word-wrap: break-word;">Diagnósticos</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($camas as $key => $cama)

                @php
                    $historia = $cama->paciente->NroDocumento;
                @endphp

                <tr>
                    <td style="border: 1px solid #000000; text-align: center; hite-space: normal; word-wrap: break-word;">{{ $key +1 }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $cama->IdAtencion }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $historia }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $cama->paciente->ApellidosNombres }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $cama->paciente->EdadEscalaTexto }}</td>
                    <td style="border: 1px solid #000000; text-align: center; hite-space: normal; word-wrap: break-word;">{{ $cama->paciente->sexo->Descripcion }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $cama->atencion->fuenteFinanciamiento->Descripcion }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $cama->Codigo }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $cama->tipoCama->Descripcion }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;"> {{ $cama->servicioUbicacionActual->Nombre }} </td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">
                        @foreach ($cama->atencion->ultimaEvolucion->evolucionDiagnosticos as $tDiagnostico)
                            {{ $tDiagnostico->Diagnostico->Codigo }} - {{ $tDiagnostico->Diagnostico->Descripcion }}@if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
