

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE DE OBSTETRICIA</title>

    {{-- @php cssInline('balanceH/style.css'); @endphp --}}
    {!! cssInline('/css/obstetricia.css') !!}
    {{-- <link rel="stylesheet" href="{{ asset('balanceH/style.css') }}"> --}}
</head>



<body>

    @php
        $anamnesis = $reportePrevia->Anamnesis;
         $objetivos = $reportePrevia->Objetivos;


    @endphp
    <div class="watermark">VISTA PREVIA</div>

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
        <table border="1">
        <tr>
            <th class="datos-generales" colspan="12">DATOS OBJETIVOS</th>
        </tr>

        <tr>
            <td colspan="3">
                @if ($objetivos->CondicionMaterna == 0)
                    <b>(X)</b>
                @else
                    <b>(&nbsp;)</b>
                @endif
                GESTANTE
            </td>
            <td colspan="2">
                @if ($objetivos->CondicionMaterna == 1)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                PUERPERA
            </td>
            <td colspan="3">
                @if ($objetivos->CondicionMaterna == 2)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                NO GESTANTE
            </td>
        </tr>


        @if ($objetivos->CondicionMaterna == 0)
            <table border="1">

                <tr>
                    <th class="datos-generales" colspan="3">Estado G. y S.</th>
                    <th class="datos-generales" colspan="4">Piel y Mucosas</th>
                    <th class="datos-generales" colspan="1">Mamas</th>
                    <th class="datos-generales">Abdomen</th>
                    <th class="datos-generales">A. U.</th>
                    <th class="datos-generales">Grado de Enc.</th>
                    <th class="datos-generales">Peso Fetal</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->EstadoGeneral ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $objetivos->PielMucosas ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->AlturaUterina ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $objetivos->gradoEncajamiento->Descripcion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PF ?? '' }}</td>
                </tr>
                <tr>
                    <th class="datos-generales">M. F.</th>
                    <th class="datos-generales">Tono Uterino</th>
                    <th class="datos-generales" colspan="2">D. U.</th>
                    <th class="datos-generales" colspan="4">Genitales Exter.</th>
                    <th class="datos-generales" colspan="4">Vagina</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->MF ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->TonoUterino ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="2">{{ $objetivos->DU ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $objetivos->GenitalesExternos }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Vagina ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="6">SPP</th>
                    <th class="datos-generales" colspan="6">FCF</th>
                </tr>

                @foreach ($objetivos->Fetos as $feto)
                    <tr>
                        <td class="items-desc" style="text-align: center;" colspan="6">
                            {{ $feto->Spp }}
                        </td>
                        <td class="items-desc" style="text-align: center;" colspan="6">
                            {{ $feto->Fcf }}
                        </td>
                    </tr>
                @endforeach


                <tr>
                    <th class="datos-generales">Cervix</th>
                    <th class="datos-generales">Tamaño</th>
                    <th class="datos-generales">Posición</th>
                    <th class="datos-generales">Orificios</th>
                    <th class="datos-generales" colspan="2">Consistencia</th>
                    <th class="datos-generales" colspan="3">Dilatación</th>
                    <th class="datos-generales" colspan="3">Borramiento</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Cervix ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Tamaño ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Posicion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Orificios ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="2">
                        {{ $objetivos->Consistencia ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Dilatacion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Borramiento ?? '' }}
                    </td>
                </tr>


                <tr>
                    <th class="datos-generales">Altura P.</th>
                    <th class="datos-generales">Membranas O.</th>
                    <th class="datos-generales">Variedad P.</th>
                    <th class="datos-generales" colspan="3">Pérdidad T. M.</th>
                    <th class="datos-generales" colspan="3">Pérdida S. V.</th>
                    <th class="datos-generales" colspan="3">Prolapso C. </th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->AlturaP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->MembranasO ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->VariedadP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->PerdidaTM ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->PerdidaSV ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->ProlapsoCU ?? '' }}</td>
                </tr>


                <tr>
                    <th class="datos-generales">Liquido</th>
                    <th class="datos-generales">Color</th>
                    <th class="datos-generales" colspan="3">Olor</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="4">Descricpción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->liquido->Descripcion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Color ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Olor->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Edema ?? '' }}
                    </td>
                </tr>
            </table>
        @endif

        {{-- Tabla para PUÉRPERA (CondicionMaterna = 1) --}}
        @if ($objetivos->CondicionMaterna == 1)
            <table border="1">
                <tr>
                    <th class="datos-generales">Estado G . S.</th>
                    <th class="datos-generales">Piel y Muc.</th>
                    <th class="datos-generales" colspan="3">Mamas</th>
                    <th class="datos-generales" colspan="4">Abdomen</th>
                    <th class="datos-generales" colspan="3">Utero</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->EstadoGeneral ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PielMucosas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Utero ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="3">Herida Operatoia</th>
                    <th class="datos-generales" colspan="3">Genitales Externos</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="3">Descripción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->HeridaOperatoria ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->GenitalesExternos ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3"> {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Edema ?? '' }}</td>
                    </td>
                </tr>
            </table>
        @endif

        {{-- Tabla para NO GESTANTE (CondicionMaterna = 2) --}}
        @if ($objetivos->CondicionMaterna == 2)
            <table border="1">
                  <tr>
                    <th class="datos-generales">Estado G . S.</th>
                    <th class="datos-generales">Piel y Muc.</th>
                    <th class="datos-generales" colspan="3">Mamas</th>
                    <th class="datos-generales" colspan="4">Abdomen</th>
                    <th class="datos-generales" colspan="3">Genitales Externos</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->EstadoGeneral ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PielMucosas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->GenitalesExternos ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="1">Vagina</th>
                    <th class="datos-generales" colspan="1">Cervix</th>
                    <th class="datos-generales" colspan="4">Observaciones</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="3">Descripción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Vagina ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Cervix ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Observaciones ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3"> {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Edema ?? '' }}</td>
                    </td>
                </tr>

            </table>
        @endif
    </table>
    <br>
    {{-- @include('obstetricia::reports.solicitudInsumo.DatosObjetivo') --}}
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

        @foreach ($reportePrevia->notasDiagnosticos as $item)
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
        @foreach ($reportePrevia->notasPlanes as $item)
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
            $intervencionesOrdenadas = $reportePrevia->notasIntervencion->sortBy(function ($item) {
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
            $intervencionesOrdenadas = $reportePrevia->notasEvaluacion->sortBy(function ($item) {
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
     .watermark {
        position: fixed;
        top: 35%;
        left: 25%;
        font-size: 80px;
        color: rgba(0, 0, 0, 0.1);
        transform: rotate(-30deg);
        z-index: 9999;
        pointer-events: none;
        width: 100%;
        text-align: center;
    }
</style>
