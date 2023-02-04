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
                <td>N°</td>
                <td>Fecha</td>
                <td>Hora</td>
                <td>Tipo Atencion</td>
                <td>Servicio</td>
                <td>Historia</td>
                <td>Paciente</td>
                <td>Diagnosticos</td>
                <td>Medico</td>
                <td>Tecnico</td>
                <td>SIS</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($triajes as $key => $triaje)

                @php
                    $atencion = $triaje->Ingreso->Atencion;

                    $historia = $atencion->IdPaciente? $atencion->Paciente->NroHistoriaClinica: '';
                @endphp

                <tr>
                    <td>{{ $key +1 }}</td>
                    <td>{{ $triaje->FechaCreacion->format('d/m/Y') }}</td>
                    <td>{{ $triaje->FechaCreacion->format('H:m') }}</td>
                    <td>{{ $triaje->TipoAtencionText }}</td>
                    <td>{{ $triaje->Servicio->Nombre }}</td>
                    <td>{{ $historia }}</td>
                    <td>{{ $triaje->Ingreso->ApellidosNombres }}</td>
                    <td>
                        @foreach ($triaje->TriajeDiagnosticos as $tDiagnostico)
                        {{ $tDiagnostico->Diagnostico->Codigo }} - {{ $tDiagnostico->Diagnostico->Descripcion }} <br>
                        @endforeach
                    </td>
                    <td>{{ $triaje->Usuario->ApellidosNombres }}</td>
                    <td>{{ $triaje->Ingreso->Usuario->ApellidosNombres }}</td>
                    <td>{{ $triaje->Ingreso->SisFiliacion->AfiliacionNroFormato }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>