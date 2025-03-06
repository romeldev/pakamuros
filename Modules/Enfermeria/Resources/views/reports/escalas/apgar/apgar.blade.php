<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Apgar</title>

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

        $puntajeApgar = optional($escaladetalle->escalaDetalles->where('IdSubescala', 9)->first())->Puntaje;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>TEST DE APGAR</h2>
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
                            EVALUACIÓN DE ESTADO DE SALUD <br>
                            TEST DE APGAR
                        </td>
                    </tr>
                    {{-- VARIABLES --}}
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="59px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</td>
                    </tr>
                    {{-- FRECUENCIA CARDIACA --}}
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">FRECUENCIA CARDIACA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            > 100
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 37
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 37);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            < 100
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 37
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 37);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 37
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 37);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- ESFUERZO RESPIRATORIO --}}
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESFUERZO RESPIRATORIO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Llanto Vigoroso
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 38
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 38);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Débil, irregular
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 38
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 38);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 38
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 38);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- TONO MUSCULAR --}}
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">TONO MUSCULAR</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Movimientos activos
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 39
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 39);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Extremidades algo flexionadas
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 39
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 39);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Flácido
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 39
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 39);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- RESPUESTA A ESTÍMULO --}}
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">RESPUESTA A ESTÍMULO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Llanto
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 40
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 40);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Muecas
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 40
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 40);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Sin respuestas
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 40
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 40);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- COLOR --}}
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">COLOR</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Rosado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 41
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 41);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Acrosianosis, tronco rosado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 41
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 41);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Cianosis o palidez generalizada
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 41
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 41);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>


                    {{-- PUNTAJE OBTENIDO --}}
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b>{{ $puntajeApgar }}</b></span>
                        </td>
                    </tr>

    </table>
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        {{-- PUNTAJE --}}
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Aplicado a recién nacidos para determinar su estado de salud.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar >= 7) background-color: #1ac43f;@endif" height="20px">7 - 10</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar >= 7) background-color: #1ac43f;@endif" height="20px">Normal</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar >= 4 && $puntajeApgar <= 6) background-color: #FFA600;@endif" height="20px">Entre 4 y 6</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar >= 4 && $puntajeApgar <= 6) background-color: #FFA600;@endif" height="20px">Depresión Moderada</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar <= 3) background-color: #FF0000;@endif" height="20px">3 a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeApgar <= 3) background-color: #FF0000;@endif" height="20px">Depresión Severa</td>
        </tr>
    </table>
    <br> <br> <br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -4px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
