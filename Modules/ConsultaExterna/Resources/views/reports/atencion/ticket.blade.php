@extends('layouts.ticket.ticket')
@php
    $cita = $atencion->Cita;
    $cupo = str_pad($cita->Cupo, 2, '0', STR_PAD_LEFT);
    $cuenta = $atencion->Cuenta;

@endphp
@section('documento','TICKET DE CITA')
@if ($cita->EsCitaAdicional===true)
    @section('adicional','(Adicional)')
@endif 
@section('cupo', $cupo)

@if ($ordenPago)
    @section('ordenPago','N° Ord.Pago: '.$ordenPago->idOrdenPago)
@endif
@section('fecha',$cita->FechaInicio->format('d/m/Y'))
@section('hora',$cita->FechaInicio->format('h:i A'))
@section('consultorio',ucwords(strtolower($atencion->ServicioIngreso->Nombre)))
@section('medico',ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres,MB_CASE_LOWER, "UTF-8")))
@section('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres,MB_CASE_LOWER, "UTF-8")))
@section('edad', $atencion->EdadText)
@section('historia',$atencion->Paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$atencion->Paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)

@section('creadoPor','Creado Por: '.ucwords(mb_convert_case($cuenta->UsuarioCrea->Nombres.' '.$cuenta->UsuarioCrea->ApellidoPaterno,MB_CASE_LOWER, "UTF-8")))
@section('fechaCrea',$cuenta->FechaCreacion->format('d/m/Y h:i A'))

@if ($atencion->ServicioIngreso->Triaje===true)
    @section('mensaje',$mensajeTriaje)
@endif

