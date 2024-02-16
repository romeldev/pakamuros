@extends('layouts.ticket.ticket')
@php
    $atencion = $solicitudProcedimiento->Atencion;
    $paciente = $atencion->Paciente;
@endphp
@section('documento','SOLICITUD DE OTROS PROCEDIMIENTOS')
@section('cupo',$solicitudProcedimiento->IdSolicitudProc)

@section('fecha', $atencion->FechaHoraIngreso->format('d/m/Y'))
@section('hora',  $atencion->FechaHoraIngreso->format('h:i A'))
@section('consultorio',ucwords(strtolower($atencion->ServicioIngreso->Nombre)))
@section('medico',ucwords(strtolower($atencion->MedicoIngreso->Empleado->ApellidosNombres)))

@section('paciente',ucwords(strtolower($paciente->ApellidosNombres)))
@section('edad', $atencion->EdadText)
@section('historia',$paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)
@section('bottom')
    <div>
        <b>Diagnosticos:</b> <br>
        <span>{{ $solicitudProcedimiento->Diagnostico->Codigo.' - '.$solicitudProcedimiento->Diagnostico->Descripcion }}</span>
    </div>
    <hr class="line">
    <div>
        <b>Producto:</b> <br>
        <span>{{ "({$solicitudProcedimiento->Cantidad}) {$solicitudProcedimiento->Producto->Codigo} - {$solicitudProcedimiento->Producto->Nombre}" }}</span>
    </div>
    <div>
        <b>Observación:</b> <br>
        <span>{{ $solicitudProcedimiento->Observacion }}</span>
    </div>
@endsection

@section('creadoPor',$atencion->cuenta->UsuarioCrea->Nombres.' '.$atencion->cuenta->UsuarioCrea->ApellidoPaterno )
@section('fechaCrea',$atencion->cuenta->FechaCreacion->format('d/m/Y h:i A'))