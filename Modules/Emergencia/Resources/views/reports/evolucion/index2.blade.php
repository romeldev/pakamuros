
@extends('emergencia::layouts.bootstrap')

@section('content')

@php

    $atencion = $evolucion->atencion;
    $paciente = $atencion->paciente;

    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;
    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $prescripcion = $evolucion? $evolucion->Prescripcion: null;
    $prescripcion = explode("\n", trim($prescripcion));

    dd($prescripcion);

    $evolucionDiagnosticos = $evolucion->evolucionDiagnosticos()
    ->with([
        'Diagnostico',
    ])
    ->get();

    $filiacion = $atencion->datosAdicionales->sisFiliacion;


    $estanciaActual = $atencion->estanciaActual;

    $dietas = $evolucion->evolucionDietas()->with([
        'TipoRacion',
        'Consistencia',
        'DietaTipo1',
        'DietaTipo2',
    ])->get();



    $recetasDetallesFarm = $evolucion->recetasDetallesFarm()
    ->with([
        'Item',
        'Via',
        'Dosis',
        'Diagnostico',
    ])
    ->orderBy('idReceta', 'desc')->get();


    $recetasDetallesServ = $evolucion->recetasDetallesServ()
    ->with([
        'Item',
        'Diagnostico',
        'RecetaServ.PuntoCarga',
    ])
    ->orderBy('idReceta', 'desc')->get();


    // dd( $evolucion->recetasDetallesServ );
    $interconsultas = $evolucion->interconsultas()
    ->with([
        'EspecialidadSolicitada'
    ])
    ->get();

    // dd('imprimir signos vitales de la evolucion', $evolucion->signoVital->toArray());

    // dd($interconsultas->toArray());
@endphp

