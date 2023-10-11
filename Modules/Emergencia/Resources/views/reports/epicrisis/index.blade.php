
@extends('emergencia::layouts.bootstrap')

@section('content')

@php
    $paciente = $atencion->paciente;
    $triaje = $atencion->triajeIngreso;
    $sv = $triaje->ingreso->signosVitales;

    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;

    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $blank = '<div style="height:25px; width:100px; background-color:white;"></div>';

    $consultaEmergencia = $atencion->atencionEmergencia;

    $ultimaEvolucion = $atencion->evoluciones()->orderBy('IdEvolucion', 'desc')->first();

    $alta = $atencion->alta;

    $opQuirurgicas = explode("\n", $alta->OpQuirurgicas);

    $prescripcion = $ultimaEvolucion? $ultimaEvolucion->Prescripcion: null;
    $prescripcion = explode("\n", trim($prescripcion));


    $diagnosticosIngreso = $atencion->diagnosticosIngreso;

    $diagnosticosEgreso = $ultimaEvolucion? $ultimaEvolucion->evolucionDiagnosticos: [];

    $filiacion = $atencion->datosAdicionales->sisFiliacion;



    $examenesAuxiliares = \App\SIGH\Models\Common\RecetaDetalleServ::whereHas('RecetaServ', function ($query) use ($atencion) {
        $query->where('IdAtencion', $atencion->IdAtencion)
        ->where('IdPuntoCarga', '<>', 5);
    })
    ->with([
        'RecetaServ.PuntoCarga',
        'Item',
    ])
    ->orderBy('idReceta', 'desc')
    ->limit(10)
    ->get();


    $estanciaActual = $atencion->estanciaActual;

    // $title = 'EPICRISIS';
    $title = 'HOJA DE ATENCION - EMERGENCIA';

@endphp

