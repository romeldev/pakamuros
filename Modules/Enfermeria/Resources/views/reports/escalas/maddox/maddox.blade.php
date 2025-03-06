<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Maddox</title>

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

        $puntajeMaddox = optional($escaladetalle->escalaDetalles->where('IdSubescala', 17)->first())->Puntaje;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>ESCALA DE RAMSAY</h2>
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
                            EVALUACIÓN PARA VER LA PRESENCIA DE FLEBITIS DE UN PACIENTE <br>
                            ESCALA DE MADDOX
                        </td>
                    </tr>
                    {{-- VARIABLES --}}
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="59px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="30px">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</td>
                    </tr>
                    {{-- ESTADO DE ZONA DE PUNCIÓN --}}
                    <tr>
                        <td rowspan="6" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="150px">ESTADO DE ZONA DE PUNCIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                            @if($puntajeMaddox == 0) background-color: #298cf0;@endif" height="30px" width="500px">
                            <b>No signo de flebitis: </b>Sin dolor, eritema, hinchazón, ni cordón palpable en la zona de punción
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black; @if($puntajeMaddox == 0) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                            @if($puntajeMaddox == 1) background-color: #298cf0;@endif" height="30px">
                            <b>Posible signo de flebitis: </b>Zona de punción dolorosa, sin eritema, hinchazón, ni cordón palpable en la zona de punción
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black; @if($puntajeMaddox == 1) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                            @if($puntajeMaddox == 2) background-color: #298cf0;@endif" height="30px">
                            <b>Inicio de flebitis: </b>Zona de punción dolorosa, con eritema y/o hinchazón, sin cordón
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;@if($puntajeMaddox == 2) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                            @if($puntajeMaddox == 3) background-color: #298cf0;@endif" height="45px">
                            <b>Etapa media de flebitis: </b>Zona de punción dolorosa, con eritema, hinchazón, endurecimiento o cordón venoso palpable > de 6cm por encima del sitio de inserción
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;@if($puntajeMaddox == 3) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                        @if($puntajeMaddox == 4) background-color: #298cf0;@endif" height="45px">
                            <b>Avanzado estado de flebitis: </b>Zona de punción sensible con eritema, hinchazón, endurecimiento, cordón venoso palpable > de 6cm por encima del sitio de inserción y/o purulencia
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;@if($puntajeMaddox == 4) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;
                            @if($puntajeMaddox == 5) background-color: #298cf0;@endif" height="30px">
                            <b>Tromboflebitis: </b>Trombosis venosa franca con todos los signos anteriores y dificultad o detención de la prefusión
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;@if($puntajeMaddox == 5) background-color: #298cf0;@endif">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 57
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 57);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5)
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
                            <span style="font-size: 15px"><b>{{ $puntajeMaddox }}</b></span>
                        </td>
                    </tr>

    </table>
    <br>
    {{-- <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        {{-- PUNTAJE
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="6" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Aplicado a recién nacidos para estimar su edad gestacional.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 42) background-color: #FFEA00;@endif" height="15px">42 semanas a más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 42) background-color: #FFEA00;@endif" height="15px">Postmaduro</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 37 && $puntajeCapurro <= 41) background-color: #1ac43f;@endif" height="15px">37 - 371 semanas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 37 && $puntajeCapurro <= 41) background-color: #1ac43f;@endif" height="15px">A término</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro == 35 || $puntajeCapurro == 36) background-color: #FFA600;@endif" height="15px">35 - 36 semanas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro == 35 || $puntajeCapurro == 36) background-color: #FFA600;@endif" height="15px">Prematuro Leve</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 32 && $puntajeCapurro <= 34) background-color: #967969;@endif" height="15px">32 - 34 semanas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro >= 32 && $puntajeCapurro <= 34) background-color: #967969;@endif" height="15px">Prematuro Moderado</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro <= 31) background-color: #FF0000;@endif" height="15px">31 semanas a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeCapurro <= 31) background-color: #FF0000;@endif" height="15px">Prematuro Extremo</td>
        </tr>
    </table> --}}
    <br> <br> <br> <br> <br><br> <br> <br><br> <br> <br><br> <br> <br><br><br><br><br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 141px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
