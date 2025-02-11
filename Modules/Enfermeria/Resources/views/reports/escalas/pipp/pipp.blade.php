<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala PIPP</title>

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

        $genero = $escaladetalle->atencion->paciente->IdTipoSexo;

        $puntajePIPP = optional($escaladetalle->escalaDetalles->where('IdSubescala', 19)->first())->Puntaje;


    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>VALORACIÓN DE DOLOR - PREMATURE INFANT PAIN PROFILE</h2>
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
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->EdadText }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->CamaEgreso->Codigo  }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->NumeroHistoria }}</td>
        </tr>
    </table>
    <br>
    <table width="100%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
        <tr>
            {{-- <td rowspan="31" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="5%" height="70px">
                <span style="font-size: 8px;">
                    TOLERANCIA DE LA PIEL Y LOS TEJIDOS DE SOPORTE
                </span>
            </td> --}}

            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px" >
                PERFIL DEL DOLOR EN LACTANTES PREMATUROS <br> Escala PIPP (28 SEMANAS - 40 SEMANAS)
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
        {{-- GESTACIÓN --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">GESTACIÓN</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="500px">
                36 a más semanas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 68
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 68);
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
                32 - 35 semanas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 68
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 68);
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
                28 - 31 semanas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 68
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 68);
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
                27 a menos semanas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 68
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 68);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- COMPORTAMIENTO --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">COMPORTAMIENTO (15s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                <b>Despierto y activo: </b>Ojos abiertos con movimientos faciales
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 69
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 69);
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
                <b>Despierto e inactivo: </b>Ojos abiertos sin movimientos faciales
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 69
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 69);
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
                <b>Dormido y activo: </b>Ojos abiertos con movimientos faciales
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 69
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 69);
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
                <b>Dormido e inactivo: </b>Ojos cerrados sin movimientos faciales
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 69
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 69);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- AUMENTO DE FRECUENCIA CARDIACA --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">AUMENTO DE FRECUENCIA CARDIACA (30s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">0-4 lpm</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 70
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 70);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">5-14 lpm</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 70
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 70);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">15-24 lpm</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 70
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 70);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">≥ 25 lpm</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 70
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 70);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- DISMINUCIÓN DE SATURACION O2 --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DISMINUCIÓN DE SATURACION O2 (30s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">0 - 2.4%</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 71
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 71);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">2.5 - 4.9%</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 71
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 71);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">7 - 7.4%</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 71
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 71);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">≥ 7.5%</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 71
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 71);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- ENTRECEJO FRUNCIDO --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ENTRECEJO FRUNCIDO (30s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">0-3 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 72
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 72);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">4-12 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 72
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 72);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">13 - 21 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 72
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 72);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">≥ 22 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 72
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 72);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- OJO APRETADOS --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">OJO APRETADOS (30s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">0-3 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 73
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 73);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">4-12 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 73
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 73);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">13 - 21 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 73
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 73);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">≥ 22 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 73
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 73);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- SURCO NASOLABIAL --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">SURCO NASOLABIAL (30s)</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">0-3 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 74
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 74);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">4-12 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 74
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 74);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">13 - 21 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 74
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 74);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">≥ 22 segundos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 74
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 74);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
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
                <span style="font-size: 15px"><b>{{ $puntajePIPP }}</b></span>
            </td>
        </tr>
        {{-- FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE
        // <tr>
        //     <td colspan="2" style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="135px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        //     <td style="text-align: center; vertical-align: middle; border: 1px solid black;"></td>
        // </tr>--}}
    </table>
    <br>
    <table width="100%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
        {{-- NIVEL DE RIESGO --}}
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <b>Nota:</b> La escala mide el nivel de dolor de acuerdo al comportamiento realizado por el neonato
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP <= 6) background-color: #1ac43f;@endif" height="20px">Dolor Leve</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP <= 6) background-color: #1ac43f;@endif" height="20px">0 - 6 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP >= 7 && $puntajePIPP <= 11) background-color: #FFA600;@endif" height="20px">Dolor Moderado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP >= 7 && $puntajePIPP <= 11) background-color: #FFA600;@endif" height="20px">7 - 11 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP >= 12) background-color: #FF0000;@endif" height="20px">Dolor Intenso</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajePIPP >= 12) background-color: #FF0000;@endif" height="20px">De 12 a más Puntos</td>
        </tr>
    </table>
    <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -10px;">
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
