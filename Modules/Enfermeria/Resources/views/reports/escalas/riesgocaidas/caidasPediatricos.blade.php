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

        $genero = $escaladetalle->atencion->paciente->IdTipoSexo;

        $puntajeEdad = 0;
        $puntajeGenero = 0;

        switch ($edad) {
            case ($edad < 3):
                $puntajeEdad = 4;
                break;
            case ($edad >= 3 && $edad < 7):
                $puntajeEdad = 3;
                break;
            case ($edad >= 7 && $edad < 13):
                $puntajeEdad = 2;
                break;
            case ($edad >= 13):
                $puntajeEdad = 1;
                break;
            default:
                $puntajeEdad = 0; // Por si la edad no es válida
                break;
        }
        // $puntajeHumpty = $escaladetalle->escalaDetalles->where('Puntaje')->first()->Puntaje;

        $puntajeHumpty = optional($escaladetalle->escalaDetalles->where('IdSubescala', 3)->first())->Puntaje;
        $puntajeBraden = optional($escaladetalle->escalaDetalles->where('IdSubescala', 4)->first())->Puntaje;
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
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->EdadText }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $escaladetalle->atencion->CamaEgreso->Codigo  }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->NumeroHistoria }}</td>
        </tr>
    </table>
    <br>
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                            EVALUACIÓN DE RIESGO DE CAIDAS <br>
                            ESCALA HUMPTY DUMPTY
                        </td>
                    </tr>
                    {{-- ITEMS Y RESPUESTA --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="100px" height="60px">ITEMS</td>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px">RESPUESTA</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="80px">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    {{-- EDAD --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">EDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Menos de 3 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 4 ? 4 : null }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">De 3 - 7 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 3 ? 3 : null }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">De 7 - 13 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 2 ? 2 : null }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Más de 13 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeEdad == 1 ? 1 : null }}</td>
                    </tr>
                    {{-- GÉNERO --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">GÉNERO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Hombre</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $genero == 1 ? 2 : null }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Mujer</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $genero == 2 ? 1 : null }}</td>
                    </tr>
                    {{-- DIAGNÓSTICO --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DIAGNÓSTICO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problemas Neurológicos</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones de Oxigenación</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Transtorno Psíquico o de conducta</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Otro Diagnóstico</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">No conoce sus limitaciones</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Se le olvida sus limitaciones</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado en sus propías capacidades</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Historia de caidas de bebé o niño pequeño desde la cama</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Utiliza dispositivos de ayuda en la cuna, iluminación, muebles</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Paciente en la cama</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Paciente que deambula</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Dentro de 24 horas</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Dentro de 48 horas</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Más de 48 horas/ninguna</td>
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
                        <td style="text-alignleft; vertical-align: middle; border: 1px solid black;" height="60px">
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Uno de los medicamentos antes mencionados</td>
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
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
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b>{{ $puntajeHumpty }}</b></span>
                        </td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    <tr>
                        {{-- <td rowspan="31" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="5%" height="70px">
                            <span style="font-size: 8px;">
                                TOLERANCIA DE LA PIEL Y LOS TEJIDOS DE SOPORTE
                            </span>
                        </td> --}}

                        <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px" width="95%" >
                            VALORACIÓN DE RIESGO DE ÚLCERAS POR PRESIÓN <br> Escala Braden Q (1 MES - 14 AÑOS)
                        </td>
                    </tr>
                    {{-- ITEMS Y RESPUESTA --}}
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px" width="90px">ITEMS</td>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px">RESPUESTA</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                            <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>

                    </tr>
                    {{-- MOVILIDAD --}}
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">MOVILIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Completamente Inmóvil</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%">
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
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">ACTIVIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Encamado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%">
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
            </td>
        </tr>
        <tr>
            <td width="50%">
                <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
                    {{-- NIVEL DE RIESGO --}}
                    <tr>
                        <td width="250px" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>NIVEL DE RIESGO</b></td>
                        <td width="180px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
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
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    {{-- NIVEL DE RIESGO --}}
                    <tr>
                        <td width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>NIVEL DE RIESGO</b></td>
                        <td width="50%" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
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
            </td>
        </tr>
    </table>
    <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
