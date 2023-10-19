@extends('emergencia::layouts.bootstrap')


@section('title')
    Papeleta
@endsection

@section('content')

@php
    $paciente = $atencion->paciente;

    $medico = $atencion->MedicoEgreso;
@endphp

<div class="row">
    <div class="col-xs-12 text-center text-bold" style="font-size: 18px; margin-bottom: 20px">
        <span>PAPELETA DE ALTA</span>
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
                <th>Egreso por:</th>
                <td>{{ $atencion->DestinoAtencion->Descripcion }}</td>
            </tr>
            <tr>
                <th>Tipo de alta:</th>
                <td>{{ $atencion->TipoAlta->Descripcion }}</td>
            </tr>
            <tr>
                <th>Asegurado:</th>
                <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
            </tr>
        </table>
    </div>

    {{-- DIAGNOSTICOS EGRESO --}}
    <div class="col-xs-12" style="margin-top: 20px">
        @php
            $diagnosticosAlta = $atencion->atencionDiagnosticos->where('IdClasificacionDx', 3);
            // dd($diagnosticosAlta->toArray());
        @endphp
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>Diagnósticos</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
                <th width="100px" class="text-center">CIE-10</th>
            </tr>

            @foreach ($diagnosticosAlta as $key => $AtencionDiagnostico)
                <tr>
                    <td>
                        <b style="margin-right: 10px">DX{{ $key+1 }}:</b>
                        {{ $AtencionDiagnostico->Diagnostico->Descripcion }}
                    </td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': '' }}</td>
                    <td class="text-center">{{ $AtencionDiagnostico->Diagnostico->Codigo }}</td>
                </tr>
            @endforeach
        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>

    {{-- Firmas --}}
    <div class="col-xs-12" style="margin-top: 100px">
        <div class="row">
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y Sello del Médico</b><br>
                    <b>{{ $medico->Empleado->ApellidosNombres }}</b> <br>
                    <b>CMP: {{ $medico->Colegiatura }}</b>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y Sello de Banco de Sangre</b><br>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xs-12" style="margin-top: 100px">
        <div class="row">
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y Sello de Farmacia</b><br>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y Sello de Laboratorio</b><br>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xs-12" style="margin-top: 100px">
        <div class="row">
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y Sello de Imagenología</b><br>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y/o Sello de Otros 1</b><br>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xs-12" style="margin-top: 100px">
        <div class="row">
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y/o Sello de Otros 2</b><br>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="text-center">
                    <b>_____________________________</b><br>
                    <b>Firma y/o Sello de Otros 3</b><br>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

<style>
    th, td {
        padding: 2px !important;
    }
</style>
