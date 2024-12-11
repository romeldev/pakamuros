<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Receta</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            /* font-family: "Arial"; */
            /* font-family: sans-serif; */

            margin: 0;
            padding: 0;
            font-size: 12px !important;
            /* letter-spacing: 0.7px !important; */
            /* line-height: 1.5;   */
            letter-spacing: 0.4mm !important;


        }

        /* SNIPPETBUCKET.COM, CSS CODE WITH LETTER SPACING */
        /* p {
            letter-spacing: 0.4mm !important;
            text-align: justify;
            font-kerning: normal;
            text-rendering: optimize-speed;
        } */

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .text-start {
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .line {
            border-bottom: 1px solid black;
            margin: 4px 0;
        }
    </style>
</head>

<body>

    @php
        $consulta = $atencion->AtencionCe;
        $paciente = $atencion->Paciente;
        $datosAdicionales = $atencion->DatosAdicionales;
    @endphp


    <div class="text-bold">I. DATOS GENERALES</div>
    <div style="margin-left: 20px">
        <div class="clearfix">
            <div style="width: 25%; float: left;">
                <span class="text-bold">Fecha:</span>
                {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}
            </div>
            <div style="width: 25%; float: left;">
                <span class="text-bold">N° Historia:</span>
                {{ $atencion->Paciente->NumeroHistoria }}
            </div>
            <div style="width: 50%; float: left;">
                <span class="text-bold">Financiamiento:</span>
                {{ $atencion->FuenteFinanciamiento->Descripcion }}
            </div>
        </div>
        <div class="clearfix">
            <div style="width: 25%; float: left;">
                <span class="text-bold">Cuenta:</span>
                {{ $atencion->IdCuenta }}
            </div>
            <div style="width: 25%; float: left;">
                <span class="text-bold">N° Archivo:</span>
                {{ $atencion->Paciente->NumeroArchivo }}
            </div>
            <div style="width: 50%; float: left;">
                <span class="text-bold">Paciente:</span>
                {{ $atencion->Paciente->ApellidosNombres }}
            </div>
        </div>
        <div class="clearfix">
            <div style="width: 25%; float: left;">
                <label style="margin-right: 10px">
                    <strong>Edad:</strong>
                    <span>{{ $atencion->EdadText }}</span>
                </label>
            </div>
            <div style="width: 25%; float: left;">
                <label style="margin-right: 10px">
                    <strong>Peso:</strong>
                    @if ($atencion->AtencionCe->TriajePeso)
                        <span>{{ $atencion->AtencionCe->TriajePeso }} kg</span>
                    @endif
                </label>
                <label style="margin-right: 10px">
                    <strong>Talla:</strong>
                    @if ($atencion->AtencionCe->TriajeTalla)
                        <span>{{ $atencion->AtencionCe->TriajeTalla }} cm</span>
                    @endif
                </label>
            </div>
    
            <div style="width: 50%; float: left;">
                <strong>Especialidad:</strong>
                <span>{{ $atencion->ServicioIngreso->Especialidad->Nombre }}</span>
            </div>
        </div>
        @if ($atencion->Origen->Codigo==='R')
            <div class="clearfix">
                <div style="width: 25%; float: left;">
                    <strong>N° de referencia:</strong>
                    <span>{{ $datosAdicionales->NroReferenciaOrigen }}</span>
                </div>
                <div style="width: 75%; float: left;">
                    <strong>Establecimiento de referencia:</strong>
                    <span>{{ $datosAdicionales->EstablecimientoOrigen->Nombre }}</span>
                </div>
            </div>
        @endif
    </div>

    <br>
    <div class="text-bold">II. ANAMNESIS</div>
    <div style="margin-left: 20px;">
        <strong>ENFERMEDAD ACTUAL</strong>
        <div style="margin-left: 20px;">
            <div>
                <strong>Tiempo de enfermedad: </strong>
                <span>{!! nl2br(e($consulta->CitaMotivoJson->TiempoEnfermedad ?? '')) !!}</span>
            </div>
            <div>
                <strong>Motivo de consulta: </strong>
                <span>{!! nl2br(e($consulta->CitaMotivoJson->MotivoConsulta ?? '')) !!}</span>
            </div>
            @if ($atencion->paciente->IdTipoSexo == 2)
                <div>
                    <strong>Condicion gestante: </strong>
                    <span>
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
                    </span>
                </div>
            @endif
            <div>
                <strong>Sintomas y signos principales: </strong>
                <span>{!! nl2br(e(optional($consulta->CitaMotivoJson)->Relato)) !!}</span>
            </div>
            <div>
                <strong>Funciones fisiológicas: </strong>
                <span>{!! nl2br(e($consulta->CitaMotivoJson->MotivoConsulta ?? '')) !!}</span>
            </div>
        </div>
        <div class="text-bold">ANTECEDENTES</div>
        <div style="margin-left: 20px;">
            @php
                $antecedentes = $paciente->DatosAdicionales->AntecedentesArray;
                $antFamiliares = $antecedentes['familiares'] ?? '';
                $antPersonales = $antecedentes;
                unset($antPersonales['familiares']);
            @endphp

            <div class="text-bold">Personales:</div>
            <div style="margin-left: 20px;">
                @if (isset($antPersonales['quirurgicos']))
                    <div>
                        <strong>Quirúrgicos:</strong>
                        <span>{{ $antPersonales['quirurgicos'] }}</span>
                    </div>
                @endif
                @if (isset($antPersonales['patologicos']))
                    <div>
                        <strong>Patológicos:</strong>
                        <span>{{ $antPersonales['patologicos'] }}</span>
                    </div>
                @endif
                @if (isset($antPersonales['alergicos']))
                    <div>
                        <strong>Alérgicos:</strong>
                        <span>{{ $antPersonales['alergicos'] }}</span>
                    </div>
                @endif
                @if (isset($antPersonales['obstetricos']))
                    <div>
                        <strong>Obstétricos:</strong>
                        <span>{{ $antPersonales['obstetricos'] }}</span>
                    </div>
                @endif
                @if (isset($antPersonales['otros']))
                    <div>
                        <strong>Otros:</strong>
                        <span>{{ $antPersonales['otros'] }}</span>
                    </div>
                @endif
            </div>
            <div>
                <strong>Familiares:</strong>
                <span>{{ $antFamiliares }}</span>
            </div>
        </div>
    </div>

    <br>
    <div class="text-bold">III. EXAMEN FÍSICO</div>
    <div style="margin-left: 20px;">
        <div>
            <strong>Funciones vitales:</strong>
            <span>
                @if ($atencion->AtencionCe->TriajeTemperatura)
                    <label style="margin-right: 16px">T: {{ $atencion->AtencionCe->TriajeTemperatura }}°C</label>
                @endif
                @if ($atencion->AtencionCe->TriajePulso)
                    <label style="margin-right: 16px">P: {{ $atencion->AtencionCe->TriajePulso }} lpm</label>
                @endif
                @if ($atencion->AtencionCe->TriajeFrecRespiratoria)
                    <label style="margin-right: 16px">FR: {{ $atencion->AtencionCe->TriajeFrecRespiratoria }}
                        rpm</label>
                @endif
                @if ($atencion->AtencionCe->TriajePresion)
                    <label style="margin-right: 16px">PA: {{ $atencion->AtencionCe->TriajePresion }} mmHg</label>
                @endif
                @if ($atencion->AtencionCe->TriajeSaturacion)
                    <label style="margin-right: 16px">SatO2: {{ $atencion->AtencionCe->TriajeSaturacion }} %</label>
                @endif
            </span>
        </div>

        @php
            $examen = (array) $consulta->CitaExamenClinicoJson;
            $examenGeneral = trim($examen['General'] ?? '');
            $examenRegional = $examen;
            unset($examenRegional['General']);
        @endphp
        <div>
            <strong>Examen general:</strong>
            @if ($examenGeneral)
                <div>{{ $examenGeneral }}</div>
            @endif
        </div>
        <div>
            <strong>Examen regional:</strong>
            @foreach ($examenRegional as $key => $value)
                <div>{{ $key }}: {{ $value }}</div>
            @endforeach
        </div>
    </div>

    <br>
    <div class="text-bold">IV. DIAGNÓSTICO</div>
    <div style="margin-left: 20px;">
        @foreach ($atencion->AtencionDiagnosticos as $detalle)
            <div>
                {{ $detalle->Diagnostico->Codigo }} - {{ $detalle->Diagnostico->Descripcion }}
                (<i>{{ $detalle->SubClasificacionDx->Descripcion }}</i>)
            </div>
        @endforeach
    </div>

    <br>
    <div class="text-bold">V. PLAN DE TRABAJO</div>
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

            $interconsultas = $atencion->AtencionInterconsultas;
            $interconsultasOld = $atencion->SolicitudesEspecialidades->where('IdEstado', 1)->unique('IdEspecialidad');

            $procedimientos = $atencion->Procedimientos;

            $solicitudesOtrosProcedimientos = $recetasServ
                ->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23])
                ->pluck('Detalles')
                ->flatten();

            $solicitudesProcedimientos = $atencion->SolicitudesProcedimientos; // deprecated sisgalen

            $labDetallesText = $labDetalles
                ->map(function ($detalle) {
                    return '[ <b>' . $detalle->Producto->Codigo . '</b> - ' . $detalle->Producto->Nombre . ']';
                })
                ->implode(', ');

            $imgDetallesText = $imgDetalles
                ->map(function ($detalle) {
                    return '[ <b>' . $detalle->Producto->Codigo . '</b> - ' . $detalle->Producto->Nombre . ']';
                })
                ->implode(', ');


            $medicamentos = $atencion->RecetasFarm->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0);
        @endphp
        <div style="margin-left: 20px;">
            {{-- EXAMENES DE AYUDA DIAGNÓSTICA --}}
            <div>
                <strong>EXAMENES DE AYUDA DIAGNÓSTICA:</strong>
                <div>
                    <strong>Laboratorio (especifique): </strong>
                    <span>{!! $labDetallesText !!}</span>
                </div>
                <div>
                    <strong>Imágenes (especifique): </strong>
                    <span>{!! $imgDetallesText !!}</span>
                </div>
                <div>
                    <strong>Resultados RX: </strong>
                </div>
            </div>

            {{-- PROCEDIMIENTOS --}}
            @if ($procedimientos->count())
                <br>
                <div>
                    <strong>PROCEDIMIENTOS DE CONSULTA AMBULATORIA:</strong>
                    @foreach ($procedimientos as $detalle)
                        <div>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</div>
                    @endforeach
                </div>
            @endif

            {{-- INTERCONSULTA --}}
            @if ($interconsultas->count() || $interconsultasOld->count())
                <br>
                <div>
                    <strong>INTERCONSULTA:</strong>
                    @foreach ($interconsultas as $interconsulta)
                        @php
                            $dxCodigo = $interconsulta->InterconsultaDiagnosticos
                                ->pluck('Diagnostico.Codigo')
                                ->implode(', ');
                        @endphp
                        <div>
                            (Dx. {{ $dxCodigo }})
                            {{ $interconsulta->EspecialidadSolicitada->Nombre }}
                            - {{ $interconsulta->EspecialidadSolicitada->Nombre }}
                            - {{ $interconsulta->MotivoInterconsulta->Descripcion }}
                            - {{ $interconsulta->Resumen }}
                        </div>
                    @endforeach
                    {{-- TODO deprecated --}}
                    @foreach ($interconsultasOld as $interconsulta)
                        <div>
                            (Dx. {{ $interconsulta->Diagnostico->Codigo }})
                            {{ $interconsulta->Especialidad->Nombre }}
                            - {{ $interconsulta->motivo }}
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- SOLICITUDES DE OTROS PROCEDIMIENTOS --}}
            @if ($solicitudesOtrosProcedimientos->count() || $solicitudesOtrosProcedimientos->count())
                <br>
                <div>
                    <strong>SOLICITUDES DE OTROS PROCEDIMIENTOS:</strong>
                    @foreach ($solicitudesOtrosProcedimientos as $detalle)
                        <div>{{ $detalle->Item->Codigo }} - {{ $detalle->Item->Nombre }} ({{ $detalle->CantidadPedida }})
                        </div>
                    @endforeach
                    {{-- TODO deprecated --}}
                    @foreach ($solicitudesProcedimientos as $detalle)
                        <div>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}
                            ({{ $detalle->Cantidad }})</div>
                    @endforeach
                </div>
            @endif

            {{-- MEDICAMENTOS --}}
            @if ($medicamentos->count())
                <br>
                <div>
                    <strong>MEDICAMENTOS:</strong>
                    @foreach ($medicamentos as $key => $detalle)
                        <div>
                            {{$key+1}}. {{ $detalle->Indicacion2 }} 
                        </div>
                    @endforeach
                </div>
            @endif


            {{-- DESTINO --}}
            <br>
            <div>
                <strong>DESTINO:</strong>
                <span>{{ $atencion->DestinoAtencion->Descripcion }}</span>


                <div style="margin-left: 20px;">
                    @if ($atencion->DestinoAtencion->Codigo === 'C' )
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
                    @if ($atencion->DestinoAtencion->Codigo === 'R' )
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
                    @if ($atencion->DestinoAtencion->Codigo === 'I' )
                        @if ($datosAdicionales->ProximaCita)
                            <div>
                                <strong>Proxima cita: </strong>
                                <span>{{ $datosAdicionales->ProximaCita->format('d/m/Y') }}</span>
                            </div>
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'H' )
                        <div>
                            <strong>Servicio de hospitalización: </strong>
                        </div>
                    @endif
                </div>
            </div>

            {{-- OBSERVACIONES --}}
            @if ($atencion->AtencionCe->CitaObservaciones )
                <br>
                <div>
                    <strong>OBSERVACIONES: </strong>
                    <span>{{ $atencion->AtencionCe->CitaObservaciones }}</span>
                </div>
            @endif
        </div>
    </div>


    <br>
    <div class="text-bold">
        RESPONSABLE DE LA ATENCIÓN
    </div>
    <div style="margin-left: 20px;">
        <div> <b>Apellidos y nombres:</b> {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</div>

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
</body>

</html>
