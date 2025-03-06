<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Capurro</title>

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

        $puntajeCapurro = optional($escaladetalle->escalaDetalles->where('IdSubescala', 11)->first())->Puntaje;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>TEST DE CAPURRO</h2>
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
                            EVALUACIÓN PARA ESTIMAR LA EDAD GESTACIONAL <br>
                            TEST DE CAPURRO
                        </td>
                    </tr>
                    {{-- VARIABLES --}}
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="59px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</td>
                    </tr>
                    {{-- FORMA DE LA OREJA --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="150px">FORMA DE LA OREJA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px" width="500px">
                            Pabellón totalmente incurvado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 47
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 47);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 24)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Pabellón incurvado en todo el borde superior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 47
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 47);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 16)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Pabellón parcialmente incurvado en el borde superior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 47
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 47);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 8)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Chata, Deforme, Pabellón no incurvado.
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 47
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 47);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- TAMAÑO DE LA GLÁNDULA MAMARIA --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">TAMAÑO DE LA GLÁNDULA MAMARIA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Palpable: Mayor de 10mm
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 48
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 48);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 15)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Palpable: Entre 5 y 10mm
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 48
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 48);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 10)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Palpable: Menor de 5mm
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 48
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 48);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            NO Palpable
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 48
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 48);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- FORMACIÓN DEL PEZÓN --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">FORMACIÓN DEL PEZÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Diámetro mayor de 7.5mm: Areola punteada, borde levantado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 49
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 49);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 15)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Diámetro mayor de 7.5mm: Areola punteada, borde NO elevado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 49
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 49);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 10)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Diámetro menor de 7.5mm: Areola lisa y chata
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 49
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 49);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Apenas visible: Sin areola
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 49
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 49);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- TEXTURA DE PIEL --}}
                    <tr>
                        <td rowspan="5" style="text-align: center; vertical-align: middle; border: 1px solid black;">TEXTURA DE PIEL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Gruesa, grietas profundas apergaminadas
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 50
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 50);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 20)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Gruesa, grietas superficiales, descamación en manos y pies
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 50
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 50);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 15)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Mas gruesa, descamación superficial discreta
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 50
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 50);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 10)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Fina, lisa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 50
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 50);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Muy fina, gelatinosa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 50
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 50);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- PLIEGUES PLANTARES --}}
                    <tr>
                        <td rowspan="5" style="text-align: center; vertical-align: middle; border: 1px solid black;">PLIEGUES PLANTARES</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Surcos en mas de la 1/2 anterior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 51
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 51);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 20)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Surcos en la 1/2 anterior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 51
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 51);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 15)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Marcas bien definidas en la 1/2 anterior, surcos en la 1/2 anterior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 51
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 51);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 10)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Marcas mal definidas en la 1/2 anterior
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 51
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 51);
                                @endphp

                                @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5)
                                    {{ $campoDiagnostico->valorCampo->Valor }}
                                @else
                                    {{ null }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">
                            Sin pliegues
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             @foreach ($escaladetalle->escalaDetalles as $detalle)
                                @php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 51
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 51);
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
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b>{{ $puntajeCapurro }}</b></span>
                        </td>
                    </tr>

    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        {{-- PUNTAJE --}}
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
    </table>
    <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -45px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
