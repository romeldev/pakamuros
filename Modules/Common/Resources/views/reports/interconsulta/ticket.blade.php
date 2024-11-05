@extends('layouts.ticket.ticket')
@php
    $atencion = $interconsulta->atencion;
    $paciente = $atencion->paciente;


    // $medico = $atencion->MedicoIngreso->Empleado->ApellidosNombres;
    $medico = $interconsulta->MedicoSolicitante->Empleado->ApellidosNombres;
    $consultorio = null;

    $fecha = $interconsulta->FechaSolicitud->format('d/m/Y');
    $hora = $interconsulta->FechaSolicitud->format('h:i A');

    if($interconsulta->IdEvolucion) {
        $evolucion = $interconsulta->Evolucion;
        $consultorio = $evolucion->Servicio->Nombre;
    }else {
        $consultorio = $atencion->ServicioIngreso->Nombre;
    }

@endphp
@section('documento','TICKET DE INTERCONSULTA')
@section('top')
<div>Servicio : Interconsulta</div>
@endsection
{{-- @section('fecha',$atencion->FechaHoraIngreso->format('d/m/Y'))
@section('hora',$atencion->FechaHoraIngreso->format('h:i A')) --}}
@section('fecha',$fecha)
@section('hora',$hora)
@section('consultorio', ucwords(mb_convert_case($consultorio, MB_CASE_LOWER, "UTF-8")))
@section('medico', ucwords(mb_convert_case($medico, MB_CASE_LOWER, "UTF-8")))
@section('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres, MB_CASE_LOWER, "UTF-8")))
@section('edad', $atencion->EdadText)
@section('historia',$atencion->Paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$atencion->Paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)
@section('bottom')
<div>
    Especialidad : 
    <span>{{ ucwords(mb_convert_case($interconsulta->EspecialidadSolicitada->Nombre, MB_CASE_LOWER, "UTF-8")) }}</span>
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
@section('impresoPor','Impreso Por: '.ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8")))
@section('mensaje','Conserve su TICKET-CENTRAL')