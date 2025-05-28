<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HISTORIA - CE</title>

    {{--<link rel="stylesheet" href="{{ asset('css/oficio.css') }}">--}}
    {!! cssInLine('css/oficio.css') !!} 
</head>

<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        
        $datosAdicionales = $atencion->DatosAdicionales;

        $consulta = $atencion->AtencionCe;
        $ef = $atencion->AtencionCe;

        $medicamentos = $atencion->RecetasFarm->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0);
        $procedimientos = $atencion->Procedimientos;

        $interconsultas = $atencion->AtencionInterconsultas;
        $interconsultasOld = $atencion->SolicitudesEspecialidades->where('IdEstado', 1)->unique('IdEspecialidad');

        $atencionCe = $atencion->atencionCe;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <div style="font-size: 22px;" class="text-bold">HISTORIA CLÍNICA DE CONSULTA EXTERNA</div>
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
                @if ($atencion->Origen->Codigo==='R')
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
            <div class="text-bold">ENFERMEDAD ACTUAL</div>
            <div>
                <div> 
                    {{-- consicion para evaluar el tipo de consultorio --}}
                    <b>Motivo de consulta:</b> {{ $consulta->CitaMotivoJson->MotivoConsulta?? $atencion->topicoMotivo->Motivo }}
                </div>
                <div>
                    <b>Tiempo de efermedad:</b> {{ $consulta->CitaMotivoJson->TiempoEnfermedad?? '' }}
                </div>
                <div>
                    <b>Síntomas y signos:</b> {{ $consulta->CitaMotivoJson->Relato?? '' }}
                </div>
                <div>
                    <b>Funciones biológicas:</b> {{ $consulta->CitaMotivoJson->FuncionesBiologicas?? '' }}
                </div>

                @if ($atencion->paciente->IdTipoSexo == 2)
                    <div>
                        <strong>Condición gestante:</strong>
                        {{ implode(' ', [
                            '(',
                            $atencion->condicionMaterna->Descripcion,
                            ') Fecha Probable de Parto: ',
                            $atencion->FechaProbableParto ? $atencion->FechaProbableParto->format('d-m-Y') : '',
                            '/ Altura Uterina: ',
                            $atencion->AlturaUterina,
                            '/ Edad Gestacional: ',
                            $atencion->EdadGestacionalSemanas ?? 0,
                            'semanas',
                            $atencion->EdadGestacionalDias ?? 0,
                            'días',
                        ]) }}
                    </div>
                @endif
            </div>
        </li>
        {{-- ANTECEDENTES --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">ANTECEDENTES</div>
            <div>
                @php
                    $antecedentes = $paciente->DatosAdicionales->AntecedentesArray;
                    $antFamiliares = $antecedentes['familiares'] ?? '';
                    $antPersonales = $antecedentes;
                    unset($antPersonales['familiares']);

                @endphp
                <ul class="list-none">
                    @if (count($antPersonales) > 0)
                        <li>
                            <div class="text-bold">Personales:</div>
                            <ul class="list">
                                @if (isset($antPersonales['quirurgicos']))
                                    <li>
                                        <label>Quirúrgicos:</label>
                                        <span>{{ $antPersonales['quirurgicos'] }}</span>
                                    </li>
                                @endif
                                @if (isset($antPersonales['patologicos']))
                                    <li>
                                        <label>Patológicos:</label>
                                        <span>{{ $antPersonales['patologicos'] }}</span>
                                    </li>
                                @endif
                                @if (isset($antPersonales['alergicos']))
                                    <li>
                                        <label>Alérgicos:</label>
                                        <span>{{ $antPersonales['alergicos'] }}</span>
                                    </li>
                                @endif
                                @if (isset($antPersonales['obstetricos']))
                                    <li>
                                        <label>Obstétricos:</label>
                                        <span>{{ $antPersonales['obstetricos'] }}</span>
                                    </li>
                                @endif
                                @if (isset($antPersonales['otros']))
                                    <li>
                                        <label>Otros:</label>
                                        <span>{{ $antPersonales['otros'] }}</span>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if ($antFamiliares)
                        <li>
                            <b>Familiares:</b> {{ $antFamiliares }}
                        </li>
                    @endif
                </ul>
            </div>
        </li>
        {{-- EXAMEN FÍSICO --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">EXAMEN FÍSICO</div>
            <div>
                @php
                    $triaje = $atencion->AtencionCe;
                    $examen = (array) $consulta->CitaExamenClinicoJson;
                    $examenGeneral = trim($examen['General'] ?? '');
                    $examenRegional = $examen;
                    unset($examenRegional['General']);

                    // dd($examenRegional);
                @endphp
                <ul class="list-none">
                    @if ($examenGeneral)
                        <li>
                            <span class="text-bold">General:</span>
                            {{ $examenGeneral }}
                        </li>
                    @endif

                    @if ($triaje->TriajeFecha)
                        <li>
                            <b>Signos vitales:</b>
                            <span>
                                @if ($triaje->TriajeTemperatura)
                                    <label style="margin-right: 16px">T: {{ $triaje->TriajeTemperatura }}°C</label>
                                @endif
                                @if ($triaje->TriajePulso)
                                    <label style="margin-right: 16px">P: {{ $triaje->TriajePulso }} lpm</label>
                                @endif
                                @if ($triaje->TriajeFrecRespiratoria)
                                    <label style="margin-right: 16px">FR: {{ $triaje->TriajeFrecRespiratoria }} rpm</label>
                                @endif
                                @if ($triaje->TriajePresion)
                                    <label style="margin-right: 16px">PA: {{ $triaje->TriajePresion }} mmHg</label>
                                @endif
                                @if ($triaje->TriajeSaturacion)
                                    <label style="margin-right: 16px">SatO2: {{ $triaje->TriajeSaturacion }} %</label>
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="text-bold">Talla:</span>
                            {{ $atencionCe->TriajeTalla }} {{ $atencionCe->TriajeTalla ? 'cm' : '' }}
                        </li>
                        <li>
                            <span class="text-bold">Peso:</span>
                            {{ $atencionCe->TriajePeso }} {{ $atencionCe->TriajeTalla ? 'Kg' : '' }}
                        </li>
                    @endif

                    @if (count($examenRegional) > 0)
                        <li>
                            <div class="text-bold">Regional:</div>
                            <ul class="list">
                                @if ($value = trim($examenRegional['Cardiovascular']?? ''))
                                    <li>Cardiovascular: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Respiratorio']?? ''))
                                    <li>Respiratorio: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Abdomen']?? ''))
                                    <li>Gastrointestinal: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Neurologico']?? ''))
                                    <li>Neurológico: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Genitourinario']?? ''))
                                    <li>Genitourinario: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Locomotor']?? ''))
                                    <li>Locomotor: {{ $value}}</li>
                                @endif
                                @if ($value = trim($examenRegional['Otros']?? ''))
                                    <li>Otros: {{ $value}}</li>
                                @endif
                            </ul>




                            {{-- @foreach ($examenRegional as $key => $value)
                                <div>{{ $key }}: {{ $value }}</div>
                            @endforeach --}}
                        </li>
                    @endif                    
                </ul>
            </div>
        </li>
        {{-- DIAGNOSTICOS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DIAGNÓSTICOS</div>
            <div>
                <ul class="list">
                    @foreach ($atencion->AtencionDiagnosticos as $item)
                        <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
        {{-- TRATAMIENTO --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">TRATAMIENTO</div>
            <div>
                @php
                    $recetasServ = $atencion->RecetasServ;
                    $labDetalles = $recetasServ
                        ->whereIn('IdPuntoCarga', [2, 3])
                        ->pluck('Detalles')
                        ->flatten();

                    $imgDetalles = $recetasServ
                        ->whereIn('IdPuntoCarga', [4, 20, 21, 22, 23])
                        ->pluck('Detalles')
                        ->flatten();

                    $otrDetalles = $recetasServ
                        ->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23])
                        ->pluck('Detalles')
                        ->flatten();
                @endphp

                <ul class="list-none">
                    @if ($medicamentos->count())
                        <li>
                            <div class="text-bold">Medicamentos</div>
                            <ol class="list">
                                @foreach ($medicamentos as $key => $detalle)
                                    <li>{{ $detalle->Indicacion2 }}</li>
                                @endforeach
                            </ol>
                        </li>
                    @endif
                    @if ($labDetalles->count())
                        <li>
                            <div class="text-bold">Laboratorio</div>
                            <ol class="list-none">
                                @foreach ($labDetalles as $key => $detalle)
                                    <li>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</li>
                                @endforeach
                            </ol>
                        </li>
                    @endif
                    @if ($imgDetalles->count())
                        <li>
                            <div class="text-bold">Imagenología</div>
                            <ol class="list-none">
                                @foreach ($imgDetalles as $key => $detalle)
                                    <li>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</li>
                                @endforeach
                            </ol>
                        </li>
                    @endif
                    @if ($otrDetalles->count())
                        <li>
                            <div class="text-bold">Otros procedimientos</div>
                            <ol class="list-none">
                                @foreach ($otrDetalles as $key => $detalle)
                                    <li>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</li>
                                @endforeach
                            </ol>
                        </li>
                    @endif
                </ul>
            </div>
        </li>
        {{-- PROCEDIMIENTOS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">PROCEDIMIENTOS OPERATIVOS</div>
            <div>
                <ul class="list-none">
                    @foreach ($procedimientos as $detalle)
                        <li>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</li>
                    @endforeach
                </ul>
            </div>
        </li>
        {{-- INTERCONSULTAS --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">INTERCONSULTAS</div>
            <div>
                @if ($interconsultas->count() || $interconsultasOld->count())
                    <div>
                        @if ($interconsultas->count())
                            <ul class="list-none">
                                @foreach ($interconsultas as $interconsulta)
                                    @php
                                        $dxCodigo = $interconsulta->InterconsultaDiagnosticos
                                            ->pluck('Diagnostico.Codigo')
                                            ->implode(', ');
                                    @endphp
                                    <li>
                                        {{ $interconsulta->EspecialidadSolicitada->Nombre }}
                                        - {{ $interconsulta->EspecialidadSolicitada->Nombre }}
                                        - {{ $interconsulta->MotivoInterconsulta->Descripcion }}
                                        - {{ $interconsulta->Resumen }}
                                        <span class="text-cursive">(Dx. {{ $dxCodigo }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        {{-- TODO deprecated --}}
                        @if ($interconsultasOld->count())
                            <ul style="margin: 0; padding-left: 0px; list-style: none;">
                                @foreach ($interconsultasOld as $interconsulta)
                                    <li>
                                        (Dx. {{ $interconsulta->Diagnostico->Codigo }})
                                        {{ $interconsulta->Especialidad->Nombre }}
                                        - {{ $interconsulta->motivo }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
        </li>
        {{-- CONDICION --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">CONDICIÓN / EVOLUCIÓN</div>
            <div>
                {{ $atencion->condicionAlta->Descripcion }}
            </div>
        </li>
        {{-- PRÓXIMA CITA --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">PRÓXIMA CITA</div>
            <div>
                <div>
                    <b>Destino: </b> {{ $atencion->DestinoAtencion->Descripcion }}
                </div>
                <div>
                    @if ($atencion->DestinoAtencion->Codigo === 'C')
                        <div>
                            <strong>Contrareferencia al establecimiento: </strong>
                            <span>{{ $datosAdicionales->EstablecimientoDestino->Nombre }}</span>
                        </div>
                        @if ($datosAdicionales->NroReferenciaDestino)
                            <div>
                                <strong>N° de contrareferencia: </strong>
                                <span>{{ $datosAdicionales->NroReferenciaDestino }}</span>
                            </div>
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'R')
                        <div>
                            <strong>Referencia al establecimiento: </strong>
                            <span>{{ $datosAdicionales->EstablecimientoDestino->Nombre }}</span>
                        </div>
                        @if ($datosAdicionales->NroReferenciaDestino)
                            <div>
                                <strong>N° de referencia: </strong>
                                <span>{{ $datosAdicionales->NroReferenciaDestino }}</span>
                            </div>
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'I')
                        @if ($datosAdicionales->ProximaCita)
                            <div>
                                <strong>Fecha proxima cita: </strong>
                                <span>{{ $datosAdicionales->ProximaCita->format('d/m/Y') }}</span>
                            </div>
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'H')
                        <div>
                            <strong>Servicio de hospitalización: </strong>
                        </div>
                    @endif
                </div>
            </div>
        </li>
    </ol>

    {{-- OBSERVACIONES --}}
    @if ($atencion->AtencionCe->CitaObservaciones)
        <div style="margin-top: 12px;">
            <strong>OBSERVACIONES: </strong>
            <span>{{ $atencion->AtencionCe->CitaObservaciones }}</span>
        </div>
    @endif

    {{-- RESPONSABLE --}}
    <div style="margin-top: 12px;">
        <div class="text-bold">RESPONSABLE DE LA ATENCIÓN</div>
        <div>
            <div>
                <b>Apellidos y nombres:</b> {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}
            </div>
            <div>
                <label>
                    <b>{{ $atencion->MedicoIngreso->Empleado->TipoDocumento->Descripcion }}:</b>
                    {{ $atencion->MedicoIngreso->Empleado->NroDocumento }}
                </label>

                @if ($atencion->MedicoIngreso->Colegiatura)
                    <label style="margin-left: 20px;">
                        <b>Colegiatura:</b>
                        {{ $atencion->MedicoIngreso->Colegiatura }}
                    </label>
                @endif
                @if ($atencion->MedicoIngreso->rne)
                    <label style="margin-left: 20px;">
                        <b>RNE:</b>
                        {{ $atencion->MedicoIngreso->rne }}
                    </label>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
