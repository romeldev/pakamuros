<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala TISS-28</title>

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

        $puntajeTiss = optional($escaladetalle->escalaDetalles->where('IdSubescala', 20)->first())->Puntaje;

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>ESCALA TISS-28 (Therapeutic Intervention Scoring System - 28 ítems)</h2>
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
                GRAVEDAD DEL PACIENTE Y LA NECESIDAD DE RECURSOS <br> Escala TISS-28
            </td>
        </tr>
        {{-- VARIABLES --}}
        <tr>
            <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="50px">VARIABLES</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="70px">Fecha: <br>
                <span style="font-size: 10px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
        </tr>
        {{-- ACTIVIDADES BÁSICAS --}}
        <tr>
            <td rowspan="7" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="100px">ACTIVIDADES BÁSICAS</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="640px">
                Vigilancia estándar. Signos vitales horarios, registro regular y cálculo de balance hídrico
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 75
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 75);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Laboratorio. Investigaciones bioquímicas y microbiológicas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 76
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 76);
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
                Medicación única. Intravenosa, intramuscular, subcutánea, y/u oral (Ej. SNG)
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 77
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 77);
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
                Medicación intravenosa múltiple. Más de un medicamento, dosis únicas o infusiones
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 77
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 77);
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
                Cambios rutinarios de ropa. Cuidado y prevención de úlceras de decúbito y cambios diarios de ropa
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 78
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 78);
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
                Cambios frecuentes de ropa. Al menos una vez por turno y/o cuidado extenso de herida
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 79
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 79);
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
                Cuidado de drenajes. Todos, excepto SNG
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 80
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 80);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- APOYO VENTILATORIO --}}
        <tr>
            <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">APOYO VENTILATORIO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Ventilación mecánica. Cualquier forma de ventilación mecánica/asistida con o sin PEEP,
                con o sin relajante muscular; respiración espontánea con PEEP
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 81
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 81);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Apoyo ventilatorio suplementario. Respiración espontánea a través de una cánula endotraqueal sin PEEP;
                oxígeno suplementario por cualquier método, excepto si aplican parámetros de ventilación mecánica
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 81
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 81);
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
                Cuidado de vía aérea artificial. Cánula endotraqueal o traqueostomía
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 82
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 82);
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
                Tratamiento para mejorar la función pulmonar. Fisioterapia torácica, inspirometría incentiva, inhaloterapia, succión intratraqueal
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 83
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 83);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- APOYO CARDIOVASCULAR --}}
        <tr>
            <td rowspan="7" style="text-align: center; vertical-align: middle; border: 1px solid black;">APOYO CARDIOVASCULAR</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Un solo vasoactivo. Cualquier droga Vasoactiva
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 84
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 84);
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
                Múltiples vasoactivos. Más de un vasoactivo, independientemente del tipo y dosis
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 84
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 84);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Reemplazo intravenoso de grandes pérdidas hídricas. Administración de líquidos > 3 L/m2 día, independientemente del tipo de líquido administrado
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 85
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 85);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Catéter arterial periférico
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 86
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 86);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Vigilancia de aurícula izquierda. Catéter arterial pulmonar con o sin medición de gasto cardiaco
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 87
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 87);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Catéter venoso central
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 88
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 88);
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
                Reanimación cardiopulmonar después de paro en las últimas 24 horas (no incluye el golpe precordial)
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 89
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 89);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- APOYO RENAL --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">APOYO RENAL</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Técnicas de sustitución de la función renal
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 90
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 90);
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
                Medición del gasto urinario (Ej. Con sonda vesical)
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 91
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 91);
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
                Diuresis activa (Ej. furosemida > 2.5 m g/kg día para sobrecarga)
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 92
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 92);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- APOYO NEUROLÓGICO --}}
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">APOYO NEUROLÓGICO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Medición de la presión intracraneal
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 93
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 93);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- APOYO METABÓLICO --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">APOYO METABÓLICO</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Tratamiento de acidosis/alcalosis metabólica complicada
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 94
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 94);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Nutrición parenteral
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 95
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 95);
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
                Nutrición enteral. A través de la SNG u otra ruta gastrointestinal (Ej. Yeyunostomía)
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 96
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 96);
                    @endphp

                    @if ($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2)
                        {{ $campoDiagnostico->valorCampo->Valor }}
                    @else
                        {{ null }}
                    @endif
                @endforeach
            </td>
        </tr>
        {{-- INTERVENCONES ESPECÍFICAS --}}
        <tr>
            <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">INTERVENCONES ESPECÍFICAS</td>
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Intervención específica única en la UCI. Intubación naso/orotraqueal, introducción de marcapasos,
                cardioversión, cirugía de emergencia en las últimas 24 horas
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 97
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 97);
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
                Intervenciones específicas múltiples en la UCI. Más de una de las descritas arriba
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 97
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 97);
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
            <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">
                Intervenciones específicas fuera de la UCI
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                @foreach ($escaladetalle->escalaDetalles as $detalle)
                    @php
                        // Buscar en los camposDetalle el que tenga IdCampo == 98
                        $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 98);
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
            <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">PUNTAJE OBTENIDO</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <span style="font-size: 15px"><b>{{ $puntajeTiss }}</b></span>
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
            <td rowspan="5" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <b>Nota:</b> La escala mide la gravedad del paciente y la necesidad de recursos en pacientes críticos.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss <= 9) background-color: #1ac43f;@endif" height="20px">En Observación</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss <= 9) background-color: #1ac43f;@endif" height="20px">0 - 9 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 10 && $puntajeTiss <= 19) background-color: #FFA600;@endif" height="20px">Vigilancia Activa</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 10 && $puntajeTiss <= 19) background-color: #FFA600;@endif" height="20px">10 - 19 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 20 && $puntajeTiss <= 39) background-color: #967969;@endif" height="20px">Vigilancia Intensiva</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 20 && $puntajeTiss <= 39) background-color: #967969;@endif" height="20px">20 - 39 Puntos</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 40) background-color: #FF0000;@endif" height="20px">Terapéutica Intensiva</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            @if($puntajeTiss >= 40) background-color: #FF0000;@endif" height="20px">De 40 a más Puntos</td>
        </tr>
    </table>
    <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -10px;">
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
