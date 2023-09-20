@extends('layouts.pdf')

@section('content')
    @php
        $datAdic = $atencion->paciente->DatosAdicionales;
        $atencionCE = $atencion->atencionCe;
        $diagnosticos = $atencion->diagnosticos
            ->map(function ($item) {
                return '(' . $item->Diagnostico->Codigo . '-' . $item->SubClasificacionDx->Codigo . ' -' . $item->Diagnostico->Descripcion . ')';
            })
            ->implode("\n");
    @endphp
    <h3 class="text-center"><strong>FORMATO DE CONSULTA EXTERNA</strong></h3>
    {{-- DATOS GENERALES --}}
    <strong>I. DATOS GENERALES</strong>
    <div style="width: 100%">
        <svg viewBox="0 0 1900 150" preserveAspectRatio="none">
            <rect id="check" x="1270" y="0" width="50" height="40" stroke="black" fill="withe" />
            <use xlink:href="#check" transform="translate(300 0)" />
            <use xlink:href="#check" transform="translate(490 0)" />
            <text>
                <tspan y="30" font-size="25" font-weight="bold">FECHA:</tspan>
                <tspan x="400" y="30" font-size="25" font-weight="bold">HORA ATENCIÓN:
                </tspan>
                <tspan x="900" y="30" font-size="25" font-weight="bold">N°HC:</tspan>
                <tspan x="1200" y="30" font-size="25" font-weight="bold">SIS:</tspan>
                <tspan x="1350" y="30" font-size="25" font-weight="bold">PARTICULAR:</tspan>
                <tspan x="1650" y="30" font-size="25" font-weight="bold">OTRO:</tspan>
                <tspan x="0" y="70" font-size="25" font-weight="bold">NOMBRE Y APELLIDOS
                    DEL PACIENTE:
                </tspan>
                <tspan x="0" y="110" font-size="25" font-weight="bold">EDAD:</tspan>
                <tspan x="200" y="110" font-size="25" font-weight="bold">PESO:</tspan>
                <tspan x="370" y="110" font-size="25" font-weight="bold">TALLA:</tspan>
                <tspan x="550" y="110" font-size="25" font-weight="bold">ESPECIALIDAD:</tspan>
                <tspan x="1200" y="110" font-size="25" font-weight="bold">N°REF:</tspan>
                <tspan x="1500" y="110" font-size="25" font-weight="bold">EST.DE REF:</tspan>
            </text>
            <text>
                <tspan x="100" y="30" font-size="25">{{ $atencion->FechaIngreso->format('d/m/Y') }}
                </tspan>
                <tspan x="630" y="30" font-size="25">{{ $atencion->HoraIngreso }}</tspan>
                <tspan x="990" y="30" font-size="25">{{ $atencion->NroHistoriaClinica }}</tspan>
                <tspan x="500" y="70" font-size="25">{{ $atencion->paciente->ApellidosNombres }}</tspan>
                <tspan x="80" y="110" font-size="25">{{ $atencion->EdadText }}</tspan>
                <tspan x="280" y="110" font-size="25">{{ $atencionCE->TriajePeso }}</tspan>
                <tspan x="460" y="110" font-size="25">{{ $atencionCE->TriajeTalla }}</tspan>
                <tspan x="750" y="110" font-size="25">
                    {{ $atencion->servicioIngreso->especialidad->Nombre }}
                </tspan>
                <tspan x="1300" y="110" font-size="25">
                    {{ $atencion->datosAdicionales->NroReferenciaOrigen }}</tspan>
                @switch($atencion->idFuenteFinanciamiento)
                    @case(1)
                        <tspan x="1285" y="30" font-size="25" font-weight="bold">X</tspan>
                    @break

                    @case(3)
                        <tspan x="1585" y="30" font-size="25" font-weight="bold">X</tspan>
                    @break

                    @default
                        <tspan x="1775" y="30" font-size="25" font-weight="bold">X</tspan>
                @endswitch
            </text>
        </svg>
    </div>
    {{-- ANAMNESIS --}}
    <strong>II. ANAMNESIS</strong> <br>
    <div class="pl-4">
        <strong>ENFERMEDAD ACTUAL</strong>
        <div class="pl-4">
            <strong>Tiempo de enfermedad:</strong>
            <span></span><br>
            <span><strong>Motivo de la consulta:</strong> {{ $atencionCE->CitaMotivo }}</span><br>
            <span><strong>Sintomas y signos principales:</strong></span><br>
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
                <td width="40%"><strong>Funciones Vitales</strong> T°: {{ $atencionCE->TriajeTemperatura }}</td>
                <td width="15%">P: {{ $atencionCE->TriajePulso }}</td>
                <td width="15%">R: {{ $atencionCE->TriajeFrecRespiratoria }}</td>
                <td width="20%">P/A: {{ $atencionCE->TriajePresion }}</td>
                <td width="10%">SatO: {{ $atencionCE->TriajeSaturacion }}</td>
            </tr>
        </table>
        <strong>Examen General:</strong>
        <span>{{ $atencionCE->CitaExamenClinico }}</span><br>
        <strong>Examen Regional:</strong>
        <span></span><br>
    </div><br>
    {{-- DIAGNOSTICOS --}}
    <strong>IV. DIAGNOSTICO</strong>
    <div class="pl-5">{{ $diagnosticos }}</div><br>
    {{-- PLAN DE TRABAJO --}}
    <strong>V. PLAN DE TRABAJO</strong>
    <div class="pl-4">
        <strong>EXAMENES DE AYUDA DIAGNOSTICA:</strong>
        <div class="pl-4">
            <strong>Laboratorio (Especifique):</strong>
            <span></span><br>
            <strong>Imágenes (Especifique):</strong>
            <span></span><br>
            <strong>Resultado RX:</strong>
            <span></span><br>
        </div>
        <strong>PROCEDIMIENTOS DE CONSULTA AMBULATORIA:</strong>
        <div class="pl-4">
            <span>Curación(__), Retiro de puntos(__), Nebulización(__), Colocación de Sonda
                Foley(__), Debridación Abseso (__), Colocación de Yeso (__), Retiro de Yeso (__), Extracción Uña (__),
                Excisión
                (especificar)</span><br>
            <span>Otros (especificar):</span>
            <span>{{ str_repeat('_', 100) }}</span><br>
            <strong>INTERCONSULTA:</strong>
            <span>{{ str_repeat('_', 100) }}</span><br>
            <strong>REFERENCIA A OTRO ESTABLECIMIENTO:</strong>
            <span>{{ str_repeat('_', 70) }}</span><br>
            <strong>TRATAMIENTO:</strong><br>
            @php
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
            @endphp
            @foreach ($recetas as $receta)
                <div class="col-12">
                    <div class="col-6">{{ strtoupper($receta->Estado->Estado) }}</div>
                    <div class="col-3"><strong>Emitido: {{ $receta->FechaReceta->format('d-m-Y H:i') }}</strong></div>
                </div>
                <table width="100%">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">MEDICAMENTO</th>
                            <th width="15%">DOSIS</th>
                            <th width="15%">VIA DE ADM.</th>
                            <th width="15%">FRECUENCIA</th>
                            <th width="15%">N° DE DIAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($receta->Detalles as $key => $detalle)
                            <tr>
                                <td align="center" class="border-box">{{ $loop->iteration }}</td>
                                <td align="left" class="border-box">{{ $detalle->item->Nombre }}</td>
                                <td align="center" class="border-box">{{ $detalle->dosis->NumeroDosis }}</td>
                                <td align="center" class="border-box">{{ optional($detalle->via)->Descripcion }}</td>
                                <td align="center" class="border-box">{{ $detalle->frecuencia }}</td>
                                <td align="center" class="border-box">{{ $detalle->DuracionTratamiento }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>
    </div>
@endsection
