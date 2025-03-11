<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pacientes Adultos</title>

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

        $puntajeDownton = optional($escaladetalle->escalaDetalles->where('IdSubescala', 1)->first())->Puntaje;
        // $puntajeNorton = optional($escaladetalle->escalaDetalles->where('IdSubescala', 2)->first())->Puntaje;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE PACIENTES ADULTOS</h2>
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
                EVALUACIÓN DE RIESGO DE CAIDAS EN PACIENTES ADULTOS <br>
                ESCALA DE DOWNTON
            </td>
        </tr>
        {{-- VARIABLES --}}
        <tr>
            <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="70px">VARIABLES</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
        </tr>
        {{-- CAIDAS PREVIAS --}}
        <tr>
            <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">CAIDAS PREVIAS</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px" width="500px">SI</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 1
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 1);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">NO</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 1
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 1);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- USO DE MEDICAMENTOS --}}
        <tr>
            <td rowspan="7" style="text-align: center; vertical-align: middle; border: 1px solid black;">USO DE MEDICAMENTOS</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Ninguno</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Tranquilizantes/Sedantes</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Diuréticos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 5)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Hipotensores (No diuréticos)</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 6)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Antiparkinsorianos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 7)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Antidepresivos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 8)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Otros Medicamentos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 2
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 2);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 9)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- DÉFICIT SENSORIAL --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DÉFICIT SENSORIAL</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Ninguno</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 3
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 3);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 10)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Alteraciones Visuales</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 3
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 3);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 11)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Alteraciones Auditivas</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 3
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 3);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 12)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Extremidades (ICTUS)</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 3
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 3);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 13)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- ESTADO MENTAL --}}
        <tr>
            <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO MENTAL</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Orientado</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 4
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 4);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Confuso</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 4
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 4);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- DEAMBULACIÓN --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DEAMBULACIÓN</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Normal</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 5
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 5);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 16)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Segura con Ayuda</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 5
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 5);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 17)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">Insegura con Ayuda/Sin Ayuda</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 5
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 5);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 18)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">No Deambula</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 5
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 5);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->IdValorCampo == 19)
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
                <span style="font-size: 15px"><b>{{ $puntajeDownton }}</b></span>
            </td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
        {{-- PUNTAJE --}}
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <b>Nota:</b> En pacientes con agitación psicomotriz de inmediato ser considerado puntaje alto
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton >= 3) background-color: #FF0000;@endif" height="20px">3 a Más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton >= 3) background-color: #FF0000;@endif" height="20px">Alto Riesgo</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton == 2 || $puntajeDownton == 1) background-color: #FFA600;@endif" height="20px">1 a 2</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton == 2 || $puntajeDownton == 1) background-color: #FFA600;@endif" height="20px">Mediano</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton == 0 && $puntajeDownton !=null) background-color: #1ac43f;@endif" height="20px">0</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeDownton == 0 && $puntajeDownton !=null) background-color: #1ac43f;@endif" height="20px">Bajo Riesgo</td>
        </tr>
    </table>
    <br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
