<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PROGRAMACIONES CENTRO QUIRÚRGICO</title>
</head>
<body>

    
    <table style="border-collapse: collapse; border: 2px solid black;">
        {{-- <thead> --}}
            {{-- <tr>
                <td align="center" colspan="17" style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">
                    PROGRAMACIONES CENTRO QUIRÚRGICO
                </td>
            </tr> --}}
            <tr>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">FECHA</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">SALA</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">N°</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="30">PACIENTE</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">N° ARCHIVO</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">N° HISTORIA</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">EDAD</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="40">DIAGNOSTICO</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="50">PROCEDIMIENTO</td>
                {{-- <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">COMORBILIDAD</td> --}}
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="27">ESPECIALIDAD</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="23">T.ANESTESIA</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="30">CIRUJANO</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;" width="30">ANESTESIOLOGO</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">OBSERVACION</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">TIEMPO</td>
                <td style="background:#3DC2BD; color: white; font-weight: bold; border: 1px solid black;">TIPO</td>
            </tr>
        {{-- </thead>
        <tbody> --}}
            @foreach ($programaciones as $programacion)

                @php
                    $tipoEdad = ['A', 'M', 'D', 'H'][$programacion->Atencion->IdTipoEdad-1]?? null;

                    $diagnosticos = $programacion->ProgramacionDiagnosticos->map(function($programacionDiagnostico){
                        return $programacionDiagnostico->Diagnostico->Codigo.' - '.$programacionDiagnostico->Diagnostico->Descripcion;
                    })->implode('| ');

                    $procedimientos = $programacion->ProgramacionProcedimientos->map(function($programacionProcedimiento){
                        return $programacionProcedimiento->Procedimiento->Codigo.' - '.$programacionProcedimiento->Procedimiento->Nombre;
                    })->implode('| ');

                    $cirujanos = $programacion->Cirujanos->map(function($cirujano){
                        return $cirujano->ApellidosNombres;
                    })->implode('| ');

                    $anestesiologos = $programacion->Anestesiologos->map(function($cirujano){
                        return $cirujano->ApellidosNombres;
                    })->implode('| ');

                    $comorbilidades = $programacion->SolicitudSop->Comorbilidades->map(function($comorbilidad){
                        return trim($comorbilidad->CodigoCIE10).' - '.$comorbilidad->Descripcion;
                    })->implode('| ');
                @endphp
                <tr>
                    <td style="border: 1px solid black;">{{ $programacion->FechaProg->format('d/m/Y') }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Sala->Nombre }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Orden }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Atencion->Paciente->ApellidosNombres }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Atencion->Paciente->NumeroArchivo }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Atencion->Paciente->NumeroHistoria }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Atencion->Edad.' '.$tipoEdad }}</td>
                    <td style="border: 1px solid black;">{{ $diagnosticos }}</td>
                    <td style="border: 1px solid black;">{{ $procedimientos }}</td>
                    {{-- <td style="border: 1px solid black;">{{ $comorbilidades }}</td> --}}
                    <td style="border: 1px solid black;">{{ $programacion->Especialidad->Descripcion }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->TipoAnestesia->Descripcion }}</td>
                    <td style="border: 1px solid black;">{{ $cirujanos }}</td>
                    <td style="border: 1px solid black;">{{ $anestesiologos }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->Observaciones }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->TiempoHoras }}</td>
                    <td style="border: 1px solid black;">{{ $programacion->SolicitudSop->TipoCirugia }}</td>
                </tr>
            @endforeach
        {{-- </tbody> --}}
    </table>
</body>
</html>