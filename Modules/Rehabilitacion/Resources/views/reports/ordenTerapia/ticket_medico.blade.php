@php
    $orden = $ordenTerapia;
    $NroOrden = $orden->IdOrdenTerapia;
    $atencion = $orden->Atencion;
@endphp


@extends('layouts.ticket.ticket')

@section('documento','ORDEN DE TERAPIA')
@section('cupo')
    {{ $NroOrden }}
@endsection

@section('fecha', $orden->Fecha->format('d/m/Y') )
@section('hora', $orden->Fecha->format('H:i A') )

@section('consultorio', ucwords(strtolower($atencion->ServicioIngreso->Nombre)))
@section('medico', ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres, MB_CASE_LOWER, "UTF-8")))
@section('paciente', ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres, MB_CASE_LOWER, "UTF-8")))
@section('edad', $atencion->EdadText)
@section('historia', $atencion->Paciente->NumeroHistoria)
{{-- @section('cuenta', $atencion->IdCuenta) --}}
@section('cuenta')
    <span class="cuenta-cita">USAR CUPO DE CITA</span>
@endsection
@section('archivo', $atencion->Paciente->NumeroArchivo)
@section('financiamiento', $atencion->TipoFinanciamiento->Descripcion)

@section('bottom')

<hr class="line">
<b>Diagnósticos:</b>
<ul style="margin-top: 0px; margin-bottom: 0px; padding-left: 20px;">
    @foreach ($atencion->AtencionDiagnosticos as $dx)
        <li>{{ $dx->Diagnostico->Codigo.': '.$dx->Diagnostico->Descripcion }}</li>
    @endforeach
</ul>

<hr class="line">
<b>Tipo terapia: </b> {{ $orden->Terapia->Descripcion }} <br>
<b>Frecuencia: </b> {{ $orden->Frecuencia }} <br>
<b>N° Sesiones: </b> {{ $orden->Cantidad }} <br>

<b>Procedimientos:</b>
<ul style="margin-top: 0px; margin-bottom: 0px; padding-left: 20px;">
    @foreach ($orden->Procedimientos as $procedimiento)
        <li>{{ $procedimiento->Codigo.': '.$procedimiento->Descripcion }}</li>
    @endforeach
</ul>

<hr class="line">
<b>Indicaciones:</b>
<div style="font-size: 14px">
    {{ $orden->Indicaciones }}
</div>


<style>
    .cuenta-cita {
        font-size: 14px;
        color: white;
        background-color: #000000;
        padding: 2px 5px;
        border-radius: 5px !important;
        font-weight: bold
    }
</style>

@endsection


