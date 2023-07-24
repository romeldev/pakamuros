@extends('emergencia::layouts.bootstrap')

@section('content')

<style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }

</style>

@php
    $atencion = $interconsulta->atencion;
    $paciente = $atencion->paciente;
@endphp

{{-- @include('common::reports.interconsulta.header') --}}


<div class="row">
    <div class="col-sm-12 text-center">
        <h3>INTERCONSULTA N°{{$interconsulta->IdInterconsulta }}</h3>
    </div>
    <div class="col-sm-12">
        <div class="panel panel-default">
            <div class="panel-heading">SOLICITUD</div>
            <div class="panel-body" style="padding: 0;">
                <table class="table" style="margin-bottom:0">
                    <tr>
                        <td class="text-bold" width="100">PACIENTE:</td>
                        <td>
                            {{ $interconsulta->Paciente->ApellidosNombres }}
                             - H:{{ $interconsulta->Paciente->NroHistoriaClinica }}
                             - {{ $interconsulta->Paciente->EdadText }}  
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">MÉDICO:</td>
                        <td>{{ $interconsulta->MedicoSolicitante->Empleado->ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">FECHA:</td>
                        <td>{{ $interconsulta->FechaSolicitud->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">ESPECIALIDAD:</td>
                        <td>{{ $interconsulta->EspecialidadSolicitada->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">MOTIVO:</td>
                        <td>{{ $interconsulta->MotivoInterconsulta->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">RESUMEN:</td>
                        <td>{{ $interconsulta->Resumen }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">DIAGNÓSTICO:</td>
                        <td>
                            <ul style="padding:0; margin:0; list-style:none;">
                                @foreach ($interconsulta->InterconsultaDiagnosticos->where('Tipo', 1) as $dx)
                                <li>{{ $dx->Diagnostico->CodigoNombre }}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="panel panel-default">
            <div class="panel-heading">RESPUESTA - {{ $interconsulta->EspecialidadSolicitada->Nombre }}</div>
            <div class="panel-body" style="padding: 0;">
                <table class="table" style="margin-bottom:0">
                    <tr>
                        <td class="text-bold" width="100">MÉDICO:</td>
                        <td>{{ $interconsulta->MedicoSolicitado->Empleado->ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">FECHA:</td>
                        <td>{{ $interconsulta->FechaRespuesta->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">HALLAZGOS:</td>
                        <td>{{ $interconsulta->Hallazgos }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">SUGERENCIAS:</td>
                        <td>{{ $interconsulta->Sugerencias }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100">DIAGNÓSTICO:</td>
                        <td>
                            <ul style="padding:0; margin:0; list-style:none;">
                                @foreach ($interconsulta->InterconsultaDiagnosticos->where('Tipo', 2) as $dx)
                                <li>{{ $dx->Diagnostico->CodigoNombre }}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
