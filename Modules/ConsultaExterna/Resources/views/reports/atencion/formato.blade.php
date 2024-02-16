@extends('layouts.pdf')

@section('content')
    @php        
        $datAdic = $atencion->paciente->DatosAdicionales;
        $consulta = $atencion->atencionCe;
        $callbackValStr = function ($item, $len = 80) {
            return strlen($item) > 0 ? $item : str_repeat('_ ', $len);
        };
        $diagnosticos = $atencion->diagnosticos->map(function ($item) {
            return implode('', ['(', $item->Diagnostico->Codigo, '-', $item->SubClasificacionDx->Codigo, ' -', $item->Diagnostico->Descripcion, ')']);
        });
        $diagnosticos_chunk = array_chunk($diagnosticos->toArray(), 2);
    @endphp
    <h3 class="text-center">
        <strong>FORMATO DE CONSULTA EXTERNA</strong>
    </h3>
    {{-- DATOS GENERALES --}}
    <strong>I. DATOS GENERALES</strong>
    <table width="100%">
        <tr>
            <td width="20%"><strong>FECHA:</strong> {{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
            <td width="20%"><strong>HORA ATENCION:</strong> {{ $atencion->HoraIngreso }}</td>
            <td width="20%"><strong>N°HC:</strong> {{ $atencion->paciente->NroDocumento }}</td>
            <td width="40%">
                <svg viewBox="0 0 230 20" preserveAspectRatio="none">
                    <rect id="check" x="25" y="1" width="20" height="15" stroke="black" fill="withe" />
                    <use xlink:href="#check" transform="translate(100 0)" />
                    <use xlink:href="#check" transform="translate(175 0)" />
                    <text>
                        <tspan x="0" y="12" font-size="10" font-weight="bold">SIS:</tspan>
                        <tspan x="50" y="12" font-size="10" font-weight="bold">PARTICULAR:</tspan>
                        <tspan x="160" y="12" font-size="10" font-weight="bold">OTRO:</tspan>
                        @switch($atencion->idFuenteFinanciamiento)
                            @case(3)
                                <tspan x="32" y="12" font-size="10" font-weight="bold">X</tspan>
                            @break

                            @case(1)
                                <tspan x="131" y="12" font-size="10" font-weight="bold">X</tspan>
                            @break

                            @default
                                <tspan x="205" y="12" font-size="10" font-weight="bold">X</tspan>
                        @endswitch
                    </text>
                </svg>
            </td>
        </tr>
        <tr>
            <td><strong>N°CUENTA:</strong> {{ $atencion->IdCuentaAtencion }}</td>
            <td><strong>N°ARCHIVO:</strong> {{ $atencion->paciente->NroHistoriaClinica }}</td>
            <td colspan="3"><strong>PACIENTE:</strong>
                {{ $atencion->paciente->ApellidosNombres }}
            </td>

        </tr>
    </table>
    <table>
        <tr>
            <td><strong>EDAD: </strong>{{ $atencion->EdadText }}</td>
            <td class="pl-1"><strong>PESO: </strong>{{ $consulta->TriajePeso }}</td>
            <td class="pl-1"><strong>TALLA: </strong>{{ $consulta->TriajeTalla }}</td>
            <td class="pl-1"><strong>ESPECIALIDAD: </strong>{{ $atencion->servicioIngreso->especialidad->Nombre }}</td>
            <td class="pl-1"><strong>N°REF: </strong>{{ $atencion->datosAdicionales->NroReferenciaOrigen }}</td>
            <td class="pl-1"><strong>EST.DE REF:
                </strong>{{ $atencion->datosAdicionales->establecimientoOrigen->Nombre }}
            </td>
        </tr>
    </table>
    {{-- ANAMNESIS --}}
    <strong>II. ANAMNESIS</strong> <br>
    <div class="pl-4">
        <strong>ENFERMEDAD ACTUAL</strong>
        <div class="pl-4">
            <strong>Tiempo de enfermedad:</strong>
            <span>{!! nl2br(e($consulta->CitaMotivoJson->TiempoEnfermedad ?? '')) !!}</span><br>
            <span><strong>Motivo de la consulta:</strong>
                {!! nl2br(e($consulta->CitaMotivoJson->MotivoConsulta ?? '')) !!}</span><br>
            @if ($atencion->paciente->IdTipoSexo == 2)
                <span><strong>Condición gestante:</strong>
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
                </span><br>
            @endif
            <span><strong>Sintomas y signos principales:</strong>
                {!! nl2br(e(optional($consulta->CitaMotivoJson)->Relato)) !!}</span><br>
            <span><strong>Funciones fisiológicas:</strong></span><br>
        </div>
        <strong>ANTECEDENTES</strong>
        <div class="pl-4">
            <strong>Personales:</strong>
            <div class="pl-3">
                <span><strong>Quirugicos:</strong> {{ $datAdic->antecedQuirurgico }}</span><br>
                <span><strong>Patologicos:</strong> {{ $datAdic->antecedPatologico }}</span><br>
                <span><strong>Alergicos:</strong> {{ $datAdic->antecedAlergico }}</span><br>
                <span><strong>Obstetrico:</strong> {{ $datAdic->antecedObstetrico }}</span><br>
                <span><strong>Otros:</strong> {{ $datAdic->antecedentes }}</span><br>
            </div>
            <span><strong>Familiares:</strong> {{ $datAdic->antecedFamiliar }}</span><br>
        </div>
    </div><br>
    {{-- EXAMEN FISICO --}}
    <strong>III. EXAMEN FÍSICO</strong>
    <div class="pl-5">
        <table width="100%">
            <tr class="border-none text-left">
                <td width="40%"><strong>Funciones Vitales</strong> T°: {{ $consulta->TriajeTemperatura }}</td>
                <td width="15%">P: {{ $consulta->TriajePulso }}</td>
                <td width="15%">R: {{ $consulta->TriajeFrecRespiratoria }}</td>
                <td width="20%">P/A: {{ $consulta->TriajePresion }}</td>
                <td width="10%">SatO: {{ $consulta->TriajeSaturacion }}</td>
            </tr>
        </table>
        <strong>Examen General:</strong><br>
        <div class="pl-2">
            <span>{{ optional($consulta->CitaExamenClinicoJson)->General }}</span><br>
        </div>
        <strong>Examen Regional:</strong><br>
        <div class="pl-2">
            @foreach (array_keys((array) $consulta->CitaExamenClinicoJson) as $key)
                @if ($key != 'General')
                    <span> <strong>{{ $key }}:</strong> {{ $consulta->CitaExamenClinicoJson->$key }}</span><br>
                @endif
            @endforeach
        </div>
    </div><br>
    {{-- DIAGNOSTICOS --}}
    <strong>IV. DIAGNOSTICO</strong>
    <div class="pl-5">
        <table>
            @foreach ($diagnosticos_chunk as $key => $diagnosticos)
                <tr>
                    @foreach ($diagnosticos as $diagnostico)
                        <td width="50%" valign="top">{{ $diagnostico }}</td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    </div><br>
    {{-- PLAN DE TRABAJO --}}
    <strong>V. PLAN DE TRABAJO</strong>
    @php
        /*ORDENES MEDICAS*/
        $solicitudes = $atencion->RecetasServ;
        // dd($solicitudes->toArray());
        $procedimientos = $atencion->procedimientos->map(function ($item) {
            $item->Detalles = implode('', ['(', $item->producto->Codigo, ' - ', $item->producto->Nombre, ')']);
            return $item;
        });
        $labSol = $solicitudes->whereIn('IdPuntoCarga', [2, 3]);
        $callback = function ($item) {
            $item->Detalles = $item->Detalles
                ->map(function ($diag) {
                    return implode('', ['(', $diag->item->Codigo, ' - ', $diag->item->Nombre, ')']);
                })
                ->implode(', ');
            return $item;
        };
        $labSol = $labSol->map($callback);
        $labImgs = $solicitudes->whereIn('IdPuntoCarga', [4, 20, 21, 22, 23]);
        $labImgs = $labImgs->map($callback);

        /*OTRAS ORDENES*/
        $otrasSol = $solicitudes->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23]);
        $otrasSol = $otrasSol->map($callback);

        /*RECETAS*/
        $recetas = $atencion->RecetasFarm;
        $recetas = $recetas->map(function ($item) {
            $item->Detalles = $item->Detalles->filter(function ($detalle) {
                return $detalle->item->TipoProducto == 0;
            });
            return $item;
        });
        $recetas = $recetas->filter(function ($item) {
            return $item->Detalles->count() > 0;
        });
        /*INTERCONSULTAS*/
        $interconsultas = \Modules\ConsultaExterna\Http\Resources\BothInterconsultaResource::make($atencion)->resolve();
        /*REFERENCIA*/
        $referencia = $atencion->datosAdicionales->establecimientoDestino;
        $referencia = $referencia->Codigo ? "$referencia->Nombre" : '';
    @endphp
    <div class="pl-4">
        <strong>EXAMENES DE AYUDA DIAGNOSTICA:</strong>
        <div class="pl-4">
            <strong>Laboratorio (Especifique):</strong>
            @foreach ($labSol as $value)
                <span>{{ $value->Detalles }}</span>
            @endforeach
            <br>
            <strong>Imágenes (Especifique):</strong>
            @foreach ($labImgs as $value)
                <span>{{ $value->Detalles }}</span>
            @endforeach
            <br>
            <strong>Resultado RX:</strong>
            <span></span><br>
        </div>
        <strong>PROCEDIMIENTOS DE CONSULTA AMBULATORIA:</strong> <br>
        @foreach ($otrasSol as $value)
            <span>{{ $value->Detalles }}</span> <br>
        @endforeach
        @foreach ($procedimientos as $value)
            <span>{{ $value->Detalles }}</span> <br>
        @endforeach
        <strong>INTERCONSULTA:</strong><br>
        <table width="100%">
            @foreach (array_chunk($interconsultas, 2) as $key => $rows)
                <tr>
                    @foreach ($rows as $col)
                        <td width="50%" valign="top">
                            ({{ collect($col['Diagnosticos'])->implode('CodigoDiagnostico', ', ') }} -
                            {{ $col['EspecialidadSolicitada'] }} - {{ $col['MotivoInterconsulta'] }}:
                            {{ $col['Resumen'] }})
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </table>
        <strong>SOLICITUDES DE OTROS PROCEDIMIENTOS:</strong><br>
        <table width="100%">
            @foreach ($atencion->SolicitudesProcedimientos->chunk(2) as $key => $rows)
                <tr>
                    @foreach ($rows as $col)
                        <td width="50%" valign="top">
                            {{ implode(' ', [
                                '(',
                                $col->Cantidad,
                                ')',
                                $col->producto->Codigo,
                                $col->producto->Nombre,
                                $col->Diagnostico->Codigo,
                                $col->Observacion,
                            ]) }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </table>
        {{-- <span>{{ $iterconsulta_str }}</span><br> --}}
        <strong>REFERENCIA A OTRO ESTABLECIMIENTO:</strong><br>
        <span>{{ $referencia }}</span><br>
        <strong>OBSERVACIONES:</strong>
        <span>{{ $consulta->CitaObservaciones }}</span><br>
        @if ($recetas->count() > 0)
            <strong>TRATAMIENTO:</strong><br>
            @foreach ($recetas as $receta)
                <table width="100%">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">MEDICAMENTO</th>
                            <th width="10%">DOSIS</th>
                            <th width="10%">VIA</th>
                            <th width="25%">FRECUENCIA</th>
                            <th width="15%">N° DE DIAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($receta->Detalles as $key => $detalle)
                            @php
                                $dosis = $detalle->DosisUnitaria ?? $detalle->dosis->NumeroDosis;
                            @endphp
                            <tr>
                                <td align="center" class="border-box">{{ $loop->iteration }}</td>
                                <td align="left" class="border-box">{{ $detalle->item->Nombre }}</td>
                                <td align="center" class="border-box">{{ $dosis }}</td>
                                <td align="center" class="border-box">{{ optional($detalle->via)->Descripcion }}</td>
                                <td align="center" class="border-box">{{ $detalle->frecuencia }}</td>
                                <td align="center" class="border-box">{{ $detalle->DuracionTratamiento }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        @endif
        <br>
        <div class="col-12">
            <div class="col-9">
                <strong>HOSPITALIZACIÓN(Especifique el servicio):</strong>
                @if ($atencion->IdTipoAlta == 6)
                    <span>{{ $atencion->servicioEgreso->Nombre ?? '' }}</span>
                @endif
                <br>
                <div class="col-12">
                    <div class="col-3">
                        <span>FECHA: {{$atencion->DatosAdicionales->ProximaCita ? $atencion->DatosAdicionales->ProximaCita->format('d/m/Y'):'' }}</span>                       
                    </div>
                    <div class="col-3">
                        <span>HORA: </span>
                    </div>
                </div>
                <span>CONTRAREFERENCIA AL ESTABLECIMIENTO DE ORIGEN:</span>
            </div>
            <div class="col-3">
                @include('common::signature', [
                    'mssg' => $atencion->medicoIngreso->empleado->ApellidosNombres,
                    'document' => $atencion->medicoIngreso->empleado->DNI,
                ])
            </div>
        </div>
    </div>
@endsection
