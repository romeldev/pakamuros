<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>

    {{-- <link rel="stylesheet" href="{{ asset('/css/reporte-cqx.css') }}"> --}}
    {!! cssInLine('/css/reporte-cqx.css') !!}


</head>
<body>

    @php
        $programacion = $reporteAnestesiologo->Programacion;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;


        $reporteCirujano = $programacion->ReporteCirujano;

        $diagnosticosPostSop = $reporteCirujano->ReporteCirujanoDiagnosticos;
        $cirugiasRealizadas = $reporteCirujano->ReporteCirujanoProcedimientos;

        $diagnosticosPreSop = $programacion->ProgramacionDiagnosticos;
        $cirugiasPropuestas = $programacion->ProgramacionProcedimientos;

    @endphp

    <table border="0">
        <tr>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
        </tr>
        <tr>
            <td colspan="8" class="text-center text-bold" style="font-size: 24px">
                REPORTE ANESTESIÓLOGO
            </td>
        </tr>
        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="8" class="text-bold">
                PACIENTE: {{ $paciente->NombreCompleto }} <br>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                N° Historia: {{ $paciente->NumeroHistoria }} <br>
                N° Archivo: {{ $paciente->NumeroArchivo }}
            </td>
            <td colspan="2">
                Sexo: {{ $paciente->Sexo->Descripcion }} <br>
                Edad: {{ $atencion->EdadText }}
            </td>
            <td colspan="2">
                Cuenta: {{ $atencion->IdCuenta }} <br>
                Financiamiento: {{ $atencion->TipoFinanciamiento->Descripcion }}
            </td>
            <td colspan="2">

            </td>
        </tr>
        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="2" class="text-bold">DIAGNÓSTICO PRE SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPreSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo.': '.$detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="text-bold">CIRUGÍA PROPUESTA:</td>
            <td colspan="6">
                @foreach ($cirugiasPropuestas as $detalle)
                    {{ $detalle->Procedimiento->Codigo.': '.$detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>
        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="3" class="text-bold">ANETESIA</td>
            <td colspan="2"></td>
            <td colspan="3" class="text-bold">CIRUGÍA</td>
        </tr>
        <tr>
            <td colspan="1" class="text-bold">Inicio</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i A') }}</td>
            <td colspan="2"></td>
            <td colspan="1" class="text-bold">Inicio</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i A') }}</td>
        </tr>
        <tr>
            <td colspan="1" class="text-bold">Fin</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i A') }}</td>
            <td colspan="2"></td>
            <td colspan="1" class="text-bold">Fin</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i A') }}</td>
        </tr>

        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="2" class="text-bold">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPostSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo.': '.$detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="text-bold">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($cirugiasRealizadas as $detalle)
                    {{ $detalle->Procedimiento->Codigo.': '.$detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>

        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="3" class="text-bold">RECUENTO DE GASAS</td>
            <td colspan="2"></td>
            <td colspan="3" class="text-bold">DRENAJES</td>
        </tr>
        <tr>
            <td colspan="3">
                {{ $reporteCirujano->RecuentoGasa->Descripcion }}

                @if ($reporteCirujano->IdTipoRecuentoGasa == 2)
                    <div class="text-italic">
                        {{ $reporteCirujano->RecuentoGasasObservacion }}
                    </div>
                @endif
            </td>
            <td colspan="2"></td>
            <td colspan="3">
                <ul style="margin:0; padding-left: 20px">
                    @foreach ($reporteCirujano->reporteCirujanoDrenajes as $detalle)
                        <li>
                            {{ $detalle->Drenaje->Descripcion }} ({{ $detalle->Cantidad }})
                            @if ($detalle->Observacion)
                                <div class="text-italic">{{ $detalle->Observacion }}</div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>

        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="2" class="text-bold text-center">INDUCCIÓN</td>
            <td colspan="2" class="text-bold text-center">MANTENIMIENTO</td>
            <td colspan="2" class="text-bold text-center">RECUPERACIÓN POST ANESTESICA</td>
            <td colspan="2" class="text-bold text-center">CONDICIONES AL ABANDONAR SOP</td>
        </tr>
        <tr>
            <td colspan="2">
                {{ $reporteAnestesiologo->Induccion }}
            </td>
            <td colspan="2">
                {{ $reporteAnestesiologo->Mantenimiento }}
            </td>
            <td colspan="2">
                {{ $reporteAnestesiologo->RecuperacionPostAnestesica }}
            </td>
            <td colspan="2">
                {{ $reporteAnestesiologo->CondicionAbandonarSop }}
            </td>
        </tr>

        <tr><td colspan="8">&nbsp;</td></tr>

        <tr>
            <td colspan="3" class="text-bold">INDICACIONES</td>
            <td colspan="2"></td>
            <td colspan="3" class="text-bold">DESTINO DEL PACIENTE</td>
        </tr>
        <tr>
            <td colspan="3">
                {{ $reporteAnestesiologo->Indicaciones }}
            </td>
            <td colspan="2"></td>
            <td colspan="3">
                {{ $reporteAnestesiologo->DestinoPaciente->Descripcion }}

                @if ($reporteAnestesiologo->IdDestinoPaciente == 4)
                    : {{ $reporteAnestesiologo->ServicioDestino->Nombre }}
                @endif

                @if ($reporteAnestesiologo->IdDestinoPaciente == 5)
                    : {{ $reporteAnestesiologo->OtroDestinoPaciente }}
                @endif
            </td>
        </tr>

    </table>
</body>
</html>
