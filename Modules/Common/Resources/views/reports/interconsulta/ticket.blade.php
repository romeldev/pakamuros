@extends('layouts.ticket.ticket')
@php
    $atencion = $interconsulta->atencion;
    $paciente = $atencion->paciente;
@endphp
@section('documentoSc','TICKET DE INTERCONSULTA')
@section('top')
<div>Servicio : Interconsulta</div>
@endsection
@section('fecha',$atencion->FechaHoraIngreso->format('d/m/Y'))
@section('hora',$atencion->FechaHoraIngreso->format('h:i A'))
@section('consultorio', ucwords(strtolower($atencion->ServicioIngreso->Nombre)))
@section('medico', ucwords(strtolower($atencion->MedicoIngreso->Empleado->ApellidosNombres)))
@section('paciente',ucwords(strtolower($atencion->Paciente->ApellidosNombres)))
@section('edad', $atencion->EdadText)
@section('historia',$atencion->Paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$atencion->Paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)
@section('creadoPor',$atencion->cuenta->UsuarioCrea->Nombres.' '.$atencion->cuenta->UsuarioCrea->ApellidoPaterno)
@section('fechaCrea',$atencion->cuenta->FechaCreacion->format('d/m/Y h:i A'))
@section('bottom')
<div>
    Especialidad : 
    <span>{{ ucwords(strtolower($interconsulta->EspecialidadSolicitada->Nombre)) }}</span>
</div>
<hr class="line">
<div>
    <b>Diagnóstico:</b> <br>
    <ul style="margin: 0; padding-left: 20px">
        @foreach ($interconsulta->interconsultaDiagnosticos as $item)
            <li>{{ $item->Diagnostico->CodigoNombre }}</li>
        @endforeach
    </ul>
</div>
<div>
    <b>Resumen:</b> <br>
    <span>{{ $interconsulta->Resumen }}</span>
</div>

@endsection
@section('mensaje','Conserve su TICKET-CENTRAL')