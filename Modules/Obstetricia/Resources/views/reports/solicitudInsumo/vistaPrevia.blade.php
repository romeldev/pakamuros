<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HISTORIA - CE</title>

    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
</head>

<body>
    @php
        $anamnesis = $reportePrevia->Anamnesis;
        $atencion = $reportePrevia->Atencion;
        $paciente = $atencion->Paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $datosAdicionales = $atencion->DatosAdicionales;
        $objetivos = $reportePrevia->Objetivos;
        // $edad = $atencion->Paciente->FechaNacimiento;
        $edad = date('Y-m-d', strtotime($atencion->Paciente->FechaNacimiento));

    @endphp
     <div class="watermark">VISTA PREVIA</div>

    {{-- TITULO --}}
    <div class="text-center">
        <div style="font-size: 22px;" class="text-bold">REPORTE OBSTETRICIA</div>
    </div>

    <ol class="list list-bold-marker">
        {{-- FILIACION --}}
        <li>
            <div class="text-bold">FILIACIÓN</div>
            <div>
                <table border="0" width="100%">
                    <tr>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold" width="100px;">Paciente:</td>
                                    <td>{{ $paciente->ApellidosNombres }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Fecha Nac:</td>
                                    <td>{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Financ:</td>
                                    <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                                </tr>

                            </table>
                        </td>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold">N° Historia:</td>
                                    <td>

                                        {{ $paciente->NumeroHistoria }}
                                        <span style="padding-left: 20px">
                                            <b>N° Archivo:</b>
                                            {{ $paciente->NumeroArchivo }}
                                        </span>

                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Sexo:</td>
                                    <td>
                                        {{ $paciente->Sexo->Descripcion }}
                                        <span style="padding-left: 20px">
                                            <b>Edad:</b>
                                            {{ $atencion->EdadYmdText }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Afiliación:</td>
                                    <td>{{ $filiacion->CodigoAsegurado }}</td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                </table>
            </div>
        </li>

        {{-- DATOS DE LA ATENCION --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DATOS DE LA ATENCIÓN</div>
            <table border="0" width="100%">
                <tr>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold" width="100px;">Cuenta:</td>
                                <td>{{ $atencion->IdCuenta }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
                            </tr>

                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Fecha y hora:</td>
                                <td>{{ $atencion->FechaHoraIngreso2 ?? '' }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold"></td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                @if ($atencion->Origen->Codigo === 'R')
                    <tr>
                        <td colspan="2">
                            <label>
                                <strong>Establecimiento de referencia:</strong>
                                <span>{{ $datosAdicionales->EstablecimientoOrigen->Nombre }}</span>
                            </label>
                            <label style="margin-left: 20px;">
                                <strong>N° de referencia:</strong>
                                <span>{{ $datosAdicionales->NroReferenciaOrigen }}</span>
                            </label>
                        </td>
                    </tr>
                @endif

            </table>

        </li>

        {{-- ANAMNESIS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DATOS ANAMNESIS</div>
            @if ($anamnesis)
                <div>
                    <div>
                        @if ($anamnesis->CondicionMaterna == 0)
                            <b>(X)</b>
                        @else
                            <b>(&nbsp;)</b>
                        @endif
                        GESTANTE

                        @if ($anamnesis->CondicionMaterna == 1)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        PUERPERA
                        @if ($anamnesis->CondicionMaterna == 2)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        NO GESTANTE
                    </div>
                </div>
                <div>
                    @if ($anamnesis->CondicionMaterna == 0)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Fecha Última Menstruación:</b>
                            {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaParto)->format('Y-m-d') }}
                        </div>
                        <div>
                            <b>Fecha Problable Parto:</b>
                            {{ \Carbon\Carbon::parse($anamnesis->FechaProbableParto)->format('Y-m-d') }}
                        </div>
                        <div>
                            <b>Edad Gestacionel Semanas:</b> {{ $anamnesis->EdadGestacionalSemanas ?? '' }}
                        </div>
                        <div>
                            <b>Edad Gestacional Días:</b> {{ $anamnesis->EdadGestacionalDias ?? '' }}
                        </div>
                        <div>
                            <strong>Gesta:</strong> {{ $anamnesis->G ?? '' }}
                        </div>
                        <div>
                            <strong>Paridad:</strong> {{ $anamnesis->Paridad ?? '' }}
                        </div>
                        <div>
                            <strong>N° Partos:</strong> {{ $anamnesis->NroPartos ?? '' }}
                        </div>
                        <div>
                            <strong>N° Cesareas:</strong> {{ $anamnesis->NroCesareas ?? '' }}
                        </div>
                        <div>
                            <strong>N° A.P.N.:</strong> {{ $anamnesis->NroAPN ?? '' }}
                        </div>
                        <div>
                            <strong>Establecimiento de Salud:</strong> {{ $anamnesis->Establecimiento ?? '' }}
                        </div>
                        <div>
                            <strong>Motivo de Ingreso:</strong> {{ $anamnesis->MotivoIngreso ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Obstetricos:</strong>
                            {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}
                        </div>
                        <div>
                            <strong>Alergias a Medicamentos:</strong>
                            {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Patológicos:</strong>
                            {{ $anamnesis->AntecedentesPatologicos ?? '' }}
                        </div>
                    @endif
                </div>
                <div>
                    @if ($anamnesis->CondicionMaterna == 1)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Fecha Última Parto:</b>
                            {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaParto)->format('Y-m-d') }}
                        </div>
                        <div>
                            <b>Gesta:</b>
                            {{ $anamnesis->G ?? '' }}
                        </div>
                        <div>
                            <b>Paridad:</b> {{ $anamnesis->Paridad ?? '' }}
                        </div>
                        <div>
                            <b>N° Cesareas:</b> {{ $anamnesis->NroCesareas ?? '' }}
                        </div>
                        <div>
                            <strong>Menarquia:</strong> {{ $anamnesis->Menarquia ?? '' }}
                        </div>
                        <div>
                            <strong>R.C.:</strong> {{ $anamnesis->RC ?? '' }}
                        </div>
                        <div>
                            <strong>Dispareunia:</strong> {{ $anamnesis->Dispareunia ?? '' }}
                        </div>
                        <div>
                            <strong>Dismenorrea:</strong> {{ $anamnesis->Dismenorrea ?? '' }}
                        </div>
                        <div>
                            <strong>Alergia a medicamentos:</strong> {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                        </div>
                        <div>
                            <strong>P.A.P:</strong> {{ \Carbon\Carbon::parse($anamnesis->PAP)->format('Y-m-d') }}
                        </div>
                        <div>
                            <strong>Descripción P.A.P:</strong> {{ $anamnesis->DescripcionPAP ?? '' }}
                        </div>
                        <div>
                            <strong>Evolución Obstetrica:</strong>
                            {{ $anamnesis->EvolucionObstetrica ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Obstetricos.</strong>
                            {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Patológicos:</strong>
                            {{ $anamnesis->AntecedentesPatologicos ?? '' }}
                        </div>
                    @endif
                </div>
                <div>
                    @if ($anamnesis->CondicionMaterna == 2)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Fecha Última Menstruación:</b>
                            {{ \Carbon\Carbon::parse($anamnesis->FechaUltimaMenstruacion)->format('Y-m-d') }}
                        </div>
                        <div>
                            <b>Gesta:</b>
                            {{ $anamnesis->G ?? '' }}
                        </div>
                        <div>
                            <b>Paridad:</b> {{ $anamnesis->Paridad ?? '' }}
                        </div>
                        <div>
                            <b>N° Cesareas:</b> {{ $anamnesis->NroCesareas ?? '' }}
                        </div>
                        <div>
                            <strong>Menarquia:</strong> {{ $anamnesis->Menarquia ?? '' }}
                        </div>
                        <div>
                            <strong>R.C.:</strong> {{ $anamnesis->RC ?? '' }}
                        </div>
                        <div>
                            <strong>Dispareunia:</strong> {{ $anamnesis->Dispareunia ?? '' }}
                        </div>
                        <div>
                            <strong>Dismenorrea:</strong> {{ $anamnesis->Dismenorrea ?? '' }}
                        </div>
                        <div>
                            <strong>Alergia a medicamentos:</strong> {{ $anamnesis->AlergiaMedicamentos ?? '' }}
                        </div>
                        <div>
                            <strong>P.A.P:</strong> {{ \Carbon\Carbon::parse($anamnesis->PAP)->format('Y-m-d') }}
                        </div>
                        <div>
                            <strong>Descripción P.A.P:</strong> {{ $anamnesis->DescripcionPAP ?? '' }}
                        </div>
                        <div>
                            <strong>Evolución Obstetrica:</strong>
                            {{ $anamnesis->EvolucionObstetrica ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Obstetricos.</strong>
                            {{ $anamnesis->AntecedentesObstetricosImportantes ?? '' }}
                        </div>
                        <div>
                            <strong>Antecedentes Patológicos:</strong>
                            {{ $anamnesis->AntecedentesPatologicos ?? '' }}
                        </div>
                    @endif
                @else
                    <div class="text-center" style="margin-top: 10px;">
                        <i>No se han registrado datos de anamnesis.</i>
                    </div>
            @endif
            </div>
        </li>
        {{-- OBJETIVOS --}}
        {{-- ANAMNESIS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DATOS OBJETIVOS</div>
            @if ($objetivos)
                <div>
                    <div>
                        @if ($objetivos->CondicionMaterna == 0)
                            <b>(X)</b>
                        @else
                            <b>(&nbsp;)</b>
                        @endif
                        GESTANTE

                        @if ($objetivos->CondicionMaterna == 1)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        PUERPERA
                        @if ($objetivos->CondicionMaterna == 2)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        NO GESTANTE
                    </div>
                </div>
                <div>
                    @if ($objetivos->CondicionMaterna == 0)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Estado G. y S.:</b>
                            {{ $objetivos->EstadoGeneral ?? '' }}
                        </div>
                        <div>
                            <b>Piel y Mucosas:</b>
                            {{ $objetivos->PielMucosas ?? '' }}
                        </div>
                        <div>
                            <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                        </div>
                        <div>
                            <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                        </div>
                        <div>
                            <strong>Altura Uterina:</strong> {{ $objetivos->AlturaUterina ?? '' }}
                        </div>
                        <div>
                            <strong>Grado de Encajamiento.:</strong>
                            {{ $objetivos->gradoEncajamiento->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Peso Fetal:</strong> {{ $objetivos->PF ?? '' }}
                        </div>
                        <div>
                            <strong>M. F.:</strong> {{ $objetivos->MF ?? '' }}
                        </div>
                        <div>
                            <strong>Tono Uterino:</strong> {{ $objetivos->TonoUterino ?? '' }}
                        </div>
                        <div>
                            <strong>D. U.:</strong> {{ $objetivos->DU ?? '' }}
                        </div>
                        <div>
                            <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos }}
                        </div>
                        <div>
                            <strong>Vagina:</strong>
                            {{ $objetivos->Vagina ?? '' }}
                        </div>
                        {{-- @foreach ($objetivos->Fetos as $feto)
                        <div>
                            <strong>SPP:</strong>
                            {{ $feto->Spp }}
                        </div>
                        <div>
                            <strong>FCF:</strong>
                            {{ $feto->Fcf }}
                        </div>
                    @endforeach --}}
                        @if (!empty($objetivos->Fetos) && count($objetivos->Fetos) > 0)
                            @foreach ($objetivos->Fetos as $index => $feto)
                                <div style="margin-bottom: 10px; padding-left: 15px;">
                                    <strong>Feto {{ $index + 1 }}:</strong>
                                    <div>• <strong>SPP:</strong> {{ $feto->Spp ?? '-' }}</div>
                                    <div>• <strong>FCF:</strong> {{ $feto->Fcf ?? '-' }}</div>
                                </div>
                            @endforeach
                        @else
                            <div>
                                <strong>Fetos:</strong> No se registraron datos de fetos.
                            </div>
                        @endif


                        <div>
                            <strong>Cervix:</strong>
                            {{ $objetivos->Cervix ?? '' }}
                        </div>
                        <div>
                            <strong>Tamaño:</strong>
                            {{ $objetivos->Tamaño ?? '' }}
                        </div>
                        <div>
                            <strong>Posición:</strong>
                            {{ $objetivos->Posicion ?? '' }}
                        </div>
                        <div>
                            <strong>Orificios:</strong>
                            {{ $objetivos->Orificios ?? '' }}
                        </div>
                        <div>
                            <strong>Consistencia:</strong>
                            {{ $objetivos->Consistencia ?? '' }}
                        </div>
                        <div>
                            <strong>Dilatación:</strong>
                            {{ $objetivos->Dilatacion ?? '' }}
                        </div>
                        <div>
                            <strong>Borramiento:</strong>
                            {{ $objetivos->Borramiento ?? '' }}
                        </div>
                        <div>
                            <strong>Altura P.:</strong>
                            {{ $objetivos->AlturaP ?? '' }}
                        </div>
                        <div>
                            <strong>Membranas O.:</strong>
                            {{ $objetivos->MembranasO ?? '' }}
                        </div>
                        <div>
                            <strong>Variedad P.:</strong>
                            {{ $objetivos->VariedadP ?? '' }}
                        </div>
                        <div>
                            <strong>Pérdidad T. M.:</strong>
                            {{ $objetivos->PerdidaTM ?? '' }}
                        </div>
                        <div>
                            <strong>Pérdida S. V.:</strong>
                            {{ $objetivos->PerdidaSV ?? '' }}
                        </div>
                        <div>
                            <strong>Prolapso C.:</strong>
                            {{ $objetivos->ProlapsoCU ?? '' }}
                        </div>
                        <div>
                            <strong>Liquido:</strong>
                            {{ $objetivos->liquido->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Color:</strong>
                            {{ $objetivos->Color ?? '' }}
                        </div>
                        <div>
                            <strong>Olor:</strong>
                            {{ $objetivos->Olor->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Extremidades:</strong>
                            {{ $objetivos->Extremidades->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Descricpción Edema:</strong>
                            {{ $objetivos->Edema ?? '' }}
                        </div>
                    @endif
                </div>
                <div>
                    @if ($objetivos->CondicionMaterna == 1)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Estado G . S.:</b>
                            {{ $objetivos->EstadoGeneral ?? '' }}
                        </div>
                        <div>
                            <b>Piel y Mucosas:</b>
                            {{ $objetivos->PielMucosas ?? '' }}
                        </div>
                        <div>
                            <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                        </div>
                        <div>
                            <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                        </div>
                        <div>
                            <strong>Utero:</strong> {{ $objetivos->Utero ?? '' }}
                        </div>
                        <div>
                            <strong>Herida Operatoia:</strong> {{ $objetivos->HeridaOperatoria ?? '' }}
                        </div>
                        <div>
                            <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos ?? '' }}
                        </div>
                        <div>
                            <strong>Extremidades:</strong> {{ $objetivos->Extremidades->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Descripción Edema:</strong> {{ $objetivos->Edema ?? '' }}
                        </div>
                    @endif
                </div>
                <div>
                    @if ($objetivos->CondicionMaterna == 2)
                        <div>
                            {{-- consicion para evaluar el tipo de consultorio --}}
                            <b>Estado G . S.:</b>
                            {{ $objetivos->EstadoGeneral ?? '' }}
                        </div>
                        <div>
                            <b>Piel y Mucosas:</b>
                            {{ $objetivos->PielMucosas ?? '' }}
                        </div>
                        <div>
                            <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                        </div>
                        <div>
                            <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                        </div>
                        <div>
                            <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos ?? '' }}
                        </div>
                        <div>
                            <strong>Vagina:</strong> {{ $objetivos->Vagina ?? '' }}
                        </div>
                        <div>
                            <strong>Cervix:</strong> {{ $objetivos->Cervix ?? '' }}
                        </div>
                        <div>
                            <strong>Observaciones:</strong> {{ $objetivos->Observaciones ?? '' }}
                        </div>

                        <div>
                            <strong>Extremidades:</strong> {{ $objetivos->Extremidades->Descripcion ?? '' }}
                        </div>
                        <div>
                            <strong>Descripción Edema:</strong> {{ $objetivos->Edema ?? '' }}< </div>
                        </div>
                    @endif
                @else
                    <div class="text-center" style="margin-top: 10px;">
                        <i>No se han registrado datos de objetivos.</i>
                    </div>
            @endif
        </li>
        </ul>
        </div>
        </li>
        {{-- PLAN --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">I.D.(IMPRESIÓN DIAGNÓSTICA)</div>
            <div>
                <ul class="list">
                    @foreach ($reportePrevia->notasDiagnosticos as $item)
                        @php
                            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                        @endphp
                        <li>
                            {{ $item->Descripcion }}</td>
                            <span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
        {{-- DIAGNOSTICOS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">P (PLAN)</div>
            <div>
                <ul class="list">
                    @foreach ($reportePrevia->notasPlanes as $item)
                        @php
                            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                        @endphp
                        <li>
                            {{ $item->Descripcion }}</td>
                            <span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
        {{-- I (INTERVENCIONES) --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">I (INTERVENCIONES)</div>
            @php
                // Ordenar las intervenciones por FechaRegistro y HoraRegistro
                $intervencionesOrdenadas = $reportePrevia->notasIntervencion->sortBy(function ($item) {
                    return strtotime($item->FechaRegistro);
                });
            @endphp
            <div>
                <ul class="list">
                    @foreach ($intervencionesOrdenadas as $item)
                        @php
                            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                            $horaRegistro = substr($horaRegistro, 0, 5);
                        @endphp
                        <li>
                            <strong> Fecha:</strong> {{ $fechaRegistro }}
                            <strong> Hora:</strong> {{ $horaRegistro }}
                            <strong> Descripción:</strong> {{ $loop->iteration }}.- {{ $item->Descripcion }}
                            <span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
        {{-- I (INTERVENCIONES) --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">E (EVALUACIÓN DE LAS INTERVENCIONES EJECUTADAS)</div>
            @php
                // Ordenar las intervenciones por FechaRegistro y HoraRegistro
                $intervencionesOrdenadas = $reportePrevia->notasEvaluacion->sortBy(function ($item) {
                    return strtotime($item->FechaRegistro);
                });
            @endphp
            <div>
                <ul class="list">
                    @foreach ($intervencionesOrdenadas as $item)
                        @php
                            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
                            $horaRegistro = substr($horaRegistro, 0, 5);
                        @endphp
                        <li>
                            <strong> Fecha: </strong>{{ $fechaRegistro }}
                            <strong> Hora: </strong>{{ $horaRegistro }}
                            <strong> Descripción:</strong> {{ $loop->iteration }}.- {{ $item->Descripcion }}
                            <span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
    </ol>

</body>

</html>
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
