
<body>

    @php
        $programacion = $reporteAnestesiologo->Programacion;
       /// $programacion = $reporteAnestesiologo->NotasQuirurgicas;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;
        // $edad = $atencion->Paciente->FechaNacimiento;
        $edad = date('Y-m-d', strtotime($atencion->Paciente->FechaNacimiento));

        $reporteCirujano = $programacion->ReporteCirujano;

        $diagnosticosPostSop = $reporteCirujano->ReporteCirujanoDiagnosticos;
        $cirugiasRealizadas = $reporteCirujano->ReporteCirujanoProcedimientos;

        $diagnosticosPreSop = $programacion->ProgramacionDiagnosticos;
        $cirugiasPropuestas = $programacion->ProgramacionProcedimientos;

        $esEmergencia = $programacion->SolicitudSop->es_emergencia;

        $tipoCirugia = $esEmergencia===null? 'DIAP': ($esEmergencia===true? 'EMER' : 'ELEC');


    @endphp

    <table border="1">
        {{-- <tr>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
        </tr> --}}
     

        <tr >
            <td colspan="2" class="bg-grey">DIAGNÓSTICO PRE SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPreSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo . ': ' . $detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">CIRUGÍA PROPUESTA:</td>
            <td colspan="6">
                @foreach ($cirugiasPropuestas as $detalle)
                    {{ $detalle->Procedimiento->Codigo . ': ' . $detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>
        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="4" class="bg-grey">ANETESIA</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="4" class="bg-grey">CIRUGÍA</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey ">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i ') }}</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="2" class="bg-grey">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i ') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i ') }}</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="2" class="bg-grey" >FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i ') }}</td>
        </tr>

        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="2" class="bg-grey">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPostSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo . ': ' . $detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($cirugiasRealizadas as $detalle)
                    {{ $detalle->Procedimiento->Codigo . ': ' . $detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">TIEMPO DE HOSPITALIZACIÓN:</td>
            <td colspan="6">
            </td>
        </tr>
        <tr>
            <td colspan="3">
                @if ($tipoCirugia == 'ELEC')
                    <b>(X)</b>
                @else
                    <b>(&nbsp;)</b>
                @endif
                ELECTIVA
            </td>
            <td colspan="2">
                @if ($tipoCirugia == 'EMER')
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                EMERGENCIA
            </td>
            <td colspan="3">
                @if ($tipoCirugia == 'DIAP')
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                DIA/PROCEDIMIENTO
            </td>
        </tr>
        {{-- <tr>
            <td colspan="2" class="bg-grey">TRATAMIENTO PRE SOP:</td>
            <td colspan="6">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">COMPLICACIONES PRE SOP:</td>
            <td colspan="6">
            </td>
        </tr> --}}

        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}
        <tr>
            <td colspan="2" class="bg-grey" rowspan="2">RECUENTO DE GASAS:</td>
            <td colspan="3" class="bg-grey">COMPLETA</td>
            <td colspan="3" class="bg-grey">INCOMPLETA</td>
        </tr>
        <tr>
            {{-- Resultado de "Completa" --}}
            <td colspan="3" class="text-center">
                @if ($reporteCirujano->IdTipoRecuentoGasa == 1)
                    ✔
                @else
                    ☐
                @endif
            </td>
            
            {{-- Resultado de "Incompleta" --}}
            <td colspan="3" class="text-center">
                @if ($reporteCirujano->IdTipoRecuentoGasa == 2)
                    <div class="text-italic">
                        ✔  {{ $reporteCirujano->RecuentoGasasObservacion }}
                    </div>
                @else
                    ☐
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="8" class="bg-grey">DRENAJES</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">TABULAR</td>
            <td colspan="2" class="bg-grey">LAMINAR</td>
            <td colspan="2" class="bg-grey">MIXTO</td>
            <td colspan="2" class="bg-grey">OTROS</td>
        </tr>
        <tr>
            {{-- Drenajes Tabulares --}}
            <td colspan="2">
                    @foreach ($reporteCirujano->reporteCirujanoDrenajes as $detalle)
                        @if ($detalle->IdTipoDrenaje == 1)
                          {{ $detalle->Observacion }}
                        @endif
                    @endforeach
            </td>
        
            {{-- Drenajes Laminares --}}
            <td colspan="2">
                    @foreach ($reporteCirujano->reporteCirujanoDrenajes as $detalle)
                        @if ($detalle->IdTipoDrenaje == 2)
                          {{ $detalle->Observacion }}
                        @endif
                    @endforeach
            </td>
        
            {{-- Drenajes Mixtos --}}
            <td colspan="2">
                    @foreach ($reporteCirujano->reporteCirujanoDrenajes as $detalle)
                        @if ($detalle->IdTipoDrenaje == 3)
                          {{ $detalle->Observacion }}
                        @endif
                    @endforeach
            </td>
        
            {{-- Otros Drenajes --}}
            <td colspan="2">
                    @foreach ($reporteCirujano->reporteCirujanoDrenajes as $detalle)
                        @if ($detalle->IdTipoDrenaje == 4)
                          {{ $detalle->Observacion }}
                        @endif
                    @endforeach
            </td>
        </tr>
        


        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="2" class=" bg-grey">INDUCCIÓN</td>
            <td colspan="2" class=" bg-grey">MANTENIMIENTO</td>
            <td colspan="2" class=" bg-grey">RECUPERACIÓN POST ANESTESICA</td>
            <td colspan="2" class=" bg-grey ">CONDICIONES AL ABANDONAR SOP</td>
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

        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="4" class=" bg-grey">INDICACIONES</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="4" class=" bg-grey">DESTINO DEL PACIENTE</td>
        </tr>
        <tr>
            <td colspan="4">
                {{ $reporteAnestesiologo->Indicaciones }}
            </td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="4">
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
