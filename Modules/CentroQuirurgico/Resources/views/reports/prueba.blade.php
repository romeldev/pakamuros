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

        $diagnosticosPostSop = $reporteAnestesiologo->ReporteAnestesiologoDiagnosticos;
        $cirugiasRealizadas = $reporteAnestesiologo->ReporteAnestesiologoProcedimientos;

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
        @php
            $programacion = $reporteAnestesiologo->programacion ?? null;
        @endphp

        @if ($programacion && $programacion->reporteCirujano->isNotEmpty())
            @foreach ($programacion->reporteCirujano as $reporteCirujano)
                <tr>
                    <td colspan="4" class="bg-grey">ANESTESIA</td>
                    <td colspan="4" class="bg-grey">CIRUGÍA</td>
                </tr>
                <tr>
                    <td colspan="2" class="bg-grey">INICIO</td>
                    <td colspan="2">
                        {{ $reporteAnestesiologo && $reporteAnestesiologo->InicioAnestesia
                            ? $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i')
                            : 'No disponible' }}
                    </td>
                    <td colspan="2" class="bg-grey">INICIO</td>
                    <td colspan="2">
                        {{ $reporteAnestesiologo->InicioCirugia ? $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i') : 'No disponible' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="bg-grey">FIN</td>
                    <td colspan="2">
                        {{ $reporteAnestesiologo && $reporteAnestesiologo->FinAnestesia
                            ? $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i')
                            : 'No disponible' }}
                    </td>
                    <td colspan="2" class="bg-grey">FIN</td>
                    <td colspan="2">
                        {{ $reporteAnestesiologo->FinCirugia ? $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i') : 'No disponible' }}
                    </td>
                </tr>
            @endforeach
        @else
            {{-- Mostrar solo anestesia si no hay cirugía --}}
            <tr>
                <td colspan="4" class="bg-grey">ANESTESIA</td>
                <td colspan="4" class="bg-grey">CIRUGÍA</td>
            </tr>
            <tr>
                <td colspan="2" class="bg-grey">INICIO</td>
                <td colspan="2">
                    {{ $reporteAnestesiologo && $reporteAnestesiologo->InicioAnestesia
                        ? $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i')
                        : 'No disponible' }}
                </td>
                <td colspan="4" class="text-muted text-center">No hay reporte de cirugía</td>
            </tr>
            <tr>
                <td colspan="2" class="bg-grey">FIN</td>
                <td colspan="2">
                    {{ $reporteAnestesiologo && $reporteAnestesiologo->FinAnestesia
                        ? $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i')
                        : 'No disponible' }}
                </td>
                <td colspan="4"></td>
            </tr>
        @endif

        {{-- @php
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
            <td colspan="2" class="bg-grey ">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPostSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo . ': ' . $detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey ">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($cirugiasRealizadas as $detalle)
                    {{ $detalle->Procedimiento->Codigo . ': ' . $detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr> --}}

        @php
            // Unir diagnósticos
            $diagnosticosCombinados = collect();

            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $cirujano) {
                $diagnosticosCombinados = $diagnosticosCombinados->merge($cirujano->reporteCirujanoDiagnosticos);
            }

            if (isset($diagnosticosPostSop)) {
                $diagnosticosCombinados = $diagnosticosCombinados->merge($diagnosticosPostSop);
            }

            // Unir procedimientos
            $procedimientosCombinados = collect();

            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $cirujano) {
                $procedimientosCombinados = $procedimientosCombinados->merge($cirujano->reporteCirujanoProcedimientos);
            }

            if (isset($cirugiasRealizadas)) {
                $procedimientosCombinados = $procedimientosCombinados->merge($cirugiasRealizadas);
            }
        @endphp

        <tr>
            <td colspan="2" class="bg-grey">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosCombinados as $detalle)
                    {{ $detalle->diagnostico->Codigo ?? ($detalle->Diagnostico->Codigo ?? '') }}:
                    {{ $detalle->diagnostico->Descripcion ?? ($detalle->Diagnostico->Descripcion ?? '') }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($procedimientosCombinados as $detalle)
                    {{ $detalle->procedimiento->Codigo ?? ($detalle->Procedimiento->Codigo ?? 'Código no disponible') }}:
                    {{ $detalle->procedimiento->Nombre ?? ($detalle->Procedimiento->Nombre ?? 'Nombre no disponible') }}<br>
                @endforeach
            </td>
        </tr>
        {{-- <tr>
            <td colspan="2" class="bg-grey">TIEMPO DE HOSPITALIZACIÓN:</td>
            <td colspan="6">
            </td>
        </tr> --}}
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
        {{-- <td colspan="8" class="bg-grey">PROFESIONALES DE LA SALUD</td>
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
        @endforeach --}}
        <tr>
            <td colspan="8" class="bg-grey font-weight-bold">PROFESIONALES DE LA SALUD</td>
        </tr>

        {{-- CIRUJANOS(AS) --}}
        @php
            $cirujanos = [];
            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $reporteCirujano) {
                foreach ($reporteCirujano->cirujanos as $cirujano) {
                    $cirujanos[] = "{$cirujano->ApellidoPaterno} {$cirujano->ApellidoMaterno} {$cirujano->Nombres}";
                }
            }
        @endphp
        @if (count($cirujanos))
            <tr>
                <td colspan="2" class="bg-grey">CIRUJANOS(AS)</td>
                <td colspan="8">{{ implode(', ', $cirujanos) }}</td>
            </tr>
        @endif

        {{-- ENFERMEROS(AS) --}}
        @php
            $enfermeros = [];
            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $reporteCirujano) {
                foreach ($reporteCirujano->enfermeras as $enfermera) {
                    $enfermeros[] = "{$enfermera->ApellidoPaterno} {$enfermera->ApellidoMaterno} {$enfermera->Nombres}";
                }
            }
        @endphp
        @if (count($enfermeros))
            <tr>
                <td colspan="2" class="bg-grey">ENFERMERO(A)</td>
                <td colspan="8">{{ implode(', ', $enfermeros) }}</td>
            </tr>
        @endif

        {{-- TÉCNICOS ENFERMEROS(AS) --}}
        @php
            $tecnicos = [];
            foreach ($reporteAnestesiologo->programacion->reporteCirujano as $reporteCirujano) {
                foreach ($reporteCirujano->tecnicos as $tecnico) {
                    $tecnicos[] = "{$tecnico->ApellidoPaterno} {$tecnico->ApellidoMaterno} {$tecnico->Nombres}";
                }
            }
        @endphp
        @if (count($tecnicos))
            <tr>
                <td colspan="2" class="bg-grey">TÉCNICOS ENFERMEROS(AS)</td>
                <td colspan="8">{{ implode(', ', $tecnicos) }}</td>
            </tr>
        @endif

        {{-- ANESTESIÓLOGOS(AS) --}}
        @php
            $anestesiologos = [];
            foreach ($reporteAnestesiologo->anestesiologos as $anestesiologo) {
                $anestesiologos[] = "{$anestesiologo->ApellidoPaterno} {$anestesiologo->ApellidoMaterno} {$anestesiologo->Nombres}";
            }
        @endphp
        @if (count($anestesiologos))
            <tr>
                <td colspan="2" class="bg-grey">ANESTESIÓLOGOS(AS)</td>
                <td colspan="8">{{ implode(', ', $anestesiologos) }}</td>
            </tr>
        @endif


        <tr>
            <td colspan="8" class="bg-grey">NOTA ANESTESIOLÓGICA </td>
        </tr>
        @if ($reporteAnestesiologo->notasQuirurgicas)
            <tr>
                <td colspan="2" class="bg-grey">DATOS OBJETIVOS</td>
                <td colspan="6">{{ $reporteAnestesiologo->notasQuirurgicas->DatosObjetivos }}</td>
            </tr>
            <tr>
                <td colspan="2" class="bg-grey">DATOS SUBJETIVOS</td>
                <td colspan="6">{{ $reporteAnestesiologo->notasQuirurgicas->DatosSubjetivos }}</td>
            </tr>
            <tr>
                <td colspan="2" class="bg-grey">APRECIACIÓN</td>
                <td colspan="6">{{ $reporteAnestesiologo->notasQuirurgicas->Apreciacion }}</td>
            </tr>
            <tr>
                <td colspan="2" class="bg-grey">PLAN PREANESTÉSICA</td>
                <td colspan="6">{{ $reporteAnestesiologo->notasQuirurgicas->PlanPreanestesica }}</td>
            </tr>
        @else
            <tr>
                <td colspan="8" class="text-center text-muted">No hay nota quirúrgica disponible.</td>
            </tr>
        @endif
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
<style scoped>
    tr {
        page-break-inside: avoid;
    }
</style>
