<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de LPP en UCI</title>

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

        $puntajeLPP = optional($escaladetalle->escalaDetalles->where('IdSubescala', 18)->first())->Puntaje;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>TEST PARA LPP EN UCI</h2>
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
            <<td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $edadTexto }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->CamaEgreso->Codigo  }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->NumeroHistoria }}</td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                            VALORACIÓN PARA RIESGOS A LESIONES POR PRESIÓN EN UCI/UCIN <br>
                            LPP EN UCI - UCIN
                        </td>
                    </tr>
                    {{-- VARIABLES --}}
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="50px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</td>
                    </tr>
                    {{-- CONCIENCIA --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="150px">CONCIENCIA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="500px">
                            Consciente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 58
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 58);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Colaborador
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 58
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 58);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Reactivo
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 58
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 58);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Areactivo
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 58
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 58);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- HEMODINÁMICA --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">HEMODINÁMICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Sin aporte
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 59
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 59);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con expansión
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 59
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 59);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con Dopamina o Dobutamina
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 59
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 59);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con Adrenalina o Noradrenalina
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 59
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 59);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- RESPIRATORIO --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">RESPIRATORIO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con baja necesidad de oxígeno
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 60
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 60);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con alta necesidad de oxígeno
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 60
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 60);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con soporte respiratorio
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 60
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 60);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Con ventilación mecánica
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 60
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 60);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- MOVILIDAD --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">MOVILIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Independiente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 61
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 61);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Dependiente, pero móvil
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 61
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 61);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Escasa movilidad
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 61
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 61);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Inmóvil
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 61
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 61);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- TEMPERATURA --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">TEMPERATURA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            < 38°
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 62
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 62);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            >= 38°
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 62
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 62);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- ----------------------------------------------
                    {{-- SATURACIÓN --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">SATURACIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Saturación de O2 >= 90%
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 63
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 63);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            Saturación de O2 < 90%
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 63
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 63);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- P.A. SISTÓLICA --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">P.A. SISTÓLICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            P.A. Sistólica >= 100mmHg
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 64
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 64);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            P.A. Sistólica < 100mmHg
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 64
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 64);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- ESTADO DE PIEL --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO DE PIEL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            BUENO
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 65
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 65);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            MALO
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 65
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 65);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- PACIENTE PRONO --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">PACIENTE PRONO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            NO
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 66
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 66);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            SI
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 66
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 66);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- TIEMPO DE PERMANENCIA EN UCI/UCIN --}}
                    <tr>
                        <td rowspan="6" style="text-align: center; vertical-align: middle; border: 1px solid black;">TIEMPO DE PERMANENCIA EN UCI/UCIN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            1 SEMANA
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0.50)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            2 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            3 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1.50)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            4 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            5 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2.50)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            6 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    {{-- <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            7 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3.50)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                            8 SEMANAS
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 67
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 67);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr> --}}


                    {{-- PUNTAJE OBTENIDO --}}
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b>{{ $puntajeLPP }}</b></span>
                        </td>
                    </tr>

    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        {{-- PUNTAJE --}}
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="6" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Aplicado a pacientes con riesgos a lesiones por presión (LPP) en UCI/UCIN.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP <= 6) background-color: #1ac43f;@endif" height="15px">De 6 a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP <= 6) background-color: #1ac43f;@endif" height="15px">Mínimo Riesgo</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP >= 7 && $puntajeLPP <= 15) background-color: #FFA600;@endif" height="15px">Entre 7 - 15</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP >= 7 && $puntajeLPP <= 15) background-color: #FFA600;@endif" height="15px">Máximo Riesgo</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP >= 16) background-color: #FF0000;@endif" height="15px">De 16 a Más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeLPP >= 16) background-color: #FF0000;@endif" height="15px">Mayor Riesgo</td>
        </tr>
    </table>
    <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -5px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