<style>
    .descrip {
        padding-left: 26px;
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-xs-12 text-center text-bold">
            <h3>{{$title}}</h3>
        </div>

        {{-- DATSO GENERALES --}}
        <div class="col-xs-12" style="margin-bottom: 10px;">
            <div class="row">

                <div class="col-xs-8">
                    <b>SERVICIO: </b>{{ $estanciaActual->Servicio->Nombre }}
                </div>
                <div class="col-xs-4">
                    <b>CAMA: </b>{{ $ultimaEvolucion->IdCama? $ultimaEvolucion->Cama->Codigo: '---' }}
                </div>

                <div class="col-xs-4">
                    <b>F.INGRESO: </b>{{ $atencion->FechaIngreso->format('d/m/Y h:i') }}
                </div>
                <div class="col-xs-4">
                    <b>F.EGRESO: </b>{{ $alta->Fecha? $alta->Fecha->format('d/m/Y h:i'): '' }}
                </div>
                <div class="col-xs-4">
                    <b>DIAS INTER.: </b>{{ $alta->DiasInternados }}
                </div>


                <div class="col-xs-6">
                    <b>PROCEDENCIA: </b>{{ $atencion->Paciente->UbigeoDomicilio  }}
                </div>

                <div class="col-xs-6">
                    <b>DIRECCION: </b>{{ $atencion->DireccionDomicilio }}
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

        {{-- 1. ANAMNESIS --}}
        <div class="col-xs-12">
            <b>1. ANAMNESIS:</b>

            <div class="descrip">
                <p>Motivo de consulta: {{$consultaEmergencia->Motivo }}</p>
                <p>Tiempo de enfermadad: {{$consultaEmergencia->TE }}</p>
                <p>Relato: {{$consultaEmergencia->Relato }}</p>
                <p>Antecedentes: {{$consultaEmergencia->Antecedentes }}</p>
            </div>
        </div>

        {{-- 2. EXAMEN FISICO --}}
        <div class="col-xs-12">
            <b>2. EXAMEN FISICO:</b>

            <div class="descrip text-justify">
                @if ($consultaEmergencia->EFGeneral)
                    <p>General: {{$consultaEmergencia->EFGeneral}} </p>
                @endif
                @if ($consultaEmergencia->EFRespiratorio)
                    <p>Respiratorio: {{$consultaEmergencia->EFRespiratorio}} </p>
                @endif
                @if ($consultaEmergencia->EFCardiovascular)
                    <p>Cardiovascular: {{$consultaEmergencia->EFCardiovascular}} </p>
                @endif
                @if ($consultaEmergencia->EFAbdomen)
                    <p>Abdomen: {{$consultaEmergencia->EFAbdomen}} </p>
                @endif
                @if ($consultaEmergencia->EFNeurologico)
                    <p>Neurologico: {{$consultaEmergencia->EFNeurologico}} </p>
                @endif
                @if ($consultaEmergencia->EFLocomotor)
                    <p>Locomotor: {{$consultaEmergencia->EFLocomotor}} </p>
                @endif
                @if ($consultaEmergencia->Otros)
                    <p>Otros: {{$consultaEmergencia->Otros}} </p>
                @endif
            </div>
        </div>

        {{-- 3. EXAMEN AUXILIAR --}}
        <div class="col-xs-12">
            <b>3. EXAMENES AUXILIAR:</b>

            <div class="descrip">
                <table class="table table-condensed" style="margin-bottom: 10px">
                    <tbody>
                        @foreach ($examenesAuxiliares as $examen)
                            <tr>
                                <td width="60">{{ $examen->Item->Codigo }}</td>
                                <td>{{ $examen->Item->Nombre }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        {{-- 4. TERAPÉUTICA --}}
        <div class="col-xs-12">
            <b>4. TERAPÉUTICA:</b>
            <div class="descrip">
                <ol style="padding-left: 20px;">
                    @foreach ($prescripcion as $value)
                        <li>{{ $value }}</li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- 5. OPERACIONES QUIRÚRGICAS --}}
        <div class="col-xs-12">
            <b>5. OPERACIONES QUIRÚRGICAS:</b>
            <div class="descrip">
                <ul style="padding-left: 20px;">
                    @foreach ($opQuirurgicas as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- 6. CONDICIÓN DE ALTA --}}
        <div class="col-xs-12">
            <b>6. CONDICIÓN DE ALTA: </b>
            {{ $alta->Condicion->Descripcion }}
        </div>

        {{-- 7. PRONÓSTICO: --}}
        <div class="col-xs-12">
            <b>7. PRONÓSTICO: </b>
            {{ $alta->Pronostico }}
        </div>

        {{-- 8. DIAGNÓSTICO DE INGRESO --}}
        <div class="col-xs-12">
            <b>8. DIAGNÓSTICO DE INGRESO:</b>
            <div class="descrip">
                <table class="table table-condensed" style="margin-bottom: 10px">
                    <tbody>
                        @foreach ($diagnosticosIngreso as $dx)
                            <tr>
                                <td width="60">{{ $dx->Diagnostico->Codigo }}</td>
                                <td>{{ $dx->Diagnostico->Descripcion }}</td>
                                <td width="100">{{ $dx->OrdenDx->Descripcion }}</td>
                                <td width="100">{{ $dx->SubClasificacionDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 9. DIAGNÓSTICO DE EGRESO --}}
        <div class="col-xs-12">
            <b>9. DIAGNÓSTICO DE EGRESO:</b>
            <div class="descrip">
                <table class="table table-condensed" style="margin-bottom: 10px">
                    <tbody>
                        @foreach ($diagnosticosEgreso as $dx)
                            <tr>
                                <td width="60">{{ $dx->Diagnostico->Codigo }}</td>
                                <td>{{ $dx->Diagnostico->Descripcion }}</td>
                                <td width="100">{{ $dx->OrdenDx->Descripcion }}</td>
                                <td width="100">{{ $dx->SubClasificacionDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 10. TIPO DE ALTA --}}
        <div class="col-xs-12">
            <b>10. TIPO DE ALTA: </b>
            {{ $alta->Tipo->Descripcion }}
        </div>

        {{-- 11. DESTINO DE ALTA --}}
        <div class="col-xs-12">
            <b>11. DESTINO DE ALTA: </b>
            {{ $alta->Destino->Descripcion }}
        </div>

        {{-- 12. FIRMA DEL MEDICO (TRATANTE) --}}
        <div class="col-xs-12">
            <b>12. FIRMA DEL MEDICO (TRATANTE):</b> {{ $alta->Medico->Empleado->ApellidosNombres }}
        </div>
    </div>
</div>

@endsection

<style>
    th, td {
        padding: 2px !important;
    }
</style>
