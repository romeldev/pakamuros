<body>

    @php
        $anamnesis = $reporteEnfermeria->Anamnesis;

    @endphp

    <table border="1">
        <tr>
            <th class="datos-generales" colspan="12">DATOS ANAMNESIS</th>
        </tr>

        <tr>
            <td colspan="3">
                @if ($anamnesis->CondicionMaterna == 0)
                    <b>(X)</b>
                @else
                    <b>(&nbsp;)</b>
                @endif
                GESTANTE
            </td>
            <td colspan="2">
                @if ($anamnesis->CondicionMaterna == 1)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                PUERPERA
            </td>
            <td colspan="3">
                @if ($anamnesis->CondicionMaterna == 2)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                NO GESTANTE
            </td>
        </tr>


        @if ($anamnesis->CondicionMaterna == 0)
            <table border="1">

                <tr>
                    <th class="datos-generales" colspan="3">F.U.M</th>
                    <th class="datos-generales" colspan="4">F.P.P</th>
                    <th class="datos-generales" colspan="1">Edad G. S.</th>
                    <th class="datos-generales">Edad G. D.</th>
                    <th class="datos-generales">Gesta</th>
                    <th class="datos-generales">Paridad</th>
                    <th class="datos-generales">N° Partos</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{-- {{ $anamnesis->FechaUltimaMenstruacion ?? '' }} --}}
                         {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaMenstruacion)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{-- {{ $anamnesis->FechaProbableParto ?? '' }} --}}
                          {{ \Carbon\Carbon::parse($anamnesis->FechaProbableParto)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">
                        {{ $anamnesis->EdadGestacionalSemanas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->EdadGestacionalDias ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->G ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;"> {{ $anamnesis->Paridad ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->NroPartos ?? '' }}</td>
                </tr>
                <tr>

                    <th class="datos-generales">N° Cesareas</th>
                    <th class="datos-generales">N° A.P.N.</th>
                    <th class="datos-generales" colspan="2">Establecimiento de Salud</th>
                    <th class="datos-generales" colspan="4">Motivo de Ingreso</th>
                    <th class="datos-generales" colspan="4">Antecedentes Obs.</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->NroCesareas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->NroAPN ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="2">
                        {{ $anamnesis->Establecimiento ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $anamnesis->MotivoIngreso ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}</td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="6">Alergias a medicamentos</th>
                    <th class="datos-generales" colspan="6">Antecedentes Patológicos</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="6">
                        {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="6">
                        {{ $anamnesis->AntecedentesPatologicos ?? '' }}
                    </td>
                </tr>

            </table>
        @endif

        {{-- Tabla para PUÉRPERA (CondicionMaterna = 1) --}}
        @if ($anamnesis->CondicionMaterna == 1)
            <table border="1">
                <tr>
                    <th class="datos-generales" colspan="3">F.U.P</th>
                    <th class="datos-generales" colspan="4">Gesta</th>
                    <th class="datos-generales" colspan="1">Paridad</th>
                    <th class="datos-generales">N° Cesareas</th>
                    <th class="datos-generales">Menarquia</th>
                    <th class="datos-generales">R.C.</th>
                    <th class="datos-generales">Dispareunia</th>
                </tr>
                <tr>
                    {{-- <td class="items-desc" style="text-align: center;" colspan="3">{{ $anamnesis->FechaUltimaParto }}</td> --}}
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaParto)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $anamnesis->G ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="1">{{ $anamnesis->Paridad ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->NroCesareas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->Menarquia ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;"> {{ $anamnesis->RC ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->Dispareunia ?? '' }}</td>
                </tr>
                <tr>
                    <th class="datos-generales" colspan="3">Dismenorrea</th>
                    <th class="datos-generales" colspan="4">Alergia a medicamentos</th>
                    <th class="datos-generales" colspan="1">P.A.P</th>
                    <th class="datos-generales">Descripción P.A.P</th>
                    <th class="datos-generales">Evolución Obstetrica</th>
                    <th class="datos-generales">Antecedentes Obs.</th>
                    <th class="datos-generales">Antecedentes Pat.</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $anamnesis->Dismenorrea ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">        
                        {{ \Carbon\Carbon::parse($anamnesis->PAP)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->DescripcionPAP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->EvolucionObstetrica ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $anamnesis->AntecedentesPatologicos ?? '' }}</td>
                </tr>
            </table>
        @endif

        {{-- Tabla para NO GESTANTE (CondicionMaterna = 2) --}}
        @if ($anamnesis->CondicionMaterna == 2)
            <table border="1">
                <tr>
                    <th class="datos-generales" colspan="3">F.U.P</th>
                    <th class="datos-generales" colspan="4">Gesta</th>
                    <th class="datos-generales" colspan="1">Paridad</th>
                    <th class="datos-generales">N° Cesareas</th>
                    <th class="datos-generales">Menarquia</th>
                    <th class="datos-generales">R.C.</th>
                    <th class="datos-generales">Dispareunia</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3"> 
                     {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaMenstruacion)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $anamnesis->Gesta ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">
                        {{ $anamnesis->Paridad ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->NroCesareas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->Menarquia ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;"> {{ $anamnesis->RC ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->Dispareunia ?? '' }}</td>
                </tr>
                <tr>
                    <th class="datos-generales" colspan="3">Dismenorrea</th>
                    <th class="datos-generales" colspan="4">Alergia a medicamentos</th>
                    <th class="datos-generales" colspan="1">P.A.P</th>
                    <th class="datos-generales">Descripción P.A.P</th>
                    <th class="datos-generales">Evolución Obstetrica</th>
                    <th class="datos-generales">Antecedentes Obs.</th>
                    <th class="datos-generales">Antecedentes Pat.</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $anamnesis->Dismenorrea ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">
                        {{-- {{ $anamnesis->PAP ?? '' }} --}}
                             {{ \Carbon\Carbon::parse($anamnesis->PAP)->format('Y-m-d') }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->DescripcionPAP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $anamnesis->EvolucionObstetrica ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $anamnesis->AntecedentesPatologicos ?? '' }}</td>
                </tr>
            </table>
        @endif
    </table>
    <br>
    @include('obstetricia::reports.solicitudInsumo.DatosObjetivo')
    <br>
    <table>
        <tr>
            <th class="datos-generales">FECHA</th>
            <th class="datos-generales">HORA</th>
            <th class="datos-generales"colspan="4"></th>
        </tr>

        <tr>
            <th class="items-desc"></th>
            <th class="items-desc"></th>
            <th class="items-desc" colspan="4">A (ANÁLISIS - DIAGNÓSTICOS DE OBSTETRICIA)</th>
        </tr>

        @foreach ($reporteEnfermeria->notasDiagnosticos as $item)
            @php
                [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            @endphp

            <tr>
                <td class="fecha">-</td>
                <td class="hora">-</td>
                <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
            </tr>
        @endforeach
        <tr>
            <th class="items-desc"></th>
            <th class="items-desc"></th>
            <th class="items-desc" colspan="4">P (PLAN DE CUIDADOS)</th>
        </tr>
        @foreach ($reporteEnfermeria->notasPlanes as $item)
            @php
                [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            @endphp

            <tr>
                <td class="fecha">-</td>
                <td class="hora">-</td>
                <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
            </tr>
        @endforeach

        @php
            // Ordenar las intervenciones por FechaRegistro y HoraRegistro
            $intervencionesOrdenadas = $reporteEnfermeria->notasIntervencion->sortBy(function ($item) {
                return strtotime($item->FechaRegistro);
            });
        @endphp
        <tr>
            <th class="items-desc"></th>
            <th class="items-desc"></th>
            <th class="items-desc"colspan="4">I (INTERVENCIONES)</th>
        </tr>
        {{-- @foreach ($notaenfermeria->notasIntervencion as $item) --}}
        @foreach ($intervencionesOrdenadas as $item)
            @php
                [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                $horaRegistro = substr($horaRegistro, 0, 5);
            @endphp

            <tr>
                <td class="fecha">{{ $fechaRegistro }}</td>
                <td class="hora">{{ $horaRegistro }}</td>
                <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
            </tr>
        @endforeach
        @php
            // Ordenar las intervenciones por FechaRegistro y HoraRegistro
            $intervencionesOrdenadas = $reporteEnfermeria->notasEvaluacion->sortBy(function ($item) {
                return strtotime($item->FechaRegistro);
            });
        @endphp
        <tr>
            <th class="items-desc"></th>
            <th class="items-desc"></th>
            <th class="items-desc" colspan="4">E (EVALUACIÓN DE LAS INTERVENCIONES
                EJECUTADAS)</th>
        </tr>
        {{-- @foreach ($notaenfermeria->notasEvaluacion as $item) --}}
        @foreach ($intervencionesOrdenadas as $item)
            @php
                [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                $horaRegistro = substr($horaRegistro, 0, 5);
            @endphp
            <tr>
                <td class="fecha">{{ $fechaRegistro }}</td>
                <td class="hora">{{ $horaRegistro }}</td>
                <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
            </tr>
        @endforeach
    </table>


</body>
<style scoped>
    tr {
        page-break-inside: avoid;
    }
</style>
