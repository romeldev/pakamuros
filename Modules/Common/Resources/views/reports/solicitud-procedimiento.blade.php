@extends('layouts.ticket.ticket')
@php
    $atencion = $solicitudProcedimiento->Atencion;
    $paciente = $atencion->Paciente;
@endphp
@section('documento','SOLICITUD DE OTROS PROCEDIMIENTOS')
@section('cupo',$solicitudProcedimiento->IdSolicitudProc)

@section('fecha', $atencion->FechaHoraIngreso->format('d/m/Y'))
@section('hora',  $atencion->FechaHoraIngreso->format('h:i A'))
@section('consultorio',ucwords(mb_convert_case($atencion->ServicioIngreso->Nombre,MB_CASE_LOWER, "UTF-8")))
@section('medico',ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres,MB_CASE_LOWER, "UTF-8")))

@section('paciente',ucwords(mb_convert_case($paciente->ApellidosNombres,MB_CASE_LOWER, "UTF-8")))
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

@section('creadoPor',ucwords(mb_convert_case($atencion->cuenta->UsuarioCrea->Nombres.' '.$atencion->cuenta->UsuarioCrea->ApellidoPaterno,MB_CASE_LOWER, "UTF-8")) )
@section('fechaCrea',$atencion->cuenta->FechaCreacion->format('d/m/Y h:i A'))