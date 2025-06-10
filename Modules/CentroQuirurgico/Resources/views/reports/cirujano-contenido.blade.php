<body>
    @php
        $programacion = $reporteCirujano->Programacion;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;
        $cirujanos = $reporteCirujano->cirujanos;
        $anestesiologos = $reporteCirujano->anestesiologos;
        $enfermeras = $reporteCirujano->enfermeras;
        $tecnicos = $reporteCirujano->tecnicos;
        $reporteAnestesiologo = $programacion->ReporteAnestesiologo;
        $diagnosticosPostSop = $reporteCirujano->ReporteCirujanoDiagnosticos;
        $cirugiasRealizadas = $reporteCirujano->ReporteCirujanoProcedimientos;
        $drenajescirujias = $reporteCirujano->reporteCirujanoDrenajes;
        $diagnosticosPreSop = $programacion->ProgramacionDiagnosticos;
        $cirugiasPropuestas = $programacion->ProgramacionProcedimientos;
        $esEmergencia = $programacion->SolicitudSop->es_emergencia;
        $tipoCirugia = $esEmergencia === null ? 'DIAP' : ($esEmergencia === true ? 'EMER' : 'ELEC');

    @endphp
    <table border="0">
        <td colspan="8" class="bg-grey">TIPO</td>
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

        @if ($reporteCirujano->programacion->reporteAnestesiologo->isNotEmpty())
            @foreach ($reporteCirujano->programacion->reporteAnestesiologo as $reporteAnestesiologo)
                <tr>
                    <td colspan="4" class="bg-grey">ANESTESIA</td>
                    <td colspan="4" class="bg-grey">CIRUGÍA</td>
                </tr>
                <tr>
                    <td colspan="2" class="bg-grey">INICIO</td>
                    <td colspan="2">
                        <span class="fecha-hora">
                            {{ $reporteAnestesiologo->InicioAnestesia ? $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i') : 'No disponible' }}
                        </span>
                    </td>
                    <td colspan="2" class="bg-grey">INICIO</td>
                    <td colspan="2">
                        <span class="fecha-hora">
                            {{ $reporteAnestesiologo->InicioCirugia ? $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i') : 'No disponible' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="bg-grey">FIN</td>
                    <td colspan="2">
                        <span class="fecha-hora">
                            {{ $reporteAnestesiologo->FinAnestesia ? $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i') : 'No disponible' }}
                        </span>
                    </td>
                    <td colspan="2" class="bg-grey">FIN</td>
                    <td colspan="2">
                        <span class="fecha-hora">
                            {{ $reporteAnestesiologo->FinCirugia ? $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i') : 'No disponible' }}
                        </span>
                    </td>
                </tr>
            @endforeach
        @else
            {{-- Si no hay anestesia, mostrar solo cirugía --}}
            <tr>
                <td colspan="4" class="bg-grey">ANESTESIA</td>
                <td colspan="4" class="bg-grey">CIRUGÍA</td>
            </tr>
            <tr>
                <td colspan="4" class="text-center text-muted">No hay datos de anestesia</td>
                <td colspan="2" class="bg-grey">INICIO</td>
                <td colspan="2">
                    <span class="fecha-hora">
                        {{ $reporteCirujano->InicioCirugia ? $reporteCirujano->InicioCirugia->format('d/m/Y H:i') : 'No disponible' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="2" class="bg-grey">FIN</td>
                <td colspan="2">
                    <span class="fecha-hora">
                        {{ $reporteCirujano->FinCirugia ? $reporteCirujano->FinCirugia->format('d/m/Y H:i') : 'No disponible' }}
                    </span>
                </td>
            </tr>
        @endif


        {{-- <tr>
            <td colspan="8" class="bg-grey">PROFESIONALES DE LA SALUD</td>
        </tr>
        @foreach ($reporteCirujano->cirujanos as $cirujano)
            <tr>
                <td colspan="2" class="bg-grey">CIRUJANOS(AS)</td>
                <td colspan="8"> {{ $cirujano->ApellidoPaterno }} {{ $cirujano->ApellidoMaterno }}
                    {{ $cirujano->Nombres }}</td>
            </tr>
        @endforeach
        @foreach ($reporteCirujano->programacion->reporteAnestesiologo as $reporteAnestesiologo)
            @foreach ($reporteAnestesiologo->anestesiologos as $anestesio)
                <tr>
                    <td colspan="2" class="bg-grey">ANESTESIÓLOGOS(AS)</td>
                    <td colspan="8">
                        {{ $anestesio->ApellidoPaterno }} {{ $anestesio->ApellidoMaterno }} {{ $anestesio->Nombres }}
                    </td>
                </tr>
            @endforeach
        @endforeach
        @foreach ($reporteCirujano->enfermeras as $enfermera)
            <tr>
                <td colspan="2" class="bg-grey">ENFERMERO(A)</td>
                <td colspan="8"> {{ $enfermera->ApellidoPaterno }} {{ $enfermera->ApellidoMaterno }}
                    {{ $enfermera->Nombres }}</td>
            </tr>
        @endforeach

        @foreach ($reporteCirujano->tecnicos as $tecnico)
            <tr>
                <td colspan="2" class="bg-grey">TECNICOS ENFERMEROS(AS)</td>
                <td colspan="8"> {{ $tecnico->ApellidoPaterno }} {{ $tecnico->ApellidoMaterno }}
                    {{ $tecnico->Nombres }}</td>
            </tr>
        @endforeach --}}
        <tr>
            <td colspan="8" class="bg-grey font-weight-bold">PROFESIONALES DE LA SALUD</td>
        </tr>

        {{-- CIRUJANOS(AS) --}}
        @php
            $cirujanos = [];
            foreach ($reporteCirujano->cirujanos as $cirujano) {
                $cirujanos[] = "{$cirujano->ApellidoPaterno} {$cirujano->ApellidoMaterno} {$cirujano->Nombres}";
            }
        @endphp
        @if (count($cirujanos))
            <tr>
                <td colspan="2" class="bg-grey">CIRUJANOS(AS)</td>
                <td colspan="6">{{ implode(', ', $cirujanos) }}</td>
            </tr>
        @endif

        {{-- ANESTESIÓLOGOS(AS) --}}
        @php
            $anestesiologos = [];
            foreach ($reporteCirujano->programacion->reporteAnestesiologo as $reporteAnestesiologo) {
                foreach ($reporteAnestesiologo->anestesiologos as $anestesio) {
                    $anestesiologos[] = "{$anestesio->ApellidoPaterno} {$anestesio->ApellidoMaterno} {$anestesio->Nombres}";
                }
            }
        @endphp
        @if (count($anestesiologos))
            <tr>
                <td colspan="2" class="bg-grey">ANESTESIÓLOGOS(AS)</td>
                <td colspan="6">{{ implode(', ', $anestesiologos) }}</td>
            </tr>
        @endif

        {{-- ENFERMERO(A) --}}
        @php
            $enfermeros = [];
            foreach ($reporteCirujano->enfermeras as $enfermera) {
                $enfermeros[] = "{$enfermera->ApellidoPaterno} {$enfermera->ApellidoMaterno} {$enfermera->Nombres}";
            }
        @endphp
        @if (count($enfermeros))
            <tr>
                <td colspan="2" class="bg-grey">ENFERMERO(A)</td>
                <td colspan="6">{{ implode(', ', $enfermeros) }}</td>
            </tr>
        @endif

        {{-- TÉCNICOS ENFERMEROS(AS) --}}
        @php
            $tecnicos = [];
            foreach ($reporteCirujano->tecnicos as $tecnico) {
                $tecnicos[] = "{$tecnico->ApellidoPaterno} {$tecnico->ApellidoMaterno} {$tecnico->Nombres}";
            }
        @endphp
        @if (count($tecnicos))
            <tr>
                <td colspan="2" class="bg-grey">TÉCNICOS ENFERMEROS(AS)</td>
                <td colspan="6">{{ implode(', ', $tecnicos) }}</td>
            </tr>
        @endif



        {{-- <tr>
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
        </tr>
        <tr> --}}
        @php
            // Unir diagnósticos
            $diagnosticosCombinados = collect();

            foreach ($reporteCirujano->programacion->reporteAnestesiologo as $anestesiologo) {
                $diagnosticosCombinados = $diagnosticosCombinados->merge(
                    $anestesiologo->reporteAnestesiologoDiagnosticos,
                );
            }

            if (isset($diagnosticosPostSop)) {
                $diagnosticosCombinados = $diagnosticosCombinados->merge($diagnosticosPostSop);
            }

            // Unir procedimientos
            $procedimientosCombinados = collect();

            foreach ($reporteCirujano->programacion->reporteAnestesiologo as $anestesiologo) {
                $procedimientosCombinados = $procedimientosCombinados->merge(
                    $anestesiologo->reporteAnestesiologoProcedimientos,
                );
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

        <tr>
            <td colspan="2" class="bg-grey">DRENAJES</td>
            <td colspan="6">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reporteCirujano->reporteCirujanoDrenajes as $drenaje)
                            <tr>
                                <td>{{ $drenaje->Drenaje->Descripcion }}</td>
                                <td>{{ $drenaje->Cantidad }}</td>
                                <td>{{ $drenaje->Observacion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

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
                        ✔ {{ $reporteCirujano->RecuentoGasasObservacion }}
                    </div>
                @else
                    ☐
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="4" class="bg-grey">HALLAZGOS QUIRÚRGICOS</td>
            <td colspan="4" class="bg-grey">PROCEDIMIENTO QUIRÚRGICO</td>
        </tr>
        <tr>
            <td colspan="4">
                {{ $reporteCirujano->HallazgosQuirurgicos }}
            </td>
            <td colspan="4">
                {{ $reporteCirujano->ProcedimientoQuirurgico }}
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">MUESTRA QUIRÚRGICA:</td>

            <td colspan="6" class="text-bold">
                {{ $reporteCirujano->TieneMuestraQuirurgica ? 'SI' : 'NO' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">OBSERVACIONES</td>

            <td colspan="6" class="text-bold">
                {{ $reporteCirujano->Observaciones }}
            </td>
        </tr>

    </table>
</body>

</html>
<style scoped>
    tr {
        page-break-inside: avoid;
    }

    .fecha-hora {
        display: inline-block;
        width: 130px;
        /* Ajusta según el espacio necesario */

    }
</style>
