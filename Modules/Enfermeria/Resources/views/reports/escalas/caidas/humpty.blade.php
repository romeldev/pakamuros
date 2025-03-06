<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pacientes Pediátricos</title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        $paciente = $escaladetalle->atencion->paciente;
        $filiacion = $escaladetalle->atencion->DatosAdicionales->SisFiliacion;

        $fecha = $escaladetalle->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        use Carbon\Carbon;

        $fechaNacimiento = $escaladetalle->atencion->paciente->FechaNacimiento; // Fecha de nacimiento del paciente
        $edad = Carbon::parse($fechaNacimiento)->age; // Calcular la edad

        $edadAnios = $fechaNacimiento->diffInYears($fecha);
        $edadMeses = $fechaNacimiento->diffInMonths($fecha) % 12; // Meses restantes después de los años
        $edadDias = $fechaNacimiento->diffInDays($fecha->copy()->subMonths($fechaNacimiento->diffInMonths($fecha))); // Días restantes después de los meses

        // Construir la salida según la edad
        if ($edadAnios > 0) {
            $edadTexto = "{$edadAnios} años";
            if ($edadMeses > 0) {
                $edadTexto .= " y {$edadMeses} meses";
            }
        } elseif ($edadMeses > 0) {
            $edadTexto = "{$edadMeses} meses";
            if ($edadDias > 0) {
                $edadTexto .= " y {$edadDias} días";
            }
        } else {
            $edadTexto = "{$edadDias} días";
        }

        $genero = $escaladetalle->atencion->paciente->IdTipoSexo;

        $puntajeEdad = 0;
        $puntajeGenero = 0;

        if ($edad < 3 && $edad >= 0) {
            $puntajeEdad = 4;
        } elseif ($edad >= 3 && $edad < 7) {
            $puntajeEdad = 3;
        } elseif ($edad >= 7 && $edad < 13) {
            $puntajeEdad = 2;
        } elseif ($edad >= 13) {
            $puntajeEdad = 1;
        } else {
            $puntajeEdad = 0; // Si la edad es inválida
        }
        // $puntajeHumpty = $escaladetalle->escalaDetalles->where('Puntaje')->first()->Puntaje;

        $puntajeHumpty = optional($escaladetalle->escalaDetalles->where('IdSubescala', 3)->first())->Puntaje;
        // $puntajeBraden = optional($escaladetalle->escalaDetalles->where('IdSubescala', 4)->first())->Puntaje;
        // $puntajeBraden = $escaladetalle->escalaDetalles->where('Puntaje')->first()->Puntaje;


    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE PACIENTES PEDIÁTRICOS</h2>
    </div>

    {{-- <br> --}}
    {{-- SERVICIO Y PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;{{ $escaladetalle->atencion->estanciaActual->servicio->Nombre }}
            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><b>Apellido Paterno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Apellido Materno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Nombres:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Edad:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Cama:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Historia Clínica:</b></td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->paciente->ApellidoPaterno }}</td>
            <td style="vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->paciente->ApellidoMaterno }}</td>
            <td style="vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->paciente->PrimerNombre }}
                {{ $escaladetalle->atencion->paciente->SegundoNombre }} {{ $escaladetalle->atencion->paciente->TercerNombre }}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $edadTexto }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->CamaEgreso->Codigo  }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->NumeroHistoria }}</td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                EVALUACIÓN DE RIESGO DE CAIDAS <br>
                ESCALA HUMPTY DUMPTY
            </td>
        </tr>
        {{-- VARIABLES --}}
        <tr>
            <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="50px">VARIABLES</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
        </tr>
        {{-- EDAD --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">EDAD</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px" width="500px">Menos de 3 años</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 4 ? 4 : null }}</td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">De 3 - 7 años</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 3 ? 3 : null }}</td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">De 7 - 13 años</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 2 ? 2 : null }}</td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Más de 13 años</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 1 ? 1 : null }}</td>
        </tr>
        {{-- GÉNERO --}}
        <tr>
            <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">GÉNERO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Hombre</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $genero == 1 ? 2 : null }}</td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Mujer</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $genero == 2 ? 1 : null }}</td>
        </tr>
        {{-- DIAGNÓSTICO --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DIAGNÓSTICO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Problemas Neurológicos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 11
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 11);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Alteraciones de Oxigenación</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 11
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 11);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Transtorno Psíquico o de conducta</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 11
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 11);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Otro Diagnóstico</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 11
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 11);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- DETERIORO COGNITIVO --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">DETERIORO COGNITIVO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">No conoce sus limitaciones</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 12
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 12);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Se le olvida sus limitaciones</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 12
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 12);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Orientado en sus propías capacidades</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 12
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 12);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>

        {{-- FACTORES AMBIENTALES --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">FACTORES AMBIENTALES</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Historia de caidas de bebé o niño pequeño desde la cama</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 13
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 13);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Utiliza dispositivos de ayuda en la cuna, iluminación, muebles</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 13
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 13);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Paciente en la cama</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 13
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 13);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Paciente que deambula</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 13
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 13);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- CIRUGÍA O SEDACIÓN ANESTÉSICA --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">CIRUGÍA O SEDACIÓN ANESTÉSICA</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Dentro de 24 horas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 14
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 14);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Dentro de 48 horas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 14
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 14);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Más de 48 horas/ninguna</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 14
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 14);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- MEDICACIÓN --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">MEDICACIÓN</td>
            <td style="text-alignleft; vertical-align: middle; border: 1px solid black;" height="35px">
                {{-- <span style="font-size: 11px;"> --}}
                    Uso de múltiples medicamentos, sedantes hipnóticos, barbitúricos, fenotiazinas, antidepresivos, laxantes/diuréticos, narcóticos
                {{-- </span> --}}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 15
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 15);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Uno de los medicamentos antes mencionados</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 15
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 15);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Ninguno</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 15
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 15);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- PUNTAJE OBTENIDO --}}
        <tr>
            <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">PUNTAJE OBTENIDO</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <span style="font-size: 15px"><b>{{ $puntajeHumpty }}</b></span>
            </td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        {{-- NIVEL DE RIESGO --}}
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <b>Nota:</b> En pacientes pediátricos para riesgos de Caidas
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty <= 6) background-color: #1ac43f;@endif" height="20px">Medidas Generales Sin Riesgo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty <= 6) background-color: #1ac43f;@endif" height="20px">< 7 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty >= 7 && $puntajeHumpty <= 11) background-color: #FFA600;@endif" height="20px">Riesgo Bajo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty >= 7 && $puntajeHumpty <= 11) background-color: #FFA600;@endif" height="20px">7 - 11 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty >= 12) background-color: #FF0000;@endif" height="20px">Riesgo Alto</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeHumpty >= 12) background-color: #FF0000;@endif" height="20px">>= 12 Puntos</td>
        </tr>
    </table>

    <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -12px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
