@extends('emergencia::layouts.bootstrap')

@section('title')
    Epicrisis
@endsection

@section('content')

@php
    $paciente = $atencion->paciente;

@endphp

<div class="row">
    <div class="col-xs-12 text-center text-bold" style="font-size: 18px; margin-bottom: 20px">
        <span>EPICRISIS</span>
    </div>

    {{-- Datos Admision --}}
    <div class="col-xs-12">
        <table class="table table-condensed noborder" style="margin-bottom: 0px;">
            <tr>
                <th width="100px;">Historia:</th>
                <td>
                    {{ $atencion->Paciente->NroHistoria }}

                    <span style="margin-left: 50px;">
                        <b>Cuenta: </b>{{ $atencion->IdCuenta }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Paciente:</th>
                <td>
                    {{ $paciente->ApellidosNombres }}
                    <span style="margin-left: 50px;">
                        <b>Edad: </b>{{ $atencion->EdadText }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>F.Ingreso:</th>
                <td>{{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Servicio:</th>
                <td>
                    {{ $atencion->ServicioEgreso->Nombre }}

                    @if ($atencion->IdCamaEgreso)
                        <span style="margin-left: 50px;">
                            <b>Cama: </b>{{ $atencion->CamaEgreso->Codigo }}
                        </span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>F.Alta:</th>
                <td>{{ $atencion->FechaHoraEgreso->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Estancia:</th>
                <td>{{ $atencion->calTiempoEstancia() }} Horas</td>
            </tr>
        </table>
    </div>




    {{-- DIAGNOSTICOS INGRESO --}}
    <div class="col-xs-12" style="margin-top: 20px">
        @php
            $diagnosticosIngreso = $atencion->atencionDiagnosticos->where('IdClasificacionDx', 2);
            // dd($diagnosticosAlta->toArray());
        @endphp
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th width="100px" class="text-center">CIE-10</th>
                <th>DIAGNOSTICO(S) DE INGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
            </tr>

            @foreach ($diagnosticosIngreso as $key => $AtencionDiagnostico)
                <tr>
                    <td class="text-center">{{ $AtencionDiagnostico->Diagnostico->Codigo }}</td>
                    <td>{{ $AtencionDiagnostico->Diagnostico->Descripcion }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': '' }}</td>
                </tr>
            @endforeach
        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>

    <div class="col-xs-12" style="margin-top: 20px">
        <b>RESUMEN ENFERMEDAD ACTUAL:</b> <br>
        {{$atencion->DatosAdicionalesAlta->EnfermedadActual}}
    </div>

    <div class="col-xs-12" style="margin-top: 20px">
        <b>RECOMENDACIONES Y TRATAMIENTO:</b> <br>
        {{$atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento}}
    </div>

    {{-- Egreso --}}
    <div class="col-xs-6" style="margin-top: 20px">
        <b>TIPO DE ALTA:</b> <br>
        {{$atencion->DestinoAtencion->Descripcion}}
    </div>

    <div class="col-xs-6" style="margin-top: 20px">
        <b>CONDICION DE EGRESO:</b> <br>
        {{$atencion->CondicionAlta->Descripcion}}
    </div>

    {{-- DIAGNOSTICOS EGRESO --}}
    <div class="col-xs-12" style="margin-top: 20px">
        @php
            $diagnosticosAlta = $atencion->atencionDiagnosticos->where('IdClasificacionDx', 3);
            // dd($diagnosticosAlta->toArray());
        @endphp
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th width="100px" class="text-center">CIE-10</th>
                <th>DIAGNOSTICO(S) DE EGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
            </tr>

            @foreach ($diagnosticosAlta as $key => $AtencionDiagnostico)
                <tr>
                    <td class="text-center">{{ $AtencionDiagnostico->Diagnostico->Codigo }}</td>
                    <td>{{ $AtencionDiagnostico->Diagnostico->Descripcion }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': '' }}</td>
                </tr>
            @endforeach
        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>

    <div class="col-xs-12" style="margin-top: 20px">
        <b>PRONÓSTICO Y EVOLUCIÓN:</b> <br>
        {{$atencion->DatosAdicionalesAlta->Pronostico}}
    </div>

    {{-- Firmas --}}
    <div class="col-xs-12" style="margin-top: 100px">
        <div class="text-center">
            <b>___________________________________</b><br>
            <b>Firma y sello del médico tratante</b><br>
        </div>
    </div>

</div>
@endsection

<style>
    th, td {
        padding: 2px !important;
    }
</style>
