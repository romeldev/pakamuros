<body>

    @php
        $programacion = $reporteAnestesiologo->Programacion;
        $diagnostico = $reporteAnestesiologo->reporteCirujanoDiagnosticos;
        $procedimiento = $reporteAnestesiologo->anestesiologoProcedimientos;
        $anestesia = $reporteAnestesiologo->tipoAnestesia;
        $cirujanos = $reporteAnestesiologo->cirujanos;
        $anestesiologos = $reporteAnestesiologo->anestesiologos;
        $enfermeras = $reporteAnestesiologo->enfermeras;
        $tecnicos = $reporteAnestesiologo->tecnicos;
        $notas = $reporteAnestesiologo->notas;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;
        $edad = date('Y-m-d', strtotime($atencion->Paciente->FechaNacimiento));
        $reporteCirujano = $programacion->ReporteCirujano;
        $diagnosticosPreSop = $programacion->ProgramacionDiagnosticos;
        $cirugiasPropuestas = $programacion->ProgramacionProcedimientos;
        $esEmergencia = $programacion->SolicitudSop->es_emergencia;
        $tipoCirugia = $esEmergencia === null ? 'DIAP' : ($esEmergencia === true ? 'EMER' : 'ELEC');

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
        <tr>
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
        <tr>
            <td colspan="4" class="bg-grey">ANETESIA</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="4" class="bg-grey">CIRUGÍA</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">INICIO</td>
            <td colspan="2">
                @if ($reporteAnestesiologo->InicioAnestesia)
                    {{ $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i ') }}
                @else
                    No disponible
                @endif
            </td>
            <td colspan="2" class="bg-grey">INICIO</td>
            <td colspan="2">
                @if ($reporteAnestesiologo->InicioCirugia)
                    {{ $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i ') }}
                @else
                    No disponible
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">FIN</td>
            <td colspan="2">
                @if ($reporteAnestesiologo->FinAnestesia)
                    {{ $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i ') }}
                @else
                    No disponible
                @endif
            </td>
            <td colspan="2" class="bg-grey">FIN</td>
            <td colspan="2">
                @if ($reporteAnestesiologo->FinCirugia)
                    {{ $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i ') }}
                @else
                    No disponible
                @endif
            </td>
        </tr>
        @php
            $diagnosticos = collect();

            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $cirujano) {
                $diagnosticos = $diagnosticos->merge($cirujano->reporteCirujanoDiagnosticos);
            }
        @endphp

        <tr>
            <td colspan="2" class="bg-grey">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticos as $detalle)
                    {{ $detalle->diagnostico->Codigo . ': ' . $detalle->diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($reporteAnestesiologo->programacion->reporteCirujano as $cirujano)
                    @foreach ($cirujano->reporteCirujanoProcedimientos as $procedimiento)
                        <p>
                            {{ $procedimiento->procedimiento->Codigo ?? 'Código no disponible' }}:
                            {{ $procedimiento->procedimiento->Nombre ?? 'Nombre no disponible' }}
                        </p>
                    @endforeach
                @endforeach
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">TIEMPO DE HOSPITALIZACIÓN:</td>
            <td colspan="6">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">ANESTESIA APLICADA</td>
            <td colspan="6">
                @if (isset($anestesia) && $anestesia)
                    {{ $anestesia->Descripcion }}
                @else
                    No hay datos disponibles
                @endif
            </td>
        </tr>
        <td colspan="8" class="bg-grey">PROFESIONALES DE LA SALUD</td>
        </tr>
        @foreach ($reporteAnestesiologo->programacion->reporteCirujano as $reporteCirujano)
            @foreach ($reporteCirujano->cirujanos as $cirujano)
                <tr>
                    <td colspan="2" class="bg-grey">CIRUJANOS(AS)</td>
                    <td colspan="8">
                        {{ $cirujano->ApellidoPaterno }} {{ $cirujano->ApellidoMaterno }} {{ $cirujano->Nombres }}
                    </td>
                </tr>
            @endforeach



            @foreach ($reporteCirujano->enfermeras as $enfermera)
                <tr>
                    <td colspan="2" class="bg-grey">ENFERMERO(A)</td>
                    <td colspan="8">
                        {{ $enfermera->ApellidoPaterno }} {{ $enfermera->ApellidoMaterno }} {{ $enfermera->Nombres }}
                    </td>
                </tr>
            @endforeach

            @foreach ($reporteCirujano->tecnicos as $tecnico)
                <tr>
                    <td colspan="2" class="bg-grey">TÉCNICOS ENFERMEROS(AS)</td>
                    <td colspan="8">
                        {{ $tecnico->ApellidoPaterno }} {{ $tecnico->ApellidoMaterno }} {{ $tecnico->Nombres }}
                    </td>
                </tr>
            @endforeach
        @endforeach
        @foreach ($reporteAnestesiologo->anestesiologos as $anestesiologo)
            <tr>
                <td colspan="2" class="bg-grey">ANESTESIÓLOGOS(AS)</td>
                <td colspan="8">
                    {{ $anestesiologo->ApellidoPaterno }} {{ $anestesiologo->ApellidoMaterno }}
                    {{ $anestesiologo->Nombres }}
                </td>
            </tr>
        @endforeach

        <tr>
            <td colspan="8" class="bg-grey">NOTA ANESTESIOLÓGICA</td>
        </tr>


        @foreach ($reporteAnestesiologo->notasQuirurgicas as $nota)
            <tr>
                <td colspan="2" class="bg-grey">DATOS OBJETIVOS</td>
                <td colspan="6">
                    {{ $nota->DatosObjetivos }}
                </td>
            </tr>
        @endforeach
        @foreach ($reporteAnestesiologo->notasQuirurgicas as $nota)
            <tr>
                <td colspan="2" class="bg-grey">DATOS SUBJETIVOS</td>
                <td colspan="6">
                    {{ $nota->DatosSubjetivos }}
                </td>
            </tr>
        @endforeach
        @foreach ($reporteAnestesiologo->notasQuirurgicas as $nota)
            <tr>
                <td colspan="2" class="bg-grey">APRECIACIÓN</td>
                <td colspan="6">
                    {{ $nota->Apreciacion }}
                </td>
            </tr>
        @endforeach
        @foreach ($reporteAnestesiologo->notasQuirurgicas as $nota)
            <tr>
                <td colspan="2" class="bg-grey">PLAN PREANESTÉSICA</td>
                <td colspan="6">
                    {{ $nota->PlanPreanestesica }}
                </td>
            </tr>
        @endforeach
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
