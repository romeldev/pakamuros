<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>NOTA OBSTETRICA</title>

    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
</head>

<body>
    @php
        $anamnesis = $reportePrevia->Anamnesis;
        $atencion = $reportePrevia->Atencion;
        $funciones = $reportePrevia->FuncionesBiologicas;
        $paciente = $atencion->Paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $datosAdicionales = $atencion->DatosAdicionales;
        $datosObstetricos = $atencion->DatosObstetricos;
        $datosFisiologicos = $atencion->DatosFisiologicos;
        $datosPatologicos = $atencion->DatosPatologicos;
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
            <div class="text-bold">DATOS DE LA NOTA</div>
            <table border="0" width="100%">
                <tr>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold" width="100px;">Cuenta:</td>
                                <td>{{ $atencion->IdCuenta }}</td>
                            </tr>
                            {{-- <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
                            </tr> --}}
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $reportePrevia->Servicio->Nombre }}</td>
                            </tr>

                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Fecha y hora (Apertura de la atención):</td>
                                <td>{{ $atencion->FechaHoraIngreso2 ?? '' }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Fecha y hora (Apertura de la evolución):</td>
                                <td>{{ $reportePrevia->FechaHoraIngreso ?? '' }}</td>
                            </tr>
                            {{-- <tr>
                                <td class="text-bold"></td>
                                <td></td>
                            </tr> --}}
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
        {{-- ANTECEDENTES --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">ANTECEDENTES</div>
            <b>DATOS FISIOLÓGICOS</b>
             <br>
            @if (filled($datosFisiologicos->Menarquia ?? ''))
                <div>
                    <strong>Menarquia:</strong> {{ $datosFisiologicos->Menarquia ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->RegimenCatamenial ?? ''))
                <div>
                    <strong>Regimen Catamenial:</strong> {{ $datosFisiologicos->RegimenCatamenial ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->Dismenorrea ?? ''))
                <div>
                    <strong>Dismenorrea:</strong> {{ $datosFisiologicos->Dismenorrea ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->Disparunia ?? ''))
                <div>
                    <strong>Disparunia:</strong> {{ $datosFisiologicos->Disparunia ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->Colporragia ?? ''))
                <div>
                    <strong>Colporragia:</strong> {{ $datosFisiologicos->Colporragia ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->PRelacionSexual ?? ''))
                <div>
                    <strong>IRS:</strong> {{ $datosFisiologicos->PRelacionSexual ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->ParejaSexual ?? ''))
                <div>
                    <strong>Parejas Sexuales:</strong> {{ $datosFisiologicos->ParejaSexual ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->URelacionSexual ?? ''))
                <div>
                    <strong>URS:</strong> {{ $datosFisiologicos->URelacionSexual ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->MetodosAnticonceptivos ?? ''))
                <div>
                    <strong>Metodos Anticonceptivos:</strong> {{ $datosFisiologicos->MetodosAnticonceptivos ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->VacunaAntitetanica ?? ''))
                <div>
                    <strong>Vacuna Antitetánica :</strong> {{ $datosFisiologicos->VacunaAntitetanica ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->Papanicolau ?? ''))
                <div>
                    <strong>Papanicolau :</strong> {{ $datosFisiologicos->Papanicolau ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->AtencionPreNatal ?? ''))
                <div>
                    <strong>N° CPN :</strong> {{ $datosFisiologicos->AtencionPreNatal ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->EstablecimientoAtencionAPN ?? ''))
                <div>
                    <strong>Establecimiento CPN :</strong> {{ $datosFisiologicos->EstablecimientoAtencionAPN ?? '' }}
                </div>
            @endif
            @if (filled($datosFisiologicos->ManipEmpirica ?? ''))
                <div>
                    <strong>Manip. Empírica :</strong> {{ $datosFisiologicos->ManipEmpirica ?? '' }}
                </div>
            @endif
            <b>DATOS OBSTÉTRICOS</b>
             <br>
            @if (filled($datosObstetricos->AntecedentesObstetricosImportantes ?? ''))
                <div>
                    <strong>Obstétricos Importantes:</strong>
                    {{ $datosObstetricos->AntecedentesObstetricosImportantes ?? '' }}
                </div>
            @endif
            <b>DATOS PATOLÓGICOS</b>
            @if (filled($datosPatologicos->Hipertension ?? ''))
                <div>
                    <strong>Hipertensión:</strong>
                    {{ $datosPatologicos->Hipertension ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Diabetes ?? ''))
                <div>
                    <strong>Diabetes:</strong>
                    {{ $datosPatologicos->Diabetes ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Tuberculosis ?? ''))
                <div>
                    <strong>Tuberculosis:</strong>
                    {{ $datosPatologicos->Tuberculosis ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Convulsiones ?? ''))
                <div>
                    <strong>Convulsiones:</strong>
                    {{ $datosPatologicos->Convulsiones ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Varices ?? ''))
                <div>
                    <strong>Varices:</strong>
                    {{ $datosPatologicos->Varices ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->TransSangui ?? ''))
                <div>
                    <strong>Trans. Sanguinea:</strong>
                    {{ $datosPatologicos->TransSangui ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Alergias ?? ''))
                <div>
                    <strong>Alergias:</strong>
                    {{ $datosPatologicos->Alergias ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Hepatitis ?? ''))
                <div>
                    <strong>Hepatitis:</strong>
                    {{ $datosPatologicos->Hepatitis ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Hospitalizaciones ?? ''))
                <div>
                    <strong>Hospitalizaciones:</strong>
                    {{ $datosPatologicos->Hospitalizaciones ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->IntervencionesQX ?? ''))
                <div>
                    <strong>Intervenciones QX:</strong>
                    {{ $datosPatologicos->IntervencionesQX ?? '' }}
                </div>
            @endif
            @if (filled($datosPatologicos->Otros ?? ''))
                <div>
                    <strong>Otros:</strong>
                    {{ $datosPatologicos->Otros ?? '' }}
                </div>
            @endif
        </li>
        {{-- ANAMNESIS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DATOS ANAMNESIS</div>
            @if ($datosObstetricos)
                <div>
                    <div>
                        @if ($datosObstetricos->IdCondicionMaterna == 1)
                            <b>(X)</b>
                        @else
                            <b>(&nbsp;)</b>
                        @endif
                        GESTANTE
                        @if ($datosObstetricos->IdCondicionMaterna == 2)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        PUERPERA
                        @if ($datosObstetricos->IdCondicionMaterna == 3)
                            <b>(X)</b>
                        @else
                            <b>( )</b>
                        @endif
                        NO GESTANTE
                    </div>
                </div>
                <div>
                    @if ($datosObstetricos->IdCondicionMaterna == 1)
                        @if (filled(\Carbon\Carbon::parse($datosObstetricos->FechaUltimaMenstruacion)->format('Y-m-d')))
                            <div>
                                {{-- consicion para evaluar el tipo de consultorio --}}
                                <b>Fecha Última Menstruación:</b>
                                {{ \Carbon\Carbon::parse($datosObstetricos->FechaUltimaMenstruacion)->format('Y-m-d') }}
                            </div>
                        @endif
                        @if (filled(\Carbon\Carbon::parse($datosObstetricos->FechaProbableParto)->format('Y-m-d')))
                            <div>
                                <b>Fecha Problable Parto:</b>
                                {{ \Carbon\Carbon::parse($datosObstetricos->FechaProbableParto)->format('Y-m-d') }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->EdadGestacionalSemanas ?? ''))
                            <div>
                                <b>Edad Gestacionel Semanas:</b> {{ $datosObstetricos->EdadGestacionalSemanas ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->EdadGestacionalDias ?? ''))
                            <div>
                                <b>Edad Gestacional Días:</b> {{ $datosObstetricos->EdadGestacionalDias ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Gesta ?? ''))
                            <div>
                                <strong>Gesta:</strong> {{ $datosObstetricos->Gesta ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Paridad ?? ''))
                            <div>
                                <strong>Paridad:</strong> {{ $datosObstetricos->Paridad ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->NroPartos ?? ''))
                            <div>
                                <strong>N° Partos:</strong> {{ $datosObstetricos->NroPartos ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->NroCesareas ?? ''))
                            <div>
                                <strong>N° Cesareas:</strong> {{ $datosObstetricos->NroCesareas ?? '' }}
                            </div>
                        @endif
                      
                    @endif
                </div>
                <div>
                    @if ($datosObstetricos->IdCondicionMaterna == 2)
                        @if (filled(\Carbon\Carbon::parse($datosObstetricos->FechaUltimaParto)->format('Y-m-d')))
                            <div>
                                <b>Fecha Última Parto:</b>
                                {{ \Carbon\Carbon::parse($datosObstetricos->FechaUltimaParto)->format('Y-m-d') }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Gesta ?? ''))
                            <div>
                                <b>Gesta:</b>
                                {{ $datosObstetricos->Gesta ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Paridad ?? ''))
                            <div>
                                <b>Paridad:</b> {{ $datosObstetricos->Paridad ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->NroCesareas ?? ''))
                            <div>
                                <b>N° Cesareas:</b> {{ $datosObstetricos->NroCesareas ?? '' }}
                            </div>
                        @endif
                    @endif
                </div>
                <div>
                    @if ($datosObstetricos->IdCondicionMaterna == 3)
                        @if (filled(\Carbon\Carbon::parse($datosObstetricos->FechaUltimaMenstruacion)->format('Y-m-d')))
                            <div>
                                <b>Fecha Última Menstruación:</b>
                                {{ \Carbon\Carbon::parse($datosObstetricos->FechaUltimaMenstruacion)->format('Y-m-d') }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Gesta ?? ''))
                            <div>
                                <b>Gesta:</b>
                                {{ $datosObstetricos->Gesta ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->Paridad ?? ''))
                            <div>
                                <b>Paridad:</b> {{ $datosObstetricos->Paridad ?? '' }}
                            </div>
                        @endif
                        @if (filled($datosObstetricos->NroCesareas ?? ''))
                            <div>
                                <b>N° Cesareas:</b> {{ $datosObstetricos->NroCesareas ?? '' }}
                            </div>
                        @endif
                    @endif
                @else
                    <div class="text-center" style="margin-top: 10px;">
                        <i>No se han registrado datos de anamnesis.</i>
                    </div>
            @endif
            </div>
            @if (filled($anamnesis->MotivoIngreso ?? ''))
                <div>
                    <b>Motivo de ingreso:</b> {{ $anamnesis->MotivoIngreso ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->EvolucionObstetrica ?? ''))
                <div>
                    <b>Evolución Obstetrica:</b> {{ $anamnesis->EvolucionObstetrica ?? '' }}
                </div>
            @endif
            <b>FUNCIONES BIOLÓGICAS</b>
            @if (filled($anamnesis->funcionesBiologicas->Apetito ?? ''))
                <div>
                    <b>Apetito:</b> {{ $anamnesis->funcionesBiologicas->Apetito ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->funcionesBiologicas->Sed ?? ''))
                <div>
                    <b>Sed:</b> {{ $anamnesis->funcionesBiologicas->Sed ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->funcionesBiologicas->Sueño ?? ''))
                <div>
                    <b>Sueño:</b> {{ $anamnesis->funcionesBiologicas->Sueño ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->funcionesBiologicas->Orina ?? ''))
                <div>
                    <b>Orina:</b> {{ $anamnesis->funcionesBiologicas->Orina ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->funcionesBiologicas->Deposiciones ?? ''))
                <div>
                    <b>Deposiciones:</b> {{ $anamnesis->funcionesBiologicas->Deposiciones ?? '' }}
                </div>
            @endif
            @if (filled($anamnesis->funcionesBiologicas->PesoFetal ?? ''))
                <div>
                    <b>Peso Fetal:</b> {{ $anamnesis->funcionesBiologicas->PesoFetal ?? '' }}
                </div>
            @endif
        </li>
        {{-- OBJETIVOS --}}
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
                        @if (filled($objetivos->EstadoGeneral ?? ''))
                            <div>
                                <b>Estado General y Sensorio:</b> {{ $objetivos->EstadoGeneral ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PielMucosas ?? ''))
                            <div>
                                <b>Piel y Mucosas:</b>
                                {{ $objetivos->PielMucosas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Mamas ?? ''))
                            <div>
                                <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Abdomen ?? ''))
                            <div>
                                <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->AlturaUterina ?? ''))
                            <div>
                                <strong>ltura Uterina:</strong> {{ $objetivos->AlturaUterina ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->gradoEncajamiento->Descripcion ?? ''))
                            <div>
                                <strong>Grado de
                                    Encajamiento: </strong>{{ $objetivos->gradoEncajamiento->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PF ?? ''))
                            <div>
                                <strong>Peso Fetal:</strong> {{ $objetivos->PF ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->MF ?? ''))
                            <div>
                                <strong>Movimientos Fetales:</strong> {{ $objetivos->MF ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->TonoUterino ?? ''))
                            <div>
                                <strong>Tono Uterino:</strong> {{ $objetivos->TonoUterino ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->DU ?? ''))
                            <div>
                                <strong>Dinámica Uterin.:</strong> {{ $objetivos->DU ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->GenitalesExternos ?? ''))
                            <div>
                                <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos }}
                            </div>
                        @endif
                        @if (filled($objetivos->Vagina ?? ''))
                            <div>
                                <strong>Vagina:</strong>
                                {{ $objetivos->Vagina ?? '' }}
                            </div>
                        @endif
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

                        @if (filled($objetivos->Cervix ?? ''))
                            <div>
                                <strong>Cervix:</strong>
                                {{ $objetivos->Cervix ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Tamaño ?? ''))
                            <div>
                                <strong>Tamaño:</strong>
                                {{ $objetivos->Tamaño ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->posicion->Descripcion ?? ''))
                            <div>
                                <strong>Posición:</strong>
                                {{ $objetivos->posicion->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->orificios->Descripcion ?? ''))
                            <div>
                                <strong>Orificios:</strong>
                                {{ $objetivos->orificios->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->consistencia->Descripcion ?? ''))
                            <div>
                                <strong>Consistencia:</strong>
                                {{ $objetivos->consistencia->Descripcion ?? ''}}
                            </div>
                        @endif
                        @if (filled($objetivos->Dilatacion ?? ''))
                            <div>
                                <strong>Dilatación:</strong>
                                {{ $objetivos->Dilatacion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Borramiento ?? ''))
                            <div>
                                <strong>Borramiento:</strong>
                                {{ $objetivos->Borramiento ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->AlturaP ?? ''))
                            <div>
                                <strong>Altura P.:</strong>
                                {{ $objetivos->AlturaP ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->membranas->Descripcion ?? ''))
                            <div>
                                <strong>Membranas Ovulares.:</strong>
                                {{ $objetivos->membranas->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->VariedadP ?? ''))
                            <div>
                                <strong>Variedad de Presentación.:</strong>
                                {{ $objetivos->VariedadP ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PerdidaTM ?? ''))
                            <div>
                                <strong>Pérdidad de Tapón Mucoso:</strong>
                                {{ $objetivos->PerdidaTM ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PerdidaSV ?? ''))
                            <div>
                                <strong>Pérdida de Sangrado Vaginal:</strong>
                                {{ $objetivos->PerdidaSV ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->ProlapsoCU ?? ''))
                            <div>
                                <strong>Prolapso Cordón Umbilical:</strong>
                                {{ $objetivos->ProlapsoCU ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->liquido->Descripcion ?? ''))
                            <div>
                                <strong>Liquido:</strong>
                                {{ $objetivos->liquido->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Color ?? ''))
                            <div>
                                <strong>Color:</strong>
                                {{ $objetivos->Color ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Olor->Descripcion ?? ''))
                            <div>
                                <strong>Olor:</strong>
                                {{ $objetivos->Olor->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Extremidades->Descripcion ?? ''))
                            <div>
                                <strong>Extremidades:</strong>
                                {{ $objetivos->Extremidades->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Edema ?? ''))
                            <div>
                                <strong>Descricpción Edema:</strong>
                                {{ $objetivos->Edema ?? '' }}
                            </div>
                        @endif
                    @endif
                </div>
                <div>
                    @if ($objetivos->CondicionMaterna == 1)

                        @if (filled($objetivos->EstadoGeneral ?? ''))
                            <div>
                                <b>Estado General y Sensorio:</b>
                                {{ $objetivos->EstadoGeneral ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PielMucosas ?? ''))
                            <div>
                                <b>Piel y Mucosas:</b>
                                {{ $objetivos->PielMucosas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Mamas ?? ''))
                            <div>
                                <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Abdomen ?? ''))
                            <div>
                                <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Utero ?? ''))
                            <div>
                                <strong>Utero:</strong> {{ $objetivos->Utero ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->HeridaOperatoria ?? ''))
                            <div>
                                <strong>Herida Operatoia:</strong> {{ $objetivos->HeridaOperatoria ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->GenitalesExternos ?? ''))
                            <div>
                                <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Extremidades->Descripcion ?? ''))
                            <div>
                                <strong>Extremidades:</strong> {{ $objetivos->Extremidades->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Edema ?? ''))
                            <div>
                                <strong>Descripción Edema:</strong> {{ $objetivos->Edema ?? '' }}
                            </div>
                        @endif
                    @endif
                </div>
                <div>
                    @if ($objetivos->CondicionMaterna == 2)
                        @if (filled($objetivos->EstadoGeneral ?? ''))
                            <div>
                                <b>Estado General y Sensorio:</b>
                                {{ $objetivos->EstadoGeneral ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->PielMucosas ?? ''))
                            <div>
                                <b>Piel y Mucosas:</b>
                                {{ $objetivos->PielMucosas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Mamas ?? ''))
                            <div>
                                <b>Mamas:</b> {{ $objetivos->Mamas ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Abdomen ?? ''))
                            <div>
                                <b>Abdomen:</b> {{ $objetivos->Abdomen ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->GenitalesExternos ?? ''))
                            <div>
                                <strong>Genitales Externos:</strong> {{ $objetivos->GenitalesExternos ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Vagina ?? ''))
                            <div>
                                <strong>Vagina:</strong> {{ $objetivos->Vagina ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Cervix ?? ''))
                            <div>
                                <strong>Cervix:</strong> {{ $objetivos->Cervix ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Observaciones ?? ''))
                            <div>
                                <strong>Observaciones:</strong> {{ $objetivos->Observaciones ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Extremidades->Descripcion ?? ''))
                            <div>
                                <strong>Extremidades:</strong> {{ $objetivos->Extremidades->Descripcion ?? '' }}
                            </div>
                        @endif
                        @if (filled($objetivos->Edema ?? ''))
                            <div>
                                <strong>Descripción Edema:</strong> {{ $objetivos->Edema ?? '' }}< </div>
                            </div>
                        @endif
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