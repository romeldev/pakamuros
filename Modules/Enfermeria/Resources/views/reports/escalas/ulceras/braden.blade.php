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

        $puntajeBraden = optional($escaladetalle->escalaDetalles->where('IdSubescala', 4)->first())->Puntaje;


    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE UPP EN PACIENTES PEDIÁTRICOS</h2>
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
    <table width="100%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
        <tr>
            {{-- <td rowspan="31" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="5%" height="70px">
                <span style="font-size: 8px;">
                    TOLERANCIA DE LA PIEL Y LOS TEJIDOS DE SOPORTE
                </span>
            </td> --}}

            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px" >
                VALORACIÓN DE RIESGO DE ÚLCERAS POR PRESIÓN <br> Escala Braden Q (1 MES - 14 AÑOS)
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
        {{-- MOVILIDAD --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="170px">MOVILIDAD</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="500px">Completamente Inmóvil</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 16
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 16);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 16
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 16);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ligeramente Limitado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 16
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 16);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Limitaciones</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 16
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 16);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- ACTIVIDAD --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ACTIVIDAD</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Encamado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 17
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 17);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sentado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 17
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 17);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Camina Ocasionalmente</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 17
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 17);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Camina Con Frecuencia</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 17
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 17);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- PERCEPCIÓN SENSORIAL --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">PERCEPCIÓN SENSORIAL</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Completamente Limitada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 18
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 18);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 18
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 18);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ligeramente Limitada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 18
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 18);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Limitaciones</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 18
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 18);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- HUMEDAD --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">HUMEDAD</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Constantemente Húmedo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 19
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 19);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Frecuentemente Húmedo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 19
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 19);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ocasionalmente Húmedo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 19
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 19);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Casi Nunca</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 19
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 19);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- FRICCIÓN Y CIZALLAMIENTO --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">FRICCIÓN Y CIZALLAMIENTO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Probablemente Importante</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 20
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 20);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problemática</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 20
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 20);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problema Potencial</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 20
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 20);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Problemas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 20
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 20);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- NUTRICIÓN --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">NUTRICIÓN</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Pobre</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 21
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 21);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inadecuada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 21
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 21);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Adecuada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 21
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 21);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Excelente</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 21
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 21);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- PERFUSIÓN --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">PERFUSIÓN</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Extremadamente Comprometida</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 22
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 22);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Comprometida</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 22
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 22);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Adecuada</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 22
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 22);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Excelente</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 22
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 22);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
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
                <span style="font-size: 15px"><b>{{ $puntajeBraden }}</b></span>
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
                <b>Nota:</b> En pacientes pediátricos para riesgo de Úlcera por Presión
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden >= 15) background-color: #1ac43f;@endif" height="20px">Riesgo Bajo</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden >= 15) background-color: #1ac43f;@endif" height="20px">>= 15 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden == 13 || $puntajeBraden == 14) background-color: #FFA600;@endif" height="20px">Riesgo Moderado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden == 13 || $puntajeBraden == 14) background-color: #FFA600;@endif" height="20px">13 - 14 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden >= 2 && $puntajeBraden <= 12) background-color: #FF0000;@endif" height="20px">Riesgo Alto</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeBraden >= 2 && $puntajeBraden <= 12) background-color: #FF0000;@endif" height="20px">≤ 12 Puntos</td>
        </tr>
    </table>
    <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 18px;">
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