<style>
    .descrip {
        padding-left: 26px;
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-xs-12 text-center text-bold">
            <h3>EVOLUCIÓN CLÍNICA</h3>
        </div>

        {{-- DATSO GENERALES --}}
        <div class="col-xs-12" style="margin-bottom: 10px;">
            <div class="row">
                <div class="col-xs-8">
                    <b>SERVICIO: </b>{{ $estanciaActual->Servicio->Nombre }}
                </div>
                <div class="col-xs-4">
                    <b>CAMA: </b>{{ $evolucion->IdCama? $evolucion->Cama->Codigo: '---' }}
                </div>

                <div class="col-xs-4">
                    <b>Fecha: </b>{{ $evolucion->Fecha->format('d/m/Y h:i') }}
                </div>
            </div>
        </div>

        {{-- PACIENTE --}}
        <div class="col-xs-12" style="margin-bottom: 10px;">
            <div class="row">
                <div class="col-xs-9">
                    <b>APELLIDOS Y NOMBRES: </b>{{ $atencion->Paciente->ApellidosNombres }}
                </div>
                <div class="col-xs-3">
                    <b>EDAD: </b>{{ $atencion->EdadText }}
                </div>

                <div class="col-xs-4">
                    <b>SEXO: </b>{{ $atencion->Paciente->Sexo->Descripcion }}
                </div>
                <div class="col-xs-4">
                    <b>HISTORIA: </b>{{ $atencion->Paciente->NroHistoriaClinica }}
                </div>
                <div class="col-xs-4">
                    <b>SIS: </b>{{ $filiacion->CodigoAsegurado }}
                </div>
            </div>
        </div>

        {{-- PACIENTE --}}
        <div class="col-xs-12" style="margin-bottom: 10px;">
            <table width="100%" class="table table-bordered">
                <tr class="text-center">
                    <th width="80px" class="text-center">T°</th>
                    <th width="80px" class="text-center">PA</th>
                    <th width="80px" class="text-center">FR</th>
                    <th width="80px" class="text-center">FC</th>
                    <th width="80px" class="text-center">O2</th>
                    <th width="80px" class="text-center">Pulso</th>
                    <th width="80px" class="text-center">Peso</th>
                    <th width="80px" class="text-center">Talla</th>
                </tr>
                <tr class="text-center">
                    <td>
                        {{ $evolucion->SignoVital->Temp}} °C
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Presion}} mmHg
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Fc}} l.p.m
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Fr}} r.p.m
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Sato2}} %
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Pulso}}
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Peso}} kg
                    </td>
                    <td>
                        {{ $evolucion->SignoVital->Talla}} cm
                    </td>
                </tr>
            </table>
        </div>

        {{-- DIAGNÓSTICO --}}
        <div class="col-xs-12">
            <b>DIAGNÓSTICOS:</b>

            <div class="descrip text-justify">
                <ul  style="padding-left: 20px;">
                    @foreach ($evolucionDiagnosticos as $dx)
                        <li>{{ $dx->Diagnostico->Codigo.' - '.$dx->Diagnostico->Descripcion }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- <div class="descrip">
                <table class="table table-condensed" style="margin-bottom: 10px">
                    <tbody>
                        @foreach ($evolucionDiagnosticos as $dx)
                            <tr>
                                <td width="60">{{ $dx->Diagnostico->Codigo }}</td>
                                <td>{{ $dx->Diagnostico->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> --}}
        </div>

        {{-- 1. ANAMNESIS --}}
        <div class="col-xs-12">
            <b>1. ANAMNESIS:</b>

            <div class="descrip text-justify">
                <p>Subjetivo: {{$evolucion->Subjetivo }}</p>
            </div>
        </div>

        {{-- 2. EXAMEN FISICO --}}
        <div class="col-xs-12">
            <b>2. EXAMEN FISICO:</b>

            <div class="descrip text-justify">
                @if ($evolucion->EFGeneral)
                    <p>General: {{$evolucion->EFGeneral}} </p>
                @endif
                @if ($evolucion->EFRespiratorio)
                    <p>Respiratorio: {{$evolucion->EFRespiratorio}} </p>
                @endif
                @if ($evolucion->EFCardiovascular)
                    <p>Cardiovascular: {{$evolucion->EFCardiovascular}} </p>
                @endif
                @if ($evolucion->EFAbdomen)
                    <p>Abdomen: {{$evolucion->EFAbdomen}} </p>
                @endif
                @if ($evolucion->EFNeurologico)
                    <p>Neurologico: {{$evolucion->EFNeurologico}} </p>
                @endif
                @if ($evolucion->EFLocomotor)
                    <p>Locomotor: {{$evolucion->EFLocomotor}} </p>
                @endif
                @if ($evolucion->Otros)
                    <p>Otros: {{$evolucion->Otros}} </p>
                @endif
            </div>
        </div>

        {{-- 3. APRECIACION --}}
        <div class="col-xs-12">
            <b>3. APRECIACION:</b>
            <div class="descrip text-justify">
                {{ $evolucion->Apreciacion }}
            </div>
        </div>

        {{-- 4. PLAN --}}
        <div class="col-xs-12">
            <b>4. PLAN:</b>
            <div class="descrip">
                {{-- Dieta --}}
                <table class="table table-condensed table-unbreaker" style="margin-bottom: 10px">
                    <thead>
                        <tr>
                            <th>Dieta</th>
                            <th>Descripcion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dietas as $dieta)
                            <tr>
                                <td>{{ $dieta->TipoRacion->Descripcion }}</td>
                                <td>{{ $dieta->DietaDescripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Examenes --}}
                <table class="table table-condensed table-unbreaker" style="margin-bottom: 10px">
                    <thead>
                        <tr>
                            {{-- <th>Codigo</th> --}}
                            <th>Examenes</th>
                            <th>Observacion</th>
                            <th>Area</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recetasDetallesServ as $detalle)
                            <tr>
                                {{-- <td>{{ $detalle->Item->Codigo }}</td> --}}
                                <td>{{ $detalle->Item->Codigo.' - '.$detalle->Item->Nombre }}</td>
                                <td>{{ $detalle->observaciones }}</td>
                                <td>{{ $detalle->RecetaServ->PuntoCarga->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Medicamentos --}}
                <table class="table table-condensed table-unbreaker" style="margin-bottom: 10px;">
                    <thead>
                        <tr>
                            {{-- <th>Codigo</th> --}}
                            <th>Medicamentos</th>
                            <th>Via</th>
                            <th>Dosis</th>
                            <th>Frecuencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recetasDetallesFarm as $detalle)
                            <tr>
                                {{-- <td>{{ $detalle->Item->Codigo }}</td> --}}
                                <td>{{ $detalle->Item->Nombre }}</td>
                                <td>{{ $detalle->Via->Descripcion }}</td>
                                <td>{{ $detalle->Dosis->NumeroDosis }}</td>
                                <td>{{ $detalle->Frecuencia }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Interconsultas --}}
                <table class="table table-condensed table-unbreaker" style="margin-bottom: 10px">
                    <thead>
                        <tr>
                            <th>Interconsultas</th>
                            <th>Motivo</th>
                            <th>Resumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($interconsultas as $interconsulta)
                            <tr>
                                <td>{{ $interconsulta->EspecialidadSolicitada->Nombre }}</td>
                                <td>{{ $interconsulta->MotivoInterconsulta->Descripcion }}</td>
                                <td>{{ $interconsulta->Resumen }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-xs-12">
            <b>MEDICO:</b> {{ $evolucion->Medico->Empleado->ApellidosNombres }}
        </div>
    </div>
</div>

@endsection

<style>
    th, td {
        padding: 2px !important;
    }
</style>
